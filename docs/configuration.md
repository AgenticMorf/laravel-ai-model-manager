---
title: Configuration
---

# Configuration

Publish the config:

```bash
php artisan vendor:publish --tag=ai-model-manager-config
```

Edit `config/ai-model-manager.php`:

- **resolution_order** — Order for model resolution: agent, team, group, user, env
- **owner_types** — Map of owner keys to model classes (user, team, group)
- **agent_classes** — Agent classes for agent-level model resolution
- **supported_providers** — List of supported provider slugs
- **layout** — Livewire layout (env: `AI_MODEL_MANAGER_LAYOUT`)
- **middleware** — Route middleware (default: `web`, `auth`)
- **route_prefix** — URL prefix (default: `ai`)
- **route_name_prefix** — Route name prefix (default: `ai.`)
