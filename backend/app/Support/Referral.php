<?php

namespace App\Support;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Who sent us this booking: our flyers (cucikarpet.co/?ref=flyers) or a customer sharing their
 * own link (cucikarpet.co/?ref=AB2CD3). Tracking only, there is no reward or discount.
 *
 * The code from the link is kept in an encrypted cookie for `referral_days`, and saved on the
 * order (orders.referral) when the visitor books.
 */
class Referral
{
    public const COOKIE = 'ck_ref';

    public const FLYERS = 'flyers';

    /** Without 0/O, 1/I/L, so a code can be read out over the phone. No L: never clashes with "FLYERS". */
    private const ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    /**
     * A customer's code, made from the phone number: every website booking creates a new customer
     * row, and this way the same person always has the same link. Keyed, so it doesn't reveal the number.
     */
    public static function codeFor(Customer $customer): string
    {
        $hash = hash_hmac('sha256', 'referral|'.$customer->whatsappNumber(), (string) config('app.key'), true);
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= self::ALPHABET[ord($hash[$i]) % strlen(self::ALPHABET)];
        }

        return $code;
    }

    public static function url(string $code): string
    {
        return rtrim(url('/'), '/').'/?ref='.$code;
    }

    /** A code we know (the flyers, or an existing customer's), tidied up; null for anything else. */
    public static function resolve(mixed $raw): ?string
    {
        $raw = is_string($raw) ? trim($raw) : '';
        if (in_array(strtolower($raw), [self::FLYERS, 'flyer'], true)) {
            return self::FLYERS;
        }
        $code = strtoupper($raw);

        return preg_match('/^['.self::ALPHABET.']{6}$/', $code) && Customer::where('referral_code', $code)->exists() ? $code : null;
    }

    /** Called when a page is opened: remembers ?ref= for later. The latest link gets the credit. */
    public static function remember(Request $request): void
    {
        if ($code = self::resolve($request->query('ref'))) {
            Cookie::queue(self::COOKIE, $code, 60 * 24 * (int) config('cucikarpet.referral_days'));
        }
    }

    /** The code to save on this customer's order: known, and not their own link. */
    public static function forCustomer(mixed $raw, Customer $customer): ?string
    {
        $code = self::resolve($raw);

        return $code === $customer->referral_code ? null : $code;
    }

    /** For the admin: "Flyer", or the name of the customer who shared the link. */
    public static function label(?string $code): ?string
    {
        if (! $code) {
            return null;
        }

        return $code === self::FLYERS ? 'Flyer' : (Customer::where('referral_code', $code)->oldest('id')->value('name') ?? $code);
    }
}
