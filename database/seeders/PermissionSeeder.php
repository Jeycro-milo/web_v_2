<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos
        $permissions = [
            ['name' => 'upload_documents', 'description' => 'Subir documentos'],
            ['name' => 'edit_documents', 'description' => 'Editar documentos'],
            ['name' => 'delete_documents', 'description' => 'Eliminar documentos'],
            ['name' => 'manage_users', 'description' => 'Gestionar usuarios'],
            ['name' => 'view_audit_logs', 'description' => 'Ver registros de auditoría'],
            ['name' => 'upload_images', 'description' => 'Subir imágenes'],
            ['name' => 'manage_events', 'description' => 'Gestionar eventos'],
            ['name' => 'manage_pqrs', 'description' => 'Gestionar PQRS'],
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission['name']], $permission);
        }

        // Asignar permisos a roles
        $superAdminRole = Role::query()->where('name', 'super_admin')->first();
        $adminRole = Role::query()->where('name', 'admin')->first();

        if ($superAdminRole) {
            // Super Admin tiene todos los permisos
            $superAdminRole->permissions()->sync(Permission::all());
        }

        if ($adminRole) {
            // Admin tiene permisos limitados
            $adminPermissions = Permission::whereIn('name', [
                'upload_documents',
                'edit_documents',
                'upload_images',
                'manage_events',
            ])->get();

            $adminRole->permissions()->sync($adminPermissions);
        }
    }
}
