<?php

namespace AgenticMorf\LaravelAIModelManager\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use AgenticMorf\LaravelAIModelManager\Traits\HasPrefixedId;

class AiProvider extends Model
{
    use HasPrefixedId, SoftDeletes;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'owner_type',
        'owner_id',
        'provider',
        'api_key',
        'url',
        'api_version',
        'deployment',
        'embedding_deployment',
    ];

    protected $hidden = [
        'api_key',
    ];

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
        ];
    }

    public function prefixedIdPrefix(): string
    {
        return 'apr_';
    }

    public function getOwnerAttribute(): ?Model
    {
        if ($this->owner_type === 'agent' || ! class_exists($this->owner_type)) {
            return null;
        }

        return $this->owner_type::find($this->owner_id);
    }

    public function getOwnerDisplayNameAttribute(): string
    {
        if ($this->owner_type === 'agent') {
            return class_basename($this->owner_id);
        }

        $owner = $this->owner;

        if ($owner === null) {
            return $this->owner_type.' #'.$this->owner_id;
        }

        return $owner->name ?? $owner->code ?? '—';
    }

    public function models(): HasMany
    {
        return $this->hasMany(AiModel::class, 'provider_id');
    }

    public function scopeForProvider(Builder $query, string $provider): Builder
    {
        return $query->where('provider', $provider);
    }

    public function scopeForOwner(Builder $query, string $ownerType, string $ownerId): Builder
    {
        return $query->where('owner_type', $ownerType)->where('owner_id', $ownerId);
    }
}
