<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\File;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('seeders/json/RolesAndPermissions/permissions.json');
        if (!File::exists($file)) {
            throw new \Exception("El archivo permissions.json no existe: $file");
        }

        $permissions = json_decode(file_get_contents($file), true);

        if (!is_array($permissions)) {
            throw new \Exception("El archivo permissions.json no contiene un JSON válido.");
        }
        foreach ($permissions as $permission) {
            Permission::updateOrCreate([
                'name' => $permission['name'],
                'guard_name' => $permission['guard_name'],
            ], [
                'label' => $permission['label'] ?? null,
            ]);
        }
    }
}
