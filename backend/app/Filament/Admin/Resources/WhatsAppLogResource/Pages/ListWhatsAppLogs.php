<?php

namespace App\Filament\Admin\Resources\WhatsAppLogResource\Pages;

use App\Filament\Admin\Resources\WhatsAppLogResource;
use App\Services\WhatsAppHub;
use Filament\Resources\Pages\ListRecords;

class ListWhatsAppLogs extends ListRecords
{
    protected static string $resource = WhatsAppLogResource::class;

    public function getSubheading(): ?string
    {
        return app(WhatsAppHub::class)->enabled()
            ? 'Mesej automatik melalui hub.cucinow.co. "Dihantar" bermaksud hub sudah menerima mesej; status sampai/dibaca dan balasan pelanggan ada di Inbox hub.'
            : 'WhatsApp automatik belum dihidupkan: isi CK_WA_HUB_TOKEN dalam .env.';
    }
}
