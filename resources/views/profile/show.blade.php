<x-app-layout>
    <x-slot name="title">个人中心 - NutriSage</x-slot>

    <!-- 
        [UI修正] 
        1. max-w-7xl: 保持标准宽屏布局。
        2. px-4 sm:px-6 lg:px-8: 保持水平安全间距。
        3. pb-4: 底部间距。
    -->
    <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">
        
        <!-- 顶部个人信息卡片 -->
        <div class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 md:p-12 mb-8 border border-[#e0e2df] dark:border-[#2d302a] relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                <div class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-[#e8ede4] dark:border-[#2d302a] overflow-hidden shadow-xl shrink-0">
                    <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=99ad85&color=fff&size=256' }}" class="w-full h-full object-cover">
                </div>

                <div class="text-center md:text-left flex-1">
                    <h1 class="text-3xl font-black text-[#141514] dark:text-white mb-2">{{ $user->name }}</h1>
                    <p class="text-[#757a71] font-bold mb-4">{{ $user->email }}</p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-3">
                        <span class="px-4 py-1.5 rounded-full bg-secondary-yellow text-yellow-800 text-xs font-bold uppercase tracking-wider">高级会员</span>
                        <span class="px-4 py-1.5 rounded-full bg-[#e8ede4] dark:bg-white/10 text-[#757a71] text-xs font-bold">加入于 {{ $user->created_at->format('Y年m月') }}</span>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="px-6 py-3 rounded-xl border-2 border-[#e0e2df] dark:border-[#2d302a] font-bold text-[#757a71] hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">编辑资料</a>
            </div>
        </div>

        <!-- 身体数据网格 -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white dark:bg-[#1e201c] p-6 rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] text-center">
                <div class="w-12 h-12 mx-auto bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-4"><span class="material-symbols-outlined">monitor_weight</span></div>
                <p class="text-xs font-bold text-[#757a71] uppercase tracking-wide mb-1">当前体重</p>
                <p class="text-2xl font-black">{{ $stats['weight'] }} <span class="text-sm text-[#757a71] font-bold">kg</span></p>
            </div>
            <div class="bg-white dark:bg-[#1e201c] p-6 rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] text-center">
                <div class="w-12 h-12 mx-auto bg-green-50 text-green-500 rounded-full flex items-center justify-center mb-4"><span class="material-symbols-outlined">height</span></div>
                <p class="text-xs font-bold text-[#757a71] uppercase tracking-wide mb-1">身高</p>
                <p class="text-2xl font-black">{{ $stats['height'] }} <span class="text-sm text-[#757a71] font-bold">cm</span></p>
            </div>
            <div class="bg-white dark:bg-[#1e201c] p-6 rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] text-center">
                <div class="w-12 h-12 mx-auto bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mb-4"><span class="material-symbols-outlined">local_fire_department</span></div>
                <p class="text-xs font-bold text-[#757a71] uppercase tracking-wide mb-1">基础代谢 (BMR)</p>
                <p class="text-2xl font-black">{{ $stats['bmr'] }} <span class="text-sm text-[#757a71] font-bold">kcal</span></p>
            </div>
            <div class="bg-white dark:bg-[#1e201c] p-6 rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-primary/5 pointer-events-none"></div>
                <div class="w-12 h-12 mx-auto bg-primary text-white rounded-full flex items-center justify-center mb-4 relative z-10 shadow-lg shadow-primary/30"><span class="material-symbols-outlined">flag</span></div>
                <p class="text-xs font-bold text-[#757a71] uppercase tracking-wide mb-1 relative z-10">每日目标</p>
                <p class="text-2xl font-black text-primary relative z-10">{{ $stats['target'] }} <span class="text-sm text-[#757a71] font-bold">kcal</span></p>
            </div>
        </div>

        <!-- 账号操作 -->
        <div class="bg-white dark:bg-[#1e201c] rounded-[2rem] border border-[#e0e2df] dark:border-[#2d302a] overflow-hidden">
            <!-- 
                [隐形入口逻辑 - 严格模式]
                1. 第一次点击时：启动 1000ms 定时器。
                2. 每次点击：计数器 +1。
                3. 判断：如果在定时器结束前计数器达到 5，则跳转。
                4. 超时：1000ms 后自动重置计数器为 0。
            -->
            <div class="px-6 py-4 border-b border-[#e0e2df] dark:border-[#2d302a] flex items-center min-h-[56px] bg-gray-50/50 dark:bg-white/5 select-none"
                 x-data="{ count: 0, timer: null }"
                 @click="
                    if (count === 0) {
                        // 第一次点击，启动 1秒 倒计时窗口
                        timer = setTimeout(() => {
                            count = 0; // 超时重置
                        }, 1000);
                    }
                    count++;
                    
                    if (count >= 5) {
                        clearTimeout(timer); // 成功触发，清除定时器
                        window.location.href = '{{ route('admin.dashboard') }}';
                    }
                 ">
                <h3 class="font-bold text-lg text-[#757a71] cursor-default">账号设置</h3>
            </div>

            <div class="divide-y divide-[#e0e2df] dark:divide-[#2d302a]">
                <!-- 修改密码入口：严格对应 web.php 中的 password.edit -->
                <a href="{{ route('password.edit') }}" class="w-full text-left px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group min-h-[56px]">
                    <span class="font-bold text-[#141514] dark:text-white">修改登录密码</span>
                    <span class="material-symbols-outlined text-[#757a71] group-hover:translate-x-1 transition-transform">lock_reset</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-left px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group min-h-[56px]">
                        <span class="font-bold text-red-500">退出登录</span>
                        <span class="material-symbols-outlined text-[#757a71] group-hover:translate-x-1 transition-transform">logout</span>
                    </button>
                </form>
            </div>
        </div>
    
    </div> <!-- End of Layout Container -->
</x-app-layout>