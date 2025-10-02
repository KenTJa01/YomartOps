<?php

namespace App\Http\Controllers;

use App\Exceptions\CommonCustomException;
use App\Models\Objek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DataObjekController extends Controller
{

    public function DataObjekPage()
    {

        $user = Auth::user();

        $sqlPermissionCheckingDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'checking_data_objek_baru'
                                        AND u.id = $user->id");

        $sqlPermissionEditDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'edit_data_objek'
                                        AND u.id = $user->id");

        $sqlPermissionViewDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'view_data_objek'
                                        AND u.id = $user->id");

        $sqlPermissionDuplicateDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'duplicate_data_objek'
                                        AND u.id = $user->id");

        $sqlPermissionApproveRejectDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'approve_dan_reject_data_objek'
                                        AND u.id = $user->id");

        $canCheck = DB::select($sqlPermissionCheckingDataObjek);
        $canEdit = DB::select($sqlPermissionEditDataObjek);
        $canView = DB::select($sqlPermissionViewDataObjek);
        $canDuplicate = DB::select($sqlPermissionDuplicateDataObjek);
        $canApproveReject = DB::select($sqlPermissionApproveRejectDataObjek);
        $city = (new DependentDropdownController)->allCities();

        (array) $data = [
            'can_check' => $canCheck,
            'can_edit' => $canEdit,
            'can_view' => $canView,
            'can_duplicate' => $canDuplicate,
            'can_approve_reject' => $canApproveReject,
            'cities' => $city,
        ];

        return view('kelola_lokasi.data_objek', $data);

    }

    public function getDataObjekListDatatable()
    {

        $user = Auth::user();

        $params = '';

        $sql = ('
            SELECT
                o.id,
                o.nomor_pengajuan,
                o.nomor_objek,
                o.nama_store AS nama_toko,
                o.nama_sertifikat AS nama_di_sertifikat,
                o.status_objek AS status_objek_flag,
                CASE WHEN o.status_objek = 0 THEN \'Objek Baru\' WHEN o.status_objek = 1 THEN \'Data Diterima\' WHEN o.status_objek = 2 THEN \'Disetujui\' WHEN o.status_objek = 3 THEN \'Ditolak\' ELSE \'Status Tidak Diketahui\'
                END AS status_objek,
                o.status AS status,
                o.alamat_lengkap,
                c.name AS kota,
                d.name AS kecamatan,
                v.name AS kelurahan,
                o.wilayah,
                o.regional,
                o.cluster,
                o.lokasi,
                (COALESCE(o.panjang_tanah,0) * COALESCE(o.lebar_tanah,0))::numeric(10,2) AS luas_tanah,
                (COALESCE(o.panjang_bangunan,0) * COALESCE(o.lebar_bangunan,0))::numeric(10,2) AS luas_bangunan,
                o.hak_atas_tanah,
                pl."PBG" AS pbg,
                pl."Keterangan_PBG" AS keterangan_pbg,
                o.slf AS slf,
                o.nib,
                o.nama_pemilik,
                pl."tlp_PIC" AS kontak_pemilik,
                o.tgl_perjanjian_sewa AS tanggal_perjanjian,
                pl."Keterangan" AS keterangan,
                o.nop,
                o.atas_nama_pbb AS atas_nama,
                o.tanggungan_pbb AS tanggungan,
                o.masa_tanggungan_pbb AS masa_tanggungan,
                o.tgl_awal_sewa AS tanggal_mulai,
                o.tgl_akhir_sewa AS tanggal_berakhir,
                o.tanggal_opening,
                o.jenis_objek
            FROM objek o
            INNER JOIN pengajuan_lokasi pl ON o.id_pengajuan_lokasi = pl.id
            LEFT JOIN indonesia_cities c ON o.kota::bigint = c.id
            LEFT JOIN indonesia_districts d ON o.kecamatan::bigint = d.id
            LEFT JOIN indonesia_villages v ON o.kelurahan::bigint = v.id
            ORDER BY o.id DESC;
        ');


        $sqlPermissionCheckingDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'checking_data_objek_baru'
                                        AND u.id = $user->id");

        $sqlPermissionEditDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'edit_data_objek'
                                        AND u.id = $user->id");

        $sqlPermissionViewDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'view_data_objek'
                                        AND u.id = $user->id");

        $sqlPermissionDuplicateDataObjek = ("SELECT  pp.id, perm.key, s.submenu_name, u.username
                                    FROM profile_permissions pp, permissions perm, submenus s, profiles p, users u
                                    WHERE pp.profile_id = p.id
                                        AND pp.permission_id = perm.id
                                        AND u.profile_id = p.id
                                        AND perm.sub_menu_id = s.id
                                        AND perm.key = 'duplicate_data_objek'
                                        AND u.id = $user->id");

        $canCheck = DB::select($sqlPermissionCheckingDataObjek);
        $canEdit = DB::select($sqlPermissionEditDataObjek);
        $canView = DB::select($sqlPermissionViewDataObjek);
        $canDuplicate = DB::select($sqlPermissionDuplicateDataObjek);
        $data = DB::select($sql);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('actions', function($row) use ($canCheck, $canEdit, $canView, $canDuplicate) {
                $buttons = '';

                if (!empty($canCheck) || !empty($canEdit) || !empty($canView) || !empty($canDuplicate)) {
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

    public function getDataObjekStatus(Request $request)
    {

        $data = Objek::where('id', $request->id)->pluck('status_objek');
        return response()->json($data);

    }

    public function getDataObjekById(Request $request)
    {

        $user = Auth::user();

        $dataObjek = Objek::where('id', $request->id)->first();
        $dataPengajuanLokasi = DB::table('pengajuan_lokasi')->where('id', $dataObjek->id_pengajuan_lokasi)->first();

        if (! $dataObjek) {
            return response()->json(['error' => 'Data not found'], 404);
        }

        $data = [
            'data_objek' => $dataObjek,
            'data_pengajuan_lokasi' => $dataPengajuanLokasi,
        ];

        return response()->json($data);

    }


    public function getAttachmentDataObjekById(Request $request)
    {

        $user = Auth::user();

        $dataObjek = DB::table('objek_attachment')
            ->where('id_objek', $request->id_objek)
            ->get();

        return response()->json($dataObjek);

    }

    public function postAcceptDataObjek(Request $request)
    {
        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idObjek = $validated['id'];

        DB::beginTransaction();
        try {
            $dataObjek = Objek::where('id', $idObjek)->first();

            $dataObjek->status_objek = 1;
            $dataObjek->updated_at = now()->format('Y-m-d H:i:s');
            $dataObjek->updated_by = $user?->id ?? null;
            $dataObjek->save();

            $title = 'Success';
            $message = 'Data Objek telah diterima kelengkapan datanya dengan Nomor Objek: ' . $dataObjek->nomor_objek;
            $data = [
                'trx_number' => $dataObjek->nomor_objek,
            ];
            $route = url('/kelola_lokasi/data_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Data Objek request', [
                'userId' => $user?->id,
                'userName' => $user?->name,
                'errors' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Data Objek request', 422, $e);
        }

    }

    public function postRejectDataObjek(Request $request)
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

        $idObjek = $validated['id'];
        $reason = $validated['reason'];

        DB::beginTransaction();
        try {
            $dataObjek = Objek::where('id', $idObjek)->first();

            $dataObjek->status_objek = 3;
            $dataObjek->reject_reason = $reason ?? null;
            $dataObjek->updated_at = now()->format('Y-m-d H:i:s');
            $dataObjek->updated_by = $user?->id ?? null;
            $dataObjek->save();

            $title = 'Success';
            $message = 'Data Objek telah berhasil ditolak dengan Nomor Objek: ' . $dataObjek->nomor_objek;
            $data = [
                'trx_number' => $dataObjek->nomor_objek,
            ];
            $route = url('/kelola_lokasi/data_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Data Objek request', [
                'userId' => $user?->id,
                'userName' => $user?->name,
                'errors' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Data Objek request', 422, $e);
        }

    }

    public function postEditDataObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id'                        => ['required', 'integer'],
            'tgl_waktu'                 => ['required', 'date'],

            'bentuk_objek'              => ['required', 'string'],
            'jenis_objek'               => ['required', 'string'],
            'objek_sewa_beli'           => ['required', 'string'],
            'nama_store'                => ['required', 'string'],
            'nama_di_sertifikat'        => ['required', 'string'],
            'kode_store'                => ['nullable', 'string'],
            'keterangan_general'        => ['nullable', 'string'],
            'inisial_store'             => ['nullable', 'string'],
            'tanggal_opening'           => ['nullable', 'date'],

            'alamat_lengkap'            => ['required', 'string'],
            'panjang_lb'                => ['nullable', 'numeric'],
            'lebar_lb'                  => ['nullable', 'numeric'],
            'panjang_lt'                => ['nullable', 'numeric'],
            'lebar_lt'                  => ['nullable', 'numeric'],
            'RT'                        => ['nullable', 'string'],
            'RW'                        => ['nullable', 'string'],
            'kota'                      => ['required', 'string'],
            'kecamatan'                 => ['required', 'string'],
            'kelurahan'                 => ['required', 'string'],

            'hak_tanah'                 => ['nullable', 'string'],
            'pbg'                       => ['nullable', 'string'],
            'keterangan_pbg'            => ['nullable', 'string'],
            'slf'                       => ['nullable', 'string'],
            'wilayah'                   => ['required', 'string'],
            'nib'                       => ['nullable', 'string'],
            'regional'                  => ['nullable', 'string'],
            'keterangan_alamat'         => ['nullable', 'string'],
            'cluster'                   => ['nullable', 'integer'],
            'lokasi'                    => ['nullable', 'string'],

            'nik_pemilik'               => ['nullable', 'string'],
            'kontak_pemilik'            => ['nullable', 'string'],
            'nama_pemilik'              => ['nullable', 'string'],

            'tanggal_perjanjian'        => ['nullable', 'date'],
            'tanggal_mulai'             => ['nullable', 'date'],
            'keterangan_perjanjian_sewa'=> ['nullable', 'string'],
            'tanggal_berakhir'          => ['nullable', 'date'],

            'nop'                       => ['nullable', 'string'],
            'tanggungan'                => ['nullable', 'string'],
            'atas_nama'                 => ['nullable', 'string'],
            'masa_tanggungan'           => ['nullable', 'string'],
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
        $nama_store                 = $validated['nama_store'];
        $nama_di_sertifikat         = $validated['nama_di_sertifikat'];
        $kode_store                 = $validated['kode_store'] ?? null;
        $keterangan_general         = $validated['keterangan_general'] ?? null;
        $inisial_store              = $validated['inisial_store'] ?? null;
        $tanggal_opening            = $validated['tanggal_opening'] ?? null;
        $alamat_lengkap             = $validated['alamat_lengkap'];
        $panjang_lb                 = $validated['panjang_lb'] ?? null;
        $lebar_lb                   = $validated['lebar_lb'] ?? null;
        $panjang_lt                 = $validated['panjang_lt'] ?? null;
        $lebar_lt                   = $validated['lebar_lt'] ?? null;
        $RT                         = $validated['RT'] ?? null;
        $RW                         = $validated['RW'] ?? null;
        $kota                       = $validated['kota'];
        $kecamatan                  = $validated['kecamatan'];
        $kelurahan                  = $validated['kelurahan'];
        $hak_tanah                  = $validated['hak_tanah'] ?? null;
        $pbg                        = $validated['pbg'] ?? null;
        $keterangan_pbg             = $validated['keterangan_pbg'] ?? null;
        $slf                        = $validated['slf'] ?? null;
        $wilayah                    = $validated['wilayah'];
        $nib                        = $validated['nib'] ?? null;
        $regional                   = $validated['regional'] ?? null;
        $keterangan_alamat          = $validated['keterangan_alamat'] ?? null;
        $cluster                    = $validated['cluster'] ?? null;
        $lokasi                     = $validated['lokasi'] ?? null;
        $nik_pemilik                = $validated['nik_pemilik'] ?? null;
        $kontak_pemilik             = $validated['kontak_pemilik'] ?? null;
        $nama_pemilik               = $validated['nama_pemilik'] ?? null;
        $tanggal_perjanjian         = $validated['tanggal_perjanjian'] ?? null;
        $tanggal_mulai              = $validated['tanggal_mulai'] ?? null;
        $keterangan_perjanjian_sewa = $validated['keterangan_perjanjian_sewa'] ?? null;
        $tanggal_berakhir           = $validated['tanggal_berakhir'] ?? null;
        $nop                        = $validated['nop'] ?? null;

        $tanggungan                 = $validated['tanggungan'] ?? null;
        $tanggungan_tampung         = $tanggungan;
        $tanggungan_clean           = str_replace(',', '', $tanggungan_tampung);
        $tanggungan_pbb             = (int) $tanggungan_clean;

        $atas_nama                  = $validated['atas_nama'] ?? null;
        $masa_tanggungan            = $validated['masa_tanggungan'] ?? null;

        DB::beginTransaction();
        try {

            $dataObjek = Objek::where('id', $id)->first();

            if (! $dataObjek) {
                throw ValidationException::withMessages(['detail' => 'Data Pengajuan Objek tidak ditemukan!']);
            }

            $nomorObjek = $dataObjek->nomor_objek;

            $dataObjek->update([
                'tanggal_pengajuan'        => $tgl_waktu,
                'bentuk_objek_sewa'        => $bentuk_objek,
                'jenis_objek'              => $jenis_objek,
                'sewa_beli'                => $objek_sewa_beli,

                'nama_store'               => $nama_store,
                'nama_sertifikat'          => $nama_di_sertifikat,
                'kode_store'               => $kode_store,
                'keterangan_general'       => $keterangan_general,
                'init_store'               => $inisial_store,
                'tanggal_opening'          => $tanggal_opening,

                'alamat_lengkap'           => $alamat_lengkap,
                'panjang_bangunan'         => $panjang_lb,
                'lebar_bangunan'           => $lebar_lb,
                'panjang_tanah'            => $panjang_lt,
                'lebar_tanah'              => $lebar_lt,
                'rt'                       => $RT,
                'rw'                       => $RW,
                'kota'                     => $kota,
                'kecamatan'                => $kecamatan,
                'kelurahan'                => $kelurahan,

                'hak_atas_tanah'           => $hak_tanah,
                'pbg'                      => $pbg,
                'keterangan_pbg'           => $keterangan_pbg,
                'slf'                      => $slf,
                'wilayah'                  => $wilayah,
                'nib'                      => $nib,
                'regional'                 => $regional,
                'keterangan_alamat'        => $keterangan_alamat,
                'cluster'                  => $cluster,
                'lokasi'                   => $lokasi,

                'nik_pemilik'              => $nik_pemilik,
                'nama_pemilik'             => $nama_pemilik,
                'kontak_pemilik'           => $kontak_pemilik,

                'tgl_perjanjian_sewa'      => $tanggal_perjanjian,
                'tgl_awal_sewa'            => $tanggal_mulai,
                'tgl_akhir_sewa'           => $tanggal_berakhir,
                'ket_perjanjian_sewa'      => $keterangan_perjanjian_sewa,

                'nop'                      => $nop,
                'tanggungan_pbb'           => $tanggungan_pbb,
                'atas_nama_pbb'            => $atas_nama,
                'masa_tanggungan_pbb'      => $masa_tanggungan,

                'updated_at'               => now()->format('Y-m-d H:i:s'),
                'updated_by'               => $user?->id ?? null,
            ]);


            $objekId = $id;

            // 1. Ambil ID file lama yang masih dipakai
            $keepOldIds = json_decode($request->keep_old_ids, true) ?? [];

            // 2. Hapus file lama yang tidak ada di keepOldIds
            DB::table('objek_attachment')
                ->where('id_objek', $objekId)
                ->whereNotIn('id', $keepOldIds)
                ->delete();

            // 3. Simpan file baru
            if ($request->hasFile('new_files')) {
                foreach ($request->file('new_files') as $file) {
                    $path = $file->store('pengajuan_attachments', 'public');

                    DB::table('objek_attachment')->insert([
                        'id_objek' => $objekId,
                        'path' => $path,
                        'created_at' => now(),
                        'created_by' => $user?->id ?? null,
                    ]);
                }
            }

            (string) $title = 'Success';
            (string) $message = 'Data Objek telah berhasil diperbaharui dengan Nomor Objek: '.$nomorObjek;
            (array) $data = [
                'trx_number' => $nomorObjek,
            ];
            (string) $route = route('/kelola_lokasi/data_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Data Objek request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Data Objek request', 422, $e);
        }

    }

    public function postApproveDataObjek(Request $request)
    {
        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idObjek = $validated['id'];

        DB::beginTransaction();
        try {
            $dataObjek = Objek::where('id', $idObjek)->first();

            $dataObjek->status_objek = 2;
            $dataObjek->updated_at = now()->format('Y-m-d H:i:s');
            $dataObjek->updated_by = $user?->id ?? null;
            $dataObjek->save();

            $title = 'Success';
            $message = 'Data Objek telah disetujui dengan Nomor Objek: ' . $dataObjek->nomor_objek;
            $data = [
                'trx_number' => $dataObjek->nomor_objek,
            ];
            $route = url('/kelola_lokasi/data_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Data Objek request', [
                'userId' => $user?->id,
                'userName' => $user?->name,
                'errors' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Data Objek request', 422, $e);
        }

    }

    public function postDuplicateDataObjek(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'id' => ['required', 'integer'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $idObjek = $validated['id'];

        DB::beginTransaction();
        try {

            // 1. Get the original record
            $original = DB::table('objek')
                ->where('id', $idObjek)
                ->first();

            if (!$original) {
                return response()->json([
                    'success' => false,
                    'message' => 'Original data not found'
                ], 404);
            }

            // 2. Check if the nomor_objek already has a duplicate suffix (_1, _2, etc.)
            if (preg_match('/_\d+$/', $original->nomor_objek)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak bisa menduplikat data yang terduplikat'
                ], 400);
            }

            // 3. Find the next available sequence number
            $baseNumber = $original->nomor_objek;
            $sequence = 1;

            $existingDuplicates = DB::table('objek')
                ->where('nomor_objek', 'like', $baseNumber . '_%')
                ->pluck('nomor_objek');

            if ($existingDuplicates->isNotEmpty()) {
                $maxSequence = $existingDuplicates->map(function($item) use ($baseNumber) {
                    return (int) str_replace($baseNumber . '_', '', $item);
                })->max();

                $sequence = $maxSequence + 1;
            }

            // 4. Create new record data by converting stdClass to array
            $newData = (array) $original;

            // Remove the id and timestamps
            unset($newData['id']);
            unset($newData['created_at']);
            unset($newData['updated_at']);

            // 5. Update specific fields
            $newData['nomor_objek'] = $baseNumber . '_' . $sequence;
            // $newData['status_objek'] = 1;
            $newData['created_at'] = now();
            $newData['updated_at'] = now();

            // 6. Insert the duplicate record
            $newId = DB::table('objek')->insertGetId($newData);

            $title = 'Success';
            $message = 'Data Objek telah diduplikat dengan Nomor Objek: ' . $original->nomor_objek;
            $data = [
                'trx_number' => $original->nomor_objek,
            ];
            $route = url('/kelola_lokasi/data_objek');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit Data Objek request', [
                'userId' => $user?->id,
                'userName' => $user?->name,
                'errors' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit Data Objek request', 422, $e);
        }

    }

}
