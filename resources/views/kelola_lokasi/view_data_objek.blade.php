<x-app-layout>

    <style>
        .select2-container .select2-selection {
            height: 46px !important;
            background-color: #ffffff !important;
            border: 1px solid rgb(229 231 235) !important;
            border-radius: 0.375rem;
            padding: 8px 3px !important;
            margin-bottom: 7px;
        }

        .select2-container--error .select2-selection {
            border: 2px solid red !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
            right: 8px;
            top: -5px !important;
            display: flex;
            align-items: center;
        }

        .select2-container--disabled .select2-selection {
            background-color: #f3f4f6 !important;
            opacity: 1;
        }

        .select2-container--disabled .select2-selection__rendered {
            color: #6b7280 !important;
        }

        .vertical_line_two_row {
            border: none;
            border-left: 1px solid rgb(206, 206, 206);
            height: 105px;
            margin: 0 30px;
        }
    </style>

    <div class="rounded-lg">

        {{-- MAIN HEADER --}}
        <div class="bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">
                <span class="text-lg ml-2 font-semibold text-batman-900">View Data BAN</span>
            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- TANGGAL WAKTU --}}
                        <td class="label_form" style="width: 15%">Tanggal Waktu</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" id="tanggal_waktu" value="" disabled readonly
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:pointer-events-none">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="2">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 100px; margin: 0 30px; margin-top: -5px">
                        </td>

                        {{-- JENIS BAN --}}
                        <td class="label_form" style="width: 15%">
                            Jenis BAN
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                value="" id="jenis_ban" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- NO. OBJEK --}}
                        <td class="label_form" style="width: 15%">
                            No. Objek
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="flex items-center" style="margin: 0; padding: 0; width: 100%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                value="" id="no_objek" disabled readonly>
                        </td>

                        <td></td>
                        <td class="" style="margin: 0; padding: 0;"></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- DATA NEGOSIATOR --}}
        <div class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">
                <span class="text-xl ml-2 font-semibold text-batman-900">Data Negosiator</span>
            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- LOKASI --}}
                        <td class="label_form" style="width: 15%">
                            Lokasi
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="lokasi">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="4">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 200px; margin: 0 30px; margin-top: -5px">
                        </td>

                        {{-- NO TELP NEGOSIATOR --}}
                        <td class="label_form" style="width: 15%">
                            No. Telp. Pemilik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="no_telp_pemilik">
                        </td>
                    </tr>
                    <tr>
                        {{-- TEMPAT NEGO --}}
                        <td class="label_form" style="width: 15%">
                            Tempat Nego
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="tempat_nego" disabled readonly>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_data_negosiator" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- NEGOSIATOR YOMART --}}
                        <td class="label_form" style="width: 15%">
                            Negosiator Yomart
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="negosiator_yomart" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- NEGOSIATOR PEMILIK --}}
                        <td class="label_form" style="width: 15%">
                            Negosiator Pemilik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" id="negosiator_pemilik"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan negosiator pemilik">
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- DATA OBJEK SEWA --}}
        <div class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">
                <span class="text-xl ml-2 font-semibold text-batman-900">Data Objek Sewa</span>
            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- OBJEK SEWA/BELI --}}
                        <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="objek_sewa_beli" disabled readonly>
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="7">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 370px; margin: 0 30px; margin-top: -5px">
                        </td>

                        {{-- LUAS BANGUNAN --}}
                        <td class="label_form" style="width: 15%">Luas Bangunan</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex items-center" style="margin: 0; padding: 0;">

                                <input type="number" id="panjang_bangunan"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>

                                <input type="number" id="lebar_bangunan"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>

                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- BENTUK OBJEK SEWA --}}
                        <td class="label_form" style="width: 15%">Bentuk Objek Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="bentuk_objek_sewa" disabled readonly>
                        </td>

                        {{-- LUAS TANAH --}}
                        <td class="label_form" style="width: 15%">Luas Tanah</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex items-center">

                                <input type="number" id="panjang_tanah"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>

                                <input type="number" id="lebar_tanah"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>

                                <span class="ml-2 mr-2">m<sup>2</sup></span>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- ALAMAT LENGKAP --}}
                        <td class="label_form" style="width: 15%">Alamat Lengkap</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="alamat_lengkap" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- WILAYAH --}}
                        <td class="label_form" style="width: 15%">Wilayah</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="wilayah" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- KECAMATAN --}}
                        <td class="label_form" style="width: 15%">Kecamatan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="kecamatan" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        {{-- RT & RW --}}
                        <td>
                            <div class="flex" style="margin: 0; padding: 0;">
                                <input type="number" id="rt"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>
                                <input type="number" id="rw"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    disabled readonly>
                            </div>
                        </td>

                        {{-- KELURAHAN --}}
                        <td class="label_form" style="width: 15%">Kelurahan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="kelurahan" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- PEMILIK --}}
                        <td class="label_form" style="width: 15%">Pemilik</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="pemilik" disabled readonly>
                        </td>

                        {{-- KOTA --}}
                        <td class="label_form" style="width: 15%">Kota</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="kota" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- HAK ATAS TANAH --}}
                        <td class="label_form" style="width: 15%">Hak Atas Tanah</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="hak_atas_tanah" disabled readonly>
                        </td>

                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- SEWA BARU REGULER | DONE --}}
        <div id="data_sewa_reguler"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_sbr" disabled readonly oninput="formatNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 530px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_sbr" disabled readonly oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- MASA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Masa Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="masa_sewa_sbr" disabled readonly>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%" style="margin-top: -5px !important;">Keterangan
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea style="margin-top: -5px !important;"
                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_beban_pph_sbr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_masa_sewa_sbr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- PENEMPATAN TIANG LISTRIK --}}
                        <td class="label_form" style="width: 15%">
                            Penempatan Tiang Listrik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-4 py-2.5">
                                <div class="flex items-center me-4">
                                    <input id="inline-radio" type="radio" value="Bersedia"
                                        name="penempatan_tiang_listrik_sbr"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500"
                                        disabled readonly>
                                    <label for="inline-radio"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sbr"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500"
                                        disabled readonly>
                                    <label for="inline-2-radio" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                        Bersedia</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">
                            Termin Bayar
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="Masukkan bermin bayar" id="termin_bayar_sbr" disabled readonly
                                    min="0">
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_tiang_listrik_sbr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_termin_bayar_sbr" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="" style="margin: 0; padding: 0; width: 33%; height: 50px !important"></td>
                    </tr>
                    <tr>
                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="uang_muka_sbr" disabled readonly oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_uang_muka_sbr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="" style="margin: 0; padding: 0; width: 33%; height: 50px !important"></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- SEWA BARU INSTANSI | DONE --}}
        <div id="data_sewa_instansi"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_sbi" disabled readonly oninput="formatNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="11">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 570px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_sbi" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="sewa_sbi" disabled readonly>
                                <input type="text"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="satuan_sewa_sbi" disabled readonly>
                                @if (isset($data_ban_detail->satuan_sewa) && $data_ban_detail->satuan_sewa)
                                    <button id="button_open_modal_sewa"
                                        class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}"
                                            style="width: 45px; height: 45px;">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_beban_pph_sbi" style="resize: none;" disabled></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_sewa_sbi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- PENEMPATAN TIANG LISTRIK --}}
                        <td class="label_form" style="width: 15%">
                            Penempatan Tiang Listrik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-4 py-2.5">
                                <div class="flex items-center me-4">
                                    <input id="inline-radio-sbi" type="radio" value="Bersedia"
                                        name="penempatan_tiang_listrik_sbi" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-sbi"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-sbi" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sbi" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-2-radio-sbi"
                                        class="ms-2 text-sm font-medium text-gray-900">Tidak Bersedia</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">Termin Bayar</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="Masukkan bermin bayar" id="termin_bayar_sbi" disabled readonly>
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_tiang_listrik_sbi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- COST OF MONEY --}}
                        <td class="label_form" style="width: 15%">
                            Cost Of Money
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="cost_of_money_sbi" disabled readonly
                                    oninput="formatNumber(this)">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-s block w-[30%] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="IDR" id="cost_of_money_idr" disabled>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_cost_of_money_sbi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="uang_muka_sbi" disabled readonly oninput="formatNumber(this)">
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_uang_muka_sbi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td class="" style="margin: 0; padding: 0; height: 50px !important"></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- PERPANJANG SEWA | DONE --}}
        <div id="data_perpanjang_sewa"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_psr" disabled readonly>
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 370px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="uang_muka_psr" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- PERIODE SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Periode Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_mulai_psr" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_akhir_psr" disabled readonly>
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_uang_muka_psr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_periode_sewa_psr" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        {{-- PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_psr" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">
                            Termin Bayar
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number" disabled readonly
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="termin_bayar_psr">
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>

                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_termin_bayar_psr" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="height: 50px"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- PERPANJANG SEWA INSTANSI | DONE --}}
        <div id="data_perpanjang_sewa_instansi"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_psi" disabled readonly oninput="formatNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 570px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan uang muka" id="uang_muka_psi" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="sewa_psi" disabled readonly>
                                <input type="text"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="satuan_sewa_psi" disabled readonly>
                                @if (isset($data_ban_detail->satuan_sewa) && $data_ban_detail->satuan_sewa)
                                    <button id="button_open_modal_sewa"
                                        class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}"
                                            style="width: 45px; height: 45px;">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_psi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- PERIODE SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Periode Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_mulai_psi" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_akhir_psi" disabled readonly>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_periode_sewa_psi" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_psi" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pph_psi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">Termin Bayar</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="termin_bayar_psi" disabled readonly>
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_termin_bayar_psi" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- PENEMPATAN TIANG LISTRIK --}}
                        <td class="label_form" style="width: 15%">
                            Penempatan Tiang Listrik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-4 py-2.5">
                                <div class="flex items-center me-4">
                                    <input id="inline-radio-psi" type="radio" value="Bersedia"
                                        name="penempatan_tiang_listrik_psi" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-psi"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-psi" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_psi" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-2-radio-psi"
                                        class="ms-2 text-sm font-medium text-gray-900">Tidak Bersedia</label>
                                </div>
                            </div>
                        </td>

                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_tiang_listrik_psi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- COST OF MONEY --}}
                        <td class="label_form" style="width: 15%">
                            Cost Of Money
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="text" disabled readonly
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="Masukkan cost of money" id="cost_of_money_psi">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-s block w-[30%] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="IDR" id="cost_of_money_idr_psi" disabled>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_cost_of_money_psi" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td style="height: 50px"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- SUNTIK TAHUN | DONE --}}
        <div id="data_suntik_tahun"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" disabled readonly
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan harga sewa" id="harga_sewa_str">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 370px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" disabled readonly
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan uang muka" id="uang_muka_str">
                        </td>
                    </tr>
                    <tr>
                        {{-- PERIODE SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Periode Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_mulai_str" disabled readonly>
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_akhir_str" disabled readonly>
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_uang_muka_str" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_periode_sewa_str" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        {{-- PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_str" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">
                            Termin Bayar
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number" disabled readonly
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="Masukkan bermin bayar" id="termin_bayar_str">
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>

                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                id="keterangan_termin_bayar_str" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="height: 50px"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- SUNTIK TAHUN INSTANSI | DONE --}}
        <div id="data_suntik_tahun_instansi"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_sti" disabled readonly oninput="formatNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 570px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="uang_muka_sti" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="sewa_sti" disabled readonly>
                                <input type="text"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="satuan_sewa_sti" disabled readonly>
                                @if (isset($data_ban_detail->satuan_sewa) && $data_ban_detail->satuan_sewa)
                                    <button id="button_open_modal_sewa"
                                        class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}"
                                            style="width: 45px; height: 45px;">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_sti" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- PERIODE SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Periode Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_mulai_sti" disabled readonly>
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    id="tanggal_akhir_sti" disabled readonly>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_periode_sewa_sti" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_sti" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pph_sti" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">Termin Bayar</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="termin_bayar_sti" disabled readonly>
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_termin_bayar_sti" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- PENEMPATAN TIANG LISTRIK --}}
                        <td class="label_form" style="width: 15%">
                            Penempatan Tiang Listrik
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-4 py-2.5">
                                <div class="flex items-center me-4">
                                    <input id="inline-radio-sti" type="radio" value="Bersedia"
                                        name="penempatan_tiang_listrik_sti" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-sti"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-sti" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sti" disabled readonly
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-2-radio-sti"
                                        class="ms-2 text-sm font-medium text-gray-900">Tidak Bersedia</label>
                                </div>
                            </div>
                        </td>

                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_tiang_listrik_sti" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- COST OF MONEY --}}
                        <td class="label_form" style="width: 15%">
                            Cost Of Money
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="Masukkan cost of money" id="cost_of_money_sti" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-s block w-[30%] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="IDR" id="cost_of_money_idr_sti" disabled>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_cost_of_money_sti" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td style="height: 50px"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- JUAL BELI BARU | DONE --}}
        <div id="data_jual_beli_baru"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- HARGA SEWA --}}
                        <td class="label_form" style="width: 15%">
                            Harga Sewa
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" disabled readonly
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="harga_sewa_jbb">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 310px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- UANG MUKA --}}
                        <td class="label_form" style="width: 15%">
                            Uang Muka
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="text" disabled readonly
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="uang_muka_jbb">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_harga_sewa_jbb" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_jbb" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">
                            Termin Bayar
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number" disabled readonly
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="termin_bayar_jbb">
                                @if ($data_ban_detail->termin_bayar)
                                    <button id="button_open_modal_termin"
                                        class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                        data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                        <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                    </button>
                                @endif
                            </div>
                        </td>

                        {{-- PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pph_jbb" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_termin_bayar_jbb" style="resize: none;" disabled readonly></textarea>
                        </td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- SEWA BARU REGULER | SEWA BARU INSTANSI | PERPANJANGAN SEWA INSTANSI --}}
        <div id="data_rekening_01"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- NO. REKENING --}}
                        <td class="label_form" style="width: 15%">
                            No. Rekening
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="no_rekening_sbr_sbi_sti" disabled readonly>
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 370px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- BEBAN PBG --}}
                        <td class="label_form" style="width: 15%">
                            Beban PBG
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pbg_sbr_sbi_psi" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- ATAS NAMA --}}
                        <td class="label_form" style="width: 15%">
                            Atas Nama
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="atas_nama_sbr_sbi_psi" disabled readonly>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbg_sbr_sbi_psi" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- BANK --}}
                        <td class="label_form" style="width: 15%">
                            Bank
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="bank_sbr_sbi_psi" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="kota" id="bank_kota_sbr_sbi_psi" disabled readonly>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- BEBAN PBB --}}
                        <td class="label_form" style="width: 15%">
                            Beban PBB
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pbb_sbr_sbi_psi" disabled readonly>
                        </td>

                        {{-- BIAYA LAIN-LAIN --}}
                        <td class="label_form" style="width: 15%">
                            Biaya Lain-lain
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="biaya_lain_lain_sbr_sbi_psi" disabled readonly
                                oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbb_sbr_sbi_psi" style="resize: none;" disabled readonly></textarea>
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="catatan_sbr_sbi_psi" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="height: 50px;"></td>
                        <td style="height: 50px;"></td>
                    </tr>
                    <tr>
                        {{-- DEPOSIT --}}
                        <td class="label_form" style="width: 15%">
                            Deposit
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="deposit_sbr_sbi_psi" disabled readonly
                                oninput="formatNumber(this)">
                        </td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- PERPANJANG SEWA --}}
        <div id="data_rekening_02"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- NO. REKENING --}}
                        <td class="label_form" style="width: 15%">No. Rekening</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="no_rekening_psr" disabled readonly>
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="4">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 230px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbb_psr" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- ATAS NAMA --}}
                        <td class="label_form" style="width: 15%">Atas Nama</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="atas_nama_psr" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- BANK --}}
                        <td class="label_form" style="width: 15%">Bank</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="bank_psr" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="kota" id="bank_kota_psr" disabled readonly>
                            </div>
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="catatan_psr" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- BEBAN PBB --}}
                        <td class="label_form" style="width: 15%">Beban PBB</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pbb_psr" disabled readonly>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- JUAL BELI BARU --}}
        <div id="data_rekening_03"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- NO. REKENING --}}
                        <td class="label_form" style="width: 15%">No. Rekening</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="no_rekening_jbb" disabled readonly>
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 310px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- BEBAN PBG --}}
                        <td class="label_form" style="width: 15%">Beban PBG</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pbg_jbb" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- ATAS NAMA --}}
                        <td class="label_form" style="width: 15%">Atas Nama</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan atas nama" id="atas_nama_jbb" disabled readonly>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbg_jbb" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- BANK --}}
                        <td class="label_form" style="width: 15%">Bank</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="" id="bank_jbb" disabled readonly>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                    placeholder="kota" id="bank_kota_jbb" disabled readonly>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- BEBAN PBB --}}
                        <td class="label_form" style="width: 15%">Beban PBB</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="" id="beban_pbb_jbb" disabled readonly>
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan catatan" id="catatan_jbb" disabled readonly>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbb_jbb" style="resize: none;" disabled readonly></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="height: 50px;"></td>
                        <td style="height: 50px;"></td>
                    </tr>
                </table>

            </div>

        </div>

        <div id="attachments-container"
            class="mt-3 flex flex-col gap-4 bg-white border border-batman-50 rounded-lg p-4 shadow-sm">

            <div class="flex items-center">
                <span class="text-xl ml-2 font-semibold text-batman-900">Foto Lampiran</span>
            </div>

            <hr>

            <div id="attachment-img" class="flex flex-wrap gap-4"></div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let attachments = @json($data_ban_attachment);
                const container = document.getElementById("attachment-img");

                if (!attachments || attachments.length === 0) {
                    let msg = document.createElement("p");
                    msg.textContent = "Tidak ada foto lampiran";
                    msg.className = "text-gray-500 italic";
                    container.appendChild(msg);
                } else {
                    attachments.forEach(att => {
                        let wrapper = document.createElement("div");
                        wrapper.className =
                            "relative border rounded-lg shadow p-2 group inline-block mr-2 mb-2";

                        let ext = att.path.split('.').pop().toLowerCase();
                        let preview;

                        if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'avif'].includes(ext)) {
                            // 🖼️ tampilkan gambar kecil langsung
                            preview = document.createElement("img");
                            preview.src = "{{ asset('storage') }}/" + att.path;
                            preview.className = "w-[200px] h-[150px] object-cover rounded-md cursor-pointer";
                        } else if (ext === 'pdf') {
                            // 📄 tampilkan PDF kecil langsung
                            preview = document.createElement("iframe");
                            preview.src = "{{ asset('storage') }}/" + att.path;
                            preview.className = "w-[200px] h-[150px] border rounded-md cursor-pointer";
                        } else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(ext)) {
                            // 📝 tampilkan icon + teks ekstensi
                            preview = document.createElement("div");
                            preview.className =
                                "w-[200px] h-[150px] flex items-center justify-center bg-gray-100 text-gray-700 rounded-md cursor-pointer";
                            preview.textContent = ext.toUpperCase();
                        } else {
                            preview = document.createElement("div");
                            preview.className =
                                "w-[200px] h-[150px] flex items-center justify-center bg-gray-200 text-gray-600 rounded-md cursor-pointer";
                            preview.textContent = "No Preview";
                        }

                        preview.setAttribute("onclick",
                            `openFullscreenFile('{{ asset('storage') }}/${att.path}')`);

                        // tombol fullscreen
                        let btn = document.createElement("button");
                        btn.type = "button";
                        btn.className =
                            "absolute top-1 right-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block";
                        btn.innerHTML = `
                            <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        `;
                        btn.setAttribute("onclick",
                            `openFullscreenFile('{{ asset('storage') }}/${att.path}')`);

                        wrapper.appendChild(preview);
                        wrapper.appendChild(btn);
                        container.appendChild(wrapper);
                    });

                }

                // ========================= FULLSCREEN VIEWER =========================
                function openFullscreenFile(src) {
                    let ext = src.split('.').pop().toLowerCase();

                    const wrapper = document.createElement('div');
                    wrapper.style.width = '100%';
                    wrapper.style.height = '100%';
                    wrapper.style.background = 'black';
                    wrapper.style.display = 'flex';
                    wrapper.style.alignItems = 'center';
                    wrapper.style.justifyContent = 'center';

                    let viewer;

                    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'avif'].includes(ext)) {
                        viewer = document.createElement('img');
                        viewer.src = src;
                        viewer.style.width = '100%';
                        viewer.style.height = '100%';
                        viewer.style.objectFit = 'contain';
                    } else if (ext === 'pdf') {
                        viewer = document.createElement('iframe');
                        viewer.src = src;
                        viewer.style.width = '100%';
                        viewer.style.height = '100%';
                    } else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(ext)) {
                        // pakai Office Viewer online
                        viewer = document.createElement('iframe');
                        viewer.src = "https://view.officeapps.live.com/op/embed.aspx?src=" + encodeURIComponent(src);
                        viewer.style.width = '100%';
                        viewer.style.height = '100%';
                    } else {
                        viewer = document.createElement('p');
                        viewer.textContent = "Preview tidak tersedia. Download manual: " + src;
                        viewer.style.color = 'white';
                    }

                    wrapper.appendChild(viewer);
                    document.body.appendChild(wrapper);

                    if (wrapper.requestFullscreen) {
                        wrapper.requestFullscreen();
                    } else if (wrapper.webkitRequestFullscreen) {
                        wrapper.webkitRequestFullscreen();
                    } else if (wrapper.msRequestFullscreen) {
                        wrapper.msRequestFullscreen();
                    }

                    function handleFsExit() {
                        if (!document.fullscreenElement &&
                            !document.webkitFullscreenElement &&
                            !document.msFullscreenElement) {
                            wrapper.remove();
                            document.removeEventListener('fullscreenchange', handleFsExit);
                            document.removeEventListener('webkitfullscreenchange', handleFsExit);
                            document.removeEventListener('msfullscreenchange', handleFsExit);
                        }
                    }

                    document.addEventListener('fullscreenchange', handleFsExit);
                    document.addEventListener('webkitfullscreenchange', handleFsExit);
                    document.addEventListener('msfullscreenchange', handleFsExit);
                }

                window.openFullscreenFile = openFullscreenFile;
            });
        </script>



    </div>

    <div id="terminBayarModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full"></div>


        <div class="relative p-4 w-full !max-w-[800px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Termin Pembayaran
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="terminBayarModal" id="button_close_modal_termin">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col" id="body_modal_termin">

                        <table style="width: 100%" id="table_termin">

                        </table>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <div id="sewaModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full"></div>


        <div class="relative p-4 w-full !max-w-[1000px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Harga Sewa
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="sewaModal" id="button_close_modal_sewa">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col" id="body_modal_sewa">

                        <table style="width: 100%" id="table_sewa">

                        </table>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        // ========================= GLOBAL SETUP CSRF =========================
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {

            $("#data_sewa_reguler").addClass("hidden");
            $("#data_sewa_instansi").addClass("hidden");
            $("#data_perpanjang_sewa").addClass("hidden");
            $("#data_perpanjang_sewa_instansi").addClass("hidden");
            $("#data_suntik_tahun").addClass("hidden");
            $("#data_suntik_tahun_instansi").addClass("hidden");
            $("#data_jual_beli_baru").addClass("hidden");

            $("#data_rekening_01").addClass("hidden");
            $("#data_rekening_02").addClass("hidden");
            $("#data_rekening_03").addClass("hidden");

            $('#select_jenis_ban')
                .prop('disabled', true)
                .next('.select2-container')
                .find('.select2-selection')
                .css({
                    'background-color': '#f3f4f6',
                    'cursor': 'not-allowed',
                    'opacity': '1'
                });

            $("#lokasi").prop('disabled', true);

            $('#select_tempat_nego')
                .prop('disabled', true)
                .next('.select2-container')
                .find('.select2-selection')
                .css({
                    'background-color': '#f3f4f6',
                    'cursor': 'not-allowed',
                    'opacity': '1'
                });

            $("#negosiator_yohmart").prop('disabled', true);
            $("#negosiator_pemilik").prop('disabled', true);
            $("#no_telp_pemilik").prop('disabled', true);
            $("#keterangan_data_negosiator").prop('disabled', true);

            // ========================= DATA HEADER =========================
            let tanggalWaktu = @json($data_ban[0]->tanggal_waktu ?? '');
            let noObjek = @json($data_ban_detail->no_objek ?? '');
            let jenisBAN = @json($data_ban_detail->jenis_ban ?? '');

            $("#tanggal_waktu").val(tanggalWaktu);
            $('#no_objek').val(noObjek);
            $("#jenis_ban").val(jenisBAN);

            // ========================= DATA NEGOSIATOR =========================
            let lokasi = @json($data_ban_detail->lokasi ?? '');
            let noTelpPemilik = @json($data_ban_detail->tlp_negosiator_pemilik ?? '');
            let tempatNego = @json($data_ban_detail->tempat_nego ?? '');
            let keteranganPemilik = @json($data_ban_detail->keterangan_pemilik ?? '');
            let negosiatorYomart = @json($data_ban_detail->negosiator_yomart ?? '');
            let negosiatorPemilik = @json($data_ban_detail->negosiator_pemilik ?? '');

            $("#lokasi").val(lokasi);
            $("#no_telp_pemilik").val(noTelpPemilik);
            $("#tempat_nego").val(tempatNego);
            $("#keterangan_data_negosiator").val(keteranganPemilik);
            $("#negosiator_yomart").val(negosiatorYomart);
            $("#negosiator_pemilik").val(negosiatorPemilik);

            // ========================= DATA OBJEK =========================
            let sewa_beli = @json($data_ban_detail->sewa_beli ?? '');
            let panjangBangunan = @json($data_ban_detail->panjang_bangunan ?? '');
            let lebarBangunan = @json($data_ban_detail->lebar_bangunan ?? '');
            let bentukObjekSewa = @json($data_ban_detail->bentuk_objek_sewa ?? '');
            let panjangTanah = @json($data_ban_detail->panjang_tanah ?? '');
            let lebarTanah = @json($data_ban_detail->lebar_tanah ?? '');
            let alamatLengkap = @json($data_ban_detail->alamat_lengkap ?? '');
            let wilayah = @json($data_ban_detail->wilayah ?? '');
            let kecamatan = @json($data_ban_detail->kecamatan ?? '');
            let rt = @json($data_ban_detail->rt ?? '');
            let rw = @json($data_ban_detail->rw ?? '');
            let kelurahan = @json($data_ban_detail->kelurahan ?? '');
            let pemilik = @json($data_ban_detail->nama_pemilik ?? '');
            let kota = @json($data_ban_detail->kota ?? '');
            let hakAtasTanah = @json($data_ban_detail->hak_atas_tanah ?? '');

            $("#objek_sewa_beli").val(sewa_beli);
            $("#panjang_bangunan").val(panjangBangunan);
            $("#lebar_bangunan").val(lebarBangunan);
            $("#bentuk_objek_sewa").val(bentukObjekSewa);
            $("#panjang_tanah").val(panjangTanah);
            $("#lebar_tanah").val(lebarTanah);
            $("#alamat_lengkap").val(alamatLengkap);
            $("#wilayah").val(wilayah);
            $("#kecamatan").val(kecamatan);
            $("#rt").val(rt);
            $("#rw").val(rw);
            $("#kelurahan").val(kelurahan);
            $("#pemilik").val(pemilik);
            $("#kota").val(kota);
            $("#hak_atas_tanah").val(hakAtasTanah);

            if (jenisBAN == "Sewa Baru Reguler") {

                $("#data_sewa_reguler").removeClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").removeClass("hidden");
                $("#data_rekening_02").addClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let masa_sewa = @json($data_ban_detail->masa_sewa ?? '');
                let keterangan_beban_pph = @json($data_ban_detail->keterangan_pph ?? '');
                let keterangan_masa_sewa = @json($data_ban_detail->keterangan_sewa ?? '');
                let penempatan_tiang_listrik = @json($data_ban_detail->tiang_listrik ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let keterangan_tiang_listrik = @json($data_ban_detail->keterangan_tiang_listrik ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');

                $("#harga_sewa_sbr").val(formatNumber(harga_sewa));
                $("#beban_pph_sbr").val(beban_pph);
                $("#masa_sewa_sbr").val(masa_sewa);
                $("#keterangan_beban_pph_sbr").val(keterangan_beban_pph);
                $("#keterangan_masa_sewa_sbr").val(keterangan_masa_sewa);

                // isi radio button berdasarkan value
                if (penempatan_tiang_listrik) {
                    $(`input[name="penempatan_tiang_listrik_sbr"][value="${penempatan_tiang_listrik}"]`)
                        .prop("checked", true);
                }

                $("#termin_bayar_sbr").val(termin_bayar);
                $("#keterangan_tiang_listrik_sbr").val(keterangan_tiang_listrik);
                $("#keterangan_termin_bayar_sbr").val(keterangan_termin_bayar);
                $("#uang_muka_sbr").val(formatNumber(uang_muka));
                $("#keterangan_uang_muka_sbr").val(keterangan_uang_muka);

                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let beban_pbg = @json($data_ban_detail->beban_pbg ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let keterangan_beban_pbg = @json($data_ban_detail->keterangan_pbg ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let biaya_lain_lain = @json($data_ban_detail->biaya_lain_lain ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let deposit = @json($data_ban_detail->deposit ?? '');

                $("#no_rekening_sbr_sbi_psi").val(no_rekening);
                $("#beban_pbg_sbr_sbi_psi").val(beban_pbg);
                $("#atas_nama_sbr_sbi_psi").val(atas_nama);
                $("#keterangan_beban_pbg_sbr_sbi_psi").val(keterangan_beban_pbg);
                $("#bank_sbr_sbi_psi").val(bank);
                $("#bank_kota_sbr_sbi_psi").val(bank_kota);
                $("#beban_pbb_sbr_sbi_psi").val(beban_pbb);
                $("#biaya_lain_lain_sbr_sbi_psi").val(formatNumber(biaya_lain_lain));
                $("#keterangan_beban_pbb_sbr_sbi_psi").val(keterangan_beban_pbb);
                $("#catatan_sbr_sbi_psi").val(catatan);
                $("#deposit_sbr_sbi_psi").val(formatNumber(deposit));

            } else if (jenisBAN == "Sewa Baru Instansi") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").removeClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").removeClass("hidden");
                $("#data_rekening_02").addClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let sewa = @json($data_ban_detail->sewa ?? '');
                let satuan_sewa = @json($data_ban_detail->satuan_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let keterangan_sewa = @json($data_ban_detail->keterangan_sewa ?? '');
                let keterangan_pph = @json($data_ban_detail->keterangan_pph ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let penempatan_tiang_listrik = @json($data_ban_detail->tiang_listrik ?? '');
                let cost_of_money = @json($data_ban_detail->cost_of_money ?? '');
                let keterangan_tiang_listrik = @json($data_ban_detail->keterangan_tiang_listrik ?? '');
                let keterangan_cost_of_money = @json($data_ban_detail->keterangan_cost_of_money ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');

                $("#harga_sewa_sbi").val(formatNumber(harga_sewa));
                $("#sewa_sbi").val(sewa);
                $("#satuan_sewa_sbi").val(satuan_sewa);
                $("#beban_pph_sbi").val(beban_pph);
                $("#keterangan_sewa_sbi").val(keterangan_sewa);
                $("#keterangan_beban_pph_sbi").val(keterangan_pph);
                $("#termin_bayar_sbi").val(termin_bayar);

                // isi radio button berdasarkan value
                if (penempatan_tiang_listrik) {
                    $(`input[name="penempatan_tiang_listrik_sbi"][value="${penempatan_tiang_listrik}"]`)
                        .prop("checked", true);
                }

                $("#cost_of_money_sbi").val(formatNumber(cost_of_money));
                $("#keterangan_tiang_listrik_sbi").val(keterangan_tiang_listrik);
                $("#keterangan_cost_of_money_sbi").val(keterangan_cost_of_money);
                $("#uang_muka_sbi").val(formatNumber(uang_muka));
                $("#keterangan_uang_muka_sbi").val(keterangan_uang_muka);

                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let beban_pbg = @json($data_ban_detail->beban_pbg ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let keterangan_beban_pbg = @json($data_ban_detail->keterangan_pbg ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let biaya_lain_lain = @json($data_ban_detail->biaya_lain_lain ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let deposit = @json($data_ban_detail->deposit ?? '');

                $("#no_rekening_sbr_sbi_psi").val(no_rekening);
                $("#beban_pbg_sbr_sbi_psi").val(beban_pbg);
                $("#atas_nama_sbr_sbi_psi").val(atas_nama);
                $("#keterangan_beban_pbg_sbr_sbi_psi").val(keterangan_beban_pbg);
                $("#bank_sbr_sbi_psi").val(bank);
                $("#bank_kota_sbr_sbi_psi").val(bank_kota);
                $("#beban_pbb_sbr_sbi_psi").val(beban_pbb);
                $("#biaya_lain_lain_sbr_sbi_psi").val(formatNumber(biaya_lain_lain));
                $("#keterangan_beban_pbb_sbr_sbi_psi").val(keterangan_beban_pbb);
                $("#catatan_sbr_sbi_psi").val(catatan);
                $("#deposit_sbr_sbi_psi").val(formatNumber(deposit));

            } else if (jenisBAN == "Perpanjang Sewa") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").removeClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").addClass("hidden");
                $("#data_rekening_02").removeClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let tanggal_mulai = @json($data_ban_detail->start_date_periode_sewa ?? '');
                let tanggal_akhir = @json($data_ban_detail->end_date_periode_sewa ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');
                let keterangan_periode_sewa = @json($data_ban_detail->keterangan_periode_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');

                $("#harga_sewa_psr").val(formatNumber(harga_sewa));
                $("#uang_muka_psr").val(formatNumber(uang_muka));
                $("#tanggal_mulai_psr").val(tanggal_mulai);
                $("#tanggal_akhir_psr").val(tanggal_akhir);
                $("#keterangan_uang_muka_psr").val(keterangan_uang_muka);
                $("#keterangan_periode_sewa_psr").val(keterangan_periode_sewa);
                $("#beban_pph_psr").val(beban_pph);
                $("#termin_bayar_psr").val(termin_bayar);
                $("#keterangan_termin_bayar_psr").val(keterangan_termin_bayar);

                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');

                $("#no_rekening_psr").val(no_rekening);
                $("#catatan_psr").val(catatan);
                $("#atas_nama_psr").val(atas_nama);
                $("#bank_psr").val(bank);
                $("#bank_kota_psr").val(bank_kota);
                $("#beban_pbb_psr").val(beban_pbb);
                $("#keterangan_beban_pbb_psr").val(keterangan_beban_pbb);

            } else if (jenisBAN == "Perpanjang Sewa Instansi") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").removeClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").removeClass("hidden");
                $("#data_rekening_02").addClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let sewa = @json($data_ban_detail->sewa ?? '');
                let satuan_sewa = @json($data_ban_detail->satuan_sewa ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let tanggal_mulai = @json($data_ban_detail->start_date_periode_sewa ?? '');
                let tanggal_akhir = @json($data_ban_detail->end_date_periode_sewa ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');
                let keterangan_periode_sewa = @json($data_ban_detail->keterangan_periode_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let keterangan_pph = @json($data_ban_detail->keterangan_pph ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');
                let penempatan_tiang_listrik = @json($data_ban_detail->tiang_listrik ?? '');
                let cost_of_money = @json($data_ban_detail->cost_of_money ?? '');
                let keterangan_tiang_listrik = @json($data_ban_detail->keterangan_tiang_listrik ?? '');
                let keterangan_cost_of_money = @json($data_ban_detail->keterangan_cost_of_money ?? '');

                $("#harga_sewa_psi").val(formatNumber(harga_sewa));
                $("#sewa_psi").val(sewa);
                $("#satuan_sewa_psi").val(satuan_sewa);
                $("#uang_muka_psi").val(formatNumber(uang_muka));
                $("#tanggal_mulai_psi").val(tanggal_mulai);
                $("#tanggal_akhir_psi").val(tanggal_akhir);
                $("#keterangan_uang_muka_psi").val(keterangan_uang_muka);
                $("#keterangan_periode_sewa_psi").val(keterangan_periode_sewa);
                $("#beban_pph_psi").val(beban_pph);
                $("#termin_bayar_psi").val(termin_bayar);
                $("#keterangan_beban_pph_psi").val(keterangan_pph);
                $("#keterangan_termin_bayar_psi").val(keterangan_termin_bayar);

                // isi radio button berdasarkan value
                if (penempatan_tiang_listrik) {
                    $(`input[name="penempatan_tiang_listrik_psi"][value="${penempatan_tiang_listrik}"]`)
                        .prop("checked", true);
                }

                $("#cost_of_money_psi").val(formatNumber(cost_of_money));
                $("#keterangan_tiang_listrik_psi").val(keterangan_tiang_listrik);
                $("#keterangan_cost_of_money_psi").val(keterangan_cost_of_money);


                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let beban_pbg = @json($data_ban_detail->beban_pbg ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let keterangan_beban_pbg = @json($data_ban_detail->keterangan_pbg ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let biaya_lain_lain = @json($data_ban_detail->biaya_lain_lain ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let deposit = @json($data_ban_detail->deposit ?? '');

                $("#no_rekening_sbr_sbi_psi").val(no_rekening);
                $("#beban_pbg_sbr_sbi_psi").val(beban_pbg);
                $("#atas_nama_sbr_sbi_psi").val(atas_nama);
                $("#keterangan_beban_pbg_sbr_sbi_psi").val(keterangan_beban_pbg);
                $("#bank_sbr_sbi_psi").val(bank);
                $("#bank_kota_sbr_sbi_psi").val(bank_kota);
                $("#beban_pbb_sbr_sbi_psi").val(beban_pbb);
                $("#biaya_lain_lain_sbr_sbi_psi").val(formatNumber(biaya_lain_lain));
                $("#keterangan_beban_pbb_sbr_sbi_psi").val(keterangan_beban_pbb);
                $("#catatan_sbr_sbi_psi").val(catatan);
                $("#deposit_sbr_sbi_psi").val(formatNumber(deposit));


            } else if (jenisBAN == "Suntik Tahun") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").removeClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").addClass("hidden");
                $("#data_rekening_02").removeClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let tanggal_mulai = @json($data_ban_detail->start_date_periode_sewa ?? '');
                let tanggal_akhir = @json($data_ban_detail->end_date_periode_sewa ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');
                let keterangan_periode_sewa = @json($data_ban_detail->keterangan_periode_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');

                $("#harga_sewa_str").val(formatNumber(harga_sewa));
                $("#uang_muka_str").val(formatNumber(uang_muka));
                $("#tanggal_mulai_str").val(tanggal_mulai);
                $("#tanggal_akhir_str").val(tanggal_akhir);
                $("#keterangan_uang_muka_str").val(keterangan_uang_muka);
                $("#keterangan_periode_sewa_str").val(keterangan_periode_sewa);
                $("#beban_pph_str").val(beban_pph);
                $("#termin_bayar_str").val(termin_bayar);
                $("#keterangan_termin_bayar_str").val(keterangan_termin_bayar);

                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');

                $("#no_rekening_psr").val(no_rekening);
                $("#catatan_psr").val(catatan);
                $("#atas_nama_psr").val(atas_nama);
                $("#bank_psr").val(bank);
                $("#bank_kota_psr").val(bank_kota);
                $("#beban_pbb_psr").val(beban_pbb);
                $("#keterangan_beban_pbb_psr").val(keterangan_beban_pbb);


            } else if (jenisBAN == "Suntik Tahun Instansi") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").removeClass("hidden");
                $("#data_jual_beli_baru").addClass("hidden");

                $("#data_rekening_01").removeClass("hidden");
                $("#data_rekening_02").addClass("hidden");
                $("#data_rekening_03").addClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let sewa = @json($data_ban_detail->sewa ?? '');
                let satuan_sewa = @json($data_ban_detail->satuan_sewa ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let tanggal_mulai = @json($data_ban_detail->start_date_periode_sewa ?? '');
                let tanggal_akhir = @json($data_ban_detail->end_date_periode_sewa ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');
                let keterangan_periode_sewa = @json($data_ban_detail->keterangan_periode_sewa ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let keterangan_pph = @json($data_ban_detail->keterangan_pph ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');
                let penempatan_tiang_listrik = @json($data_ban_detail->tiang_listrik ?? '');
                let cost_of_money = @json($data_ban_detail->cost_of_money ?? '');
                let keterangan_tiang_listrik = @json($data_ban_detail->keterangan_tiang_listrik ?? '');
                let keterangan_cost_of_money = @json($data_ban_detail->keterangan_cost_of_money ?? '');

                $("#harga_sewa_sti").val(formatNumber(harga_sewa));
                $("#sewa_sti").val(sewa);
                $("#satuan_sewa_sti").val(satuan_sewa);
                $("#uang_muka_sti").val(formatNumber(uang_muka));
                $("#tanggal_mulai_sti").val(tanggal_mulai);
                $("#tanggal_akhir_sti").val(tanggal_akhir);
                $("#keterangan_uang_muka_sti").val(keterangan_uang_muka);
                $("#keterangan_periode_sewa_sti").val(keterangan_periode_sewa);
                $("#beban_pph_sti").val(beban_pph);
                $("#termin_bayar_sti").val(termin_bayar);
                $("#keterangan_beban_pph_sti").val(keterangan_pph);
                $("#keterangan_termin_bayar_sti").val(keterangan_termin_bayar);

                // isi radio button berdasarkan value
                if (penempatan_tiang_listrik) {
                    $(`input[name="penempatan_tiang_listrik_sti"][value="${penempatan_tiang_listrik}"]`)
                        .prop("checked", true);
                }

                $("#cost_of_money_sti").val(formatNumber(cost_of_money));
                $("#keterangan_tiang_listrik_sti").val(keterangan_tiang_listrik);
                $("#keterangan_cost_of_money_sti").val(keterangan_cost_of_money);


                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let beban_pbg = @json($data_ban_detail->beban_pbg ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let keterangan_beban_pbg = @json($data_ban_detail->keterangan_pbg ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let biaya_lain_lain = @json($data_ban_detail->biaya_lain_lain ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let deposit = @json($data_ban_detail->deposit ?? '');

                $("#no_rekening_sbr_sbi_psi").val(no_rekening);
                $("#beban_pbg_sbr_sbi_psi").val(beban_pbg);
                $("#atas_nama_sbr_sbi_psi").val(atas_nama);
                $("#keterangan_beban_pbg_sbr_sbi_psi").val(keterangan_beban_pbg);
                $("#bank_sbr_sbi_psi").val(bank);
                $("#bank_kota_sbr_sbi_psi").val(bank_kota);
                $("#beban_pbb_sbr_sbi_psi").val(beban_pbb);
                $("#biaya_lain_lain_sbr_sbi_psi").val(formatNumber(biaya_lain_lain));
                $("#keterangan_beban_pbb_sbr_sbi_psi").val(keterangan_beban_pbb);
                $("#catatan_sbr_sbi_psi").val(catatan);
                $("#deposit_sbr_sbi_psi").val(formatNumber(deposit));


            } else if (jenisBAN == "Jual Beli Baru") {

                $("#data_sewa_reguler").addClass("hidden");
                $("#data_sewa_instansi").addClass("hidden");
                $("#data_perpanjang_sewa").addClass("hidden");
                $("#data_perpanjang_sewa_instansi").addClass("hidden");
                $("#data_suntik_tahun").addClass("hidden");
                $("#data_suntik_tahun_instansi").addClass("hidden");
                $("#data_jual_beli_baru").removeClass("hidden");

                $("#data_rekening_01").addClass("hidden");
                $("#data_rekening_02").addClass("hidden");
                $("#data_rekening_03").removeClass("hidden");

                // ========================= DATA 01 =========================
                let harga_sewa = @json($data_ban_detail->harga_sewa ?? '');
                let uang_muka = @json($data_ban_detail->uang_muka ?? '');
                let keterangan_harga_sewa = @json($data_ban_detail->keterangan_harga_sewa ?? '');
                let keterangan_uang_muka = @json($data_ban_detail->keterangan_uang_muka ?? '');
                let termin_bayar = @json($data_ban_detail->termin_bayar ?? '');
                let beban_pph = @json($data_ban_detail->beban_pph ?? '');
                let keterangan_termin_bayar = @json($data_ban_detail->keterangan_termin ?? '');

                $("#harga_sewa_jbb").val(formatNumber(harga_sewa));
                $("#uang_muka_jbb").val(formatNumber(uang_muka));
                $("#keterangan_harga_sewa_jbb").val(keterangan_harga_sewa);
                $("#keterangan_uang_muka_jbb").val(keterangan_uang_muka);
                $("#termin_bayar_jbb").val(termin_bayar);
                $("#beban_pph_jbb").val(beban_pph);
                $("#keterangan_termin_bayar_jbb").val(keterangan_termin_bayar);

                // ========================= DATA 02 =========================
                let no_rekening = @json($data_ban_detail->no_rekening ?? '');
                let beban_pbg = @json($data_ban_detail->beban_pbg ?? '');
                let atas_nama = @json($data_ban_detail->atas_nama_rekening ?? '');
                let keterangan_beban_pbg = @json($data_ban_detail->keterangan_pbg ?? '');
                let bank = @json($data_ban_detail->bank ?? '');
                let bank_kota = @json($data_ban_detail->bank_kota ?? '');
                let beban_pbb = @json($data_ban_detail->beban_pbb ?? '');
                let catatan = @json($data_ban_detail->catatan ?? '');
                let keterangan_beban_pbb = @json($data_ban_detail->keterangan_pbb ?? '');

                $("#no_rekening_jbb").val(no_rekening);
                $("#beban_pbg_jbb").val(beban_pbg);
                $("#atas_nama_jbb").val(atas_nama);
                $("#keterangan_beban_pbg_jbb").val(keterangan_beban_pbg);
                $("#bank_jbb").val(bank);
                $("#bank_kota_jbb").val(bank_kota);
                $("#beban_pbb_jbb").val(beban_pbb);
                $("#keterangan_beban_pbb_jbb").val(keterangan_beban_pbb);
                $("#catatan_jbb").val(catatan);

            }

        });

        // ========================= FORMAT UANG =========================
        function formatNumber(value) {

            if (value === null || value === undefined) return "";
            value = value.toString().replace(/\D/g, "");
            return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        }

        $(document).on('click', '#button_open_modal_termin', function() {

            $jenisBan = $("#jenis_ban").val();

            let jmlTerminBayar = 0;

            if ($jenisBan == "Sewa Baru Reguler") {

                jmlTerminBayar = $("#termin_bayar_sbr").val();

            } else if ($jenisBan == "Sewa Baru Instansi") {

                jmlTerminBayar = $("#termin_bayar_sbi").val();

            } else if ($jenisBan == "Perpanjang Sewa") {

                jmlTerminBayar = $("#termin_bayar_psr").val();

            } else if ($jenisBan == "Perpanjang Sewa Instansi") {

                jmlTerminBayar = $("#termin_bayar_psi").val();

            } else if ($jenisBan == "Suntik Tahun") {

                jmlTerminBayar = $("#termin_bayar_str").val();

            } else if ($jenisBan == "Suntik Tahun Instansi") {

                jmlTerminBayar = $("#termin_bayar_sti").val();

            } else if ($jenisBan == "Jual Beli Baru") {

                jmlTerminBayar = $("#termin_bayar_jbb").val();

            }

            if (jmlTerminBayar > 0) {

                $("#table_termin").html("");
                let termins = @json($data_ban_termin);

                termins.forEach(termin => {
                    $("#table_termin").append(`
                        <tr>
                            <td style="20%">
                                Termin ` + termin.termin + `
                            </td>
                            <td style="80%">
                                <div class="flex gap-2">
                                    <input type="number" id="termin_pembayaran_` + termin.termin + `" value="` + termin
                        .amount + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                    <input type="text" id="termin_pembayaran_uom_` + termin.termin + `" value="` +
                        termin.uom + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100" style="width: 30%; height: 46px !important;">
                                </div>
                            </td>
                        </tr>

                    `);
                });

            } else {

                $(".button_open_modal_termin").prop("disabled", true);

            }

        });


        $(document).on('click', '#button_open_modal_sewa', function() {

            $jenisBan = $("#jenis_ban").val();

            var indexSewa = 0;
            let jmlSewa = 0;
            let sewaInput = 0;
            let satuanSewa = "";

            if ($jenisBan == "Sewa Baru Instansi") {

                jmlSewa = $("#sewa_sbi").val();

                sewaInput = $('#sewa_sbi');
                satuanSewa = $('#satuan_sewa_sbi');

            } else if ($jenisBan == "Perpanjang Sewa Instansi") {

                jmlSewa = $("#sewa_psi").val();

                sewaInput = $('#sewa_psi');
                satuanSewa = $('#satuan_sewa_psi');

            } else if ($jenisBan == "Suntik Tahun Instansi") {

                jmlSewa = $("#sewa_sti").val();

                sewaInput = $('#sewa_sti');
                satuanSewa = $('#satuan_sewa_sti');

            } else if ($jenisBan == "Jual Beli Baru") {

                jmlSewa = $("#sewa_jbb").val();

            }

            if (jmlSewa > 0) {

                $("#table_sewa").html("");
                let sewas = @json($data_ban_sewa);

                sewas.forEach(sewa => {

                    if (sewa.sewa == 1) {

                        $("#table_sewa").append(`
                            <tr>
                                <td>
                                    ` + satuanSewa.val() + ` ke-` + sewa.sewa + `
                                </td>
                                <td>
                                    <input type="text" id="hrg_sewa_ke_` + sewa.sewa + `" value="` + formatNumber(sewa
                                .amount) + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                </td>
                                <td style="width: 15%">
                                    <span class="ml-4">Service Charge</span>
                                </td>
                                <td>
                                    <input type="text" id="service_charge_` + sewa.sewa + `" value="` + formatNumber(
                                sewa.service_charge) + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                </td>
                                <td style="width: 13%; padding-left: 10px !important">
                                    <input type="text" id="service_charge_` + sewa.sewa + `" value="` + sewa
                            .keterangan + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                </td>
                            </tr>

                        `);

                    } else {

                        $("#table_sewa").append(`
                            <tr>
                                <td>
                                    ` + satuanSewa.val() + ` ke-` + sewa.sewa + `
                                </td>
                                <td>
                                    <input type="text" id="hrg_sewa_ke_` + sewa.sewa + `" value="` + formatNumber(sewa
                            .amount) + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                </td>
                                <td style="width: 15%">
                                    <span class="ml-4">Service Charge</span>
                                </td>
                                <td>
                                    <input type="text" id="service_charge_` + sewa.sewa + `" value="` + formatNumber(
                            sewa.service_charge) + `" disabled readonly
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100">
                                </td>
                                <td style="width: 13%"></td>
                            </tr>

                        `);

                    }

                });

            } else {

                $("#button_open_modal_sewa").prop("disabled", true);

            }

        });
    </script>

</x-app-layout>
