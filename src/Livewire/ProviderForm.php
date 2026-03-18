<?php

namespace AgenticMorf\LaravelAIModelManager\Livewire;

use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;

#[Layout('components.layouts.app.sidebar')]
#[Title('AI Provider')]
class ProviderForm extends Component
{
    public ?string $providerId = null;

    public string $ownerType = 'user';

    public string $ownerId = '';

    public string $provider = 'openai';

    public string $apiKey = '';

    public string $url = '';

    public string $apiVersion = '';

    public string $deployment = '';

    public string $embeddingDeployment = '';

    public function mount(?AiProvider $provider = null): void
    {
        if ($provider === null) {
            $this->authorize('create', AiProvider::class);
            $this->ownerType = 'user';
            $this->ownerId = (string) auth()->id();

            return;
        }

        $this->authorize('update', $provider);
        $this->providerId = $provider->id;
        $this->ownerType = $provider->owner_type;
        $this->ownerId = $provider->owner_id;
        $this->provider = $provider->provider;
        $this->apiKey = '';
        $this->url = $provider->url ?? '';
        $this->apiVersion = $provider->api_version ?? '';
        $this->deployment = $provider->deployment ?? '';
        $this->embeddingDeployment = $provider->embedding_deployment ?? '';
    }

    public function save(): void
    {
        if ($this->ownerType === 'user') {
            $this->ownerId = (string) auth()->id();
        }

        $this->validate([
            'ownerType' => 'required|string|in:user,team,group,agent',
            'ownerId' => 'required|string',
            'provider' => 'required|string|in:'.implode(',', config('ai-model-manager.supported_providers', [])),
        ]);

        $provider = $this->providerId
            ? AiProvider::findOrFail($this->providerId)
            : new AiProvider;

        $provider->owner_type = match ($this->ownerType) {
            'user' => config('ai-model-manager.owner_types.user', User::class),
            'agent' => 'agent',
            default => config('ai-model-manager.owner_types.'.$this->ownerType, User::class),
        };
        $provider->owner_id = $this->ownerId;
        $provider->provider = $this->provider;

        if ($this->apiKey !== '') {
            $provider->api_key = $this->apiKey;
        }

        $provider->url = $this->url !== '' ? $this->url : null;
        $provider->api_version = $this->apiVersion !== '' ? $this->apiVersion : null;
        $provider->deployment = $this->deployment !== '' ? $this->deployment : null;
        $provider->embedding_deployment = $this->embeddingDeployment !== '' ? $this->embeddingDeployment : null;

        $provider->save();

        $this->redirect(route(config('ai-model-manager.route_name_prefix').'providers.index'), navigate: true);
    }

    public function getTeamsProperty(): Collection
    {
        return auth()->user()->allTeams() ?? collect();
    }

    public function getGroupsProperty(): Collection
    {
        return auth()->user()->groups ?? collect();
    }

    public function render()
    {
        return view('ai-model-manager::livewire.provider-form')
            ->layout(config('ai-model-manager.layout', 'components.layouts.app.sidebar'));
    }
}
