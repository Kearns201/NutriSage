<?php

namespace App\Http\Controllers;

use App\Services\HealthService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index(HealthService $healthService)
    {
        // 1. 获取真实业务数据
        // 确保 HealthService 类中真的有 getDailyDashboardData 方法
        $data = $healthService->getDailyDashboardData(auth()->user());

        // 2. 汉化处理
        $macros = $data['macros'];
        $data['macros'] = [
            '蛋白质' => ['current' => $macros['protein']['current'], 'target' => $macros['protein']['target'], 'unit' => '克', 'trend' => $macros['protein']['trend']],
            '碳水'   => ['current' => $macros['carbs']['current'], 'target' => $macros['carbs']['target'], 'unit' => '克', 'trend' => $macros['carbs']['trend']],
            '脂肪'   => ['current' => $macros['fat']['current'], 'target' => $macros['fat']['target'], 'unit' => '克', 'trend' => $macros['fat']['trend']],
        ];

        return view('dashboard', $data);
    }
}
