@props(['route', 'icon', 'label'])

@php
    $isActive = request()->routeIs($route);

    // 基础类
    $classes = 'flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 group ';

    // 状态类
    if ($isActive) {
        $classes .= 'bg-primary text-white shadow-lg shadow-primary/30';
    } else {
        $classes .= 'text-[#757a71] hover:bg-[#e8ede4] dark:hover:bg-white/5 dark:text-gray-400 dark:hover:text-white';
    }
@endphp

<a href="{{ route($route) }}" {{ $attributes->merge(['class' => $classes]) }}>
    <span class="material-symbols-outlined text-2xl transition-colors {{ $isActive ? 'text-white' : 'text-[#757a71] group-hover:text-primary dark:text-gray-400 dark:group-hover:text-white' }}">
        {{ $icon }}
    </span>
    <span class="tracking-wide">{{ $label }}</span>
</a>
