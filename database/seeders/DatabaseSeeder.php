<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(InstitucionSeeder::class);
        $this->call(PeriodoSeeder::class);
        $this->call(ProgramaSeeder::class);
        $this->call(MencionSeeder::class);
        $this->call(RolYPermisoSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ReclutamientoPermissionsSeeder::class); // Nuevo seeder para permisos de reclutamiento


        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
