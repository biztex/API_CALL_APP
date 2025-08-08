@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
  <div class="bg-white rounded-lg shadow-sm border p-6">
    <h1 class="text-xl font-semibold mb-6">管理者ログイン</h1>
    <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-sm font-medium mb-1">ID（メールアドレス）</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      </div>
      <div>
        <label for="password" class="block text-sm font-medium mb-1">パスワード</label>
        <input type="password" id="password" name="password" required class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      </div>
      <div class="pt-2">
        <button class="w-full px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">ログイン</button>
      </div>
    </form>
  </div>
</div>
@endsection
