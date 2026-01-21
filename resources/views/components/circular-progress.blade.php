@props([
    'percentage' => 0,
    'size' => 120,
    'strokeWidth' => 12,
    'color' => '#99ad85',
    'trackColor' => '#e8ede4',
    'label' => '',
    'sublabel' => '',
    'hideText' => false
])

@php
    $radius = ($size - $strokeWidth) / 2;
    $circumference = 2 * pi() * $radius;
    $offset = $circumference - ($percentage / 100) * $circumference;
@endphp

<div class="flex flex-col items-center">
    <div class="relative" style="width: {{ $size }}px; height: {{ $size }}px;">
        <!-- Track -->
        <svg class="w-full h-full transform -rotate-90">
            <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $radius }}" stroke="{{ $trackColor }}" stroke-width="{{ $strokeWidth }}" fill="transparent" class="dark:stroke-gray-800"></circle>
            <!-- Progress -->
            <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $radius }}" stroke="{{ $color }}" stroke-width="{{ $strokeWidth }}" fill="transparent" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}" stroke-linecap="round" class="transition-all duration-1000 ease-out"></circle>
        </svg>

        <!-- Center Text: 只有当 hideText 为 false 时显示 -->
        @if(!$hideText)
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-2xl font-black dark:text-white leading-none">{{ $percentage }}%</span>
                @if($label)
                    <span class="text-[10px] font-bold text-[#757a71] mt-1">{{ $label }}</span>
                @endif
            </div>
        @endif
    </div>

    @if($sublabel)
        <div class="mt-4 text-center">
            <h4 class="font-black text-xl mb-1 dark:text-white">{{ $sublabel }}</h4>
            <p class="text-sm text-[#757a71] font-bold">{{ $slot }}</p>
        </div>
    @endif
</div>
