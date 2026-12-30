@props(['stock'])
@php
    [$class, $label] = match (true) {
        $stock === 0 => ['empty', 'Habis'],
        $stock <= 5 => ['low', 'Menipis'],
        default => ['available', 'Tersedia'],
    };
@endphp
<span class="status status-{{ $class }}">{{ $label }}</span>
