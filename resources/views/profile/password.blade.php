<x-app-layout>
    <x-slot name="title">修改密码 - NutriSage</x-slot>

    <!-- [UI修正] 增加 pb-4 -->
    <div class="max-w-xl mx-auto pb-4">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('profile') }}" class="w-10 h-10 rounded-full bg-white dark:bg-white/10 flex items-center justify-center border border-[#e0e2df] dark:border-[#2d302a] text-[#757a71]">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="text-3xl font-black text-[#141514] dark:text-white">账号安全</h1>
        </div>

        <div class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 border border-[#e0e2df] dark:border-[#2d302a] shadow-sm">
            <h2 class="text-xl font-bold mb-6">修改登录密码</h2>

            @if (session('status'))
                <div class="mb-6 bg-green-50 text-green-600 px-4 py-3 rounded-xl text-sm font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">当前密码</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                    @error('current_password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">新密码</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                    @error('password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">确认新密码</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                </div>

                <button type="submit" class="w-full bg-[#141514] dark:bg-white text-white dark:text-black font-black py-4 rounded-xl shadow-lg hover:opacity-90 transition-all text-lg">
                    更新密码
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
