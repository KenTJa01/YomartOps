<?php

namespace App\Http\Controllers;

use App\Exceptions\CommonCustomException;
use App\Models\ban_header;
use App\Models\ban_jual_beli_baru;
use App\Models\ban_jual_beli_baru_attachment;
use App\Models\ban_jual_beli_baru_termin;
use App\Models\ban_perpanjang_sewa_instansi;
use App\Models\ban_perpanjang_sewa_instansi_attachment;
use App\Models\ban_perpanjang_sewa_instansi_sewa;
use App\Models\ban_perpanjang_sewa_instansi_termin;
use App\Models\ban_perpanjang_sewa_reguler;
use App\Models\ban_perpanjang_sewa_reguler_attachment;
use App\Models\ban_perpanjang_sewa_reguler_termin;
use App\Models\Ban_sewa_instansi;
use App\Models\ban_sewa_instansi_attachment;
use App\Models\ban_sewa_instansi_sewa;
use App\Models\ban_sewa_instansi_termin;
use App\Models\Ban_sewa_reguler;
use App\Models\Ban_sewa_reguler_attachment;
use App\Models\Ban_sewa_reguler_termin;
use App\Models\ban_suntik_tahun_instansi;
use App\Models\ban_suntik_tahun_instansi_attachment;
use App\Models\ban_suntik_tahun_instansi_sewa;
use App\Models\ban_suntik_tahun_instansi_termin;
use App\Models\ban_suntik_tahun_reguler;
use App\Models\ban_suntik_tahun_reguler_attachment;
use App\Models\ban_suntik_tahun_reguler_termin;
use App\Models\Bank;
use App\Models\Profile;
use App\Models\Status;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\View\View;

class DataBanController extends Controller
{

    public function listDataBanPage()
    {

        $user = Auth::user();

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

        (array) $data = [
            'can_view' => $canView,
            'can_cancel' => $canCancel,
        ];

        return view('kelola_lokasi.list_data_ban', $data);

    }

    public function getBanListDatatable()
    {

        $user = Auth::user();
        $profile = Profile::where('id', $user->profile_id)->first();

        $isSuperAdmin = 1;
        $isAdmin = 2;
        $isSuperman = 100;

        $params = '';

        $sql = ("SELECT
                    bh.id,
                    bh.nomor_ban,
                    bh.no_objek,
                    bh.jenis_ban,
                    (CASE WHEN bh.status = 0 THEN 'BAN Baru' ELSE 'Dibatalkan' END) AS status,
                    x.lokasi,
                    x.tempat_nego,
                    x.negosiator_yomart,
                    x.negosiator_pemilik,
                    x.sewa_beli,
                    x.bentuk_objek_sewa
                FROM ban_headers AS bh
                LEFT JOIN (
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_sewa_regulers
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_sewa_instansis
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_perpanjang_sewa_regulers
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_perpanjang_sewa_instansis
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_suntik_tahun_regulers
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_suntik_tahun_instansis
                    UNION ALL
                    SELECT nomor_ban, lokasi, tempat_nego, negosiator_yomart, negosiator_pemilik, sewa_beli, bentuk_objek_sewa
                        FROM ban_jual_beli_barus
                ) AS x
                    ON bh.nomor_ban = x.nomor_ban;");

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

    public function formDataBanPage()
    {

        return view('kelola_lokasi.form_data_ban');

    }

    public function getApprovedDataNomorObjek()
    {

        $data = DB::table('objek')->whereIn('status_objek', [1, 2])->orderBy('id', 'desc')->get();
        return response()->json($data);

    }

    public function getObjekById(Request $request)
    {

        $id = $request->id;
        $data = DB::table('objek')->where('id', $id)->first();
        $kota = DB::table('indonesia_cities')->where('id', $data->kota)->first();
        $kelurahan = DB::table('indonesia_villages')->where('id', $data->kelurahan)->first();
        $kecamatan = DB::table('indonesia_districts')->where('id', $data->kecamatan)->first();

            return response()->json([
                'data' => $data,
                'kota' => $kota,
                'kelurahan' => $kelurahan,
                'kecamatan' => $kecamatan,
            ]);

    }

    public function getBanStatusCancel(Request $request)
    {

        $id = $request->id_ban;
        $data = ban_header::where('id', $id)->first()->status;

        return response()->json($data);

    }

    public function postNewDataBAN(Request $request)
    {

        $user = Auth::user();

        $validate = Validator::make($request->all(), [
            'dataHeader' => ['required'],
            'dataNegosiator' => ['required'],
            'dataObjekSewa' => ['required'],
            'data01' => ['required'],
            'data02' => ['required'],
            'files' => ['nullable'],
            'files.*' => ['file', 'max:20480'],
        ]);

        if ($validate->fails()) {
            throw new ValidationException($validate);
        }
        $validated = $validate->validated();

        $dataHeader = json_decode($validated['dataHeader'], true);
        $dataNegosiator = json_decode($validated['dataNegosiator'], true);
        $dataObjekSewa = json_decode($validated['dataObjekSewa'], true);
        $data01 = json_decode($validated['data01'], true);
        $data02 = json_decode($validated['data02'], true);

        $data = [
            'dataHeader' => $dataHeader,
            'dataNegosiator' => $dataNegosiator,
            'dataObjekSewa' => $dataObjekSewa,
            'data01' => $data01,
            'data02' => $data02,
        ];

        // return response()->json($data);

        // BREAKDOWN DATA HEADER
        for ( $i = 0; $i < count($dataHeader); $i++ ) {

            if ( $i == 0 ) {

                // TANGGAL WAKTU BAN
                $tanggal_waktu_tampung = $dataHeader[$i];
                $tanggal_waktu = Carbon::createFromFormat('Y-m-d', $tanggal_waktu_tampung, 'Asia/Jakarta')->setTimezone('Asia/Jakarta');

            } else if ( $i == 1 ) {

                // GET DATA OBJEK
                $idObjek = $dataHeader[$i];
                $dataObjek = DB::table('objek')->where('id', $idObjek)->first();

            } else if ( $i == 2 ) {

                // JENIS BAN
                $jenis_ban = $dataHeader[$i];

            }

        }

        $YearMonthDay = Carbon::parse($tanggal_waktu)->setTimezone('Asia/Jakarta')->format('dmY');

        if ( $jenis_ban == "Sewa Baru Reguler" ) {

            $prefixNoBan = 'BAN_SBR_'.$YearMonthDay.'_';
            $table = "ban_sewa_regulers";

        } else if ( $jenis_ban == "Sewa Baru Instansi" ) {

            $prefixNoBan = 'BAN_SBI_'.$YearMonthDay.'_';
            $table = "ban_sewa_instansis";

        } else if ( $jenis_ban == "Perpanjang Sewa" ) {

            $prefixNoBan = 'BAN_PSR_'.$YearMonthDay.'_';
            $table = "ban_perpanjang_sewa_regulers";

        } else if ( $jenis_ban == "Perpanjang Sewa Instansi" ) {

            $prefixNoBan = 'BAN_PSI_'.$YearMonthDay.'_';
            $table = "ban_perpanjang_sewa_instansis";

        } else if ( $jenis_ban == "Suntik Tahun" ) {

            $prefixNoBan = 'BAN_STR_'.$YearMonthDay.'_';
            $table = "ban_suntik_tahun_regulers";

        } else if ( $jenis_ban == "Suntik Tahun Instansi" ) {

            $prefixNoBan = 'BAN_STI_'.$YearMonthDay.'_';
            $table = "ban_suntik_tahun_instansis";

        } else if ( $jenis_ban == "Jual Beli Baru" ) {

            $prefixNoBan = 'BAN_JBB_'.$YearMonthDay.'_';
            $table = "ban_jual_beli_barus";

        }

        if (isset($table)) {
            $sql = "SELECT COALESCE(MAX(TO_NUMBER(RIGHT(nomor_ban,3), '999')),0) AS no
                    FROM {$table}
                    WHERE nomor_ban LIKE '$prefixNoBan%'";

            $data = DB::select($sql);
            $seqNum = ($data[0]->no ?? 0) + 1;

            // NOMOR BAN
            $nomor_ban = $prefixNoBan . str_pad($seqNum, 3, '0', STR_PAD_LEFT);
        }

        // BREAKDOWN DATA NEGOSIATOR
        for ( $j = 0; $j < count($dataNegosiator); $j++ ) {

            if ( $j == 0 ) {

                // LOKASI
                $lokasi = $dataNegosiator[$j];

            } else if ( $j == 1 ) {

                // TEMPAT NEGO
                $tempat_nego = $dataNegosiator[$j];

            } else if ( $j == 2 ) {

                // NEGOSIATOR YOMART
                $negosiator_yomart = $dataNegosiator[$j];

            } else if ( $j == 3 ) {

                // NEGOSIATOR PEMILIK
                $negosiator_pemilik = $dataNegosiator[$j];

            } else if ( $j == 4 ) {

                // NO. TELP PEMILIK
                $tlp_negosiator_pemilik = $dataNegosiator[$j];

            } else if ( $j == 5 ) {

                // KETERANGAN PEMILIK
                $keterangan_pemilik = $dataNegosiator[$j];

            }

        }

        // BREAKDOWN DATA OBJEK SEWA
        for ( $k = 0; $k < count($dataObjekSewa); $k++ ) {

            if ( $k == 0 ) {

                // OBJEK SEWA/BELI
                $sewa_beli = $dataObjekSewa[$k];

            } else if ( $k == 1 ) {

                // BENTUK OBJEK SEWA
                $bentuk_objek_sewa = $dataObjekSewa[$k];

            } else if ( $k == 2 ) {

                // ALAMAT LENGKAP
                $alamat_lengkap = $dataObjekSewa[$k];

            } else if ( $k == 3 ) {

                // RT
                $rt = $dataObjekSewa[$k];

            } else if ( $k == 4 ) {

                // RW
                $rw = $dataObjekSewa[$k];

            } else if ( $k == 5 ) {

                // PEMILIK
                $nama_pemilik = $dataObjekSewa[$k];

            } else if ( $k == 6 ) {

                // HAK ATAS TANAH
                $hak_atas_tanah = $dataObjekSewa[$k];

            } else if ( $k == 7 ) {

                // PANJANG BANGUNAN
                $panjang_bangunan = $dataObjekSewa[$k];

            } else if ( $k == 8 ) {

                // LEBAR BANGUNAN
                $lebar_bangunan = $dataObjekSewa[$k];

            } else if ( $k == 9 ) {

                // PANJANG TANAH
                $panjang_tanah = $dataObjekSewa[$k];

            } else if ( $k == 10 ) {

                // LEBAR TANAH
                $lebar_tanah = $dataObjekSewa[$k];

            } else if ( $k == 11 ) {

                // WILAYAH
                $wilayah =  $dataObjekSewa[$k];

            } else if ( $k == 12 ) {

                // KECAMATAN
                $kecamatan =  $dataObjekSewa[$k];

            } else if ( $k == 13 ) {

                // KELURAHAN
                $kelurahan =  $dataObjekSewa[$k];

            } else if ( $k == 14 ) {

                // KOTA
                $kota =  $dataObjekSewa[$k];

            }


        }

        if ( $jenis_ban == "Sewa Baru Reguler" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // MASA SEWA
                    $masa_sewa = $data01[$m];

                } else if ( $m == 2 ) {

                    // KETERANGAN SEWA
                    $keterangan_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 4 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 5 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 6 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 7 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 8 ) {

                    // KETERANGAN PPH
                    $keterangan_pph = $data01[$m];

                } else if ( $m == 9 ) {

                    // TIANG LISTRIK
                    $tiang_listrik = $data01[$m];

                } else if ( $m == 10 ) {

                    // KETERANGAN TIANG LISTRIK
                    $keterangan_tiang_listrik = $data01[$m];

                } else if ( $m == 11 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 12 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Sewa Baru Instansi" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa_main = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // SEWA
                    $sewa = $data01[$m];


                } else if ( $m == 2 ) {

                    // SATUAN SEWA
                    $satuan_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // KETERANGAN SEWA
                    $keterangan_sewa = $data01[$m];

                } else if ( $m == 4 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 5 ) {

                    // COST OF MONEY
                    $cost_of_money_tampung = $data01[$m];
                    $cost_of_money_clean = str_replace(',', '', $cost_of_money_tampung);
                    $cost_of_money = (int) $cost_of_money_clean;

                } else if ( $m == 6 ) {

                    // KETERANGAN COST OF MONEY
                    $keterangan_cost_of_money = $data01[$m];

                } else if ( $m == 7 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 8 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 9 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 10 ) {

                    // KETERANGAN PPH
                    $keterangan_pph = $data01[$m];

                } else if ( $m == 11 ) {

                    // TIANG LISTRIK
                    $tiang_listrik = $data01[$m];

                } else if ( $m == 12 ) {

                    // KETERANGAN TIANG LISTRIK
                    $keterangan_tiang_listrik = $data01[$m];

                } else if ( $m == 13 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 14 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                } else if ( $m == 15 ) {

                    // ARRAY HARGA SEWA
                    $harga_sewa = $data01[$m];

                } else if ( $m == 16 ) {

                    // ARRAY SERVICE CHARGE
                    $service_charge = $data01[$m];

                } else if ( $m == 17 ) {

                    // KETERANGAN SEWA
                    $keterangan_sewa = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Perpanjang Sewa" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // TANGGAL MULAI SEWA
                    $start_date_periode_sewa = $data01[$m];

                } else if ( $m == 2 ) {

                    // TANGGAL AKHIR SEWA
                    $end_date_periode_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // KETERANGAN PERIODE SEWA
                    $keterangan_periode_sewa = $data01[$m];

                } else if ( $m == 4 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 5 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 6 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 7 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 8 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 9 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 10 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Perpanjang Sewa Instansi" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa_main = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // SEWA
                    $sewa = $data01[$m];


                } else if ( $m == 2 ) {

                    // SATUAN SEWA
                    $satuan_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // START DATE PERIODE SEWA
                    $start_date_periode_sewa = $data01[$m];

                } else if ( $m == 4 ) {

                    // END DATE PERIODE SEWA
                    $end_date_periode_sewa = $data01[$m];

                } else if ( $m == 5 ) {

                    // KETERANGAN PERIODE SEWA
                    $keterangan_periode_sewa = $data01[$m];

                } else if ( $m == 6 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 7 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 8 ) {

                    // COST OF MONEY
                    $cost_of_money_tampung = $data01[$m];
                    $cost_of_money_clean = str_replace(',', '', $cost_of_money_tampung);
                    $cost_of_money = (int) $cost_of_money_clean;

                } else if ( $m == 9 ) {

                    // KETERANGAN COST OF MONEY
                    $keterangan_cost_of_money = $data01[$m];

                } else if ( $m == 10 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 11 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 12 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 13 ) {

                    // KETERANGAN PPH
                    $keterangan_pph = $data01[$m];

                } else if ( $m == 14 ) {

                    // TIANG LISTRIK
                    $tiang_listrik = $data01[$m];

                } else if ( $m == 15 ) {

                    // KETERANGAN TIANG LISTRIK
                    $keterangan_tiang_listrik = $data01[$m];

                } else if ( $m == 16 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 17 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                } else if ( $m == 18 ) {

                    // ARRAY HARGA SEWA
                    $harga_sewa = $data01[$m];

                } else if ( $m == 19 ) {

                    // ARRAY SERVICE CHARGE
                    $service_charge = $data01[$m];

                } else if ( $m == 20 ) {

                    // KETERANGAN SEWA
                    $keterangan_sewa = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Suntik Tahun" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // TANGGAL MULAI SEWA
                    $start_date_periode_sewa = $data01[$m];

                } else if ( $m == 2 ) {

                    // TANGGAL AKHIR SEWA
                    $end_date_periode_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // KETERANGAN PERIODE SEWA
                    $keterangan_periode_sewa = $data01[$m];

                } else if ( $m == 4 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 5 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 6 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 7 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 8 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 9 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 10 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Suntik Tahun Instansi" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa_main = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // SEWA
                    $sewa = $data01[$m];


                } else if ( $m == 2 ) {

                    // SATUAN SEWA
                    $satuan_sewa = $data01[$m];

                } else if ( $m == 3 ) {

                    // START DATE PERIODE SEWA
                    $start_date_periode_sewa = $data01[$m];

                } else if ( $m == 4 ) {

                    // END DATE PERIODE SEWA
                    $end_date_periode_sewa = $data01[$m];

                } else if ( $m == 5 ) {

                    // KETERANGAN PERIODE SEWA
                    $keterangan_periode_sewa = $data01[$m];

                } else if ( $m == 6 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 7 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 8 ) {

                    // COST OF MONEY
                    $cost_of_money_tampung = $data01[$m];
                    $cost_of_money_clean = str_replace(',', '', $cost_of_money_tampung);
                    $cost_of_money = (int) $cost_of_money_clean;

                } else if ( $m == 9 ) {

                    // KETERANGAN COST OF MONEY
                    $keterangan_cost_of_money = $data01[$m];

                } else if ( $m == 10 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 11 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 12 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 13 ) {

                    // KETERANGAN PPH
                    $keterangan_pph = $data01[$m];

                } else if ( $m == 14 ) {

                    // TIANG LISTRIK
                    $tiang_listrik = $data01[$m];

                } else if ( $m == 15 ) {

                    // KETERANGAN TIANG LISTRIK
                    $keterangan_tiang_listrik = $data01[$m];

                } else if ( $m == 16 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 17 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                } else if ( $m == 18 ) {

                    // ARRAY HARGA SEWA
                    $harga_sewa = $data01[$m];

                } else if ( $m == 19 ) {

                    // ARRAY SERVICE CHARGE
                    $service_charge = $data01[$m];

                } else if ( $m == 20 ) {

                    // KETERANGAN SEWA
                    $keterangan_sewa = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // DEPOSIT
                    $deposit_tambung = $data02[$n];
                    $deposit_clean = str_replace(',', '', $deposit_tambung);
                    $deposit = (int) $deposit_clean;

                } else if ( $n == 7 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 9 ) {

                    // BIAYA LAIN-LAIN
                    $biaya_lain_lain_tampung = $data02[$n];
                    $biaya_lain_lain_clean = str_replace(',', '', $biaya_lain_lain_tampung);
                    $biaya_lain_lain = (int) $biaya_lain_lain_clean;

                } else if ( $n == 10 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        } else if ( $jenis_ban == "Jual Beli Baru" ) {

            // BREAKDOWN DATA 01
            for ( $m = 0; $m < count($data01); $m++ ) {

                if ( $m == 0 ) {

                    // HARGA SEWA
                    $harga_sewa_tampung = $data01[$m];
                    $harga_sewa_clean = str_replace(',', '', $harga_sewa_tampung);
                    $harga_sewa = (int) $harga_sewa_clean;


                } else if ( $m == 1 ) {

                    // KETERANGAN HARGA SEWA
                    $keterangan_harga_sewa = $data01[$m];

                } else if ( $m == 2 ) {

                    // TERMIN BAYAR
                    $termin_bayar = $data01[$m];

                } else if ( $m == 3 ) {

                    // KETERANGAN TERMIN
                    $keterangan_termin = $data01[$m];

                } else if ( $m == 4 ) {

                    $uang_muka = 0;

                    // UANG MUKA
                    if ( $data01[$m] == null || $data01[$m] == '' ) {
                        $uang_muka = 0;
                    } else {
                        $uang_muka_tampung = $data01[$m];
                        $uang_muka_clean = str_replace(',', '', $uang_muka_tampung);
                        $uang_muka = (int) $uang_muka_clean;
                    }

                } else if ( $m == 5 ) {

                    // KETERANGAN UANG MUKA
                    $keterangan_uang_muka = $data01[$m];

                } else if ( $m == 6 ) {

                    // BEBAN PPH
                    $beban_pph = $data01[$m];

                } else if ( $m == 7 ) {

                    // ARRAY TERMIN PEMBAYARAN
                    $termin_pembayaran = $data01[$m];

                } else if ( $m == 8 ) {

                    // ARRAY INDIKATOR PEMBAYARAN
                    $indikator_pembayaran = $data01[$m];

                }

            }

            // BREAKDOWN DATA 02
            for ( $n = 0; $n < count($data02); $n++ ) {

                if ( $n == 0 ) {

                    // NO REKENING
                    $no_rekening = $data02[$n];


                } else if ( $n == 1 ) {

                    // ATAS NAMA REKENING
                    $atas_nama_rekening = $data02[$n];

                } else if ( $n == 2 ) {

                    // BANK
                    $idBank = $data02[$n];
                    $dataBank = Bank::where('id', $idBank)->first();

                } else if ( $n == 3 ) {

                    // BANK KOTA
                    $bank_kota = $data02[$n];

                } else if ( $n == 4 ) {

                    // BEBAN PBB
                    $beban_pbb = $data02[$n];

                } else if ( $n == 5 ) {

                    // KETERANGAN BEBAN PBB
                    $keterangan_pbb = $data02[$n];

                } else if ( $n == 6 ) {

                    // BEBAN PBG
                    $beban_pbg = $data02[$n];

                } else if ( $n == 7 ) {

                    // KETERANGAN PBG
                    $keterangan_pbg = $data02[$n];

                } else if ( $n == 8 ) {

                    // CATATAN
                    $catatan = $data02[$n];

                }

            }

        }

        // return response()->json($data);

        DB::beginTransaction();
        try {

            $status = Status::where('module', 'ban')->where('flag', 0)->first();

            $dataBanHeader = ban_header::create([
                'tanggal_waktu' => $tanggal_waktu,
                'no_objek' => $dataObjek->nomor_objek,
                'nomor_ban' => $nomor_ban,
                'jenis_ban' => $jenis_ban,
                'status' => $status->flag,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => $user?->id,
                'updated_by' => $user?->id,
            ]);

            if ( $jenis_ban == "Sewa Baru Reguler" ) {

                $dataBanSewaReguler = Ban_sewa_reguler::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa,
                    'masa_sewa' => $masa_sewa,
                    'keterangan_sewa' => $keterangan_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,
                    'keterangan_pph' => $keterangan_pph,
                    'tiang_listrik' => $tiang_listrik,
                    'keterangan_tiang_listrik' => $keterangan_tiang_listrik,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'deposit' => $deposit,
                    'beban_pbg' => $beban_pbg,
                    'keterangan_pbg' => $keterangan_pbg,
                    'biaya_lain_lain' => $biaya_lain_lain,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $index => $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $extension    = $file->getClientOriginalExtension();
                            $newName = time().'_'.$nomor_ban.'_00'.($index+1).'.'.$extension;
                            $path = $file->storeAs('ban_sewa_reguler_attachments', $newName, 'public');

                            Ban_sewa_reguler_attachment::create([
                                'id_ban_sewa_reguler' => $dataBanSewaReguler->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        Ban_sewa_reguler_termin::create([
                            'id_ban_sewa_reguler' => $dataBanSewaReguler->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);

                    }

                }

            } else if ( $jenis_ban == "Sewa Baru Instansi" ) {

                $dataBanSewaInstansi = Ban_sewa_instansi::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa_main,
                    'sewa' => $sewa,
                    'satuan_sewa' => $satuan_sewa,
                    'keterangan_sewa' => $keterangan_sewa,
                    'termin_bayar' => $termin_bayar,
                    // 'keterangan_termin' => $keterangan_termin,
                    'cost_of_money' => $cost_of_money,
                    'keterangan_cost_of_money' => $keterangan_cost_of_money,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,
                    'keterangan_pph' => $keterangan_pph,
                    'tiang_listrik' => $tiang_listrik,
                    'keterangan_tiang_listrik' => $keterangan_tiang_listrik,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'deposit' => $deposit,
                    'beban_pbg' => $beban_pbg,
                    'keterangan_pbg' => $keterangan_pbg,
                    'biaya_lain_lain' => $biaya_lain_lain,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_sewa_instansi_attachments', $newName, 'public');

                            ban_sewa_instansi_attachment::create([
                                'id_ban_sewa_instansi' => $dataBanSewaInstansi->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                // ========================= TERMIN BAYAR =========================
                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_sewa_instansi_termin::create([
                            'id_ban_sewa_instansi' => $dataBanSewaInstansi->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);


                    }

                }

                // ========================= HARGA SEWA =========================
                if ( $sewa != 0 ) {

                    $jmlDataSewa = count($harga_sewa);

                    if ( $jmlDataSewa == 0 ) {
                        throw ValidationException::withMessages(['detail' => 'Data Harga Sewa belum terisi!']);
                    }


                    for ($i = 0; $i < $jmlDataSewa; $i++) {


                        if ( $harga_sewa[$i] == '' || $service_charge[$i] == '' || $keterangan_sewa == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Data Harga Sewa ada yang belom terisi!']);

                        }

                    }


                    for ($i = 0; $i < $jmlDataSewa; $i++) {

                        $amount_tampung = $harga_sewa[$i];
                        $amount_clean = str_replace(',', '', $amount_tampung);
                        $amount = (int) $amount_clean;

                        $serv_charge_tampung = $harga_sewa[$i];
                        $serv_charge_clean = str_replace(',', '', $serv_charge_tampung);
                        $serv_charge = (int) $serv_charge_clean;

                        ban_sewa_instansi_sewa::create([
                            'id_ban_sewa_instansi' => $dataBanSewaInstansi->id,
                            'sewa' => $i+1,
                            'amount' => $amount,
                            'service_charge' => $serv_charge,
                            'keterangan' => $keterangan_sewa,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);

                    }

                }

            } else if ( $jenis_ban == "Perpanjang Sewa" ) {

                $dataBanPerpanjangSewa = ban_perpanjang_sewa_reguler::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa,
                    'start_date_periode_sewa' => $start_date_periode_sewa,
                    'end_date_periode_sewa' => $end_date_periode_sewa,
                    'keterangan_periode_sewa' => $keterangan_periode_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_perpanjang_sewa_reguler_attachments', $newName, 'public');

                            ban_perpanjang_sewa_reguler_attachment::create([
                                'id_ban_perpanjang_sewa_reguler' => $dataBanPerpanjangSewa->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                // ========================= TERMIN BAYAR =========================
                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_perpanjang_sewa_reguler_termin::create([
                            'id_ban_perpanjang_sewa_reguler' => $dataBanPerpanjangSewa->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);


                    }

                }

            } else if ( $jenis_ban == "Perpanjang Sewa Instansi" ) {

                $dataBanPerpanjangSewaInstansi = ban_perpanjang_sewa_instansi::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa_main,
                    'sewa' => $sewa,
                    'satuan_sewa' => $satuan_sewa,
                    'start_date_periode_sewa' => $start_date_periode_sewa,
                    'end_date_periode_sewa' => $end_date_periode_sewa,
                    'keterangan_periode_sewa' => $keterangan_periode_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'cost_of_money' => $cost_of_money,
                    'keterangan_cost_of_money' => $keterangan_cost_of_money,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,
                    'keterangan_pph' => $keterangan_pph,
                    'tiang_listrik' => $tiang_listrik,
                    'keterangan_tiang_listrik' => $keterangan_tiang_listrik,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'deposit' => $deposit,
                    'beban_pbg' => $beban_pbg,
                    'keterangan_pbg' => $keterangan_pbg,
                    'biaya_lain_lain' => $biaya_lain_lain,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_perpanjang_sewa_instansi_attachments', $newName, 'public');

                            ban_perpanjang_sewa_instansi_attachment::create([
                                'id_ban_perpanjang_sewa_instansi' => $dataBanPerpanjangSewaInstansi->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                // ========================= TERMIN BAYAR =========================
                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_perpanjang_sewa_instansi_termin::create([
                            'id_ban_perpanjang_sewa_instansi' => $dataBanPerpanjangSewaInstansi->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);


                    }

                }

                // ========================= HARGA SEWA =========================
                if ( $sewa != 0 ) {

                    $jmlDataSewa = count($harga_sewa);

                    if ( $jmlDataSewa == 0 ) {
                        throw ValidationException::withMessages(['detail' => 'Data Harga Sewa belum terisi!']);
                    }

                    for ($i = 0; $i < $jmlDataSewa; $i++) {

                        if ( $harga_sewa[$i] == '' || $service_charge[$i] == '' || $keterangan_sewa == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Data Harga Sewa ada yang belom terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataSewa; $i++) {

                        $amount_tampung = $harga_sewa[$i];
                        $amount_clean = str_replace(',', '', $amount_tampung);
                        $amount = (int) $amount_clean;

                        $serv_charge_tampung = $harga_sewa[$i];
                        $serv_charge_clean = str_replace(',', '', $serv_charge_tampung);
                        $serv_charge = (int) $serv_charge_clean;

                        ban_perpanjang_sewa_instansi_sewa::create([
                            'id_ban_perpanjang_sewa_instansi' => $dataBanPerpanjangSewaInstansi->id,
                            'sewa' => $i+1,
                            'amount' => $amount,
                            'service_charge' => $serv_charge,
                            'keterangan' => $keterangan_sewa,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);

                    }

                }

            } else if ( $jenis_ban == "Suntik Tahun" ) {

                $dataBanSuntikTahun = ban_suntik_tahun_reguler::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa,
                    'start_date_periode_sewa' => $start_date_periode_sewa,
                    'end_date_periode_sewa' => $end_date_periode_sewa,
                    'keterangan_periode_sewa' => $keterangan_periode_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_suntik_tahun_reguler_attachments', $newName, 'public');

                            ban_suntik_tahun_reguler_attachment::create([
                                'id_ban_suntik_tahun_reguler' => $dataBanSuntikTahun->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                // ========================= TERMIN BAYAR =========================
                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_suntik_tahun_reguler_termin::create([
                            'id_ban_suntik_tahun_reguler' => $dataBanSuntikTahun->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);


                    }

                }

            } else if ( $jenis_ban == "Suntik Tahun Instansi" ) {

                $dataBanSuntikTahunInstansi = ban_suntik_tahun_instansi::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa_main,
                    'sewa' => $sewa,
                    'satuan_sewa' => $satuan_sewa,
                    'start_date_periode_sewa' => $start_date_periode_sewa,
                    'end_date_periode_sewa' => $end_date_periode_sewa,
                    'keterangan_periode_sewa' => $keterangan_periode_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'cost_of_money' => $cost_of_money,
                    'keterangan_cost_of_money' => $keterangan_cost_of_money,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,
                    'keterangan_pph' => $keterangan_pph,
                    'tiang_listrik' => $tiang_listrik,
                    'keterangan_tiang_listrik' => $keterangan_tiang_listrik,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'deposit' => $deposit,
                    'beban_pbg' => $beban_pbg,
                    'keterangan_pbg' => $keterangan_pbg,
                    'biaya_lain_lain' => $biaya_lain_lain,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        if ($file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_suntik_tahun_instansi_attachments', $newName, 'public');

                            ban_suntik_tahun_instansi_attachment::create([
                                'id_ban_suntik_tahun_instansi' => $dataBanSuntikTahunInstansi->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);
                        }
                    }
                }

                // ========================= TERMIN BAYAR =========================
                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_suntik_tahun_instansi_termin::create([
                            'id_ban_suntik_tahun_instansi' => $dataBanSuntikTahunInstansi->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);


                    }

                }

                // ========================= HARGA SEWA =========================
                if ( $sewa != 0 ) {

                    $jmlDataSewa = count($harga_sewa);

                    if ( $jmlDataSewa == 0 ) {
                        throw ValidationException::withMessages(['detail' => 'Data Harga Sewa belum terisi!']);
                    }

                    for ($i = 0; $i < $jmlDataSewa; $i++) {

                        if ( $harga_sewa[$i] == '' || $service_charge[$i] == '' || $keterangan_sewa == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Data Harga Sewa ada yang belom terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataSewa; $i++) {

                        $amount_tampung = $harga_sewa[$i];
                        $amount_clean = str_replace(',', '', $amount_tampung);
                        $amount = (int) $amount_clean;

                        $serv_charge_tampung = $harga_sewa[$i];
                        $serv_charge_clean = str_replace(',', '', $serv_charge_tampung);
                        $serv_charge = (int) $serv_charge_clean;

                        ban_suntik_tahun_instansi_sewa::create([
                            'id_ban_suntik_tahun_instansi' => $dataBanSuntikTahunInstansi->id,
                            'sewa' => $i+1,
                            'amount' => $amount,
                            'service_charge' => $serv_charge,
                            'keterangan' => $keterangan_sewa,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);

                    }

                }

            } else if ( $jenis_ban == "Jual Beli Baru" ) {

                $dataBanJualBeliBaru = ban_jual_beli_baru::create([
                    'no_objek' => $dataObjek->nomor_objek,
                    'nomor_ban' => $nomor_ban,
                    'jenis_ban' => $jenis_ban,

                    'lokasi' => $lokasi,
                    'tempat_nego' => $tempat_nego,
                    'negosiator_yomart' => $negosiator_yomart,
                    'negosiator_pemilik' => $negosiator_pemilik,
                    'tlp_negosiator_pemilik' => $tlp_negosiator_pemilik,
                    'keterangan_pemilik' => $keterangan_pemilik,

                    'sewa_beli' => $sewa_beli,
                    'bentuk_objek_sewa' => $bentuk_objek_sewa,
                    'alamat_lengkap' => $alamat_lengkap,
                    'rt' => $rt,
                    'rw' => $rw,
                    'kota' => $kota,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'wilayah' => $wilayah,
                    'panjang_bangunan' => $panjang_bangunan,
                    'lebar_bangunan' => $lebar_bangunan,
                    'panjang_tanah' => $panjang_tanah,
                    'lebar_tanah' => $lebar_tanah,
                    'hak_atas_tanah' => $hak_atas_tanah,
                    'nama_pemilik' => $nama_pemilik,

                    'harga_sewa' => $harga_sewa,
                    'keterangan_harga_sewa' => $keterangan_harga_sewa,
                    'termin_bayar' => $termin_bayar,
                    'keterangan_termin' => $keterangan_termin,
                    'uang_muka' => $uang_muka,
                    'keterangan_uang_muka' => $keterangan_uang_muka,
                    'beban_pph' => $beban_pph,

                    'no_rekening' => $no_rekening,
                    'atas_nama_rekening' => $atas_nama_rekening,
                    'bank' => $dataBank->kode_bank,
                    'bank_kota' => $bank_kota,
                    'beban_pbb' => $beban_pbb,
                    'keterangan_pbb' => $keterangan_pbb,
                    'beban_pbg' => $beban_pbg,
                    'keterangan_pbg' => $keterangan_pbg,
                    'catatan' => $catatan,

                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $user?->id,
                    'updated_by' => $user?->id,
                ]);

                if ($request->hasFile('files')) {

                    foreach ($request->file('files') as $file) {

                        if ($file->isValid()) {

                            $originalName = $file->getClientOriginalName();
                            $newName = time().'_'.$originalName;
                            $path = $file->storeAs('ban_jual_beli_baru_attachments', $newName, 'public');

                            ban_jual_beli_baru_attachment::create([
                                'id_ban_jual_beli_baru' => $dataBanJualBeliBaru->id,
                                'filename' => $newName,
                                'path' => $path,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'created_by' => $user?->id,
                                'updated_by' => $user?->id,
                            ]);

                        }

                    }
                }

                if ( $termin_bayar != 0 ) {

                    $jmlDataTermin = count($termin_pembayaran);

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        if ( $termin_pembayaran[$i] == '' || $indikator_pembayaran[$i] == '' ) {

                            throw ValidationException::withMessages(['detail' => 'Termin Pembayaran belum terisi!']);

                        }

                    }

                    for ($i = 0; $i < $jmlDataTermin; $i++) {

                        $terminPembayaran = $termin_pembayaran[$i];
                        $terminPembayaranClean = str_replace(',', '', $terminPembayaran);
                        $termin = (int) $terminPembayaranClean;

                        ban_jual_beli_baru_termin::create([
                            'id_ban_jual_beli_baru' => $dataBanJualBeliBaru->id,
                            'termin' => $i+1,
                            'amount' => $termin,
                            'uom' => $indikator_pembayaran[$i],
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => $user?->id,
                            'updated_by' => $user?->id,
                        ]);

                    }

                }

            }

            (string) $title = 'Success';
            (string) $message = 'Data BAN telah berhasil tersimpan dengan Nomor BAN: '.$nomor_ban;
            (array) $data = [
                'trx_number' => $nomor_ban,
            ];
            (string) $route = route('/kelola_lokasi/list_data_ban');

            DB::commit();
            return response()->json([
                'title' => $title,
                'message' => $message,
                'route' => $route,
                'data' => $data,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation error when submit data BAN request', ['userId' => $user?->id, 'userName' => $user?->name, 'errors' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to submit data BAN request', 422, $e);
        }

    }

    public function viewDataBanPage($id): View
    {
        $sqlBanHeader = "SELECT * FROM ban_headers bh WHERE bh.id = ?";
        $dataBan = DB::select($sqlBanHeader, [$id]);

        // ✅ Inisialisasi default biar gak error undefined
        $attachments = [];
        $termin = [];
        $sewa = [];
        $dataBanDetail = null;

        if (!empty($dataBan)) {
            $nomor_ban = $dataBan[0]->nomor_ban;

            if ($dataBan[0]->jenis_ban == "Sewa Baru Reguler") {

                $sqlBanDetail = "SELECT * FROM ban_sewa_regulers bsr WHERE bsr.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = Ban_sewa_reguler_attachment::where('id_ban_sewa_reguler', $banDetail->id)->get();
                    $termin = Ban_sewa_reguler_termin::where('id_ban_sewa_reguler', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Sewa Baru Instansi") {

                $sqlBanDetail = "SELECT * FROM ban_sewa_instansis bsi WHERE bsi.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = Ban_sewa_instansi_attachment::where('id_ban_sewa_instansi', $banDetail->id)->get();
                    $termin = Ban_sewa_instansi_termin::where('id_ban_sewa_instansi', $banDetail->id)->get();
                    $sewa = Ban_sewa_instansi_sewa::where('id_ban_sewa_instansi', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Perpanjang Sewa") {

                $sqlBanDetail = "SELECT * FROM ban_perpanjang_sewa_regulers bpsr WHERE bpsr.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = ban_perpanjang_sewa_reguler_attachment::where('id_ban_perpanjang_sewa_reguler', $banDetail->id)->get();
                    $termin = ban_perpanjang_sewa_reguler_termin::where('id_ban_perpanjang_sewa_reguler', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Perpanjang Sewa Instansi") {

                $sqlBanDetail = "SELECT * FROM ban_perpanjang_sewa_instansis bpsi WHERE bpsi.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = ban_perpanjang_sewa_instansi_attachment::where('id_ban_perpanjang_sewa_instansi', $banDetail->id)->get();
                    $termin = ban_perpanjang_sewa_instansi_termin::where('id_ban_perpanjang_sewa_instansi', $banDetail->id)->get();
                    $sewa = ban_perpanjang_sewa_instansi_sewa::where('id_ban_perpanjang_sewa_instansi', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Suntik Tahun") {

                $sqlBanDetail = "SELECT * FROM ban_suntik_tahun_regulers bstr WHERE bstr.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = ban_suntik_tahun_reguler_attachment::where('id_ban_suntik_tahun_reguler', $banDetail->id)->get();
                    $termin = ban_suntik_tahun_reguler_termin::where('id_ban_suntik_tahun_reguler', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Suntik Tahun Instansi") {

                $sqlBanDetail = "SELECT * FROM ban_suntik_tahun_instansis bsti WHERE bsti.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = ban_suntik_tahun_instansi_attachment::where('id_ban_suntik_tahun_instansi', $banDetail->id)->get();
                    $termin = ban_suntik_tahun_instansi_termin::where('id_ban_suntik_tahun_instansi', $banDetail->id)->get();
                    $sewa = ban_suntik_tahun_instansi_sewa::where('id_ban_suntik_tahun_instansi', $banDetail->id)->get();
                }

            } else if ($dataBan[0]->jenis_ban == "Jual Beli Baru") {

                $sqlBanDetail = "SELECT * FROM ban_jual_beli_barus bjb WHERE bjb.nomor_ban = ?";
                $banDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);

                if ($banDetail) {
                    $attachments = ban_jual_beli_baru_attachment::where('id_ban_jual_beli_baru', $banDetail->id)->get();
                    $termin = ban_jual_beli_baru_termin::where('id_ban_jual_beli_baru', $banDetail->id)->get();
                }

            }

            if (isset($sqlBanDetail)) {
                $dataBanDetail = DB::selectOne($sqlBanDetail, [$nomor_ban]);
            }
        }

        $data = [
            'data_ban' => $dataBan,
            'data_ban_detail' => $dataBanDetail,
            'data_ban_attachment' => $attachments,
            'data_ban_termin' => $termin,
            'data_ban_sewa' => $sewa,
        ];

        return view('/kelola_lokasi/view_data_objek', $data);
    }

    public function postCancelBan(Request $request)
    {

        $user = Auth::user();
        $id = $request->id_ban;

        DB::beginTransaction();
        try {

            $banDataHeader = ban_header::where('id', $id)->first();

            $banDataHeader->status = 1;
            $banDataHeader->updated_by = $user?->id;
            $banDataHeader->save();

            DB::commit();

            return response()->json([
                'title' => 'Success',
                'message' => 'Data BAN telah berhasil dibatalkan.',
                'route' => route('/kelola_lokasi/list_data_ban'),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            throw new CommonCustomException('Failed to cancel BAN request', 422, $e);
        }

    }

    public function exportPdf($id)
    {
        $ban_header = ban_header::findOrFail($id);
        $ban_detail = null;
        $ban_termin = null;

        if ($ban_header->jenis_ban == "Sewa Baru Reguler") {

            $view = 'kelola_lokasi.export_ban.export_sewa_baru_reguler';
            $ban_detail = ban_sewa_reguler::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_sewa_reguler_termin::where('id_ban_sewa_reguler', $ban_detail->id)->get();

        } elseif ($ban_header->jenis_ban == "Sewa Baru Instansi") {

            $view = 'kelola_lokasi.export_ban.export_sewa_baru_instansi';
            $ban_detail = ban_sewa_instansi::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_sewa_instansi_termin::where('id_ban_sewa_instansi', $ban_detail->id)->get();

        } elseif ($ban_header->jenis_ban == "Perpanjang Sewa") {

            $view = 'kelola_lokasi.export_ban.export_perpanjang_sewa_reguler';
            $ban_detail = ban_perpanjang_sewa_reguler::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_perpanjang_sewa_reguler_termin::where('id_ban_perpanjang_sewa_reguler', $ban_detail->id)->get();

        } else if ( $ban_header->jenis_ban == "Perpanjang Sewa Instansi" ) {

            $view = 'kelola_lokasi.export_ban.export_perpanjang_sewa_instansi';
            $ban_detail = ban_perpanjang_sewa_instansi::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_perpanjang_sewa_instansi_termin::where('id_ban_perpanjang_sewa_instansi', $ban_detail->id)->get();

        } else if ( $ban_header->jenis_ban == "Suntik Tahun" ) {

            $view = 'kelola_lokasi.export_ban.export_suntik_tahun_reguler';
            $ban_detail = ban_suntik_tahun_reguler::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_suntik_tahun_reguler_termin::where('id_ban_suntik_tahun_reguler', $ban_detail->id)->get();

        } else if ( $ban_header->jenis_ban == "Suntik Tahun Instansi" ) {

            $view = 'kelola_lokasi.export_ban.export_suntik_tahun_instansi';
            $ban_detail = ban_suntik_tahun_instansi::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_suntik_tahun_instansi_termin::where('id_ban_suntik_tahun_instansi', $ban_detail->id)->get();

        } else if ( $ban_header->jenis_ban == "Jual Beli Baru" ) {

            $view = 'kelola_lokasi.export_ban.export_jual_beli_baru';
            $ban_detail = ban_jual_beli_baru::where('nomor_ban', $ban_header->nomor_ban)->first();
            $ban_termin = ban_jual_beli_baru_termin::where('id_ban_jual_beli_baru', $ban_detail->id)->get();

        } else {

            abort(404, "Template untuk jenis BAN ini belum tersedia");

        }

        $pdf = Pdf::loadView($view, compact('ban_header', 'ban_detail', 'ban_termin'))
                  ->setPaper('a4', 'portrait');

        // stream = buka di tab baru
        return $pdf->stream($ban_header->nomor_ban . '.pdf');

        // download = langsung download
        // return $pdf->download($ban_header->nomor_ban . '.pdf');

    }


}
