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
        Schema::create('artigos', function (Blueprint $table) {
            // Aula 04.1
            $table->uuid('id');
            $table->string('title');
            $table->string('headline');
            // Aula 04.4
            //            $table->timestamps();

            /*$table->timestamp('criado_em', 0)->nullable();
            $table->timestamp('atualizado_em', 0)->nullable();*/

            // Date format como U
            //            $table->integer('criado_em')->nullable();
            //            $table->integer('atualizado_em')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
