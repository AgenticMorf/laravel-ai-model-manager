<section class="w-full">
    @include('partials.models-heading')

    <x-models.layout :heading="__('Models')" :subheading="__('Configure models for chat')">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <flux:input wire:model.live="filterModelName" label="{{ __('Filter by model name') }}" placeholder="{{ __('gpt-4o') }}" class="w-64" />
            <flux:button :href="route(config('ai-model-manager.route_name_prefix').'models.create')" variant="primary" icon="plus" wire:navigate>
                {{ __('Add model') }}
            </flux:button>
        </div>

        @if ($this->models->isEmpty())
            <flux:text variant="subtle" class="mt-4">{{ __('No models configured.') }}</flux:text>
        @else
            <flux:table class="mt-4">
                <flux:table.columns>
                    <flux:table.column>{{ __('Model name') }}</flux:table.column>
                    <flux:table.column>{{ __('Model') }}</flux:table.column>
                    <flux:table.column>{{ __('Provider') }}</flux:table.column>
                    <flux:table.column class="text-end">{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($this->models as $model)
                        <flux:table.row :key="$model->id">
                            <flux:table.cell variant="strong">{{ $model->model_name }}</flux:table.cell>
                            <flux:table.cell>{{ $model->model }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge>{{ $model->provider?->provider ?? '-' }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell class="text-end">
                                <flux:button :href="route(config('ai-model-manager.route_name_prefix').'models.edit', $model)" variant="ghost" size="sm" wire:navigate>
                                    {{ __('Edit') }}
                                </flux:button>
                                <flux:button variant="ghost" size="sm" icon="trash" wire:click="confirmDelete('{{ $model->id }}')">
                                    {{ __('Delete') }}
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @endif

        <flux:modal wire:model.self="confirmingDelete" name="confirm-delete-model" class="max-w-lg" focusable>
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Delete model?') }}</flux:heading>
                    <flux:subheading>{{ __('This model will be permanently deleted.') }}</flux:subheading>
                </div>
                <div class="flex justify-end gap-2">
                    <flux:button variant="ghost" wire:click="cancelDelete">
                        {{ __('Cancel') }}
                    </flux:button>
                    <flux:button variant="danger" wire:click="performDelete">
                        {{ __('Delete') }}
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    </x-models.layout>
</section>
