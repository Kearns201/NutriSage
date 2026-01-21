<x-app-layout>
    <x-slot name="title">历史记录 - NutriSage</x-slot>

    <!-- [UI修正] 增加标准容器与 pb-4 底部间距 -->
    <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-extrabold tracking-tight text-[#141514] dark:text-white">饮食历史</h2>
            <a href="{{ route('capture.create') }}" class="flex items-center gap-2 text-primary font-bold hover:opacity-80">
                <span class="material-symbols-outlined">add_circle</span>
                <span class="hidden md:inline">记一笔</span>
            </a>
        </div>

        @if($logs->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-24 h-24 bg-gray-100 dark:bg-white/5 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-4xl text-gray-400">restaurant_menu</span>
                </div>
                <p class="text-lg font-bold text-gray-500">还没有记录</p>
                <p class="text-sm text-gray-400 mb-6">开始记录你的第一餐吧！</p>
                <a href="{{ route('capture.create') }}" class="px-6 py-3 bg-primary text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all">
                    去识别
                </a>
            </div>
        @else
            <div class="bg-white dark:bg-[#1e201c] rounded-[2rem] p-6 md:p-8 border border-[#e0e2df] dark:border-[#2d302a]">
                <div class="space-y-6">
                    @foreach($logs as $log)
                        @php
                            $nutrients = is_array($log->nutrients) ? $log->nutrients : json_decode($log->nutrients, true);
                            $nutrients = $nutrients ?? [];
                        @endphp

                        <a href="{{ route('capture.show', $log) }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-background-light dark:hover:bg-white/5 transition-colors group border border-transparent hover:border-[#e0e2df] dark:hover:border-[#2d302a]">
                            <div class="w-20 h-20 rounded-xl bg-cover bg-center bg-no-repeat overflow-hidden border border-[#e0e2df] dark:border-[#2d302a] shrink-0 relative"
                                 style="background-image: url('{{ $log->public_image }}');">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors"></div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 rounded-md bg-[#e8ede4] dark:bg-white/10 text-[10px] font-bold text-[#757a71]">
                                        {{ ['breakfast'=>'早餐','lunch'=>'午餐','dinner'=>'晚餐','snack'=>'加餐'][$log->meal_type] ?? $log->meal_type }}
                                    </span>
                                    <span class="text-xs text-[#757a71]">{{ $log->eaten_at->format('m-d H:i') }}</span>
                                </div>
                                <h4 class="font-bold text-lg dark:text-white truncate">{{ $log->food_name }}</h4>
                                <div class="flex items-center gap-3 mt-1 text-xs font-medium text-[#757a71]">
                                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-400"></span>{{ $nutrients['protein'] ?? 0 }}g</span>
                                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-yellow-400"></span>{{ $nutrients['carbs'] ?? 0 }}g</span>
                                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-400"></span>{{ $nutrients['fat'] ?? 0 }}g</span>
                                </div>
                            </div>

                            <div class="text-right shrink-0 flex flex-col items-end">
                                <span class="font-black text-xl text-primary">{{ $log->calories }}</span>
                                <span class="text-xs text-[#757a71] font-bold">kcal</span>
                                @if($log->health_score)
                                    <span class="mt-2 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $log->health_score >= 80 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $log->health_score }}分
                                    </span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $logs->links() }}
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
