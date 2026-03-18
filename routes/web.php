<?php

use Illuminate\Support\Facades\Route;
use AgenticMorf\LaravelAIModelManager\Livewire\ModelForm;
use AgenticMorf\LaravelAIModelManager\Livewire\ModelIndex;
use AgenticMorf\LaravelAIModelManager\Livewire\ProviderForm;
use AgenticMorf\LaravelAIModelManager\Livewire\ProviderIndex;

Route::middleware(config('ai-model-manager.middleware', ['web', 'auth']))
    ->prefix(config('ai-model-manager.route_prefix', 'ai'))
    ->name(config('ai-model-manager.route_name_prefix', 'ai.'))
    ->group(function (): void {
        Route::get('/providers', ProviderIndex::class)->name('providers.index');
        Route::get('/providers/create', ProviderForm::class)->name('providers.create');
        Route::get('/providers/{provider}/edit', ProviderForm::class)->name('providers.edit');

        Route::get('/models', ModelIndex::class)->name('models.index');
        Route::get('/models/create', ModelForm::class)->name('models.create');
        Route::get('/models/{model}/edit', ModelForm::class)->name('models.edit');
    });
