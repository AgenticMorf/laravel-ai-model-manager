<?php

namespace AgenticMorf\LaravelAIModelManager\Policies;

use App\Models\User;
use AgenticMorf\LaravelAIModelManager\Models\AiModel;

class AiModelPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AiModel $model): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AiModel $model): bool
    {
        return true;
    }

    public function delete(User $user, AiModel $model): bool
    {
        return true;
    }
}
