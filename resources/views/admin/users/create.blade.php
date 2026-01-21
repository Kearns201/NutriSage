<x-app-layout>
    <x-slot name="title">新增用户 - NutriSage Admin</x-slot>

    <!-- [UI修正] 将 pb-12 修改为 pb-4，向 Dashboard 看齐 -->
    <div class="max-w-2xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-full bg-white dark:bg-white/10 flex items-center justify-center border border-[#e0e2df] dark:border-[#2d302a] text-[#757a71]">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="text-3xl font-black text-[#141514] dark:text-white">新增用户</h1>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 md:p-10 border border-[#e0e2df] dark:border-[#2d302a] shadow-sm space-y-6">
            @csrf

            <!-- 提示信息 -->
            <div class="bg-blue-50 text-blue-700 p-4 rounded-xl flex items-start gap-3">
                <span class="material-symbols-outlined text-xl shrink-0">info</span>
                <div class="text-sm font-bold">
                    <p class="mb-1">邀请模式开启</p>
                    <p class="opacity-80 font-medium">系统将自动生成随机密码，并向该邮箱发送激活/重置密码链接。请确保邮箱地址准确。</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">用户名</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                @error('name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">电子邮箱</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_admin" id="is_admin" value="1" class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary">
                <label for="is_admin" class="text-sm font-bold text-[#141514] dark:text-white select-none cursor-pointer">设为管理员 (Admin)</label>
            </div>

            <button type="submit" class="w-full bg-[#141514] dark:bg-white text-white dark:text-black font-black py-4 rounded-xl shadow-lg hover:scale-[1.01] active:scale-[0.99] transition-all text-lg mt-4">
                创建并发送邀请
            </button>
        </form>
    </div>
</x-app-layout>
