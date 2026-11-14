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
        Schema::create('imagem_produto', function (Blueprint $table){
            $table->id('idimagem');
            $table->string('caminho');
            $table->boolean('principal')->default(false);
            $table->foreignId('produtoId')->constrained('produtos', 'idproduto')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imagem_produto');
    }
};
