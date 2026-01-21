<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. 用户健康档案表 (扩展 users 表)
        // 存储体脂秤数据和用户设定的目标
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 基础生理数据 (来自体脂秤或手填)
            $table->decimal('current_weight', 5, 2)->comment('当前体重(kg)');
            $table->integer('height_cm')->comment('身高(cm)');
            $table->integer('age')->comment('年龄');
            $table->enum('gender', ['male', 'female', 'other'])->comment('性别');

            // 核心计算指标
            $table->integer('bmr')->default(1500)->comment('基础代谢率(来自体脂秤)');
            $table->integer('active_energy')->default(400)->comment('活动消耗(来自手环/估算)');

            // 目标设定
            // 逻辑: 推荐摄入 = BMR + Active - 减脂缺口(如500)
            // 这里存储用户最终确认的“建议每日摄入量”
            $table->integer('target_daily_calories')->comment('每日目标摄入(kcal)');
            $table->json('target_macros')->nullable()->comment('目标营养素配比 {protein: 120, fat: 60, carbs: 200}');

            $table->timestamps();
        });

        // 2. 食物记录表 (流水账)
        Schema::create('food_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 图片证据
            $table->string('image_path')->comment('食物照片路径');

            // AI 分析结果
            $table->string('food_name')->comment('AI识别的食物名称');
            $table->integer('calories')->comment('卡路里(kcal)');

            // 宏量营养素 (JSON存储，便于扩展)
            // 结构: {"protein": 20, "fat": 10, "carbs": 30, "fiber": 5}
            $table->json('nutrients')->comment('营养成分表');

            // 打分
            $table->integer('health_score')->comment('AI对单品健康的打分(0-100)');
            $table->text('ai_analysis')->nullable()->comment('AI给出的评价理由');

            // 进食场景
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner', 'snack'])->default('snack');
            $table->timestamp('eaten_at')->useCurrent();

            $table->timestamps();
        });

        // 3. 每日汇总表 (用于生成报告和图表)
        Schema::create('daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();

            // 汇总数据
            $table->integer('total_calories_in')->default(0);
            $table->integer('total_calories_burned')->default(0)->comment('当日运动消耗');

            // 宏量汇总
            $table->integer('total_protein')->default(0);
            $table->integer('total_fat')->default(0);
            $table->integer('total_carbs')->default(0);

            // 综合算法得分
            // 逻辑: 综合考虑热量达标率、营养均衡度、食物健康分平均值
            $table->integer('daily_health_score')->default(0)->comment('每日综合健康分');

            $table->timestamps();

            // 唯一索引，确保每人每天只有一条汇总
            $table->unique(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_summaries');
        Schema::dropIfExists('food_logs');
        Schema::dropIfExists('user_profiles');
    }
};
