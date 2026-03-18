<?php

namespace AgenticMorf\LaravelAIModelManager\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use AgenticMorf\LaravelAIModelManager\Traits\HasPrefixedId;

class AiModel extends Model
{
    use HasPrefixedId, SoftDeletes;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'model_name',
        'provider_id',
        'model',
        'owner_type',
        'owner_id',
    ];

    public function prefixedIdPrefix(): string
    {
        return 'amd_';
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class, 'provider_id');
    }

    public function getOwnerAttribute(): ?Model
    {
        if ($this->owner_type === 'agent' || ! class_exists($this->owner_type)) {
            return null;
        }

        return $this->owner_type::find($this->owner_id);
    }

    public function scopeForModelName(Builder $query, string $modelName): Builder
    {
        return $query->where('model_name', $modelName);
    }

    public function scopeForOwner(Builder $query, string $ownerType, string $ownerId): Builder
    {
        return $query->where('owner_type', $ownerType)->where('owner_id', $ownerId);
    }

    /**
     * Scope models accessible by the given user for chat (user, team, group, agent-level).
     *
     * @param  class-string|null  $agentClass  e.g. \App\Ai\Agents\ChatAgent::class
     */
    public function scopeAccessibleBy(Builder $query, User $user, ?string $agentClass = null): Builder
    {
        $userClass = config('ai-model-manager.owner_types.user');
        $teamClass = config('ai-model-manager.owner_types.team');
        $groupClass = config('ai-model-manager.owner_types.group');

        $teamIds = method_exists($user, 'allTeams') ? $user->allTeams()->pluck('teams.id')->toArray() : [];
        $groupIds = method_exists($user, 'groups') ? $user->groups()->pluck('groups.id')->toArray() : [];

        return $query->where(function (Builder $q) use ($user, $userClass, $teamClass, $groupClass, $teamIds, $groupIds, $agentClass) {
            $q->where(function (Builder $sub) use ($user, $userClass) {
                $sub->where('owner_type', $userClass)->where('owner_id', (string) $user->id);
            })
                ->orWhere(function (Builder $sub) use ($teamClass, $teamIds) {
                    $sub->where('owner_type', $teamClass)->whereIn('owner_id', $teamIds);
                })
                ->orWhere(function (Builder $sub) use ($groupClass, $groupIds) {
                    $sub->where('owner_type', $groupClass)->whereIn('owner_id', $groupIds);
                });

            if ($agentClass !== null && $agentClass !== '') {
                $q->orWhere(function (Builder $sub) use ($agentClass) {
                    $sub->where('owner_type', 'agent')->where('owner_id', $agentClass);
                });
            }
        });
    }
}
