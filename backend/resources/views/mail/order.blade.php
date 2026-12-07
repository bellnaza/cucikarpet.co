@php
    use App\Enums\DepositStatus;
    $rm = fn ($v) => 'RM'.number_format((float) $v, 2);
    $date = fn ($d) => $d ? $d->locale('ms')->translatedFormat('l, j F Y') : '-';
    $pickup = $date($order->pickup_date).($order->pickup_slot ? ', '.$order->pickup_slot : '');
    $toAdmin = str_starts_with($template, 'admin_');
    $cutoff = config('cucikarpet.refund_cutoff_hours');
    // [badge text, badge colour] shown above the greeting.
    [$badge, $badgeColor] = match ($template) {
        'diterima' => ['Deposit diterima', 'success'],
        'disahkan' => ['Tempahan disahkan', 'brand'],
        'pickup' => ['Pickup dijadual', 'brand'],
        'hantar' => ['Dalam perjalanan', 'warning'],
        'batal' => ['Dibatalkan', 'danger'],
        'dipulangkan' => ['Deposit dipulangkan', 'success'],
        'admin_baru' => ['Perlu disahkan', 'warning'],
        'admin_batal' => ['Dibatalkan pelanggan', 'danger'],
        default => ['Resit', 'success'],
    };
@endphp
<x-mail::message>
<x-mail::badge :color="$badgeColor">{{ $badge }}</x-mail::badge>

@if ($toAdmin)
# {{ $order->number }}

@if ($template === 'admin_baru')
Tempahan baru dari laman web, deposit **{{ $rm($order->depositCredit()) }}** sudah dibayar. Sila sahkan di panel admin.
@else
Pelanggan telah membatalkan tempahan ini.
@endif

<x-mail::summary :rows="[
    'Pelanggan' => $order->customer->name,
    'Telefon' => $order->customer->phone,
    'Pickup' => $pickup,
    'Alamat' => $order->customer->address,
    'Deposit' => $template === 'admin_batal'
        ? $order->deposit_status->getLabel().($order->deposit_status === DepositStatus::RefundDue ? ' · '.$rm($order->deposit_amount).' (butiran bank di panel admin)' : '')
        : null,
]" />

<x-mail::button :url="url('/admin/orders/'.$order->id)">
Buka di panel admin
</x-mail::button>
@else
# Salam {{ $order->customer->name }},

@switch($template)
@case('diterima')
Terima kasih! Deposit **{{ $rm($order->depositCredit()) }}** anda telah diterima dan tempahan sedang disemak. Kami akan emel sebaik sahaja ia disahkan.

<x-mail::summary :rows="['No. order' => $order->number, 'Pickup' => $pickup]" />
@break
@case('disahkan')
Tempahan anda telah **disahkan**. Team kami akan datang mengambil karpet pada:

<x-mail::summary :rows="['No. order' => $order->number, 'Pickup' => $pickup, 'Alamat' => $order->customer->address]" />
@break
@case('pickup')
Team kami akan datang mengambil karpet anda.

<x-mail::summary :rows="['No. order' => $order->number, 'Tarikh' => $pickup, 'Alamat' => $order->customer->address]" />

Setiap karpet akan dipasang tag **{{ $order->number }}-01**, -02 dan seterusnya.
@break
@case('hantar')
Karpet anda sudah bersih dan **sedang dihantar hari ini**.

<x-mail::summary :rows="[
    'No. order' => $order->number,
    'Perlu dibayar' => $rm($order->balanceDue()),
    'Cara bayar' => 'Tunai, DuitNow QR atau pindahan bank',
]" />
@break
@case('batal')
Tempahan **{{ $order->number }}** telah dibatalkan.

@if ($order->deposit_status === DepositStatus::RefundDue)
<x-mail::panel>
Deposit **{{ $rm($order->deposit_amount) }}** akan dipulangkan ke akaun bank anda dalam 7 hari bekerja.
</x-mail::panel>
@elseif ($order->deposit_status === DepositStatus::Forfeited)
<x-mail::panel>
Pembatalan dibuat kurang {{ $cutoff }} jam sebelum pickup, jadi deposit {{ $rm($order->deposit_amount) }} tidak dipulangkan.
</x-mail::panel>
@endif
@break
@case('dipulangkan')
Deposit **{{ $rm($order->deposit_amount) }}** untuk tempahan **{{ $order->number }}** telah dipindahkan ke akaun bank anda. Sila semak dalam 1–3 hari bekerja.
@break
@default
Terima kasih kerana menggunakan cucikarpet.co. Ini resit anda.

<x-mail::summary :rows="[
    'No. order' => $order->number,
    'Bayaran' => $order->isPaid() ? 'Dibayar'.($order->payment_method ? ' · '.$order->payment_method->getLabel() : '') : 'Belum bayar',
]" />
@endswitch

@unless (in_array($template, ['batal', 'dipulangkan'], true))
## Karpet anda

<x-mail::table>
| Tag | Karpet | Saiz | Harga |
|:----|:-------|:-----|------:|
@foreach ($order->items as $item)
| {{ $item->tag }} | {{ $item->carpetType->name }} | {{ (float) $item->width_ft }} × {{ (float) $item->length_ft }} kaki ({{ (float) $item->sqft }} sqft) | {{ $rm($item->amount) }} |
@endforeach
| | | Kos cucian | {{ $rm($order->subtotal) }} |
| | | Pickup & hantar | {{ (float) $order->pickup_fee > 0 ? $rm($order->pickup_fee) : 'Percuma' }} |
| | | **Jumlah** | **{{ $rm($order->total) }}** |
@if ($order->depositCredit() > 0)
| | | Deposit dibayar | −{{ $rm($order->depositCredit()) }} |
| | | **Baki** | **{{ $order->isPaid() ? 'Dibayar' : $rm($order->balanceDue()) }}** |
@endif
</x-mail::table>
@endunless

@if (in_array($template, ['diterima', 'disahkan'], true))
<x-mail::panel>
Harga akhir disahkan selepas karpet diukur semasa pickup. Baki dibayar semasa karpet dihantar balik.
</x-mail::panel>
@endif

<x-mail::button :url="$order->trackingUrl()">
Semak status tempahan
</x-mail::button>

@if (in_array($template, ['diterima', 'disahkan'], true))
<p class="sub muted">Perlu batal? Gunakan pautan di atas. Batal sekurang-kurangnya {{ $cutoff }} jam sebelum pickup untuk dapatkan semula deposit.</p>
@endif

Terima kasih,<br>
**Team cucikarpet.co**
@endif
</x-mail::message>
