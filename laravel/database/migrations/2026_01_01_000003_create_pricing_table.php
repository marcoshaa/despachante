<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique()->comment('veiculo, cnh, combo');
            $table->string('label');
            $table->integer('price')->comment('Preço cobrado do cliente em centavos');
            $table->integer('cost')->comment('Custo real da API em centavos');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing');
    }
};
