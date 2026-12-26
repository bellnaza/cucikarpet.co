<?php

namespace App\Support;

use App\Enums\DepositStatus;
use App\Models\Order;
use App\Services\OrderPricing;
use Illuminate\Support\Carbon;

/**
 * The WhatsApp text for each customer email template (same events as resources/views/mail/order.blade.php),
 * short enough to read on a phone. WhatsApp shows *text* in bold.
 */
class OrderWhatsApp
{
    /** Names shown in the admin's log. */
    public const TEMPLATES = [
        'diterima' => 'Tempahan / deposit diterima',
        'peringatan' => 'Peringatan deposit',
        'deposit' => 'Permintaan deposit',
        'deposit_berjaya' => 'Deposit berjaya',
        'disahkan' => 'Tempahan disahkan',
        'pickup' => 'Pickup dijadual',
        'hantar' => 'Karpet dalam perjalanan',
        'selesai' => 'Selesai / resit',
        'batal' => 'Tempahan dibatalkan',
        'dipulangkan' => 'Deposit dipulangkan',
    ];

    /**
     * When an automatic WhatsApp may go out, given that the event happened at $now
     * (Asia/Kuala_Lumpur). null = send right away; a later time = the job waits until then.
     */
    public static function sendAt(Carbon $now): ?Carbon
    {
        // Quiet hours 10pm–8am: nothing reaches a customer's phone at night; it goes at 8am instead.
        $now = $now->copy()->timezone('Asia/Kuala_Lumpur');
        if ($now->hour < 8) {
            return $now->copy()->setTime(8, 0);             // after midnight: 8am today
        }
        if ($now->hour >= 22) {
            return $now->copy()->addDay()->setTime(8, 0);   // late evening: 8am tomorrow
        }

        return null;
    }

    /**
     * When to remind a website booking made at $now that its deposit is still unpaid: a few minutes later,
     * so customers who pay right away never get it. null = no reminder: switched off, after the hold
     * ends, or in quiet hours (by 8am the slot would already be released).
     */
    public static function reminderAt(Carbon $now): ?Carbon
    {
        $minutes = (int) config('cucikarpet.deposit_reminder_minutes');
        if ($minutes <= 0 || $minutes >= (int) config('cucikarpet.deposit_hold_minutes')) {
            return null;
        }
        $at = $now->copy()->addMinutes($minutes);

        return self::sendAt($at) === null ? $at : null;
    }

    public static function text(Order $order, string $template): ?string
    {
        $order->loadMissing('customer');
        $rm = fn ($v) => OrderPricing::rm((float) $v);
        $pickup = $order->pickup_date
            ? $order->pickup_date->locale('ms')->translatedFormat('l, j F Y').($order->pickup_slot ? ', '.$order->pickup_slot : '')
            : null;
        $track = $order->trackingUrl();
        // "Deposit 40%" only when the amount really is that share of the total (the admin can ask for or record another).
        $deposit = 'Deposit'.((float) $order->deposit_amount === OrderPricing::depositFor((float) $order->total)
            ? ' '.(float) config('cucikarpet.deposit_percent').'%' : '');
        $balance = "Baki anggaran: *{$rm($order->balanceDue())}*, dibayar semasa kami hantar karpet.";

        $body = match ($template) {
            'diterima' => ($order->depositCredit() > 0
                    ? "✅ *Bayaran berjaya.* {$deposit} sebanyak *{$rm($order->depositCredit())}* untuk tempahan *{$order->number}* telah diterima. Kami sedang semak dan akan maklumkan bila disahkan."
                    : "Tempahan *{$order->number}* telah diterima. Kami akan maklumkan bila disahkan.")
                .($pickup ? "\n\nPickup: {$pickup}" : '')
                .($order->depositCredit() > 0 ? "\n{$balance}" : '')
                ."\n\nSemak status: {$track}",
            // Website booking whose deposit is still unpaid (see reminderAt).
            'peringatan' => "Slot anda untuk tempahan *{$order->number}* sudah disimpan".($pickup ? " ({$pickup})" : '').', tetapi deposit belum dibayar.'
                ."\n\n{$deposit}: *{$rm($order->deposit_amount)}*"
                ."\nBayar sebelum *{$order->holdEndsAt()->format('g:i a')}* supaya slot tidak dilepaskan:\n{$track}"
                ."\n\nDeposit ditolak daripada jumlah akhir. Kalau baru sahaja bayar, abaikan mesej ini.",
            // Deposit asked for by the admin on an order that is already in progress.
            'deposit_berjaya' => "✅ *Bayaran berjaya.* {$deposit} sebanyak *{$rm($order->depositCredit())}* untuk tempahan *{$order->number}* telah diterima."
                .($pickup ? "\n\nPickup: {$pickup}" : '')
                ."\n{$balance}"
                ."\n\nSemak status: {$track}",
            'disahkan' => "Tempahan *{$order->number}* telah *disahkan*. Team kami akan datang ambil karpet pada:\n{$pickup}"
                ."\n\nSemak status atau batal: {$track}"
                ."\nBatal sekurang-kurangnya ".config('cucikarpet.refund_cutoff_hours').' jam sebelum pickup untuk dapatkan semula deposit.',
            'pickup' => "Team kami akan datang ambil karpet anda ({$order->number})".($pickup ? " pada {$pickup}" : '').'.'
                ."\n\nSetiap karpet akan dipasang tag {$order->number}-01, -02 dan seterusnya.",
            'hantar' => "Karpet anda dah bersih dan *sedang dihantar hari ini* ({$order->number})."
                .($order->isPaid() ? '' : "\n\nPerlu dibayar: *{$rm($order->balanceDue())}*\nTunai, DuitNow QR atau pindahan bank."),
            'deposit' => "Terima kasih kerana tempah dengan kami. Untuk sahkan tempahan *{$order->number}*"
                .($pickup ? " (pickup {$pickup})" : '').", sila bayar deposit *{$rm($order->deposit_amount)}* melalui FPX di sini:\n{$track}"
                ."\n\nDeposit ditolak daripada jumlah akhir, dan baki dibayar semasa kami hantar karpet.",
            'selesai' => "Terima kasih kerana guna cucikarpet.co! Tempahan *{$order->number}* selesai.\n\nResit dan status: {$track}",
            'batal' => "Tempahan *{$order->number}* telah dibatalkan."
                .match ($order->deposit_status) {
                    DepositStatus::RefundDue => "\n\nDeposit *{$rm($order->deposit_amount)}* akan dipulangkan ke akaun bank anda dalam 7 hari bekerja.",
                    DepositStatus::Forfeited => "\n\nPembatalan dibuat kurang ".config('cucikarpet.refund_cutoff_hours')." jam sebelum pickup, jadi deposit {$rm($order->deposit_amount)} tidak dipulangkan.",
                    default => '',
                },
            'dipulangkan' => "Deposit *{$rm($order->deposit_amount)}* untuk tempahan *{$order->number}* telah dipindahkan ke akaun bank anda. Sila semak dalam 1–3 hari bekerja.",
            default => null,
        };

        return $body === null ? null : "Salam {$order->customer->name},\n\n{$body}\n\n_Team cucikarpet.co_";
    }
}
