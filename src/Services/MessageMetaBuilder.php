<?php

namespace AgenticMorf\LaravelAIModelManager\Services;

use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;

class MessageMetaBuilder
{
    /**
     * Build meta array with model and provider for the message.
     *
     * @return array{model: ?string, provider: ?string, citations: array}
     */
    public function build(AgentPrompt $prompt, ?AgentResponse $response): array
    {
        $responseMeta = $response?->meta;

        $model = $responseMeta?->model ?? $prompt->model ?? null;
        $provider = $responseMeta?->provider ?? (method_exists($prompt->provider, 'name') ? $prompt->provider->name() : null);
        $citations = $responseMeta?->citations?->all() ?? [];

        return [
            'model' => $model,
            'provider' => $provider,
            'citations' => $citations,
        ];
    }

    /**
     * Build meta array from model and provider names (for seeders, factories, tests).
     *
     * @return array{model: string, provider: string, citations: array}
     */
    public static function fromModelAndProvider(string $model, string $provider): array
    {
        return [
            'model' => $model,
            'provider' => $provider,
            'citations' => [],
        ];
    }
}
