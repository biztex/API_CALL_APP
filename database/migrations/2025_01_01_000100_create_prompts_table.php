<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->longText('prompt_text');
            $table->string('provider')->default('openai');
            $table->string('model')->default('gpt-4o');
            $table->boolean('use_default_credentials')->default(true);
            $table->string('api_key')->nullable();
            $table->string('org_id')->nullable();
            $table->text('allowed_ips')->nullable();
            $table->boolean('history_enabled')->default(true);
            $table->boolean('is_active')->default(true);
            $table->decimal('temperature', 3, 2)->default(0.70);
            $table->integer('max_tokens')->default(1024);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('prompts');
    }
};
