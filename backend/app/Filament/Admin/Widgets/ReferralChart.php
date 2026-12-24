<?php

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\RangedChart;
use App\Support\Referral;

class ReferralChart extends RangedChart
{
    protected static ?string $heading = 'Dari mana order datang';

    protected static ?string $description = 'Flyer, pautan pelanggan, atau terus';

    protected static ?int $sort = 7;

    protected function getData(): array
    {
        $n = $this->ordersInRange()->pluck('referral')
            ->countBy(fn ($code) => $code === null ? 'Terus' : ($code === Referral::FLYERS ? 'Flyer' : 'Pelanggan'));

        return $this->bars(
            ['Flyer', 'Dirujuk pelanggan', 'Terus / tidak diketahui'],
            [$n['Flyer'] ?? 0, $n['Pelanggan'] ?? 0, $n['Terus'] ?? 0],
            'Order',
        );
    }
}
