@props([
    'href' => null,
    'action' => null,
    'method' => 'POST', // POST, PUT, PATCH, DELETE
    'confirm' => null,
    'icon' => null,
    'variant' => 'default',
    'type' => 'button',
])

@php
    $colors = match ($variant) {
        'info'    => 'text-blue-500 hover:bg-blue-50',
        'warning' => 'text-amber-500 hover:bg-amber-50',
        'danger'  => 'text-red-500 hover:bg-red-50',
        'success' => 'text-green-600 hover:bg-green-50',
        default   => 'text-slate-600 hover:bg-slate-100',
    };

    $classes = "flex w-full items-center gap-3 px-4 py-2 text-left text-xs font-medium transition-colors $colors";
@endphp

@if ($action)
    <form method="POST" action="{{ $action }}" data-dropdown-form
        @if ($confirm) data-confirm="{{ $confirm }}" @endif>
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <button type="submit" role="menuitem" {{ $attributes->class($classes) }}>
            @if ($icon)
                <i class="fas {{ $icon }} w-3.5 text-center text-xs" aria-hidden="true"></i>
            @endif
            {{ $slot }}
        </button>
    </form>
@elseif ($href)
    <a href="{{ $href }}" role="menuitem" {{ $attributes->class($classes) }}>
        @if ($icon)
            <i class="fas {{ $icon }} w-3.5 text-center text-xs" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" role="menuitem" {{ $attributes->class($classes) }}>
        @if ($icon)
            <i class="fas {{ $icon }} w-3.5 text-center text-xs" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </button>
@endif
