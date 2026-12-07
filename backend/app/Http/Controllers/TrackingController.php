<?php

namespace App\Http\Controllers;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\DepositService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/** The customer's own order page: status, deposit, balance, pay again, cancel. */
class TrackingController extends Controller
{
    public function form(): View
    {
        return view('track', ['order' => null]);
    }

    /** Look up by order number + phone, then go to the order's tracking link. */
    public function find(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:30'],
        ]);
        $digits = fn ($v) => ltrim(preg_replace('/\D+/', '', (string) $v), '6');

        $order = Order::with('customer')->where('number', strtoupper(trim($data['number'])))->first();
        if (! $order || $digits($order->customer->phone) !== $digits($data['phone'])) {
            return back()->withErrors(['number' => 'Tiada order dengan nombor & telefon ini.'])->withInput();
        }

        return redirect()->route('track.show', $order->tracking_token);
    }

    public function show(string $token): View
    {
        $order = Order::with(['customer', 'items.carpetType', 'histories'])->where('tracking_token', $token)->firstOrFail();

        return view('track', [
            'order' => $order,
            'outcome' => $order->canBeCancelledByCustomer() && $order->deposit_status === DepositStatus::Paid
                ? $order->cancellationOutcome() : null,
        ]);
    }

    public function pay(string $token, DepositService $deposits): RedirectResponse
    {
        $order = Order::where('tracking_token', $token)->firstOrFail();
        if ($order->status !== OrderStatus::Deposit) {
            return redirect()->route('track.show', $token);
        }

        try {
            return redirect()->away($deposits->startPayment($order));
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('track.show', $token)->withErrors(['pay' => 'Sistem bayaran tidak dapat dihubungi. Cuba lagi sebentar.']);
        }
    }

    public function cancel(Request $request, string $token, DepositService $deposits): RedirectResponse
    {
        $order = Order::where('tracking_token', $token)->firstOrFail();
        if (! $order->canBeCancelledByCustomer()) {
            return redirect()->route('track.show', $token)->withErrors(['cancel' => 'Order ini tidak boleh dibatalkan lagi.']);
        }
        $refund = $order->deposit_status === DepositStatus::Paid && $order->cancellationOutcome() === DepositStatus::RefundDue;

        $data = $request->validate([
            'confirm' => ['accepted'],
            'refund_details' => [$refund ? 'required' : 'nullable', 'string', 'max:300'],
        ], [
            'confirm.accepted' => 'Tandakan kotak untuk sahkan pembatalan.',
            'refund_details.required' => 'Isi nama bank, no. akaun dan nama pemegang akaun untuk pemulangan deposit.',
        ]);

        $deposits->cancelByCustomer($order, $data['refund_details'] ?? null);

        return redirect()->route('track.show', $token)->with('cancelled', true);
    }
}
