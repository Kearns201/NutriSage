<x-app-layout>
    <x-slot name="title">编辑用户 - NutriSage Admin</x-slot>

    <!-- [UI修正] pb-12 -> pb-4 -->
    <div class="max-w-2xl mx-auto px-0 sm:px-6 lg:px-8 pb-4">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-full bg-white dark:bg-white/10 flex items-center justify-center border border-[#e0e2df] dark:border-[#2d302a] text-[#757a71]">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h1 class="text-3xl font-black text-[#141514] dark:text-white">编辑用户</h1>
                <p class="text-xs font-bold text-[#757a71] uppercase mt-1">ID: {{ $user->id }}</p>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-8 md:p-10 border border-[#e0e2df] dark:border-[#2d302a] shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">用户名</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                @error('name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">电子邮箱</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold transition-colors">
                @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_admin" id="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary">
                <label for="is_admin" class="text-sm font-bold text-[#141514] dark:text-white select-none cursor-pointer">设为管理员 (Admin)</label>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-[#141514] dark:bg-white text-white dark:text-black font-black py-4 rounded-xl shadow-lg hover:scale-[1.01] active:scale-[0.99] transition-all text-lg">
                    保存更改
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
