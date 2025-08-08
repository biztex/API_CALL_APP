<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use App\Services\OpenAIService;
use Illuminate\Http\Request;

class RunController extends Controller
{
    public function index(Request $request)
    {
        $prompts = Prompt::where('is_active', true)->orderBy('name')->get();
        $selectedPromptId = $request->get('prompt_id');
        $inputText = $request->get('input_text', '');
        $outputText = $request->get('output_text', '');
        return view('run.index', compact('prompts', 'selectedPromptId', 'inputText', 'outputText'));
    }

    public function execute(Request $request, OpenAIService $ai)
    {
        $data = $request->validate([
            'prompt_id' => ['required','integer','exists:prompts,id'],
            'input_text' => ['required','string'],
        ]);

        $prompt = Prompt::findOrFail($data['prompt_id']);

        try {
            $output = $ai->callPrompt($prompt, $data['input_text'], $request->ip(), true);
            return back()
                ->withInput([
                    'prompt_id' => $prompt->id,
                    'input_text' => $data['input_text'],
                    'output_text' => $output,
                ])
                ->with('success', '実行しました。');
        } catch (\Throwable $e) {
            return back()
                ->withInput([
                    'prompt_id' => $prompt->id,
                    'input_text' => $data['input_text'],
                ])
                ->with('error', '実行に失敗しました: '.$e->getMessage());
        }
    }
}
