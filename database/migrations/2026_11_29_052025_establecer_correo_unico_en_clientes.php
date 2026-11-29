
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sinCorreo = DB::table('clientes')
            ->whereNull('correo')
            ->orWhereRaw("TRIM(correo) = ''")
            ->exists();

        $duplicados = DB::table('clientes')
            ->selectRaw('LOWER(TRIM(correo)) AS correo_normalizado')
            ->whereNotNull('correo')
            ->groupByRaw('LOWER(TRIM(correo))')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($sinCorreo || $duplicados) {
            throw new \RuntimeException(
                'Existen clientes sin correo o con correos duplicados. '
                . 'Regulariza los registros antes de continuar.'
            );
        }

        DB::table('clientes')->update([
            'correo' => DB::raw('LOWER(TRIM(correo))')
        ]);

        Schema::table('clientes', function (Blueprint $table) {
            $table->string('correo', 150)
                ->nullable(false)
                ->change();

            $table->unique('correo');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropUnique(['correo']);

            $table->string('correo', 150)
                ->nullable()
                ->change();
        });
    }
};
