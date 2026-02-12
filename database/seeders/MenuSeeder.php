<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\File;
use App\Models\Config\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $getPermission = fn($name) => Permission::where('name', $name)->first()?->id;

        $file = database_path('seeders/json/Menu/Menus.json');
        if (!File::exists($file)) {
            throw new \Exception("El archivo menus.json no existe: $file");
        }

        $menus = json_decode(file_get_contents($file), true);

        if (!is_array($menus)) {
            throw new \Exception("El archivo menus.json no contiene un JSON válido.");
        }

        foreach ($menus as $menu) {
            
            $permissionId = $getPermission($menu['permission']);
            if (!$permissionId && $menu['permission'] !== null) {
                throw new \Exception("La permisión '{$menu['permission']}' no existe para el menú '{$menu['name']}'.");
            }
            if($menu['parent_id']) {
                $parentMenu = Menu::where('slug', $menu['parent_id'])->first();
                $menu['parent_id'] = $parentMenu->id;
            }
            Menu::updateOrCreate([
                'name' => $menu['name'],
                'slug' => $menu['slug'],
            ], [
                'permission_id' => $permissionId,
                'icon' => $menu['icon'] ?? null,
                'order' => $menu['order'] ?? null,
                'parent_id' => $menu['parent_id'] ?? null,
            ]);

        }
    }
}
