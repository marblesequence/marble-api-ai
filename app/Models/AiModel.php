<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiModel extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'version',
        'category',
        'owner',
        'context_window',
        'proposed_runtime',
        'description',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'context_window' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function endpoints(): HasMany
    {
        return $this->hasMany(ApiEndpoint::class);
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(ModelConfiguration::class);
    }

    public function inferenceRequests(): HasMany
    {
        return $this->hasMany(InferenceRequest::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'llm' => 'LLM',
            'code' => 'Code',
            'vision' => 'Vision',
            'embed' => 'Embeddings',
            default => strtoupper($this->category),
        };
    }

    public function formattedContext(): string
    {
        if ($this->context_window >= 1000) {
            return rtrim(rtrim(number_format($this->context_window / 1000, 1), '0'), '.').'K';
        }

        return number_format($this->context_window);
    }
}
