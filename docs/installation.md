---
title: Installation
---

# Installation

## Requirements

- PHP ^8.2
- Laravel ^11.0 or ^12.0
- laravel/ai ^0.2

## Composer

```bash
composer require agenticmorf/laravel-ai-model-manager
```

[Packagist](https://packagist.org/packages/agenticmorf/laravel-ai-model-manager)

## Migration

```bash
php artisan migrate
```

The package creates `ai_providers` and `ai_models` tables.
