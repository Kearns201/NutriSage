<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\FoodLog;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 全局注入侧边栏进度数据
        View::composer('layouts.app', function ($view) {
            $progress = 0;
            if (Auth::check()) {
                $user = Auth::user();
                $target = $user->profile->target_daily_calories ?? 2000;

                // 计算今日已摄入
                $consumed = FoodLog::where('user_id', $user->id)
                    ->whereDate('eaten_at', Carbon::today())
                    ->sum('calories');

                $progress = $target > 0 ? min(100, round(($consumed / $target) * 100)) : 0;
            }
            $view->with('sidebarProgress', $progress);
        });
    }
}
