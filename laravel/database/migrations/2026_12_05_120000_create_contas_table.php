<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('descricao');
            $table->decimal('valor', 10, 2);
            $table->date('vencimento');
            $table->boolean('paga')->default(false);
            $table->timestamps();

            $table->index(['usuario_id', 'paga', 'vencimento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contas');
    }
};
