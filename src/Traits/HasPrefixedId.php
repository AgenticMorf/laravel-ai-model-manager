<?php

namespace AgenticMorf\LaravelAIModelManager\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

/**
 * @mixin Model
 *
 * Generates id = prefix + ULID on creating. Model must implement prefixedIdPrefix(): string.
 */
trait HasPrefixedId
{
    protected static function bootHasPrefixedId(): void
    {
        static::creating(function (Model $model) {
            $id = $model->getAttribute('id');
            if ($id === null || $id === '') {
                $prefix = $model->prefixedIdPrefix();
                $model->setAttribute('id', $prefix.Str::ulid());
            }
        });
    }

    public function scopeWherePrefixedId(Builder $query, string $prefixedId): Builder
    {
        return $query->where('id', $prefixedId);
    }

    public static function fromPrefixedId(string $prefixedId): ?static
    {
        return static::query()->where('id', $prefixedId)->first();
    }

    /**
     * @throws ModelNotFoundException
     */
    public static function findByPrefixedIdOrFail(string $prefixedId): static
    {
        return static::query()->where('id', $prefixedId)->firstOrFail();
    }

    public function stripPrefix(string $value): string
    {
        $prefix = $this->prefixedIdPrefix();
        if (str_starts_with($value, $prefix)) {
            return substr($value, strlen($prefix));
        }

        return $value;
    }
}
