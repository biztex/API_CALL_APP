<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AcaController extends Controller
{
    public function call(Request $request, OpenAIService $ai): JsonResponse
    {
        $payload = $request->validate([
            'id' => ['required','integer','exists:prompts,id'],
            'text' => ['required','string'],
        ]);

        $prompt = Prompt::findOrFail($payload['id']);

        // IP authorization
        if (!$prompt->isIpAllowed($request->ip())) {
            return response()->json([
                'error_code' => 9,
                'data' => 'IP not allowed',
            ]);
        }

        try {
            $result = $ai->callPrompt($prompt, $payload['text'], $request->ip(), true);
            return response()->json([
                'error_code' => 0,
                'data' => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error_code' => 9,
                'data' => 'ERROR: '.$e->getMessage(),
            ]);
        }
    }
}
