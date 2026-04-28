<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->comment('veiculo, cnh, combo');
            $table->string('input_placa')->nullable();
            $table->string('input_renavam')->nullable();
            $table->string('input_cpf')->nullable();
            $table->integer('cost_charged')->comment('Valor debitado do saldo em centavos');
            $table->json('result')->nullable()->comment('Resposta da API armazenada');
            $table->enum('status', ['success', 'error'])->default('success');
            $table->string('error_message')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
