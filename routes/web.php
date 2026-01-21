<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodCaptureController;
use App\Http\Controllers\HealthReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LocaleController; // 确保引入语言控制器

/*
|--------------------------------------------------------------------------
| Web Routes (扁平化稳定版)
|--------------------------------------------------------------------------
*/

// ========================================================================
// 全局路由
// ========================================================================

// 根路径：自动判断跳转
Route::get('/', function () {
    return Auth::check() ? to_route('dashboard') : to_route('login');
})->name('root');

// 语言切换 (Dashboard 顶部按钮)
Route::get('locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');


// ========================================================================
// 访客路由 (Guest)
// ========================================================================
Route::middleware('guest')->group(function () {
    // 登录
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');

    // 找回密码
    Route::get('/forgot-password', [NewPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [NewPasswordController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'update'])->name('password.store');
});


// ========================================================================
// 认证用户路由 (Auth)
// ========================================================================
Route::middleware('auth')->group(function () {

    // 退出登录
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // 仪表盘
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- 食物识别与记录 (Capture) ---
    // 显式定义每个路由，不使用 prefix 嵌套，防止混淆
    Route::get('/capture', [FoodCaptureController::class, 'create'])->name('capture.create');
    Route::post('/capture', [FoodCaptureController::class, 'store'])->name('capture.store');
    Route::get('/capture/{id}', [FoodCaptureController::class, 'show'])->name('capture.show');
    Route::delete('/capture/{id}', [FoodCaptureController::class, 'destroy'])->name('capture.destroy');

    // --- 历史与报表 (History) ---
    // 修复查看全部报错的问题
    Route::get('/history', [HealthReportController::class, 'history'])->name('history');
    Route::get('/reports/weekly', [HealthReportController::class, 'weekly'])->name('reports.weekly');

    // --- 个人中心 (Profile) ---
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // 兼容路由：防止视图中使用 profile.index
    Route::get('/profile/index', [ProfileController::class, 'show'])->name('profile.index');

    // --- 密码修改 (Logged In) ---
    Route::get('/profile/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');


    // ====================================================================
    // 管理员后台 (Admin)
    // ====================================================================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // 后台首页
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // 用户创建
        Route::get('/users/create', [AdminController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminController::class, 'store'])->name('users.store');

        // 用户编辑
        Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');

        // 用户操作
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{user}/password', [AdminController::class, 'resetPassword'])->name('users.password');
    });
});
