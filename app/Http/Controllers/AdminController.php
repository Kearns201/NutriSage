<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password; // [新增]
use Illuminate\Support\Str; // [新增]
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * 管理后台首页
     */
    public function index()
    {
        $users = User::with('profile')->latest()->paginate(10);
        return view('admin.dashboard', compact('users'));
    }

    /**
     * 显示创建用户表单
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * 保存新用户 (邀请模式)
     */
    public function store(Request $request)
    {
        // 1. 验证 (不需要密码)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'is_admin' => ['boolean'],
        ]);

        // 2. 创建用户 (生成随机密码，因为用户需要通过邮件设置密码)
        // 使用 Str::random(32) 确保没人能猜到初始密码
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(Str::random(32)), 
            'is_admin' => $request->boolean('is_admin', false),
        ]);

        // 3. 发送重置密码邮件 (邀请函)
        // 这会触发 NewPasswordController 中处理的发送逻辑
        try {
            $status = Password::sendResetLink(['email' => $user->email]);
            $msg = $status == Password::RESET_LINK_SENT 
                ? "用户 {$user->name} 创建成功！邀请邮件已发送至邮箱。" 
                : "用户创建成功，但邮件发送失败。请手动重置密码。";
        } catch (\Exception $e) {
            $msg = "用户创建成功，但邮件服务异常: " . $e->getMessage();
        }

        return redirect()->route('admin.dashboard')->with('status', $msg);
    }

    /**
     * [新增] 显示编辑表单
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * [新增] 更新用户资料
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'is_admin' => ['boolean'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->boolean('is_admin', false),
        ]);

        return redirect()->route('admin.dashboard')->with('status', "用户 {$user->name} 的资料已更新。");
    }

    /**
     * 重置密码 (管理员手动强制重置)
     */
    public function resetPassword(Request $request, User $user)
    {
        // ... 保持原有逻辑不变
        // 为了节省篇幅，此处省略，保持你原来文件中的内容即可
        $request->validate([
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $user->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        return back()->with('status', "用户 {$user->name} 的密码已重置。");
    }

    /**
     * 删除用户
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', '您不能删除自己的管理员账号。');
        }

        // 建议此处调用 Service 层处理级联删除 (图片等)
        // (new \App\Services\AdminService())->deleteUserWithAssets($user);
        $user->delete();

        return back()->with('status', "用户 {$user->name} 已删除。");
    }
}