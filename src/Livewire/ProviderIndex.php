<?php

namespace AgenticMorf\LaravelAIModelManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;

#[Layout('components.layouts.app.sidebar')]
#[Title('LLM Credentials')]
class ProviderIndex extends Component
{
    public string $filterProvider = '';

    public bool $confirmingDelete = false;

    public ?string $deleteId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', AiProvider::class);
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

    public function getProvidersProperty()
    {
        $query = AiProvider::query();

        if ($this->filterProvider !== '') {
            $query->where('provider', $this->filterProvider);
        }

        return $query->orderBy('owner_type')->orderBy('provider')->get();
    }

    public function delete(string $id): void
    {
        $provider = AiProvider::findOrFail($id);
        $this->authorize('delete', $provider);
        $provider->delete();
    }

    public function render()
    {
        return view('ai-model-manager::livewire.provider-index')
            ->layout(config('ai-model-manager.layout', 'components.layouts.app.sidebar'));
    }
}
