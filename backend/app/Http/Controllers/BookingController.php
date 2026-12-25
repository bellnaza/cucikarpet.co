<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\CarpetType;
use App\Models\Order;
use App\Services\DepositService;
use App\Services\OrderPricing;
use App\Services\OrderService;
use App\Support\Referral;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Throwable;

class BookingController extends Controller
{
    /** The site, in Malay at / and in English at /en. */
    public function home(Request $request, string $lang = 'ms'): Response
    {
        Referral::remember($request);

        $rates = CarpetType::where('active', true)->pluck('rate_per_sqft', 'code');

        $html = view('site', [
            'lang' => $lang,
            // For the price list, the calculator and the structured data. Rates come from the admin.
            'types' => array_map(
                fn (array $t) => ['rate' => (float) ($rates[$t['code']] ?? $t['rate'])] + $t,
                config('cucikarpet.site_types'),
            ),
            'freeFrom' => (float) config('cucikarpet.free_pickup_from'),
            'pickupFee' => (float) config('cucikarpet.pickup_fee'),
            'depositPercent' => (float) config('cucikarpet.deposit_percent'),
        ])->render();

        // The view holds both languages side by side (<span class="ms">…</span><span class="en">…</span>).
        // Send only this page's one, so Google sees one language per address. These spans must not hold other spans.
        $other = $lang === 'en' ? 'ms' : 'en';

        return response(preg_replace('#<span class="'.$other.'">.*?</span>#s', '', $html));
    }

    /** Slots already full on a date, for the booking form: {"full": ["Pagi (9–12)"]}. */
    public function slots(Request $request): JsonResponse
    {
        $date = $request->validate(['tarikh' => ['required', 'date_format:Y-m-d']])['tarikh'];

        return response()->json(['full' => array_values(array_filter(
            config('cucikarpet.slots'),
            fn ($slot) => self::slotTaken($date, $slot) >= config('cucikarpet.slot_capacity'),
        ))]);
    }

    /** Bookings holding a slot: everything not cancelled, including unpaid holds. */
    private static function slotTaken(string $date, string $slot): int
    {
        return Order::where('status', '!=', OrderStatus::Batal->value)->whereDate('pickup_date', $date)->where('pickup_slot', $slot)->count();
    }

    public static function slotLock(string $date, string $slot): string
    {
        return 'booking-slot:'.$date.':'.md5($slot);
    }

    /**
     * Booking form on the public website → an order waiting for its deposit,
     * then off to SecurePay. Admin sees it once the deposit is paid.
     */
    public function store(Request $request, OrderService $orders, DepositService $deposits): RedirectResponse
    {
        // Bots fill the hidden "website" field; real visitors never see it.
        if ($request->filled('website')) {
            return redirect()->to(url('/').'#tempah');
        }

        $request->merge(['items' => json_decode((string) $request->input('items_json'), true) ?: []]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,}$/'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'area' => ['nullable', Rule::in(config('cucikarpet.areas'))],
            'pickup_date' => ['required', 'date_format:Y-m-d', 'after:today', 'before:+60 days'],
            'pickup_slot' => ['required', Rule::in(config('cucikarpet.slots'))],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.type' => ['required', 'string', Rule::exists('carpet_types', 'code')->where('active', true)],
            'items.*.w' => ['required', 'numeric', 'min:0.5', 'max:60'],
            'items.*.l' => ['required', 'numeric', 'min:0.5', 'max:60'],
            'items.*.q' => ['nullable', 'integer', 'min:1', 'max:20'],
        ], [
            'items.required' => 'Tambah sekurang-kurangnya satu karpet dalam kalkulator.',
            'phone.regex' => 'Semak nombor telefon. Contoh: 012-345 6789',
            'pickup_date.after' => 'Pickup paling awal esok.',
        ]);

        // One carpet per row × quantity, so each physical carpet gets its own tag (-01, -02…).
        $ids = CarpetType::pluck('id', 'code');
        $carpets = [];
        foreach ($data['items'] as $row) {
            for ($i = 0; $i < (int) ($row['q'] ?? 1); $i++) {
                $carpets[] = ['carpet_type_id' => $ids[$row['type']], 'width_ft' => $row['w'], 'length_ft' => $row['l']];
            }
        }
        if (count($carpets) > 30) {
            return back()->withErrors(['items' => 'Lebih 30 karpet? Hubungi kami untuk sebut harga.'])->withInput();
        }

        // One booking at a time per date + slot, from counting to saving: otherwise two people booking
        // the last place at the same moment would both get it.
        try {
            $order = Cache::lock(self::slotLock($data['pickup_date'], $data['pickup_slot']), 15)->block(5, function () use ($data, $carpets, $orders, $request) {
                if (self::slotTaken($data['pickup_date'], $data['pickup_slot']) >= config('cucikarpet.slot_capacity')) {
                    return null;
                }

                return $orders->create(
                    [
                        'name' => $data['name'],
                        'phone' => $data['phone'],
                        'email' => $data['email'],
                        'address' => $data['address'],
                        'area' => $data['area'] ?? null,
                    ],
                    $carpets,
                    [
                        'pickup_date' => $data['pickup_date'] ?? null,
                        'pickup_slot' => $data['pickup_slot'] ?? null,
                        'notes' => $data['notes'] ?? null,
                        'source' => 'website',
                        'referral' => $request->cookie(Referral::COOKIE),
                        // Priced here from the carpets, never from the browser's estimate.
                        'deposit' => OrderPricing::depositFor(OrderPricing::totals(OrderPricing::lines($carpets))['total']),
                    ],
                    notify: true,
                );
            });
        } catch (LockTimeoutException) {
            return back()->withErrors(['pickup_slot' => 'Ramai sedang menempah slot ini. Cuba hantar sekali lagi.'])->withInput();
        }

        if (! $order) {
            return back()->withErrors(['pickup_slot' => 'Slot ini sudah penuh. Pilih slot atau tarikh lain.'])->withInput();
        }

        if ($order->status !== OrderStatus::Deposit) {
            return redirect()->route('track.show', $order->tracking_token); // deposit switched off
        }

        try {
            return redirect()->away($deposits->startPayment($order));
        } catch (Throwable $e) {
            report($e);

            // The booking is saved; the tracking page has a "pay deposit" button to try again.
            return redirect()->route('track.show', $order->tracking_token)
                ->withErrors(['pay' => 'Tempahan disimpan, tetapi sistem bayaran tidak dapat dihubungi. Cuba bayar semula di bawah.']);
        }
    }
}
