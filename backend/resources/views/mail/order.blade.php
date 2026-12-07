@php
    use App\Enums\DepositStatus;
    $rm = fn ($v) => 'RM'.number_format((float) $v, 2);
    $date = fn ($d) => $d ? $d->locale('ms')->translatedFormat('l, j F Y') : '-';
    $pickup = $date($order->pickup_date).($order->pickup_slot ? ', '.$order->pickup_slot : '');
    $toAdmin = str_starts_with($template, 'admin_');
@endphp
<x-mail::message>
@if ($toAdmin)
# {{ $order->number }}

@if ($template === 'admin_baru')
Tempahan baru dari laman web, deposit {{ $rm($order->depositCredit()) }} sudah dibayar. Sila sahkan di panel admin.
@else
Pelanggan telah membatalkan tempahan ini.
**Deposit:** {{ $order->deposit_status->getLabel() }}@if ($order->deposit_status === DepositStatus::RefundDue) ({{ $rm($order->deposit_amount) }}, butiran bank di panel admin)@endif
@endif

**Pelanggan:** {{ $order->customer->name }} · {{ $order->customer->phone }}
**Pickup:** {{ $pickup }}
**Alamat:** {{ $order->customer->address }}

<x-mail::button :url="url('/admin/orders/'.$order->id)">
Buka di panel admin
</x-mail::button>
@else
# Salam {{ $order->customer->name }},

@switch($template)
@case('diterima')
Terima kasih! Deposit {{ $rm($order->depositCredit()) }} anda telah diterima dan tempahan sedang disemak. Kami akan emel sebaik sahaja ia disahkan.

**No. order:** {{ $order->number }}
**Pickup:** {{ $pickup }}
@break
@case('disahkan')
Tempahan anda telah **disahkan**. Team kami akan datang mengambil karpet pada:

**No. order:** {{ $order->number }}
**Pickup:** {{ $pickup }}
**Alamat:** {{ $order->customer->address }}
@break
@case('pickup')
Team kami akan datang mengambil karpet anda.

**No. order:** {{ $order->number }}
**Tarikh:** {{ $pickup }}
**Alamat:** {{ $order->customer->address }}

Setiap karpet akan dipasang tag {{ $order->number }}-01, -02 dan seterusnya.
@break
@case('hantar')
Karpet anda sudah bersih dan sedang dihantar hari ini.

**No. order:** {{ $order->number }}
**Perlu dibayar:** {{ $rm($order->balanceDue()) }} (tunai, DuitNow QR atau pindahan bank)
@break
@case('batal')
Tempahan **{{ $order->number }}** telah dibatalkan.

@if ($order->deposit_status === DepositStatus::RefundDue)
Deposit {{ $rm($order->deposit_amount) }} akan dipulangkan ke akaun bank anda dalam 7 hari bekerja.
@elseif ($order->deposit_status === DepositStatus::Forfeited)
Pembatalan dibuat kurang {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup, jadi deposit {{ $rm($order->deposit_amount) }} tidak dipulangkan.
@endif
@break
@case('dipulangkan')
Deposit {{ $rm($order->deposit_amount) }} untuk tempahan **{{ $order->number }}** telah dipindahkan ke akaun bank anda. Sila semak dalam 1–3 hari bekerja.
@break
@default
Terima kasih kerana menggunakan cucikarpet.co. Ini resit anda.

**No. order:** {{ $order->number }}
**Bayaran:** {{ $order->isPaid() ? 'Dibayar'.($order->payment_method ? ' · '.$order->payment_method->getLabel() : '') : 'Belum bayar' }}
@endswitch

@unless (in_array($template, ['batal', 'dipulangkan'], true))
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
Harga akhir disahkan selepas karpet diukur semasa pickup. Baki dibayar semasa karpet dihantar balik.
@endif

<x-mail::button :url="$order->trackingUrl()">
Semak status tempahan
</x-mail::button>

@if (in_array($template, ['diterima', 'disahkan'], true))
<small>Perlu batal? Gunakan pautan di atas. Batal sekurang-kurangnya {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup untuk dapatkan semula deposit.</small>
@endif

Terima kasih,<br>
cucikarpet.co<br>
Ada soalan? WhatsApp {{ $whatsapp }}
@endif
</x-mail::message>
