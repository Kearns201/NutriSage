<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log; // [新增] 用于记录日志

class NewPasswordController extends Controller
{
    /**
     * 显示“忘记密码”页面（输入邮箱）
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * 发送重置链接邮件
     */
    public function store(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            // [架构修正] 尝试发送重置链接
            // 这里可能会因为 SMTP 网络不通、密码错误等抛出异常
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status == Password::RESET_LINK_SENT
                        ? back()->with('status', __($status))
                        : back()->withInput($request->only('email'))
                                ->withErrors(['email' => __($status)]);

        } catch (\Exception $e) {
            // [架构修正] 捕获所有异常，防止页面崩溃
            
            // 1. 记录详细的错误堆栈到 storage/logs/laravel.log，供管理员排查
            Log::error('邮件发送失败 [Password Reset]: ' . $e->getMessage());

            // 2. 区分环境返回错误信息
            // 生产环境(Production)只显示友好提示，开发环境(Local)可以带上一点调试信息
            $errorMessage = app()->isLocal() 
                ? '邮件服务连接失败 (调试模式): ' . $e->getMessage()
                : '系统邮件服务暂时繁忙，请稍后再试或联系管理员。';

            // 3. 优雅返回页面，保留用户输入的邮箱
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $errorMessage]);
        }
    }

    /**
     * 显示“重置密码”页面（输入新密码）
     */
    public function edit(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * 执行重置操作
     */
    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            // 验证 Token 并重置密码
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->setRememberToken(Str::random(60));

                    $user->save();

                    event(new PasswordReset($user));
                }
            );

            return $status == Password::PASSWORD_RESET
                        ? redirect()->route('login')->with('status', __($status))
                        : back()->withInput($request->only('email'))
                                ->withErrors(['email' => __($status)]);

        } catch (\Exception $e) {
             // 同样的异常处理逻辑，防止重置过程中的数据库或其他意外错误导致崩溃
             Log::error('密码重置失败 [Update]: ' . $e->getMessage());

             return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => '重置密码时发生系统错误，请重试。']);
        }
    }
}