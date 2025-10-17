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
        Schema::create('locacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filme_id')->constrained('filmes');
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->date('data_locacao');
            $table->date('data_devolucao_prevista');
            $table->date('data_devolucao_real')->nullable();
            $table->decimal('valor_total', 8, 2);
            $table->decimal('multa', 8, 2)->default(0);
            $table->enum('status', ['ativa', 'devolvida', 'atrasada'])->default('ativa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locacaos');
    }
};
