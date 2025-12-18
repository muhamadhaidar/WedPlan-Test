<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('partner')->nullable();
        $table->string('email')->unique();
        $table->string('phone');
        $table->date('event_date'); // Di React 'eventDate', di DB kita pakai snake_case
        $table->string('venue')->nullable();
        $table->decimal('budget', 15, 2)->default(0);
        $table->enum('status', ['planning', 'in-progress', 'completed'])->default('planning');
        $table->json('preferences')->nullable(); // Karena di React bentuknya Array string
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
