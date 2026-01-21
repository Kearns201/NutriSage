<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AIService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://dashscope.aliyuncs.com/compatible-mode/v1';
    protected string $model = 'qwen-vl-plus';

    public function __construct()
    {
        // 优先读取 config，如果为空则尝试读取 env (双重保障)
        $this->apiKey = config('services.aliyun.dashscope_key') ?? env('ALIYUN_DASHSCOPE_KEY', '');
    }

    /**
     * 分析食物图片
     * @param string $imageInput 图片的绝对路径 (本地) 或 URL (线上)
     * @param bool $isLocalPath 是否为本地文件路径
     */
    public function analyzeFood(string $imageInput, bool $isLocalPath = true): array
    {
        if (empty($this->apiKey)) {
            return $this->mockError('API Key 未配置，请检查 config/services.php 或 .env');
        }

        try {
            // 1. 处理图片：本地图片转 Base64，线上图片直接用 URL
            if ($isLocalPath) {
                if (!file_exists($imageInput)) {
                    throw new Exception("文件不存在: $imageInput");
                }
                $imageData = base64_encode(file_get_contents($imageInput));
                // 自动获取 mime type (如 image/jpeg)
                $mimeType = mime_content_type($imageInput);
                $imageUrlData = "data:{$mimeType};base64,{$imageData}";
            } else {
                $imageUrlData = $imageInput;
            }

            // 2. 构造 Prompt
            $prompt = <<<EOT
你是一位专业的营养师。请分析图片中的食物，并以严格的 JSON 格式返回以下信息：
1. food_name: 食物名称（中文）
2. calories: 预估总卡路里 (整数, 单位kcal)
3. nutrients: 包含 protein(蛋白质g), fat(脂肪g), carbs(碳水g)
4. health_score: 基于营养价值给出的健康评分 (0-100)
5. analysis: 简短的营养评价 (50字以内)

如果图片不是食物，请返回 error 字段。
不要返回 Markdown 格式，只返回纯 JSON 字符串。
EOT;

            // 3. 发送请求 (关键修正：verify => false)
            $response = Http::withToken($this->apiKey)
                // [架构修正] 本地开发环境跳过 SSL 证书验证，解决 cURL error 60
                ->withOptions([
                    'verify' => app()->isProduction() ? true : false,
                ])
                ->baseUrl($this->baseUrl)
                ->timeout(60) // 视觉模型处理较慢，Base64 上传也慢
                ->post('/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                [
                                    'type' => 'image_url',
                                    'image_url' => ['url' => $imageUrlData]
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $prompt
                                ]
                            ]
                        ]
                    ],
                    // 强制 JSON 模式 (如果模型支持)
                    'response_format' => ['type' => 'json_object']
                ]);

            // 4. 处理错误
            if ($response->failed()) {
                Log::error('AI API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new Exception('AI 服务响应错误: ' . $response->json('error.message', $response->reason()));
            }

            // 5. 解析结果
            $content = $response->json('choices.0.message.content');

            // 清理 Markdown 代码块标记 (```json ... ```)
            $jsonString = str_replace(['```json', '```'], '', $content);
            $result = json_decode($jsonString, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('AI JSON Parse Error', ['content' => $content]);
                throw new Exception('无法解析 AI 返回的数据');
            }

            return $result ?? $this->mockError('AI 返回数据为空');

        } catch (Exception $e) {
            Log::error('AI Analysis Exception: ' . $e->getMessage());
            return $this->mockError('识别失败: ' . $e->getMessage());
        }
    }

    protected function mockError($msg): array
    {
        return [
            'food_name' => '识别失败',
            'calories' => 0,
            'nutrients' => ['protein' => 0, 'fat' => 0, 'carbs' => 0],
            'health_score' => 0,
            'analysis' => $msg
        ];
    }
}
