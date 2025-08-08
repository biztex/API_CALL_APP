@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
  <h1 class="text-xl font-semibold mb-6">API CALL 履歴ダウンロード</h1>
  <form method="GET" action="{{ route('history.download') }}" class="bg-white rounded-lg border p-6 space-y-4">
    <div>
      <label class="block text-sm font-medium mb-1">ダウンロードするプロンプト</label>
      <select name="prompt_id" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
        <option value="">選択してください</option>
        @foreach ($prompts as $p)
          <option value="{{ request('prompt_id') == $p->id ? $p->id : $p->id }}" @selected((int)request('prompt_id') === $p->id)>{{ $p->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">開始日</label>
        <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">終了日</label>
        <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
      </div>
    </div>
    <div class="pt-2">
      <button class="px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">実行</button>
    </div>
  </form>
</div>
@endsection
