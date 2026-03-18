<?php

namespace AgenticMorf\LaravelAIModelManager\Listeners;

use Laravel\Ai\Events\PromptingAgent;

class SetAgentContextListener
{
    public function __invoke(PromptingAgent $event): void
    {
        $agentClass = get_class($event->prompt->agent);
        app()->instance('current_agent_class', $agentClass);
    }
}
