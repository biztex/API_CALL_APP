<?php

namespace App\Services;

use App\Models\ExecutionHistory;
use App\Models\Prompt;
use GuzzleHttp\Client;

class OpenAIService
{
    public function callPrompt(Prompt $prompt, string $originalText, ?string $ip = null, bool $saveHistory = true): string
    {
        $apiKey = $prompt->resolvedApiKey();
        if (!$apiKey) {
            throw new \RuntimeException('OpenAI API Key is not configured.');
        }

        $orgId = $prompt->resolvedOrgId();
        $client = new Client([
            'base_uri' => 'https://api.openai.com/v1/',
            'timeout' => 60,
        ]);

        $messages = [
            ['role' => 'system', 'content' => $prompt->prompt_text],
            ['role' => 'user', 'content' => $originalText],
        ];

        $payload = [
            'model' => $prompt->model,
            'messages' => $messages,
            'temperature' => $prompt->temperature,
            'max_tokens' => $prompt->max_tokens,
        ];

        $headers = [
            'Authorization' => 'Bearer '.$apiKey,
            'Content-Type' => 'application/json',
        ];
        if ($orgId) {
            $headers['OpenAI-Organization'] = $orgId;
        }

        $errorCode = 0;
        $output = '';

        try {
            $res = $client->post('chat/completions', [
                'headers' => $headers,
                'json' => $payload,
            ]);

            $json = json_decode((string)$res->getBody(), true);
            $output = $json['choices'][0]['message']['content'] ?? '';
            if ($output === '') {
                $errorCode = 9;
                $output = 'Empty response from model.';
            }
        } catch (\Throwable $e) {
            $errorCode = 9;
            $output = 'ERROR: '.$e->getMessage();
        }

        if ($saveHistory && $prompt->history_enabled) {
            ExecutionHistory::create([
                'prompt_id' => $prompt->id,
                'input_text' => $originalText,
                'output_text' => $output,
                'error_code' => $errorCode,
                'requester_ip' => $ip ?? '',
            ]);
        }

        if ($errorCode !== 0) {
            throw new \RuntimeException($output);
        }

        return $output;
    }
}
