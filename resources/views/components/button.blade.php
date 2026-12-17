@props(['type' => 'button', 'color' => 'primary'])

@php
$colors = [
    'primary' => 'bg-gray-800 hover:bg-gray-700 active:bg-gray-900',
    'secondary' => 'bg-white text-gray-700 border-gray-300 hover:text-gray-500',
    'danger' => 'bg-red-600 hover:bg-red-500 active:bg-red-700',
];
$colorClass = $colors[$color] ?? $colors['primary'];
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => "inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none transition ease-in-out duration-150 $colorClass"]) }}>
    {{ $slot }}
</button>