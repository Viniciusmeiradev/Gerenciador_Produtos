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
        Schema::create('tbl_produtos', function (Blueprint $table) {
            $table->id('produto_id');
            $table->string('nome', 50);
            $table->string('descricao', 100) -> nullable();
            $table->decimal('preco', 8, 2);
            $table->integer('quantidade_estoque') -> default(0);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_produtos');
    }
};
