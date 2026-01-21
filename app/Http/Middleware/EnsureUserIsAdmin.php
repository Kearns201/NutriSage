<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. 检查是否登录
        // 2. 检查 is_admin 字段
        if (!Auth::check() || !Auth::user()->is_admin) {
            // 如果不是管理员，中断请求并返回 403 禁止访问，或者重定向回首页
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}