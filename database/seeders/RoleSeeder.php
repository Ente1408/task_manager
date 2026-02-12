<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\File;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('seeders/json/RolesAndPermissions/roles.json');

        if (!File::exists($file)) {
            throw new \Exception("El archivo roles.json no existe: $file");
        }

        $roles = json_decode(File::get($file), true);

        if (!is_array($roles)) {
            throw new \Exception("El archivo roles.json no contiene un JSON válido.");
        }
        foreach ($roles as $role) {
            Role::updateOrCreate([
                'name' => $role['name'],
                'guard_name' => $role['guard_name'] ?? 'web',
            ], [
                'label' => $role['label'] ?? null,
                'description' => $role['description'] ?? null,
            ]);
        }
    }
}
