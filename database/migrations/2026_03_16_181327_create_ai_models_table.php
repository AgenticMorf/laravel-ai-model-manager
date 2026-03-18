<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_models', function (Blueprint $table): void {
            $table->string('id', 30)->primary();
            $table->string('model_name')->index();
            $table->string('provider_id', 30);
            $table->string('model');
            $table->string('owner_type');
            $table->string('owner_id');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('provider_id')->references('id')->on('ai_providers')->cascadeOnDelete();
            $table->index(['owner_type', 'owner_id']);
            $table->index(['model_name', 'owner_type', 'owner_id']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_models');
    }
};
