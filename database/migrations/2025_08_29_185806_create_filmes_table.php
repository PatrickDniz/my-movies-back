<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('filmes', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->year('ano_lancamento');
        $table->string('genero');
        $table->text('sinopse');
        $table->string('poster_url');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filmes');
    }
};
