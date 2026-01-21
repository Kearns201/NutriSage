<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodCaptureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * [架构修正] 必须显式返回 true，否则默认 false 会导致 403 Forbidden
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'photo' => ['required', 'image', 'max:10240'], // 10MB
            'meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
        ];
    }

    /**
     * 自定义错误消息
     */
    public function messages(): array
    {
        return [
            'photo.required' => '请先拍摄或上传一张食物图片',
            'photo.image' => '上传的文件必须是图片格式 (jpg, png, jpeg)',
            'photo.max' => '图片大小不能超过 10MB',
            'meal_type.required' => '请选择用餐类型',
            'meal_type.in' => '用餐类型无效',
        ];
    }
}