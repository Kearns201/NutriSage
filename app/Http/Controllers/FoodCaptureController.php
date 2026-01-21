<?php

namespace App\Http\Controllers;

use App\Models\FoodLog;
use App\Services\AIService;
use App\Services\HealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FoodCaptureController extends Controller
{
    protected $aiService;
    protected $healthService;

    public function __construct(AIService $aiService, HealthService $healthService)
    {
        $this->aiService = $aiService;
        $this->healthService = $healthService;
    }

    /**
     * 显示上传/拍照页面
     */
    public function create()
    {
        return view('capture.create');
    }

    /**
     * 处理图片上传与识别
     */
    public function store(Request $request)
    {
        // 1. 基础验证
        $request->validate([
            'photo' => 'required|image|max:10240', // Max 10MB
            'meal_type' => 'required|in:breakfast,lunch,dinner,snack',
        ]);

        $user = Auth::user();
        $file = $request->file('photo');

        // 2. 存储图片
        // 路径格式: captures/user_id/filename.jpg
        $path = $file->store("captures/{$user->id}", 'public');
        $fullPath = Storage::disk('public')->path($path);

        // 3. 调用 AI 分析 (阿里云 Qwen-VL)
        try {
            // [修正点] 方法名改为 analyzeFood，且传入 true 表示本地路径
            $analysis = $this->aiService->analyzeFood($fullPath, true);

            // 记录日志以便调试
            Log::info('AI Analysis Result:', $analysis);

        } catch (\Exception $e) {
            Log::error('AI Service Failed: ' . $e->getMessage());
            // 如果 AI 失败，给一个友好的错误提示，而不是 500 页面
            return back()->withErrors(['photo' => 'AI 识别服务暂时繁忙，请稍后重试。(' . $e->getMessage() . ')']);
        }

        // 4. 检查是否识别失败 (根据 mockError 返回结构)
        if (isset($analysis['food_name']) && $analysis['food_name'] === '识别失败') {
            return back()->withErrors(['photo' => '无法识别该图片中的食物，请确保图片清晰且包含食物。']);
        }

        // 5. 保存记录 (注意字段映射)
        $log = FoodLog::create([
            'user_id' => $user->id,
            'image_path' => $path,
            'meal_type' => $request->meal_type,

            // [修正点] 字段映射适配 AIService 的返回结构
            'food_name' => $analysis['food_name'] ?? '未知食物',
            'calories' => $analysis['calories'] ?? 0,

            // 确保 nutrients 是 JSON 格式 (Model 中应有 casts，但这里显式处理更安全)
            'nutrients' => $analysis['nutrients'] ?? ['protein'=>0, 'carbs'=>0, 'fat'=>0],

            // 映射 analysis -> ai_analysis
            'ai_analysis' => $analysis['analysis'] ?? '暂无评价',

            // 映射 health_score -> health_score
            'health_score' => $analysis['health_score'] ?? 60,

            'eaten_at' => now(),
        ]);

        return redirect()->route('capture.show', $log->id);
    }

    /**
     * 显示识别结果详情
     */
    public function show($id)
    {
        $log = FoodLog::findOrFail($id);
        $user = Auth::user();

        // 权限检查：
        // 1. 记录必须属于当前用户
        // 2. 或者当前用户是管理员 (is_admin)
        if ($log->user_id !== $user->id && !$user->is_admin) {
            abort(403, "Unauthorized: Record belongs to User {$log->user_id}, but you are User {$user->id}");
        }

        return view('capture.show', compact('log'));
    }

    /**
     * 删除记录
     */
    public function destroy($id)
    {
        $log = FoodLog::findOrFail($id);
        $user = Auth::user();

        // 权限检查
        if ($log->user_id !== $user->id && !$user->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        // 1. 删除物理文件
        if ($log->image_path && Storage::disk('public')->exists($log->image_path)) {
            Storage::disk('public')->delete($log->image_path);
        }

        // 2. 删除数据库记录
        $log->delete();

        return redirect()->route('dashboard')->with('status', '记录已删除。');
    }
}
