<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeriodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $periodos = [];
        $ciclos = ['I', 'II'];

        for ($anio = 2025; $anio <= 2028; $anio++) {
            foreach ($ciclos as $ciclo) {
                $periodos[] = [
                    'periodo' => "{$anio}-{$ciclo}",
                    'estado' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('periodos')->insert($periodos);
    }
}
