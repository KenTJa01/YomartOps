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

        #approveModal {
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
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Nama Toko</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Nama di Sertifikat</th>
                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Status</th>

                            <th colspan="15" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Alamat & Spesifikasi</th>
                            <th colspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Data Master Pemilik</th>
                            <th colspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Perjanjian Sewa / SHBG / AJB</th>
                            <th colspan="4" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Informasi PBB</th>
                            <th colspan="3" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0">Masa Berlaku Sewa</th>

                            <th rowspan="2" scope="col" class="header_01 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Status Objek</th>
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
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">SLH</th>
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
                            <th class="header_02 px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Lama Sewa (Tahun)</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="bottom_left_tableData"></th>
                            <th>No. Pengajuan</th>
                            <th>No. Objek</th>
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
                            <th>SLH</th>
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
                            <th>Lama Sewa (Tahun)</th>
                            <th>Status Objek</th>
                            <th class="bottom_right_tableData"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>

    </div>

    <!-- APPROVE MODAL -->
    <div id="approveModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-50 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full" data-modal-hide="approveModal"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        View Data Objek
                    </h3>
                    <button type="button" id="button_close_approve_modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="approveModal">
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
                                    <input type="date" id="tanggal_waktu_approve" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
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
                                    <select class="select2-edit" name="select_bentuk_objek_approve" id="select_bentuk_objek_approve" style="width: 100%; height: 46px !important;" disabled>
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
                                    <select class="select2-edit" name="select_jenis_objek_approve" id="select_jenis_objek_approve" style="width: 100%; height: 46px !important;" disabled>
                                        <option value="">Pilih jenis objek</option>
                                        <option value="sewa_baru">Sewa Baru</option>
                                        <option value="beli_baru">Beli Baru</option>
                                    </select>
                                </td>

                                {{-- OBJEK SEWA/BELI --}}
                                <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-edit" name="select_objek_sewa_beli_approve" id="select_objek_sewa_beli_approve" style="width: 100%; height: 46px !important;" disabled>
                                        <option value="">Pilih objek sewa/beli</option>
                                        <option value="keseluruhan">Keseluruhan</option>
                                        <option value="sebagian">Sebagian</option>
                                    </select>
                                </td>
                            </tr>
                        </table>


                        <div class="mb-4 border-b border-gray-200">

                            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab"
                                data-tabs-toggle="#default-tab-content" role="tablist">

                                {{-- GENERAL --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="general-approve-tab"
                                        data-tabs-target="#general-approve" type="button" role="tab"
                                        aria-controls="general-approve" aria-selected="false">General</button>
                                </li>

                                {{-- ALAMAT & SPESIFIKASI --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-approve-tab"
                                        data-tabs-target="#alamat-approve" type="button" role="tab"
                                        aria-controls="alamat-approve" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>

                                {{-- FOTO OBJEK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 border-blue-500 text-blue-600 rounded-t-lg"
                                            id="approve-foto-lampiran-tab" data-tabs-target="#approve-foto-lampiran" type="button" role="tab"
                                            aria-controls="approve-foto-lampiran" aria-selected="false">Foto Objek Sewa</button>
                                </li>

                                {{-- DATA PEMILIK --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="data-pemilik-approve-tab" data-tabs-target="#data-pemilik-approve" type="button" role="tab" aria-controls="data-pemilik-approve" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>

                                {{-- PERJANJIAN SEWA/SHBG/AJB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="perjanjian-sewa-approve-tab" data-tabs-target="#perjanjian-sewa-approve" type="button" role="tab" aria-controls="perjanjian-sewa-approve" aria-selected="false">
                                        Perjanjian Sewa/SHBG/AJB
                                    </button>
                                </li>

                                {{-- INFORMASI PBB --}}
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="informasi-pbb-approve-tab" data-tabs-target="#informasi-pbb-approve" type="button" role="tab" aria-controls="informasi-pbb-approve" aria-selected="false">
                                        Informasi PBB
                                    </button>
                                </li>

                                {{-- MASA BERLAKU SEWA --}}
                                {{-- <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="masa-berlaku-approve-tab" data-tabs-target="#masa-berlaku-approve" type="button" role="tab" aria-controls="masa-berlaku-approve" aria-selected="false">
                                        Masa Berlaku Sewa
                                    </button>
                                </li> --}}
                            </ul>

                        </div>

                        <div id="default-tab-content">

                            {{-- TAB GENERAL --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="general-approve" role="tabpanel" aria-labelledby="general-approve-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NAMA STORE --}}
                                        <td class="label_form" style="width: 15%">Nama Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nama_store_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama store" disabled>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="4">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 205px; margin: 0 30px;">
                                        </td>

                                        {{-- NAMA DI SERTIFIKAT --}}
                                        <td class="label_form" style="width: 15%">Nama di Sertifikat</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nama_di_sertifikat_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama di sertifikat" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KODE STORE --}}
                                        <td class="label_form" style="width: 15%">Kode Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="kode_store_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan kode store" disabled>
                                        </td>

                                        {{-- FOTO OBJEK
                                        <td class="label_form" style="width: 15%">Lampiran</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >

                                            <label for="upload_lampiran" class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                                Pilih lampiran
                                            </label>
                                            <input id="upload_lampiran" type="file" accept="" multiple class="hidden">

                                            <!-- Keterangan jumlah / nama file -->
                                            <div id="file-info-lampiran" class="mt-2 text-sm text-gray-700 bg-white !border-batman-400"></div>

                                            <script>
                                            const inputLampiran = document.getElementById('upload_lampiran');
                                            const fileInfoLampiran = document.getElementById('file-info-lampiran');

                                            inputLampiran.addEventListener('change', function () {
                                                const total = this.files.length;

                                                if (total === 1) {
                                                fileInfoLampiran.textContent = this.files[0].name;
                                                } else if (total > 1) {
                                                fileInfoLampiran.textContent = `${total} lampiran telah dipilih`;
                                                } else {
                                                fileInfoLampiran.textContent = '';
                                                }
                                            });
                                            </script>

                                        </td> --}}
                                    </tr>
                                    <tr>
                                        {{-- INISIAL STORE --}}
                                        <td class="label_form" style="width: 15%">Inisial Store</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="inisial_store_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan inisial store" disabled>
                                        </td>
                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                id="keterangan_general_approve" style="resize: none;" disabled></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- TANGGAL OPENING --}}
                                        <td class="label_form" style="width: 15%">Tanggal Opening</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="date" id="tanggal_opening_approve" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                        </td>
                                    </tr>
                                    <tr style="height: 10px;">
                                    </tr>
                                    <tr id="ket_reject_view" class="hidden">
                                        {{-- KETERANGAN REJECT / APPROVE --}}
                                        <td class="label_form" style="width: 15%">Keterangan Reject</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <textarea
                                                class="py-3 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                id="keterangan_reject_view" style="resize: none;" disabled></textarea>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB ALAMAT & SPESIFIKASI --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-approve" role="tabpanel" aria-labelledby="alamat-approve-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- ALAMAT LENGKAP --}}
                                        <td class="label_form" style="width: 15%">Alamat Lengkap</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                id="alamat_lengkap_approve" style="resize: none;" disabled></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="10">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 520px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">Luas Bangunan</td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">

                                                <input type="number" id="panjang_luas_bangunan_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Panjang" disabled>

                                                <input type="number" id="lebar_luas_bangunan_approve"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Lebar" disabled>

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

                                                <input type="number" id="panjang_luas_tanah_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Panjang" disabled>

                                                <input type="number" id="lebar_luas_tanah_approve"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Lebar" disabled>

                                                <span class="ml-2 mr-2">m<sup>2</sup></span>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>

                                        {{-- RT & RW --}}
                                        <td>
                                            <div class="mb-[7px] flex">
                                                <input type="number" id="rt_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="RT" disabled>
                                                <input type="number" id="rw_approve"
                                                class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="RW" disabled>
                                            </div>
                                        </td>

                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">Hak Tanah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <select class="select2-edit" name="select_hak_tanah_approve" id="select_hak_tanah_approve" style="width: 100%; height: 46px !important;" disabled>
                                                <option value="">Pilih hak tanah</option>
                                                <option value="hak_milik">Hak Milik</option>
                                                <option value="hak_guna_bangunan">Hak Guna Bangunan</option>
                                                <option value="hak_guna_usaha">Hak Guna Usaha</option>
                                                <option value="hak_pakai">Hak Pakai</option>
                                                <option value="hak_pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KOTA --}}
                                        <td class="label_form" style="width: 15%">Kota</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <select class="select2-edit" name="select_kota_approve" id="select_kota_approve" style="width: 100%; height: 46px !important;" disabled>
                                                 @foreach ($kota as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- PBG --}}
                                        <td class="label_form" style="width: 15%">PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <select class="select2-edit" name="select_pbg_approve" id="select_pbg_approve" style="width: 100%; height: 46px !important;" disabled>
                                                <option value="">Pilih pbg</option>
                                                <option value="1">Ada</option>
                                                <option value="2">Tidak Ada</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">Kecamatan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <select class="select2-edit" name="select_kecamatan_approve" id="select_kecamatan_approve" style="width: 100%; height: 46px !important;" disabled>
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN PBG --}}
                                        <td class="label_form" style="width: 15%">Keterangan PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="keterangan_pbg_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan keterangan pbg" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">Kelurahan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <select class="select2-edit" name="select_kelurahan_approve" id="select_kelurahan_approve" style="width: 100%; height: 46px !important;" disabled>
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- FOTO OBJEK --}}
                                        {{-- <td class="label_form" style="width: 15%">Foto Objek Sewa</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >

                                            <label for="upload_approve" class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                                Pilih Foto
                                            </label>
                                            <input id="upload_approve" type="file" accept="image/*" multiple class="hidden">

                                            <!-- Keterangan jumlah / nama file -->
                                            <div id="file-info-upload" class="mt-2 text-sm text-gray-700 bg-white !border-batman-400"></div>

                                            <script>
                                            const input = document.getElementById('upload_approve');
                                            const fileInfo = document.getElementById('file-info-upload');

                                            input.addEventListener('change', function () {
                                                const total = this.files.length;

                                                if (total === 1) {
                                                fileInfo.textContent = this.files[0].name;
                                                } else if (total > 1) {
                                                fileInfo.textContent = `${total} foto telah dipilih`;
                                                } else {
                                                fileInfo.textContent = '';
                                                }
                                            });
                                            </script>

                                        </td> --}}
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">Wilayah</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="wilayah_approve" name="wilayah_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>

                                        {{-- SLF --}}
                                        <td class="label_form" style="width: 15%">SLF</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="slf_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan slf" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- REGIONAL --}}
                                        <td class="label_form" style="width: 15%">Regional</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="regional_approve" name="regional_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>

                                        {{-- NIB --}}
                                        <td class="label_form" style="width: 15%">NIB</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nib_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nib" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- CLUSTER --}}
                                        <td class="label_form" style="width: 15%">Cluster</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="cluster_approve" name="cluster_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                id="keterangan_alamat_approve" style="resize: none;" disabled></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">Lokasi</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_approve" name="lokasi_approve"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                disabled>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="approve-foto-lampiran" role="tabpanel" aria-labelledby="approve-foto-lampiran-tab">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Preview Container -->
                                        <div id="preview_container_approve" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- TAB DATA PEMILIK --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-approve" role="tabpanel" aria-labelledby="data-pemilik-approve-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NIK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">NIK Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nik_pemilik_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nik pemilik" disabled>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- KONTAK PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Kontak Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="kontak_pemilik_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan kontak pemilik" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NAMA PEMILIK --}}
                                        <td class="label_form" style="width: 15%">Nama Pemilik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nama_pemilik_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pemilik" disabled>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB PERJANJIAN SEWA/SHBG/AJB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="perjanjian-sewa-approve" role="tabpanel" aria-labelledby="perjanjian-sewa-approve-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- TANGGAL PERJANJIAN --}}
                                        <td class="label_form" style="width: 15%">Tanggal Perjanjian</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="date" id="tanggal_perjanjian_approve" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGAL MULAI --}}
                                        <td class="label_form" style="width: 15%">Tanggal Mulai</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="date" id="tanggal_mulai_approve" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="keterangan_perjanjian_sewa_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan keterangan" disabled>
                                        </td>

                                        {{-- TANGGAL BERAKHIR --}}
                                        <td class="label_form" style="width: 15%">Tanggal Berakhir</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="date" id="tanggal_berakhir_approve" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" disabled>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- TAB INFORMASI PBB --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="informasi-pbb-approve" role="tabpanel" aria-labelledby="informasi-pbb-approve-tab">
                                <table style="width: 100%;">
                                    <tr>
                                        {{-- NOP --}}
                                        <td class="label_form" style="width: 15%">NOP</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="nop_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nop" disabled>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="2">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 94px; margin: 0 30px; margin-top: -10px">
                                        </td>

                                        {{-- TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="tanggungan_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan tanggungan" disabled>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- ATAS NAMA --}}
                                        <td class="label_form" style="width: 15%">Atas Nama</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="atas_nama_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan atas nama" disabled>
                                        </td>

                                        {{-- MASA TANGGUNGAN --}}
                                        <td class="label_form" style="width: 15%">Masa Tanggungan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="masa_tanggungan_approve"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan masa tanggungan" disabled>
                                                <input type="hidden" id="approve_id" name="approve_id">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_reject_modal_approve" type="button"
                        class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100" hidden>
                        Reject
                    </button>
                    <button id="button_approve_modal_approve" type="button"
                        class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" hidden>
                        Approve
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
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
                                        <option value="sewa_baru">Sewa Baru</option>
                                        <option value="beli_baru">Beli Baru</option>
                                    </select>
                                </td>

                                {{-- OBJEK SEWA/BELI --}}
                                <td class="label_form" style="width: 15%">Objek Sewa/Beli</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-edit" name="select_objek_sewa_beli_edit" id="select_objek_sewa_beli_edit" style="width: 100%; height: 46px !important;">
                                        <option value="">Pilih objek sewa/beli</option>
                                        <option value="keseluruhan">Keseluruhan</option>
                                        <option value="sebagian">Sebagian</option>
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
                                        <td style="width: 4%" rowspan="6">
                                            <hr style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 245px; margin: 0 30px;">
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


                                        {{-- NAMA DI SERTIFIKAT --}}
                                        <td class="label_form" style="width: 15%">Nama di Sertifikat</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="nama_di_sertifikat_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Masukkan nama di sertifikat">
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

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                                id="keterangan_general_edit" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KETERANGAN REJECT / APPROVE --}}
                                        <td class="label_form" style="width: 15%">Keterangan Approve</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-gray-100"
                                                id="keterangan_reject_approve_edit" style="resize: none;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="height: 50px"></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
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
                                                <option value="hak_milik">Hak Milik</option>
                                                <option value="hak_guna_bangunan">Hak Guna Bangunan</option>
                                                <option value="hak_guna_usaha">Hak Guna Usaha</option>
                                                <option value="hak_pakai">Hak Pakai</option>
                                                <option value="hak_pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KOTA --}}
                                        <td class="label_form" style="width: 15%">Kota</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_kota_edit" id="select_kota_edit" style="width: 100%; height: 46px !important;">
                                                @foreach ($kota as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- PBG --}}
                                        <td class="label_form" style="width: 15%">PBG</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-edit" name="select_pbg_edit" id="select_pbg_edit" style="width: 100%; height: 46px !important;">
                                                <option value="">Pilih pbg</option>
                                                <option value="1">Ada</option>
                                                <option value="2">Tidak Ada</option>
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
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="foto-lampiran-edit" role="tabpanel" aria-labelledby="foto-lampiran-edit-tab">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload-container" role="tabpanel" aria-labelledby="upload-tab">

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
                                                        <input id="image_input_edit"
                                                            type="file"
                                                            accept="image/*,application/pdf"
                                                            multiple
                                                            class="sr-only">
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
                                                    <input id="image_input_edit"
                                                        type="file"
                                                        accept="image/*,application/pdf"
                                                        multiple
                                                        class="sr-only">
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
                                                placeholder="Masukkan tanggungan">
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
                    <button id="button_cancel_edit_modal" type="button"
                        class="py-2.5 px-5 mr-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100">
                        Cancel
                    </button>
                    <button id="button_save_edit_modal" type="button"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- <button type="button" class="hidden button_edit" title="Edit Site" id="button_edit_modal"
        data-modal-target="approveModal" data-modal-toggle="approveModal" data-id="'.$row->id.'">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white"
            class="bi bi-pencil-fill" viewBox="0 0 16 16">
            <path
                d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
        </svg>
    </button> --}}

    <script>
        // ========================= GLOBAL SETUP CSRF =========================
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {

            let selectedFilesEdit = []; // file baru yang dipilih
            let existingFilesEdit = [];     // file lama dari DB
            let deletedFilesEdit = [];      // id file lama yang ditandai untuk dihapus
            let finalFilesEdit = [];      // hasil akhir gabungan

            dataTable();

            function setupDynamicDropdowns() {
                let openDropdown = null;

                document.addEventListener("click", function (e) {
                    const trigger = e.target.closest(".dropdown-trigger-button");

                    if (trigger) {
                        e.preventDefault();

                        const dropdownSelector = trigger.getAttribute("data-dropdown-target");
                        const dropdown = document.querySelector(dropdownSelector);
                        if (!dropdown) return;

                        if (dropdown === openDropdown) {
                            dropdown.classList.add("hidden");
                            openDropdown = null;
                            return;
                        }

                        if (openDropdown) openDropdown.classList.add("hidden");

                        document.body.appendChild(dropdown);

                        const rect = trigger.getBoundingClientRect();
                        const dropdownWidth = dropdown.offsetWidth;
                        const screenWidth = window.innerWidth;

                        let left = rect.right - dropdownWidth;
                        if (left < 0) left = 0;
                        if (rect.right > screenWidth) left = screenWidth - dropdownWidth;

                        dropdown.style.position = "absolute";
                        dropdown.style.top = `${rect.bottom}px`;
                        dropdown.style.left = `${left}px`;
                        dropdown.style.zIndex = 9999;

                        dropdown.classList.remove("hidden");
                        openDropdown = dropdown;
                        return;
                    }

                    // ✅ Close on clicking any <a> inside dropdown
                    if (openDropdown) {
                        const clickedInside = openDropdown.contains(e.target);
                        const clickedItem = e.target.closest("a");

                        if (clickedInside && clickedItem) {
                            openDropdown.classList.add("hidden");
                            openDropdown = null;
                            return;
                        } else if (!clickedInside) {
                            openDropdown.classList.add("hidden");
                            openDropdown = null;
                        }
                    }
                });

                window.addEventListener("scroll", function () {
                    if (openDropdown) openDropdown.classList.add("hidden");
                    openDropdown = null;
                }, true);
            }

            $(document).on('click', '.button_approve_dropdown', function(e) {

                // Debug the fetch URL
                const dataId = $(this).data('id');
                const fetchUrl = `/kelola_lokasi/get_data_objek/${dataId}`;
                console.log('Making request to:', fetchUrl);

                // Close dropdowns
                // $("#globalDropdownMenu").addClass("hidden");
                currentTrigger = null;
                isDropdownOpen = false;

                // Make the request
                fetch(fetchUrl)
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Received data:', data);
                        initEditSelect2Dropdowns();
                        populateApproveModal(data);

                        const modal = new Modal(document.getElementById('approveModal'));
                        modal.show();
                    })
                    .catch(error => {
                        console.error('Full error:', error);
                        alert(`Error loading data: ${error.message}`);
                    });

                loadAttachmentsPreview(dataId);

                function loadAttachmentsPreview(dataId) {

                    $.ajax({
                        type: 'GET',
                        url: "{{ url('/get-foto-objek-sewa-data-objek-by-id') }}",
                        data: { 'objek_id': dataId },
                        success: function(response) {

                            const previewContainerApprove = document.getElementById('preview_container_approve');
                            previewContainerApprove.innerHTML = '';

                            if (!response || response.length === 0) {
                                previewContainerApprove.innerHTML = `<p class="text-gray-500 mt-[-20px]"><i>Tidak ada foto lampiran.</i></p>`;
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
                                previewContainerApprove.appendChild(previewBox);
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

                // Fungsi buka fullscreen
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

                // ✅ global
                window.openFullscreenImage = openFullscreenImage;

            });

            function initEditSelect2Dropdowns() {
                // Initialize all edit modal select2 dropdowns
                $("#approveModal .select2-edit").select2({
                    dropdownParent: $("#editModal"),
                    placeholder: 'Select an option',
                    allowClear: true
                });
            }

            async function populateApproveModal(data) {
                try {
                    // Set basic information
                    $('#tanggal_waktu_approve').val(data.tanggal_pengajuan);
                    $('#select_bentuk_objek_approve').val(data.bentuk_objek_sewa).trigger('change');
                    $('#select_objek_sewa_beli_approve').val(data.sewa_beli).trigger('change');
                    $('#select_jenis_objek_approve').val(data.jenis_objek).trigger('change');

                    // General tab
                    $('#nama_store_approve').val(data.nama_store);
                    $('#kode_store_approve').val(data.kode_store);
                    $('#inisial_store_approve').val(data.init_store);
                    $('#tanggal_opening_approve').val(data.tanggal_opening);
                    $('#nama_di_sertifikat_approve').val(data.nama_sertifikat);
                    $('#keterangan_general_approve').val(data.keterangan_general);
                    $('#lokasi_approve').val(data.lokasi);
                    $('#regional_approve').val(data.regional);
                    $('#cluster_approve').val(data.cluster);
                    $('#wilayah_approve').val(data.wilayah);
                    if (data.status_objek == 2) {
                        $('#ket_reject_view').removeClass('hidden');
                        $('#keterangan_reject_view').val(data.reject_reason || '');
                    } else {
                        $('#ket_reject_view').addClass('hidden');
                        $('#keterangan_reject_view').val('');
                    }

                    // Alamat & Spesifikasi tab
                    $('#alamat_lengkap_approve').val(data.alamat_lengkap);
                    $('#panjang_luas_bangunan_approve').val(data.panjang_bangunan);
                    $('#lebar_luas_bangunan_approve').val(data.lebar_bangunan);
                    $('#panjang_luas_tanah_approve').val(data.panjang_tanah);
                    $('#lebar_luas_tanah_approve').val(data.lebar_tanah);
                    $('#rt_approve').val(data.rt);
                    $('#rw_approve').val(data.rw);

                    // Load dropdowns for Alamat
                    await onChangeSelect('{{ route("districts") }}', data.kota, 'select_kecamatan_approve', true);
                    await onChangeSelect('{{ route("villages") }}', data.kecamatan, 'select_kelurahan_approve', true);

                    $('#select_kota_approve').val(data.kota).trigger('change');
                    $('#select_kecamatan_approve').val(data.kecamatan).trigger('change');
                    $('#select_kelurahan_approve').val(data.kelurahan).trigger('change');
                    $('#select_hak_tanah_approve').val(data.hak_atas_tanah).trigger('change');
                    $('#select_pbg_approve').val(data.PBG).trigger('change');
                    $('#keterangan_pbg_approve').val(data.keterangan_pbg);
                    $('#slf_approve').val(data.slf);
                    $('#nib_approve').val(data.nib);
                    $('#keterangan_alamat_approve').val(data.Keterangan);

                    // Data Pemilik tab
                    $('#nik_pemilik_approve').val(data.nama_pemilik); // Assuming NIK is same as nama_pemilik since not in response
                    $('#nama_pemilik_approve').val(data.nama_pemilik);
                    $('#kontak_pemilik_approve').val(data.nama_pemilik); // No contact field in response

                    // Perjanjian Sewa tab
                    $('#tanggal_perjanjian_approve').val(data.tgl_perjanjian_sewa);
                    $('#keterangan_perjanjian_sewa_approve').val(data.ket_perjanjian_sewa);
                    $('#tanggal_mulai_approve').val(data.tgl_awal_sewa);
                    $('#tanggal_berakhir_approve').val(data.tgl_akhir_sewa);

                    // Informasi PBB tab
                    $('#nop_approve').val(data.nop);
                    $('#atas_nama_approve').val(data.atas_nama_pbb);
                    $('#tanggungan_approve').val(data.tanggungan_pbb);
                    $('#masa_tanggungan_approve').val(data.masa_tanggungan_pbb);
                    $('#approve_id').val(data.id).trigger('change');
                    $('#button_reject_modal_approve').prop('disabled', false);
                    $('#button_approve_modal_approve').prop('disabled', false);

                    // Show/hide buttons based on status
                    console.log("Status Objek:", data.status_objek);
                    if (data.status_objek == 0) {
                        $('#button_approve_modal_approve').show();
                        $('#button_reject_modal_approve').show();
                    } else {
                        $('#button_approve_modal_approve').hide();
                        $('#button_reject_modal_approve').hide();
                    }

                } catch (err) {
                    console.error("Error populating approve modal:", err);
                    $('#button_reject_modal_approve').prop('disabled', true);
                    $('#button_approve_modal_approve').prop('disabled', true);
                }
            }

            $(document).on('click', '#button_reject_modal_approve:not(:disabled)', function() {

                const dataObjekId = $('#approve_id').val();

                if (!dataObjekId) {
                    console.warn("ID not ready yet!");
                    return;
                }

                Swal.fire({
                title: 'Alasan Penolakan',
                input: 'textarea',
                inputLabel: 'Silakan isi alasan penolakan',
                inputPlaceholder: 'Masukkan alasan di sini...',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                // cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Alasan penolakan wajib diisi!';
                    }
                }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/data-objek/reject/${dataObjekId}`,
                            type: 'POST',
                            data: {reason: result.value},
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 2000,
                                }).then(() => {
                                    window.location.href = '/kelola_lokasi/data_objek';
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: xhr.responseJSON.message || 'Terjadi kesalahan saat menolak data objek.',
                                });
                            }
                        });
                    }
                });
            });

            $(document).on('click', '#button_approve_modal_approve:not(:disabled)', function() {

                const dataObjekId = $('#approve_id').val();

                if (!dataObjekId) {
                    console.warn("ID not ready yet!");
                    return;
                }

                Swal.fire({
                title: 'Alasan Acceptance',
                input: 'textarea',
                inputLabel: 'Silakan isi alasan acceptance',
                inputPlaceholder: 'Masukkan alasan di sini...',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                // cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Accept',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Alasan accept wajib diisi!';
                    }
                }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/data-objek/approve/${dataObjekId}`,
                            type: 'POST',
                            data: {reason: result.value},
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 2000,
                                }).then(() => {
                                    window.location.href = '/kelola_lokasi/data_objek';
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: xhr.responseJSON.message || 'Terjadi kesalahan saat approve data objek.',
                                });
                            }
                        });
                    }
                });

            });

            $(document).on('click', '.button_edit_dropdown', function(e) {

                // Debug the fetch URL
                const dataId = $(this).data('id');
                $('#edit_id').val(dataId);
                const fetchUrl = `/kelola_lokasi/get_data_objek/${dataId}`;
                console.log('Making request to:', fetchUrl);

                // Close dropdowns
                // $("#globalDropdownMenu").addClass("hidden");
                currentTrigger = null;
                isDropdownOpen = false;

                // Make the request
                fetch(fetchUrl)
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Received data:', data);
                        populateEditModal(data);

                        const modal = new Modal(document.getElementById('editModal'));
                        modal.show();
                    })
                    .catch(error => {
                        console.error('Full error:', error);
                        alert(`Error loading data: ${error.message}`);
                    });

                const imageInputEdit = document.getElementById('image_input_edit');
                const previewContainerEdit = document.getElementById('preview_container_edit');
                const MAX_SIZE_EDIT = 5 * 1024 * 1024; // 5MB

                selectedFilesEdit = [];
                existingFilesEdit = [];
                deletedFilesEdit = [];
                finalFilesEdit = [];

                loadExistingAttachments(dataId);

                function loadExistingAttachments(dataId) {
                    $.ajax({
                        type: 'GET',
                        url: "{{ url('/get-foto-objek-sewa-data-objek-by-id') }}",
                        data: { 'objek_id': dataId },
                        success: function(response) {
                            existingFilesEdit = response;  // simpan data asli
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
                                            class="w-full h-40 rounded border" />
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
                                        <img src="{{ asset('storage') }}/${att.path}" class="w-full object-cover rounded h-40" />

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

                            finalFilesEdit.push({ type: "old", id: att.id, path: att.path });
                        }
                    });

                    // render file baru
                    selectedFilesEdit.forEach((file, index) => {
                        const previewBox = document.createElement('div');
                        previewBox.className = 'relative border rounded-lg shadow p-2';

                        if (file.type === "application/pdf") {
                            // PDF baru
                            const fileURL = URL.createObjectURL(file);
                            previewBox.innerHTML = `
                                <div class="group relative flex flex-col items-center">
                                    <embed src="${fileURL}" type="application/pdf" class="w-full h-40 rounded border" />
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
                            reader.onload = function (e) {
                                previewBox.innerHTML = `
                                    <div class="group relative">
                                        <img src="${e.target.result}" class="w-full object-cover rounded h-40" />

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

            });

            $(document).on('click', '.button_duplicate_dropdown', function() {
                const id = $(this).data('id');
                const nomor_objek = $(this).data('nomor-objek');

                // Show confirmation dialog
                Swal.fire({
                    title: 'Duplicate Data?',
                    text: `Apakah anda yakin duplikasi data ${nomor_objek}. Lanjut?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, duplicate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        duplicateData(id, nomor_objek);
                    }
                });
            });

            function duplicateData(id, originalNomorObjek) {
                // Show loading indicator
                Swal.fire({
                    title: 'Duplicating...',
                    html: 'Please wait while we duplicate the data',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Generate new nomor_objek by adding sequence
                const newNomorObjek = generateNewNomorObjek(originalNomorObjek);

                // Make AJAX call to duplicate the data
                $.ajax({
                    url: '{{ route("objek.duplicate") }}',
                    type: 'POST',
                    data: {
                        id: id,
                        nomor_objek: newNomorObjek,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Data berhasil diduplikasi',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Refresh the table or do whatever you need
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON.message || 'Gagal duplicate data',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            function generateNewNomorObjek(original) {
                // Check if the original already has a sequence number
                const parts = original.split('_');
                let base = original;
                let sequence = 1;

                // If the last part is a number, increment it
                if (!isNaN(parts[parts.length - 1])) {
                    sequence = parseInt(parts[parts.length - 1]) + 1;
                    base = parts.slice(0, -1).join('_');
                }
                // If the string ends with underscore and number pattern
                else if (original.match(/_(\d+)$/)) {
                    const match = original.match(/_(\d+)$/);
                    sequence = parseInt(match[1]) + 1;
                    base = original.substring(0, original.lastIndexOf('_'));
                }

                return `${base}_${sequence}`;
            }

            async function populateEditModal(data) {
                try {
                    // Set basic information
                    $('#tanggal_waktu_edit').val(data.tanggal_pengajuan);

                    $("#select_bentuk_objek_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    $("#select_objek_sewa_beli_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    $("#select_jenis_objek_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    $('#select_bentuk_objek_edit').val(data.bentuk_objek_sewa).trigger('change');
                    $('#select_objek_sewa_beli_edit').val(data.sewa_beli).trigger('change');
                    $('#select_jenis_objek_edit').val(data.jenis_objek).trigger('change');

                    // General tab
                    $('#nama_store_edit').val(data.nama_store);
                    $('#kode_store_edit').val(data.kode_store);
                    $('#inisial_store_edit').val(data.init_store);
                    $('#tanggal_opening_edit').val(data.tanggal_opening);
                    $('#nama_di_sertifikat_edit').val(data.nama_sertifikat);
                    $('#keterangan_general_edit').val(data.keterangan_general);
                    $('#lokasi_edit').val(data.lokasi);
                    $('#regional_edit').val(data.regional);
                    $('#cluster_edit').val(data.cluster);
                    $('#wilayah_edit').val(data.wilayah);
                    $('#keterangan_reject_approve_edit').val(data.approve_reason);

                    // Alamat & Spesifikasi tab
                    $('#alamat_lengkap_edit').val(data.alamat_lengkap);
                    $('#panjang_luas_bangunan_edit').val(data.panjang_bangunan);
                    $('#lebar_luas_bangunan_edit').val(data.lebar_bangunan);
                    $('#panjang_luas_tanah_edit').val(data.panjang_tanah);
                    $('#lebar_luas_tanah_edit').val(data.lebar_tanah);
                    $('#rt_edit').val(data.rt);
                    $('#rw_edit').val(data.rw);

                    $("#select_kota_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    $("#select_hak_tanah_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    $("#select_pbg_edit").select2({
                        dropdownParent: $("#editModal"),
                        placeholder: {
                            id: '-1',
                            textw: 'Select an option'
                        },
                        multiple: false
                    });

                    // Load dropdowns for Alamat
                    await onChangeSelect('{{ route("districts") }}', data.kota, 'select_kecamatan_edit', true);
                    await onChangeSelect('{{ route("villages") }}', data.kecamatan, 'select_kelurahan_edit', true);

                    $('#select_kota_edit').val(data.kota).trigger('change');
                    $('#select_kecamatan_edit').val(data.kecamatan).trigger('change');
                    $('#select_kelurahan_edit').val(data.kelurahan).trigger('change');
                    $('#select_hak_tanah_edit').val(data.hak_atas_tanah).trigger('change');
                    $('#select_pbg_edit').val(data.PBG).trigger('change');
                    $('#keterangan_pbg_edit').val(data.rba_siup);
                    $('#slf_edit').val(data.slf);
                    $('#nib_edit').val(data.nib);
                    $('#keterangan_alamat_edit').val(data.Keterangan);

                    // Data Pemilik tab
                    $('#nik_pemilik_edit').val(data.nama_pemilik); // Assuming NIK is same as nama_pemilik since not in response
                    $('#nama_pemilik_edit').val(data.nama_pemilik);
                    $('#kontak_pemilik_edit').val(data.nama_pemilik); // No contact field in response

                    // Perjanjian Sewa tab
                    $('#tanggal_perjanjian_edit').val(data.tgl_perjanjian_sewa);
                    $('#keterangan_perjanjian_sewa_edit').val(data.ket_perjanjian_sewa);
                    $('#tanggal_mulai_edit').val(data.tgl_awal_sewa);
                    $('#tanggal_berakhir_edit').val(data.tgl_akhir_sewa);

                    // Informasi PBB tab
                    $('#nop_edit').val(data.nop);
                    $('#atas_nama_edit').val(data.atas_nama_pbb);
                    $('#tanggungan_edit').val(data.tanggungan_pbb);
                    $('#masa_tanggungan_edit').val(data.masa_tanggungan_pbb);

                } catch (err) {
                    console.error("Error populating edit modal:", err);
                }
            }

            function onChangeSelect(url, id, name, isEdit = false) {
                return new Promise((resolve, reject) => {
                    var $select = $('#' + name);
                    $select.select2('close').prop('disabled', true);

                    $.ajax({
                        url: url,
                        type: 'GET',
                        data: { id: id },
                        success: function(data) {
                            $select.empty().append('<option value="">==Pilih Salah Satu==</option>');

                            $.each(data, function(key, value) {
                                $select.append('<option value="' + key + '">' + value + '</option>');
                            });

                            $select.prop('disabled', false);
                            $select.select2('destroy').select2({
                                dropdownParent: isEdit ? $("#editModal") : $("#newCreationModal"),
                                placeholder: 'Select an option',
                                allowClear: true
                            });

                            setTimeout(() => {
                                resolve(); // ✅ resolve after dropdown is ready
                            }, 100);
                        },
                        error: function() {
                            $select.prop('disabled', false);
                            reject();
                        }
                    });
                });
            }

            $(document).ready(function() {
                $('.select2-edit').select2();
            });


            $('#tableData').on('draw.dt', function () {
                setupDynamicDropdowns();
            });

            setupDynamicDropdowns();

            $("#select_jenis_objek").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_objek_sewa_beli").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_kota").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_hak_tanah").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_kecamatan").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_pbg").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_kelurahan").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            $("#select_wilayah").select2({
                dropdownParent: $("#newCreationModal"),
                placeholder: {
                    id: '-1',
                    textw: 'Select an option'
                },
                multiple: false
            });

            // ========================= SUBMIT EDIT DATA =========================
            $(document).on('click', '#button_save_edit_modal', function() {

                // Get all form data
                const formData = new FormData();

                // General Tab
                formData.append('tanggal_waktu', $('#tanggal_waktu_edit').val());
                formData.append('objek_sewa_beli', $('#select_objek_sewa_beli_edit').val());
                formData.append('jenis_objek', $('#select_jenis_objek_edit').val());
                formData.append('nama_store', $('#nama_store_edit').val());
                formData.append('kode_store', $('#kode_store_edit').val());
                formData.append('inisial_store', $('#inisial_store_edit').val());
                formData.append('tanggal_opening', $('#tanggal_opening_edit').val());
                formData.append('nama_di_sertifikat', $('#nama_di_sertifikat_edit').val());
                formData.append('keterangan_general', $('#keterangan_general_edit').val());

                // Alamat & Spesifikasi Tab
                formData.append('alamat_lengkap', $('#alamat_lengkap_edit').val());
                formData.append('panjang_bangunan', $('#panjang_luas_bangunan_edit').val());
                formData.append('lebar_bangunan', $('#lebar_luas_bangunan_edit').val());
                formData.append('panjang_tanah', $('#panjang_luas_tanah_edit').val());
                formData.append('lebar_tanah', $('#lebar_luas_tanah_edit').val());
                formData.append('rt', $('#rt_edit').val());
                formData.append('rw', $('#rw_edit').val());
                formData.append('kota', $('#select_kota_edit').val());
                formData.append('kecamatan', $('#select_kecamatan_edit').val());
                formData.append('kelurahan', $('#select_kelurahan_edit').val());
                formData.append('hak_tanah', $('#select_hak_tanah_edit').val());
                formData.append('pbg', $('#select_pbg_edit').val());
                formData.append('keterangan_pbg', $('#keterangan_pbg_edit').val());
                formData.append('slf', $('#slf_edit').val());
                formData.append('nib', $('#nib_edit').val());
                formData.append('keterangan_alamat', $('#keterangan_alamat_edit').val());
                formData.append('lokasi', $('#lokasi_edit').val());
                formData.append('regional', $('#regional_edit').val());
                formData.append('cluster', $('#cluster_edit').val());
                formData.append('wilayah', $('#wilayah_edit').val());

                // Data Pemilik Tab
                formData.append('nik_pemilik', $('#nik_pemilik_edit').val());
                formData.append('nama_pemilik', $('#nama_pemilik_edit').val());
                formData.append('kontak_pemilik', $('#kontak_pemilik_edit').val());

                // Perjanjian Sewa Tab
                formData.append('tanggal_perjanjian', $('#tanggal_perjanjian_edit').val());
                formData.append('keterangan_perjanjian_sewa', $('#keterangan_perjanjian_sewa_edit').val());
                formData.append('tanggal_mulai', $('#tanggal_mulai_edit').val());
                formData.append('tanggal_berakhir', $('#tanggal_berakhir_edit').val());

                // Informasi PBB Tab
                formData.append('nop', $('#nop_edit').val());
                formData.append('atas_nama', $('#atas_nama_edit').val());
                formData.append('tanggungan', $('#tanggungan_edit').val());
                formData.append('masa_tanggungan', $('#masa_tanggungan_edit').val());

                // Append files if they exist
                // const lampiranFiles = $('#upload_lampiran_edit')[0].files;
                // if (lampiranFiles.length > 0) {
                //     for (let i = 0; i < lampiranFiles.length; i++) {
                //         formData.append('lampiran[]', lampiranFiles[i]);
                //     }
                // }

                // Add files if any
                const keepOldIds = finalFilesEdit.filter(f => f.type === "old").map(f => f.id);
                formData.append("keep_old_ids", JSON.stringify(keepOldIds));

                // Ambil file baru
                finalFilesEdit.filter(f => f.type === "new").forEach((f, i) => {
                    formData.append("new_files[]", f.file);
                });

                // Get the ID from the modal (assuming you have a hidden input for it)
                const id = $('#edit_id').val();
                formData.append('id', id);

                // Add CSRF token
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                // Show loading indicator
                Swal.fire({
                    title: 'Saving...',
                    html: 'Please wait while we save your changes',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Make AJAX request
                $.ajax({
                    url: '/kelola_lokasi/data_objek/update', // Update with your actual endpoint
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Data updated successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Refresh the table or close modal
                            window.location.reload();
                            $('#editModal').modal('hide');
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON.message || 'Failed to update data',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

        });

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

            // Initialize DataTable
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
                scrollX: true,
                fixedHeader: {
                    header: true,
                    footer: true,
                    headerOffset: 0
                },
                fixedColumns: {
                    leftColumns: 2,
                    rightColumns: 1
                },
                ajax: {
                    type: 'GET',
                    url: `{{ route('kelola_lokasi.data_objek_list') }}`,
                    // error: function(xhr, error, thrown) {
                    //     console.error('AJAX Error:', {
                    //         status: xhr.status,
                    //         response: xhr.responseText,
                    //         error: error,
                    //         thrown: thrown
                    //     });
                    // },
                    // dataSrc: function(json) {
                    //     return json.data; // Ensures proper data extraction
                    // }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nomor_pengajuan', name: 'nomor_pengajuan' },
                    { data: 'nomor_objek', name: 'nomor_objek' },
                    { data: 'nama_toko', name: 'nama_toko' },
                    { data: 'nama_di_sertifikat', name: 'nama_di_sertifikat' },
                    { data: 'status', name: 'status' },
                    { data: 'alamat_lengkap', name: 'alamat_lengkap' },
                    { data: 'kecamatan', name: 'kecamatan' },
                    { data: 'kelurahan', name: 'kelurahan' },
                    { data: 'kota', name: 'kota' },
                    { data: 'wilayah', name: 'wilayah' },
                    { data: 'regional', name: 'regional' },
                    { data: 'cluster', name: 'cluster' },
                    { data: 'lokasi', name: 'lokasi' },
                    { data: 'luas_tanah', name: 'luas_tanah' },
                    { data: 'luas_bangunan', name: 'luas_bangunan' },
                    { data: 'hak_atas_tanah', name: 'hak_atas_tanah' },
                    { data: 'pbg', name: 'pbg' },
                    { data: 'keterangan_pbg', name: 'keterangan_pbg' },
                    { data: 'slh', name: 'slh' },
                    { data: 'nib', name: 'nib' },
                    { data: 'nama_pemilik', name: 'nama_pemilik' },
                    { data: 'kontak_pemilik', name: 'kontak_pemilik' },
                    { data: 'tanggal_perjanjian', name: 'tanggal_perjanjian' },
                    { data: 'keterangan', name: 'keterangan' },
                    { data: 'nop', name: 'nop' },
                    { data: 'atas_nama', name: 'atas_nama' },
                    { data: 'tanggungan', name: 'tanggungan' },
                    { data: 'masa_tanggungan', name: 'masa_tanggungan' },
                    { data: 'tanggal_mulai', name: 'tanggal_mulai' },
                    { data: 'tanggal_berakhir', name: 'tanggal_berakhir' },
                    { data: 'lama_sewa', name: 'lama_sewa' },
                    { data: 'status_objek', name: 'status_objek' },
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
                    targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32]
                }],
                language: {
                    loadingRecords: '&nbsp;',
                    processing: '<div class="spinner" style="z-index: 1;"></div>',
                    zeroRecords: "No data found"
                }
            });

            // Filter event handler
            $(tableData.table().container()).on('keyup', 'tfoot input', function() {
                tableData.column($(this).data('index')).search(this.value).draw();
            });
        }

        // ========================= SUBMIT NEW DATA =========================
        $(document).on('click', '#button_submit_modal', function(event) {

            var nama_vendor = $("#nama_vendor").val();
            var no_telp = $("#no_telp").val();
            var no_rekening = $("#no_rekening").val();
            var pemilik_rekening = $("#pemilik_rekening").val();
            var bank = $("#bank").val();
            var nama_perusahaan = $("#nama_perusahaan").val();
            var status = document.getElementById('status').checked;

            if (status == 1) {
                var flag = 1;
            } else {
                var flag = 0;
            }

            $.ajax({
                type: 'POST',
                url: "{{ url('/post-new-vendor') }}",
                dataType: 'json',
                data: {
                    nama_vendor: nama_vendor,
                    no_telp: no_telp,
                    no_rekening: no_rekening,
                    pemilik_rekening: pemilik_rekening,
                    bank: bank,
                    nama_perusahaan: nama_perusahaan,
                    status: flag,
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

                    console.log(error.responseJSON);
                    Swal.fire({
                        icon: 'error',
                        title: "Error",
                        text: error.responseJSON.message ?? 'Gagal submit data vendor',
                        target: document.getElementById('newCreationModal'),
                        showConfirmButton: true,
                        confirmButtonColor: "#c1141b",
                        customClass: {
                            confirmButton: 'custom-confirm-button-swal'
                        },
                    });
                    $("#button_submit_modal").prop('disabled', false);
                },
            });
        });

        $(document).on('click', '#button_close_approve_modal', function() {

            const modalEl = document.getElementById('approveModal');

            if (typeof Modal !== 'undefined') {

                const modal = new Modal(modalEl);
                modal.hide();

            } else {

                console.error('Flowbite Modal tidak terdeteksi. Pastikan flowbite.min.js sudah dimuat.');

            }

        });

        $(document).on('click', '#button_close_edit_modal', function() {

            const modalEl = document.getElementById('editModal');

            if (typeof Modal !== 'undefined') {

                const modal = new Modal(modalEl);
                modal.hide();

            } else {

                console.error('Flowbite Modal tidak terdeteksi. Pastikan flowbite.min.js sudah dimuat.');

            }

        });

        $(document).on('click', '#button_cancel_edit_modal', function() {

            const modalEl = document.getElementById('editModal');

            if (typeof Modal !== 'undefined') {

                const modal = new Modal(modalEl);
                modal.hide();

            } else {

                console.error('Flowbite Modal tidak terdeteksi. Pastikan flowbite.min.js sudah dimuat.');

            }

        });

        // ========================= SUBMIT EDIT DATA =========================
        // $(document).on('click', '#button_save_edit_modal', function() {
        //     // Get all form data
        //     const formData = new FormData();

        //     // General Tab
        //     formData.append('tanggal_waktu', $('#tanggal_waktu_edit').val());
        //     formData.append('objek_sewa_beli', $('#select_objek_sewa_beli_edit').val());
        //     formData.append('jenis_objek', $('#select_jenis_objek_edit').val());
        //     formData.append('nama_store', $('#nama_store_edit').val());
        //     formData.append('kode_store', $('#kode_store_edit').val());
        //     formData.append('inisial_store', $('#inisial_store_edit').val());
        //     formData.append('tanggal_opening', $('#tanggal_opening_edit').val());
        //     formData.append('nama_di_sertifikat', $('#nama_di_sertifikat_edit').val());
        //     formData.append('keterangan_general', $('#keterangan_general_edit').val());

        //     // Alamat & Spesifikasi Tab
        //     formData.append('alamat_lengkap', $('#alamat_lengkap_edit').val());
        //     formData.append('panjang_bangunan', $('#panjang_luas_bangunan_edit').val());
        //     formData.append('lebar_bangunan', $('#lebar_luas_bangunan_edit').val());
        //     formData.append('panjang_tanah', $('#panjang_luas_tanah_edit').val());
        //     formData.append('lebar_tanah', $('#lebar_luas_tanah_edit').val());
        //     formData.append('rt', $('#rt_edit').val());
        //     formData.append('rw', $('#rw_edit').val());
        //     formData.append('kota', $('#select_kota_edit').val());
        //     formData.append('kecamatan', $('#select_kecamatan_edit').val());
        //     formData.append('kelurahan', $('#select_kelurahan_edit').val());
        //     formData.append('hak_tanah', $('#select_hak_tanah_edit').val());
        //     formData.append('pbg', $('#select_pbg_edit').val());
        //     formData.append('keterangan_pbg', $('#keterangan_pbg_edit').val());
        //     formData.append('slf', $('#slf_edit').val());
        //     formData.append('nib', $('#nib_edit').val());
        //     formData.append('keterangan_alamat', $('#keterangan_alamat_edit').val());
        //     formData.append('lokasi', $('#lokasi_edit').val());
        //     formData.append('regional', $('#regional_edit').val());
        //     formData.append('cluster', $('#cluster_edit').val());
        //     formData.append('wilayah', $('#wilayah_edit').val());

        //     // Data Pemilik Tab
        //     formData.append('nik_pemilik', $('#nik_pemilik_edit').val());
        //     formData.append('nama_pemilik', $('#nama_pemilik_edit').val());
        //     formData.append('kontak_pemilik', $('#kontak_pemilik_edit').val());

        //     // Perjanjian Sewa Tab
        //     formData.append('tanggal_perjanjian', $('#tanggal_perjanjian_edit').val());
        //     formData.append('keterangan_perjanjian_sewa', $('#keterangan_perjanjian_sewa_edit').val());
        //     formData.append('tanggal_mulai', $('#tanggal_mulai_edit').val());
        //     formData.append('tanggal_berakhir', $('#tanggal_berakhir_edit').val());

        //     // Informasi PBB Tab
        //     formData.append('nop', $('#nop_edit').val());
        //     formData.append('atas_nama', $('#atas_nama_edit').val());
        //     formData.append('tanggungan', $('#tanggungan_edit').val());
        //     formData.append('masa_tanggungan', $('#masa_tanggungan_edit').val());

        //     // Append files if they exist
        //     const lampiranFiles = $('#upload_lampiran_edit')[0].files;
        //     if (lampiranFiles.length > 0) {
        //         for (let i = 0; i < lampiranFiles.length; i++) {
        //             formData.append('lampiran[]', lampiranFiles[i]);
        //         }
        //     }

        //     // Get the ID from the modal (assuming you have a hidden input for it)
        //     const id = $('#edit_id').val();
        //     formData.append('id', id);

        //     // Add CSRF token
        //     formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        //     // Show loading indicator
        //     Swal.fire({
        //         title: 'Saving...',
        //         html: 'Mohon tunggu proses penyimpanan data',
        //         allowOutsideClick: false,
        //         didOpen: () => {
        //             Swal.showLoading();
        //         }
        //     });

        //     // Make AJAX request
        //     $.ajax({
        //         url: '/kelola_lokasi/data_objek/update', // Update with your actual endpoint
        //         type: 'POST',
        //         data: formData,
        //         processData: false,
        //         contentType: false,
        //         success: function(response) {
        //             Swal.fire({
        //                 title: 'Success!',
        //                 text: 'Update Data Sukses',
        //                 icon: 'success',
        //                 confirmButtonText: 'OK'
        //             }).then(() => {
        //                 // Refresh the table or close modal
        //                 window.location.reload();
        //                 $('#editModal').modal('hide');
        //             });
        //         },
        //         error: function(xhr) {
        //             Swal.fire({
        //                 title: 'Error!',
        //                 text: xhr.responseJSON.message || 'Gagal update data',
        //                 icon: 'error',
        //                 confirmButtonText: 'OK'
        //             });
        //         }
        //     });
        // });

</script>

</x-app-layout>
