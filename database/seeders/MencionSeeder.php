<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MencionSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUpeCen();
        $this->seedUprit();
        // $this->seedCapellan();
    }

    protected function seedUpeCen()
    {
        $now = \Carbon\Carbon::now();

        $institucionId = DB::table('instituciones')
            ->where('nombre', 'UPeCen')
            ->value('id');

        if (!$institucionId) {
            $this->command->error("La institución UPeCen no fue encontrada.");
            return;
        }

        // Buscar los programas de esta institución
        $programas = DB::table('programas')
            ->where('institucion_id', $institucionId)
            ->pluck('id', 'nombre'); // ['Segunda Especialidad' => 1, ...]

        $mencionesPorPrograma = [
            'SEGUNDA ESPECIALIDAD' => [
                'EDUCACIÓN INICIAL',
                'EDUCACIÓN FÍSICA',
                'ACOMPAÑAMIENTO PEDAGÓGICO',
                'COMPUTACIÓN E INFORMÁTICA',
                'ENSEÑANZA DEL IDIOMA INGLÉS',
                'GESTIÓN PÚBLICA Y SERVICIOS EDUCATIVOS',
                'EDUCACION BÁSICA ALTERNATIVA',
                'ENSEÑANZA DEL QUECHUA',
                'EDUCACIÓN INTERCULTURAL BILINGÜE',
                'EDUCACIÓN BÁSICA ESPECIAL',
                'PSICOLOGÍA EDUCATIVA',
            ],
            'MAESTRÍAS' => [
                'INVESTIGACIÓN Y DOCENCIA UNIVERSITARIA',
                'PSICOLOGÍA EDUCATIVA',
                'EDUCACIÓN INCLUSIVA',
                'TRIBUTACIÓN Y POLÍTICA FISCAL',
                'GESTIÓN PÚBLICA Y POLÍTICAS PÚBLICAS',
                'DERECHO CONSTITUCIONAL',
                'DERECHO ADMINISTRATIVO',
                'CIENCIAS PENALES',
                'ADMINISTRACIÓN DE EMPRESAS',
                'GESTIÓN EDUCATIVA',
            ],
            'CONVALIDACIONES' => [
                'EDUACIÓN INICIAL',
                'EDUCACIÓN PRIMARIA',
                'EDUCACIÓN CON MENCIÓN EN MATEMÁTICA E INFORMÁTICA',
                'EDUCACIÓN CON MENCIÓN EN IDIOMAS EXTRANJEROS',
                'EDUCACIÓN FÍSICA, RECREACIÓN Y DEPORTE',
                'DERECHO Y CIENCIAS POLÍTICAS',
                'ADMINISTRACIÓN DE EMPRESAS',
                'EDUCACIÓN SECUNDARIA CON MENCIÓN EN CIENCIAS SOCIALES',
            ],
        ];

        $menciones = [];

        foreach ($mencionesPorPrograma as $nombrePrograma => $listaMenciones) {
            $programaId = $programas[$nombrePrograma] ?? null;

            if ($programaId) {
                foreach ($listaMenciones as $nombreMencion) {
                    $menciones[] = [
                        'nombre' => $nombreMencion,
                        'programa_id' => $programaId,
                        'estado' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            } else {
                $this->command->warn("Programa '$nombrePrograma' no encontrado en UPeCen.");
            }
        }

        if (!empty($menciones)) {
            DB::table('menciones')->insert($menciones);
            $this->command->info("Menciones de UPeCen insertadas correctamente.");
        } else {
            $this->command->warn("No se insertaron menciones para UPeCen.");
        }
    }


    protected function seedUprit()
    {
        $now = \Carbon\Carbon::now();

        $institucionId = DB::table('instituciones')
            ->where('nombre', 'UPRIT')
            ->value('id');

        if (!$institucionId) {
            $this->command->error("La institución UPRIT no fue encontrada.");
            return;
        }

        // Obtener los programas de esta institución
        $programas = DB::table('programas')
            ->where('institucion_id', $institucionId)
            ->pluck('id', 'nombre');

        $mencionesPorPrograma = [
            'MAESTRÍAS' => [
                'PSICOLOGÍA EDUCATIVA Y PSICOPEDAGOGÍA',
                'CIENCIAS DE LA EDUCACIÓN Y GESTIÓN EDUCATIVA',
                'EDUCACIÓN EN ENTORNOS VIRTUALES Y TECNOLOGÍA EDUCATIVA',
                'INVESTIGACIÓN Y DOCENCIA UNIVERSITARIA',
                'GESTIÓN Y ACREDITACIÓN ACADÉMICA',
                'GESTIÓN PÚBLICA Y CONTROL GUBERNAMENTAL',
                'GERENCIA DE PROYECTOS DE CONSTRUCCIÓN',
                'GESTIÓN DE PROYECTO BIM',
                'DERECHO ADMINISTRATIVO Y GESTIÓN PÚBLICA',
                'DERECHO CIVIL Y COMERCIAL',
                'DERECHO ANTICORRUPCIÓN, LAVADO DE ACTIVOS Y DELITOS CONEXOS',
                'DERECHO PENAL Y CRIMINOLOGÍA',
            ],
            'SEGUNDA ESPECIALIDAD' => [
                'EDUCACIÓN BÁSICA ESPECIAL',
                'EDUCACIÓN FÍSICA',
                'EDUCACIÓN BÁSICA ALTERNATIVA',
                'GESTIÓN PÚBLICA EN EDUCACIÓN',
                'INTELIGENCIA ARTIFICIAL E INFORMÁTICA EDUCATIVA',
                'EDUCACIÓN INICIAL',
            ],
            'CARRERAS' => [
                'EDUCACIÓN PRIMARIA',
                'EDUCACIÓN SECUNDARIA CON MENCIÓN EN CIENCIAS SOCIALES',
                'EDUCACIÓN MATEMÁTICA E INFORMÁTICA',
                'EDUCACIÓN CON MENCIÓN EN IDIOMAS EXTRANJEROS',
                'EDUCACIÓN INICIAL',
                'EDUCACIÓN FÍSICA Y CIENCIAS DEL DEPORTE',
                'DERECHO',
                'CONTABILIDAD Y FINANZAS',
                'ADMINISTRACIÓN DE EMPRESAS',
                'INGENIERÍA CIVIL',
            ],
            'CONVALIDACIONES' => [
                'EDUCACION INICIAL',
                'EDUCACIÓN FÍSICA Y CIENCIAS DEL DEPORTE',
                'EDUCACIÓN MATEMÁTICA E INFORMÁTICA',
                'EDUCACIÓN SECUNDARIA CON MENCIÓN EN CIENCIAS SOCIALES',
                'EDUCACIÓN PRIMARIA',
                'EDUCACIÓN CON MENCIÓN EN IDIOMAS EXTRANJEROS',
                'ADMINISTRACIÓN DE EMPRESAS',
                'CONTABILIDAD Y FINANZAS',
                'DERECHO',
                'INGENIERÍA CIVIL',
            ],
        ];

        $menciones = [];

        foreach ($mencionesPorPrograma as $nombrePrograma => $listaMenciones) {
            $programaId = $programas[$nombrePrograma] ?? null;

            if ($programaId) {
                foreach ($listaMenciones as $nombreMencion) {
                    $menciones[] = [
                        'nombre' => $nombreMencion,
                        'programa_id' => $programaId,
                        'estado' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            } else {
                $this->command->warn("Programa '$nombrePrograma' no encontrado en UPRIT.");
            }
        }

        if (!empty($menciones)) {
            DB::table('menciones')->insert($menciones);
            $this->command->info("Menciones de UPRIT insertadas correctamente.");
        } else {
            $this->command->warn("No se insertaron menciones para UPRIT.");
        }
    }


    protected function seedCapellan()
    {
        $now = Carbon::now();

        $institucionId = DB::table('instituciones')
            ->where('nombre', 'Capellan')
            ->value('id');

        if (!$institucionId) {
            $this->command->error("La institución Capellan no fue encontrada.");
            return;
        }

        $programas = DB::table('programas')
            ->where('institucion_id', $institucionId)
            ->pluck('id', 'nombre');

        $mencionesPorPrograma = [
            'Licenciaturas' => [
                'EDUCACION PRIMARIA',
                'EDUCACION SECUNDARIA',
            ],
            'Maestrías' => [
                'TRIBUTACION Y POLITICA FISCAL',
                'GESTION PUBLICA',
            ],
        ];

        $menciones = [];

        foreach ($mencionesPorPrograma as $nombrePrograma => $mencionesLista) {
            $programaId = $programas[$nombrePrograma] ?? null;

            if ($programaId) {
                foreach ($mencionesLista as $nombreMencion) {
                    $menciones[] = [
                        'nombre' => $nombreMencion,
                        'programa_id' => $programaId,
                        'estado' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        DB::table('menciones')->insert($menciones);

        $this->command->info("Menciones de Capellan insertadas correctamente.");
    }
}