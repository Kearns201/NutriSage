<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FoodLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'food_name',
        'calories',
        'nutrients', // JSON
        'meal_type', // enum
        'ai_analysis',
        'health_score',
        'eaten_at',
    ];

    protected $casts = [
        'eaten_at' => 'datetime',
        'nutrients' => 'array', // 自动转换 JSON
    ];

    // 可以在 JSON 序列化时自动追加该字段
    protected $appends = ['public_image'];

    /**
     * 访问器: 获取图片的公开访问 URL
     * 调用方式: $foodLog->public_image
     */
    public function getPublicImageAttribute()
    {
        // 1. 如果没有路径，返回默认占位图
        if (empty($this->image_path)) {
            return 'https://placehold.co/400x300?text=No+Image';
        }

        // 2. 如果已经是完整 URL (比如外部存储)，直接返回
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        // 3. 生成本地 Storage 的公开链接 (/storage/captures/...)
        return Storage::url($this->image_path);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
