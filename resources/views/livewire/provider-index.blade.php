<section class="w-full">
    @include('partials.models-heading')

    <x-models.layout :heading="__('LLM Credentials')" :subheading="__('Configure provider credentials for models')">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <flux:select wire:model.live="filterProvider" label="{{ __('Provider') }}" class="w-40">
                <option value="">{{ __('All') }}</option>
                @foreach(config('ai-model-manager.supported_providers', []) as $p)
                    <option value="{{ $p }}">{{ $p }}</option>
                @endforeach
            </flux:select>
            <flux:button :href="route(config('ai-model-manager.route_name_prefix').'providers.create')" variant="primary" icon="plus" wire:navigate>
                {{ __('Add credential') }}
            </flux:button>
        </div>

        @if ($this->providers->isEmpty())
            <flux:text variant="subtle" class="mt-4">{{ __('No credentials configured.') }}</flux:text>
        @else
            <flux:table class="mt-4">
                <flux:table.columns>
                    <flux:table.column>{{ __('Owner') }}</flux:table.column>
                    <flux:table.column>{{ __('Provider') }}</flux:table.column>
                    <flux:table.column class="text-end">{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($this->providers as $provider)
                        <flux:table.row :key="$provider->id">
                            <flux:table.cell>{{ $provider->owner_display_name }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge>{{ $provider->provider }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell class="text-end">
                                <flux:button :href="route(config('ai-model-manager.route_name_prefix').'providers.edit', $provider)" variant="ghost" size="sm" wire:navigate>
                                    {{ __('Edit') }}
                                </flux:button>
                                <flux:button variant="ghost" size="sm" icon="trash" wire:click="confirmDelete('{{ $provider->id }}')">
                                    {{ __('Delete') }}
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @endif

        <flux:modal wire:model.self="confirmingDelete" name="confirm-delete-credential" class="max-w-lg" focusable>
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Delete credential?') }}</flux:heading>
                    <flux:subheading>{{ __('This credential will be permanently deleted.') }}</flux:subheading>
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
