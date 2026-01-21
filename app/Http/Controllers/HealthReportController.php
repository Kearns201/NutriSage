<?php

namespace App\Http\Controllers;

use App\Services\HealthService;
use App\Models\FoodLog; // [架构修正] 引入模型
use Illuminate\Http\Request;

class HealthReportController extends Controller
{
    /**
     * 显示历史饮食记录 (流水账)
     * [架构修正] 从 FoodCaptureController 迁移至此，符合读取职责
     */
    public function history()
    {
        $logs = FoodLog::where('user_id', auth()->id())
            ->orderBy('eaten_at', 'desc')
            ->paginate(10);

        return view('history', ['logs' => $logs]);
    }

    /**
     * 显示每周健康报告
     */
    public function weekly(HealthService $healthService)
    {
        $data = $healthService->getWeeklyReportData(auth()->user());

        return view('reports.weekly', $data);
    }
}