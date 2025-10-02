<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="{{ asset('svg/img/logo-yomart.svg') }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- CSS biasa -->
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            padding: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
            table-layout: fixed;
            /* sama seperti table-fixed */
        }

        td {
            border: 1px solid black;
            padding: 6px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }
    </style>
</head>

<body>

    {{-- <pre>{{ print_r($ban_detail->toArray(), true) }}</pre> --}}

    <table>
        <tr style="background-color: #47cf64">
            <td class="full-border" style="width: 40%">GRIYA CENTER</td>
            <td colspan="2" class="text-center font-bold full-border" align="center"><b>BERITA ACARA NEGOSIASI</b></td>
        </tr>
        <tr>
            <td class="full-border text-center" rowspan="3"><b>Lokasi: </b> {{ $ban_detail->lokasi }}</td>
            <td class="full-border font-bold" style="width: 20%">Tanggal</td>
            <td class="full-border">{{ $ban_detail->created_at->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td class="full-border font-bold">Jam</td>
            <td class="full-border">{{ $ban_detail->created_at->format('H:i') }}</td>
        </tr>
        <tr>
            <td class="full-border font-bold">Tempat/via tlp</td>
            <td class="full-border"> {{ $ban_detail->tempat_nego }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="full-border font-bold" style="width: 40%">Jenis Negosiasi</td>
            <td class="full-border" colspan="4">{{ $ban_detail->jenis_ban }}</td>
        </tr>
        <tr>
            <td class="full-border font-bold">Pihak yang bernegosiasi</td>
            <td class="full-border" colspan="4">{{ $ban_detail->negosiator_yomart }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="full-border" colspan="6" align="center"><b>POIN-POIN HASIL NEGOSIASI</b></td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%" align="center">1</td>
            <td class="full-border font-bold" style="width: 33%">Nama Pemilik Lahan/PIC</td>
            <td class="full-border" colspan="4">{{ $ban_detail->negosiator_pemilik }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%" align="center">2</td>
            <td class="full-border font-bold">No Kontak PIC</td>
            <td class="full-border" colspan="4">{{ $ban_detail->tlp_negosiator_pemilik }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">3</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Obyek sewa/beli/kemitraan</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->sewa_beli == 'Sebagian')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Sebagian</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->sewa_beli == 'Keseluruhan')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Seluruhnya</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            @if ($ban_detail->sewa_beli == 'sebagian')
                <td class="full-border" colspan="2"><b>LB.</b> {{ $ban_detail->panjang_bangunan * $ban_detail->lebar_bangunan }} m²
                    ({{ $ban_detail->panjang_bangunan }} x {{ $ban_detail->lebar_bangunan }})</td>
                <td class="full-border" colspan="2"><b>LB.</b></td>
            @else
                <td class="full-border" colspan="2"><b>LB.</b></td>
                <td class="full-border" colspan="2"><b>LB.</b> {{ $ban_detail->panjang_bangunan * $ban_detail->lebar_bangunan }} m²
                    ({{ $ban_detail->panjang_bangunan }} x {{ $ban_detail->lebar_bangunan }})</td>
            @endif
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            @if ($ban_detail->sewa_beli == 'sebagian')
                <td class="full-border" colspan="2"><b>LT.</b> {{ $ban_detail->panjang_tanah * $ban_detail->lebar_tanah }} m²
                    ({{ $ban_detail->panjang_tanah }} x {{ $ban_detail->lebar_tanah }})</td>
                <td class="full-border" colspan="2"><b>LT.</b></td>
            @else
                <td class="full-border" colspan="2"><b>LT.</b></td>
                <td class="full-border" colspan="2"><b>LT.</b> {{ $ban_detail->panjang_tanah * $ban_detail->lebar_tanah }} m²
                    ({{ $ban_detail->panjang_tanah }} x {{ $ban_detail->lebar_tanah }})</td>
            @endif
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">4</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Alamat Objek</td>
            <td class="full-border" colspan="4">{{ $ban_detail->alamat_lengkap }}</td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" style="border-bottom: none !important;"><b>RT.</b> {{ $ban_detail->rt }}</td>
            <td class="full-border" style="border-bottom: none !important;"><b>RW.</b> {{ $ban_detail->rw }} </td>
            <td class="full-border" colspan="2"><b>KEL.</b> {{ $ban_detail->kelurahan }} </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" colspan="2"><b>KEC.</b> {{ $ban_detail->kecamatan }} </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border font-bold" colspan="2">KOTA/KABUPATEN</td>
            <td class="full-border" colspan="2">{{ $ban_detail->kota }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%" align="center">5</td>
            <td class="full-border font-bold">Harga Sewa</td>
            <td class="full-border" colspan="4">Rp. {{ number_format($ban_detail->harga_sewa, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">6</td>
            <td class="full-border font-bold">Jangka Waktu</td>
            <td class="full-border" colspan="4">{{ \Carbon\Carbon::parse($ban_detail->start_date_periode_sewa)->format('d-m-Y') }}  -
                {{ \Carbon\Carbon::parse($ban_detail->end_date_periode_sewa)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="full-border"><i>Keterangan:</i></td>
            <td class="full-border" colspan="4">
                @if ( $ban_detail->keterangan_periode_sewa == null || $ban_detail->keterangan_periode_sewa == '' )
                    -
                @else
                    {{ $ban_detail->keterangan_periode_sewa }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">7</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Uang Muka</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ( $ban_detail->uang_muka == 0 )
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Tidak Ada</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ( $ban_detail->uang_muka > 0 )
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Ada</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" colspan="4">Rp. {{ number_format($ban_detail->uang_muka, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">8</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">PPH (%)</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pph == 'Pemilik')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Pemilik</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pph == 'Penyewa')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Penyewa</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pph == '50% : 50%')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">50% : 50%</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pph == 'Lain-lain')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Lain-lain</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">9</td>
            <td class="full-border font-bold">Termin Pembayaran</td>
            <td class="full-border" colspan="4">
                @if ( $ban_detail->termin_bayar > 0 )
                    @foreach ($ban_termin as $bt)
                        @if ( $bt->uom == 'Persen (%)' )
                            Termin ke-{{ $loop->iteration }} : {{ $bt->amount }}% <br>
                        @else
                            Termin ke-{{ $loop->iteration }} : Rp. {{ number_format($bt->amount, 0, ',', '.') }} <br>
                        @endif
                    @endforeach
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="full-border"><i>Keterangan:</i></td>
            <td class="full-border" colspan="4">
                @if ( $ban_detail->keterangan_termin == null || $ban_detail->keterangan_termin == '' )
                    -
                @else
                    {{ $ban_detail->keterangan_termin }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">10</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Nomor Rekening Pemilik</td>
            <td class="full-border font-bold">Bank</td>
            <td class="full-border" colspan="3">{{ $ban_detail->bank }}</td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border font-bold">Cabang</td>
            <td class="full-border" colspan="3">{{ $ban_detail->bank_kota }}</td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border font-bold">Nomor</td>
            <td class="full-border" colspan="3">{{ $ban_detail->no_rekening }}</td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border font-bold">A/n</td>
            <td class="full-border" colspan="3">{{ $ban_detail->atas_nama_rekening }}</td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">11</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Penempatan Tiang Listrik PLN</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ( $ban_detail->tiang_listrik == "Bersedia" )
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Bersedia</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ( $ban_detail->tiang_listrik > "Tidak Bersedia" )
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Tidak Bersedia</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">12</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Beban Biaya PBB</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbb == 'Pemilik (Seluruhnya)')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Pemilik</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbb == 'Penyewa (Seluruhnya)')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Penyewa (Seluruhnya)</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbb == '50% : 50%')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">50% : 50%</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbb == 'Proporsional')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Proporsional</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan" style="border-bottom: 1px solid black !important;"></td>
            <td class="rowspan" style="border-bottom: 1px solid black !important;"></td>
            <td class="full-border" colspan="4">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbb == 'Sesuai Perjanjian')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Sesuai Perjanjian
                        Sebelumnya</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="full-border" style="width: 7%; border-bottom: none !important;" align="center">13</td>
            <td class="full-border font-bold" style="border-bottom: none !important;">Beban Biaya PBG</td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbg == 'Pemilik')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Pemilik</label>
                </div>
            </td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbg == 'Penyewa')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Penyewa</label>
                </div>
            </td>
        </tr>
        <tr>
            <td class="rowspan"></td>
            <td class="rowspan"></td>
            <td class="full-border" colspan="2">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbg == 'Lima Puluh Persen')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">50% : 50%</label>
                </div>
            </td>
            <td class="full-border" colspan="2" style="height: 50px">
                <div style="display: flex; align-items: center; margin-top: 7px;">
                    @if ($ban_detail->beban_pbg == 'Pengurusan PBG Oleh Pemilik')
                        <input type="checkbox" checked>
                    @else
                        <input type="checkbox">
                    @endif
                    <label for="seluruhnya" style="margin-top: -1px; position: absolute">Pengurusan PBG Oleh <br> Pemilik</label>
                </div>
            </td>
        </tr>
    </table>

    <!-- Tabel tanda tangan -->
    <div style="width: 70%; margin-left: auto;">
        <table>
            <tr>
                <td class="text-center">Membuat,</td>
                <td class="text-center">Menyetujui</td>
            </tr>
            <tr>
                <td style="height:80px;"></td>
                <td></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>Nama</td>
            </tr>
            <tr>
                <td>Tgl</td>
                <td>Tgl</td>
            </tr>
        </table>
    </div>


</body>

</html>
