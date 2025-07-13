<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolYPermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lista de roles con sus permisos
        $rolesConPermisos = [
            'admin' => [
                'ver_gestion_usuarios',
                'ver_seguimiento_upecen',
                'ver_seguimiento_uprit',
                'ver_seguimiento_capellan'
            ],

            'asesor_venta_uprit' => [
                'ver_seguimiento_uprit',               
                'ver_data_interna_uprit',
                'ver_interesados_uprit',
                'ver_inscritos_uprit',
            ],

            'jefe_venta_uprit' => [
                'ver_seguimiento_uprit',
                'ver_data_interna_uprit',
                'ver_interesados_uprit',
                'ver_inscritos_uprit',
                'ver_graficos_uprit'
            ],

            'asesor_venta_upecen' => [
                'ver_seguimiento_upecen',
                'ver_data_interna_upecen',
                'ver_interesados_upecen',
                'ver_inscritos_upecen',
            ],

            'jefe_venta_upecen' => [
                'ver_seguimiento_upecen',
                'ver_data_interna_upecen',
                'ver_interesados_upecen',
                'ver_inscritos_upecen',
                'ver_graficos_upecen'
            ],

            'asesor_venta_capellan' => [
                'ver_seguimiento_capellan',
                'ver_data_interna_capellan',
                'ver_interesados_capellan',
                'ver_inscritos_capellan',
            ],

            'postventa_uprit' => [
                'ver_inscritos_uprit',
                // Puedes agregar permisos específicos aquí si los tienen
            ],
            'postventa_upecen' => [
                'ver_inscritos_upecen'
            ],
            'postventa_capellan' => [
                'ver_inscritos_capellan'
            ],
        ];

        foreach ($rolesConPermisos as $nombreRol => $permisos) {
            // Crear el rol si no existe
            $rol = Role::firstOrCreate([
                'name' => $nombreRol,
                'guard_name' => 'web',
            ]);

            foreach ($permisos as $permisoNombre) {
                // Crear el permiso si no existe
                $permiso = Permission::firstOrCreate([
                    'name' => $permisoNombre,
                    'guard_name' => 'web',
                ]);

                // Asignar el permiso al rol si aún no lo tiene
                if (!$rol->hasPermissionTo($permiso)) {
                    $rol->givePermissionTo($permiso);
                }
            }
        }
    }
}
