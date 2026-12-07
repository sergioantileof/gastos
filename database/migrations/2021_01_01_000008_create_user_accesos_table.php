<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Accesos de usuarios invitados a los movimientos de otro usuario.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_accesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->unsignedBigInteger('user_invitado_id');
            $table->string('campo', 40);
            $table->unsignedBigInteger('estado_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_accesos');
    }
};
