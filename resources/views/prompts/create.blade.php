@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
  <h1 class="text-xl font-semibold mb-6">API CALLマスタ 新規登録</h1>
  <form method="POST" action="{{ route('prompts.store') }}" class="bg-white rounded-lg border p-6 space-y-6">
    @csrf
    @include('prompts.partials.form', ['prompt' => $prompt, 'mode' => 'create'])
    <div class="flex items-center gap-3">
      <a href="{{ route('prompts.index') }}" class="px-4 py-2 rounded border hover:bg-zinc-50">戻る</a>
      <button class="px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">登録する</button>
    </div>
  </form>
</div>
@endsection
