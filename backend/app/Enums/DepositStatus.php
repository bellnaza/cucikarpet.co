<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DepositStatus: string implements HasColor, HasLabel
{
    case None = 'none';             // no online deposit (e.g. order keyed in by admin)
    case Pending = 'pending';       // waiting for the customer to pay on SecurePay
    case Paid = 'paid';             // counts towards the total; driver collects the balance
    case RefundDue = 'refund_due';  // cancelled in time: admin owes the customer a bank transfer
    case Refunded = 'refunded';     // admin has transferred it back
    case Forfeited = 'forfeited';   // cancelled too late: kept

    public function getLabel(): string
    {
        return match ($this) {
            self::None => 'Tiada deposit',
            self::Pending => 'Menunggu bayaran',
            self::Paid => 'Deposit dibayar',
            self::RefundDue => 'Perlu dipulangkan',
            self::Refunded => 'Dipulangkan',
            self::Forfeited => 'Tidak dipulangkan',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::None => 'gray',
            self::Pending, self::RefundDue => 'warning',
            self::Paid, self::Refunded => 'success',
            self::Forfeited => 'danger',
        };
    }
}
