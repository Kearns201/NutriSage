<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->boolean('is_custom_bmr')->default(false)->after('bmr')->comment('是否为用户自定义BMR');
            // 将 calorie_deficit 改为 string 以存储更复杂的类型（可选，暂时沿用 integer 逻辑，用前端映射）
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn('is_custom_bmr');
        });
    }
};
