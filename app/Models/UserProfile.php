<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_weight',
        'height_cm',
        'age',
        'gender',
        'bmr',
        'active_energy',
        'target_daily_calories',
        'target_macros', // JSON
    ];

    /**
     * 类型转换
     */
    protected $casts = [
        'target_macros' => 'array', // 自动转为数组
        'current_weight' => 'decimal:2',
        'bmr' => 'integer',
        'active_energy' => 'integer',
        'target_daily_calories' => 'integer',
    ];

    /**
     * 关联用户
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
