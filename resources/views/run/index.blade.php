@extends('layouts.app')

@section('content')
@php
  $selectedPromptId = old('prompt_id', $selectedPromptId);
  $inputText = old('input_text', $inputText);
  $outputText = old('output_text', $outputText);
@endphp

<div class="space-y-6">
  <h1 class="text-xl font-semibold">実行画面</h1>

  <form method="POST" action="{{ route('run.execute') }}" class="bg-white rounded-lg border p-6">
    @csrf
    <div class="grid md:grid-cols-3 gap-4 mb-4">
      <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">利用するプロンプト</label>
        <select name="prompt_id" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
          <option value="">選択してください</option>
          @foreach ($prompts as $p)
            <option value="{{ $p->id }}" @selected((int)$selectedPromptId === $p->id)>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex items-end">
        <button class="w-full md:w-auto px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">実行</button>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium mb-1">原文（元の文章）</label>
        <textarea name="input_text" rows="14" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>{{ $inputText }}</textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">戻り値（APIの回答）</label>
        <textarea name="output_text" rows="14" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">{{ $outputText }}</textarea>
        <p class="text-xs text-zinc-500 mt-2">編集可能です。</p>
      </div>
    </div>
  </form>
</div>
@endsection
