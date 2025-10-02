<?php

namespace App\Http\Controllers;

use App\Exceptions\CommonCustomException;
use App\Models\Pengajuan_lokasi;
use App\Models\Pengajuan_lokasi_attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;


class PengajuanObjekController extends Controller
{

    public function PengajuanObjekPage()
    {

        $user = Auth::user();

        $sqlPermissionCreatePengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'create_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionEditPengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'edit_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionViewPengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'view_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionDeletePengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'delete_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionApproveRejectPengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'approve_dan_reject_pengajuan_objek'
                                        AND u.id = $user->id");


        $canCreate = DB::select($sqlPermissionCreatePengajuan);
        $canEdit = DB::select($sqlPermissionEditPengajuan);
        $canView = DB::select($sqlPermissionViewPengajuan);
        $canDelete = DB::select($sqlPermissionDeletePengajuan);
        $canApproveReject = DB::select($sqlPermissionApproveRejectPengajuan);

        $city = (new DependentDropdownController)->allCities();

        (array) $data = [
            'can_create' => $canCreate,
            'can_edit' => $canEdit,
            'can_view' => $canView,
            'can_delete' => $canDelete,
            'can_approve_and_reject' => $canApproveReject,
            'cities' => $city,
        ];

        return view('kelola_lokasi.pengajuan_objek', $data);

    }

    public function getPengajuanObjekListDatatable()
    {

        $user = Auth::user();

        $params = '';

        $sql = ('SELECT
                    pl.id AS id,
                    pl.nomor_pengajuan,
                    pl.alamat_lengkap,
                    pl."RT",
                    pl."RW",
                    iv.name AS nama_kelurahan,
                    idst.name AS nama_kecamatan,
                    pl."Wilayah",
                    ic.name AS nama_kota,
                    pl."PIC",
                    pl."tlp_PIC",
                    CONCAT(pl.panjang_tanah, \' x \', pl.lebar_tanah) AS luas_tanah,
                    CONCAT(pl.panjang_bangunan, \' x \', pl.lebar_bangunan) AS luas_bangunan,
                    pl.status_pengajuan AS status_pengajuan_raw,
                    s.flag_desc AS status_pengajuan
                FROM pengajuan_lokasi pl
                LEFT JOIN indonesia_cities ic ON pl."Kota" = ic.id::text
                LEFT JOIN indonesia_districts idst ON pl."Kecamatan" = idst.id::text
                LEFT JOIN indonesia_villages iv ON pl."Kelurahan" = iv.id::text
                LEFT JOIN statuses s ON pl.status_pengajuan = s.flag AND s.module = \'pengajuan_baru\'
                ORDER BY pl.id DESC');

        $sqlPermissionEditPengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'edit_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionViewPengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'view_pengajuan_objek'
                                        AND u.id = $user->id");

        $sqlPermissionDeletePengajuan = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'delete_pengajuan_objek'
                                        AND u.id = $user->id");

        $canEdit = DB::select($sqlPermissionEditPengajuan);
        $canView = DB::select($sqlPermissionViewPengajuan);
        $canDelete = DB::select($sqlPermissionDeletePengajuan);
        $data = DB::select($sql);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('actions', function($row) use ($canEdit, $canView, $canDelete) {
                $buttons = '';

                if (!empty($canEdit) || !empty($canView) || !empty($canDelete)) {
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

    public function getPengajuanObjekStatus(Request $request)
    {

        $data = Pengajuan_lokasi::where('id', $request->id)->pluck('status_pengajuan');
        return response()->json($data);

    }

    public function postNewPengajuanObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'tgl_waktu'                 => ['required', 'date'],

            'bentuk_objek'              => ['required', 'string'],
            'jenis_objek'               => ['required', 'string'],
            'objek_sewa_beli'           => ['required', 'string'],

            'alamat_lengkap'            => ['required', 'string'],
            'RT'                        => ['required', 'string'],
            'RW'                        => ['required', 'string'],

            'kota'                      => ['required', 'integer'],
            'kecamatan'                 => ['required', 'integer'],
            'kelurahan'                 => ['required', 'integer'],
            'wilayah'                   => ['required', 'string'],
            'lokasi'                    => ['required', 'string'],

            'panjang_lb'                => ['required', 'numeric'],
            'lebar_lb'                  => ['required', 'numeric'],
            'panjang_lt'                => ['required', 'numeric'],
            'lebar_lt'                  => ['required', 'numeric'],

            'hak_tanah'                 => ['required', 'string'],
            'pbg'                       => ['required', 'string'],
            'keterangan_pbg'            => ['nullable', 'string'],

            'estimasi_biaya'            => ['required'],
            'periode_sewa'              => ['required', 'string'],
            'sumber_air'                => ['required', 'string'],
            'keterangan_sumber_air'     => ['nullable', 'string'],
            'sumber_listrik'            => ['required', 'string'],
            'keterangan_sumber_listrik' => ['nullable', 'string'],
            'keterangan'                => ['nullable', 'string'],

            'pic'                       => ['required', 'string'],
            'telephone'                 => ['required', 'string'],

            // file upload
            'attachments'               => ['nullable'],
            'attachments.*'             => ['file', 'max:20480'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        // Process main form data
        $datePrefix = date('dmy');

        // Get count of today's submissions
        $count = DB::table('pengajuan_lokasi')
            ->whereDate('tanggal_pengajuan', DB::raw('CURRENT_DATE'))
            ->count() + 1;

        // Format nomor pengajuan (POB_DDMMYY_001)
        $nomorPengajuan = 'POB_'.$datePrefix.'_'.str_pad($count, 3, '0', STR_PAD_LEFT);

        $tgl_waktu       = $validated['tgl_waktu'];
        $bentuk_objek    = $validated['bentuk_objek'];
        $jenis_objek     = $validated['jenis_objek'];
        $objek_sewa_beli = $validated['objek_sewa_beli'];
        $alamat_lengkap  = $validated['alamat_lengkap'];
        $RT              = $validated['RT'] ?? null;
        $RW              = $validated['RW'] ?? null;
        $kota            = $validated['kota'];
        $kecamatan       = $validated['kecamatan'];
        $kelurahan       = $validated['kelurahan'];
        $wilayah         = $validated['wilayah'] ?? null;
        $lokasi          = $validated['lokasi'] ?? null;
        $panjang_lb      = $validated['panjang_lb'] ?? null;
        $lebar_lb        = $validated['lebar_lb'] ?? null;
        $panjang_lt      = $validated['panjang_lt'] ?? null;
        $lebar_lt        = $validated['lebar_lt'] ?? null;
        $hak_tanah       = $validated['hak_tanah'] ?? null;
        $pbg             = $validated['pbg'] ?? null;
        $keterangan_pbg  = $validated['keterangan_pbg'] ?? null;

        $estimasi_biaya  = $validated['estimasi_biaya'] ?? null;
        $perkiraan_biaya_sewa_tampung = $estimasi_biaya;
        $perkiraan_biaya_sewa_clean = str_replace(',', '', $perkiraan_biaya_sewa_tampung);
        $perkiraan_biaya_sewa = (int) $perkiraan_biaya_sewa_clean;

        $periode_sewa    = $validated['periode_sewa'] ?? null;
        $sumber_air      = $validated['sumber_air'] ?? null;
        $keterangan_sumber_air = $validated['keterangan_sumber_air'] ?? null;
        $sumber_listrik  = $validated['sumber_listrik'] ?? null;
        $keterangan_sumber_listrik = $validated['keterangan_sumber_listrik'] ?? null;
        $keterangan      = $validated['keterangan'] ?? null;
        $pic             = $validated['pic'];
        $telephone       = $validated['telephone'];
        $attachments     = $request->file('attachments');

        DB::beginTransaction();
        try {

            /** Insert data */
            $pengajuanObjek = Pengajuan_lokasi::create([
                'nomor_pengajuan'           => $nomorPengajuan,
                'jenis_objek'               => $jenis_objek,
                'bentuk_objek'              => $bentuk_objek,
                'sewa_beli'                 => $objek_sewa_beli,
                'PIC'                       => $pic,
                'tlp_PIC'                   => $telephone,
                'alamat_lengkap'            => $alamat_lengkap,
                'RT'                        => $RT,
                'RW'                        => $RW,
                'Kota'                      => $kota,
                'Kecamatan'                 => $kecamatan,
                'Kelurahan'                 => $kelurahan,
                'Wilayah'                   => $wilayah,
                'perkiraan_biaya_sewa'      => $perkiraan_biaya_sewa,
                'periode_sewa'              => $periode_sewa,
                'lokasi'                    => $lokasi,
                'panjang_bangunan'          => $panjang_lb,
                'lebar_bangunan'            => $lebar_lb,
                'panjang_tanah'             => $panjang_lt,
                'lebar_tanah'               => $lebar_lt,
                'hak_atas_tanah'            => $hak_tanah,
                'PBG'                       => $pbg,
                'Keterangan_PBG'            => $keterangan_pbg,
                'sumber_air'                => $sumber_air,
                'keterangan_sumber_air'     => $keterangan_sumber_air,
                'sumber_listrik'            => $sumber_listrik,
                'keterangan_sumber_listrik' => $keterangan_sumber_listrik,
                'Keterangan'                => $keterangan,
                'tanggal_pengajuan'         => $tgl_waktu,
                'status_pengajuan'          => 0,
                'created_at'                => now(),
                'updated_at'                => now(),
                'updated_by'                => $user?->id ?? null,
            ]);

            if ($request->hasFile('attachments')) {

                $index = 0;

                foreach ($attachments as $file) {

                    $index++;
                    $ext = $file->getClientOriginalExtension();
                    $newName = time().'_'.$nomorPengajuan.'_'.$index.'.'.$ext;
                    $path = $file->storeAs('pengajuan_attachments', $newName, 'public');

                    // Pengajuan_lokasi_attachment::create([
                        // 'id_pengajuan_lokasi' => $pengajuanObjek->id,
                        // 'path' => $path,
                        // 'created_at' => now(),
                        // 'created_by' => $user?->id ?? null,
                    // ]);

                    DB::table('pengajuan_lokasi_attachment')->insertGetId([
                        'id_pengajuan_lokasi' => $pengajuanObjek->id,
                        'path' => $path,
                        'created_at' => now(),
                        'created_by' => $user?->id ?? null,
                    ]);

                }
            }

            (string) $title = 'Success';
            (string) $message = 'Pengajuan Objek telah berhasil tersimpan dengan Nomor Pengajuan: '.$nomorPengajuan;
            (array) $data = [
                'trx_number' => $nomorPengajuan,
            ];
            (string) $route = route('/kelola_lokasi/pengajuan_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Pengajuan Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Pengajuan Objek request', 422, $e);
        }

    }

    public function getPengajuanObjekById(Request $request)
    {

        $user = Auth::user();

        $dataPengajuanObjek = Pengajuan_lokasi::where('id', $request->id)->first();

        if (! $dataPengajuanObjek) {
            return response()->json(['error' => 'Data not found'], 404);
        }

        return response()->json($dataPengajuanObjek);

    }

    public function getAttachmentPengajuanObjekById(Request $request)
    {

        $user = Auth::user();

        $dataPengajuanObjek = DB::table('pengajuan_lokasi_attachment')
            ->where('id_pengajuan_lokasi', $request->pengajuan_objek_id)
            ->get();

        return response()->json($dataPengajuanObjek);

    }

    public function postEditPengajuanObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id'                        => ['required', 'integer'],
            'tgl_waktu'                 => ['required', 'date'],

            'bentuk_objek'              => ['required', 'string'],
            'jenis_objek'               => ['required', 'string'],
            'objek_sewa_beli'           => ['required', 'string'],

            'alamat_lengkap'            => ['required', 'string'],
            'RT'                        => ['nullable', 'string'],
            'RW'                        => ['nullable', 'string'],

            'kota'                      => ['required', 'integer'],
            'kecamatan'                 => ['required', 'integer'],
            'kelurahan'                 => ['required', 'integer'],
            'wilayah'                   => ['nullable', 'string'],
            'lokasi'                    => ['nullable', 'string'],

            'panjang_lb'                => ['nullable', 'numeric'],
            'lebar_lb'                  => ['nullable', 'numeric'],
            'panjang_lt'                => ['nullable', 'numeric'],
            'lebar_lt'                  => ['nullable', 'numeric'],

            'hak_tanah'                 => ['nullable', 'string'],
            'pbg'                       => ['nullable', 'string'],
            'keterangan_pbg'            => ['nullable', 'string'],

            'estimasi_biaya'            => ['nullable'],
            'periode_sewa'              => ['nullable', 'string'],
            'sumber_air'                => ['nullable', 'string'],
            'keterangan_sumber_air'     => ['nullable', 'string'],
            'sumber_listrik'            => ['nullable', 'string'],
            'keterangan_sumber_listrik' => ['nullable', 'string'],
            'keterangan'                => ['nullable', 'string'],

            'pic'                       => ['required', 'string'],
            'telephone'                 => ['required', 'string'],

            'keep_old_ids'              => ['nullable', 'string'],
            'new_files'                 => ['nullable'],
            'new_files.*'               => ['file', 'max:20480'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $id                         = $validated['id'];
        $tgl_waktu                  = $validated['tgl_waktu'];
        $bentuk_objek               = $validated['bentuk_objek'];
        $jenis_objek                = $validated['jenis_objek'];
        $objek_sewa_beli            = $validated['objek_sewa_beli'];
        $alamat_lengkap             = $validated['alamat_lengkap'];
        $RT                         = $validated['RT'] ?? null;
        $RW                         = $validated['RW'] ?? null;
        $kota                       = $validated['kota'];
        $kecamatan                  = $validated['kecamatan'];
        $kelurahan                  = $validated['kelurahan'];
        $wilayah                    = $validated['wilayah'] ?? null;
        $lokasi                     = $validated['lokasi'] ?? null;
        $panjang_lb                 = $validated['panjang_lb'] ?? null;
        $lebar_lb                   = $validated['lebar_lb'] ?? null;
        $panjang_lt                 = $validated['panjang_lt'] ?? null;
        $lebar_lt                   = $validated['lebar_lt'] ?? null;
        $hak_tanah                  = $validated['hak_tanah'] ?? null;
        $pbg                        = $validated['pbg'] ?? null;
        $keterangan_pbg             = $validated['keterangan_pbg'] ?? null;

        $estimasi_biaya  = $validated['estimasi_biaya'] ?? null;
        $perkiraan_biaya_sewa_tampung = $estimasi_biaya;
        $perkiraan_biaya_sewa_clean = str_replace(',', '', $perkiraan_biaya_sewa_tampung);
        $perkiraan_biaya_sewa = (int) $perkiraan_biaya_sewa_clean;

        $periode_sewa               = $validated['periode_sewa'] ?? null;
        $sumber_air                 = $validated['sumber_air'] ?? null;
        $keterangan_sumber_air      = $validated['keterangan_sumber_air'] ?? null;
        $sumber_listrik             = $validated['sumber_listrik'] ?? null;
        $keterangan_sumber_listrik  = $validated['keterangan_sumber_listrik'] ?? null;
        $keterangan                 = $validated['keterangan'] ?? null;
        $pic                        = $validated['pic'];
        $telephone                  = $validated['telephone'];

        DB::beginTransaction();
        try {

            $pengajuanObjek = Pengajuan_lokasi::where('id', $id)->first();

            if (! $pengajuanObjek) {
                throw ValidationException::withMessages(['detail' => 'Data Pengajuan Objek tidak ditemukan!']);
            }

            $nomorPengajuan = $pengajuanObjek->nomor_pengajuan;

            $pengajuanObjek->update([
                'jenis_objek'               => $jenis_objek,
                'bentuk_objek'              => $bentuk_objek,
                'sewa_beli'                 => $objek_sewa_beli,
                'PIC'                       => $pic,
                'tlp_PIC'                   => $telephone,
                'alamat_lengkap'            => $alamat_lengkap,
                'RT'                        => $RT,
                'RW'                        => $RW,
                'Kota'                      => $kota,
                'Kecamatan'                 => $kecamatan,
                'Kelurahan'                 => $kelurahan,
                'Wilayah'                   => $wilayah,
                'perkiraan_biaya_sewa'      => $perkiraan_biaya_sewa,
                'periode_sewa'              => $periode_sewa,
                'lokasi'                    => $lokasi,
                'panjang_bangunan'          => $panjang_lb,
                'lebar_bangunan'            => $lebar_lb,
                'panjang_tanah'             => $panjang_lt,
                'lebar_tanah'               => $lebar_lt,
                'hak_atas_tanah'            => $hak_tanah,
                'PBG'                       => $pbg,
                'Keterangan_PBG'            => $keterangan_pbg,
                'sumber_air'                => $sumber_air,
                'keterangan_sumber_air'     => $keterangan_sumber_air,
                'sumber_listrik'            => $sumber_listrik,
                'keterangan_sumber_listrik' => $keterangan_sumber_listrik,
                'Keterangan'                => $keterangan,
                'tanggal_pengajuan'         => $tgl_waktu,
                'updated_at'                => now(),
                'updated_by'                => $user?->id ?? null,
            ]);

            $pengajuanId = $id;

            // 1. Ambil ID file lama yang masih dipakai
            $keepOldIds = json_decode($request->keep_old_ids, true) ?? [];

            // 2. Hapus file lama yang tidak ada di keepOldIds
            DB::table('pengajuan_lokasi_attachment')
                ->where('id_pengajuan_lokasi', $pengajuanId)
                ->whereNotIn('id', $keepOldIds)
                ->delete();

            // 3. Simpan file baru
            if ($request->hasFile('new_files')) {
                foreach ($request->file('new_files') as $file) {
                    $path = $file->store('pengajuan_attachments', 'public');

                    DB::table('pengajuan_lokasi_attachment')->insert([
                        'id_pengajuan_lokasi' => $pengajuanId,
                        'path' => $path,
                        'created_at' => now(),
                        'created_by' => $user?->id ?? null,
                    ]);
                }
            }

            (string) $title = 'Success';
            (string) $message = 'Pengajuan Objek telah berhasil tersimpan dengan Nomor Pengajuan: '.$nomorPengajuan;
            (array) $data = [
                'trx_number' => $nomorPengajuan,
            ];
            (string) $route = route('/kelola_lokasi/pengajuan_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Pengajuan Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Pengajuan Objek request', 422, $e);
        }

    }

    public function postApprovePengajuanObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idBan = $validated['id'];

        DB::beginTransaction();
        try {

            $pengajuanLokasi = DB::table('pengajuan_lokasi')->where('id', $idBan)->firstOrFail();

            $status = $pengajuanLokasi->jenis_objek;
            if ($status == 'sewa_baru') {
                $status = 'Sewa';
            } elseif ($status == 'beli_baru') {
                $status = 'Beli';
            }
            $datePrefix = date('my');
            $baseCode = 'OBJ_YM'.$datePrefix;

            // PROSES PEMBUATAN NOMOR OBJEK
            $sequence = DB::table('objek')
                ->whereRaw("nomor_objek LIKE '{$baseCode}%'")
                ->whereRaw('LENGTH(nomor_objek) = ?', [strlen($baseCode) + 3]) // Only main codes, not duplicates
                ->count() + 1;

            $nomorObjek = $baseCode.str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // UPDATE STATUS PENGAJUAN LOKASI MENJADI APPROVED
            DB::table('pengajuan_lokasi')->where('id', $idBan)->update([
                'status_pengajuan' => 1,
                'updated_at' => now(),
                'updated_by' => $user?->id ?? null,
            ]);

            $objekId = DB::table('objek')->insertGetId([
                'id_pengajuan_lokasi' => $idBan,
                'nomor_pengajuan' => $pengajuanLokasi->nomor_pengajuan,
                'nomor_objek' => $nomorObjek,
                'jenis_objek' => $pengajuanLokasi->jenis_objek,
                'bentuk_objek_sewa' => $pengajuanLokasi->bentuk_objek,
                'sewa_beli' => $pengajuanLokasi->sewa_beli,
                'alamat_lengkap' => $pengajuanLokasi->alamat_lengkap,
                'rt' => $pengajuanLokasi->RT,
                'rw' => $pengajuanLokasi->RW,
                'kota' => $pengajuanLokasi->Kota,
                'kecamatan' => $pengajuanLokasi->Kecamatan,
                'kelurahan' => $pengajuanLokasi->Kelurahan,
                'wilayah' => $pengajuanLokasi->Wilayah,
                'lokasi' => $pengajuanLokasi->lokasi,
                'pbg' => $pengajuanLokasi->PBG,
                'keterangan_pbg' => $pengajuanLokasi->Keterangan_PBG,
                'keterangan_alamat' => $pengajuanLokasi->Keterangan,
                'panjang_bangunan' => $pengajuanLokasi->panjang_bangunan,
                'lebar_bangunan' => $pengajuanLokasi->lebar_bangunan,
                'panjang_tanah' => $pengajuanLokasi->panjang_tanah,
                'lebar_tanah' => $pengajuanLokasi->lebar_tanah,
                'hak_atas_tanah' => $pengajuanLokasi->hak_atas_tanah,
                'tanggal_pengajuan' => $pengajuanLokasi->tanggal_pengajuan,
                'status_objek' => 0,
                'status' => $status,
                'created_at' => now(),
            ]);

            // Copy attachments from pengajuan to objek
            $attachments = DB::table('pengajuan_lokasi_attachment')
                ->where('id_pengajuan_lokasi', $idBan)
                ->get();

            foreach ($attachments as $attachment) {
                $sourcePath = storage_path('app/public/' . $attachment->path);
                $destinationPath = 'objek_attachments/' . basename($attachment->path);

                Storage::disk('public')->copy($attachment->path, $destinationPath);

                DB::table('objek_attachment')->insert([
                    'id_objek' => $objekId,
                    'path' => $destinationPath,
                    'created_at' => now(),
                    'created_by' => $attachment->created_by ?? $user?->id ?? null
                ]);
            }

            (string) $title = 'Success';
            (string) $message = 'Pengajuan Objek telah berhasil di-approve dengan Nomor Pengajuan: '.$pengajuanLokasi->nomor_pengajuan;
            (array) $data = [
                'trx_number' => $pengajuanLokasi->nomor_pengajuan,
            ];
            (string) $route = route('/kelola_lokasi/pengajuan_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Pengajuan Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Pengajuan Objek request', 422, $e);
        }

    }

    public function postRejectPengajuanObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
            'reason' => ['required'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idPengajuan = $validated['id'];
        $reason = $validated['reason'];

        DB::beginTransaction();
        try {

            $pengajuanLokasi = DB::table('pengajuan_lokasi')->where('id', $idPengajuan)->firstOrFail();

            // UPDATE STATUS PENGAJUAN MENJADI REJECT
            DB::table('pengajuan_lokasi')->where('id', $idPengajuan)->update([
                'status_pengajuan' => 2,
                'reject_reason' => $reason ?? null,
                'updated_at' => now(),
                'updated_by' => $user?->id ?? null,
            ]);

            (string) $title = 'Success';
            (string) $message = 'Pengajuan Objek telah berhasil di-reject dengan Nomor Pengajuan: '.$pengajuanLokasi->nomor_pengajuan;
            (array) $data = [
                'trx_number' => $pengajuanLokasi->nomor_pengajuan,
            ];
            (string) $route = route('/kelola_lokasi/pengajuan_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Pengajuan Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Pengajuan Objek request', 422, $e);
        }

    }

    public function postDeletePengajuanObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idPengajuan = $validated['id'];

        DB::beginTransaction();
        try {

            $tampungNoPengajuan = Pengajuan_lokasi::where('id', $idPengajuan)->pluck('nomor_pengajuan');

            // Delete attachments
            DB::table('pengajuan_lokasi_attachment')->where('id_pengajuan_lokasi', $idPengajuan)->delete();

            // Delete main record
            DB::table('pengajuan_lokasi')->where('id', $idPengajuan)->delete();

            (string) $title = 'Success';
            (string) $message = 'Pengajuan Objek telah berhasil dihapus dengan Nomor Pengajuan: '.$tampungNoPengajuan[0];
            (array) $data = [
                'trx_number' => $tampungNoPengajuan[0],
            ];
            (string) $route = route('/kelola_lokasi/pengajuan_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Pengajuan Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Pengajuan Objek request', 422, $e);
        }

    }

}
