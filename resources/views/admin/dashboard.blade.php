<x-app-layout>
    <x-slot name="title">系统管理 - NutriSage</x-slot>

    <!-- [UI修正] 修改 pb-12 为 pb-4 -->
    <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">

        <!-- 顶部 Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-[#141514] dark:text-white">用户管理后台</h1>
                <p class="text-[#757a71]">管理所有注册用户、数据与安全设置</p>
            </div>

            <div class="flex items-center justify-between w-full md:w-auto gap-3">
                <a href="{{ route('dashboard') }}" class="h-10 px-4 border-2 border-[#e0e2df] dark:border-[#2d302a] text-[#757a71] rounded-xl text-sm font-bold hover:bg-gray-50 dark:hover:bg-white/5 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    <span>返回前台</span>
                </a>

                <a href="{{ route('admin.users.create') }}" class="h-10 px-4 bg-[#141514] dark:bg-white text-white dark:text-black rounded-xl text-sm font-bold shadow-lg hover:scale-105 transition-transform flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">add</span>
                    <span>新增用户</span>
                </a>
            </div>
        </div>

        <!-- 状态通知 -->
        @if (session('status'))
            <div class="mb-6 bg-green-50 text-green-700 px-4 py-4 rounded-2xl border border-green-100 flex items-center gap-3 animate-pulse">
                <span class="material-symbols-outlined">check_circle</span>
                <span class="font-bold">{{ session('status') }}</span>
            </div>
        @endif

        <!-- 用户列表表格 -->
        <div class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] border border-[#e0e2df] dark:border-[#2d302a] overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-[#f8f9f6] dark:bg-white/5 text-[#757a71] text-xs uppercase tracking-wider border-b border-[#e0e2df] dark:border-[#2d302a]">
                        <th class="p-6 font-bold whitespace-nowrap">用户</th>
                        <th class="p-6 font-bold hidden md:table-cell whitespace-nowrap">身体数据</th>
                        <th class="p-6 font-bold hidden sm:table-cell whitespace-nowrap">注册时间</th>
                        <th class="p-6 font-bold text-right whitespace-nowrap">操作</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e0e2df] dark:divide-[#2d302a]">
                    @foreach ($users as $user)
                        <tr class="group hover:bg-gray-50 dark:hover:bg-white/5 transition-colors" x-data="{ showResetModal: false }">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 shrink-0 rounded-full bg-[#e8ede4] dark:bg-white/10 flex items-center justify-center text-[#4a4d46] dark:text-white font-black text-lg overflow-hidden border border-[#e0e2df] dark:border-[#2d302a]">
                                        @if($user->profile_photo_url)
                                            <img src="{{ $user->profile_photo_url }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($user->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-[#141514] dark:text-white flex items-center gap-2 text-base">
                                            {{ $user->name }}
                                            @if($user->is_admin)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] bg-black text-white leading-none">ADMIN</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-[#757a71] font-bold mt-0.5">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6 hidden md:table-cell">
                                @if($user->profile)
                                    <div class="text-sm">
                                        <span class="font-black text-[#141514] dark:text-white">{{ $user->profile->bmr }}</span> <span class="text-xs text-[#757a71]">BMR</span>
                                    </div>
                                    <div class="text-xs text-[#757a71] font-bold mt-1">
                                        {{ $user->profile->current_weight }}kg / {{ $user->profile->height_cm }}cm
                                    </div>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-white/5 text-xs font-bold text-gray-400">未设置</span>
                                @endif
                            </td>
                            <td class="p-6 hidden sm:table-cell text-sm text-[#757a71] font-bold whitespace-nowrap">
                                {{ $user->created_at->format('Y-m-d') }}
                            </td>
                            <td class="p-6 text-right relative">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center text-[#757a71] hover:bg-blue-50 hover:text-blue-600 transition-colors" title="编辑资料">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <button @click="showResetModal = true" class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center text-[#757a71] hover:bg-yellow-50 hover:text-yellow-600 transition-colors" title="重置密码">
                                        <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('确定要彻底删除该用户吗？此操作无法撤销。');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center text-[#757a71] hover:bg-red-50 hover:text-red-600 transition-colors" title="彻底删除用户">
                                                <span class="material-symbols-outlined text-[20px]">delete_forever</span>
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-10 h-10 shrink-0"></div>
                                    @endif
                                </div>

                                <template x-teleport="body">
                                    <div x-show="showResetModal" style="display: none;"
                                         class="fixed inset-0 z-[100] flex items-center justify-center px-4"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         x-transition:leave="transition ease-in duration-200"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0">
                                        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showResetModal = false"></div>
                                        <div class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 w-full max-w-md shadow-2xl relative z-10 border border-[#e0e2df] dark:border-[#2d302a]"
                                             x-transition:enter="transition ease-out duration-300"
                                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave="transition ease-in duration-200"
                                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
                                            <div class="flex items-center gap-4 mb-6">
                                                <div class="w-12 h-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center">
                                                    <span class="material-symbols-outlined">lock_reset</span>
                                                </div>
                                                <div>
                                                    <h3 class="text-xl font-black text-[#141514] dark:text-white">重置密码</h3>
                                                    <p class="text-xs font-bold text-[#757a71]">用户: {{ $user->name }}</p>
                                                </div>
                                            </div>
                                            <form action="{{ route('admin.users.password', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <div class="space-y-4 mb-8">
                                                    <div>
                                                        <label class="block text-xs font-bold text-[#757a71] uppercase mb-2">新密码</label>
                                                        <input type="password" name="password" required minlength="8" class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-[#757a71] uppercase mb-2">确认新密码</label>
                                                        <input type="password" name="password_confirmation" required minlength="8" class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                                                    </div>
                                                </div>
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" @click="showResetModal = false" class="px-6 py-3 rounded-xl font-bold text-[#757a71] hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">取消</button>
                                                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#141514] dark:bg-white text-white dark:text-black font-black hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg">确认重置</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="p-6 border-t border-[#e0e2df] dark:border-[#2d302a]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
