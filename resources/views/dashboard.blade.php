<x-app-layout>
    <x-slot name="title">控制面板 - NutriSage</x-slot>

    <!-- Header -->
    <header class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 md:mb-12 gap-4">
        <div class="space-y-1">
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#141514] dark:text-white">
                早上好，{{ $user['name'] }}
            </h2>
            <p class="text-base md:text-lg text-[#757a71]">
                {{ now()->format('m月d日，l') }} — 保持健康心态。
            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('history') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-xl border border-[#e0e2df] dark:border-[#2d302a] font-bold text-sm hover:bg-background-light dark:hover:bg-white/5 transition-colors">
                <span class="material-symbols-outlined text-lg">history</span>
                查看历史
            </a>
            <div class="md:hidden size-10 rounded-full bg-cover bg-center border-2 border-primary" 
                 style="background-image: url('{{ $user['avatar'] }}');"></div>
        </div>
    </header>

    <div class="grid grid-cols-12 gap-8 pb-4">
        
        <!-- 卡路里大卡片 -->
        <div class="col-span-12 xl:col-span-7 bg-[#fbfbf9] dark:bg-[#1e201c] rounded-[2rem] p-6 md:p-10 flex flex-col items-center relative overflow-hidden shadow-xl ring-1 ring-black/5 border border-[#e0e2df] dark:border-[#2d302a]">
            <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
                <span class="material-symbols-outlined text-9xl">filter_vintage</span>
            </div>
            
            <h3 class="text-xl font-bold mb-8 self-start">今日热量剩余</h3>
            
            <div class="relative flex items-center justify-center my-4">
                <x-circular-progress 
                    :percentage="$calories['percentage']" 
                    :size="280" 
                    :strokeWidth="24"
                    :hide-text="true" 
                />
                
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <p class="text-6xl font-black text-[#141514] dark:text-white leading-tight tracking-tight">{{ $calories['remaining'] }}</p>
                    <p class="text-[#757a71] font-bold text-lg mt-1">千卡 剩余</p>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-center gap-16">
                <div class="flex flex-col items-center gap-1">
                    <p class="text-xs md:text-sm font-bold text-[#757a71] tracking-wider uppercase">目标摄入</p>
                    <p class="text-xl md:text-2xl font-black">{{ $calories['target'] }}</p>
                </div>
                <div class="w-px h-12 bg-[#e0e2df] dark:bg-[#2d302a]"></div>
                <div class="flex flex-col items-center gap-1">
                    <p class="text-xs md:text-sm font-bold text-[#757a71] tracking-wider uppercase">已摄入</p>
                    <p class="text-xl md:text-2xl font-black text-primary">{{ $calories['consumed'] }}</p>
                </div>
            </div>
        </div>

        <!-- 右侧栏 -->
        <div class="col-span-12 xl:col-span-5 space-y-8 flex flex-col">
            <!-- 宏量营养素 -->
            <div class="grid grid-cols-3 gap-4">
                @foreach($macros as $key => $data)
                    <div class="bg-white dark:bg-[#1e201c] border border-[#e0e2df] dark:border-[#2d302a] rounded-2xl p-4 text-center shadow-xl ring-1 ring-black/5">
                        <p class="text-xs font-bold text-[#757a71] mb-2 uppercase tracking-wide">{{ $key }}</p>
                        <p class="text-xl font-black">{{ $data['current'] }}<span class="text-sm font-bold text-[#757a71] ml-0.5">{{ $data['unit'] }}</span></p>
                        <p class="text-[10px] font-bold {{ str_starts_with($data['trend'], '+') ? 'text-green-600' : 'text-red-500' }} mt-1">
                            {{ $data['trend'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            <!-- 最近记录 -->
            <div class="bg-white dark:bg-[#1e201c] rounded-[2rem] p-6 border border-[#e0e2df] dark:border-[#2d302a] shadow-xl ring-1 ring-black/5">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">今日记录</h3>
                    <a class="text-sm font-bold text-primary hover:underline" href="{{ route('history') }}">查看全部</a>
                </div>
                
                @if(empty($recent_meals))
                    <div class="text-center py-8 text-gray-400 text-sm">今日暂无记录</div>
                @else
                    <div class="space-y-4">
                        @foreach($recent_meals as $meal)
                            <a href="{{ route('capture.show', $meal['id']) }}" class="flex items-center gap-4 p-3 rounded-2xl hover:bg-background-light dark:hover:bg-white/5 transition-colors cursor-pointer group">
                                <div class="w-16 h-16 rounded-xl bg-cover bg-center bg-no-repeat overflow-hidden border border-[#e0e2df] dark:border-[#2d302a] shrink-0" 
                                     style="background-image: url('{{ $meal['image'] }}');">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold truncate dark:text-white">{{ $meal['name'] }}</p>
                                    <p class="text-xs text-[#757a71]">{{ $meal['type'] }} • {{ $meal['time'] }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-bold text-primary">{{ $meal['calories'] }} <span class="text-xs">kcal</span></p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- AI 膳食建议 -->
            <!-- 
                [UI修正] 
                移除了 overflow-y-auto, max-h-[300px] 和 custom-scrollbar。
                卡片现在会根据内容自动延伸高度，不再显示内部滚动条。
            -->
            <div class="bg-white dark:bg-[#1e201c] rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] shadow-xl ring-1 ring-black/5 overflow-hidden">
                <!-- 头部 -->
                <div class="flex items-center gap-2 p-6 pb-2">
                    <span class="material-symbols-outlined text-primary">auto_awesome</span>
                    <h3 class="text-lg font-bold">AI 膳食建议</h3>
                </div>
                
                <!-- 内容列表 -->
                <div class="space-y-3 px-6 pb-6">
                    @foreach($suggestions as $suggestion)
                        <div class="p-4 rounded-xl border border-transparent w-full
                            {{ $suggestion['type'] == 'add' ? 'bg-orange-50 text-orange-800 border-orange-100' : '' }}
                            {{ $suggestion['type'] == 'reduce' ? 'bg-red-50 text-red-800 border-red-100' : '' }}
                            {{ $suggestion['type'] == 'perfect' ? 'bg-green-50 text-green-800 border-green-100' : '' }}
                        ">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-black uppercase tracking-wider opacity-70">{{ $suggestion['category'] }}</span>
                                @if($suggestion['type'] == 'add')
                                    <span class="material-symbols-outlined text-sm">add_circle</span>
                                @elseif($suggestion['type'] == 'reduce')
                                    <span class="material-symbols-outlined text-sm">do_not_disturb_on</span>
                                @else
                                    <span class="material-symbols-outlined text-sm">check_circle</span>
                                @endif
                            </div>
                            <p class="font-bold text-sm mb-1">{{ $suggestion['message'] }}</p>
                            <p class="text-xs opacity-80 leading-relaxed">{{ $suggestion['items'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>