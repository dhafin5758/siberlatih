@props(['challenge'])
@php
    $difficulty = $challenge->difficultyLabel();
    $classes = match ($difficulty) {
        'Easy' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
        'Medium' => 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
        default => 'bg-rose-50 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
    };
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md px-2 py-1 text-xs font-semibold '.$classes]) }}>{{ $difficulty }}</span>
