<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ReclutamientoPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Lista de Permisos utilizados en la vista Blade:
        $permissions = [
            // Acceso principal al módulo
            'ver_modulo_reclutamiento', 

            // Permisos de Procesos
            'ver_procesos_reclutamiento',
            'ver_vacantes',
            'ver_postulantes',
            'ver_postulaciones',
            
            // Permisos de Catálogos
            'ver_catalogos_reclutamiento',
            'gestionar_estados_postulacion',
            'gestionar_tipos_documento',
            'gestionar_fuentes_reclutamiento',
            
            // Infraestructura
            'gestionar_usuarios_reclutamiento',
            
            // (OPCIONAL) Puedes añadir más permisos granulares aquí:
            // 'crear_vacantes',
            // 'editar_postulantes',
        ];

        // 1. Crear los permisos si no existen
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
        
        // 2. Crear o actualizar el rol 'reclutador'
        // Si ya existe, simplemente lo recupera.
        $role = Role::firstOrCreate(['name' => 'reclutador']);

        // 3. Asignar TODOS los permisos de Reclutamiento al rol 'reclutador'
        $role->syncPermissions($permissions); 

        // Opcional: Asegúrate de que el 'admin' también tenga acceso al módulo principal
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo('ver_modulo_reclutamiento');
        }
    }
}