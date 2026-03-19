# agenticmorf/laravel-ai-model-manager

Documentation is available on [GitHub Pages](https://agenticmorf.github.io/laravel-ai-model-manager/).

LLM connection configuration with encrypted credentials, hierarchical resolution, and FluxUI.

## Requirements

- PHP ^8.2
- Laravel ^11.0 or ^12.0
- laravel/ai ^0.2

## Installation

```bash
composer require agenticmorf/laravel-ai-model-manager
```

## Configuration

Publish the config:

```bash
php artisan vendor:publish --tag=ai-model-manager-config
```

## Routes

With default config, these routes are registered (with `web` and `auth` middleware):

- `GET /ai/providers` — Provider index
- `GET /ai/providers/create` — Create provider
- `GET /ai/providers/{provider}/edit` — Edit provider
- `GET /ai/models` — Model index
- `GET /ai/models/create` — Create model
- `GET /ai/models/{model}/edit` — Edit model

## License

MIT
