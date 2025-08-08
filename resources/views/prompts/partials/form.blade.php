@php
  $showKeys = ($mode ?? 'create') === 'edit';
@endphp

<div class="grid md:grid-cols-2 gap-6">
  <div class="space-y-2">
    <label class="block text-sm font-medium">名称</label>
    <input name="name" value="{{ old('name', $prompt->name) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
  </div>
  <div class="space-y-2">
    <label class="block text-sm font-medium">モデル</label>
    <input name="model" value="{{ old('model', $prompt->model) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
  </div>

  <div class="md:col-span-2 space-y-2">
    <label class="block text-sm font-medium">説明（任意）</label>
    <input name="description" value="{{ old('description', $prompt->description) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
  </div>

  <div class="md:col-span-2 space-y-2">
    <label class="block text-sm font-medium">プロンプト本文</label>
    <textarea name="prompt_text" rows="8" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>{{ old('prompt_text', $prompt->prompt_text) }}</textarea>
    <p class="text-xs text-zinc-500">一覧では先頭20文字のみ表示されます。</p>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">デフォルトKey/IDを使用</label>
    <select name="use_default_credentials" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      <option value="1" @selected(old('use_default_credentials', (int)$prompt->use_default_credentials) === 1)>使用する</option>
      <option value="0" @selected(old('use_default_credentials', (int)$prompt->use_default_credentials) === 0)>使用しない</option>
    </select>
    <p class="text-xs text-zinc-500">使用しない場合は、以下のKey/IDを設定してください。</p>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">アクセス承認IP（カンマ区切り）</label>
    <input name="allowed_ips" value="{{ old('allowed_ips', $prompt->allowed_ips) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" placeholder="例）203.0.113.1,203.0.113.2">
    <p class="text-xs text-zinc-500">未入力の場合はどこからでもアクセス可能です。</p>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">履歴</label>
    <select name="history_enabled" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      <option value="1" @selected(old('history_enabled', (int)$prompt->history_enabled) === 1)>ON</option>
      <option value="0" @selected(old('history_enabled', (int)$prompt->history_enabled) === 0)>OFF</option>
    </select>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">状態</label>
    <select name="is_active" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900">
      <option value="1" @selected(old('is_active', (int)$prompt->is_active) === 1)>有効</option>
      <option value="0" @selected(old('is_active', (int)$prompt->is_active) === 0)>無効</option>
    </select>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">温度（0〜2）</label>
    <input type="number" step="0.01" min="0" max="2" name="temperature" value="{{ old('temperature', $prompt->temperature) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
  </div>

  <div class="space-y-2">
    <label class="block text-sm font-medium">最大トークン</label>
    <input type="number" min="1" max="8192" name="max_tokens" value="{{ old('max_tokens', $prompt->max_tokens) }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" required>
  </div>

  <div class="md:col-span-2 grid md:grid-cols-2 gap-6">
    <div class="space-y-2">
      <label class="block text-sm font-medium">API Key</label>
      <input name="api_key" value="{{ old('api_key', $showKeys ? $prompt->api_key : '') }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" placeholder="{{ $showKeys ? '（表示しています）' : 'デフォルトを使用する場合は未入力' }}">
    </div>
    <div class="space-y-2">
      <label class="block text-sm font-medium">Organization ID</label>
      <input name="org_id" value="{{ old('org_id', $showKeys ? $prompt->org_id : '') }}" class="w-full rounded border-zinc-300 focus:border-zinc-900 focus:ring-zinc-900" placeholder="{{ $showKeys ? '（表示しています）' : 'デフォルトを使用する場合は未入力' }}">
    </div>
  </div>
</div>
