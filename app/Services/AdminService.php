<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Exception;

class AdminService
{
    /**
     * 获取用户列表（分页）
     */
    public function getAllUsers(int $perPage = 10)
    {
        return User::with('profile')->latest()->paginate($perPage);
    }

    /**
     * 强制重置用户密码
     */
    public function resetUserPassword(User $user, string $newPassword): void
    {
        $user->forceFill([
            'password' => Hash::make($newPassword),
        ])->save();
    }

    /**
     * 彻底删除用户及其关联的所有数据（含物理文件）
     * 遵循 Zero-Hallucination Protocol: 必须清理 Storage 中的图片
     */
    public function deleteUserWithAssets(User $user): void
    {
        DB::transaction(function () use ($user) {
            // 1. 清理头像文件 (如果存在)
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // 2. 清理食物日志图片 (核心痛点：需要遍历所有记录)
            // 必须在删除 DB 记录前执行，否则查不到路径
            foreach ($user->foodLogs as $log) {
                if ($log->image_path) {
                    Storage::disk('public')->delete($log->image_path);
                }
            }

            // 3. 删除用户
            // 由于数据库外键通常设置为 ON DELETE CASCADE，
            // 删除 User 会自动删除 profile, food_logs, reports 等关联表记录。
            // 但为了保险，也可以手动调用关联删除。
            $user->delete();
        });
    }
}