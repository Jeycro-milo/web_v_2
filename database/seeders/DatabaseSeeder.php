<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);

        // User::factory(10)->create();

        $superRole = Role::query()->where('name', 'super_admin')->first();

        if ($superRole) {
            $superAdmin = User::firstOrCreate([
                'email' => 'cabildoadmin@resguardo.com',
            ], [
                'name' => 'Super Admin',
                'password' => bcrypt('indige@n@'),
                'role_id' => $superRole->id,
                'is_active' => true,
            ]);

            // Asignar todos los permisos al super admin
            $superAdmin->permissions()->sync(\App\Models\Permission::all());
        }

        User::firstOrCreate([
            'email' => 'indigena@resguardo.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('c@bildoyascual'),
            'is_active' => true,
        ]);
    }
}
