<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * 显示个人中心
     */
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile;

        // 如果没有 profile，给默认值防止报错，但在界面上可能显示为空
        return view('profile.show', [
            'user' => $user,
            'profile' => $profile,
            'stats' => [
                'weight' => $profile->current_weight ?? '--',
                'height' => $profile->height_cm ?? '--',
                'age' => $profile->age ?? '--',
                'bmr' => $profile->bmr ?? 1500,
                'target' => $profile->target_daily_calories ?? 2000,
            ]
        ]);
    }

    /**
     * 显示编辑表单
     */
    public function edit()
    {
        $user = Auth::user();
        // 确保 profile 存在，如果不存在则创建一个空的内存对象用于表单填充
        $profile = $user->profile ?? new UserProfile();

        // [架构修正] 反推逻辑：从数据库存储的计算结果，还原用户的“选择项”
        // 只有当 profile 真实存在且有有效 BMR 时才进行反推，否则保持 null (未选择状态)
        $derivedActivityLevel = null;
        $derivedDeficit = null;

        if ($profile->exists && $profile->bmr > 0) {
            // 1. 反推活动系数
            // 公式: active_energy = bmr * (level - 1)
            // 变换: level = (active_energy / bmr) + 1
            $calculatedLevel = ($profile->active_energy / $profile->bmr) + 1;

            // 匹配最接近的标准档位 (防止浮点数微小误差)
            $levels = [1.2, 1.375, 1.55, 1.725, 1.9];
            $derivedActivityLevel = $this->getClosest($calculatedLevel, $levels);

            // 2. 反推热量缺口
            // 公式: target = (bmr + active_energy) + deficit
            // 变换: deficit = target - (bmr + active_energy)
            $tdee = $profile->bmr + $profile->active_energy;
            $derivedDeficit = $profile->target_daily_calories - $tdee;
        }

        return view('profile.edit', compact('user', 'profile', 'derivedActivityLevel', 'derivedDeficit'));
    }

    /**
     * 更新资料并重算数据
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. 验证数据
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:10', 'max:100'],
            'gender' => ['required', 'in:male,female'],
            'height_cm' => ['required', 'numeric', 'min:50', 'max:250'],
            'current_weight' => ['required', 'numeric', 'min:20', 'max:300'],
            'activity_level' => ['required', 'numeric', 'in:1.2,1.375,1.55,1.725,1.9'],
            // 目标缺口：0=维持, -300=温和减脂, -500=标准减脂
            'calorie_deficit' => ['required', 'integer'],
            // [架构修正] 接收自定义 BMR 标识
            'is_custom_bmr' => ['nullable', 'boolean'],
            'bmr' => ['nullable', 'integer', 'min:500', 'max:5000'],
        ]);

        // 2. 更新 User 表 (基础信息)
        $user->update(['name' => $validated['name']]);

        // 3. 计算 BMR (Mifflin-St Jeor 公式) 或使用手动输入
        $isCustomBmr = $request->boolean('is_custom_bmr');

        if ($isCustomBmr && !empty($validated['bmr'])) {
            $bmr = $validated['bmr'];
        } else {
            $weight = $validated['current_weight'];
            $height = $validated['height_cm'];
            $age = $validated['age'];
            $gender = $validated['gender'];

            if ($gender === 'male') {
                $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
            } else {
                $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
            }
        }

        // 4. 计算 TDEE 和 目标热量
        $tdee = $bmr * $validated['activity_level'];
        $targetCalories = round($tdee + $validated['calorie_deficit']);

        // 确保最低摄入量不低于 1200 (安全线)
        $targetCalories = max(1200, $targetCalories);

        // 5. 更新或创建 Profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'age' => $validated['age'],
                'gender' => $validated['gender'],
                'height_cm' => $validated['height_cm'],
                'current_weight' => $validated['current_weight'],
                'bmr' => round($bmr),
                'is_custom_bmr' => $isCustomBmr,
                'active_energy' => round($tdee - $bmr), // 估算的活动消耗
                'target_daily_calories' => $targetCalories,
                // 默认宏量比例: 碳水 50%, 蛋白 30%, 脂肪 20%
                'target_macros' => [
                    'carbs' => round(($targetCalories * 0.5) / 4),
                    'protein' => round(($targetCalories * 0.3) / 4),
                    'fat' => round(($targetCalories * 0.2) / 9),
                ]
            ]
        );

        return to_route('profile')->with('status', '资料已更新，每日目标已重新计算！');
    }

    /**
     * 辅助函数：查找数组中最接近的值
     */
    private function getClosest($search, $arr) {
        $closest = null;
        foreach ($arr as $item) {
            if ($closest === null || abs($search - $closest) > abs($item - $search)) {
                $closest = $item;
            }
        }
        return $closest;
    }
}
