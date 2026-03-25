<?php

declare(strict_types=1);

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
        Schema::create('books', function (Blueprint $table) {
            // Aula 04.5
            $table->id();
            $table->string('code');
            $table->unsignedInteger('is_available')->default(false);
            $table->dateTime('published_at')->nullable();
            $table->unsignedSmallInteger('status')->default(3);
            $table->unsignedBigInteger('price')->default(0); // Integer para preço no lugar de decimar/preço
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
