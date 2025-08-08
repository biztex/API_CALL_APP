@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-semibold">API CALLマスタ</h1>
  <a href="{{ route('prompts.create') }}" class="px-3 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">新規登録</a>
</div>

<form method="GET" class="mb-4">
  <div class="flex gap-2">
    <input type="text" name="q" value="{{ $q }}" placeholder="名称・プロンプト検索" class="flex-1 rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
    <button class="px-3 py-2 rounded border bg-white hover:bg-zinc-50">検索</button>
  </div>
</form>

<div class="bg-white rounded-lg border overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-zinc-50 text-zinc-600">
      <tr>
        <th class="text-left px-4 py-3">名称</th>
        <th class="text-left px-4 py-3">プロンプト（先頭20文字）</th>
        <th class="text-left px-4 py-3">モデル</th>
        <th class="text-left px-4 py-3">Key/ID</th>
        <th class="text-left px-4 py-3">履歴</th>
        <th class="text-left px-4 py-3">アクセスIP</th>
        <th class="text-left px-4 py-3">状態</th>
        <th class="px-4 py-3"></th>
      </tr>
    </thead>
    <tbody>
    @forelse ($prompts as $p)
      <tr class="border-t">
        <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
        <td class="px-4 py-3">{{ $p->promptPreview(20) }}</td>
        <td class="px-4 py-3">{{ $p->model }}</td>
        <td class="px-4 py-3">
          @if ($p->use_default_credentials)
            <span class="text-zinc-500">デフォルト使用</span>
          @else
            *******
          @endif
        </td>
        <td class="px-4 py-3">
          @if ($p->history_enabled)
            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-emerald-100 text-emerald-800">ON</span>
          @else
            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-zinc-100 text-zinc-600">OFF</span>
          @endif
        </td>
        <td class="px-4 py-3">
          @if (trim($p->allowed_ips ?? '') === '')
            <span class="text-zinc-500">制限なし</span>
          @else
            <span class="text-zinc-700">{{ \Illuminate\Support\Str::limit($p->allowed_ips, 24) }}</span>
          @endif
        </td>
        <td class="px-4 py-3">
          @if ($p->is_active)
            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-indigo-100 text-indigo-800">有効</span>
          @else
            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-zinc-100 text-zinc-600">無効</span>
          @endif
        </td>
        <td class="px-4 py-3 text-right">
          <div class="flex justify-end gap-2">
            <a href="{{ route('prompts.edit', $p) }}" class="px-2 py-1.5 rounded border hover:bg-zinc-50">更新</a>
            <a href="{{ route('run.index', ['prompt_id' => $p->id]) }}" class="px-2 py-1.5 rounded border hover:bg-zinc-50">実行</a>
            @if ($p->history_enabled)
            <a href="{{ route('history.index', ['prompt_id' => $p->id]) }}" class="px-2 py-1.5 rounded border hover:bg-zinc-50">履歴DL</a>
            @endif
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="px-4 py-8 text-center text-zinc-500">登録がありません</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $prompts->withQueryString()->links() }}
</div>
@endsection
