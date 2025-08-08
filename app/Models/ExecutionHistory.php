<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutionHistory extends Model
{
    protected $fillable = [
        'prompt_id',
        'input_text',
        'output_text',
        'error_code',
        'requester_ip',
    ];

    public $timestamps = true;

    public function prompt()
    {
        return $this->belongsTo(Prompt::class);
    }
}
