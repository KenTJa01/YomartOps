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
                <button id="button_simpan" type="button"
                    class="flex items-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 focus:outline-none">
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-floppy-fill mr-2" viewBox="0 0 16 16">
                        <path d="M0 1.5A1.5 1.5 0 0 1 1.5 0H3v5.5A1.5 1.5 0 0 0 4.5 7h7A1.5 1.5 0 0 0 13 5.5V0h.086a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5H14v-5.5A1.5 1.5 0 0 0 12.5 9h-9A1.5 1.5 0 0 0 2 10.5V16h-.5A1.5 1.5 0 0 1 0 14.5z"/>
                        <path d="M3 16h10v-5.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5zm9-16H4v5.5a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5zM9 1h2v4H9z"/>
                    </svg> --}}
                    Simpan
                </button>
                <span class="text-lg ml-2 font-semibold text-batman-900">Tambah Data BAN</span>
            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <table style="width: 100%;">
                    <tr>
                        {{-- TANGGAL WAKTU --}}
                        <td class="label_form" style="width: 15%">Tanggal Waktu</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <input type="date" id="tanggal_waktu" value="{{ date('Y-m-d') }}" disabled readonly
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
                            <select class="select2-container select2-container--disabled" name="select_jenis_ban"
                                id="select_jenis_ban" style="width: 100%; height: 46px !important;">
                                <option value="">Pilih jenis ban</option>
                                <option value="Sewa Baru Reguler">Sewa Baru Reguler</option>
                                <option value="Sewa Baru Instansi">Sewa Baru Instansi</option>
                                <option value="Perpanjang Sewa">Perpanjang Sewa Reguler</option>
                                <option value="Perpanjang Sewa Instansi">Perpanjang Sewa Instansi</option>
                                <option value="Suntik Tahun">Suntik Tahun Reguler</option>
                                <option value="Suntik Tahun Instansi">Suntik Tahun Instansi</option>
                                <option value="Jual Beli Baru">Jual Beli Baru</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        {{-- NO. OBJEK --}}
                        <td class="label_form" style="width: 15%">
                            No. Objek
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="flex items-center" style="margin: 0; padding: 0; width: 100%">
                            <select class="select2-selection select2-border-merah" name="select_no_objek"
                                id="select_no_objek" style="width: 100%; height: 46px !important;">
                                <option value="">Pilih objek sewa/beli</option>
                            </select>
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
                                placeholder="Masukkan lokasi" id="lokasi">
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
                                placeholder="Masukkan no. telp pemilik" id="no_telp_pemilik">
                        </td>
                    </tr>
                    <tr>
                        {{-- TEMPAT NEGO --}}
                        <td class="label_form" style="width: 15%">
                            Tempat Nego
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%">
                            <select class="select2-container select2-container--disabled" name="select_tempat_nego"
                                id="select_tempat_nego" style="width: 100%; height: 46px !important;">
                                <option value="">Pilih tempat nego</option>
                                <option value="Onsite">Onsite</option>
                                <option value="By Phone">By Phone</option>
                            </select>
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
                            <input type="text" id="negosiator_yomart"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                placeholder="Masukkan negosiator yomart">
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_sbr" oninput="formatNumber(this)">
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
                            <select class="" name="select_beban_pph_sbr" id="select_beban_pph_sbr"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan masa sewa" id="masa_sewa_sbr">
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%" style="margin-top: -5px !important;">Keterangan
                        </td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea style="margin-top: -5px !important;"
                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_beban_pph_sbr" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_masa_sewa_sbr" style="resize: none;"></textarea>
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
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sbr"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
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
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_sbr" min="0">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_tiang_listrik_sbr" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_termin_bayar_sbr" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_sbr" oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_uang_muka_sbr" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_sbi" oninput="formatNumber(this)">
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
                            <select class="" name="select_beban_pph_sbi" id="select_beban_pph_sbi"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan sewa" id="sewa_sbi">
                                <select class="select_sewa_satuan" name="select_sewa_satuan_sbi"
                                    id="select_sewa_satuan_sbi" style="width: 100%; height: 46px !important;">
                                    <option value="">Pilih satuan</option>
                                    <option value="Hari">Hari</option>
                                    <option value="Bulan">Bulan</option>
                                    <option value="Tahun">Tahun</option>
                                </select>
                                <button id="button_open_modal_sewa"
                                    class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" style="width: 45px; height: 45px;">
                                </button>
                            </div>
                        </td>


                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_beban_pph_sbi" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_sewa_sbi" style="resize: none;"></textarea>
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
                                        name="penempatan_tiang_listrik_sbi"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-sbi"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-sbi" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sbi"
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
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_sbi">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_tiang_listrik_sbi" style="resize: none;"></textarea>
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan cost of money" id="cost_of_money_sbi"
                                    oninput="formatNumber(this)">
                                <input type="text"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-s block w-[30%] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="IDR" id="cost_of_money_idr" disabled>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_cost_of_money_sbi" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_sbi" oninput="formatNumber(this)">
                        </td>

                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_uang_muka_sbi" style="resize: none;"></textarea>
                        </td>

                        <td></td>
                        <td></td>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_psr">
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_psr">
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_mulai_psr">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_akhir_psr">
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_uang_muka_psr" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_periode_sewa_psr" style="resize: none;"></textarea>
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
                            <select class="" name="select_beban_pph_psr" id="select_beban_pph_psr"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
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
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_psr">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_termin_bayar_psr" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_psi" oninput="formatNumber(this)">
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_psi" oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan sewa" id="sewa_psi">
                                <select class="select_sewa_satuan" name="select_sewa_satuan_psi"
                                    id="select_sewa_satuan_psi" style="width: 100%; height: 46px !important;">
                                    <option value="">Pilih satuan</option>
                                    <option value="Hari">Hari</option>
                                    <option value="Bulan">Bulan</option>
                                    <option value="Tahun">Tahun</option>
                                </select>
                                <button id="button_open_modal_sewa"
                                    class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" style="width: 45px; height: 45px;">
                                </button>
                            </div>
                        </td>


                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_psi" style="resize: none;"></textarea>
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_mulai_psi">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    id="tanggal_akhir_psi">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_periode_sewa_psi" style="resize: none;"></textarea>
                        </td>


                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <select class="" name="select_beban_pph_psi" id="select_beban_pph_psi"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pph_psi" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">Termin Bayar</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_psi">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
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
                                id="keterangan_termin_bayar_psi" style="resize: none;"></textarea>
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
                                        name="penempatan_tiang_listrik_psi"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-psi"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-psi" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_psi"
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
                                id="keterangan_tiang_listrik_psi" style="resize: none;"></textarea>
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="Masukkan cost of money" id="cost_of_money_psi"
                                    oninput="formatNumber(this)">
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
                                id="keterangan_cost_of_money_psi" style="resize: none;"></textarea>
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
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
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
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_mulai_str">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_akhir_str">
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_uang_muka_str" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_periode_sewa_str" style="resize: none;"></textarea>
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
                            <select class="" name="select_beban_pph_str" id="select_beban_pph_str"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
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
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_str">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                id="keterangan_termin_bayar_str" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_sti" oninput="formatNumber(this)">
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_sti" oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- SEWA --}}
                        <td class="label_form" style="width: 15%">Sewa</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex gap-2">
                                <input type="number"
                                    class="sewa mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    placeholder="Masukkan sewa" id="sewa_sti">
                                <select class="select_sewa_satuan" name="select_sewa_satuan_sti"
                                    id="select_sewa_satuan_sti" style="width: 100%; height: 46px !important;">
                                    <option value="">Pilih satuan</option>
                                    <option value="Hari">Hari</option>
                                    <option value="Bulan">Bulan</option>
                                    <option value="Tahun">Tahun</option>
                                </select>
                                <button id="button_open_modal_sewa"
                                    class="button_open_modal_sewa mb-[7px] bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="sewaModal" data-modal-toggle="sewaModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" style="width: 45px; height: 45px;">
                                </button>
                            </div>
                        </td>


                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_sti" style="resize: none;"></textarea>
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100 disabled:bg-gray-200"
                                    id="tanggal_mulai_sti">
                                <input type="date"
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    id="tanggal_akhir_sti">
                            </div>
                        </td>


                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_periode_sewa_sti" style="resize: none;"></textarea>
                        </td>

                        {{-- BEBAN PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <select class="" name="select_beban_pph_sti" id="select_beban_pph_sti"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td></td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pph_sti" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- TERMIN BAYAR --}}
                        <td class="label_form" style="width: 15%">Termin Bayar</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_sti">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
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
                                id="keterangan_termin_bayar_sti" style="resize: none;"></textarea>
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
                                        name="penempatan_tiang_listrik_sti"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                    <label for="inline-radio-sti"
                                        class="ms-2 text-sm font-medium text-gray-900">Bersedia</label>
                                </div>
                                <div class="flex items-center me-4">
                                    <input id="inline-2-radio-sti" type="radio" value="Tidak Bersedia"
                                        name="penempatan_tiang_listrik_sti"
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
                                id="keterangan_tiang_listrik_sti" style="resize: none;"></textarea>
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
                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="Masukkan cost of money" id="cost_of_money_sti"
                                    oninput="formatNumber(this)">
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
                                id="keterangan_cost_of_money_sti" style="resize: none;"></textarea>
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
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan harga sewa" id="harga_sewa_jbb">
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
                            <input type="text" oninput="formatNumber(this)"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan uang muka" id="uang_muka_jbb">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_harga_sewa_jbb" style="resize: none;"></textarea>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_uang_muka_jbb" style="resize: none;"></textarea>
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
                                <input type="number"
                                    class="termin_bayar mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="Masukkan termin bayar" id="termin_bayar_jbb">
                                <button id="button_open_modal_termin"
                                    class="button_open_modal_termin mb-[7px] ml-2 bg-batman-800 px-4 rounded-lg text-white"
                                    data-modal-target="terminBayarModal" data-modal-toggle="terminBayarModal">
                                    <img src="{{ asset('svg/arrow_open.svg') }}" class="w-5 h-5">
                                </button>
                            </div>
                        </td>

                        {{-- PPH --}}
                        <td class="label_form" style="width: 15%">
                            Beban PPH
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <select class="" name="select_beban_pph_jbb" id="select_beban_pph_jbb"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pph</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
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
                                id="keterangan_termin_bayar_jbb" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan no. rekening" id="no_rekening_sbr_sbi_psi"
                                oninput="onlyNumber(this)">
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
                            <select class="select2-container" name="select_beban_pbg_sbr_sbi_psi"
                                id="select_beban_pbg_sbr_sbi_psi" style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pbg</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="Lima Puluh Persen">50% : 50%</option>
                                <option value="Pengurusan PBG Oleh Pemilik">Pengurusan PBG Oleh Pemilik</option>
                                <option value="Tidak Ada">Tidak Ada</option>
                            </select>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan atas nama" id="atas_nama_sbr_sbi_psi">
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbg_sbr_sbi_psi" style="resize: none;"></textarea>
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
                                <select class="select_bank_sbr_sbi_psi" name="select_bank_sbr_sbi_psi"
                                    id="select_bank_sbr_sbi_psi" style="width: 100%;">
                                    <option value="">Pilih bank</option>
                                </select>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="kota" id="input_bank_sbr_sbi_psi">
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
                            <select class="mb-[7px] " name="select_beban_pbb_sbr_sbi_psi"
                                id="select_beban_pbb_sbr_sbi_psi" style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pbb</option>
                                <option value="Pemilik (Seluruhnya)">Pemilik (Seluruhnya)</option>
                                <option value="Penyewa (Seluruhnya)">Penyewa (Seluruhnya)</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Proporsional">Proporsional</option>
                                <option value="Sesuai Perjanjian">Sesuai Perjanjian</option>
                            </select>
                        </td>

                        {{-- BIAYA LAIN-LAIN --}}
                        <td class="label_form" style="width: 15%">
                            Biaya Lain-lain
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan biaya lain-lain" id="biaya_lain_lain_sbr_sbi_psi"
                                oninput="formatNumber(this)">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbb_sbr_sbi_psi" style="resize: none;"></textarea>
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan catatan" id="catatan_sbr_sbi_psi">
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        {{-- LAMPIRAN
                        <td class="label_form" style="width: 15%">Lampiran</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">

                            <label for="upload_sbr_sbi_psi"
                                class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Pilih Foto
                            </label>

                            <input id="upload_sbr_sbi_psi" name="attachments[]" type="file" accept="image/*"
                                multiple class="hidden">
                            <div id="file_info_sbr_sbi_psi"
                                class="mt-2 text-sm text-gray-700 bg-white !border-batman-400"></div>

                        </td> --}}
                    </tr>
                    <tr>
                        {{-- DEPOSIT --}}
                        <td class="label_form" style="width: 15%">
                            Deposit
                            <span class="text-red-500">*</span>
                        </td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan deposit" id="deposit_sbr_sbi_psi"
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan no. rekening" id="no_rekening_psr"
                                oninput="onlyNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 315px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan catatan" id="catatan_psr">
                        </td>
                    </tr>
                    <tr>
                        {{-- ATAS NAMA --}}
                        <td class="label_form" style="width: 15%">Atas Nama</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan atas nama" id="atas_nama_psr">
                        </td>

                        {{-- LAMPIRAN
                        <td class="label_form" style="width: 15%">Lampiran</td>
                        <td class="container_input_form flex items-center"
                            style="margin: 0; padding: 0; width: 100%;" rowspan="4">
                            <div class="w-full h-full">
                                <label for="upload_psr"
                                    class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Pilih Foto
                                </label>

                                <input id="upload_psr" name="attachments[]" type="file" accept="image/*"
                                    multiple class="hidden">
                                <div id="file_info_psr"
                                    class="absolute mt-2 text-sm text-gray-700 bg-white !border-batman-400"></div>
                            </div> --}}
                        </td>
                    </tr>
                    <tr>
                        {{-- BANK --}}
                        <td class="label_form" style="width: 15%">Bank</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <select class="" name="select_bank_psr" id="select_bank_psr"
                                    style="width: 100%; height: 46px !important;">
                                    <option value="">Pilih bank</option>
                                </select>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="" id="input_bank_psr">
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        {{-- BEBAN PBB --}}
                        <td class="label_form" style="width: 15%">Beban PBB</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <select class="mb-[7px] " name="select_beban_pbb_psr" id="select_beban_pbb_psr"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pbb</option>
                                <option value="Pemilik (Seluruhnya)">Pemilik (Seluruhnya)</option>
                                <option value="Penyewa (Seluruhnya)">Penyewa (Seluruhnya)</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Proporsional">Proporsional</option>
                                <option value="Sesuai Perjanjian">Sesuai Perjanjian</option>
                            </select>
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
                                id="keterangan_beban_pbb_psr" style="resize: none;"></textarea>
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
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan no. rekening" id="no_rekening_jbb"
                                oninput="onlyNumber(this)">
                        </td>

                        {{-- VERTICAL LINE --}}
                        <td style="width: 4%" rowspan="10">
                            <hr
                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 310px; margin: 0 30px; margin-top: -10px">
                        </td>

                        {{-- BEBAN PBG --}}
                        <td class="label_form" style="width: 15%">Beban PBG</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <select name="select_beban_pbg_jbb" id="select_beban_pbg_jbb"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pbg</option>
                                <option value="Pemilik">Pemilik</option>
                                <option value="Penyewa">Penyewa</option>
                                <option value="Lima Puluh Persen">50% : 50%</option>
                                <option value="Pengurusan PBG Oleh Pemilik">Pengurusan PBG Oleh Pemilik</option>
                                <option value="Tidak Ada">Tidak Ada</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        {{-- ATAS NAMA --}}
                        <td class="label_form" style="width: 15%">Atas Nama</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan atas nama" id="atas_nama_jbb">
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbg_jbb" style="resize: none;"></textarea>
                        </td>
                    </tr>
                    <tr>
                        {{-- BANK --}}
                        <td class="label_form" style="width: 15%">Bank</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <div class="flex w-full">
                                <select class="" name="select_bank_jbb" id="select_bank_jbb"
                                    style="width: 100%; height: 46px !important;">
                                    <option value="">Pilih bank</option>
                                </select>
                                <input type="text"
                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                    placeholder="kota" id="input_bank_jbb">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        {{-- BEBAN PBB --}}
                        <td class="label_form" style="width: 15%">Beban PBB</td>
                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                            <select class="mb-[7px] " name="select_beban_pbb_jbb" id="select_beban_pbb_jbb"
                                style="width: 100%; height: 46px !important;">
                                <option value="">Pilih beban pbb</option>
                                <option value="Pemilik (Seluruhnya)">Pemilik (Seluruhnya)</option>
                                <option value="Penyewa (Seluruhnya)">Penyewa (Seluruhnya)</option>
                                <option value="50% : 50%">50% : 50%</option>
                                <option value="Proporsional">Proporsional</option>
                                <option value="Sesuai Perjanjian">Sesuai Perjanjian</option>
                            </select>
                        </td>

                        {{-- CATATAN --}}
                        <td class="label_form" style="width: 15%">Catatan</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <input type="text"
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                placeholder="Masukkan catatan" id="catatan_jbb">
                        </td>
                    </tr>
                    <tr>
                        {{-- KETERANGAN --}}
                        <td class="label_form" style="width: 15%">Keterangan</td>
                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                            <textarea
                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200"
                                id="keterangan_beban_pbb_jbb" style="resize: none;"></textarea>
                        </td>

                        {{-- LAMPIRAN
                        <td class="label_form" style="width: 15%">Lampiran</td>
                        <td class="container_input_form" style="margin: 0; padding: 0; width: 33%">
                            <div class="w-full h-full">
                                <label for="upload_jbb"
                                    class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Pilih Foto
                                </label>

                                <input id="upload_jbb" name="attachments[]" type="file" accept="image/*"
                                    multiple class="hidden">
                                <div id="file_info_jbb"
                                    class="absolute mt-2 text-sm text-gray-700 bg-white !border-batman-400"></div>
                            </div>
                        </td> --}}
                    </tr>
                    <tr>
                        <td></td>
                        <td style="height: 50px;"></td>
                        <td style="height: 50px;"></td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- LAMPIRAN --}}
        <div id="data_rekening_03"
            class="mt-3 bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">

            <div class="relative overflow-x-auto sm:rounded-lg px-2">

                <div class="max-w-[100%] mx-auto">

                    <!-- Dropzone Upload Box -->
                    <div id="box_upload_edit"
                        class="flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-6 py-10">
                        <div class="text-center">
                            <svg id="svg_img" class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24"
                                fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div id="dropzone_box" class="mt-4 flex text-sm text-gray-600">
                                <label for="image_input_edit"
                                    class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                    <span>Pilih foto</span>
                                    <input id="image_input_edit" type="file" accept="image/*,application/pdf"
                                        multiple class="sr-only">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Bisa upload banyak gambar, max 5MB tiap file</p>
                        </div>
                    </div>

                    <div id="mini_box_upload_edit"
                        class="hidden flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-2 py-4">
                        <div id="dropzone_box" class="mt-2 flex text-sm text-gray-600">
                            <label for="image_input_edit"
                                class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                <span class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="mr-2 mt-[1px] bi bi-plus-circle"
                                        viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                        <path
                                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                                    </svg>
                                    Tambah foto lagi
                                </span>
                                <input id="image_input_edit" type="file" accept="image/*,application/pdf"
                                    multiple class="sr-only">
                            </label>
                        </div>
                    </div>

                    <!-- Preview Container -->
                    <div id="preview_container_edit" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>

                </div>

                <script>
                    const imageInputEdit = document.getElementById('image_input_edit');
                    const previewContainerEdit = document.getElementById('preview_container_edit');
                    const MAX_SIZE_EDIT = 5 * 1024 * 1024; // 5MB

                    selectedFiles = [];
                    existingFilesEdit = [];
                    deletedFilesEdit = [];
                    finalFilesEdit = [];

                    // --- Input file baru
                    imageInputEdit.addEventListener('change', function() {
                        const newFiles = Array.from(this.files);

                        const validFiles = newFiles.filter(file => {
                            if (file.size > MAX_SIZE_EDIT) {
                                alert(`File "${file.name}" terlalu besar (max 5MB).`);
                                return false;
                            }
                            return true;
                        });

                        selectedFiles = selectedFiles.concat(validFiles);
                        renderPreviewEdit();
                        this.value = "";
                    });

                    // --- Render semua preview (lama + baru, kecuali yang dihapus)
                    function renderPreviewEdit() {
                        previewContainerEdit.innerHTML = '';
                        finalFilesEdit = [];

                        // render file lama
                        existingFilesEdit.forEach(att => {
                            if (!deletedFilesEdit.includes(att.id)) {
                                const previewBox = document.createElement('div');
                                previewBox.className = 'relative border rounded-lg shadow p-2';

                                let content = '';
                                if (att.path.toLowerCase().endsWith('.pdf')) {
                                    // PDF lama → tampilkan icon/pdf embed
                                    content = `
                                    <div class="group relative flex flex-col items-center">
                                        <embed src="{{ asset('storage') }}/${att.path}"
                                            type="application/pdf"
                                            class="w-full rounded border" />
                                        <span class="mt-1 text-xs text-gray-600">PDF</span>

                                        <!-- Fullscreen / Open in new tab -->
                                        <button type="button"
                                            class="absolute top-1 left-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                            onclick="window.open('{{ asset('storage') }}/${att.path}', '_blank')">
                                            <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <button type="button"
                                            class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                            onclick="markDeleteExisting(${att.id})">
                                            Hapus
                                        </button>
                                    </div>
                                `;
                                } else {
                                    // Gambar lama
                                    content = `
                                    <div class="group relative">
                                        <img src="{{ asset('storage') }}/${att.path}" class="w-full object-cover rounded" />

                                        <!-- Fullscreen -->
                                        <button type="button"
                                            class="absolute top-1 left-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                            onclick="openFullscreenImage('{{ asset('storage') }}/${att.path}')">
                                            <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>

                                        <!-- Hapus -->
                                        <button type="button"
                                            class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                            onclick="markDeleteExisting(${att.id})">
                                            Hapus
                                        </button>
                                    </div>
                                `;
                                }

                                previewBox.innerHTML = content;
                                previewContainerEdit.appendChild(previewBox);

                                finalFilesEdit.push({
                                    type: "old",
                                    id: att.id,
                                    path: att.path
                                });
                            }
                        });

                        // render file baru
                        selectedFiles.forEach((file, index) => {
                            const previewBox = document.createElement('div');
                            previewBox.className = 'relative border rounded-lg shadow p-2';

                            if (file.type === "application/pdf") {
                                // PDF baru
                                const fileURL = URL.createObjectURL(file);
                                previewBox.innerHTML = `
                                <div class="group relative flex flex-col items-center">
                                    <embed src="${fileURL}" type="application/pdf" class="w-full rounded border" />
                                    <span class="mt-1 text-xs text-gray-600">${file.name}</span>

                                    <!-- Fullscreen / Open in new tab -->
                                    <button type="button"
                                        class="absolute top-1 left-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                        onclick="window.open('${fileURL}', '_blank')">
                                        <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                    </button>

                                    <!-- Hapus -->
                                    <button type="button"
                                        class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                        onclick="removeImageEdit(${index})">
                                        Hapus
                                    </button>
                                </div>
                            `;
                            } else {
                                // Gambar baru
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    previewBox.innerHTML = `
                                    <div class="group relative">
                                        <img src="${e.target.result}" class="w-full object-cover rounded" />

                                        <!-- Fullscreen -->
                                        <button type="button"
                                            class="absolute top-1 left-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                            onclick="openFullscreenImage('${e.target.result}')">
                                            <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>

                                        <!-- Hapus -->
                                        <button type="button"
                                            class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                            onclick="removeImageEdit(${index})">
                                            Hapus
                                        </button>
                                    </div>
                                `;
                                };
                                reader.readAsDataURL(file);
                            }

                            previewContainerEdit.appendChild(previewBox);
                            finalFilesEdit.push({
                                type: "new",
                                file: file
                            });
                        });

                        if (existingFilesEdit.length + selectedFiles.length - deletedFilesEdit.length > 0) {
                            $("#box_upload_edit").addClass("hidden");
                            $("#mini_box_upload_edit").removeClass("hidden");
                        }
                    }


                    // Hapus file baru (sebelum simpan)
                    function removeImageEdit(index) {
                        selectedFiles.splice(index, 1);
                        renderPreviewEdit();
                    }

                    // Tandai file lama untuk dihapus
                    function markDeleteExisting(id) {
                        if (!deletedFilesEdit.includes(id)) {
                            deletedFilesEdit.push(id);
                        }
                        renderPreviewEdit();
                    }

                    function openFullscreenImage(src) {
                        const img = document.createElement('img');
                        img.src = src;
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'contain';
                        img.style.background = 'black';

                        const wrapper = document.createElement('div');
                        wrapper.style.width = '100%';
                        wrapper.style.height = '100%';
                        wrapper.style.background = 'black';
                        wrapper.style.display = 'flex';
                        wrapper.style.alignItems = 'center';
                        wrapper.style.justifyContent = 'center';
                        wrapper.style.zIndex = '9999'; // biar selalu di atas
                        wrapper.appendChild(img);

                        document.body.appendChild(wrapper);

                        // masuk fullscreen (cross-browser)
                        if (wrapper.requestFullscreen) {
                            wrapper.requestFullscreen();
                        } else if (wrapper.webkitRequestFullscreen) { // Safari
                            wrapper.webkitRequestFullscreen();
                        } else if (wrapper.msRequestFullscreen) { // IE11
                            wrapper.msRequestFullscreen();
                        }

                        // fungsi untuk keluar fullscreen & bersihkan DOM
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

                        // pantau semua event fullscreen exit
                        document.addEventListener('fullscreenchange', handleFsExit);
                        document.addEventListener('webkitfullscreenchange', handleFsExit);
                        document.addEventListener('msfullscreenchange', handleFsExit);

                    }

                    // supaya bisa dipanggil inline
                    window.openFullscreenImage = openFullscreenImage;

                    // supaya bisa dipanggil inline onclick (edit image)
                    window.markDeleteExisting = markDeleteExisting;
                    window.removeImageEdit = removeImageEdit;
                </script>

            </div>

        </div>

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

                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_submit_modal" type="button" data-modal-hide="terminBayarModal"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan
                    </button>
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

                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_submit_modal_sewa" type="button" data-modal-hide="sewaModal"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan
                    </button>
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

            $("#select_no_objek").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_jenis_ban").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option',
                },
                multiple: false
            });

            $("#select_tempat_nego").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_sbr").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_sbi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_sewa_satuan_sbi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_psr").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_str").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_sewa_satuan_psi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_psi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_sewa_satuan_sti").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_sti").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pbg_sbr_sbi_psi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_bank_sbr_sbi_psi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pbb_sbr_sbi_psi").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_sewa").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_bank_psr").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pbb_psr").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pph_jbb").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_bank_jbb").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pbb_jbb").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $("#select_beban_pbg_jbb").select2({
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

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

            $(".button_open_modal_termin").prop("disabled", true);
            $(".button_open_modal_sewa").prop("disabled", true);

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

            $("#negosiator_yomart").prop('disabled', true);
            $("#negosiator_pemilik").prop('disabled', true);
            $("#no_telp_pemilik").prop('disabled', true);
            $("#keterangan_data_negosiator").prop('disabled', true);

            $(".button_open_modal_termin").prop("disabled", true);

            getApprovedDataNomorObjek();

        });

        // ========================= FORMAT UANG =========================
        function formatNumber(input) {

            let value = input.value.replace(/\D/g, "");
            input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        }

        // ========================= FORMAT NO. REKENING =========================
        function onlyNumber(input) {

            input.value = input.value.replace(/\D/g, "");

        }

        function handleIndikatorChange(index) {
            let select = document.getElementById("select_indikator_pembayaran_" + index);
            let input = document.getElementById("termin_pembayaran_" + index);

            if (select.value === "") {
                input.value = "";
                input.disabled = true;
            } else {
                input.disabled = false;
                input.value = "";
            }
        }

        function formatNumberTermin(input, index) {
            let value = input.value.replace(/\D/g, "");
            let select = document.getElementById("select_indikator_pembayaran_" + index);

            if (select.value === "Persen (%)") {
                // batasi maksimum 100
                if (value !== "" && parseInt(value) > 100) {
                    value = "100";
                }
                input.value = value;
            } else if (select.value === "Rupiah (IDR)") {
                // format ribuan
                input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
        }

        // ========================= GET NOMOR OBJEK =========================
        function getApprovedDataNomorObjek() {

            $("#select_no_objek").html('<option value="">Pilih nomor objek</option>');

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-approved-data-nomor-objek') }}",
                dataType: 'json',
                data: {},
                success: function(response) {
                    $.each(response, function(key, value) {
                        $("#select_no_objek").append('<option value="' + value.id + '">' + value
                            .nomor_objek + '</option>');
                    });
                },
                error: function(error) {
                    console.log(error.responseJSON);
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON.message ?? 'Gagal mendapatkan list data objek',
                        showConfirmButton: true,
                        confirmButtonColor: "#c1141b",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                },
            });

        }

        // ========================= FILL DATA OBJEK =========================
        $(document).on('change', '#select_no_objek', function() {

            $('#select_jenis_ban')
                .prop('disabled', false)
                .next('.select2-container')
                .find('.select2-selection')
                .css({
                    'background-color': '#f3f4f6',
                    'cursor': 'default',
                    'opacity': '1'
                });

            if ( $(this).val() === "" ) {

                $("#select_jenis_ban").val("").trigger("change");

                resetForm("data_objek");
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

                $(".button_open_modal_termin").prop("disabled", true);
                $(".button_open_modal_sewa").prop("disabled", true);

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

                $("#negosiator_yomart").prop('disabled', true);
                $("#negosiator_pemilik").prop('disabled', true);
                $("#no_telp_pemilik").prop('disabled', true);
                $("#keterangan_data_negosiator").prop('disabled', true);

                $(".button_open_modal_termin").prop("disabled", true);

                $("#objek_sewa_beli").val("");
                $("#bentuk_objek_sewa").val("");
                $("#alamat_lengkap").val("");
                $("#rt").val("");
                $("#rw").val("");
                $("#pemilik").val("");
                $("#hak_atas_tanah").val("");
                $("#panjang_bangunan").val("");
                $("#lebar_bangunan").val("");
                $("#panjang_tanah").val("");
                $("#lebar_tanah").val("");
                $("#wilayah").val("");
                $("#kecamatan").val("");
                $("#kelurahan").val("");
                $("#kota").val("");
                return;

            } else {

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/get-objek-by-id') }}",
                    dataType: 'json',
                    data: {
                        'id': $(this).val()
                    },
                    success: function(response) {

                        // daftar field yang wajib ada
                        let requiredFields = {
                            sewa_beli: "Sewa/Beli",
                            bentuk_objek_sewa: "Bentuk Objek Sewa",
                            alamat_lengkap: "Alamat Lengkap",
                            rt: "RT",
                            rw: "RW",
                            nama_pemilik: "Nama Pemilik",
                            hak_atas_tanah: "Hak Atas Tanah",
                            panjang_bangunan: "Panjang Bangunan",
                            lebar_bangunan: "Lebar Bangunan",
                            panjang_tanah: "Panjang Tanah",
                            lebar_tanah: "Lebar Tanah",
                            wilayah: "Wilayah",
                            kecamatan: "Kecamatan",
                            kelurahan: "Kelurahan",
                            kota: "Kota"
                        };

                        let nullFields = [];

                        // cek satu²
                        Object.keys(requiredFields).forEach(key => {
                            let value;

                            if (key === "kecamatan") value = response.kecamatan?.name;
                            else if (key === "kelurahan") value = response.kelurahan?.name;
                            else if (key === "kota") value = response.kota?.name;
                            else value = response.data[key];

                            if (value === null || value === undefined || value === "") {
                                nullFields.push(requiredFields[key]);
                            }
                        });

                        if (nullFields.length > 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: "Data Objek Belum Lengkap",
                                html: "Data berikut ini masih kosong:<br><b>" + nullFields.join(
                                    ", ") + "</b>",
                                confirmButtonColor: "#c1141b"
                            });
                            return; // stop, jangan isi form
                        }

                        // kalau semua aman, isi form
                        $("#objek_sewa_beli").val(response.data.sewa_beli);
                        $("#bentuk_objek_sewa").val(response.data.bentuk_objek_sewa);
                        $("#alamat_lengkap").val(response.data.alamat_lengkap);
                        $("#rt").val(response.data.rt);
                        $("#rw").val(response.data.rw);
                        $("#pemilik").val(response.data.nama_pemilik);
                        $("#hak_atas_tanah").val(humanizeFlexible(response.data.hak_atas_tanah));
                        $("#panjang_bangunan").val(response.data.panjang_bangunan);
                        $("#lebar_bangunan").val(response.data.lebar_bangunan);
                        $("#panjang_tanah").val(response.data.panjang_tanah);
                        $("#lebar_tanah").val(response.data.lebar_tanah);
                        $("#wilayah").val(response.data.wilayah);
                        $("#kecamatan").val(response.kecamatan.name);
                        $("#kelurahan").val(response.kelurahan.name);
                        $("#kota").val(response.kota.name);
                    },
                    error: function(error) {
                        console.log(error.responseJSON);
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON.message ?? 'Gagal mendapatkan data objek',
                            showConfirmButton: true,
                            confirmButtonColor: "#c1141b",
                            customClass: {
                                confirmButton: 'custom-confirm-button-swal'
                            },
                        });
                    },
                });

            }

        });

        function humanizeFlexible(str) {

            if (!str) return '';
            return str
                .toString()
                .trim()
                .toLowerCase()
                .replace(/[_\-]+/g, ' ')
                .replace(/\s+/g, ' ')
                .replace(/\b\w/g, c => c.toUpperCase());

        }


        // ========================= RESET FORM =========================
        function resetForm(name) {

            const container = document.getElementById(name);

            if (!container) return;

            // Kosongkan semua input (text, number, radio, etc.)
            const inputs = container.querySelectorAll('input');
            inputs.forEach(input => {
                if (input.type === 'radio' || input.type === 'checkbox') {
                    input.checked = false;
                } else {
                    input.value = '';
                }
            });

            // Kosongkan semua select
            const selects = container.querySelectorAll('select');
            selects.forEach(select => {
                // Cek apakah ini Select2
                if ($(select).hasClass('select2-hidden-accessible')) {
                    $(select).val(null).trigger('change');
                } else {
                    select.selectedIndex = 0;
                }
            });

            // Kosongkan semua textarea
            const textareas = container.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                textarea.value = '';
            });

        }

        $(document).on('change', '#select_jenis_ban', function() {

            // RESET ARRAY TAMPUNG TERMIN
            arrayTerminPembayaran.length = 0;
            arrayIndikatorPembayaran.length = 0;
            $(".button_open_modal_termin").prop("disabled", true);

            $(".button_open_modal_sewa").prop("disabled", true);

            $("#lokasi").prop('disabled', false);

            $('#select_tempat_nego')
                .prop('disabled', false)
                .next('.select2-container')
                .find('.select2-selection')
                .css({
                    'background-color': '#f3f4f6',
                    'cursor': 'default',
                    'opacity': '1'
                });

            $("#negosiator_yomart").prop('disabled', false);
            $("#negosiator_pemilik").prop('disabled', false);
            $("#no_telp_pemilik").prop('disabled', false);
            $("#keterangan_data_negosiator").prop('disabled', false);

            $jenisBAN = $(this).val();
            $("#table_termin").html("");

            resetForm("data_sewa_reguler");
            resetForm("data_sewa_instansi");
            resetForm("data_perpanjang_sewa");
            resetForm("data_perpanjang_sewa_instansi");
            resetForm("data_suntik_tahun");
            resetForm("data_suntik_tahun_instansi");
            resetForm("data_jual_beli_baru");
            resetForm("data_rekening_01");
            resetForm("data_rekening_02");
            resetForm("data_rekening_03");

            if ($jenisBAN == "") {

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

            } else if ($jenisBAN == "Sewa Baru Reguler") {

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

                getAllDataBank();

            } else if ($jenisBAN == "Sewa Baru Instansi") {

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

                getAllDataBank();

            } else if ($jenisBAN == "Perpanjang Sewa") {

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

                document.getElementById('tanggal_mulai_psr').addEventListener('change', function() {
                    const startDate = this.value;
                    const endDateInput = document.getElementById('tanggal_akhir_psr');

                    // Atur tanggal minimal untuk tanggal akhir
                    endDateInput.min = startDate;

                    // Jika tanggal akhir yang sudah dipilih sebelumnya lebih kecil dari start date, kosongkan
                    if (endDateInput.value && endDateInput.value < startDate) {
                        endDateInput.value = '';
                    }
                });

                getAllDataBank();

            } else if ($jenisBAN == "Perpanjang Sewa Instansi") {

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

                document.getElementById('tanggal_mulai_psi').addEventListener('change', function() {
                    const startDate = this.value;
                    const endDateInput = document.getElementById('tanggal_akhir_psi');

                    // Atur tanggal minimal untuk tanggal akhir
                    endDateInput.min = startDate;

                    // Jika tanggal akhir yang sudah dipilih sebelumnya lebih kecil dari start date, kosongkan
                    if (endDateInput.value && endDateInput.value < startDate) {
                        endDateInput.value = '';
                    }
                });

                getAllDataBank();

            } else if ($jenisBAN == "Suntik Tahun") {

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

                document.getElementById('tanggal_mulai_str').addEventListener('change', function() {
                    const startDate = this.value;
                    const endDateInput = document.getElementById('tanggal_akhir_str');

                    // Atur tanggal minimal untuk tanggal akhir
                    endDateInput.min = startDate;

                    // Jika tanggal akhir yang sudah dipilih sebelumnya lebih kecil dari start date, kosongkan
                    if (endDateInput.value && endDateInput.value < startDate) {
                        endDateInput.value = '';
                    }
                });

                getAllDataBank();

            } else if ($jenisBAN == "Suntik Tahun Instansi") {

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

                document.getElementById('tanggal_mulai_sti').addEventListener('change', function() {
                    const startDate = this.value;
                    const endDateInput = document.getElementById('tanggal_akhir_sti');

                    // Atur tanggal minimal untuk tanggal akhir
                    endDateInput.min = startDate;

                    // Jika tanggal akhir yang sudah dipilih sebelumnya lebih kecil dari start date, kosongkan
                    if (endDateInput.value && endDateInput.value < startDate) {
                        endDateInput.value = '';
                    }
                });

                getAllDataBank();

            } else if ($jenisBAN == "Jual Beli Baru") {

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

                getAllDataBank();

            }

        });

        var indexTerminBayar = 0;
        const arrayTerminPembayaran = [];
        const arrayIndikatorPembayaran = [];

        $(document).on('change', '.termin_bayar', function() {

            $jenisBan = $("#select_jenis_ban").val();
            let jmlTerminBayar = 0;

            if ($jenisBAN == "Sewa Baru Reguler") {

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

            indexTerminBayar = 0;

            if (jmlTerminBayar > 0) {

                $(".button_open_modal_termin").prop("disabled", false);
                indexTerminBayar = jmlTerminBayar;
                $("#table_termin").html("");

                for (let i = 0; i < jmlTerminBayar; i++) {
                    $index = i + 1
                    $("#table_termin").append(`
                        <tr>
                            <td style="20%">
                                Termin ` + $index + `
                            </td>
                            <td style="80%">
                                <div class="flex gap-2">
                                    <input disabled type="text" id="termin_pembayaran_` + $index +
                        `" oninput="formatNumberTermin(this, ` + $index + `)"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200">
                                    <select class="select_indikator_pembayaran" onchange="handleIndikatorChange(` +
                        $index + `)" name="select_indikator_pembayaran_` + $index +
                        `" id="select_indikator_pembayaran_` + $index + `" style="width: 30%; height: 46px !important;">
                                        <option value="">Pilih indikator</option>
                                        <option value="Persen (%)">Persen (%)</option>
                                        <option value="Rupiah (IDR)">Rupiah (IDR)</option>
                                    </select>
                                </div>
                            </td>
                        </tr>

                    `);


                    $("#select_indikator_pembayaran_" + $index).select2({
                        dropdownParent: $("#terminBayarModal"),
                        placeholder: {
                            id: '-1',
                            text: 'Select an option'
                        },
                        multiple: false
                    });

                }

                if (arrayTerminPembayaran.length > 0) {

                    for (let i = 0; i < jmlTerminBayar; i++) {

                        // DATA ARRAY DI POTONG KALAU PANJANG ARRAY MELEBIHI JUMLAH TERMIN BAYAR
                        arrayTerminPembayaran.length = jmlTerminBayar;
                        arrayIndikatorPembayaran.length = jmlTerminBayar;

                        let indexTermin = i + 1;

                        $(`#termin_pembayaran_` + indexTermin).val(arrayTerminPembayaran[i]);

                        if (arrayTerminPembayaran[i]) {
                            $(`#termin_pembayaran_` + indexTermin).attr("disabled", false);
                        }

                        if (arrayIndikatorPembayaran[i] == "Persen (%)") {

                            $(`#select_indikator_pembayaran_` + indexTermin).html(`
                                <option value="">Pilih indikator</option>
                                <option value="Persen (%)" selected>Persen (%)</option>
                                <option value="Rupiah (IDR)">Rupiah (IDR)</option>
                            `);

                        } else if (arrayIndikatorPembayaran[i] == "Rupiah (IDR)") {

                            $(`#select_indikator_pembayaran_` + indexTermin).html(`
                                <option value="">Pilih indikator</option>
                                <option value="Persen (%)" selected>Persen (%)</option>
                                <option value="Rupiah (IDR)" selected>Rupiah (IDR)</option>
                            `);

                        } else {

                            $(`#select_indikator_pembayaran_` + indexTermin).html(`
                                <option value="">Pilih indikator</option>
                                <option value="Persen (%)">Persen (%)</option>
                                <option value="Rupiah (IDR)">Rupiah (IDR)</option>
                            `);

                        }

                    }

                }

            } else {

                $(".button_open_modal_termin").prop("disabled", true);

            }

        });

        $(document).on('click', '#button_close_modal_termin', function() {

            let jmlTerminBayar = 0;

            if ($jenisBAN == "Sewa Baru Reguler") {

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

            for (let i = 0; i < jmlTerminBayar; i++) {

                let indexTermin = i + 1;
                var terminPembayaran = $(`#termin_pembayaran_` + indexTermin).val();
                var selectIndikatorPembayaran = $(`#select_indikator_pembayaran_` + indexTermin).val();

                // DITAMPUNG KE ARRAY
                arrayTerminPembayaran[i] = terminPembayaran;
                arrayIndikatorPembayaran[i] = selectIndikatorPembayaran;

            };

        });

        $(document).on('click', '#button_submit_modal', function() {

            let jmlTerminBayar = 0;

            if ($jenisBAN == "Sewa Baru Reguler") {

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

            for (let i = 0; i < jmlTerminBayar; i++) {

                let indexTermin = i + 1;
                var terminPembayaran = $(`#termin_pembayaran_` + indexTermin).val();
                var selectIndikatorPembayaran = $(`#select_indikator_pembayaran_` + indexTermin).val();

                // DITAMPUNG KE ARRAY
                arrayTerminPembayaran[i] = terminPembayaran;
                arrayIndikatorPembayaran[i] = selectIndikatorPembayaran;

            };

        });


        $(document).on('change', '.sewa', function() {

            openModalSewa();

        });

        $(document).on('change', '.select_sewa_satuan', function() {

            openModalSewa();

        });

        var indexSewa = 0;
        const arrayHargaSewa = [];
        const arrayServiceCharge = [];
        let selectSewaPerBln = "";

        function openModalSewa() {

            $jenisBan = $("#select_jenis_ban").val();
            let jmlSewa = 0;
            let isFilled = false;
            let sewaInput = 0;
            let sewaSelect = "";

            if ($jenisBan == "Sewa Baru Instansi") {

                jmlSewa = $("#sewa_sbi").val();

                sewaInput = $('#sewa_sbi');
                sewaSelect = $('#select_sewa_satuan_sbi');
                isFilled = sewaInput.val().trim() !== '' && sewaSelect.val().trim() !== '';

            } else if ($jenisBan == "Perpanjang Sewa Instansi") {

                jmlSewa = $("#sewa_psi").val();

                sewaInput = $('#sewa_psi');
                sewaSelect = $('#select_sewa_satuan_psi');
                isFilled = sewaInput.val().trim() !== '' && sewaSelect.val().trim() !== '';

            } else if ($jenisBan == "Suntik Tahun Instansi") {

                jmlSewa = $("#sewa_sti").val();

                sewaInput = $('#sewa_sti');
                sewaSelect = $('#select_sewa_satuan_sti');
                isFilled = sewaInput.val().trim() !== '' && sewaSelect.val().trim() !== '';

            } else if ($jenisBan == "Jual Beli Baru") {

                jmlSewa = $("#sewa_jbb").val();

            }

            indexSewa = 0;

            if (isFilled && jmlSewa > 0) {

                indexSewa = jmlSewa;
                $("#table_sewa").html("");
                $(".button_open_modal_sewa").prop("disabled", false);

                for (let i = 0; i < jmlSewa; i++) {
                    $index = i + 1

                    if ($index == 1) {
                        $("#table_sewa").append(`
                            <tr>
                                <td>
                                    ` + sewaSelect.val() + ` ke-` + $index + `
                                </td>
                                <td>
                                    <input type="text" id="hrg_sewa_ke_` + $index + `" oninput="formatNumber(this)"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200">
                                </td>
                                <td style="width: 15%">
                                    <span class="ml-4">Service Charge</span>
                                </td>
                                <td>
                                    <input type="text" id="service_charge_` + $index + `" oninput="formatNumber(this)"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200">
                                </td>
                                <td style="width: 13%; padding-left: 10px !important">
                                    <select class="select_per_bln" name="select_per_bln" id="select_per_bln" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih</option>
                                        <option value="/bln">/bln</option>
                                        <option value="/m/bln">/m/bln</option>
                                    </select>
                                </td>
                            </tr>

                        `);
                    } else {
                        $("#table_sewa").append(`
                            <tr>
                                <td>
                                    ` + sewaSelect.val() + ` ke-` + $index + `
                                </td>
                                <td>
                                    <input type="text" id="hrg_sewa_ke_` + $index + `" oninput="formatNumber(this)"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200">
                                </td>
                                <td style="width: 15%">
                                    <span class="ml-4">Service Charge</span>
                                </td>
                                <td>
                                    <input type="text" id="service_charge_` + $index + `" oninput="formatNumber(this)"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none disabled:bg-gray-200">
                                </td>
                                <td style="width: 13%"></td>
                            </tr>

                        `);
                    }

                    $("#select_per_bln").select2({
                        dropdownParent: $("#sewaModal"),
                        placeholder: {
                            id: '-1',
                            text: 'Select an option'
                        },
                        multiple: false
                    });

                    if (arrayHargaSewa.length > 0 || arrayServiceCharge.length > 0) {

                        // DATA ARRAY DI POTONG KALAU PANJANG ARRAY MELEBIHI JUMLAH TERMIN BAYAR
                        arrayHargaSewa.length = jmlSewa;
                        arrayServiceCharge.length = jmlSewa;

                        let indexSewa = i + 1;

                        $(`#hrg_sewa_ke_` + indexSewa).val(arrayHargaSewa[i]);
                        $(`#service_charge_` + indexSewa).val(arrayServiceCharge[i]);

                        if (selectSewaPerBln == "/bln") {

                            $(`#select_per_bln`).html(`
                                <option value="">Pilih</option>
                                <option value="/bln" selected>/bln</option>
                                <option value="/m/bln">/m/bln</option>
                            `);

                        } else if (selectSewaPerBln == "/m/bln") {

                            $(`#select_per_bln`).html(`
                                <option value="">Pilih</option>
                                <option value="/bln">/bln</option>
                                <option value="/m/bln" selected>/m/bln</option>
                            `);

                        } else {

                            $(`#select_per_bln`).html(`
                                <option value="">Pilih</option>
                                <option value="/bln">/bln</option>
                                <option value="/m/bln">/m/bln</option>
                            `);

                        }

                    }

                }

            } else {

                $("#button_open_modal_sewa").prop("disabled", true);

            }

        }

        $(document).on('click', '#button_close_modal_sewa', function() {

            let jmlSewa = 0;

            if ($jenisBan == "Sewa Baru Instansi") {

                jmlSewa = $("#sewa_sbi").val();

            } else if ($jenisBan == "Perpanjang Sewa") {

                jmlSewa = $("#sewa_ps").val();

            } else if ($jenisBan == "Perpanjang Sewa Instansi") {

                jmlSewa = $("#sewa_psi").val();

            } else if ($jenisBan == "Suntik Tahun Instansi") {

                jmlSewa = $("#sewa_sti").val();

            } else if ($jenisBan == "Jual Beli Baru") {

                jmlSewa = $("#sewa_jbb").val();

            }

            for (let i = 0; i < jmlSewa; i++) {

                let indexSewa = i + 1;
                var hargaSewa = $(`#hrg_sewa_ke_` + indexSewa).val();
                var serviceCharge = $(`#service_charge_` + indexSewa).val();
                var selectPerBln = $(`#select_per_bln`).val();

                // DITAMPUNG KE ARRAY
                arrayHargaSewa[i] = hargaSewa;
                arrayServiceCharge[i] = serviceCharge;
                selectSewaPerBln = selectPerBln;

            }

        });

        $(document).on('click', '#button_submit_modal_sewa', function() {

            let jmlSewa = 0;

            if ($jenisBan == "Sewa Baru Instansi") {

                jmlSewa = $("#sewa_sbi").val();

            } else if ($jenisBan == "Perpanjang Sewa") {

                jmlSewa = $("#sewa_ps").val();

            } else if ($jenisBan == "Perpanjang Sewa Instansi") {

                jmlSewa = $("#sewa_psi").val();

            } else if ($jenisBan == "Suntik Tahun Instansi") {

                jmlSewa = $("#sewa_sti").val();

            } else if ($jenisBan == "Jual Beli Baru") {

                jmlSewa = $("#sewa_jbb").val();

            }

            for (let i = 0; i < jmlSewa; i++) {

                let indexSewa = i + 1;
                var hargaSewa = $(`#hrg_sewa_ke_` + indexSewa).val();
                var serviceCharge = $(`#service_charge_` + indexSewa).val();
                var selectPerBln = $(`#select_per_bln`).val();

                // DITAMPUNG KE ARRAY
                arrayHargaSewa[i] = hargaSewa;
                arrayServiceCharge[i] = serviceCharge;
                selectSewaPerBln = selectPerBln;

            }

        });


        // ========================= GET ALL DATA BANK =========================
        function getAllDataBank() {
            $jenisBan = $("#select_jenis_ban").val();
            console.log($jenisBan);

            if ($jenisBan == "Sewa Baru Reguler" || $jenisBan == "Sewa Baru Instansi" || $jenisBan ==
                "Perpanjang Sewa Instansi" || $jenisBan == "Suntik Tahun Instansi") {

                $("#select_bank_sbr_sbi_psi").html('<option value="">Pilih bank</option>');

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/get-all-data-bank') }}",
                    dataType: 'json',
                    data: {},
                    success: function(response) {
                        $.each(response, function(key, value) {
                            $("#select_bank_sbr_sbi_psi").append('<option value="' + value.id + '">' +
                                value.kode_bank + '</option>');
                        });
                    },
                    error: function(error) {
                        console.log(error.responseJSON);
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON.message ?? 'Gagal mendapatkan list data bank',
                            showConfirmButton: true,
                            confirmButtonColor: "#c1141b",
                            customClass: {
                                confirmButton: 'custom-confirm-button-swal'
                            },
                        });
                    },
                });

            } else if ($jenisBan == "Perpanjang Sewa" || $jenisBan == "Suntik Tahun") {

                $("#select_bank_psr").html('<option value="">Pilih bank</option>');

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/get-all-data-bank') }}",
                    dataType: 'json',
                    data: {},
                    success: function(response) {
                        $.each(response, function(key, value) {
                            $("#select_bank_psr").append('<option value="' + value.id + '">' + value
                                .kode_bank + '</option>');
                        });
                    },
                    error: function(error) {
                        console.log(error.responseJSON);
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON.message ?? 'Gagal mendapatkan list data bank',
                            showConfirmButton: true,
                            confirmButtonColor: "#c1141b",
                            customClass: {
                                confirmButton: 'custom-confirm-button-swal'
                            },
                        });
                    },
                });

            } else if ($jenisBan == "Jual Beli Baru") {

                $("#select_bank_jbb").html('<option value="">Pilih bank</option>');

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/get-all-data-bank') }}",
                    dataType: 'json',
                    data: {},
                    success: function(response) {
                        $.each(response, function(key, value) {
                            $("#select_bank_jbb").append('<option value="' + value.id + '">' + value
                                .kode_bank + '</option>');
                        });
                    },
                    error: function(error) {
                        console.log(error.responseJSON);
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON.message ?? 'Gagal mendapatkan list data bank',
                            showConfirmButton: true,
                            confirmButtonColor: "#c1141b",
                            customClass: {
                                confirmButton: 'custom-confirm-button-swal'
                            },
                        });
                    },
                });

            }

        }

        // ===== SEWA BARU REGULER | SEWA BARU INSTANSI | PERPANJANGAN SEWA INSTANSI | SUNTIK TAHUN INSTANSI =====
        // let selected_files_sbr_sbi_psi = [];
        // document.getElementById('upload_sbr_sbi_psi').addEventListener('change', function() {

        //     const fileInfo = document.getElementById('file_info_sbr_sbi_psi');
        //     selected_files_sbr_sbi_psi = Array.from(this.files);

        //     if (selected_files_sbr_sbi_psi.length === 1) {
        //         fileInfo.textContent = selected_files_sbr_sbi_psi[0].name;
        //     } else if (selected_files_sbr_sbi_psi.length > 1) {
        //         fileInfo.textContent = `${selected_files_sbr_sbi_psi.length} foto telah dipilih`;
        //     } else {
        //         fileInfo.textContent = '';
        //     }

        // });

        // ===== PERPANJANGAN SEWA REGULER | SUNTIK TAHUN REGULER =====
        // let selected_files_psr = [];
        // document.getElementById('upload_psr').addEventListener('change', function() {

        //     const fileInfo = document.getElementById('file_info_psr');
        //     selected_files_psr = Array.from(this.files);

        //     if (selected_files_psr.length === 1) {
        //         fileInfo.textContent = selected_files_psr[0].name;
        //     } else if (selected_files_psr.length > 1) {
        //         fileInfo.textContent = `${selected_files_psr.length} foto telah dipilih`;
        //     } else {
        //         fileInfo.textContent = '';
        //     }

        // });

        // ===== JUAL BELI BARU =====
        // let selected_files_jbb = [];
        // document.getElementById('upload_jbb').addEventListener('change', function() {

        //     const fileInfo = document.getElementById('file_info_jbb');
        //     selected_files_jbb = Array.from(this.files);

        //     if (selected_files_jbb.length === 1) {
        //         fileInfo.textContent = selected_files_jbb[0].name;
        //     } else if (selected_files_jbb.length > 1) {
        //         fileInfo.textContent = `${selected_files_jbb.length} foto telah dipilih`;
        //     } else {
        //         fileInfo.textContent = '';
        //     }

        // });

        // ========================= UNTUK MENGHILANGKAN E DI INPUT NUMBER =========================
        document.querySelectorAll('input[type=number]').forEach(function(el) {
            el.addEventListener('keydown', function(e) {
                if (["e", "E", "+", "-"].includes(e.key)) {
                    e.preventDefault();
                }
            });
        });

        let cekRequired = false;

        function validasiRequiredInput(selector) {

            const input = document.getElementById(selector);
            const value = input.value.trim();

            if (!value) {
                input.classList.add("border-2", "border-red-500");
                cekRequired = false;
                return false;
            } else {
                input.classList.remove("border-2", "border-red-500");
                cekRequired = true;
                return true;
            }

        }

        function validasiRequiredSelect2(selector) {

            const select = document.getElementById(selector);
            const container = $(select).next(".select2-container");
            const value = select.value;

            if (!value) {
                container.addClass("select2-container--error");
                cekRequired = false;
                return false;
            } else {
                container.removeClass("select2-container--error");
                cekRequired = true;
                return true;
            }

        }

        function validasiRequiredRadio(name) {

            const selected = document.querySelector(`input[name="${name}"]:checked`);
            const radios = document.querySelectorAll(`input[name="${name}"]`);

            if (!selected) {
                radios.forEach(radio => {
                    radio.classList.add("outline", "outline-red-500", "outline-2");
                });
                return false;
            } else {
                radios.forEach(radio => {
                    radio.classList.remove("outline", "outline-red-500", "outline-2");
                });
                return true;
            }

        }

        // ========================= SIMPAN DATA =========================
        $(document).on('click', '#button_simpan', function() {

            event.preventDefault();

            const dataHeader = [];
            const dataNegosiator = [];
            const dataObjekSewa = [];
            const data01 = [];
            const data02 = [];
            const finalData = new FormData();
            let isValid = true;

            // ========================= DATA HEADER =========================
            const tanggal = $("#tanggal_waktu").val();
            const nomorObjek = $("#select_no_objek").val();
            const jenisBan = $("#select_jenis_ban").val();

            // VALIDASI REQUIRED DATA HEADER
            if (!validasiRequiredSelect2("select_no_objek")) isValid = false;
            if (!validasiRequiredSelect2("select_jenis_ban")) isValid = false;

            dataHeader.push(
                tanggal,
                nomorObjek,
                jenisBan
            );

            // ========================= DATA NEGOSIATOR =========================
            const lokasi = $("#lokasi").val();
            const tempatNego = $("#select_tempat_nego").val();
            const negosiatorYomart = $("#negosiator_yomart").val();
            const negosiatorPemilik = $("#negosiator_pemilik").val();
            const noTelpPemilik = $("#no_telp_pemilik").val();
            const keteranganDataNegosiator = $("#keterangan_data_negosiator").val();

            // VALIDASI REQUIRED DATA NEGOSIATOR
            if (!validasiRequiredInput("lokasi")) isValid = false;
            if (!validasiRequiredSelect2("select_tempat_nego")) isValid = false;
            if (!validasiRequiredInput("negosiator_yomart")) isValid = false;
            if (!validasiRequiredInput("negosiator_pemilik")) isValid = false;
            if (!validasiRequiredInput("no_telp_pemilik")) isValid = false;

            dataNegosiator.push(
                lokasi,
                tempatNego,
                negosiatorYomart,
                negosiatorPemilik,
                noTelpPemilik,
                keteranganDataNegosiator
            );

            // ========================= DATA OBJEK SEWA =========================
            const objekSewaBeli = $("#objek_sewa_beli").val();
            const bentukSewaBeli = $("#bentuk_objek_sewa").val();
            const alamatLengkap = $("#alamat_lengkap").val();
            const rt = $("#rt").val();
            const rw = $("#rw").val();
            const pemilik = $("#pemilik").val();
            const hakAtasTanah = $("#hak_atas_tanah").val();
            const panjangBangunan = $("#panjang_bangunan").val();
            const lebarBangunan = $("#lebar_bangunan").val();
            const panjangTanah = $("#panjang_tanah").val();
            const lebarTanah = $("#lebar_tanah").val();
            const wilayah = $("#wilayah").val();
            const kecamatan = $("#kecamatan").val();
            const kelurahan = $("#kelurahan").val();
            const kota = $("#kota").val();

            dataObjekSewa.push(
                objekSewaBeli,
                bentukSewaBeli,
                alamatLengkap,
                rt,
                rw,
                pemilik,
                hakAtasTanah,
                panjangBangunan,
                lebarBangunan,
                panjangTanah,
                lebarTanah,
                wilayah,
                kecamatan,
                kelurahan,
                kota
            );

            if (jenisBan == "Sewa Baru Reguler") {

                const selectedRadioTiangListrik = document.querySelector(
                    'input[name="penempatan_tiang_listrik_sbr"]:checked');
                const valueTiangListrik = selectedRadioTiangListrik ? selectedRadioTiangListrik.value : null;

                let terminBayar = $("#termin_bayar_sbr").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                data01.push(
                    $("#harga_sewa_sbr").val(),
                    $("#masa_sewa_sbr").val(),
                    $("#keterangan_masa_sewa_sbr").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_sbr").val(),
                    $("#uang_muka_sbr").val(),
                    $("#keterangan_uang_muka_sbr").val(),
                    $("#select_beban_pph_sbr").val(),
                    $("#keterangan_beban_pph_sbr").val(),
                    valueTiangListrik,
                    $("#keterangan_tiang_listrik_sbr").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_sbr")) isValid = false;
                if (!validasiRequiredInput("masa_sewa_sbr")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_sbr")) isValid = false;
                if (!validasiRequiredRadio("penempatan_tiang_listrik_sbr")) isValid = false;


                data02.push(
                    $("#no_rekening_sbr_sbi_psi").val(),
                    $("#atas_nama_sbr_sbi_psi").val(),
                    $("#select_bank_sbr_sbi_psi").val(),
                    $("#input_bank_sbr_sbi_psi").val(),
                    $("#select_beban_pbb_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbb_sbr_sbi_psi").val(),
                    $("#deposit_sbr_sbi_psi").val(),
                    $("#select_beban_pbg_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbg_sbr_sbi_psi").val(),
                    $("#biaya_lain_lain_sbr_sbi_psi").val(),
                    $("#catatan_sbr_sbi_psi").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("atas_nama_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("input_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("deposit_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbg_sbr_sbi_psi")) isValid = false;

                // const input = document.getElementById('upload_sbr_sbi_psi');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Sewa Baru Instansi") {

                const selectedRadioTiangListrik = document.querySelector(
                    'input[name="penempatan_tiang_listrik_sbi"]:checked');
                const valueTiangListrik = selectedRadioTiangListrik ? selectedRadioTiangListrik.value : null;
                let terminBayar = $("#termin_bayar_sbi").val();
                let sewaSbi = $("#sewa_sbi").val();
                let sewaSatuanSbi = $("#select_sewa_satuan_sbi").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                if (!sewaSbi || !sewaSatuanSbi) {

                    sewaSbi = 0;
                    sewaSatuanSbi = "";

                }

                data01.push(
                    $("#harga_sewa_sbi").val(),
                    sewaSbi,
                    sewaSatuanSbi,
                    $("#keterangan_sewa_sbi").val(),
                    terminBayar,
                    $("#cost_of_money_sbi").val(),
                    $("#keterangan_cost_of_money_sbi").val(),
                    $("#uang_muka_sbi").val(),
                    $("#keterangan_uang_muka_sbi").val(),
                    $("#select_beban_pph_sbi").val(),
                    $("#keterangan_beban_pph_sbi").val(),
                    valueTiangListrik,
                    $("#keterangan_tiang_listrik_sbi").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                    arrayHargaSewa,
                    arrayServiceCharge,
                    selectSewaPerBln
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_sbi")) isValid = false;
                if (!validasiRequiredInput("cost_of_money_sbi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_sbi")) isValid = false;
                if (!validasiRequiredRadio("penempatan_tiang_listrik_sbi")) isValid = false;


                data02.push(
                    $("#no_rekening_sbr_sbi_psi").val(),
                    $("#atas_nama_sbr_sbi_psi").val(),
                    $("#select_bank_sbr_sbi_psi").val(),
                    $("#input_bank_sbr_sbi_psi").val(),
                    $("#select_beban_pbb_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbb_sbr_sbi_psi").val(),
                    $("#deposit_sbr_sbi_psi").val(),
                    $("#select_beban_pbg_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbg_sbr_sbi_psi").val(),
                    $("#biaya_lain_lain_sbr_sbi_psi").val(),
                    $("#catatan_sbr_sbi_psi").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("atas_nama_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("input_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("deposit_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbg_sbr_sbi_psi")) isValid = false;

                // const input = document.getElementById('upload_sbr_sbi_psi');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Perpanjang Sewa") {

                let terminBayar = $("#termin_bayar_psr").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                data01.push(
                    $("#harga_sewa_psr").val(),
                    $("#tanggal_mulai_psr").val(),
                    $("#tanggal_akhir_psr").val(),
                    $("#keterangan_periode_sewa_psr").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_psr").val(),
                    $("#uang_muka_psr").val(),
                    $("#keterangan_uang_muka_psr").val(),
                    $("#select_beban_pph_psr").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_psr")) isValid = false;
                if (!validasiRequiredInput("tanggal_mulai_psr")) isValid = false;
                if (!validasiRequiredInput("tanggal_akhir_psr")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_psr")) isValid = false;


                data02.push(
                    $("#no_rekening_psr").val(),
                    $("#atas_nama_psr").val(),
                    $("#select_bank_psr").val(),
                    $("#input_bank_psr").val(),
                    $("#select_beban_pbb_psr").val(),
                    $("#keterangan_beban_pbb_psr").val(),
                    $("#catatan_psr").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_psr")) isValid = false;
                if (!validasiRequiredInput("atas_nama_psr")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_psr")) isValid = false;
                if (!validasiRequiredInput("input_bank_psr")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_psr")) isValid = false;

                // const input = document.getElementById('upload_psr');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Perpanjang Sewa Instansi") {

                const selectedRadioTiangListrik = document.querySelector(
                    'input[name="penempatan_tiang_listrik_psi"]:checked');
                const valueTiangListrik = selectedRadioTiangListrik ? selectedRadioTiangListrik.value : null;
                let terminBayar = $("#termin_bayar_psi").val();
                let sewaSbi = $("#sewa_psi").val();
                let sewaSatuanSbi = $("#select_sewa_satuan_psi").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                if (!sewaSbi || !sewaSatuanSbi) {

                    sewaSbi = 0;
                    sewaSatuanSbi = "";

                }

                data01.push(
                    $("#harga_sewa_psi").val(),
                    sewaSbi,
                    sewaSatuanSbi,
                    $("#tanggal_mulai_psi").val(),
                    $("#tanggal_akhir_psi").val(),
                    $("#keterangan_periode_sewa_psi").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_psi").val(),
                    $("#cost_of_money_psi").val(),
                    $("#keterangan_cost_of_money_psi").val(),
                    $("#uang_muka_psi").val(),
                    $("#keterangan_uang_muka_psi").val(),
                    $("#select_beban_pph_psi").val(),
                    $("#keterangan_beban_pph_psi").val(),
                    valueTiangListrik,
                    $("#keterangan_tiang_listrik_psi").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                    arrayHargaSewa,
                    arrayServiceCharge,
                    selectSewaPerBln
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_psi")) isValid = false;
                if (!validasiRequiredInput("tanggal_mulai_psi")) isValid = false;
                if (!validasiRequiredInput("tanggal_akhir_psi")) isValid = false;
                if (!validasiRequiredInput("cost_of_money_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_psi")) isValid = false;
                if (!validasiRequiredRadio("penempatan_tiang_listrik_psi")) isValid = false;


                data02.push(
                    $("#no_rekening_sbr_sbi_psi").val(),
                    $("#atas_nama_sbr_sbi_psi").val(),
                    $("#select_bank_sbr_sbi_psi").val(),
                    $("#input_bank_sbr_sbi_psi").val(),
                    $("#select_beban_pbb_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbb_sbr_sbi_psi").val(),
                    $("#deposit_sbr_sbi_psi").val(),
                    $("#select_beban_pbg_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbg_sbr_sbi_psi").val(),
                    $("#biaya_lain_lain_sbr_sbi_psi").val(),
                    $("#catatan_sbr_sbi_psi").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("atas_nama_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("input_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("deposit_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbg_sbr_sbi_psi")) isValid = false;

                // const input = document.getElementById('upload_sbr_sbi_psi');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Suntik Tahun") {

                let terminBayar = $("#termin_bayar_str").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                data01.push(
                    $("#harga_sewa_str").val(),
                    $("#tanggal_mulai_str").val(),
                    $("#tanggal_akhir_str").val(),
                    $("#keterangan_periode_sewa_str").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_str").val(),
                    $("#uang_muka_str").val(),
                    $("#keterangan_uang_muka_str").val(),
                    $("#select_beban_pph_str").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_str")) isValid = false;
                if (!validasiRequiredInput("tanggal_mulai_str")) isValid = false;
                if (!validasiRequiredInput("tanggal_akhir_str")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_str")) isValid = false;


                data02.push(
                    $("#no_rekening_psr").val(),
                    $("#atas_nama_psr").val(),
                    $("#select_bank_psr").val(),
                    $("#input_bank_psr").val(),
                    $("#select_beban_pbb_psr").val(),
                    $("#keterangan_beban_pbb_psr").val(),
                    $("#catatan_psr").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_psr")) isValid = false;
                if (!validasiRequiredInput("atas_nama_psr")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_psr")) isValid = false;
                if (!validasiRequiredInput("input_bank_psr")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_psr")) isValid = false;

                // const input = document.getElementById('upload_psr');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Suntik Tahun Instansi") {

                const selectedRadioTiangListrik = document.querySelector(
                    'input[name="penempatan_tiang_listrik_sti"]:checked');
                const valueTiangListrik = selectedRadioTiangListrik ? selectedRadioTiangListrik.value : null;
                let terminBayar = $("#termin_bayar_sti").val();
                let sewaSbi = $("#sewa_sti").val();
                let sewaSatuanSbi = $("#select_sewa_satuan_sti").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                if (!sewaSbi || !sewaSatuanSbi) {

                    sewaSbi = 0;
                    sewaSatuanSbi = "";

                }

                data01.push(
                    $("#harga_sewa_sti").val(),
                    sewaSbi,
                    sewaSatuanSbi,
                    $("#tanggal_mulai_sti").val(),
                    $("#tanggal_akhir_sti").val(),
                    $("#keterangan_periode_sewa_sti").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_sti").val(),
                    $("#cost_of_money_sti").val(),
                    $("#keterangan_cost_of_money_sti").val(),
                    $("#uang_muka_sti").val(),
                    $("#keterangan_uang_muka_sti").val(),
                    $("#select_beban_pph_sti").val(),
                    $("#keterangan_beban_pph_sti").val(),
                    valueTiangListrik,
                    $("#keterangan_tiang_listrik_sti").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                    arrayHargaSewa,
                    arrayServiceCharge,
                    selectSewaPerBln
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_sti")) isValid = false;
                if (!validasiRequiredInput("tanggal_mulai_sti")) isValid = false;
                if (!validasiRequiredInput("tanggal_akhir_sti")) isValid = false;
                if (!validasiRequiredInput("cost_of_money_sti")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_sti")) isValid = false;
                if (!validasiRequiredRadio("penempatan_tiang_listrik_sti")) isValid = false;


                data02.push(
                    $("#no_rekening_sbr_sbi_psi").val(),
                    $("#atas_nama_sbr_sbi_psi").val(),
                    $("#select_bank_sbr_sbi_psi").val(),
                    $("#input_bank_sbr_sbi_psi").val(),
                    $("#select_beban_pbb_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbb_sbr_sbi_psi").val(),
                    $("#deposit_sbr_sbi_psi").val(),
                    $("#select_beban_pbg_sbr_sbi_psi").val(),
                    $("#keterangan_beban_pbg_sbr_sbi_psi").val(),
                    $("#biaya_lain_lain_sbr_sbi_psi").val(),
                    $("#catatan_sbr_sbi_psi").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("atas_nama_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("input_bank_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredInput("deposit_sbr_sbi_psi")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbg_sbr_sbi_psi")) isValid = false;

                // const input = document.getElementById('upload_sbr_sbi_psi');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            } else if (jenisBan == "Jual Beli Baru") {

                let terminBayar = $("#termin_bayar_jbb").val();

                if (!terminBayar) {

                    terminBayar = 0;

                }

                data01.push(
                    $("#harga_sewa_jbb").val(),
                    $("#keterangan_harga_sewa_jbb").val(),
                    terminBayar,
                    $("#keterangan_termin_bayar_jbb").val(),
                    $("#uang_muka_jbb").val(),
                    $("#keterangan_uang_muka_jbb").val(),
                    $("#select_beban_pph_jbb").val(),
                    arrayTerminPembayaran,
                    arrayIndikatorPembayaran,
                );

                // VALIDASI REQUIRED DATA 01
                if (!validasiRequiredInput("harga_sewa_jbb")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pph_jbb")) isValid = false;

                data02.push(
                    $("#no_rekening_jbb").val(),
                    $("#atas_nama_jbb").val(),
                    $("#select_bank_jbb").val(),
                    $("#input_bank_jbb").val(),
                    $("#select_beban_pbb_jbb").val(),
                    $("#keterangan_beban_pbb_jbb").val(),
                    $("#select_beban_pbg_jbb").val(),
                    $("#keterangan_beban_pbg_jbb").val(),
                    $("#catatan_jbb").val(),
                );

                // VALIDASI REQUIRED DATA 02
                if (!validasiRequiredInput("no_rekening_jbb")) isValid = false;
                if (!validasiRequiredInput("atas_nama_jbb")) isValid = false;
                if (!validasiRequiredSelect2("select_bank_jbb")) isValid = false;
                if (!validasiRequiredInput("input_bank_jbb")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbb_jbb")) isValid = false;
                if (!validasiRequiredSelect2("select_beban_pbg_jbb")) isValid = false;

                // const input = document.getElementById('upload_jbb');
                // const files = input.files;

                // for (let i = 0; i < files.length; i++) {
                //     finalData.append('files[]', files[i]);
                // }

            }

            const files = selectedFiles;
            if (files.length > 0) {
                Array.from(files).forEach(file => {
                    finalData.append('files[]', file);
                });
            }

            finalData.append('dataHeader', JSON.stringify(dataHeader));
            finalData.append('dataNegosiator', JSON.stringify(dataNegosiator));
            finalData.append('dataObjekSewa', JSON.stringify(dataObjekSewa));
            finalData.append('data01', JSON.stringify(data01));
            finalData.append('data02', JSON.stringify(data02));

            if (isValid) {

                $.ajax({
                    type: 'POST',
                    url: "{{ url('/post-new-data-ban') }}",
                    data: finalData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        // Tampilkan loading Swal
                        Swal.fire({
                            title: 'Sedang diproses...',
                            text: 'Mohon tunggu, data BAN sedang disimpan.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {

                        return Swal.fire({
                            title: response.title,
                            text: response.message,
                            timer: 5000,
                            icon: "success",
                            timerProgressBar: true,
                            showConfirmButton: true,
                            confirmButtonColor: "#DFBA86",
                            customClass: {
                                confirmButton: 'custom-confirm-button-swal'
                            },
                            willClose: () => {
                                if (typeof response.route !== "undefined") {
                                    window.location.href = response.route;
                                }
                            },
                        });

                    },
                    error: function(error) {
                        console.log(error.responseJSON);
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON?.message ?? 'Gagal mengirim data BAN.'
                        });
                    }
                });


            }

        });
    </script>

</x-app-layout>
