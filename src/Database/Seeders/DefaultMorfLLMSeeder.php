<?php

namespace AgenticMorf\LaravelAIModelManager\Database\Seeders;

use Illuminate\Database\Seeder;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;

class DefaultMorfLLMSeeder extends Seeder
{
    public function run(): void
    {
        $userClass = config('ai-model-manager.owner_types.user');
        $owner = $userClass::first();
        if (! $owner) {
            return;
        }

        $provider = AiProvider::firstOrCreate(
            [
                'owner_type' => $userClass,
                'owner_id' => $owner->id,
                'provider' => 'ollama',
            ],
            [
                'url' => env('OLLAMA_BASE_URL', 'http://localhost:11434'),
            ]
        );

        AiModel::firstOrCreate(
            [
                'owner_type' => $userClass,
                'owner_id' => $owner->id,
                'model_name' => 'MorfLLM',
            ],
            [
                'provider_id' => $provider->id,
                'model' => 'qwen3.5:cloud',
            ]
        );
    }
}
