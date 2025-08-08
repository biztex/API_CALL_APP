<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>ACA 管理</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900">
  <header class="border-b bg-white">
    <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="size-8 rounded-md bg-zinc-900 text-white flex items-center justify-center font-bold">A</div>
        <span class="font-semibold">API CALL APPLICATION 管理</span>
      </div>
      @if(session()->has('admin_id'))
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="text-sm px-3 py-1.5 bg-zinc-900 text-white rounded hover:bg-zinc-800">ログアウト</button>
      </form>
      @endif
    </div>
  </header>

  @if(session()->has('admin_id'))
  <nav class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 flex gap-4 overflow-x-auto">
      <a href="{{ route('prompts.index') }}" class="py-3 border-b-2 {{ request()->routeIs('prompts.*') ? 'border-zinc-900 text-zinc-900' : 'border-transparent text-zinc-500 hover:text-zinc-900' }}">API CALLマスタ</a>
      <a href="{{ route('run.index') }}" class="py-3 border-b-2 {{ request()->routeIs('run.*') ? 'border-zinc-900 text-zinc-900' : 'border-transparent text-zinc-500 hover:text-zinc-900' }}">実行</a>
      <a href="{{ route('history.index') }}" class="py-3 border-b-2 {{ request()->routeIs('history.*') ? 'border-zinc-900 text-zinc-900' : 'border-transparent text-zinc-500 hover:text-zinc-900' }}">履歴ダウンロード</a>
      <a href="{{ route('admin.password') }}" class="py-3 border-b-2 {{ request()->routeIs('admin.password') ? 'border-zinc-900 text-zinc-900' : 'border-transparent text-zinc-500 hover:text-zinc-900' }}">パスワード変更</a>
    </div>
  </nav>
  @endif

  <main class="max-w-6xl mx-auto px-4 py-8">
    @if (session('success'))
      <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="mb-4 rounded border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3">
        <div class="font-medium mb-2">入力内容をご確認ください</div>
        <ul class="list-disc list-inside text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{ $slot ?? '' }}
    @yield('content')
  </main>
</body>
</html>
