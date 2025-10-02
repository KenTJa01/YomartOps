<x-app-layout>

    <style>
         .select2-container .select2-selection {
            height: 46px !important;
            background-color: #ffffff !important;
            border: 1px solid rgb(229 231 235) !important;
            border-radius: 0.375rem;
            padding: 7.5px 3px !important;
            margin-bottom: 7px;
        }

        .select2-container--error .select2-selection {
            border: 2px solid red !important;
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

        .tableData thead tr th {
            border: 1px solid rgb(229 231 235) !important;
            text-align: center;
        }

        table.dataTable thead th {
            background-color: #3d3d3d !important; /* warna gelap, seperti bg-batman-900 */
            color: #ffffff !important;
        }

        #editModal {
            z-index: 9999;
        }

        #checkModal {
            z-index: 9999;
        }

        .swal2-container {
        z-index: 9999 !important; /* atau nilai yang kamu butuhkan */
        }
        .swal2-popup {
            z-index: 99999999 !important;
        }

    </style>

    <div class="rounded-lg">

        <div class="bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">
                <span class="text-xl font-semibold text-batman-900">Data Objek</span>
            </div>

            <hr class="my-4">
            <div class="relative overflow-x-auto sm:rounded-lg">
                <table class="tableData w-full text-sm text-left rtl:text-right text-batman-900" id="tableData">
                    <thead class="text-sm text-white uppercase bg-batman-900">
                        <tr>
                            <th rowspan="2" scope="col" class="header_01 top_left_tableData px-6 py-5 !pl-[25px] border-t-0 border-l-0">No.</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">No. Pengajuan</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">No. Objek</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Status Objek</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Nama Toko</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Nama di Sertifikat</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Status</th>

                            <th colspan="15" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Alamat & Spesifikasi</th>
                            <th colspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Data Master Pemilik</th>
                            <th colspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Perjanjian Sewa / SHBG / AJB</th>
                            <th colspan="4" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Informasi PBB</th>
                            <th colspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Masa Berlaku Sewa</th>

                            <th rowspan="2" scope="col" class="header_01 top_right_tableData border-t-0 border-r-0"
                                style="width: 60px !important;">
                                <img src="{{ asset('svg/action.svg') }}" class="w-5 h-5 m-auto">
                            </th>
                        </tr>
                        <tr>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Alamat Lengkap</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kecamatan</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kelurahan</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kota/Kabupaten</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Wilayah</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Regional</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Cluster</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Lokasi</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Luas Tanah (m2)</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Luas Bangunan (m2)</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Hak Atas Tanah</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">PBG</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Keterangan PBG</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">SLF</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">NIB</th>

                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Nama Pemilik</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kontak Pemilik</th>

                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Tanggal Perjanjian</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Keterangan</th>

                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">NOP</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Atas Nama</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Tanggungan</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Masa Tanggungan</th>

                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Tanggal Mulai</th>
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Tanggal Berakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="bottom_left_tableData"></th>
                            <th>No. Pengajuan</th>
                            <th>No. Objek</th>
                            <th>Status Objek</th>
                            <th>Nama Toko</th>
                            <th>Nama di Sertifikat</th>
                            <th>Status</th>
                            <th>Alamat Lengkap</th>
                            <th>Kecamatan</th>
                            <th>Kelurahan</th>
                            <th>Kota/Kabupaten</th>
                            <th>Wilayah</th>
                            <th>Regional</th>
                            <th>Cluster</th>
                            <th>Lokasi</th>
                            <th>Luas Tanah (m2)</th>
                            <th>Luas Bangunan (m2)</th>
                            <th>Hak Atas Tanah</th>
                            <th>PBG</th>
                            <th>Keterangan PBG</th>
                            <th>SLF</th>
                            <th>NIB</th>
                            <th>Nama Pemilik</th>
                            <th>Kontak Pemilik</th>
                            <th>Tanggal Perjanjian</th>
                            <th>Keterangan</th>
                            <th>NOP</th>
                            <th>Atas Nama</th>
                            <th>Tanggungan</th>
                            <th>Masa Tanggungan</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Berakhir</th>
                            <th class="bottom_right_tableData"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>

    </div>

    {{-- DROPDOWN ACTION DATATABLES --}}
    <div id="globalDropdownMenu"
        class="hidden absolute z-[9999] bg-white border border-gray-200 divide-y divide-gray-100 rounded-lg shadow-lg w-44">
        <ul class="py-2 text-sm text-gray-700">

            @if (!empty($can_check) && count($can_check) > 0)
                <li id="check_content">
                    <a data-modal-target="checkModal" data-modal-toggle="checkModal" id="check_data_objek" class="button_check_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[3px] mr-3 bi bi-clipboard-check-fill" viewBox="0 0 17 17">
                            <path d="M6.5 0A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0zm3 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5z"/>
                            <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1A2.5 2.5 0 0 1 9.5 5h-3A2.5 2.5 0 0 1 4 2.5zm6.854 7.354-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                        </svg>
                        Cek Data
                    </a>
                </li>
            @endif

            @if (!empty($can_edit) && count($can_edit) > 0)
                <li id="edit_content">
                    <a data-modal-target="editModal" data-modal-toggle="editModal" id="edit_data_objek" class="button_edit_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[3px] mr-3 bi bi-pencil-fill" viewBox="0 0 17 17">
                            <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                        </svg>
                        Edit
                    </a>
                </li>
            @endif

            @if (!empty($can_view) && count($can_view) > 0)
                <li id="view_content">
                    <a data-modal-target="viewModal" data-modal-toggle="viewModal" id="view_data_objek" class="button_edit_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[2px] mr-3 bi bi-eye-fill" viewBox="0 0 17 17">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        View
                    </a>
                </li>
            @endif

            @if (!empty($can_duplicate) && count($can_duplicate) > 0)
                <li id="duplicate_content">
                    <button id="button_duplicate" class="button_duplicate flex block px-4 py-2 w-full text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[2px] mr-3 bi bi-copy" viewBox="0 0 17 17">
                            <path fill-rule="evenodd" d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1z"/>
                        </svg>
                        Duplicate
                    </button>
                </li>
            @endif

            <li id="loading_content">
                <button class="button_loading flex block px-4 py-2 w-full text-gray-500 hover:bg-gray-100">

                    <div role="status">
                        <svg aria-hidden="true" class="mr-2  w-5 h-5 text-gray-200 animate-spin fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                        </svg>
                        <span class="sr-only">Loading...</span>
                    </div>

                    Loading...
                </button>
            </li>
        </ul>
    </div>

    <!-- CHECKING MODAL -->
    <div id="checkModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full" data-modal-hide="checkModal"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Pengecekan Kelengkapan Data Objek
                    </h3>
                    <button type="button" id="button_close_check_modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="checkModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- TANGGAL WAKTU --}}
                                <td class="label_form" style="width: 16%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 32%">
                                    <input type="date" id="tanggal_waktu_check" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="2">
                                    <hr class="vertical_line_two_row">
                                </td>

                                {{-- BENTUK OBJEK --}}
                                <td class="label_form" style="width: 15%">
                                    Bentuk Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-edit" name="select_bentuk_objek_check" id="select_bentuk_objek_check" style="width: 100%; height: 46px !important;" disabled>
                                        <option value="">Pilih bentuk objek</option>
                                        <option value="Rumah Tinggal">Rumah Tinggal</option>
                                        <option value="Ruko">Ruko</option>
                                        <option value="Tanah Kosong">Tanah Kosong</option>
                                        <option value="Toko / Kios">Toko / Kios</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                {{-- JENIS OBJEK --}}
                                <td class="label_form" for="status">Jenis Objek</td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-edit" name="select_jenis_objek_check" id="select_jenis_objek_check" style="width: 100%; height: 46px !important;" disabled>
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa Baru">Sewa Baru</option>
                                        <option value="Beli Baru">Beli Baru</option>
                                    </select>
                                </td>

                                {{-- OBJEK SEWA/BELI --}}
                                <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-edit" name="select_objek_sewa_beli_check" id="select_objek_sewa_beli_check" style="width: 100%; height: 46px !important;" disabled>
                                        <option value="">Pilih objek sewa/beli</option>
                                        <option value="Keseluruhan">Keseluruhan</option>
                                        <option value="Sebagian">Sebagian</option>
                                    </select>
                                </td>
                            </tr>
                        </table>


                        <div class="mb-4 border-b border-gray-200">

                            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab"
                                data-tabs-toggle="#default-tab-content" role="tablist">

                                {{-- ALAMAT & SPESIFIKASI --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-check-tab"
                                        data-tabs-target="#alamat-check" type="button" role="tab"
                                        aria-controls="alamat-check" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>

                                {{-- FOTO OBJEK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 border-blue-500 text-blue-600 rounded-t-lg"
                                            id="check-foto-lampiran-tab" data-tabs-target="#check-foto-lampiran" type="button" role="tab"
                                            aria-controls="check-foto-lampiran" aria-selected="false">Foto Objek Sewa</button>
                                </li>

                                {{-- DATA PEMILIK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="data-pemilik-check-tab" data-tabs-target="#data-pemilik-check" type="button" role="tab" aria-controls="data-pemilik-check" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>

                            </ul>

                        </div>

                        <div id="default-tab-content">

                            {{-- TAB ALAMAT & SPESIFIKASI --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-check" role="tabpanel" aria-labelledby="alamat-check-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- ALAMAT LENGKAP --}}
                                        <td class="label_form" style="width: 15%">
                                            Alamat Lengkap
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                id="alamat_lengkap_check" name="alamat_lengkap_check" style="resize: none;" required></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="8">
                                            <hr
                                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 420px; margin: 0 30px;">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Luas Bangunan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">

                                                <input type="number" id="panjang_luas_bangunan_check" name="panjang_luas_bangunan_check"
                                                    class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_luas_bangunan_check" name="lebar_luas_bangunan_check"
                                                    class="mb-[7px] ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Lebar" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        {{-- LUAS TANAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Luas Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center">

                                                <input type="number" id="panjang_luas_tanah_check" name="panjang_luas_tanah_check"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_luas_tanah_check" name="lebar_luas_tanah_check"
                                                    class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Lebar" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <span class="ml-2 mr-2">m<sup>2</sup></span>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- RT RW --}}
                                        <td></td>
                                        <td>
                                            <div class="mb-[7px] flex">
                                                <input type="text" id="rt_check" name="rt_check"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="RT" pattern="[0-9]*" inputmode="numeric"
                                                    maxlength="3"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                                <input type="text" id="rw_check" name="rw_check"
                                                    class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="RW" pattern="[0-9]*" maxlength="3"
                                                    inputmode="numeric"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                            </div>
                                        </td>

                                        {{-- PBG --}}
                                        <td class="label_form" style="width: 15%">
                                            PBG
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select-alamat-spesifikasi" name="select_pbg_check" id="select_pbg_check" style="width: 100%; height: 46px !important;" required>
                                                <option value="">Pilih pbg</option>
                                                <option value="Ada">Ada</option>
                                                <option value="Tidak Ada">Tidak Ada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KOTA --}}
                                        <td class="label_form" style="width: 15%">
                                            Kota
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">

                                            <select class="select-alamat-spesifikasi" name="select_kota_check" id="select_kota_check" style="width: 100%; height: 46px !important;" required>
                                                <option value="">Pilih kota</option>
                                                @foreach ($cities as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->name ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- KETERANGAN PBG --}}
                                        <td class="label_form" style="width: 15%">Keterangan PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_pbg_check" name="keterangan_pbg_check" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan pbg" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kecamatan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kecamatan_check"
                                                id="select_kecamatan_check" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Hak Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select-alamat-spesifikasi" name="select_hak_tanah_check"
                                                id="select_hak_tanah_check" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih hak tanah</option>
                                                <option value="Hak Milik">Hak Milik</option>
                                                <option value="Hak Guna Bangunan">Hak Guna Bangunan</option>
                                                <option value="Hak Guna Usaha">Hak Guna Usaha</option>
                                                <option value="Hak Pakai">Hak Pakai</option>
                                                <option value="Hak Pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kelurahan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kelurahan_check"
                                                id="select_kelurahan_check" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea id="keterangan_alamat_check" name="keterangan_alamat_check" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" id="" style="resize: none;"></textarea required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Wilayah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah_check" name="wilayah_check" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan wilayah">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">
                                            Lokasi
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_check" name="lokasi_check"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan lokasi" required>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="check-foto-lampiran" role="tabpanel" aria-labelledby="check-foto-lampiran-tab">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Preview Container -->
                                        <div id="preview_container_check" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- TAB DATA PEMILIK --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-check" role="tabpanel" aria-labelledby="data-pemilik-check-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NIK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">NIK Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nik_pemilik_check"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- KONTAK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Kontak Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="kontak_pemilik_check"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Nama Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nama_pemilik_check"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5">
                                            <hr class="border-gray-300 w-full my-2 mb-4">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA PIC --}}
                                        <td class="label_form" style="width: 14%">
                                            Nama PIC
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="pic_check" name="pic_check"
                                                class="mb-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pic" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KONTAK PIC --}}
                                        <td class="label_form" style="width: 14%">
                                            Kontak PIC
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="telephone_check" name="telephone_check"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nomor telepon" required>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Modal footer -->
                <div id="footer_cek_data_modal" class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_reject_modal_check" type="button" class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100" hidden>
                        Ditolak
                    </button>
                    <button id="button_accept_modal_check" type="button" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" hidden>
                        Data Diterima
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full" data-modal-hide="editModal"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Edit Data Objek
                    </h3>
                    <button type="button" id="button_close_edit_modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="editModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- TANGGAL WAKTU --}}
                                <td class="label_form" style="width: 16%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 32%">
                                    <input type="date" id="tanggal_waktu_edit" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500" disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="6">
                                    <hr class="vertical_line_two_row">
                                </td>

                                {{-- BENTUK OBJEK --}}
                                <td class="label_form" style="width: 15%">
                                    Bentuk Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_bentuk_objek_edit" id="select_bentuk_objek_edit" style="width: 100%; height: 46px !important;" required>
                                        <option value="">Pilih bentuk objek</option>
                                        <option value="Rumah Tinggal">Rumah Tinggal</option>
                                        <option value="Ruko">Ruko</option>
                                        <option value="Tanah Kosong">Tanah Kosong</option>
                                        <option value="Toko / Kios">Toko / Kios</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                {{-- JENIS OBJEK --}}
                                <td class="label_form" for="status">Jenis Objek</td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-edit" name="select_jenis_objek_edit" id="select_jenis_objek_edit" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa Baru">Sewa Baru</option>
                                        <option value="Beli Baru">Beli Baru</option>
                                    </select>
                                </td>

                                {{-- OBJEK SEWA/BELI --}}
                                <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-edit" name="select_objek_sewa_beli_edit" id="select_objek_sewa_beli_edit" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih objek sewa/beli</option>
                                        <option value="Keseluruhan">Keseluruhan</option>
                                        <option value="Sebagian">Sebagian</option>
                                    </select>
                                </td>
                            </tr>
                        </table>

                        <div class="mb-4 border-b border-gray-200">
                            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab-edit"
                                data-tabs-toggle="#default-tab-content-edit" role="tablist">

                                {{-- GENERAL --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="general-edit-tab"
                                        data-tabs-target="#general-edit" type="button" role="tab"
                                        aria-controls="general-edit" aria-selected="false">General</button>
                                </li>

                                {{-- ALAMAT & SPESIFIKASI --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-edit-tab"
                                        data-tabs-target="#alamat-edit" type="button" role="tab"
                                        aria-controls="alamat-edit" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>

                                {{-- FOTO OBJEK SEWA --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="foto-lampiran-edit-tab"
                                        data-tabs-target="#foto-lampiran-edit" type="button" role="tab"
                                        aria-controls="foto-lampiran-edit" aria-selected="false">File Lampiran</button>
                                </li>

                                {{-- DATA PEMILIK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="data-pemilik-edit-tab" data-tabs-target="#data-pemilik-edit" type="button" role="tab" aria-controls="data-pemilik-edit" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>

                                {{-- PERJANJIAN SEWA/SHBG/AJB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="perjanjian-sewa-edit-tab" data-tabs-target="#perjanjian-sewa-edit" type="button" role="tab" aria-controls="perjanjian-sewa-edit" aria-selected="false">
                                        Perjanjian Sewa/SHBG/AJB
                                    </button>
                                </li>

                                {{-- INFORMASI PBB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="informasi-pbb-edit-tab" data-tabs-target="#informasi-pbb-edit" type="button" role="tab" aria-controls="informasi-pbb-edit" aria-selected="false">
                                        Informasi PBB
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div id="default-tab-content-edit">

                            {{-- TAB GENERAL --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="general-edit" role="tabpanel" aria-labelledby="general-edit-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NAMA STORE --}}
                                        <td class="label_form" style="width: 15%">Nama Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_store_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nama store">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="4">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 200px; margin: 0 30px;">
                                        </td>

                                        {{-- TANGGAL OPENING --}}
                                        <td class="label_form" style="width: 15%">Tanggal Opening</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_opening_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KODE STORE --}}
                                        <td class="label_form" style="width: 15%">Kode Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="number" id="kode_store_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan kode store">
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                                id="keterangan_general_edit" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- INISIAL STORE --}}
                                        <td class="label_form" style="width: 15%">Inisial Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="inisial_store_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan inisial store">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA DI SERTIFIKAT --}}
                                        <td class="label_form" style="width: 15%">Nama di Sertifikat</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_di_sertifikat_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nama di sertifikat">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB ALAMAT & SPESIFIKASI --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-edit" role="tabpanel" aria-labelledby="alamat-edit-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- ALAMAT LENGKAP --}}
                                        <td class="label_form" style="width: 15%">Alamat Lengkap</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                id="alamat_lengkap_edit" style="resize: none;"></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="10">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 520px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">Luas Bangunan</td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">
                                                <input type="number" id="panjang_luas_bangunan_edit"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Panjang"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <input type="number" id="lebar_luas_bangunan_edit"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Lebar"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>

                                        {{-- LUAS TANAH --}}
                                        <td class="label_form" style="width: 15%">Luas Tanah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center">
                                                <input type="number" id="panjang_luas_tanah_edit"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Panjang"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <input type="number" id="lebar_luas_tanah_edit"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Lebar"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>

                                        {{-- RT & RW --}}
                                        <td>
                                            <div class="mb-[7px] flex">
                                                <input type="number" id="rt_edit"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="RT" maxlength="3" oninput="if(this.value.length > 3) this.value = this.value.slice(0,3);">
                                                <input type="number" id="rw_edit"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="RW" maxlength="3" oninput="if(this.value.length > 3) this.value = this.value.slice(0,3);">
                                            </div>
                                        </td>

                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">Hak Tanah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_hak_tanah_edit" id="select_hak_tanah_edit" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih hak tanah</option>
                                                <option value="Hak Milik">Hak Milik</option>
                                                <option value="Hak Guna Bangunan">Hak Guna Bangunan</option>
                                                <option value="Hak Guna Usaha">Hak Guna Usaha</option>
                                                <option value="Hak Pakai">Hak Pakai</option>
                                                <option value="Hak Pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KOTA --}}
                                        <td class="label_form" style="width: 15%">Kota</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_kota_edit" id="select_kota_edit" style="width: 100%; height: 46px !important;">
                                                @foreach ($cities as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- PBG --}}
                                        <td class="label_form" style="width: 15%">PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_pbg_edit" id="select_pbg_edit" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih pbg</option>
                                                <option value="Ada">Ada</option>
                                                <option value="Tidak Ada">Tidak Ada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">Kecamatan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_kecamatan_edit" id="select_kecamatan_edit" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN PBG --}}
                                        <td class="label_form" style="width: 15%">Keterangan PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_pbg_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan keterangan pbg">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">Kelurahan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="mb-[7px] select2-edit" name="select_kelurahan_edit" id="select_kelurahan_edit" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- SLF --}}
                                        <td class="label_form" style="width: 15%">SLF</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="slf_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan slf">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">Wilayah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah_edit" name="wilayah_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>

                                        {{-- NIB --}}
                                        <td class="label_form" style="width: 15%">NIB</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nib_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nib">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- REGIONAL --}}
                                        <td class="label_form" style="width: 15%">Regional</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="regional_edit" name="regional_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                id="keterangan_alamat_edit" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- CLUSTER --}}
                                        <td class="label_form" style="width: 15%">Cluster</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="cluster_edit" name="cluster_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">Lokasi</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_edit" name="lokasi_edit"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="foto-lampiran-edit" role="tabpanel" aria-labelledby="foto-lampiran-tab-edit">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Dropzone Upload Box -->
                                        <div id="box_upload_edit" class="flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-6 py-10">
                                            <div class="text-center">
                                                <svg id="svg_img" class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" />
                                                </svg>
                                                <div id="dropzone_box" class="mt-4 flex text-sm text-gray-600">
                                                    <label for="image_input_edit" class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                                        <span>Pilih foto</span>
                                                        <input id="image_input_edit" type="file" accept="image/*" multiple class="sr-only">
                                                    </label>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">Bisa upload banyak gambar, max 5MB tiap file</p>
                                            </div>
                                        </div>

                                        <div id="mini_box_upload_edit" class="hidden flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-2 py-4">
                                            <div id="dropzone_box" class="mt-2 flex text-sm text-gray-600">
                                                <label for="image_input_edit" class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                                    <span class="flex">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="mr-2 mt-[1px] bi bi-plus-circle" viewBox="0 0 16 16">
                                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                                                        </svg>
                                                        Tambah foto lagi
                                                    </span>
                                                    <input id="image_input_edit" type="file" accept="image/*" multiple class="sr-only">
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Preview Container -->
                                        <div id="preview_container_edit" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>
                                    </div>

                                </div>

                            </div>

                            {{-- TAB DATA PEMILIK --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-edit" role="tabpanel" aria-labelledby="data-pemilik-edit-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NIK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">NIK Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nik_pemilik_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nik pemilik">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- KONTAK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Kontak Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="kontak_pemilik_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan kontak pemilik">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Nama Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_pemilik_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nama pemilik">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB PERJANJIAN SEWA/SHBG/AJB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="perjanjian-sewa-edit" role="tabpanel" aria-labelledby="perjanjian-sewa-edit-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- TANGGAL PERJANJIAN --}}
                                        <td class="label_form" style="width: 15%">Tanggal Perjanjian</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_perjanjian_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGAL MULAI --}}
                                        <td class="label_form" style="width: 15%">Tanggal Mulai</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_mulai_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_perjanjian_sewa_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan keterangan">
                                        </td>

                                        {{-- TANGGAL BERAKHIR --}}
                                        <td class="label_form" style="width: 15%">Tanggal Berakhir</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_berakhir_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB INFORMASI PBB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="informasi-pbb-edit" role="tabpanel" aria-labelledby="informasi-pbb-edit-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NOP --}}
                                        <td class="label_form" style="width: 15%">NOP</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nop_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nop">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="tanggungan_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan tanggungan" oninput="formatNumberRupiah(this)">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- ATAS NAMA --}}
                                        <td class="label_form" style="width: 15%">Atas Nama</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="atas_nama_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan atas nama">
                                        </td>

                                        {{-- MASA TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Masa Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="masa_tanggungan_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan masa tanggungan">
                                            <input type="hidden" id="edit_id" name="edit_id">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_submit_modal_edit" type="button"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- VIEW MODAL -->
    <div id="viewModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full" data-modal-hide="viewModal"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        View Data Objek
                    </h3>
                    <button type="button" id="button_close_view_modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="viewModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- TANGGAL WAKTU --}}
                                <td class="label_form" style="width: 16%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 32%">
                                    <input type="date" id="tanggal_waktu_view" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="6">
                                    <hr class="vertical_line_two_row">
                                </td>

                                {{-- BENTUK OBJEK --}}
                                <td class="label_form" style="width: 15%">
                                    Bentuk Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_bentuk_objek_view" id="select_bentuk_objek_view" style="width: 100%; height: 46px !important;" required>
                                        <option value="">Pilih bentuk objek</option>
                                        <option value="Rumah Tinggal">Rumah Tinggal</option>
                                        <option value="Ruko">Ruko</option>
                                        <option value="Tanah Kosong">Tanah Kosong</option>
                                        <option value="Toko / Kios">Toko / Kios</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                {{-- JENIS OBJEK --}}
                                <td class="label_form" for="status">Jenis Objek</td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-view" name="select_jenis_objek_view" id="select_jenis_objek_view" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa Baru">Sewa Baru</option>
                                        <option value="Beli Baru">Beli Baru</option>
                                    </select>
                                </td>

                                {{-- OBJEK SEWA/BELI --}}
                                <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-view" name="select_objek_sewa_beli_view" id="select_objek_sewa_beli_view" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih objek sewa/beli</option>
                                        <option value="Keseluruhan">Keseluruhan</option>
                                        <option value="Sebagian">Sebagian</option>
                                    </select>
                                </td>
                            </tr>
                        </table>

                        <div class="mb-4 border-b border-gray-200">
                            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab-view"
                                data-tabs-toggle="#default-tab-content-view" role="tablist">

                                {{-- GENERAL --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="general-view-tab"
                                        data-tabs-target="#general-view" type="button" role="tab"
                                        aria-controls="general-view" aria-selected="false">General</button>
                                </li>

                                {{-- ALAMAT & SPESIFIKASI --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-view-tab"
                                        data-tabs-target="#alamat-view" type="button" role="tab"
                                        aria-controls="alamat-view" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>

                                {{-- FOTO OBJEK SEWA --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="foto-lampiran-view-tab"
                                        data-tabs-target="#foto-lampiran-view" type="button" role="tab"
                                        aria-controls="foto-lampiran-view" aria-selected="false">File Lampiran</button>
                                </li>

                                {{-- DATA PEMILIK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="data-pemilik-view-tab" data-tabs-target="#data-pemilik-view" type="button" role="tab" aria-controls="data-pemilik-view" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>

                                {{-- PERJANJIAN SEWA/SHBG/AJB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="perjanjian-sewa-view-tab" data-tabs-target="#perjanjian-sewa-view" type="button" role="tab" aria-controls="perjanjian-sewa-view" aria-selected="false">
                                        Perjanjian Sewa/SHBG/AJB
                                    </button>
                                </li>

                                {{-- INFORMASI PBB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="informasi-pbb-view-tab" data-tabs-target="#informasi-pbb-view" type="button" role="tab" aria-controls="informasi-pbb-view" aria-selected="false">
                                        Informasi PBB
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div id="default-tab-content-view">

                            {{-- TAB GENERAL --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="general-view" role="tabpanel" aria-labelledby="general-view-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NAMA STORE --}}
                                        <td class="label_form" style="width: 15%">Nama Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_store_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama store">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="4">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 200px; margin: 0 30px;">
                                        </td>

                                        {{-- TANGGAL OPENING --}}
                                        <td class="label_form" style="width: 15%">Tanggal Opening</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_opening_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KODE STORE --}}
                                        <td class="label_form" style="width: 15%">Kode Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="number" id="kode_store_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan kode store">
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                                id="keterangan_general_view" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- INISIAL STORE --}}
                                        <td class="label_form" style="width: 15%">Inisial Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="inisial_store_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan inisial store">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA DI SERTIFIKAT --}}
                                        <td class="label_form" style="width: 15%">Nama di Sertifikat</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_di_sertifikat_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama di sertifikat">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB ALAMAT & SPESIFIKASI --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-view" role="tabpanel" aria-labelledby="alamat-view-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- ALAMAT LENGKAP --}}
                                        <td class="label_form" style="width: 15%">Alamat Lengkap</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                id="alamat_lengkap_view" style="resize: none;"></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="10">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 520px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">Luas Bangunan</td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">
                                                <input type="number" id="panjang_luas_bangunan_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Panjang"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <input type="number" id="lebar_luas_bangunan_view"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Lebar"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>

                                        {{-- LUAS TANAH --}}
                                        <td class="label_form" style="width: 15%">Luas Tanah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center">
                                                <input type="number" id="panjang_luas_tanah_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Panjang"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <input type="number" id="lebar_luas_tanah_view"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Lebar"
                                                maxlength="4" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);">
                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>

                                        {{-- RT & RW --}}
                                        <td>
                                            <div class="mb-[7px] flex">
                                                <input type="number" id="rt_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="RT" maxlength="3" oninput="if(this.value.length > 3) this.value = this.value.slice(0,3);">
                                                <input type="number" id="rw_view"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="RW" maxlength="3" oninput="if(this.value.length > 3) this.value = this.value.slice(0,3);">
                                            </div>
                                        </td>

                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">Hak Tanah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-view" name="select_hak_tanah_view" id="select_hak_tanah_view" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih hak tanah</option>
                                                <option value="Hak Milik">Hak Milik</option>
                                                <option value="Hak Guna Bangunan">Hak Guna Bangunan</option>
                                                <option value="Hak Guna Usaha">Hak Guna Usaha</option>
                                                <option value="Hak Pakai">Hak Pakai</option>
                                                <option value="Hak Pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KOTA --}}
                                        <td class="label_form" style="width: 15%">Kota</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-view" name="select_kota_view" id="select_kota_view" style="width: 100%; height: 46px !important;">
                                                @foreach ($cities as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- PBG --}}
                                        <td class="label_form" style="width: 15%">PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-view" name="select_pbg_view" id="select_pbg_view" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih pbg</option>
                                                <option value="Ada">Ada</option>
                                                <option value="Tidak Ada">Tidak Ada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">Kecamatan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-view" name="select_kecamatan_view" id="select_kecamatan_view" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN PBG --}}
                                        <td class="label_form" style="width: 15%">Keterangan PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_pbg_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan keterangan pbg">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">Kelurahan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="mb-[7px] select2-view" name="select_kelurahan_view" id="select_kelurahan_view" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- SLF --}}
                                        <td class="label_form" style="width: 15%">SLF</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="slf_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan slf">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">Wilayah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah_view" name="wilayah_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>

                                        {{-- NIB --}}
                                        <td class="label_form" style="width: 15%">NIB</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nib_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nib">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- REGIONAL --}}
                                        <td class="label_form" style="width: 15%">Regional</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="regional_view" name="regional_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                id="keterangan_alamat_view" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- CLUSTER --}}
                                        <td class="label_form" style="width: 15%">Cluster</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="cluster_view" name="cluster_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">Lokasi</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_view" name="lokasi_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="foto-lampiran-view" role="tabpanel" aria-labelledby="foto-lampiran-tab-view">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Preview Container -->
                                        <div id="preview_container_view" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- TAB DATA PEMILIK --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-view" role="tabpanel" aria-labelledby="data-pemilik-view-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NIK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">NIK Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nik_pemilik_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nik pemilik">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- KONTAK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Kontak Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="kontak_pemilik_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan kontak pemilik">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Nama Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_pemilik_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pemilik">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB PERJANJIAN SEWA/SHBG/AJB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="perjanjian-sewa-view" role="tabpanel" aria-labelledby="perjanjian-sewa-view-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- TANGGAL PERJANJIAN --}}
                                        <td class="label_form" style="width: 15%">Tanggal Perjanjian</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_perjanjian_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGAL MULAI --}}
                                        <td class="label_form" style="width: 15%">Tanggal Mulai</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_mulai_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_perjanjian_sewa_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan keterangan">
                                        </td>

                                        {{-- TANGGAL BERAKHIR --}}
                                        <td class="label_form" style="width: 15%">Tanggal Berakhir</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_berakhir_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB INFORMASI PBB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="informasi-pbb-view" role="tabpanel" aria-labelledby="informasi-pbb-view-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NOP --}}
                                        <td class="label_form" style="width: 15%">NOP</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nop_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nop">
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="tanggungan_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan tanggungan">
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- ATAS NAMA --}}
                                        <td class="label_form" style="width: 15%">Atas Nama</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="atas_nama_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan atas nama">
                                        </td>

                                        {{-- MASA TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Masa Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="masa_tanggungan_view"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan masa tanggungan">
                                            <input type="hidden" id="view_id" name="view_id">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal footer -->
                <div id="footer_view_data_modal" class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_reject_modal_view" type="button" class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100" hidden>
                        Ditolak
                    </button>
                    <button id="button_approve_modal_view" type="button" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" hidden>
                        Disetujui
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

        let canApproveAndReject = @json($can_approve_reject ?? '');

        $(document).ready(function() {

            $('#check_content').attr('hidden', true);
            $('#edit_content').attr('hidden', true);
            $('#view_content').attr('hidden', true);
            $('#duplicate_content').attr('hidden', true);
            $('#loading_content').removeAttr('hidden');

            dataTable();

            function setupGlobalDropdown() {

                const dropdown = document.getElementById("globalDropdownMenu");
                let currentTrigger = null;
                let isDropdownOpen = false;

                document.addEventListener("click", function(e) {

                    const trigger = e.target.closest(".dropdown-trigger-button");


                    // Kalau klik di tombol
                    if (trigger) {

                        idObjek = trigger.getAttribute("data-id");

                        // 🚀 Langsung buka dropdown dulu
                        e.preventDefault();

                        if (trigger === currentTrigger && isDropdownOpen) {
                            dropdown.classList.add("hidden");
                            currentTrigger = null;
                            isDropdownOpen = false;
                            return;
                        }

                        const rect = trigger.getBoundingClientRect();
                        const dropdownWidth = dropdown.offsetWidth;

                        dropdown.style.position = "absolute";
                        dropdown.style.top = `${rect.bottom + window.scrollY}px`;
                        dropdown.style.left = `${rect.right - dropdownWidth + window.scrollX}px`;

                        dropdown.classList.remove("hidden");
                        currentTrigger = trigger;
                        isDropdownOpen = true;

                        // 🚀 Jalankan AJAX permission setelah dropdown tampil
                        cekPermission(idObjek);

                        return;
                    }


                    // Klik di luar dropdown
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.add("hidden");
                        currentTrigger = null;
                        isDropdownOpen = false;

                        $('#check_content').attr('hidden', true);
                        $('#edit_content').attr('hidden', true);
                        $('#view_content').attr('hidden', true);
                        $('#duplicate_content').attr('hidden', true);
                        $('#loading_content').removeAttr('hidden');
                    }

                });

                // Jika scroll, tutup dropdown
                window.addEventListener("scroll", function() {
                    dropdown.classList.add("hidden");
                    currentTrigger = null;
                    isDropdownOpen = false;

                    $('#check_content').attr('hidden', true);
                    $('#edit_content').attr('hidden', true);
                    $('#view_content').attr('hidden', true);
                    $('#duplicate_content').attr('hidden', true);
                    $('#loading_content').removeAttr('hidden');
                }, true);

            }

            $('#tableData').on('draw.dt', function () {

                setupGlobalDropdown();

            });

            setupGlobalDropdown();

        });

        async function cekPermission(idObjek) {

            // Sembunyikan semua dulu (biar gak flicker)
            $('#check_content').attr('hidden', true);
            $('#edit_content').attr('hidden', true);
            $('#view_content').attr('hidden', true);
            $('#duplicate_content').attr('hidden', true);
            $('#loading_content').removeAttr('hidden');
            $('#footer_cek_data_modal').html('');
            $('#footer_view_data_modal').html('');

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-data-objek-status') }}",
                dataType: 'json',
                data: { id: idObjek },
                success: function(response) {

                    if (response == 0) {

                        $('#footer_cek_data_modal').html(`
                            <button id="button_reject_modal_check" type="button" class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100" hidden>
                                Ditolak
                            </button>
                            <button id="button_accept_modal_check" type="button" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" hidden>
                                Data Diterima
                            </button>
                        `);

                        $('#check_content').removeAttr('hidden');
                        $('#button_accept_modal_check').removeAttr('hidden');
                        $('#button_reject_modal_check').removeAttr('hidden');

                        $('#loading_content').attr('hidden', true);

                    } else if ( response == 2 ) {

                        $('#check_content').attr('hidden', true);
                        $('#edit_content').removeAttr('hidden');
                        $('#duplicate_content').removeAttr('hidden');

                        $('#view_content').removeAttr('hidden');

                        $('#loading_content').attr('hidden', true);

                    } else if ( response == 3 ) {

                        $('#check_content').attr('hidden', true);
                        $('#edit_content').attr('hidden', true);
                        $('#duplicate_content').attr('hidden', true);

                        $('#view_content').removeAttr('hidden', true);

                        $('#loading_content').attr('hidden', true);

                    } else {

                        $('#view_content').removeAttr('hidden');
                        $('#edit_content').removeAttr('hidden');

                        $('#view_content').removeAttr('hidden');

                        if (canApproveAndReject && canApproveAndReject.length > 0) {

                            $('#footer_view_data_modal').html(`
                                <button id="button_reject_modal_view" type="button" class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100">
                                    Ditolak
                                </button>
                                <button id="button_approve_modal_view" type="button" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                    Disetujui
                                </button>
                            `);

                        }

                        $('#duplicate_content').removeAttr('hidden');
                        $('#loading_content').attr('hidden', true);

                    }
                }
            });
        }

        // ========================= DATATABLE =========================
        function dataTable() {
            if ($.fn.DataTable.isDataTable('#tableData')) {
                $('#tableData').DataTable().clear().destroy();
            }

            // Initialize foot search inputs
            $('#tableData tfoot th').each(function(i) {

                let header_name = "";
                let title = "";

                header_name = $('#tableData tfoot th').eq($(this).index()).text();
                title = header_name.toLowerCase().replace(/\s+/g, "_");

                if (i != 0 && i != 33) {
                    $(this).html(
                        `<div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="search" id="default-search" class="block w-full p-2 ps-10 font-thin text-sm text-batman-300 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" id="${title}_filter" placeholder="${header_name}" data-index="${i}"/>
                        </div>`
                    );
                }
            });

            var tableData = $("#tableData").DataTable({
                serverSide: true,
                processing: true,
                paginate: true,
                autoWidth: true,
                searchable: false,
                orderCellsTop: true,
                dom: 'lBrtip',
                bRetrieve: true,
                scrollY: "535px",
                scrollCollapse: true,
                orderCellsTop: true,
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    rightColumns: 1,
                    leftColumns: 3
                },
                fixedHeader: true,
                ajax: {
                    type: 'GET',
                    url: `{{ route('get-data-objek-list-datatable') }}`,
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false, searchable: false
                    },
                    {
                        data: 'nomor_pengajuan',
                        name: 'nomor_pengajuan'
                    },
                    {
                        data: 'nomor_objek',
                        name: 'nomor_objek'
                    },
                    {
                        data: 'status_objek',
                        name: 'status_objek',
                        render: function (data, type, row) {
                            if (data === 'Data Diterima') {
                                return `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else if (data === 'Disetujui') {
                                return `<span class="px-2 py-1 bg-green-100 text-green-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else if (data === 'Ditolak') {
                                return `<span class="px-2 py-1 bg-red-100 text-red-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else if (data === 'Objek Baru') {
                                return `<span class="px-2 py-1 bg-gray-200 text-gray-600 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else {
                                return `<span class="px-2 py-1 bg-gray-100 text-gray-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            }
                        }
                    },
                    {
                        data: 'nama_toko',
                        name: 'nama_toko'
                    },
                    {
                        data: 'nama_di_sertifikat',
                        name: 'nama_di_sertifikat'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'alamat_lengkap',
                        name: 'alamat_lengkap'
                    },
                    {
                        data: 'kecamatan',
                        name: 'kecamatan'
                    },
                    {
                        data: 'kelurahan',
                        name: 'kelurahan'
                    },
                    {
                        data: 'kota',
                        name: 'kota'
                    },
                    {
                        data: 'wilayah',
                        name: 'wilayah'
                    },
                    {
                        data: 'regional',
                        name: 'regional'
                    },
                    {
                        data: 'cluster',
                        name: 'cluster'
                    },
                    {
                        data: 'lokasi',
                        name: 'lokasi'
                    },
                    {
                        data: 'luas_tanah',
                        name: 'luas_tanah'
                    },
                    {
                        data: 'luas_bangunan',
                        name: 'luas_bangunan'
                    },
                    {
                        data: 'hak_atas_tanah',
                        name: 'hak_atas_tanah'
                    },
                    {
                        data: 'pbg',
                        name: 'pbg'
                    },
                    {
                        data: 'keterangan_pbg',
                        name: 'keterangan_pbg'
                    },
                    {
                        data: 'slf',
                        name: 'slf'
                    },
                    {
                        data: 'nib',
                        name: 'nib'
                    },
                    {
                        data: 'nama_pemilik',
                        name: 'nama_pemilik'
                    },
                    {
                        data: 'kontak_pemilik',
                        name: 'kontak_pemilik'
                    },
                    {
                        data: 'tanggal_perjanjian',
                        name: 'tanggal_perjanjian'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'nop',
                        name: 'nop'
                    },
                    {
                        data: 'atas_nama',
                        name: 'atas_nama'
                    },
                    {
                        data: 'tanggungan',
                        name: 'tanggungan'
                    },
                    {
                        data: 'masa_tanggungan',
                        name: 'masa_tanggungan'
                    },
                    {
                        data: 'tanggal_mulai',
                        name: 'tanggal_mulai'
                    },
                    {
                        data: 'tanggal_berakhir',
                        name: 'tanggal_berakhir'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                order: [[0, 'asc']],
                columnDefs: [{
                    className: "dt-center border border-batman-100",
                    targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31]
                }],
                language: {
                    loadingRecords: '&nbsp;',
                    processing: '<div class="spinner" style="z-index: 1;"></div>',
                    zeroRecords: "No data found",
                },
            });

            // Filter event handler
            $(tableData.table().container()).on('keyup', 'tfoot input', function() {
                tableData.column($(this).data('index')).search(this.value).draw();
            });

        }

        // ========================= FORMAT UANG =========================
        function formatNumberRupiah(input) {

            // Ambil hanya angka
            let value = input.value.replace(/\D/g, "");

            // Batasi maksimal 12 digit
            if (value.length > 12) {
                value = value.slice(0, 12);
            }

            // Format jadi ribuan pakai koma
            input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        }

        // ========================= LIMIT RT RW INPUT =========================
        function limitRtRwInput(inputId) {

            const input = document.getElementById(inputId);

            if (!input) return;

            input.addEventListener("input", function () {
                // Hanya boleh angka
                this.value = this.value.replace(/[^0-9]/g, "");

                // Batasi maksimal 3 digit
                if (this.value.length > 3) {
                    this.value = this.value.slice(0, 3);
                }
            });

        }

        // ========================= CLICK BUTTON CHECK =========================
        $(document).on('click', '#check_data_objek', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            $('#select_bentuk_objek_check, #select_jenis_objek_check, #select_objek_sewa_beli_check, #select_hak_tanah_check, #select_kota_check, #select_pbg_check, #select_kecamatan_check, #select_kelurahan_check')
            .select2({
                dropdownParent: $('#checkModal'),
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $('#tanggal_waktu_check, #select_bentuk_objek_check, #select_jenis_objek_check, #select_objek_sewa_beli_check, #alamat_lengkap_check, #panjang_luas_bangunan_check, #lebar_luas_bangunan_check, #panjang_luas_tanah_check, #lebar_luas_tanah_check, #rt_check, #rw_check, #select_hak_tanah_check, #select_kota_check, #select_pbg_check, #select_kecamatan_check, #keterangan_pbg_check, #select_kelurahan_check, #wilayah_check, #keterangan_alamat_check, #lokasi_check, #nik_pemilik_check, #kontak_pemilik_check, #nama_pemilik_check, #pic_check, #telephone_check').prop('disabled', true);

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-data-objek-by-id') }}",
                dataType: 'json',
                data: {
                    id: idObjek
                },
                success: function(response) {

                    $('#tanggal_waktu_check').val(response.data_objek.tanggal_pengajuan);
                    $('#select_bentuk_objek_check').val(response.data_objek.bentuk_objek_sewa).trigger('change');
                    $('#select_jenis_objek_check').val(response.data_objek.jenis_objek).trigger('change');
                    $('#select_objek_sewa_beli_check').val(response.data_objek.sewa_beli).trigger('change');

                    $('#alamat_lengkap_check').val(response.data_objek.alamat_lengkap);
                    $('#panjang_luas_bangunan_check').val(response.data_objek.panjang_bangunan);
                    $('#lebar_luas_bangunan_check').val(response.data_objek.lebar_bangunan);
                    $('#panjang_luas_tanah_check').val(response.data_objek.panjang_tanah);
                    $('#lebar_luas_tanah_check').val(response.data_objek.lebar_tanah);
                    $('#rt_check').val(response.data_objek.rt);
                    $('#rw_check').val(response.data_objek.rw);

                    onChangeSelectCityCheck('{{ route("cities") }}', response.data_objek.kota, 'select_kota_check', 'kota');
                    onChangeSelectCheck('{{ route("districts") }}', response.data_objek.kota, response.data_objek.kecamatan, 'select_kecamatan_check', 'kecamatan');
                    onChangeSelectCheck('{{ route("villages") }}', response.data_objek.kecamatan, response.data_objek.kelurahan, 'select_kelurahan_check', 'kelurahan');

                    $('#select_hak_tanah_check').val(response.data_objek.hak_atas_tanah).trigger('change');
                    $('#select_kota_check').val(response.data_objek.kota).trigger('change');
                    $('#select_pbg_check').val(response.data_objek.pbg).trigger('change');
                    $('#select_kecamatan_check').val(response.data_objek.kecamatan).trigger('change');
                    $('#keterangan_pbg_check').val(response.data_objek.keterangan_pbg);
                    $('#select_kelurahan_check').val(response.data_objek.kelurahan).trigger('change');
                    $('#wilayah_check').val(response.data_objek.wilayah);
                    $('#keterangan_alamat_check').val(response.data_objek.keterangan_alamat);
                    $('#lokasi_check').val(response.data_objek.lokasi);

                    $('#nik_pemilik_check').val(response.data_objek.nik_pemilik);
                    $('#kontak_pemilik_check').val(response.data_objek.kontak_pemilik);
                    $('#nama_pemilik_check').val(response.data_objek.nama_pemilik);

                    $('#pic_check').val(response.data_pengajuan_lokasi.PIC);
                    $('#telephone_check').val(response.data_pengajuan_lokasi.tlp_PIC);

                },
                error: function(error) {
                    console.log(error.responseJSON);
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON.message ?? 'Gagal mendapatkan list data pengajuan objek',
                        showConfirmButton: true,
                        confirmButtonColor: "#c1141b",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                },
            });

            loadAttachmentsPreviewChecking(idObjek);

            window.openFullscreenImage = openFullscreenImage;

        });

        function loadAttachmentsPreviewChecking(dataId) {

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-attachment-data-objek-by-id') }}",
                data: { 'id_objek': dataId },
                success: function(response) {

                    const previewContainerView = document.getElementById('preview_container_check');
                    previewContainerView.innerHTML = '';

                    if (!response || response.length === 0) {
                        previewContainerView.innerHTML = `<p class="text-gray-500 mt-[-20px]"><i>Tidak ada foto lampiran.</i></p>`;
                        return;
                    }

                    response.forEach((att, idx) => {
                        const previewBox = document.createElement('div');
                        previewBox.className = 'relative border rounded-lg shadow p-2 group';

                        previewBox.innerHTML = `
                            <img src="{{ asset('storage') }}/${att.path}"
                                class="w-full object-cover rounded cursor-pointer"
                                alt="Lampiran">

                            <!-- Tombol fullscreen -->
                            <button type="button" class="absolute top-1 right-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                onclick="openFullscreenImage('{{ asset('storage') }}/${att.path}')">
                                <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        `;
                        previewContainerView.appendChild(previewBox);
                    });


                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON?.message ?? 'Gagal mendapatkan data objek'
                    });
                }
            });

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
            wrapper.appendChild(img);

            document.body.appendChild(wrapper);

            // masuk fullscreen
            if (wrapper.requestFullscreen) {
                wrapper.requestFullscreen();
            } else if (wrapper.webkitRequestFullscreen) { // Safari
                wrapper.webkitRequestFullscreen();
            } else if (wrapper.msRequestFullscreen) { // IE11
                wrapper.msRequestFullscreen();
            }

            // keluar fullscreen → hapus element wrapper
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

        function onChangeSelectCityCheck(url, city_code, name, placeholder) {

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                },
                success: function (data) {
                    $('#' + name).empty();
                    $('#' + name).append('<option>Select ' + placeholder + '</option>');

                    $.each(data, function (key, value) {
                        if (value.id == city_code) {
                            $('#' + name).append('<option value="' + value.id + '" name="' + value.name + '" selected>' + value.name + '</option>');
                        } else {
                            $('#' + name).append('<option value="' + value.id + '" name="' + value.name + '">' + value.name + '</option>');
                        }
                    });
                }
            });

        };

        function onChangeSelectCheck(url, id, old_id, name, placeholder) {

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                id: id
                },
                success: function (data) {
                    $('#' + name).empty();
                    $('#' + name).append('<option>Select ' + placeholder + '</option>');
                    $.each(data, function (key, value) {
                        if (key == old_id) {
                            $('#' + name).append('<option value="' + key + '" name="' + value + '" selected>' + value + '</option>');
                        } else {
                            $('#' + name).append('<option value="' + key + '" name="' + value + '">' + value + '</option>');
                        }
                    });
                }
            });

        };

        // ========================= CLICK BUTTON ACCEPT CHECKING =========================
        $(document).on('click', '#button_accept_modal_check', function(e) {

            e.preventDefault();

             Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data Objek akan diterima.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Terima',
                cancelButtonText: 'Batal',
                position: 'top-center',
                customClass: {
                    popup: 'custom-popup-swal'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/post-accept-data-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idObjek,
                        },
                        success: function(response) {

                            return Swal.fire({
                                title: response.title,
                                text: response.message,
                                timer: 5000,
                                icon: "success",
                                timerProgressBar: true,
                                showConfirmButton: true,
                                confirmButtonColor: "#333333",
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

                            Swal.fire({
                                icon: 'error',
                                title: "Error",
                                text: error.responseJSON?.message ?? 'Gagal mengirim data Data Objek.'
                            });

                        }
                    });

                }
            });

        });

        // ========================= CLICK BUTTON REJECT CHECKING =========================
        $(document).on('click', '#button_reject_modal_check', async function(e) {

            const { value: reason, isConfirmed } = await Swal.fire({
                title: "Alasan Ditolak",
                inputLabel: "Masukkan alasan mengapa Data Objek ini ditolak!",
                input: "textarea",
                showCancelButton: true,
                cancelButtonText: "Kembali",
                confirmButtonText: "Submit",
                confirmButtonColor: "#d33",
            });

            if (isConfirmed) {
                if (reason) {

                    ajaxReject(reason);

                } else {
                    Swal.fire({
                        title: 'Alasan Wajib Diisi',
                        text: 'Untuk melanjutkan proses Penolakan, alasan wajib diisi!',
                        timer: 5000,
                        icon: "warning",
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonColor: "#333333",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                }
            }

        });

        const imageInputEdit = document.getElementById('image_input_edit');
        const previewContainerEdit = document.getElementById('preview_container_edit');
        const MAX_SIZE_EDIT = 5 * 1024 * 1024; // 5MB

        let selectedFilesEdit = [];
        let existingFilesEdit = [];
        let deletedFilesEdit = [];
        let finalFilesEdit = [];

        let idBan = null;

        // ========================= CLICK BUTTON EDIT =========================
        $(document).on('click', '#edit_data_objek', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            $('#select_bentuk_objek_edit, #select_jenis_objek_edit, #select_objek_sewa_beli_edit, #select_hak_tanah_edit, #select_kota_edit, #select_pbg_edit, #select_kecamatan_edit, #select_kelurahan_edit')
            .select2({
                dropdownParent: $('#editModal'),
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $('#select_kecamatan_edit, #select_kelurahan_edit').prop('disabled', true);

            limitRtRwInput("rt_edit");
            limitRtRwInput("rw_edit");

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-data-objek-by-id') }}",
                dataType: 'json',
                data: {
                    id: idObjek
                },
                success: function(response) {

                    $('#tanggal_waktu_edit').val(response.data_objek.tanggal_pengajuan);
                    $('#select_bentuk_objek_edit').val(response.data_objek.bentuk_objek_sewa).trigger('change');
                    $('#select_jenis_objek_edit').val(response.data_objek.jenis_objek).trigger('change');
                    $('#select_objek_sewa_beli_edit').val(response.data_objek.sewa_beli).trigger('change');

                    $('#nama_store_edit').val(response.data_objek.nama_store);
                    $('#nama_di_sertifikat_edit').val(response.data_objek.nama_sertifikat);
                    $('#kode_store_edit').val(response.data_objek.kode_store);
                    $('#keterangan_general_edit').val(response.data_objek.keterangan_general);
                    $('#inisial_store_edit').val(response.data_objek.init_store);
                    $('#tanggal_opening_edit').val(response.data_objek.tanggal_opening);

                    $('#alamat_lengkap_edit').val(response.data_objek.alamat_lengkap);
                    $('#panjang_luas_bangunan_edit').val(response.data_objek.panjang_bangunan);
                    $('#lebar_luas_bangunan_edit').val(response.data_objek.lebar_bangunan);
                    $('#panjang_luas_tanah_edit').val(response.data_objek.panjang_tanah);
                    $('#lebar_luas_tanah_edit').val(response.data_objek.lebar_tanah);
                    $('#rt_edit').val(response.data_objek.rt);
                    $('#rw_edit').val(response.data_objek.rw);

                    onChangeSelectCityEdit('{{ route("cities") }}', response.data_objek.kota, 'select_kota_edit', 'kota');
                    onChangeSelectEdit('{{ route("districts") }}', response.data_objek.kota, response.data_objek.kecamatan, 'select_kecamatan_edit', 'kecamatan');
                    onChangeSelectEdit('{{ route("villages") }}', response.data_objek.kecamatan, response.data_objek.kelurahan, 'select_kelurahan_edit', 'kelurahan');

                    $('#select_hak_tanah_edit').val(response.data_objek.hak_atas_tanah).trigger('change');
                    // $('#select_kota_edit').val(response.data_objek.kota).trigger('change');
                    // $('#select_kecamatan_edit').val(response.data_objek.kecamatan).trigger('change');
                    // $('#select_kelurahan_edit').val(response.data_objek.kelurahan).trigger('change');
                    $('#select_pbg_edit').val(response.data_objek.pbg).trigger('change');
                    $('#keterangan_pbg_edit').val(response.data_objek.keterangan_pbg);
                    $('#slf_edit').val(response.data_objek.slf);
                    $('#wilayah_edit').val(response.data_objek.wilayah);
                    $('#nib_edit').val(response.data_objek.nib);
                    $('#regional_edit').val(response.data_objek.regional);
                    $('#keterangan_alamat_edit').val(response.data_objek.keterangan_alamat);
                    $('#cluster_edit').val(response.data_objek.cluster);
                    $('#lokasi_edit').val(response.data_objek.lokasi);

                    $('#nik_pemilik_edit').val(response.data_objek.nik_pemilik);
                    $('#kontak_pemilik_edit').val(response.data_objek.kontak_pemilik);
                    $('#nama_pemilik_edit').val(response.data_objek.nama_pemilik);

                    $('#tanggal_perjanjian_edit').val(response.data_objek.tgl_perjanjian_sewa);
                    $('#tanggal_mulai_edit').val(response.data_objek.tgl_awal_sewa);
                    $('#keterangan_perjanjian_sewa_edit').val(response.data_objek.ket_perjanjian_sewa);
                    $('#tanggal_berakhir_edit').val(response.data_objek.tgl_akhir_sewa);

                    $('#nop_edit').val(response.data_objek.nop);
                    $('#tanggungan_edit').val(formatNumberRupiahEdit(response.data_objek.tanggungan_pbb));
                    $('#atas_nama_edit').val(response.data_objek.atas_nama_pbb);
                    $('#masa_tanggungan_edit').val(response.data_objek.masa_tanggungan_pbb);

                    $("#select_kecamatan_edit").attr('disabled', false);
                    $("#select_kelurahan_edit").attr('disabled', false);

                },
                error: function(error) {
                    console.log(error.responseJSON);
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON.message ?? 'Gagal mendapatkan list data pengajuan objek',
                        showConfirmButton: true,
                        confirmButtonColor: "#c1141b",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                },
            });

            selectedFilesEdit = [];
            existingFilesEdit = [];
            deletedFilesEdit = [];
            finalFilesEdit = [];

            loadExistingAttachmentsEdit(idObjek);

            // supaya bisa dipanggil inline
            window.openFullscreenImage = openFullscreenImage;

            // supaya bisa dipanggil inline onclick (edit image)
            window.markDeleteExisting = markDeleteExisting;
            window.removeImageEdit = removeImageEdit;

        });

        // ========================= FORMAT UANG =========================
        function formatNumberRupiahEdit(value) {

            if (value === null || value === undefined) return "";
            value = value.toString().replace(/\D/g, "");
            return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        }

        function onChangeSelect(url, id, name, placeholder) {

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                id: id
                },
                success: function (data) {
                    $('#' + name).empty();
                    $('#' + name).append('<option>Select ' + placeholder + '</option>');
                    $.each(data, function (key, value) {
                        $('#' + name).append('<option value="' + key + '" name="' + value + '">' + value + '</option>');
                    });
                }
            });

        };

        function onChangeSelectCityEdit(url, city_code, name, placeholder) {

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                },
                success: function (data) {
                    $('#' + name).empty();
                    $('#' + name).append('<option>Select ' + placeholder + '</option>');
                    $.each(data, function (key, value) {

                        if (value.id == city_code) {
                            $('#' + name).append('<option value="' + value.id + '" name="' + value.name + '" selected>' + value.name + '</option>');
                        } else {
                            $('#' + name).append('<option value="' + value.id + '" name="' + value.name + '">' + value.name + '</option>');
                        }

                    });
                }
            });

        };

        function onChangeSelectEdit(url, id, old_id, name, placeholder) {

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                id: id
                },
                success: function (data) {
                    $('#' + name).empty();
                    $('#' + name).append('<option>Select ' + placeholder + '</option>');
                    $.each(data, function (key, value) {

                        if (key == old_id) {
                            $('#' + name).append('<option value="' + key + '" name="' + value + '" selected>' + value + '</option>');
                        } else {
                            $('#' + name).append('<option value="' + key + '" name="' + value + '">' + value + '</option>');
                        }

                    });
                }
            });

        };

        $(document).on('change', '#select_kota_edit', function() {

            $("#select_kecamatan_edit").attr('disabled', false);
            $("#select_kecamatan_edit").html('<option value="">Select kecamatan</option>');

            $("#select_kelurahan_edit").attr('disabled', true);
            $("#select_kelurahan_edit").html('<option value="">Select kelurahan</option>');

            var id_city = $(this).val();
            if (id_city !== null && id_city !== '') {

                var selectedCity = document.getElementById('select_kota_edit');
                var optionCity = selectedCity.options[selectedCity.selectedIndex];
                // tampungCityNew = optionCity.getAttribute('name');

                onChangeSelect('{{ route("districts") }}', id_city, 'select_kecamatan_edit', 'kecamatan');

            }

        });

        $(document).on('change', '#select_kecamatan_edit', function(event) {

            $("#select_kelurahan_edit").attr('disabled', false);

            var id_district = $(this).val();
            if (id_district !== null && id_district !== '') {

                var selectedDistrict = document.getElementById('select_kecamatan_edit');
                var optionDistrict = selectedDistrict.options[selectedDistrict.selectedIndex];
                // tampungDistrictNew = optionDistrict.getAttribute('name');

                onChangeSelect('{{ route("villages") }}', id_district, 'select_kelurahan_edit', 'kelurahan');

            }

        });

        $(document).on('change', '#select_kelurahan_edit', function(event) {

            var selectedSubDistrict = document.getElementById('select_kelurahan_edit');
            var optionSubDistrict = selectedSubDistrict.options[selectedSubDistrict.selectedIndex];
            // tampungSubDistrictNew = optionSubDistrict.getAttribute('name');

        });

        function loadExistingAttachmentsEdit(dataId) {
            $.ajax({
                type: 'GET',
                url: "{{ url('/get-attachment-data-objek-by-id') }}",
                data: { 'id_objek': dataId },
                success: function(response) {
                    existingFilesEdit = response;
                    renderPreviewEdit();
                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON?.message ?? 'Gagal mendapatkan data objek'
                    });
                }
            });
        }

        // --- Input file baru
        imageInputEdit.addEventListener('change', function () {
            const newFiles = Array.from(this.files);

            const validFiles = newFiles.filter(file => {
                if (file.size > MAX_SIZE_EDIT) {
                    alert(`File "${file.name}" terlalu besar (max 5MB).`);
                    return false;
                }
                return true;
            });

            selectedFilesEdit = selectedFilesEdit.concat(validFiles);
            renderPreviewEdit();
            this.value = "";
        });

        // --- Render semua preview (lama + baru, kecuali yang dihapus)
        function renderPreviewEdit() {
            previewContainerEdit.innerHTML = '';

            // reset array final
            finalFilesEdit = [];

            // render file lama (kecuali yg dihapus)
            existingFilesEdit.forEach(att => {
                if (!deletedFilesEdit.includes(att.id)) {
                    const previewBox = document.createElement('div');
                    previewBox.className = 'relative border rounded-lg shadow p-2';
                    previewBox.innerHTML = `
                        <div class="group relative">
                            <img src="{{ asset('storage') }}/${att.path}" class="w-full object-cover rounded" />

                            <!-- Tombol Fullscreen -->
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

                            <!-- Tombol Hapus -->
                            <button type="button"
                                class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                onclick="markDeleteExisting(${att.id})">
                                Hapus
                            </button>
                        </div>
                    `;
                    previewContainerEdit.appendChild(previewBox);

                    // masukkan ke final array (file lama yang masih ada)
                    finalFilesEdit.push({ type: "old", id: att.id, path: att.path });
                }
            });

            // render file baru
            selectedFilesEdit.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const previewBox = document.createElement('div');
                    previewBox.className = 'relative border rounded-lg shadow p-2';
                    previewBox.innerHTML = `
                        <div class="group relative">
                            <img src="${e.target.result}" class="w-full object-cover rounded" />

                            <!-- Tombol Fullscreen -->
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

                            <!-- Tombol Hapus -->
                            <button type="button"
                                class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                onclick="removeImageEdit(${index})">
                                Hapus
                            </button>
                        </div>
                    `;
                    previewContainerEdit.appendChild(previewBox);
                };
                reader.readAsDataURL(file);

                // masukkan ke final array (file baru)
                finalFilesEdit.push({ type: "new", file: file });
            });

            if (existingFilesEdit.length + selectedFilesEdit.length - deletedFilesEdit.length > 0) {
                $("#box_upload_edit").addClass("hidden");
                $("#mini_box_upload_edit").removeClass("hidden");
            }

        }

        // Hapus file baru (sebelum simpan)
        function removeImageEdit(index) {
            selectedFilesEdit.splice(index, 1);
            renderPreviewEdit();
        }

        // Tandai file lama untuk dihapus
        function markDeleteExisting(id) {
            if (!deletedFilesEdit.includes(id)) {
                deletedFilesEdit.push(id);
            }
            renderPreviewEdit();
        }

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

        // ========================= CLICK SUBMIT EDIT MODAL =========================
        $(document).on('click', '#button_submit_modal_edit', function() {

            let isValid = true;
            event.preventDefault();

            if (!validasiRequiredInput("tanggal_waktu_edit")) isValid = false;
            console.log("hai");

            if (!validasiRequiredSelect2("select_jenis_objek_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_bentuk_objek_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_objek_sewa_beli_edit")) isValid = false;

            if (!validasiRequiredInput("nama_store_edit")) isValid = false;
            if (!validasiRequiredInput("nama_di_sertifikat_edit")) isValid = false;
            if (!validasiRequiredInput("kode_store_edit")) isValid = false;
            if (!validasiRequiredInput("inisial_store_edit")) isValid = false;
            if (!validasiRequiredInput("tanggal_opening_edit")) isValid = false;

            if (!validasiRequiredInput("alamat_lengkap_edit")) isValid = false;
            if (!validasiRequiredInput("panjang_luas_bangunan_edit")) isValid = false;
            if (!validasiRequiredInput("lebar_luas_bangunan_edit")) isValid = false;
            if (!validasiRequiredInput("panjang_luas_tanah_edit")) isValid = false;
            if (!validasiRequiredInput("lebar_luas_tanah_edit")) isValid = false;
            if (!validasiRequiredInput("rt_edit")) isValid = false;
            if (!validasiRequiredInput("rw_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kota_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kecamatan_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kelurahan_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_hak_tanah_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_pbg_edit")) isValid = false;
            if (!validasiRequiredInput("slf_edit")) isValid = false;
            if (!validasiRequiredInput("wilayah_edit")) isValid = false;
            if (!validasiRequiredInput("nib_edit")) isValid = false;
            if (!validasiRequiredInput("regional_edit")) isValid = false;
            if (!validasiRequiredInput("cluster_edit")) isValid = false;
            if (!validasiRequiredInput("lokasi_edit")) isValid = false;

            if (!validasiRequiredInput("nik_pemilik_edit")) isValid = false;
            if (!validasiRequiredInput("kontak_pemilik_edit")) isValid = false;
            if (!validasiRequiredInput("nama_pemilik_edit")) isValid = false;

            if (!validasiRequiredInput("tanggal_perjanjian_edit")) isValid = false;
            if (!validasiRequiredInput("tanggal_mulai_edit")) isValid = false;

            if (!validasiRequiredInput("nop_edit")) isValid = false;
            if (!validasiRequiredInput("tanggungan_edit")) isValid = false;
            if (!validasiRequiredInput("atas_nama_edit")) isValid = false;
            if (!validasiRequiredInput("masa_tanggungan_edit")) isValid = false;

            if ( isValid ) {

                var tgl_waktu = $('#tanggal_waktu_edit').val();
                var bentuk_objek = $('#select_bentuk_objek_edit').val();
                var jenis_objek = $('#select_jenis_objek_edit').val();
                var objek_sewa_beli = $('#select_objek_sewa_beli_edit').val();

                var nama_store = $('#nama_store_edit').val();
                var nama_di_sertifikat = $('#nama_di_sertifikat_edit').val();
                var kode_store = $('#kode_store_edit').val();
                var keterangan_general = $('#keterangan_general_edit').val();
                var inisial_store = $('#inisial_store_edit').val();
                var tanggal_opening = $('#tanggal_opening_edit').val();

                var alamat_lengkap = $('#alamat_lengkap_edit').val();
                var panjang_lb = $('#panjang_luas_bangunan_edit').val().toString().replace(/,/g, '');
                var lebar_lb = $('#lebar_luas_bangunan_edit').val().toString().replace(/,/g, '');
                var panjang_lt = $('#panjang_luas_tanah_edit').val().toString().replace(/,/g, '');
                var lebar_lt = $('#lebar_luas_tanah_edit').val().toString().replace(/,/g, '');
                var RT = $('#rt_edit').val();
                var RW = $('#rw_edit').val();
                var kota = $('#select_kota_edit').val();
                var kecamatan = $('#select_kecamatan_edit').val();
                var kelurahan = $('#select_kelurahan_edit').val();
                var hak_tanah = $('#select_hak_tanah_edit').val();
                var pbg = $('#select_pbg_edit').val();
                var keterangan_pbg = $('#keterangan_pbg_edit').val();
                var slf = $('#slf_edit').val();
                var wilayah = $('#wilayah_edit').val();
                var nib = $('#nib_edit').val();
                var regional = $('#regional_edit').val();
                var keterangan_alamat = $('#keterangan_alamat_edit').val();
                var cluster = $('#cluster_edit').val();
                var lokasi = $('#lokasi_edit').val();

                var nik_pemilik = $('#nik_pemilik_edit').val();
                var kontak_pemilik = $('#kontak_pemilik_edit').val();
                var nama_pemilik = $('#nama_pemilik_edit').val();

                var tanggal_perjanjian = $('#tanggal_perjanjian_edit').val();
                var tanggal_mulai = $('#tanggal_mulai_edit').val();
                var keterangan_perjanjian_sewa = $('#keterangan_perjanjian_sewa_edit').val();
                var tanggal_berakhir = $('#tanggal_berakhir_edit').val();

                var nop = $('#nop_edit').val();
                var tanggungan = $('#tanggungan_edit').val();
                var atas_nama = $('#atas_nama_edit').val();
                var masa_tanggungan = $('#masa_tanggungan_edit').val();

                const formData = new FormData();
                const files = selectedFilesEdit;

                const fields = {
                    id: idObjek,
                    tgl_waktu: tgl_waktu,
                    bentuk_objek: bentuk_objek,
                    jenis_objek: jenis_objek,
                    objek_sewa_beli: objek_sewa_beli,
                    nama_store: nama_store,
                    nama_di_sertifikat: nama_di_sertifikat,
                    kode_store: kode_store,
                    keterangan_general: keterangan_general,
                    inisial_store: inisial_store,
                    tanggal_opening: tanggal_opening,
                    alamat_lengkap: alamat_lengkap,
                    panjang_lb: panjang_lb,
                    lebar_lb: lebar_lb,
                    panjang_lt: panjang_lt,
                    lebar_lt: lebar_lt,
                    RT: RT,
                    RW: RW,
                    kota: kota,
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    hak_tanah: hak_tanah,
                    pbg: pbg,
                    keterangan_pbg: keterangan_pbg,
                    slf: slf,
                    wilayah: wilayah,
                    nib: nib,
                    regional: regional,
                    keterangan_alamat: keterangan_alamat,
                    cluster: cluster,
                    lokasi: lokasi,
                    nik_pemilik: nik_pemilik,
                    kontak_pemilik: kontak_pemilik,
                    nama_pemilik: nama_pemilik,
                    tanggal_perjanjian: tanggal_perjanjian,
                    tanggal_mulai: tanggal_mulai,
                    keterangan_perjanjian_sewa: keterangan_perjanjian_sewa,
                    tanggal_berakhir: tanggal_berakhir,
                    nop: nop,
                    tanggungan: tanggungan,
                    atas_nama: atas_nama,
                    masa_tanggungan: masa_tanggungan
                };

                for (const [key, value] of Object.entries(fields)) {
                    formData.append(key, value);
                }

                // Add files if any
                const keepOldIds = finalFilesEdit.filter(f => f.type === "old").map(f => f.id);
                formData.append("keep_old_ids", JSON.stringify(keepOldIds));

                // Ambil file baru
                finalFilesEdit.filter(f => f.type === "new").forEach((f, i) => {
                    formData.append("new_files[]", f.file);
                });

                $.ajax({
                    type: 'POST',
                    url: "{{ url('/post-edit-data-objek') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {

                        Swal.fire({
                            title: 'Sedang diproses...',
                            text: 'Mohon tunggu, data objek sedang disimpan.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                    },
                    success: function(response) {

                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            timer: 5000,
                            icon: "success",
                            timerProgressBar: true,
                            showConfirmButton: true,
                            confirmButtonColor: "#333333",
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

                        // hideLoading();
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON?.message ?? 'Gagal mengirim data Data Objek.'
                        });

                    }
                });

            }

        });

        // ========================= CLICK BUTTON VIEW =========================
        $(document).on('click', '#view_data_objek', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            $('#select_bentuk_objek_view, #select_jenis_objek_view, #select_objek_sewa_beli_view, #select_hak_tanah_view, #select_kota_view, #select_pbg_view, #select_kecamatan_view, #select_kelurahan_view')
            .select2({
                dropdownParent: $('#viewModal'),
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $('#viewModal').find('input, select, textarea').prop('disabled', true);

            limitRtRwInput("rt_view");
            limitRtRwInput("rw_view");

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-data-objek-by-id') }}",
                dataType: 'json',
                data: {
                    id: idObjek
                },
                success: function(response) {

                    $('#tanggal_waktu_view').val(response.data_objek.tanggal_pengajuan);
                    $('#select_bentuk_objek_view').val(response.data_objek.bentuk_objek_sewa).trigger('change');
                    $('#select_jenis_objek_view').val(response.data_objek.jenis_objek).trigger('change');
                    $('#select_objek_sewa_beli_view').val(response.data_objek.sewa_beli).trigger('change');

                    $('#nama_store_view').val(response.data_objek.nama_store);
                    $('#nama_di_sertifikat_view').val(response.data_objek.nama_sertifikat);
                    $('#kode_store_view').val(response.data_objek.kode_store);
                    $('#keterangan_general_view').val(response.data_objek.keterangan_general);
                    $('#inisial_store_view').val(response.data_objek.init_store);
                    $('#tanggal_opening_view').val(response.data_objek.tanggal_opening);

                    $('#alamat_lengkap_view').val(response.data_objek.alamat_lengkap);
                    $('#panjang_luas_bangunan_view').val(response.data_objek.panjang_bangunan);
                    $('#lebar_luas_bangunan_view').val(response.data_objek.lebar_bangunan);
                    $('#panjang_luas_tanah_view').val(response.data_objek.panjang_tanah);
                    $('#lebar_luas_tanah_view').val(response.data_objek.lebar_tanah);
                    $('#rt_view').val(response.data_objek.rt);
                    $('#rw_view').val(response.data_objek.rw);

                    onChangeSelectCityEdit('{{ route("cities") }}', response.data_objek.kota, 'select_kota_view', 'kota');
                    onChangeSelectEdit('{{ route("districts") }}', response.data_objek.kota, response.data_objek.kecamatan, 'select_kecamatan_view', 'kecamatan');
                    onChangeSelectEdit('{{ route("villages") }}', response.data_objek.kecamatan, response.data_objek.kelurahan, 'select_kelurahan_view', 'kelurahan');

                    $('#select_hak_tanah_view').val(response.data_objek.hak_atas_tanah).trigger('change');
                    $('#select_pbg_view').val(response.data_objek.pbg).trigger('change');
                    $('#keterangan_pbg_view').val(response.data_objek.keterangan_pbg);
                    $('#slf_view').val(response.data_objek.slf);
                    $('#wilayah_view').val(response.data_objek.wilayah);
                    $('#nib_view').val(response.data_objek.nib);
                    $('#regional_view').val(response.data_objek.regional);
                    $('#keterangan_alamat_view').val(response.data_objek.keterangan_alamat);
                    $('#cluster_view').val(response.data_objek.cluster);
                    $('#lokasi_view').val(response.data_objek.lokasi);

                    $('#nik_pemilik_view').val(response.data_objek.nik_pemilik);
                    $('#kontak_pemilik_view').val(response.data_objek.kontak_pemilik);
                    $('#nama_pemilik_view').val(response.data_objek.nama_pemilik);

                    $('#tanggal_perjanjian_view').val(response.data_objek.tgl_perjanjian_sewa);
                    $('#tanggal_mulai_view').val(response.data_objek.tgl_awal_sewa);
                    $('#keterangan_perjanjian_sewa_view').val(response.data_objek.ket_perjanjian_sewa);
                    $('#tanggal_berakhir_view').val(response.data_objek.tgl_akhir_sewa);

                    $('#nop_view').val(response.data_objek.nop);
                    $('#tanggungan_view').val(formatNumberRupiahEdit(response.data_objek.tanggungan_pbb));
                    $('#atas_nama_view').val(response.data_objek.atas_nama_pbb);
                    $('#masa_tanggungan_view').val(response.data_objek.masa_tanggungan_pbb);

                },
                error: function(error) {
                    console.log(error.responseJSON);
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON.message ?? 'Gagal mendapatkan list data pengajuan objek',
                        showConfirmButton: true,
                        confirmButtonColor: "#c1141b",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                },
            });

            loadAttachmentsPreviewView(idObjek);

            window.openFullscreenImage = openFullscreenImage;

        });

        function loadAttachmentsPreviewView(dataId) {

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-attachment-data-objek-by-id') }}",
                data: { 'id_objek': dataId },
                success: function(response) {

                    const previewContainerView = document.getElementById('preview_container_view');
                    previewContainerView.innerHTML = '';

                    if (!response || response.length === 0) {
                        previewContainerView.innerHTML = `<p class="text-gray-500 mt-[-20px]"><i>Tidak ada foto lampiran.</i></p>`;
                        return;
                    }

                    response.forEach((att, idx) => {
                        const previewBox = document.createElement('div');
                        previewBox.className = 'relative border rounded-lg shadow p-2 group';

                        previewBox.innerHTML = `
                            <img src="{{ asset('storage') }}/${att.path}"
                                class="w-full object-cover rounded cursor-pointer"
                                alt="Lampiran">

                            <!-- Tombol fullscreen -->
                            <button type="button" class="absolute top-1 right-1 bg-black/60 text-white text-xs px-2 py-2 rounded hidden group-hover:block"
                                onclick="openFullscreenImage('{{ asset('storage') }}/${att.path}')">
                                <svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 9V6.5C2 4.01 4.01 2 6.5 2H9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 2H16.5C18.99 2 21 4.01 21 6.5V9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 15V16.5C21 18.99 18.99 21 16.5 21H15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 21H6.5C4.01 21 2 18.99 2 16.5V14" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        `;
                        previewContainerView.appendChild(previewBox);
                    });


                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON?.message ?? 'Gagal mendapatkan data objek'
                    });
                }
            });

        }

        $(document).on('click', '#button_approve_modal_view', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data Objek akan disetujui.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui',
                cancelButtonText: 'Batal',
                position: 'top-center',
                customClass: {
                    popup: 'custom-popup-swal'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/post-approve-data-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idObjek,
                        },
                        success: function(response) {

                            return Swal.fire({
                                title: response.title,
                                text: response.message,
                                timer: 5000,
                                icon: "success",
                                timerProgressBar: true,
                                showConfirmButton: true,
                                confirmButtonColor: "#333333",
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

                            Swal.fire({
                                icon: 'error',
                                title: "Error",
                                text: error.responseJSON?.message ?? 'Gagal mengirim data Data Objek.'
                            });

                        }
                    });

                }
            });

        });

        $(document).on('click', '#button_reject_modal_view', async function(e) {

            const { value: reason, isConfirmed } = await Swal.fire({
                title: "Alasan Ditolak",
                inputLabel: "Masukkan alasan mengapa Data Objek ini ditolak!",
                input: "textarea",
                showCancelButton: true,
                cancelButtonText: "Kembali",
                confirmButtonText: "Submit",
                confirmButtonColor: "#d33",
            });

            if (isConfirmed) {
                if (reason) {

                    ajaxReject(reason);

                } else {
                    Swal.fire({
                        title: 'Alasan Wajib Diisi',
                        text: 'Untuk melanjutkan proses Penolakan, alasan wajib diisi!',
                        timer: 5000,
                        icon: "warning",
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonColor: "#333333",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                }
            }

        });

        function ajaxReject(reason) {

            $.ajax({
                type: 'POST',
                url: "{{ url('/post-reject-data-objek') }}",
                dataType: 'json',
                data: {
                    id: idObjek,
                    reason: reason,
                },
                success: function(response) {
                    Swal.fire({
                        title: response.title,
                        text: response.message,
                        timer: 5000,
                        icon: "success",
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonColor: "#333333",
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
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON?.message ?? 'Gagal mengirim data Data Objek.'
                    });
                }
            });

        }

        $(document).on('click', '#button_duplicate', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data Objek akan diduplikat.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Duplikat',
                cancelButtonText: 'Batal',
                position: 'top-center',
                customClass: {
                    popup: 'custom-popup-swal'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/post-duplicate-data-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idObjek,
                        },
                        success: function(response) {

                            return Swal.fire({
                                title: response.title,
                                text: response.message,
                                timer: 5000,
                                icon: "success",
                                timerProgressBar: true,
                                showConfirmButton: true,
                                confirmButtonColor: "#333333",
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

                            Swal.fire({
                                icon: 'error',
                                title: "Error",
                                text: error.responseJSON?.message ?? 'Gagal mengirim data Data Objek.'
                            });

                        }
                    });

                }
            });

        });

    </script>

</x-app-layout>
