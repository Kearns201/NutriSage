@props(['route', 'icon', 'label'])

@php
    $isActive = request()->routeIs($route);

    // 基础类
    $classes = 'flex flex-col items-center justify-center gap-1 p-2 rounded-xl transition-colors w-16 ';

    // 状态类
    if ($isActive) {
        $classes .= 'text-primary';
    } else {
        $classes .= 'text-[#757a71] hover:bg-gray-50 dark:hover:bg-white/5 dark:text-gray-400';
    }
@endphp

<a href="{{ route($route) }}" {{ $attributes->merge(['class' => $classes]) }}>
    <span class="material-symbols-outlined text-2xl mb-0.5 {{ $isActive ? 'fill-current' : '' }}">
        {{ $icon }}
    </span>
    <span class="text-[10px] font-bold tracking-wide">{{ $label }}</span>
</a>
