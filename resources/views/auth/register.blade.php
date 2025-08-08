@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
  <div class="bg-white rounded-lg shadow-sm border p-6">
    <h1 class="text-xl font-semibold mb-6">管理者登録</h1>

    @if (\App\Models\Admin::count() > 0 && !session()->has('admin_id'))
      <div class="mb-4 rounded border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3">
        既に管理者が存在します。登録は管理者のみ可能です。ログインしてください。
      </div>
    @endif

    <form method="POST" action="{{ route('admin.register.post') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-sm font-medium mb-1">メールアドレス</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      </div>
      <div>
        <label for="password" class="block text-sm font-medium mb-1">パスワード</label>
        <input type="password" id="password" name="password" required class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      </div>
      <div>
        <label for="password_confirmation" class="block text-sm font-medium mb-1">パスワード（確認）</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      </div>
      <div class="pt-2 space-y-3">
        <button class="w-full px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">登録する</button>
        <a href="{{ route('admin.login') }}" class="block text-center text-sm text-zinc-600 hover:text-zinc-900">ログインへ戻る</a>
      </div>
    </form>
  </div>
</div>
@endsection
