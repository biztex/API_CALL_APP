<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('execution_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prompt_id')->constrained()->cascadeOnDelete();
            $table->longText('input_text');
            $table->longText('output_text')->nullable();
            $table->unsignedTinyInteger('error_code')->default(0); // 0: 正常, 9: 異常
            $table->string('requester_ip', 45)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('execution_histories');
    }
};
