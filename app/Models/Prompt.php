<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prompt extends Model
{
    protected $fillable = [
        'name',
        'description',
        'prompt_text',
        'provider',
        'model',
        'use_default_credentials',
        'api_key',
        'org_id',
        'allowed_ips',
        'history_enabled',
        'is_active',
        'temperature',
        'max_tokens',
    ];

    protected $casts = [
        'use_default_credentials' => 'boolean',
        'history_enabled' => 'boolean',
        'is_active' => 'boolean',
        'temperature' => 'float',
        'max_tokens' => 'integer',
    ];

    public function histories()
    {
        return $this->hasMany(ExecutionHistory::class);
    }

    public function resolvedApiKey(): ?string
    {
        if ($this->use_default_credentials || empty($this->api_key)) {
            return config('services.openai.key');
        }
        return $this->api_key;
    }

    public function resolvedOrgId(): ?string
    {
        if ($this->use_default_credentials || empty($this->org_id)) {
            return config('services.openai.organization');
        }
        return $this->org_id;
    }

    public function promptPreview(int $len = 20): string
    {
        $t = trim($this->prompt_text ?? '');
        $t = mb_substr($t, 0, $len);
        return mb_strlen($this->prompt_text ?? '') > $len ? ($t.'...') : $t;
    }

    public function isIpAllowed(?string $ip): bool
    {
        $list = trim((string)$this->allowed_ips);
        if ($list === '') return true;
        $ips = array_filter(array_map('trim', explode(',', $list)));
        return in_array($ip, $ips, true);
    }
}
