<?php
namespace app\common\service;

use RuntimeException;

class MimoAiService
{
    public function recommendPets($input)
    {
        $input = trim($this->normalizeUtf8String((string) $input));
        if ($input === '') {
            throw new RuntimeException('请输入养宠需求');
        }

        $config = $this->getConfig();
        if (empty($config['enabled'])) {
            throw new RuntimeException('AI 助手当前未启用');
        }

        if (empty($config['api_key'])) {
            throw new RuntimeException('未配置 MIMO_API_KEY，请先在服务器环境变量中配置后重启 PHP/Apache');
        }

        $payload = [
            'model' => $config['model'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->normalizeUtf8String($this->systemPrompt()),
                ],
                [
                    'role' => 'user',
                    'content' => $input,
                ],
            ],
            'temperature' => 0.7,
            'top_p' => 0.9,
            'stream' => false,
            'max_completion_tokens' => 800,
        ];

        $response = $this->requestCompletion($this->normalizePayload($payload), $config);

        $content = $this->extractMessageContent($response);
        $result = $this->decodeResult($content);

        return [
            'provider' => 'mimo',
            'model' => !empty($response['model']) ? (string) $response['model'] : (string) $config['model'],
            'result' => $this->normalizeResult($result),
        ];
    }

    private function getConfig()
    {
        $aiConfig = config('ai');
        $mimoConfig = isset($aiConfig['mimo']) && is_array($aiConfig['mimo']) ? $aiConfig['mimo'] : [];

        return [
            'enabled' => array_key_exists('enabled', $mimoConfig) ? (bool) $mimoConfig['enabled'] : true,
            'api_key' => isset($mimoConfig['api_key']) ? trim((string) $mimoConfig['api_key']) : '',
            'base_url' => isset($mimoConfig['base_url']) ? trim((string) $mimoConfig['base_url']) : 'https://api.xiaomimimo.com/v1',
            'model' => isset($mimoConfig['model']) ? trim((string) $mimoConfig['model']) : 'mimo-v2.5-pro',
            'timeout' => isset($mimoConfig['timeout']) ? (int) $mimoConfig['timeout'] : 20,
        ];
    }

    private function systemPrompt()
    {
        return implode("\n", [
            '你是一个专业的宠物顾问。',
            '用户会描述他们的生活情况，你需要推荐合适的宠物品种。',
            '请严格只返回 JSON，不要返回 Markdown，不要加解释文字。',
            'JSON 结构如下：',
            '{',
            '  "reason": "推荐理由（一句话）",',
            '  "breeds": [',
            '    {"name": "品种名", "emoji": "🐕", "match": "适合原因"}',
            '  ],',
            '  "tips": ["建议1", "建议2", "建议3"]',
            '}',
            '要求：breeds 最多 4 个，tips 最多 3 条。',
        ]);
    }

    private function postJson($url, array $payload, array $config)
    {
        if (!function_exists('curl_init')) {
            throw new RuntimeException('当前 PHP 环境未启用 cURL，无法调用 Mimo API');
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json; charset=utf-8',
                'Authorization: Bearer ' . $config['api_key'],
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
            CURLOPT_TIMEOUT => max(5, (int) $config['timeout']),
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);

        $rawBody = curl_exec($ch);
        $curlError = curl_error($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($rawBody === false) {
            throw new RuntimeException('Mimo API 请求失败：' . ($curlError ?: '未知网络错误'));
        }

        $response = json_decode($rawBody, true);
        if (!is_array($response)) {
            throw new RuntimeException('Mimo API 返回了无法解析的响应');
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new RuntimeException($this->buildApiErrorMessage($response, $statusCode));
        }

        return $response;
    }

    private function requestCompletion(array $payload, array $config)
    {
        $url = rtrim($config['base_url'], '/') . '/chat/completions';
        $response = $this->postJson($url, $payload, $config);

        if ($this->hasUsableContent($response)) {
            return $response;
        }

        $currentModel = !empty($payload['model']) ? (string) $payload['model'] : '';
        if ($currentModel === 'mimo-v2-flash') {
            return $response;
        }

        $fallbackPayload = $payload;
        $fallbackPayload['model'] = 'mimo-v2-flash';
        $fallbackPayload['temperature'] = 0.3;
        $fallbackPayload['top_p'] = 0.95;

        return $this->postJson($url, $fallbackPayload, $config);
    }

    private function buildApiErrorMessage(array $response, $statusCode)
    {
        if (!empty($response['error']['message'])) {
            return 'Mimo API 错误：' . $response['error']['message'];
        }

        if (!empty($response['message'])) {
            return 'Mimo API 错误：' . $response['message'];
        }

        return 'Mimo API 请求失败，HTTP ' . (int) $statusCode;
    }

    private function extractMessageContent(array $response)
    {
        if (
            empty($response['choices'][0]['message']['content'])
            && $response['choices'][0]['message']['content'] !== '0'
        ) {
            throw new RuntimeException('Mimo API 未返回有效内容');
        }

        $content = $response['choices'][0]['message']['content'];
        if (is_array($content)) {
            $textParts = [];
            foreach ($content as $part) {
                if (is_array($part) && isset($part['text'])) {
                    $textParts[] = $part['text'];
                }
            }
            $content = implode("\n", $textParts);
        }

        return trim((string) $content);
    }

    private function hasUsableContent(array $response)
    {
        if (!isset($response['choices'][0]['message']['content'])) {
            return false;
        }

        $content = $response['choices'][0]['message']['content'];
        if (is_array($content)) {
            foreach ($content as $part) {
                if (is_array($part) && !empty($part['text'])) {
                    return true;
                }
            }
            return false;
        }

        return trim((string) $content) !== '';
    }

    private function decodeResult($content)
    {
        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/```json\s*(\{.*\})\s*```/is', $content, $matches)) {
            $decoded = json_decode($matches[1], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        if (preg_match('/(\{.*\})/s', $content, $matches)) {
            $decoded = json_decode($matches[1], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        throw new RuntimeException('Mimo 返回内容不是预期的 JSON 格式');
    }

    private function normalizeResult(array $result)
    {
        $reason = !empty($result['reason']) ? trim((string) $result['reason']) : '已为你生成宠物建议';
        $breeds = [];
        $tips = [];

        if (!empty($result['breeds']) && is_array($result['breeds'])) {
            foreach ($result['breeds'] as $breed) {
                if (!is_array($breed)) {
                    continue;
                }

                $name = isset($breed['name']) ? trim((string) $breed['name']) : '';
                $match = isset($breed['match']) ? trim((string) $breed['match']) : '';
                if ($name === '' || $match === '') {
                    continue;
                }

                $breeds[] = [
                    'name' => $name,
                    'emoji' => isset($breed['emoji']) && trim((string) $breed['emoji']) !== '' ? trim((string) $breed['emoji']) : '🐾',
                    'match' => $match,
                ];

                if (count($breeds) >= 4) {
                    break;
                }
            }
        }

        if (!empty($result['tips']) && is_array($result['tips'])) {
            foreach ($result['tips'] as $tip) {
                $tip = trim((string) $tip);
                if ($tip === '') {
                    continue;
                }
                $tips[] = $tip;
                if (count($tips) >= 3) {
                    break;
                }
            }
        }

        if (empty($breeds)) {
            throw new RuntimeException('Mimo 返回结果缺少有效的品种推荐');
        }

        if (empty($tips)) {
            $tips = [
                '选择宠物前建议充分了解该品种特性',
                '结合自己的时间、空间和预算做决定',
                '记得提前准备疫苗、驱虫和日常用品',
            ];
        }

        return [
            'reason' => $reason,
            'breeds' => $breeds,
            'tips' => $tips,
        ];
    }

    private function normalizePayload(array $payload)
    {
        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $payload[$key] = $this->normalizePayload($value);
                continue;
            }

            if (is_string($value)) {
                $payload[$key] = $this->normalizeUtf8String($value);
            }
        }

        return $payload;
    }

    private function normalizeUtf8String($text)
    {
        $text = (string) $text;
        if ($text === '') {
            return '';
        }

        if (preg_match('//u', $text)) {
            return $text;
        }

        if (function_exists('mb_convert_encoding')) {
            $detected = mb_detect_encoding($text, ['UTF-8', 'GBK', 'GB2312', 'BIG5'], true);
            if ($detected && strtoupper($detected) !== 'UTF-8') {
                return mb_convert_encoding($text, 'UTF-8', $detected);
            }
        }

        if (function_exists('iconv')) {
            foreach (['GBK', 'GB2312', 'BIG5'] as $encoding) {
                $converted = @iconv($encoding, 'UTF-8//IGNORE', $text);
                if ($converted !== false && $converted !== '') {
                    return $converted;
                }
            }
        }

        return $text;
    }
}
