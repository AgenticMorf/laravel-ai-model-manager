<?php

namespace AgenticMorf\LaravelAIModelManager\Livewire;

use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;

#[Layout('components.layouts.app.sidebar')]
#[Title('AI Model')]
class ModelForm extends Component
{
    public ?string $modelId = null;

    public string $ownerType = 'user';

    public string $ownerId = '';

    public string $modelName = '';

    public string $providerId = '';

    public string $model = '';

    public function mount(?AiModel $model = null): void
    {
        if ($model === null) {
            $this->authorize('create', AiModel::class);
            $this->ownerType = 'user';
            $this->ownerId = (string) auth()->id();

            return;
        }

        $this->authorize('update', $model);
        $this->modelId = $model->id;
        $this->ownerType = $model->owner_type === 'agent' ? 'agent' : (array_search($model->owner_type, config('ai-model-manager.owner_types', []), true) ?: 'user');
        $this->ownerId = $model->owner_id;
        $this->modelName = $model->model_name;
        $this->providerId = $model->provider_id;
        $this->model = $model->model;
    }

    public function save(): void
    {
        if ($this->ownerType === 'user') {
            $this->ownerId = (string) auth()->id();
        }

        $this->validate([
            'ownerType' => 'required|string|in:user,team,group,agent',
            'ownerId' => 'required|string',
            'modelName' => 'required|string|max:255',
            'providerId' => 'required|string|exists:ai_providers,id',
            'model' => 'required|string|max:255',
        ]);

        $aiModel = $this->modelId
            ? AiModel::findOrFail($this->modelId)
            : new AiModel;

        $aiModel->owner_type = match ($this->ownerType) {
            'user' => config('ai-model-manager.owner_types.user', User::class),
            'agent' => 'agent',
            default => config('ai-model-manager.owner_types.'.$this->ownerType, User::class),
        };
        $aiModel->owner_id = $this->ownerId;
        $aiModel->model_name = $this->modelName;
        $aiModel->provider_id = $this->providerId;
        $aiModel->model = $this->model;

        $aiModel->save();

        $this->redirect(route(config('ai-model-manager.route_name_prefix').'models.index'), navigate: true);
    }

    public function getProvidersProperty()
    {
        return AiProvider::query()->orderBy('provider')->get();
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
        return view('ai-model-manager::livewire.model-form')
            ->layout(config('ai-model-manager.layout', 'components.layouts.app.sidebar'));
    }
}
