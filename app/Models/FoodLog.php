<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * [架构规范] 严禁使用 guarded，必须使用 fillable 白名单
     */
    protected $fillable = [
        'user_id',
        'image_path',
        'food_name',
        'calories',
        'nutrients',     // JSON
        'health_score',
        'ai_analysis',   // Text/JSON
        'meal_type',
        'eaten_at',
    ];

    /**
     * The attributes that should be cast.
     * [架构修正] 关键点：将 JSON 字段转为 Array，将时间字符串转为 Carbon 对象
     * 解决视图中 $log->nutrients['protein'] 报错的问题
     */
    protected $casts = [
        'nutrients' => 'array',
        'eaten_at' => 'datetime',
        'calories' => 'integer',
        'health_score' => 'integer',
        'user_id' => 'integer', // 确保 ID 比较时类型一致
    ];

    /**
     * 关联：属于某个用户
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // 如果你的数据库主键是 UUID，请取消下面两行的注释
    // protected $keyType = 'string';
    // public $incrementing = false;
}