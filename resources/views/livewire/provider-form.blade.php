<section class="w-full">
    @include('partials.models-heading')

    <x-models.layout
        :heading="$providerId ? __('Edit credential') : __('Add credential')"
        :subheading="__('Configure LLM provider credentials')"
        :back-href="route(config('ai-model-manager.route_name_prefix').'providers.index')"
        :back-label="__('Back to LLM Credentials')"
    >
        <form wire:submit="save" class="space-y-6">
            <flux:select wire:model="ownerType" label="{{ __('Owner type') }}" required>
                <option value="user">{{ __('User') }}</option>
                <option value="team">{{ __('Team') }}</option>
                <option value="group">{{ __('Group') }}</option>
                <option value="agent">{{ __('Agent') }}</option>
            </flux:select>

            @if($ownerType === 'user')
                <flux:text variant="subtle">{{ __('Using current user') }}</flux:text>
            @elseif($ownerType === 'team')
                <flux:select wire:model="ownerId" label="{{ __('Team') }}" required>
                    @foreach($this->teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </flux:select>
            @elseif($ownerType === 'group')
                <flux:select wire:model="ownerId" label="{{ __('Group') }}" required>
                    @foreach($this->groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name ?? $group->code }}</option>
                    @endforeach
                </flux:select>
            @else
                <flux:select wire:model="ownerId" label="{{ __('Agent') }}" required>
                    @foreach(config('ai-model-manager.agent_classes', []) as $agentClass)
                        <option value="{{ $agentClass }}">{{ class_basename($agentClass) }}</option>
                    @endforeach
                </flux:select>
                @if(empty(config('ai-model-manager.agent_classes')))
                    <flux:text variant="subtle" class="text-sm">{{ __('Add agent_classes to config/ai-model-manager.php') }}</flux:text>
                @endif
            @endif

            <flux:select wire:model="provider" label="{{ __('Provider') }}" required>
                @foreach(config('ai-model-manager.supported_providers', []) as $p)
                    <option value="{{ $p }}">{{ $p }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model="apiKey" type="password" label="{{ __('API key') }}" placeholder="{{ $providerId ? '••••••••' : '' }}" hint="{{ $providerId ? __('Leave blank to keep existing') : '' }}" />

            <flux:input wire:model="url" label="{{ __('URL (optional)') }}" placeholder="https://..." hint="{{ __('For Ollama, Azure, or custom endpoints') }}" />

            @if($provider === 'azure')
                <flux:input wire:model="apiVersion" label="{{ __('API version') }}" placeholder="2024-10-21" />
                <flux:input wire:model="deployment" label="{{ __('Deployment') }}" placeholder="gpt-4o" />
                <flux:input wire:model="embeddingDeployment" label="{{ __('Embedding deployment') }}" placeholder="text-embedding-3-small" />
            @endif

            <div class="flex gap-4">
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                <flux:button :href="route(config('ai-model-manager.route_name_prefix').'providers.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </x-models.layout>
</section>
