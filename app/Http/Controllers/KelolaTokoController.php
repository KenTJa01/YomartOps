<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\View\View;

class KelolaTokoController extends Controller
{

    public function listTokoPage()
    {
        return view('kelola_toko.list_kelola_toko');
    }

    public function getListTokoDatatable()
    {

        $user = Auth::user();
        $profile = Profile::where('id', $user->profile_id)->first();

        $params = '';

        $sql = ("SELECT*FROM toko AS t");

        $sqlPermissionViewBan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'view_data_ban'
                                        AND u.id = $user->id");

        $sqlPermissionCancelBan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'cancel_data_ban'
                                        AND u.id = $user->id");

        $canView = DB::select($sqlPermissionViewBan);
        $canCancel = DB::select($sqlPermissionCancelBan);
        $data = DB::select($sql);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('actions', function($row) use ($canView, $canCancel) {
                $buttons = '';

                if (!empty($canView) || !empty($canCancel)) {
                    $buttons = '
                        <button type="button" class="dropdown-trigger-button p-2 rounded-lg bg-white hover:bg-yoorange-300 focus:bg-gray-300" data-id="' . $row->id . '">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.42847 6.85693H20.5713" stroke="#b0b0b0" stroke-width="2.57143" stroke-linecap="round"/>
                                <path d="M3.42847 12H20.5713" stroke="#b0b0b0" stroke-width="2.57143" stroke-linecap="round"/>
                                <path d="M3.42847 17.1431H20.5713" stroke="#b0b0b0" stroke-width="2.57143" stroke-linecap="round"/>
                            </svg>
                        </button>';
                }

                return $buttons;

            })
            ->rawColumns(['actions'])
            ->make(true);

    }

    public function formTambahTokoPage()
    {
        return view('kelola_toko.form_kelola_toko');
    }

}
