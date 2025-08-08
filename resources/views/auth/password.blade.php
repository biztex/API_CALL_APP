@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
  <div class="bg-white rounded-lg shadow-sm border p-6">
    <h1 class="text-xl font-semibold mb-6">パスワード変更</h1>
    <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium mb-1">現在のパスワード</label>
        <input type="password" name="current_password" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">新しいパスワード</label>
        <input type="password" name="password" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">新しいパスワード（確認）</label>
        <input type="password" name="password_confirmation" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
      </div>
      <div class="pt-2">
        <button class="w-full px-4 py-2 rounded bg-zinc-900 text-white hover:bg-zinc-800">更新する</button>
      </div>
    </form>
  </div>
</div>
@endsection
