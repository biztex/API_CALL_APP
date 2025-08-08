<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $prompts = Prompt::when($q, fn($query) =>
            $query->where('name','like',"%$q%")
                  ->orWhere('prompt_text','like',"%$q%")
        )
        ->orderBy('updated_at','desc')
        ->paginate(10);

        return view('prompts.index', compact('prompts', 'q'));
    }

    public function create()
    {
        $prompt = new Prompt([
            'provider' => 'openai',
            'model' => 'gpt-4o',
            'use_default_credentials' => true,
            'history_enabled' => true,
            'is_active' => true,
            'temperature' => 0.7,
            'max_tokens' => 1024,
        ]);
        return view('prompts.create', compact('prompt'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, true);
        $prompt = Prompt::create($data);

        return redirect()->route('prompts.index')->with('success', 'API CALLマスタを登録しました。');
    }

    public function edit(Prompt $prompt)
    {
        return view('prompts.edit', compact('prompt'));
    }

    public function update(Request $request, Prompt $prompt)
    {
        $data = $this->validateData($request, false);
        $prompt->update($data);

        return redirect()->route('prompts.index')->with('success', 'API CALLマスタを更新しました。');
    }

    private function validateData(Request $request, bool $isCreate): array
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'prompt_text' => ['required','string'],
            'provider' => ['required','in:openai'],
            'model' => ['required','string','max:255'],
            'use_default_credentials' => ['required','boolean'],
            'api_key' => ['nullable','string','max:255'],
            'org_id' => ['nullable','string','max:255'],
            'allowed_ips' => ['nullable','string','max:1000'],
            'history_enabled' => ['required','boolean'],
            'is_active' => ['required','boolean'],
            'temperature' => ['required','numeric','between:0,2'],
            'max_tokens' => ['required','integer','min:1','max:8192'],
            'description' => ['nullable','string','max:2000'],
        ]);

        if ($data['use_default_credentials']) {
            $data['api_key'] = null;
            $data['org_id'] = null;
        }

        return $data;
    }
}
