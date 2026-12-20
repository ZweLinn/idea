@props(['status' => 'pending'])

@php

$class = match ($status) {
    'completed' => 'bg-green-500/10 text-green-500 border-green-500/20',
    'in_progress' => 'bg-gray-500/10 text-gray-500 border-gray-500/20',
    'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
    default => 'bg-gray-500/10 text-gray-500 border-gray-500/20',
};
@endphp

<span {{ $attributes->merge(['class' => "rounded-full px-3 py-1 text-xs font-medium tracking-wide border $class"]) }}>
    {{ $slot}}
</span>
