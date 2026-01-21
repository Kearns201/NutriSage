<x-app-layout>
    <x-slot name="title">识别结果 - NutriSage</x-slot>

    <!-- 
        [架构修正] 
        1. 移除 'fixed inset-0' 移动端全屏模式。
        2. 使用 max-w-7xl pb-4 统一布局。
    -->
    <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">
        
        <!-- 图片区域：保持原有的大图设计，但适应容器宽度 -->
        <div class="relative w-full h-[300px] md:h-[400px] rounded-[2.5rem] overflow-hidden group shrink-0 mb-[-2rem] z-0">
            <img src="{{ $log->public_image }}" class="w-full h-full object-cover bg-black/5 dark:bg-white/5">
            
            <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-transparent to-black/60 pointer-events-none"></div>

            <!-- 桌面端悬浮评分 -->
            <div class="absolute bottom-12 right-6 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl flex items-center gap-2 shadow-lg z-50">
                <div class="w-3 h-3 rounded-full {{ $log->health_score >= 80 ? 'bg-green-500' : ($log->health_score >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}"></div>
                <span class="font-black text-lg text-[#141514]">{{ $log->health_score }}分</span>
                <span class="text-xs font-bold text-[#757a71]">健康度</span>
            </div>
        </div>

        <!-- 内容区域：重叠在图片下方 -->
        <div class="relative z-10 bg-white dark:bg-[#1e201c] rounded-[2.5rem] shadow-xl border border-[#e0e2df] dark:border-[#2d302a] p-6 md:p-10">
            
            <div class="w-12 h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full mx-auto mb-6 md:hidden"></div>

            <!-- 标题与核心数据 -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                
                <!-- 左侧：标题与时间 -->
                <div class="w-full md:w-auto">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-lg bg-[#e8ede4] dark:bg-white/10 text-xs font-bold text-[#757a71]">
                            {{ ['breakfast'=>'早餐','lunch'=>'午餐','dinner'=>'晚餐','snack'=>'加餐'][$log->meal_type] ?? $log->meal_type }}
                        </span>
                        <span class="text-xs text-[#757a71]">{{ $log->eaten_at->format('H:i') }}</span>
                    </div>
                    <h1 class="text-3xl font-black text-[#141514] dark:text-white">{{ $log->food_name }}</h1>
                </div>
                
                <!-- 右侧：卡路里与评分 -->
                <div class="w-full md:w-auto flex items-center justify-between md:justify-start gap-4">
                    <div class="flex items-end gap-1">
                        <span class="text-5xl font-black text-primary">{{ $log->calories }}</span>
                        <span class="text-lg font-bold text-[#757a71] mb-1.5">kcal</span>
                    </div>
                </div>
            </div>

            <!-- 营养成分网格 -->
            @php
                $nutrients = is_array($log->nutrients) ? $log->nutrients : json_decode($log->nutrients, true);
                $nutrients = $nutrients ?? [];
            @endphp
            
            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="bg-[#f8f9f6] dark:bg-white/5 rounded-2xl p-4 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-2">
                        <span class="material-symbols-outlined">egg_alt</span>
                    </div>
                    <span class="text-2xl font-black">{{ $nutrients['protein'] ?? 0 }}g</span>
                    <span class="text-xs font-bold text-[#757a71] mt-1">蛋白质</span>
                </div>
                <div class="bg-[#f8f9f6] dark:bg-white/5 rounded-2xl p-4 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center mb-2">
                        <span class="material-symbols-outlined">bakery_dining</span>
                    </div>
                    <span class="text-2xl font-black">{{ $nutrients['carbs'] ?? 0 }}g</span>
                    <span class="text-xs font-bold text-[#757a71] mt-1">碳水化合物</span>
                </div>
                <div class="bg-[#f8f9f6] dark:bg-white/5 rounded-2xl p-4 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-2">
                        <span class="material-symbols-outlined">oil_barrel</span>
                    </div>
                    <span class="text-2xl font-black">{{ $nutrients['fat'] ?? 0 }}g</span>
                    <span class="text-xs font-bold text-[#757a71] mt-1">脂肪</span>
                </div>
            </div>

            <!-- AI 分析评价 -->
            <div class="bg-[#FDFCF7] dark:bg-[#252822] border border-[#f0f0eb] dark:border-[#2d302a] rounded-2xl p-6 mb-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-secondary-yellow"></div>
                <div class="flex gap-3 mb-2">
                    <span class="material-symbols-outlined text-yellow-600">auto_awesome</span>
                    <h3 class="font-bold text-lg">AI 营养师点评</h3>
                </div>
                <p class="text-[#757a71] dark:text-gray-300 leading-relaxed">
                    {{ $log->ai_analysis }}
                </p>
            </div>

            <!-- 底部操作栏 -->
            <div class="flex flex-col-reverse md:flex-row gap-4">
                <a href="{{ route('dashboard') }}" class="w-full md:w-auto px-8 py-4 rounded-2xl border-2 border-[#e0e2df] dark:border-[#2d302a] font-bold text-[#757a71] text-center hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    返回主页
                </a>

                <form action="{{ route('capture.destroy', $log) }}" method="POST" class="flex-1" onsubmit="return confirm('确定要删除这条记录吗？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 border border-red-100 py-4 rounded-2xl font-black text-center shadow-sm hover:bg-red-100 hover:text-red-700 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">delete</span>
                        删除此记录
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>