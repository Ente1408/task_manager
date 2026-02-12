<?php

namespace App\Models\Config;

use App\Models\Config\Menu;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model {

    protected $table = 'menus';
    
    protected $fillable = [
        'name',
        'slug',
        'route',
        'icon',
        'parent_id',
        'order',
        'permission_id',
        'visible',
    ];

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }
    
}
