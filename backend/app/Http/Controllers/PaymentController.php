<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\DepositService;
use App\Services\SecurePay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * SecurePay posts back here twice: server-to-server (callback) and through the
 * customer's browser (return). Neither is trusted on its own: each one only
 * triggers DepositService::confirm(), which asks SecurePay directly.
 */
class PaymentController extends Controller
{
    public function callback(Request $request, SecurePay $gateway, DepositService $deposits): Response
    {
        $payment = $this->payment($request, $gateway);
        if ($payment) {
            $deposits->confirm($payment);
        }

        return response('OK', 200)->header('Content-Type', 'text/plain');
    }

    public function return(Request $request, SecurePay $gateway, DepositService $deposits): RedirectResponse
    {
        $payment = $this->payment($request, $gateway);
        if (! $payment) {
            return redirect()->route('track.form');
        }
        $paid = $deposits->confirm($payment);

        return redirect()->route('track.show', $payment->order->tracking_token)
            ->with($paid ? 'paid' : 'unpaid', true);
    }

    /** Cancel/timeout on SecurePay's page. */
    public function back(string $token): RedirectResponse
    {
        Order::where('tracking_token', $token)->firstOrFail();

        return redirect()->route('track.show', $token)->with('unpaid', true);
    }

    private function payment(Request $request, SecurePay $gateway): ?Payment
    {
        $reference = (string) $request->input('order_number');
        $payment = $reference !== '' ? Payment::with('order')->where('reference', $reference)->first() : null;
        if ($payment && ! $gateway->validChecksum($request->all())) {
            // Not fatal (confirm() asks SecurePay itself), but worth knowing about.
            logger()->notice('SecurePay post with a checksum that does not match', ['reference' => $reference]);
        }

        return $payment;
    }
}
