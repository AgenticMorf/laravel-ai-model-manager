<section class="w-full">
    @include('partials.models-heading')

    <x-models.layout
        :heading="$modelId ? __('Edit model') : __('Add model')"
        :subheading="__('Configure model for chat')"
        :back-href="route(config('ai-model-manager.route_name_prefix').'models.index')"
        :back-label="__('Back to Models')"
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

            <flux:input wire:model="modelName" label="{{ __('Model name') }}" placeholder="gpt-4o" required hint="{{ __('User-facing name for chat') }}" />

            <flux:select wire:model="providerId" label="{{ __('Credential') }}" required>
                <option value="">{{ __('Select credential') }}</option>
                @foreach($this->providers as $provider)
                    <option value="{{ $provider->id }}">{{ $provider->provider }} ({{ $provider->owner_type }})</option>
                @endforeach
            </flux:select>

            <flux:input wire:model="model" label="{{ __('Model') }}" placeholder="gpt-4o" required hint="{{ __('Actual model string, e.g. gpt-4o, azure/gpt-4o-eu') }}" />

            <div class="flex gap-4">
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                <flux:button :href="route(config('ai-model-manager.route_name_prefix').'models.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </x-models.layout>
</section>
