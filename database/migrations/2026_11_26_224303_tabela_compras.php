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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->string('status', 30)->default('aguardando_pagamento');
            $table->string('forma_pagamento', 30);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('frete', 10, 2);
            $table->decimal('total', 10, 2);

            // dados de entrega
            $table->string('nome');
            $table->string('email');
            $table->string('telefone', 20);
            $table->string('cep', 9);
            $table->string('estado', 2);
            $table->string('cidade', 80);
            $table->string('rua', 120);
            $table->string('numero', 10);
            $table->string('complemento', 80)->nullable();
            $table->string('bairro', 80);

            $table->timestamps();
        });

        Schema::create('compra_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();

            // se o produto for apagado depois, o item continua no histórico (nome e preço ficam salvos aqui)
            $table->foreignId('produto_id')->nullable()->constrained('produtos', 'idproduto')->nullOnDelete();

            $table->string('nome_produto', 45);
            $table->string('tamanho', 10);
            $table->string('cor', 45)->nullable();
            $table->unsignedInteger('quantidade');
            $table->decimal('preco_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compra_itens');
        Schema::dropIfExists('compras');
    }
};
