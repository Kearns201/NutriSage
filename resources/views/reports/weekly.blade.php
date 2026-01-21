<x-app-layout>
    <x-slot name="title">每周报告 - NutriSage</x-slot>

    <!-- Header Area -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-[#141514] dark:text-white mb-2">每周健康总结</h1>
        <div class="flex items-center gap-2 text-[#757a71] font-bold text-sm">
            <span class="material-symbols-outlined text-lg">date_range</span>
            <span>{{ $period }}</span>
        </div>
    </div>

    <!-- 
        [布局修正]
        保留 pb-4 以维持基础呼吸感。
        移除了底部的物理占位符，与 Dashboard 保持一致。
    -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 pb-4">
        
        <!-- 左侧：主要图表 -->
        <div class="xl:col-span-2 space-y-8">
            
            <!-- 热量趋势卡片 -->
            <div class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 border border-[#e0e2df] dark:border-[#2d302a] relative overflow-hidden shadow-xl ring-1 ring-black/5">
                <div class="flex justify-between items-start mb-12 relative z-10">
                    <div>
                        <p class="text-xs font-bold text-[#757a71] uppercase tracking-wide mb-1">平均每日摄入</p>
                        <div class="flex items-baseline gap-2">
                            <h2 class="text-4xl font-black text-[#141514] dark:text-white">{{ $avg_calories }}</h2>
                            <span class="text-sm font-bold text-[#757a71]">kcal</span>
                        </div>
                    </div>
                    <div class="px-4 py-2 rounded-xl {{ $avg_calories <= $target_calories ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} font-bold text-xs flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">{{ $avg_calories <= $target_calories ? 'check' : 'warning' }}</span>
                        {{ $avg_calories <= $target_calories ? '达标' : '超标' }}
                    </div>
                </div>

                <!-- SVG 折线图 -->
                <div class="h-72 w-full relative">
                    <!-- 目标线 -->
                    @php 
                        $targetY = 100 - (($target_calories / $chart_data['max_val']) * 100); 
                    @endphp
                    <div class="absolute w-full border-t border-dashed border-primary z-0 flex items-center" style="top: {{ $targetY }}%">
                        <div class="bg-primary text-white text-[10px] font-bold px-2 py-0.5 rounded-full ml-auto translate-y-[-50%] shadow-sm">
                            目标 {{ $target_calories }}
                        </div>
                    </div>

                    <svg class="w-full h-full overflow-visible" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#99ad85" stop-opacity="0.4"/>
                                <stop offset="100%" stop-color="#99ad85" stop-opacity="0"/>
                            </linearGradient>
                            <filter id="dropShadow" x="-50%" y="-50%" width="200%" height="200%">
                                <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="rgba(153, 173, 133, 0.3)"/>
                            </filter>
                        </defs>
                        
                        <polygon points="0,100 {{ $chart_data['points'] }} 100,100" fill="url(#chartGradient)" />
                        
                        <polyline points="{{ $chart_data['points'] }}" 
                                  fill="none" 
                                  stroke="#99ad85" 
                                  stroke-width="2.5" 
                                  stroke-linecap="round" 
                                  stroke-linejoin="round" 
                                  filter="url(#dropShadow)"
                                  vector-effect="non-scaling-stroke" />
                        
                        @foreach($chart_data['daily'] as $index => $day)
                            @php
                                $x = $index * (100/6);
                                $y = 100 - (($day['calories'] / $chart_data['max_val']) * 100);
                            @endphp
                            <g class="group cursor-pointer">
                                <circle cx="{{ $x }}" cy="{{ $y }}" r="10" fill="transparent" />
                                <circle cx="{{ $x }}" cy="{{ $y }}" r="3" fill="#fff" stroke="#99ad85" stroke-width="2.5" vector-effect="non-scaling-stroke" class="transition-all duration-300 group-hover:r-5 group-hover:stroke-[4]" />
                                <g class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none" transform="translate(0, -10)">
                                    <rect x="{{ $x - 12 }}" y="{{ $y - 14 }}" width="24" height="12" rx="4" fill="#383D43" />
                                    <text x="{{ $x }}" y="{{ $y - 6 }}" font-size="4" fill="white" text-anchor="middle" font-weight="bold">{{ $day['calories'] }}</text>
                                </g>
                            </g>
                        @endforeach
                    </svg>

                    <div class="flex justify-between mt-4 text-[10px] font-bold text-[#757a71]/60 uppercase tracking-widest">
                        @foreach($chart_data['daily'] as $day)
                            <div class="text-center w-8">{{ $day['day_name'] }}</div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 营养结构分析 -->
            <div class="grid grid-cols-3 gap-3 md:gap-4">
                <!-- 蛋白质 -->
                <div class="bg-[#f8f9f6] dark:bg-white/5 p-4 md:p-6 rounded-[2rem] flex flex-col items-center justify-center text-center group hover:bg-white border border-transparent hover:border-[#e0e2df] transition-all shadow-sm hover:shadow-md">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-2 md:mb-3 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-xl md:text-2xl">egg_alt</span>
                    </div>
                    <!-- [文案修正] 增加“平均” -->
                    <p class="text-[10px] md:text-xs font-bold text-[#757a71] uppercase mb-0.5 md:mb-1">平均蛋白质</p>
                    <p class="text-sm md:text-xl font-black">{{ $macros['protein'] }}g</p>
                </div>
                
                <!-- 碳水 -->
                <div class="bg-[#f8f9f6] dark:bg-white/5 p-4 md:p-6 rounded-[2rem] flex flex-col items-center justify-center text-center group hover:bg-white border border-transparent hover:border-[#e0e2df] transition-all shadow-sm hover:shadow-md">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mb-2 md:mb-3 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-xl md:text-2xl">bakery_dining</span>
                    </div>
                    <!-- [文案修正] 增加“平均” -->
                    <p class="text-[10px] md:text-xs font-bold text-[#757a71] uppercase mb-0.5 md:mb-1">平均碳水</p>
                    <p class="text-sm md:text-xl font-black">{{ $macros['carbs'] }}g</p>
                </div>
                
                <!-- 脂肪 -->
                <div class="bg-[#f8f9f6] dark:bg-white/5 p-4 md:p-6 rounded-[2rem] flex flex-col items-center justify-center text-center group hover:bg-white border border-transparent hover:border-[#e0e2df] transition-all shadow-sm hover:shadow-md">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-2 md:mb-3 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-xl md:text-2xl">oil_barrel</span>
                    </div>
                    <!-- [文案修正] 增加“平均” -->
                    <p class="text-[10px] md:text-xs font-bold text-[#757a71] uppercase mb-0.5 md:mb-1">平均脂肪</p>
                    <p class="text-sm md:text-xl font-black">{{ $macros['fat'] }}g</p>
                </div>
            </div>

        </div>

        <!-- 右侧：AI 建议 -->
        <div class="bg-[#141514] dark:bg-black rounded-[2.5rem] p-8 text-white relative overflow-hidden flex flex-col shadow-2xl ring-1 ring-white/10">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            
            <div class="relative z-10">
                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-2xl">auto_awesome</span>
                </div>
                
                <h3 class="text-2xl font-bold mb-4">AI 营养师点评</h3>
                
                <div class="space-y-4 text-white/80 leading-relaxed text-sm">
                    <p>根据您本周的饮食记录，您的平均热量摄入为 <strong class="text-white">{{ $avg_calories }} kcal</strong>，
                    @if($avg_calories < $target_calories)
                        低于目标值，这是一个很好的减脂信号。
                    @else
                        略高于目标值，建议下周适当控制晚餐分量。
                    @endif
                    </p>

                    <p>
                    @if($macros['protein'] > 80)
                        蛋白质摄入充足，有利于肌肉维持。
                    @else
                        蛋白质摄入稍显不足，建议增加瘦肉、蛋奶的摄入。
                    @endif
                    </p>

                    <div class="p-4 bg-white/5 rounded-xl border border-white/10 mt-6">
                        <p class="text-xs font-bold text-primary uppercase mb-2">下周建议</p>
                        <p>尝试在早餐中加入更多全谷物，以提高饱腹感并稳定全天血糖水平。</p>
                    </div>
                </div>
            </div>

            <div class="mt-auto pt-8 relative z-10">
                <button class="w-full py-4 bg-white text-black font-black rounded-xl hover:bg-gray-100 transition-colors shadow-lg">
                    制定下周计划
                </button>
            </div>
        </div>
        
        <!-- [架构修正] 已移除底部的 h-24 占位符 -->
    </div>
</x-app-layout>