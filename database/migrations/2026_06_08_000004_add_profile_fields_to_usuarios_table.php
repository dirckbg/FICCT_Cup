<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'ci')) {
                $table->string('ci', 30)->nullable();
            }
            if (!Schema::hasColumn('usuarios', 'telefono')) {
                $table->string('telefono', 40)->nullable();
            }
            if (!Schema::hasColumn('usuarios', 'genero')) {
                $table->string('genero', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $columns = array_filter(
                ['ci', 'telefono', 'genero'],
                fn (string $column) => Schema::hasColumn('usuarios', $column)
            );

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
