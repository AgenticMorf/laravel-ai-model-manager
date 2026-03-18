<?php

use App\Models\Group;
use App\Models\Team;
use App\Models\User;
use AgenticMorf\FluxUIChat\Agents\ChatAgent;

return [
    'resolution_order' => ['agent', 'team', 'group', 'user', 'env'],

    'owner_types' => [
        'user' => User::class,
        'team' => Team::class,
        'group' => Group::class,
    ],

    'agent_classes' => [
        ChatAgent::class,
    ],

    'supported_providers' => [
        'anthropic',
        'azure',
        'cohere',
        'deepseek',
        'eleven',
        'gemini',
        'groq',
        'jina',
        'mistral',
        'ollama',
        'openai',
        'openrouter',
        'voyageai',
        'xai',
    ],

    'layout' => env('AI_MODEL_MANAGER_LAYOUT', 'components.layouts.app.sidebar'),

    'middleware' => ['web', 'auth'],

    'route_prefix' => 'ai',

    'route_name_prefix' => 'ai.',
];
