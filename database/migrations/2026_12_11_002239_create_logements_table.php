<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('logements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ville_id')->constrained()->cascadeOnDelete();
            $table->string('titre');
            $table->text('description');
            $table->decimal('loyer', 8, 2);
            $table->unsignedInteger('surface');
            $table->unsignedTinyInteger('nombre_chambres');
            $table->date('disponible_le');
            $table->boolean('meuble')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logements');
    }
};
