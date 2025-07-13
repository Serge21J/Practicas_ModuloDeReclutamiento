<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        // Creamos cada usuario y le asignamos su rol por nombre
        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => null,
            'sede' => null,
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $admin->assignRole('admin');

        $tania = User::create([
            'name' => 'Tania Saavedra',
            'email' => 'taniasaavedra@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 1,
            'sede' => 'CHIMBOTE',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $tania->assignRole('jefe_venta_upecen');

        $sheny = User::create([
            'name' => 'Sheny Chira',
            'email' => 'shenychira@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 1,
            'sede' => 'TRUJILLO',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $sheny->assignRole('asesor_venta_upecen');

        $alex = User::create([
            'name' => 'Alex Saldaña',
            'email' => 'alexsaldaña@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 1,
            'sede' => 'CHIMBOTE',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $alex->assignRole('asesor_venta_upecen');

        $postventa = User::create([
            'name' => 'Rosmery Medina',
            'email' => 'rosmerymedina@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 1,
            'sede' => null,
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $postventa->assignRole('postventa_upecen');

        $alvaro = User::create([
            'name' => 'Alvaro Sanchez',
            'email' => 'alvarosanchez@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 2,
            'sede' => 'CHIMBOTE',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $alvaro->assignRole('jefe_venta_uprit');

        $ana = User::create([
            'name' => 'Ana Muguerza',
            'email' => 'anamuguerza@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 2,
            'sede' => 'CHIMBOTE',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $ana->assignRole('asesor_venta_uprit');

        $alvaro = User::create([
            'name' => 'Rosmery Cruzado',
            'email' => 'rosmerycruzado@erpcapellan.com',
            'password' => Hash::make('password123'),
            'institucion_id' => 2,
            'sede' => 'TRUJILLO',
            'estado' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $alvaro->assignRole('jefe_venta_uprit');
    }
}
