<?php

namespace App\Services;

use App\Models\User;
use App\Models\FoodLog;
use App\Models\UserProfile;
use Carbon\Carbon;

class HealthService
{
    /**
     * 获取用户今日的详细健康仪表盘数据 (DTO)
     */
    public function getDailyDashboardData(User $user): array
    {
        $today = Carbon::today();
        $profile = $user->profile ?? new UserProfile([
            'target_daily_calories' => 2000, 
            'target_macros' => ['protein' => 100, 'fat' => 60, 'carbs' => 250]
        ]);

        $logs = FoodLog::where('user_id', $user->id)
            ->whereDate('eaten_at', $today)
            ->get();

        $consumedCalories = $logs->sum('calories');
        $consumedMacros = ['protein' => 0, 'fat' => 0, 'carbs' => 0];
        
        foreach ($logs as $log) {
            $nutrients = $this->parseNutrients($log->nutrients);
            $consumedMacros['protein'] += ($nutrients['protein'] ?? 0);
            $consumedMacros['fat'] += ($nutrients['fat'] ?? 0);
            $consumedMacros['carbs'] += ($nutrients['carbs'] ?? 0);
        }

        $targetCalories = $profile->target_daily_calories ?? 2000;
        $remaining = $targetCalories - $consumedCalories;
        $percentage = $targetCalories > 0 ? min(100, round(($consumedCalories / $targetCalories) * 100)) : 0;
        
        $suggestions = $this->generateDietarySuggestions($consumedMacros, $profile->target_macros ?? []);

        return [
            'user' => [
                'name' => $user->name,
                'avatar' => $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=99ad85&color=fff',
            ],
            'calories' => [
                'target' => $targetCalories,
                'consumed' => $consumedCalories,
                'remaining' => $remaining,
                'percentage' => $percentage,
            ],
            'macros' => [
                'protein' => [
                    'current' => $consumedMacros['protein'], 
                    'target' => $profile->target_macros['protein'] ?? 100,
                    'unit' => 'g',
                    'trend' => $this->calculateTrend($consumedMacros['protein'], $profile->target_macros['protein'] ?? 100)
                ],
                'carbs' => [
                    'current' => $consumedMacros['carbs'], 
                    'target' => $profile->target_macros['carbs'] ?? 250,
                    'unit' => 'g',
                    'trend' => $this->calculateTrend($consumedMacros['carbs'], $profile->target_macros['carbs'] ?? 250)
                ],
                'fat' => [
                    'current' => $consumedMacros['fat'], 
                    'target' => $profile->target_macros['fat'] ?? 60,
                    'unit' => 'g',
                    'trend' => $this->calculateTrend($consumedMacros['fat'], $profile->target_macros['fat'] ?? 60)
                ],
            ],
            'suggestions' => $suggestions,
            'recent_meals' => $logs->sortByDesc('eaten_at')->take(3)->map(function($log) {
                return [
                    'id' => $log->id,
                    'name' => $log->food_name,
                    'type' => $this->translateMealType($log->meal_type),
                    'time' => Carbon::parse($log->eaten_at)->format('H:i'),
                    'calories' => $log->calories,
                    // [架构修正] 使用 public_image 访问器
                    'image' => $log->public_image,
                ];
            })->values()->toArray()
        ];
    }

    protected function generateDietarySuggestions($current, $target): array
    {
        $suggestions = [];
        $target = array_merge(['protein' => 100, 'carbs' => 250, 'fat' => 60], $target ?? []);

        $pRatio = $target['protein'] > 0 ? $current['protein'] / $target['protein'] : 1;
        if ($pRatio < 0.8) {
            $suggestions[] = ['type' => 'add', 'category' => '蛋白质', 'message' => '蛋白质摄入不足', 'items' => '建议补充：鸡胸肉、深海鱼、虾仁、希腊酸奶或豆腐。'];
        } elseif ($pRatio > 1.2) {
            $suggestions[] = ['type' => 'reduce', 'category' => '蛋白质', 'message' => '蛋白质摄入偏高', 'items' => '建议减少红肉摄入，避免肾脏负担。'];
        }

        $cRatio = $target['carbs'] > 0 ? $current['carbs'] / $target['carbs'] : 1;
        if ($cRatio < 0.8) {
            if (now()->hour > 16) {
                $suggestions[] = ['type' => 'add', 'category' => '碳水', 'message' => '能量补充建议', 'items' => '晚餐可适量摄入：红薯、玉米、糙米饭或荞麦面。'];
            }
        } elseif ($cRatio > 1.1) {
            $suggestions[] = ['type' => 'reduce', 'category' => '碳水', 'message' => '碳水超标预警', 'items' => '请控制主食分量，避免摄入含糖饮料和精制甜点。'];
        }

        $fRatio = $target['fat'] > 0 ? $current['fat'] / $target['fat'] : 1;
        if ($fRatio < 0.7) {
             $suggestions[] = ['type' => 'add', 'category' => '脂肪', 'message' => '优质脂肪不足', 'items' => '适量补充：牛油果、坚果（核桃/杏仁）或在沙拉中加橄榄油。'];
        } elseif ($fRatio > 1.1) {
            $suggestions[] = ['type' => 'reduce', 'category' => '脂肪', 'message' => '脂肪摄入过量', 'items' => '避免油炸食品，减少肥肉和奶油制品的摄入。'];
        }

        if (empty($suggestions)) {
            $suggestions[] = ['type' => 'perfect', 'category' => '综合', 'message' => '营养均衡', 'items' => '您的饮食结构非常完美，请继续保持！'];
        }

        return $suggestions;
    }

    public function getWeeklyReportData(User $user): array
    {
        $end = Carbon::today();
        $start = Carbon::today()->subDays(6);

        $logs = FoodLog::where('user_id', $user->id)
            ->whereDate('eaten_at', '>=', $start)
            ->whereDate('eaten_at', '<=', $end)
            ->get();

        $dailyStats = [];
        $period = new \DatePeriod($start, new \DateInterval('P1D'), $end->copy()->addDay());
        
        $totalCalories = 0;
        $totalProtein = 0;
        $totalCarbs = 0;
        $totalFat = 0;
        $daysLogged = 0;

        foreach ($period as $date) {
            $dateKey = $date->format('Y-m-d');
            $dayLogs = $logs->filter(function ($log) use ($dateKey) {
                return $log->eaten_at->format('Y-m-d') === $dateKey;
            });

            $dayCalories = (float) $dayLogs->sum('calories');
            
            if ($dayLogs->isNotEmpty()) {
                $daysLogged++;
                $totalCalories += $dayCalories;
                foreach ($dayLogs as $log) {
                    $n = $this->parseNutrients($log->nutrients);
                    $totalProtein += ($n['protein'] ?? 0);
                    $totalCarbs += ($n['carbs'] ?? 0);
                    $totalFat += ($n['fat'] ?? 0);
                }
            }

            $dailyStats[] = [
                'date' => $date->format('m-d'),
                'day_name' => $this->translateDayName($date->format('l')),
                'calories' => $dayCalories,
                'has_data' => $dayLogs->isNotEmpty()
            ];
        }

        $avgCalories = $daysLogged > 0 ? round($totalCalories / $daysLogged) : 0;
        
        $profile = $user->profile;
        $targetCalories = (float) ($profile->target_daily_calories ?? 2000);

        $caloriesArray = array_column($dailyStats, 'calories');
        $allValues = !empty($caloriesArray) ? array_merge($caloriesArray, [$targetCalories]) : [$targetCalories];
        
        $maxVal = max($allValues);
        $maxVal = ($maxVal > 0 ? $maxVal : 2000) * 1.2;
        
        $points = [];
        $chartWidth = 100;
        $step = $chartWidth / 6;
        
        foreach ($dailyStats as $index => $stat) {
            $x = $index * $step;
            $cal = (float) $stat['calories'];
            $y = 100 - (($cal / $maxVal) * 100); 
            $points[] = "$x,$y";
        }
        $chartPoints = implode(' ', $points);

        return [
            'period' => $start->format('m.d') . ' - ' . $end->format('m.d'),
            'avg_calories' => $avgCalories,
            'total_calories' => $totalCalories,
            'target_calories' => $targetCalories,
            'compliance_rate' => $targetCalories > 0 ? round(($avgCalories / $targetCalories) * 100) : 0,
            'chart_data' => [
                'points' => $chartPoints,
                'daily' => $dailyStats,
                'max_val' => $maxVal
            ],
            'macros' => [
                'protein' => $daysLogged > 0 ? round($totalProtein / $daysLogged) : 0,
                'carbs' => $daysLogged > 0 ? round($totalCarbs / $daysLogged) : 0,
                'fat' => $daysLogged > 0 ? round($totalFat / $daysLogged) : 0,
            ]
        ];
    }

    protected function parseNutrients($data): array
    {
        if (is_array($data)) return $data;
        if (is_string($data)) {
            $decoded = json_decode($data, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }

    protected function calculateTrend($current, $target): string
    {
        if ($target == 0) return '+0%';
        $diff = (($current - $target) / $target) * 100;
        return ($diff > 0 ? '+' : '') . round($diff) . '%';
    }

    protected function translateMealType($type)
    {
        $map = ['breakfast' => '早餐', 'lunch' => '午餐', 'dinner' => '晚餐', 'snack' => '加餐'];
        return $map[$type] ?? $type;
    }

    protected function translateDayName($englishName)
    {
        $map = [
            'Monday' => '周一', 'Tuesday' => '周二', 'Wednesday' => '周三',
            'Thursday' => '周四', 'Friday' => '周五', 'Saturday' => '周六', 'Sunday' => '周日'
        ];
        return $map[$englishName] ?? $englishName;
    }
}