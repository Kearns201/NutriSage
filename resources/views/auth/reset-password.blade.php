<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-background-light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>设置新密码 - NutriSage AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { "primary": "#99ad85", "background-light": "#f8f9f6" },
                    fontFamily: { "display": ["Plus Jakarta Sans", "Noto Sans SC", "sans-serif"] },
                },
            },
        }
    </script>
</head>
<body class="h-full font-display flex items-center justify-center p-4">

<div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-10">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-primary rounded-xl text-white mb-4 shadow-lg shadow-primary/30">
            <span class="material-symbols-outlined text-2xl">lock_reset</span>
        </div>
        <h1 class="text-2xl font-black text-gray-900">设置新密码</h1>
        <p class="text-gray-500 text-sm mt-2 font-medium">请输入您的新密码以完成重置</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-1">电子邮箱</label>
            <input type="email" name="email" id="email" value="{{ old('email', $request->email) }}" required readonly
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-100 text-gray-500 font-medium cursor-not-allowed">
            @error('email')
            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-1">新密码</label>
            <input type="password" name="password" id="password" required autofocus
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 text-gray-900 focus:border-primary focus:ring-primary focus:ring-2 transition-all font-medium"
                   placeholder="••••••••">
            @error('password')
            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">确认新密码</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 text-gray-900 focus:border-primary focus:ring-primary focus:ring-2 transition-all font-medium"
                   placeholder="••••••••">
        </div>

        <button type="submit" class="w-full bg-primary text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary/30 hover:bg-[#8a9e75] active:scale-[0.98] transition-all">
            重置并登录
        </button>
    </form>
</div>

</body>
</html>