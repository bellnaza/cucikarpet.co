<?php

namespace App\Models;

use App\Support\Referral;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'address', 'area', 'notes'];

    protected static function booted(): void
    {
        static::creating(function (Customer $customer) {
            $customer->referral_code ??= Referral::codeFor($customer);
        });
    }

    /** Orders by people who came through this customer's link. */
    public function referredOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'referral', 'referral_code')->notCancelled();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * The address as one line for Waze / Google Maps. Customers type it in a textarea, so it often
     * has line breaks (Waze keeps only the first line) and no state or country (Maps then guesses,
     * sometimes in another country). Adds the area and "Malaysia" when they are missing.
     */
    public function mapQuery(): string
    {
        $parts = preg_split('/\s*[\r\n]+\s*/', trim((string) $this->address)) ?: [];
        $line = implode(', ', array_filter(array_map(fn ($p) => trim($p, " \t,"), $parts)));
        $line = preg_replace('/\s+/', ' ', $line);
        if ($line === '') {
            return '';
        }

        foreach ([$this->area !== 'Luar kawasan' ? $this->area : null, 'Malaysia'] as $extra) {
            if ($extra && stripos($line, $extra) === false) {
                $line .= ', '.$extra;
            }
        }

        return $line;
    }

    /** Phone in wa.me format: digits only, local 0 replaced with 60. */
    public function whatsappNumber(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);

        return str_starts_with($digits, '0') ? '6'.$digits : $digits;
    }
}
