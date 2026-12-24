<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelConfiguration extends Model
{
    protected $fillable = [
        'name',
        'ai_model_id',
        'api_endpoint_id',
        'revision',
        'temperature',
        'top_p',
        'max_tokens',
        'timeout_ms',
        'retry_attempts',
        'extra_params',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'revision' => 'integer',
            'temperature' => 'decimal:2',
            'top_p' => 'decimal:2',
            'max_tokens' => 'integer',
            'timeout_ms' => 'integer',
            'retry_attempts' => 'integer',
            'extra_params' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(AiModel::class, 'ai_model_id');
    }

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(ApiEndpoint::class, 'api_endpoint_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
