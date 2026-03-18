<?php

namespace AgenticMorf\LaravelAIModelManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;

#[Layout('components.layouts.app.sidebar')]
#[Title('Models')]
class ModelIndex extends Component
{
    public string $filterModelName = '';

    public bool $confirmingDelete = false;

    public ?string $deleteId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', AiModel::class);
    }

    public function confirmDelete(string $id): void
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    public function cancelDelete(): void
    {
        $this->deleteId = null;
        $this->confirmingDelete = false;
    }

    public function performDelete(): void
    {
        if ($this->deleteId === null) {
            return;
        }
        $this->delete($this->deleteId);
        $this->cancelDelete();
    }

    public function getModelsProperty()
    {
        $query = AiModel::query()->with('provider');

        if ($this->filterModelName !== '') {
            $query->where('model_name', 'like', '%'.$this->filterModelName.'%');
        }

        return $query->orderBy('model_name')->orderBy('owner_type')->get();
    }

    public function delete(string $id): void
    {
        $model = AiModel::findOrFail($id);
        $this->authorize('delete', $model);
        $model->delete();
    }

    public function render()
    {
        return view('ai-model-manager::livewire.model-index')
            ->layout(config('ai-model-manager.layout', 'components.layouts.app.sidebar'));
    }
}
