<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ProgramaSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener las instituciones por nombre
        $instituciones = DB::table('instituciones')
            ->whereIn('nombre', ['UPeCen', 'UPRIT', 'Elias Capellan'])
            ->pluck('id', 'nombre'); // ['UPeCen' => 1, ...]

        $programasPorInstitucion = [
            'UPeCen' => [
                'SEGUNDA ESPECIALIDAD',
                'CONVALIDACIONES',
                'MAESTRÍAS'
            ],
            'UPRIT' => [
                'SEGUNDA ESPECIALIDAD',
                'CONVALIDACIONES',
                'CARRERAS',
                'MAESTRÍAS',
            ],
            'Elias Capellan' => [
                'DIPLOMADOS',
                'ESPECIALIZACIÓN',
                'ACTUALIZACIÓN',
                'CAPACITACIÓN',
            ]
        ];

        $programas = [];
        $now = Carbon::now();

        foreach ($programasPorInstitucion as $nombreInstitucion => $listaProgramas) {
            $institucionId = $instituciones[$nombreInstitucion] ?? null;

            if ($institucionId) {
                foreach ($listaProgramas as $nombrePrograma) {
                    $programas[] = [
                        'nombre' => $nombrePrograma,
                        'estado' => true,
                        'institucion_id' => $institucionId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        DB::table('programas')->insert($programas);
    }
}
