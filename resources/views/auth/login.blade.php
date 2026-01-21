<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-background-light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - NutriSage AI</title>

    <!-- Fonts & Scripts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;700;900&display=swap" rel="stylesheet">
    <!-- [修正] 补充 Material Symbols 图标库，否则叶子图标无法显示 -->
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
        <!-- 
            [修正] 图标替换
            保持容器样式完全不变 (inline-flex ... shadow-primary/30)
            将 SVG 加号 替换为 Material Symbol 'eco' (叶子)
        -->
        <div class="inline-flex items-center justify-center w-12 h-12 bg-primary rounded-xl text-white mb-4 shadow-lg shadow-primary/30">
            <span class="material-symbols-outlined text-2xl">eco</span>
        </div>
        <h1 class="text-2xl font-black text-gray-900">欢迎回来</h1>
        <p class="text-gray-500 text-sm mt-2 font-medium">请登录您的 NutriSage 账号</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-1">电子邮箱</label>
            <input type="email" name="email" id="email" required
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 text-gray-900 focus:border-primary focus:ring-primary focus:ring-2 transition-all font-medium placeholder-gray-400"
                   placeholder="name@example.com">
            @error('email')
            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-1">密码</label>
            <input type="password" name="password" id="password" required
                   class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 text-gray-900 focus:border-primary focus:ring-primary focus:ring-2 transition-all font-medium"
                   placeholder="••••••••">
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-500 font-bold">记住我</label>
            </div>
            <a href="{{ route('password.request') }}" class="text-sm font-bold text-primary hover:underline">忘记密码?</a>
        </div>

        <button type="submit" class="w-full bg-primary text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary/30 hover:bg-[#8a9e75] active:scale-[0.98] transition-all">
            立即登录
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-xs text-gray-400 font-medium">还没有账号？请联系管理员注册。</p>
    </div>
</div>

</body>
</html>