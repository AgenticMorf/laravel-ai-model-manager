<?php

namespace AgenticMorf\LaravelAIModelManager;

use Laravel\Ai\AiManager as BaseAiManager;
use Laravel\Ai\Enums\Lab;
use AgenticMorf\LaravelAIModelManager\Services\ModelResolver;

class AiModelManager extends BaseAiManager
{
    public function getInstanceConfig($name): array
    {
        $resolver = $this->app->make(ModelResolver::class);

        $userId = auth()->id() !== null ? (string) auth()->id() : null;
        $teamId = session('current_team_id');
        $groupId = session('current_group_id');
        $agentClass = $this->app->bound('current_agent_class')
            ? $this->app->make('current_agent_class')
            : null;

        $config = $resolver->resolve($name, $agentClass, $userId, $teamId, $groupId);

        if (isset($config['driver']) && $config['driver'] instanceof Lab) {
            $config['driver'] = $config['driver']->value;
        }

        $config['name'] = $name;

        return $config;
    }
}
