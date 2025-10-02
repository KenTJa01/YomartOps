<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        //
    }

    public function getUserMenus($userId)
    {
        $profileId = DB::table('users')->where('id', $userId)->value('profile_id');

        $submenus = DB::table('profile_menus as pm')
            ->join('submenus as sm', 'pm.sub_menu_id', '=', 'sm.id')
            ->join('menus as m', 'sm.menu_id', '=', 'm.id')
            ->where('pm.profile_id', $profileId)
            ->where('sm.flag', 1)
            ->where('m.flag', 1)
            ->select(
                'm.id as menu_id',
                'm.menu_name',
                'm.menu_url',
                'm.icon as menu_icon',
                'sm.id as submenu_id',
                'sm.submenu_name',
                'sm.submenu_url',
                'sm.icon as submenu_icon'
            )
            ->orderBy('m.id')
            ->orderBy('sm.id')
            ->get();

        // Group by menu
        $menus = [];
        foreach ($submenus as $submenu) {
            $menus[$submenu->menu_id]['menu_name'] = $submenu->menu_name;
            $menus[$submenu->menu_id]['menu_url'] = $submenu->menu_url;
            $menus[$submenu->menu_id]['menu_icon'] = $submenu->menu_icon;
            $menus[$submenu->menu_id]['submenus'][] = [
                'id' => $submenu->submenu_id,
                'name' => $submenu->submenu_name,
                'url' => $submenu->submenu_url,
                'submenu_icon' => $submenu->submenu_icon,
            ];
        }

        return $menus;
    }
}
