<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_providers', function (Blueprint $table): void {
            $table->string('id', 30)->primary();
            $table->string('owner_type');
            $table->string('owner_id');
            $table->string('provider')->index();
            $table->text('api_key')->nullable();
            $table->string('url')->nullable();
            $table->string('api_version')->nullable();
            $table->string('deployment')->nullable();
            $table->string('embedding_deployment')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_type', 'owner_id']);
            $table->index(['provider', 'owner_type', 'owner_id']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_providers');
    }
};
