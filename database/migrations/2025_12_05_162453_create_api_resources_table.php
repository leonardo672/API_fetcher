<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_resources', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint')->index();    // путь эндпоинта
            $table->integer('http_status')->nullable(); // HTTP код ответа
            $table->longText('response')->nullable();   // JSON ответ
            $table->timestamp('fetched_at')->nullable(); // когда получено
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_resources');
    }
};
