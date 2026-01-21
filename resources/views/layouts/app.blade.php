<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-background-light dark:bg-background-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'NutriSage AI' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <!-- [架构修正] Alpine.js 已移至底部，此处仅保留 Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#99ad85",
                        "secondary-yellow": "#FDF2C6",
                        "background-light": "#f8f9f6",
                        "background-dark": "#191b17",
                        "cream-yellow": "#FDFCF7",
                        "sage-soft": "#e8ede4",
                        "charcoal": "#383D43",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "Noto Sans SC", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Noto Sans SC', sans-serif; -webkit-tap-highlight-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full text-[#141514] dark:text-white font-display overflow-hidden flex flex-col md:flex-row">

<!-- Desktop Sidebar -->
<aside class="hidden md:flex w-72 bg-white dark:bg-[#1f211d] border-r border-[#e0e2df] dark:border-[#2d302a] flex-col h-full z-50">
    <div class="p-8 flex flex-col h-full">
        <div class="flex items-center gap-3 mb-12">
            <div class="bg-primary p-2.5 rounded-xl shadow-md">
                <span class="material-symbols-outlined text-white text-2xl">eco</span>
            </div>
            <div class="flex flex-col">
                <h1 class="text-xl font-black leading-tight tracking-tight text-primary">NutriSage</h1>
                <p class="text-[#757a71] text-[10px] font-bold uppercase tracking-widest">高级会员版</p>
            </div>
        </div>

        <nav class="flex flex-col gap-2 flex-1">
            <x-nav-link route="dashboard" icon="dashboard" label="控制面板" />
            <x-nav-link route="capture.create" icon="center_focus_weak" label="食物识别" />
            <x-nav-link route="reports.weekly" icon="analytics" label="每周报告" />
            <x-nav-link route="profile" icon="person" label="个人中心" />
        </nav>

        <div class="pt-8 border-t border-[#e0e2df] dark:border-[#2d302a] mt-auto">
            <div class="bg-cream-yellow dark:bg-white/5 p-5 rounded-2xl border border-primary/10 mb-6">
                <p class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] mb-3">今日计划进展</p>
                <div class="flex justify-between items-end mb-2">
                    <span class="text-sm font-bold">热量达成</span>
                    <span class="text-xs font-bold text-primary">{{ $sidebarProgress ?? 0 }}%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000" style="width: {{ $sidebarProgress ?? 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content -->
<main class="flex-1 h-full overflow-y-auto w-full relative">
    <div class="max-w-[1600px] mx-auto w-full p-4 md:p-8 lg:p-12 pb-24 md:pb-12">
        {{ $slot }}
    </div>
</main>

<!-- Mobile Nav -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/90 dark:bg-[#1f211d]/90 backdrop-blur-lg border-t border-[#e0e2df] dark:border-[#2d302a] px-6 py-3 z-50 flex justify-between items-center safe-area-bottom">
    <x-mobile-nav-link route="dashboard" icon="home" label="首页" />
    <x-mobile-nav-link route="capture.create" icon="center_focus_weak" label="识别" />
    <div class="relative -mt-8">
        <a href="{{ route('capture.create') }}" class="bg-primary text-white w-14 h-14 rounded-full shadow-lg shadow-primary/30 flex items-center justify-center border-4 border-background-light dark:border-background-dark">
            <span class="material-symbols-outlined text-3xl">add</span>
        </a>
    </div>
    <x-mobile-nav-link route="reports.weekly" icon="analytics" label="报告" />
    <x-mobile-nav-link route="profile" icon="person" label="我的" />
</nav>

<!--
    [架构修正]
    Alpine.js 强制置于底部。
    这确保了 HTML 解析完成后才加载 JS，物理上杜绝了 "Unable to initialize" 错误。
    这是解决当前环境脚本冲突的终极方案。
-->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
