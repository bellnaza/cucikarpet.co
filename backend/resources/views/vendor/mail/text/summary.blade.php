@props(['rows' => []])
@foreach ($rows as $label => $value)
@continue($value === null || $value === '')
{{ $label }}: {{ $value }}
@endforeach
