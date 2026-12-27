@props([
    'align' => 'left',
])

@php
    $alignClasses = [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
    ][$align] ?? 'text-left';
@endphp

<th scope="col" {{ $attributes->merge(['class' => 'px-4 py-3.5 text-xs font-semibold normal-case tracking-normal text-muted ' . $alignClasses]) }}>
    {{ $slot }}
</th>

