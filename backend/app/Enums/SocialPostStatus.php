<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SocialPostStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';           // saved, no time set: nothing happens
    case Scheduled = 'scheduled';   // goes out at scheduled_at
    case Publishing = 'publishing'; // sent to Instagram, waiting for it to process the media
    case Published = 'published';
    case Failed = 'failed';         // see `error`; edit and schedule again

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Scheduled => 'Dijadualkan',
            self::Publishing => 'Sedang diterbitkan',
            self::Published => 'Diterbitkan',
            self::Failed => 'Gagal',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Scheduled => 'info',
            self::Publishing => 'warning',
            self::Published => 'success',
            self::Failed => 'danger',
        };
    }

    public function editable(): bool
    {
        return in_array($this, [self::Draft, self::Scheduled, self::Failed], true);
    }
}
