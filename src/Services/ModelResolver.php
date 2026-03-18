<?php

namespace AgenticMorf\LaravelAIModelManager\Services;

use App\Models\User;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;

class ModelResolver
{
    public function resolve(
        string $modelName,
        ?string $agentClass,
        ?string $userId,
        ?string $teamId,
        ?string $groupId
    ): array {
        $order = config('ai-model-manager.resolution_order', ['agent', 'team', 'group', 'user', 'env']);

        foreach ($order as $level) {
            $model = $this->resolveAtLevel($modelName, $level, $agentClass, $userId, $teamId, $groupId);
            if ($model !== null) {
                return $this->toProviderConfig($model);
            }
        }

        $config = config('ai.providers.'.$modelName);
        if (is_array($config) && isset($config['driver'])) {
            return $config;
        }

        $default = config('ai.default', 'openai');

        return config('ai.providers.'.$default, ['driver' => $default]);
    }

    protected function resolveAtLevel(
        string $modelName,
        string $level,
        ?string $agentClass,
        ?string $userId,
        ?string $teamId,
        ?string $groupId
    ): ?AiModel {
        return match ($level) {
            'agent' => $this->resolveAgent($modelName, $agentClass),
            'team' => $this->resolveTeam($modelName, $teamId),
            'group' => $this->resolveGroup($modelName, $groupId),
            'user' => $this->resolveUser($modelName, $userId),
            'env' => null,
            default => null,
        };
    }

    protected function resolveAgent(string $modelName, ?string $agentClass): ?AiModel
    {
        if ($agentClass === null || $agentClass === '') {
            return null;
        }

        return AiModel::query()
            ->forModelName($modelName)
            ->forOwner('agent', $agentClass)
            ->with('provider')
            ->first();
    }

    protected function resolveTeam(string $modelName, ?string $teamId): ?AiModel
    {
        if ($teamId === null || $teamId === '') {
            return null;
        }

        $teamClass = config('ai-model-manager.owner_types.team');

        return AiModel::query()
            ->forModelName($modelName)
            ->forOwner($teamClass, $teamId)
            ->with('provider')
            ->first();
    }

    protected function resolveGroup(string $modelName, ?string $groupId): ?AiModel
    {
        if ($groupId === null || $groupId === '') {
            return null;
        }

        $groupClass = config('ai-model-manager.owner_types.group');

        return AiModel::query()
            ->forModelName($modelName)
            ->forOwner($groupClass, $groupId)
            ->with('provider')
            ->first();
    }

    protected function resolveUser(string $modelName, ?string $userId): ?AiModel
    {
        if ($userId === null || $userId === '') {
            return null;
        }

        $userClass = config('ai-model-manager.owner_types.user', User::class);

        return AiModel::query()
            ->forModelName($modelName)
            ->forOwner($userClass, $userId)
            ->with('provider')
            ->first();
    }

    public function toProviderConfig(AiModel $model): array
    {
        $provider = $model->provider;
        if ($provider === null) {
            return config('ai.providers.'.$model->model_name, ['driver' => $model->model_name]);
        }

        $config = [
            'driver' => $provider->provider,
            'key' => $provider->api_key,
            'name' => $provider->provider,
            'model' => $model->model,
        ];

        if ($provider->url !== null) {
            $config['url'] = $provider->url;
        }

        if ($provider->api_version !== null) {
            $config['api_version'] = $provider->api_version;
        }

        if ($provider->deployment !== null) {
            $config['deployment'] = $provider->deployment;
        }

        if ($provider->embedding_deployment !== null) {
            $config['embedding_deployment'] = $provider->embedding_deployment;
        }

        return $config;
    }
}
