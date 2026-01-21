<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-background-light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>找回密码 - NutriSage AI</title>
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
        <!-- 品牌图标 (叶子) -->
        <div class="inline-flex items-center justify-center w-12 h-12 bg-primary rounded-xl text-white mb-4 shadow-lg shadow-primary/30">
            <span class="material-symbols-outlined text-2xl">eco</span>
        </div>
        <h1 class="text-2xl font-black text-gray-900">找回密码</h1>
        <p class="text-gray-500 text-sm mt-2 font-medium">输入您的注册邮箱，我们将发送重置链接</p>
    </div>

    @if (session('status'))
        <div class="mb-4 font-bold text-sm text-green-600 bg-green-50 p-4 rounded-xl">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-1">电子邮箱</label>
            <input type="email" name="email" id="email" required autofocus
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 text-gray-900 focus:border-primary focus:ring-primary focus:ring-2 transition-all font-medium placeholder-gray-400"
                   placeholder="name@example.com">
            @error('email')
            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-primary text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary/30 hover:bg-[#8a9e75] active:scale-[0.98] transition-all">
            发送重置链接
        </button>
    </form>

    <div class="mt-8 text-center">
        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-400 hover:text-primary transition-colors flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            返回登录
        </a>
    </div>
</div>

</body>
</html>