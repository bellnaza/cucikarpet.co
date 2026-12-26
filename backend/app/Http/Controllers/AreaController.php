<?php

namespace App\Http\Controllers;

use App\Models\CarpetType;
use App\Services\OrderPricing;
use App\Support\Referral;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** /cuci-karpet-shah-alam and so on: one page per service area (config/areas.php). */
class AreaController extends Controller
{
    public function show(Request $request, string $area): View
    {
        Referral::remember($request);

        $page = config('areas.'.$area) ?? abort(404);
        $rates = CarpetType::where('active', true)->pluck('rate_per_sqft', 'code');
        $types = collect(config('cucikarpet.site_types'))
            ->map(fn (array $t) => ['rate' => (float) ($rates[$t['code']] ?? $t['rate'])] + $t)->keyBy('code');

        $lines = array_map(function (array $c) use ($types) {
            [$code, $w, $l] = $c;

            return ['name' => $types[$code]['ms'], 'w' => $w, 'l' => $l, 'sqft' => $w * $l,
                'rate' => $types[$code]['rate'], 'amount' => $w * $l * $types[$code]['rate']];
        }, $page['example']);
        $subtotal = array_sum(array_column($lines, 'amount'));
        $fee = $subtotal < (float) config('cucikarpet.free_pickup_from') ? (float) config('cucikarpet.pickup_fee') : 0.0;

        return view('area', [
            'slug' => $area,
            'area' => $page,
            'types' => $types->values()->all(),
            'example' => ['lines' => $lines, 'fee' => $fee, 'total' => $subtotal + $fee],
            'rm' => fn (float $v) => OrderPricing::rm($v),
            'others' => collect(config('areas'))->except($area)->map(fn (array $a) => $a['name']),
        ]);
    }
}
