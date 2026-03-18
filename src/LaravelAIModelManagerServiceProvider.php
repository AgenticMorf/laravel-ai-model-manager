<?php

namespace AgenticMorf\LaravelAIModelManager;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Ai\AiManager;
use Laravel\Ai\Events\PromptingAgent;
use AgenticMorf\LaravelAIModelManager\Listeners\SetAgentContextListener;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;
use AgenticMorf\LaravelAIModelManager\Policies\AiModelPolicy;
use AgenticMorf\LaravelAIModelManager\Policies\AiProviderPolicy;
use AgenticMorf\LaravelAIModelManager\Services\MessageMetaBuilder;
use AgenticMorf\LaravelAIModelManager\Services\ModelResolver;

class LaravelAIModelManagerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ai-model-manager.php', 'ai-model-manager');

        $this->app->singleton(ModelResolver::class);
        $this->app->singleton(MessageMetaBuilder::class);

        $this->app->extend(AiManager::class, function (AiManager $manager) {
            return new AiModelManager($this->app);
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'ai-model-manager');

        if (! $this->app->routesAreCached()) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }

        Gate::policy(AiProvider::class, AiProviderPolicy::class);
        Gate::policy(AiModel::class, AiModelPolicy::class);

        $this->app['events']->listen(PromptingAgent::class, SetAgentContextListener::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/ai-model-manager.php' => config_path('ai-model-manager.php'),
            ], 'ai-model-manager-config');

            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        }
    }
}
