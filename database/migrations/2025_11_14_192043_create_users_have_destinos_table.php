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
        Schema::create('users_have_destinos', function (Blueprint $table) {
            $table->foreignId('user_fk')->constrained(table: 'users', column: 'id');

            $table->unsignedBigInteger('destino_fk');
            $table->foreign('destino_fk')->references('id')->on('destinos');

            $table->primary(['user_fk', 'destino_fk']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_have_destinos');
    }
};
