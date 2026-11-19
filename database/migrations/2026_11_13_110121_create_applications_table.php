<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Хто подав заявку
            $table->foreignId('item_id')->constrained()->cascadeOnDelete(); // На який об'єкт[cite: 14]
            $table->string('status')->default('active'); // Статус: active або cancelled[cite: 14]
            $table->timestamps();
            
            // Унікальна пара користувача та об'єкта (щоб не було дублікатів)[cite: 14]
            $table->unique(['user_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};