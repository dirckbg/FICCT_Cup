<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pagos_inscripcion')) {
            Schema::create('pagos_inscripcion', function (Blueprint $table) {
                $table->id('id_pago');
                $table->foreignId('id_postulante')->constrained('postulantes', 'id_postulante')->cascadeOnDelete();
                $table->foreignId('id_inscripcion')->nullable()->constrained('inscripciones', 'id_inscripcion')->cascadeOnDelete();
                $table->string('stripe_session_id', 220)->nullable()->unique();
                $table->string('stripe_payment_intent_id', 220)->nullable();
                $table->unsignedInteger('monto');
                $table->string('moneda', 10);
                $table->string('estado_pago', 40)->default('PAGO PENDIENTE');
                $table->timestamp('fecha_pago')->nullable();
                $table->timestamp('fecha_creacion')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos_inscripcion');
    }
};
