@props(['color' => 'brand'])
<table cellpadding="0" cellspacing="0" role="presentation" style="margin:0 0 14px">
<tr><td class="badge badge-{{ $color }}">{{ $slot }}</td></tr>
</table>
