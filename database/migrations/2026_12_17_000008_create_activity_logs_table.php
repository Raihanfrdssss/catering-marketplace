<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users');
            $table->string('action')->index();
            $table->string('resource_type');
            $table->unsignedBigInteger('resource_id');
            $table->json('before_values')->nullable();
            $table->json('after_values')->nullable();
            $table->string('result')->default('succeeded');
            $table->timestamp('occurred_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
