<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiEndpoint extends Model
{
    protected $fillable = [
        'name',
        'url',
        'http_method',
        'ai_model_id',
        'environment',
        'region',
        'target_latency_ms',
        'status',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_latency_ms' => 'integer',
        ];
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(AiModel::class, 'ai_model_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(ModelConfiguration::class);
    }

    public function inferenceRequests(): HasMany
    {
        return $this->hasMany(InferenceRequest::class);
    }
}
