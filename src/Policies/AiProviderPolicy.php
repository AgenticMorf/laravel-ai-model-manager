<?php

namespace AgenticMorf\LaravelAIModelManager\Policies;

use App\Models\User;
use AgenticMorf\LaravelAIModelManager\Models\AiProvider;

class AiProviderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AiProvider $provider): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AiProvider $provider): bool
    {
        return true;
    }

    public function delete(User $user, AiProvider $provider): bool
    {
        return true;
    }
}
