<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class MenuHelper
{
    public static function getHierarchicalMenus()
    {
        $menus = DB::table('menus')->where('flag', 1)->get();
        $submenus = DB::table('submenus')->where('flag', 1)->get();
        $permissions = DB::table('permissions')->get();

        $result = [];

        foreach ($menus as $menu) {
            $menuSubmenus = $submenus->where('menu_id', $menu->id);

            $submenuList = [];

            foreach ($menuSubmenus as $submenu) {
                $submenuActions = $permissions->where('sub_menu_id', $submenu->id);

                $submenuList[] = [
                    'submenu_id' => $submenu->id,
                    'submenu_name' => $submenu->submenu_name,
                    'submenu_url' => $submenu->submenu_url,
                    'actions' => $submenuActions->map(function ($p) {
                        return [
                            'id' => $p->id,
                            'key' => $p->key,
                            'sub_menu_id' => $p->sub_menu_id,
                        ];
                    })->values()->all(),
                ];
            }

            $result[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->menu_name,
                'menu_url' => $menu->menu_url,
                'submenu' => $submenuList,
            ];
        }

        return $result;
    }
}
