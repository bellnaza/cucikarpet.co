{{-- Key facts box: <x-mail::summary :rows="['No. order' => 'CK-…', ...]" /> --}}
@props(['rows' => []])
<table class="summary" width="100%" cellpadding="0" cellspacing="0" role="presentation">
@foreach ($rows as $label => $value)
@continue($value === null || $value === '')
<tr>
<td class="summary-label">{{ $label }}</td>
<td class="summary-value">{{ $value }}</td>
</tr>
@endforeach
</table>
