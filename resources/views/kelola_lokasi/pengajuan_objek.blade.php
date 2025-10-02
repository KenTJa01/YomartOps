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

        /* Untuk header utama */
        table.dataTable thead th {
            background-color: #3d3d3d !important;
            /* warna gelap, seperti bg-batman-900 */
            color: #ffffff !important;
        }

        /* Untuk cloned header kiri/kanan */
        .DTFC_Cloned thead th {
            color: #ffffff !important;
            z-index: 5;
        }

        /* .dataTables_scrollBody::-webkit-scrollbar {
            display: none;
        }
        .dataTables_scrollBody {
            scrollbar-width: none;
            -ms-overflow-style: none;
        } */

        #newCreationModal {
            z-index: 9999;
        }

        #editModal {
            z-index: 9999;
        }

        #viewModal {
            z-index: 9999;
        }

        #globalDropdownMenu {
            transition: opacity 0.2s ease;
        }

        /* Custom z-index swal */
        .swal2-container {
            z-index: 9999 !important;
            /* atau nilai yang kamu butuhkan */
        }

        .swal2-popup {
            z-index: 99999999 !important;
        }
    </style>

    <div class="rounded-lg">

        <div class="bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">

                @if (!empty($can_create) && count($can_create) > 0)

                    <button id="button_new" data-modal-target="newCreationModal" data-modal-toggle="newCreationModal"
                        type="button"
                        class="flex items-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 focus:outline-none">
                        <img src="{{ asset('svg/plus.svg') }}" class="w-3 h-3 me-2" alt="Plus Icon">
                        Tambah
                    </button>

                @endif

                <span class="text-lg ml-2 font-semibold text-batman-900">Pengajuan Objek</span>

            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg">
                <table class="tableData w-full text-sm text-left rtl:text-right text-batman-900" id="tableData">
                    <thead class="text-sm text-white uppercase bg-batman-900">
                        <tr>
                            <th scope="col" class="top_left_tableData px-6 py-5 !pl-[25px] border-t-0 border-l-0">No.
                            </th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">No. Pengajuan</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Status Pengajuan</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 300px">Alamat</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 110px">RT</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 110px">RW</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 150px">Kelurahan</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 150px">Kecamatan</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 150px">Wilayah</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kota/Kabupaten</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 150px">PIC</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Kontak Perorangan</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Luas Tanah (m2)</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0" style="width: 200px">Luas Bangunan (m2)</th>
                            <th scope="col" class="top_right_tableData border-t-0 border-r-0"
                                style="width: 60px !important;">
                                <img src="{{ asset('svg/action.svg') }}" class="w-5 h-5 m-auto">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="bottom_left_tableData"></th>
                            <th>No. Pengajuan</th>
                            <th>Status Pengajuan</th>
                            <th>Alamat</th>
                            <th>RT</th>
                            <th>RW</th>
                            <th>Kelurahan</th>
                            <th>Kecamatan</th>
                            <th>Wilayah</th>
                            <th>Kota/Kabupaten</th>
                            <th>PIC</th>
                            <th>Kontak Perorangan</th>
                            <th>Luas Tanah (m2)</th>
                            <th>Luas Bangunan (m2)</th>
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

            @if (!empty($can_edit) && count($can_edit) > 0)
                <li id="edit_content">
                    <a data-modal-target="editModal" data-modal-toggle="editModal" id="edit_pengajuan_objek" class="button_edit_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[3px] mr-3 bi bi-pencil-fill" viewBox="0 0 17 17">
                            <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                        </svg>
                        Edit
                    </a>
                </li>
            @endif

            @if (!empty($can_view) && count($can_view) > 0)
                <li id="view_content">
                    <a data-modal-target="viewModal" data-modal-toggle="viewModal" id="view_pengajuan_objek" class="button_edit_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[2px] mr-3 bi bi-eye-fill" viewBox="0 0 17 17">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        View
                    </a>
                </li>
            @endif

            @if (!empty($can_delete) && count($can_delete) > 0)
                <li id="delete_content">
                    <button class="button_delete flex block px-4 py-2 w-full text-gray-500 hover:bg-red-100 hover:text-red-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="mt-[2px] mr-3 bi bi-x-circle-fill" viewBox="0 0 17 17">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z" />
                        </svg>
                        Hapus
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

    {{-- NEW CREATION MODAL --}}
    <div id="newCreationModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-2 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Tambah Data Objek
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="newCreationModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- PROFILE CODE --}}
                                <td class="label_form" style="width: 15%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <input type="date" id="tgl_waktu" name="tgl_waktu" value="{{ date('Y-m-d') }}"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:pointer-events-none"
                                        required disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="2">
                                    <hr class="vertical_line_two_row">
                                </td>

                                <td class="label_form" style="width: 15%">
                                    Bentuk Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_bentuk_objek" id="select_bentuk_objek" style="width: 100%; height: 46px !important;" required>
                                        <option value="">Pilih bentuk objek</option>
                                        <option value="Rumah Tinggal">Rumah Tinggal</option>
                                        <option value="Ruko">Ruko</option>
                                        <option value="Tanah Kosong">Tanah Kosong</option>
                                        <option value="Toko / Kios">Toko / Kios</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                {{-- STATUS --}}
                                <td class="label_form" for="status">
                                    Jenis Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-container" name="select_jenis_objek"
                                        id="select_jenis_objek" style="width: 100%; height: 46px !important;"
                                        required>
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa">Sewa</option>
                                        <option value="Beli">Beli</option>
                                    </select>
                                </td>

                                <td class="label_form" style="width: 15%">
                                    Objek Sewa/Beli
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_objek_sewa_beli"
                                        id="select_objek_sewa_beli" style="width: 100%; height: 46px !important;"
                                        required>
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
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-tab"
                                        data-tabs-target="#alamat" type="button" role="tab"
                                        aria-controls="alamat" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300"
                                        id="data-pemilik-tab" data-tabs-target="#data-pemilik" type="button"
                                        role="tab" aria-controls="data-pemilik" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 border-blue-500 text-blue-600 rounded-t-lg"
                                        id="foto-lampiran-tab" data-tabs-target="#foto-lampiran" type="button"
                                        role="tab" aria-controls="foto-lampiran" aria-selected="false">
                                        Foto Objek Sewa
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div id="default-tab-content">

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat" role="tabpanel"
                                aria-labelledby="alamat-tab">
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
                                                id="txt_alamat" name="txt_alamat" style="resize: none;" required></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="11">
                                            <hr
                                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 580px; margin: 0 30px;">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Luas Bangunan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">

                                                <input type="number" id="panjang_lb" name="panjang_lb"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lb" name="lebar_lb"
                                                    class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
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

                                                <input type="number" id="panjang_lt" name="panjang_lt"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lt" name="lebar_lt"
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
                                                <input type="text" id="rt" name="rt"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="RT" pattern="[0-9]*" inputmode="numeric"
                                                    maxlength="3"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                                <input type="text" id="rw" name="rw"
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
                                            <select class="select-alamat-spesifikasi" name="select_pbg" id="select_pbg" style="width: 100%; height: 46px !important;" required>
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

                                            <select class="select-alamat-spesifikasi" name="select_kota" id="select_kota" style="width: 100%; height: 46px !important;" required>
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
                                            <input type="text" id="keterangan_pbg" name="keterangan_pbg" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan pbg" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kecamatan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kecamatan"
                                                id="select_kecamatan" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Air
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input id="radio-air-ada" type="radio" value="Ada"
                                                        name="sumber_air"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-ada"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input id="radio-air-tidak-ada" type="radio" value="Tidak Ada"
                                                        name="sumber_air"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-tidak-ada" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kelurahan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kelurahan"
                                                id="select_kelurahan" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Air</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_sumber_air" name="keterangan_sumber_air" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber air" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Wilayah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah" name="wilayah" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan wilayah">
                                        </td>

                                        {{-- SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Listrik
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input id="radio-listrik-ada" type="radio" value="Ada"
                                                        name="sumber_listrik"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-ada"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input id="radio-listrik-tidak-ada" type="radio" value="Tidak Ada"
                                                        name="sumber_listrik"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-tidak-ada" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERKIRAAN BIAYA --}}
                                        <td class="label_form" style="width: 15%">
                                            Perkiraan Biaya
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="estimasi_biaya" name="estimasi_biaya"
                                                class="estimasi mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan perkiraan biaya sewa" oninput="formatNumberRupiah(this)" required>
                                        </td>

                                        {{-- KETERANGAN SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Listrik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_sumber_listrik" name="keterangan_sumber_listrik" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber listrik" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERIODE SEWA --}}
                                        <td class="label_form" style="width: 15%">
                                            Periode Sewa
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="periode_sewa" name="periode_sewa"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan periode sewa" required>
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea id="keterangan" name="keterangan" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" id="" style="resize: none;"></textarea required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">
                                            Lokasi
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi" name="lokasi"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan lokasi" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Hak Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select-alamat-spesifikasi" name="select_hak_tanah"
                                                id="select_hak_tanah" style="width: 100%; height: 46px !important;"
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
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="foto-lampiran" role="tabpanel" aria-labelledby="foto-lampiran-tab">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload-container" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Dropzone Upload Box -->
                                        <div id="box_upload" class="flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-6 py-10">
                                            <div class="text-center">
                                                <svg id="svg_img" class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" />
                                                </svg>
                                                <div id="dropzone_box" class="mt-4 flex text-sm text-gray-600">
                                                    <label for="upload" class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                                        <span>Pilih foto</span>
                                                        <input id="upload" name="attachments[]" type="file" accept="image/*" multiple class="sr-only">
                                                    </label>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">Bisa upload banyak gambar, max 5MB tiap file</p>
                                            </div>
                                        </div>

                                        <div id="mini_box_upload" class="hidden flex justify-center rounded-lg border border-dashed border-gray-300 bg-white px-2 py-4">
                                            <div id="dropzone_box" class="mt-2 flex text-sm text-gray-600">
                                                <label for="upload" class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 hover:text-blue-500">
                                                    <span class="flex">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="mr-2 mt-[1px] bi bi-plus-circle" viewBox="0 0 16 16">
                                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                                                        </svg>
                                                        Tambah foto lagi
                                                    </span>
                                                    <input id="upload" name="attachments[]" type="file" accept="image/*" multiple class="sr-only">
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Preview Container -->
                                        <div id="preview_container" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>
                                    </div>

                                    <script>
                                        const imageInput = document.getElementById('upload');
                                        const previewContainer = document.getElementById('preview_container');
                                        const MAX_SIZE = 5 * 1024 * 1024;
                                        let selectedFiles = [];

                                        imageInput.addEventListener('change', function() {

                                            const newFiles = Array.from(this.files);

                                            // filter file yang lebih dari 5MB
                                            const validFiles = newFiles.filter(file => {
                                                if (file.size > MAX_SIZE) {
                                                    alert(`File "${file.name}" terlalu besar (max 5MB).`);
                                                    return false;
                                                }
                                                return true;
                                            });

                                            // tambahkan file valid ke array
                                            selectedFiles = selectedFiles.concat(validFiles);

                                            // render ulang preview
                                            renderPreview();

                                            // reset value input supaya bisa pilih file yang sama lagi
                                            this.value = "";

                                        });

                                        // fungsi hapus
                                        function removeImage(index) {

                                            selectedFiles.splice(index, 1);
                                            renderPreview();

                                        }

                                        function renderPreview() {

                                            previewContainer.innerHTML = '';

                                            selectedFiles.forEach((file, index) => {

                                                const reader = new FileReader();

                                                reader.onload = function(e) {
                                                    const previewBox = document.createElement('div');
                                                    previewBox.className = 'relative border rounded-lg shadow p-2';
                                                    previewBox.innerHTML = `
                                                        <img src="${e.target.result}" class="w-full object-cover rounded" />
                                                        <button type="button"
                                                            class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600"
                                                            onclick="removeImage(${index})">Hapus</button>
                                                    `;
                                                    previewContainer.appendChild(previewBox);
                                                };

                                                reader.readAsDataURL(file);

                                            });

                                            // toggle box besar/kecil
                                            if (selectedFiles.length > 0) {

                                                $("#box_upload").addClass("hidden");
                                                $("#mini_box_upload").removeClass("hidden");

                                            } else {

                                                $("#box_upload").removeClass("hidden");
                                                $("#mini_box_upload").addClass("hidden");

                                            }

                                        }
                                    </script>

                                </div>
                            </div>

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik"
                                role="tabpanel" aria-labelledby="data-pemilik-tab">
                                <table style="width: 47%;">
                                    <tr>
                                        {{-- PIC --}}
                                        <td class="label_form" style="width: 14%">
                                            PIC
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="pic" name="pic"
                                                class="mb-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pic" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NO. TELEPON --}}
                                        <td class="label_form" style="width: 14%">
                                            No. Telepon
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="telephone" name="telephone"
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
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_reset_modal" type="button" class="py-2.5 px-5 mr-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-red-700 focus:z-10 focus:ring-4 focus:ring-gray-100">
                        Reset
                    </button>
                    <button id="button_submit_modal" type="button"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan
                    </button>
                </div>

            </div>

        </div>

    </div>

    {{-- EDIT MODAL --}}
    <div id="editModal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-2 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full"></div>


        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">

            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm ">

                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Edit Data Objek
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center "
                        data-modal-hide="editModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- PROFILE CODE --}}
                                <td class="label_form" style="width: 15%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <input type="date" id="tgl_waktu_edit" name="tgl_waktu_edit" value="{{ date('Y-m-d') }}"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:pointer-events-none"
                                        required disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="2">
                                    <hr class="vertical_line_two_row">
                                </td>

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
                                {{-- STATUS --}}
                                <td class="label_form" for="status">
                                    Jenis Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-container" name="select_jenis_objek_edit"
                                        id="select_jenis_objek_edit" style="width: 100%; height: 46px !important;"
                                        required>
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa">Sewa</option>
                                        <option value="Beli">Beli</option>
                                    </select>
                                </td>

                                <td class="label_form" style="width: 15%">
                                    Objek Sewa/Beli
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_objek_sewa_beli_edit"
                                        id="select_objek_sewa_beli_edit" style="width: 100%; height: 46px !important;"
                                        required>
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
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-tab-edit"
                                        data-tabs-target="#alamat-edit" type="button" role="tab"
                                        aria-controls="alamat-edit" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300"
                                        id="data-pemilik-tab-edit" data-tabs-target="#data-pemilik-edit" type="button"
                                        role="tab" aria-controls="data-pemilik-edit" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 border-blue-500 text-blue-600 rounded-t-lg"
                                        id="foto-lampiran-tab-edit" data-tabs-target="#foto-lampiran-edit" type="button"
                                        role="tab" aria-controls="foto-lampiran-edit" aria-selected="false">
                                        Foto Objek Sewa
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div id="default-tab-content">

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-edit" role="tabpanel" aria-labelledby="alamat-tab-edit">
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
                                                id="txt_alamat_edit" name="txt_alamat_edit" style="resize: none;" required></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="11">
                                            <hr
                                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 580px; margin: 0 30px;">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Luas Bangunan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">

                                                <input type="number" id="panjang_lb_edit" name="panjang_lb_edit"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lb_edit" name="lebar_lb_edit"
                                                    class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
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

                                                <input type="number" id="panjang_lt_edit" name="panjang_lt_edit"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lt_edit" name="lebar_lt_edit"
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
                                                <input type="text" id="rt_edit" name="rt_edit"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="RT" pattern="[0-9]*" inputmode="numeric"
                                                    maxlength="3"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                                <input type="text" id="rw_edit" name="rw_edit"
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
                                            <select class="select-alamat-spesifikasi" name="select_pbg_edit" id="select_pbg_edit" style="width: 100%; height: 46px !important;" required>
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

                                            <select class="select-alamat-spesifikasi" name="select_kota_edit" id="select_kota_edit" style="width: 100%; height: 46px !important;" required>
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
                                            <input type="text" id="keterangan_pbg_edit" name="keterangan_pbg_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan pbg" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kecamatan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kecamatan_edit"
                                                id="select_kecamatan_edit" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Air
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input id="radio-air-ada-edit" type="radio" value="Ada"
                                                        name="sumber_air_edit"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-ada-edit"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input id="radio-air-tidak-ada-edit" type="radio" value="Tidak Ada"
                                                        name="sumber_air_edit"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-tidak-ada-edit" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kelurahan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kelurahan_edit"
                                                id="select_kelurahan_edit" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Air</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_sumber_air_edit" name="keterangan_sumber_air_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber air" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Wilayah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah_edit" name="wilayah_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan wilayah">
                                        </td>

                                        {{-- SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Listrik
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input id="radio-listrik-ada-edit" type="radio" value="Ada"
                                                        name="sumber_listrik_edit"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-ada-edit"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input id="radio-listrik-tidak-ada-edit" type="radio" value="Tidak Ada"
                                                        name="sumber_listrik_edit"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-tidak-ada-edit" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERKIRAAN BIAYA --}}
                                        <td class="label_form" style="width: 15%">
                                            Perkiraan Biaya
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="estimasi_biaya_edit" name="estimasi_biaya_edit"
                                                class="estimasi mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan perkiraan biaya sewa" oninput="formatNumberRupiah(this)" required>
                                        </td>

                                        {{-- KETERANGAN SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Listrik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="keterangan_sumber_listrik_edit" name="keterangan_sumber_listrik_edit" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber listrik" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERIODE SEWA --}}
                                        <td class="label_form" style="width: 15%">
                                            Periode Sewa
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="periode_sewa_edit" name="periode_sewa_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan periode sewa" required>
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea id="keterangan_edit" name="keterangan_edit" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" id="" style="resize: none;"></textarea required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">
                                            Lokasi
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_edit" name="lokasi_edit"
                                                class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan lokasi" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Hak Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select-alamat-spesifikasi" name="select_hak_tanah_edit"
                                                id="select_hak_tanah_edit" style="width: 100%; height: 46px !important;"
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

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-edit"
                                role="tabpanel" aria-labelledby="data-pemilik-tab-edit">
                                <table style="width: 47%;">
                                    <tr>
                                        {{-- PIC --}}
                                        <td class="label_form" style="width: 14%">
                                            PIC
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="pic_edit" name="pic_edit"
                                                class="mb-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pic" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NO. TELEPON --}}
                                        <td class="label_form" style="width: 14%">
                                            No. Telepon
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="telephone_edit" name="telephone_edit"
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
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button id="button_submit_modal_edit" type="button"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Simpan
                    </button>
                </div>

            </div>

        </div>

    </div>

    {{-- VIEW MODAL --}}
    <div id="viewModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-hidden overflow-x-hidden fixed inset-0 z-2 flex justify-start items-start w-full h-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

        <!-- ✅ BACKDROP BLUR -->
        <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full"></div>

        <div class="relative p-4 w-full !max-w-[1200px] max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">
                        View Data Objek
                    </h3>
                    <button type="button" id="button_close_view_modal"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            data-modal-hide="viewModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4 overflow-y-auto h-full max-h-[60vh]">
                    <div class="flex flex-col">

                        <table style="width: 100%;">
                            <tr>
                                {{-- PROFILE CODE --}}
                                <td class="label_form" style="width: 15%">Tanggal Waktu</td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <input type="date" id="tgl_waktu_view" name="tgl_waktu_view" value="{{ date('Y-m-d') }}"
                                        class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:pointer-events-none"
                                        required disabled>
                                </td>

                                {{-- VERTICAL LINE --}}
                                <td style="width: 4%" rowspan="2">
                                    <hr class="vertical_line_two_row">
                                </td>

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
                                {{-- STATUS --}}
                                <td class="label_form" for="status">
                                    Jenis Objek
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="container_input_form" style="margin: 0; padding: 0;">
                                    <select class="select2-container" name="select_jenis_objek_view"
                                        id="select_jenis_objek_view" style="width: 100%; height: 46px !important;"
                                        required>
                                        <option value="">Pilih jenis objek</option>
                                        <option value="Sewa">Sewa</option>
                                        <option value="Beli">Beli</option>
                                    </select>
                                </td>

                                <td class="label_form" style="width: 15%">
                                    Objek Sewa/Beli
                                    <span class="text-red-500">*</span>
                                </td>
                                <td class="" style="margin: 0; padding: 0; width: 33%">
                                    <select class="select2-container" name="select_objek_sewa_beli_view"
                                        id="select_objek_sewa_beli_view" style="width: 100%; height: 46px !important;"
                                        required>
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
                                <li class="me-2" role="presentation">
                                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="alamat-tab-view"
                                        data-tabs-target="#alamat-view" type="button" role="tab"
                                        aria-controls="alamat-view" aria-selected="false">Alamat & Spesifikasi</button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300"
                                        id="data-pemilik-tab-view" data-tabs-target="#data-pemilik-view" type="button"
                                        role="tab" aria-controls="data-pemilik-view" aria-selected="false">
                                        Data Pemilik
                                    </button>
                                </li>
                                <li class="me-2" role="presentation">
                                    <button
                                        class="inline-block p-4 border-b-2 border-blue-500 text-blue-600 rounded-t-lg"
                                        id="foto-lampiran-tab-view" data-tabs-target="#foto-lampiran-view" type="button"
                                        role="tab" aria-controls="foto-lampiran-view" aria-selected="false">
                                        Foto Objek Sewa
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div id="default-tab-content">

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="alamat-view" role="tabpanel" aria-labelledby="alamat-tab-view">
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
                                                id="txt_alamat_view" name="txt_alamat_view" style="resize: none;" required></textarea>
                                        </td>

                                        {{-- VERTICAL LINE --}}
                                        <td style="width: 4%" rowspan="11">
                                            <hr
                                                style="border: none; border-left: 1px solid rgb(206, 206, 206); height: 580px; margin: 0 30px;">
                                        </td>

                                        {{-- LUAS BANGUNAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Luas Bangunan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0 !important; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center" style="margin: 0; padding: 0;">

                                                <input type="number" id="panjang_lb_view" name="panjang_lb_view"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lb_view" name="lebar_lb_view"
                                                    class="ml-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Lebar" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <span class="ml-2 mr-2">m<sup>2</sup></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LUAS TANAH --}}
                                        <td></td>
                                        <td class="label_form" style="width: 15%">
                                            Luas Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="mb-[7px] flex items-center">

                                                <input type="number" id="panjang_lt_view" name="panjang_lt_view"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="Panjang" maxlength="4"
                                                    oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);"
                                                    required>

                                                <input type="number" id="lebar_lt_view" name="lebar_lt_view"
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
                                                <input type="text" id="rt_view" name="rt_view"
                                                    class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                    placeholder="RT" pattern="[0-9]*" inputmode="numeric"
                                                    maxlength="3"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                                <input type="text" id="rw_view" name="rw_view"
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
                                            <select class="select-alamat-spesifikasi" name="select_pbg_view" id="select_pbg_view" style="width: 100%; height: 46px !important;" required>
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

                                            <select class="select-alamat-spesifikasi" name="select_kota_view" id="select_kota_view" style="width: 100%; height: 46px !important;" required>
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
                                            <input type="text" id="keterangan_pbg_view" name="keterangan_pbg_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan pbg" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KECAMATAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kecamatan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select2-selection select-alamat-spesifikasi" name="select_kecamatan_view"
                                                id="select_kecamatan_view" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kecamatan</option>
                                            </select>
                                        </td>

                                        {{-- SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Air
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input disabled id="radio-air-ada-view" type="radio" value="Ada"
                                                        name="sumber_air_view"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-ada-view"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input disabled id="radio-air-tidak-ada-view" type="radio" value="Tidak Ada"
                                                        name="sumber_air_view"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-air-tidak-ada-view" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- KELURAHAN --}}
                                        <td class="label_form" style="width: 15%">
                                            Kelurahan
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select disabled class="select2-selection select-alamat-spesifikasi" name="select_kelurahan_view"
                                                id="select_kelurahan_view" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih kelurahan</option>
                                            </select>
                                        </td>

                                        {{-- KETERANGAN SUMBER AIR --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Air</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input disabled type="text" id="keterangan_sumber_air_view" name="keterangan_sumber_air_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber air" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- WILAYAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Wilayah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="wilayah_view" name="wilayah_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan wilayah">
                                        </td>

                                        {{-- SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">
                                            Sumber Listrik
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <div class="flex gap-4 py-2.5">
                                                <div class="flex items-center me-4">
                                                    <input disabled id="radio-listrik-ada-view" type="radio" value="Ada"
                                                        name="sumber_listrik_view"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-ada-view"
                                                        class="ms-2 text-sm font-medium text-gray-900">Ada</label>
                                                </div>
                                                <div class="flex items-center me-4">
                                                    <input disabled id="radio-listrik-tidak-ada-view" type="radio" value="Tidak Ada"
                                                        name="sumber_listrik_view"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                                                    <label for="radio-listrik-tidak-ada-view" class="ms-2 text-sm font-medium text-gray-900">Tidak
                                                        Ada</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERKIRAAN BIAYA --}}
                                        <td class="label_form" style="width: 15%">
                                            Perkiraan Biaya
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" >
                                            <input type="text" id="estimasi_biaya_view" name="estimasi_biaya_view"
                                                class="estimasi mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan perkiraan biaya sewa" required>
                                        </td>

                                        {{-- KETERANGAN SUMBER LISTRIK --}}
                                        <td class="label_form" style="width: 15%">Ket. Sumber Listrik</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input disabled type="text" id="keterangan_sumber_listrik_view" name="keterangan_sumber_listrik_view" class="mb-[7px] py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Masukkan keterangan sumber listrik" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- PERIODE SEWA --}}
                                        <td class="label_form" style="width: 15%">
                                            Periode Sewa
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="periode_sewa_view" name="periode_sewa_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan periode sewa" required>
                                        </td>

                                        {{-- KETERANGAN --}}
                                        <td class="label_form" style="width: 15%">Keterangan</td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%" rowspan="2">
                                            <textarea id="keterangan_view" name="keterangan_view" class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full h-[100px] border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" id="" style="resize: none;"></textarea required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- LOKASI --}}
                                        <td class="label_form" style="width: 15%">
                                            Lokasi
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="lokasi_view" name="lokasi_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan lokasi" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- HAK TANAH --}}
                                        <td class="label_form" style="width: 15%">
                                            Hak Tanah
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 33%">
                                            <select class="select-alamat-spesifikasi" name="select_hak_tanah_view"
                                                id="select_hak_tanah_view" style="width: 100%; height: 46px !important;"
                                                required>
                                                <option value="">Pilih hak tanah</option>
                                                <option value="Hak Milik">Hak Milik</option>
                                                <option value="Hak Guna Bangunan">Hak Guna Bangunan</option>
                                                <option value="Hak Guna Usaha">Hak Guna Usaha</option>
                                                <option value="Hak Pakai">Hak Pakai</option>
                                                <option value="Hak Pengelolaan">Hak Pengelolaan</option>
                                            </select>
                                        </td>

                                        {{-- ALASAN PENOLAKAN --}}
                                        <td hidden class="label_form" id="label_alasan" style="width: 15%">
                                            Alasan Penolakan
                                        </td>
                                        <td hidden id="alasan_view_container" style="margin: 0; padding: 0; width: 33%">
                                            <input type="text" id="alasan_view" name="alasan_view"
                                                class="py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                required disabled>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- FOTO LAMPIRAN --}}
                            <div class="hidden p-4 rounded-lg bg-gray-50" id="foto-lampiran-view" role="tabpanel" aria-labelledby="foto-lampiran-tab-view">

                                <div class="p-4 rounded-lg bg-gray-50" id="upload" role="tabpanel" aria-labelledby="upload-tab">

                                    <div class="max-w-[100%] mx-auto">

                                        <!-- Preview Container -->
                                        <div id="preview_container_view" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>

                                    </div>

                                </div>

                            </div>

                            <div class="hidden p-4 rounded-lg bg-gray-50" id="data-pemilik-view"
                                role="tabpanel" aria-labelledby="data-pemilik-tab-view">
                                <table style="width: 47%;">
                                    <tr>
                                        {{-- PIC --}}
                                        <td class="label_form" style="width: 14%">
                                            PIC
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="pic_view" name="pic_view"
                                                class="mb-2 py-2.5 placeholder-batman-400 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                                                placeholder="Masukkan nama pic" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- NO. TELEPON --}}
                                        <td class="label_form" style="width: 14%">
                                            No. Telepon
                                            <span class="text-red-500">*</span>
                                        </td>
                                        <td class="" style="margin: 0; padding: 0; width: 34%" >
                                            <input type="text" id="telephone_view" name="telephone_view"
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
                <div id="footer_approve_reject" class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    @if (!empty($can_approve_and_reject) && count($can_approve_and_reject) > 0)

                        <button id="button_reject_modal_view" type="button"
                            class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none rounded-lg border border-red-600 hover:text-white focus:z-10 focus:ring-4 focus:ring-red-100">
                            Reject
                        </button>
                        <button id="button_approve_modal_view" type="button"
                            class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Approve
                        </button>

                    @endif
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

        let canApproveAndReject = @json($can_approve_and_reject ?? '');

        $(document).ready(function() {

            $('#edit_content').attr('hidden', true);
            $('#view_content').attr('hidden', true);
            $('#delete_content').attr('hidden', true);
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
                        idBan = trigger.getAttribute("data-id");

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
                        cekPermission(idBan);

                        return;
                    }


                    // Klik di luar dropdown
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.add("hidden");
                        currentTrigger = null;
                        isDropdownOpen = false;

                        $('#edit_content').attr('hidden', true);
                        $('#view_content').attr('hidden', true);
                        $('#delete_content').attr('hidden', true);
                        $('#loading_content').removeAttr('hidden');
                    }

                });

                // Jika scroll, tutup dropdown
                window.addEventListener("scroll", function() {
                    dropdown.classList.add("hidden");
                    currentTrigger = null;
                    isDropdownOpen = false;

                    $('#edit_content').attr('hidden', true);
                    $('#view_content').attr('hidden', true);
                    $('#delete_content').attr('hidden', true);
                    $('#loading_content').removeAttr('hidden');
                }, true);

            }

            $('#tableData').on('draw.dt', function () {

                setupGlobalDropdown();

            });

            setupGlobalDropdown();

        });

        async function cekPermission(idBan) {
            // Sembunyikan semua dulu (biar gak flicker)
            $('#edit_content').attr('hidden', true);
            $('#view_content').attr('hidden', true);
            $('#delete_content').attr('hidden', true);
            $('#loading_content').removeAttr('hidden');
            $('#footer_approve_reject').html('');

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-pengajuan-objek-status') }}",
                dataType: 'json',
                data: { id: idBan },
                success: function(response) {
                    if (response == 0) {

                        if (canApproveAndReject && canApproveAndReject.length > 0) {

                            // Kalau bisa approve/reject, tampilkan tombolnya
                            $('#footer_approve_reject').html(`
                                <button id="button_reject_modal_view" type="button"
                                    class="py-2.5 px-5 mr-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg">
                                    Reject
                                </button>
                                <button id="button_approve_modal_view" type="button"
                                    class="text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-2.5">
                                    Approve
                                </button>
                            `);

                        } else {

                            // Kalau gak bisa, kosongkan aja
                            $('#footer_approve_reject').html('');

                        }



                        $('#edit_content').removeAttr('hidden');
                        $('#view_content').removeAttr('hidden');
                        $('#delete_content').removeAttr('hidden');
                        $('#loading_content').attr('hidden', true);

                    } else {

                        $('#view_content').removeAttr('hidden');
                        $('#loading_content').attr('hidden', true);

                    }
                }
            });
        }

        // ========================= DATATABLE =========================
        function dataTable() {
            if ($.fn.DataTable.isDataTable('#tableData')) {
                $('#tableData').DataTable().clear().destroy(); // optional jika mau re-init total
            }

            $('#tableData tfoot th').each(function(i) {
                var header_name = $('#tableData thead th').eq($(this).index()).text();
                var title = header_name.toLowerCase().replace(/\s+/g, "_");

                if (i != 0 && i != 14) {
                    $(this).html(
                        `<div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="search" id="default-search" class="block w-full p-2 ps-10 font-thin text-sm text-batman-300 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" id="` +
                        title + `_filter" placeholder="` + header_name + `" data-index="` + i + `"/>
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
                    leftColumns: 2
                },
                fixedHeader: true,
                ajax: {
                    type: 'GET',
                    url: `{{ route('get-pengajuan-objek-list-datatable') }}`,
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nomor_pengajuan',
                        name: 'nomor_pengajuan',
                    },
                    {
                        data: 'status_pengajuan',
                        name: 'status_pengajuan',
                        render: function (data, type, row) {
                            if (data === 'Disetujui') {
                                return `<span class="px-2 py-1 bg-green-100 text-green-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else if (data === 'Ditolak') {
                                return `<span class="px-2 py-1 bg-red-100 text-red-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else if (data === 'Diajukan') {
                                return `<span class="px-2 py-1 bg-gray-200 text-gray-600 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            } else {
                                return `<span class="px-2 py-1 bg-gray-100 text-gray-800 text-sm font-semibold me-2 rounded">`+data+`</span>`;
                            }
                        }
                    },
                    {
                        data: 'alamat_lengkap',
                        name: 'alamat_lengkap',
                    },
                    {
                        data: 'RT',
                        name: 'RT',
                    },
                    {
                        data: 'RW',
                        name: 'RW',
                    },
                    {
                        data: 'nama_kelurahan',
                        name: 'Kelurahan',
                    },
                    {
                        data: 'nama_kecamatan',
                        name: 'Kecamatan',
                    },
                    {
                        data: 'Wilayah',
                        name: 'Wilayah',
                    },
                    {
                        data: 'nama_kota',
                        name: 'Kota',
                    },
                    {
                        data: 'PIC',
                        name: 'PIC',
                    },
                    {
                        data: 'tlp_PIC',
                        name: 'tlp_PIC',
                    },
                    {
                        data: 'luas_tanah',
                        name: 'luas_tanah',
                    },
                    {
                        data: 'luas_bangunan',
                        name: 'luas_bangunan',
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                    },
                ],
                order: [
                    // [0, 'desc'],
                    // [1, 'desc'],
                ],
                columnDefs: [{
                    className: "dt-center border border-batman-100",
                    targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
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

        // ========================= CLICK BUTTON TAMBAH =========================
        $(document).on('click', '#button_new', function() {

            resetNewCreationModal();

            $('#select_bentuk_objek, #select_jenis_objek, #select_objek_sewa_beli, #select_kota, #select_hak_tanah, #select_kecamatan, #select_pbg, #select_kelurahan')
            .select2({
                dropdownParent: $('#newCreationModal'),
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $('#select_kecamatan, #select_kelurahan').prop('disabled', true);

            limitRtRwInput("rt");
            limitRtRwInput("rw");

        });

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

        $(document).on('change', '#select_kota', function() {

            $("#select_kecamatan").attr('disabled', false);
            $("#select_kecamatan").html('<option value="">Select kecamatan</option>');

            $("#select_kelurahan").attr('disabled', true);
            $("#select_kelurahan").html('<option value="">Select sub district</option>');

            var id_city = $(this).val();
            if (id_city !== null && id_city !== '') {

                var selectedCity = document.getElementById('select_kota');
                var optionCity = selectedCity.options[selectedCity.selectedIndex];
                // tampungCityNew = optionCity.getAttribute('name');

                onChangeSelect('{{ route("districts") }}', id_city, 'select_kecamatan', 'kecamatan');

            }

        });

        $(document).on('change', '#select_kecamatan', function(event) {
            $("#select_kelurahan").attr('disabled', false);

            var id_district = $(this).val();
            if (id_district !== null && id_district !== '') {

                var selectedDistrict = document.getElementById('select_kecamatan');
                var optionDistrict = selectedDistrict.options[selectedDistrict.selectedIndex];
                // tampungDistrictNew = optionDistrict.getAttribute('name');

                onChangeSelect('{{ route("villages") }}', id_district, 'select_kelurahan', 'kelurahan');

            }

        });

        $(document).on('change', '#select_kelurahan', function(event) {

            var selectedSubDistrict = document.getElementById('select_kelurahan');
            var optionSubDistrict = selectedSubDistrict.options[selectedSubDistrict.selectedIndex];
            // tampungSubDistrictNew = optionSubDistrict.getAttribute('name');

        });

        // ========================= CLICK BUTTON TAMBAH =========================
        $(document).on('click', '#button_reset_modal', function() {

            resetNewCreationModal();

        });

        // ========================= FUNCTION RESET =========================
        function resetNewCreationModal() {

            // reset semua input text, number, date, textarea
            $('#newCreationModal').find('input[type="text"], input[type="number"], input[type="date"], textarea').val('');

            // reset select2
            $('#newCreationModal').find('select').val('').trigger('change');

            // reset file upload
            $('#preview_container').html('');
            selectedFiles = [];
            $("#box_upload").removeClass("hidden");
            $("#mini_box_upload").addClass("hidden");

            // kalau ada tanggal default (hari ini)
            $('#tgl_waktu').val("{{ date('Y-m-d') }}");

            // reset checkbox / radio kalau ada
            $('#newCreationModal').find('input[type="checkbox"], input[type="radio"]').prop('checked', false);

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

        // ========================= CLICK SUBMIT NEW MODAL =========================
        $(document).on('click', '#button_submit_modal', function() {

            let isValid = true;
            event.preventDefault();

            if (!validasiRequiredInput("tgl_waktu")) isValid = false;
            if (!validasiRequiredSelect2("select_jenis_objek")) isValid = false;
            if (!validasiRequiredSelect2("select_bentuk_objek")) isValid = false;
            if (!validasiRequiredSelect2("select_objek_sewa_beli")) isValid = false;

            if (!validasiRequiredInput("txt_alamat")) isValid = false;
            if (!validasiRequiredInput("rt")) isValid = false;
            if (!validasiRequiredInput("rw")) isValid = false;
            if (!validasiRequiredSelect2("select_kota")) isValid = false;
            if (!validasiRequiredSelect2("select_kecamatan")) isValid = false;
            if (!validasiRequiredSelect2("select_kelurahan")) isValid = false;
            if (!validasiRequiredInput("wilayah")) isValid = false;
            if (!validasiRequiredInput("estimasi_biaya")) isValid = false;
            if (!validasiRequiredInput("periode_sewa")) isValid = false;
            if (!validasiRequiredInput("lokasi")) isValid = false;
            if (!validasiRequiredInput("panjang_lb")) isValid = false;
            if (!validasiRequiredInput("lebar_lb")) isValid = false;
            if (!validasiRequiredInput("panjang_lt")) isValid = false;
            if (!validasiRequiredInput("lebar_lt")) isValid = false;
            if (!validasiRequiredSelect2("select_hak_tanah")) isValid = false;
            if (!validasiRequiredSelect2("select_pbg")) isValid = false;
            if (!validasiRequiredRadio("sumber_air")) isValid = false;
            if (!validasiRequiredRadio("sumber_listrik")) isValid = false;

            if (!validasiRequiredInput("pic")) isValid = false;
            if (!validasiRequiredInput("telephone")) isValid = false;

            if ( isValid ) {

                var tgl_waktu = $('#tgl_waktu').val();
                var bentuk_objek = $('#select_bentuk_objek').val();
                var jenis_objek = $('#select_jenis_objek').val();
                var objek_sewa_beli = $('#select_objek_sewa_beli').val();

                var alamat_lengkap = $('#txt_alamat').val();
                var RT = $('#rt').val();
                var RW = $('#rw').val();
                var kota = $('#select_kota').val();
                var kecamatan = $('#select_kecamatan').val();
                var kelurahan = $('#select_kelurahan').val();
                var wilayah = $('#wilayah').val();
                var lokasi = $('#lokasi').val();
                var panjang_lb = $('#panjang_lb').val();
                var lebar_lb = $('#lebar_lb').val();
                // var luas_bangunan = panjang_lb * lebar_lb;
                var panjang_lt = $('#panjang_lt').val();
                var lebar_lt = $('#lebar_lt').val();
                // var luas_tanah = panjang_lt * lebar_lt;
                var hak_tanah = $('#select_hak_tanah').val();
                var pbg = $('#select_pbg').val();
                var keterangan_pbg = $('#keterangan_pbg').val();
                var estimasi_biaya = $('#estimasi_biaya').val();
                var periode_sewa = $('#periode_sewa').val();
                var keterangan = $('#keterangan').val();

                const selectedRadioSumberAir = document.querySelector(
                    'input[name="sumber_air"]:checked');
                const sumber_air = selectedRadioSumberAir ? selectedRadioSumberAir.value : null;
                var keterangan_sumber_air = $('#keterangan_sumber_air').val();


                const selectedRadioSumberListrik = document.querySelector(
                    'input[name="sumber_listrik"]:checked');
                const sumber_listrik = selectedRadioSumberListrik ? selectedRadioSumberListrik.value : null;
                var keterangan_sumber_listrik = $('#keterangan_sumber_listrik').val();

                var pic = $('#pic').val();
                var telephone = $('#telephone').val();

                const formData = new FormData();
                const files = selectedFiles;

                const fields = {
                    tgl_waktu,
                    bentuk_objek,
                    jenis_objek,
                    objek_sewa_beli,
                    alamat_lengkap,
                    RT,
                    RW,
                    kota,
                    kecamatan,
                    kelurahan,
                    wilayah,
                    lokasi,
                    panjang_lb,
                    lebar_lb,
                    panjang_lt,
                    lebar_lt,
                    hak_tanah,
                    pbg,
                    keterangan_pbg,
                    estimasi_biaya,
                    periode_sewa,
                    sumber_air,
                    keterangan_sumber_air,
                    sumber_listrik,
                    keterangan_sumber_listrik,
                    keterangan,
                    pic,
                    telephone
                };

                for (const [key, value] of Object.entries(fields)) {
                    formData.append(key, value);
                }

                if (files.length > 0) {

                    files.forEach((file, index) => {
                        formData.append('attachments[]', file);
                    });

                }

                $.ajax({
                    type: 'POST',
                    url: "{{ url('/post-new-pengajuan-objek') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {

                        Swal.fire({
                            title: 'Sedang diproses...',
                            text: 'Mohon tunggu, data Pengajuan sedang disimpan.',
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

                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON?.message ?? 'Gagal mengirim data Pengajuan Objek.'
                        });

                    }
                });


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
        $(document).on('click', '#edit_pengajuan_objek', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            $('#select_bentuk_objek_edit, #select_jenis_objek_edit, #select_objek_sewa_beli_edit, #select_kota_edit, #select_hak_tanah_edit, #select_kecamatan_edit, #select_pbg_edit, #select_kelurahan_edit')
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
                url: "{{ url('/get-pengajuan-objek-by-id') }}",
                dataType: 'json',
                data: {
                    id: idBan
                },
                success: function(response) {

                    $('#tgl_waktu_edit').val(response.tanggal_pengajuan);
                    $('#select_bentuk_objek_edit').val(response.bentuk_objek).trigger('change');
                    $('#select_jenis_objek_edit').val(response.jenis_objek).trigger('change');
                    $('#select_objek_sewa_beli_edit').val(response.sewa_beli).trigger('change');
                    $('#txt_alamat_edit').val(response.alamat_lengkap);
                    $('#rt_edit').val(response.RT);
                    $('#rw_edit').val(response.RW);

                    onChangeSelectCityEdit('{{ route("cities") }}', response.Kota, 'select_kota_edit', 'kota');
                    onChangeSelectEdit('{{ route("districts") }}', response.Kota, response.Kecamatan, 'select_kecamatan_edit', 'kecamatan');
                    onChangeSelectEdit('{{ route("villages") }}', response.Kecamatan, response.Kelurahan, 'select_kelurahan_edit', 'kelurahan');

                    $('#select_kecamatan_edit').prop('disabled', false);
                    $('#select_kelurahan_edit').prop('disabled', false);

                    $('#wilayah_edit').val(response.Wilayah);
                    $('#lokasi_edit').val(response.lokasi);
                    $('#panjang_lb_edit').val(response.panjang_bangunan);
                    $('#lebar_lb_edit').val(response.lebar_bangunan);
                    $('#panjang_lt_edit').val(response.panjang_tanah);
                    $('#lebar_lt_edit').val(response.lebar_tanah);
                    $('#select_hak_tanah_edit').val(response.hak_atas_tanah).trigger('change');
                    $('#select_pbg_edit').val(response.PBG).trigger('change');
                    $('#keterangan_pbg_edit').val(response.Keterangan_PBG);
                    $('#estimasi_biaya_edit').val(formatNumberRupiahEdit(response.perkiraan_biaya_sewa));
                    $('#periode_sewa_edit').val(response.periode_sewa);

                    if (response.sumber_air === "Ada") {
                        $('#radio-air-ada-edit').prop('checked', true);
                    } else if (response.sumber_air === "Tidak Ada") {
                        $('#radio-air-tidak-ada-edit').prop('checked', true);
                    }


                    $('#keterangan_sumber_air_edit').val(response.keterangan_sumber_air);

                    if (response.sumber_listrik === "Ada") {
                        $('#radio-listrik-ada-edit').prop('checked', true);
                    } else if (response.sumber_listrik === "Tidak Ada") {
                        $('#radio-listrik-tidak-ada-edit').prop('checked', true);
                    }

                    $('#keterangan_sumber_listrik_edit').val(response.keterangan_sumber_listrik);
                    $('#keterangan_edit').val(response.Keterangan);

                    $('#pic_edit').val(response.PIC);
                    $('#telephone_edit').val(response.tlp_PIC);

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

            loadExistingAttachments(idBan);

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
            $("#select_kelurahan_edit").html('<option value="">Select sub district</option>');

            var id_city = $(this).val();
            if (id_city !== null && id_city !== '') {

                var selectedCity = document.getElementById('select_kota');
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

        function loadExistingAttachments(dataId) {
            $.ajax({
                type: 'GET',
                url: "{{ url('/get-attachment-pengajuan-objek-by-id') }}",
                data: { 'pengajuan_objek_id': dataId },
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

        // ========================= CLICK SUBMIT EDIT MODAL =========================
        $(document).on('click', '#button_submit_modal_edit', function() {

            let isValid = true;
            event.preventDefault();

            if (!validasiRequiredInput("tgl_waktu_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_jenis_objek_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_bentuk_objek_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_objek_sewa_beli_edit")) isValid = false;

            if (!validasiRequiredInput("txt_alamat_edit")) isValid = false;
            if (!validasiRequiredInput("rt_edit")) isValid = false;
            if (!validasiRequiredInput("rw_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kota_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kecamatan_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_kelurahan_edit")) isValid = false;
            if (!validasiRequiredInput("wilayah_edit")) isValid = false;
            if (!validasiRequiredInput("estimasi_biaya_edit")) isValid = false;
            if (!validasiRequiredInput("periode_sewa_edit")) isValid = false;
            if (!validasiRequiredInput("lokasi_edit")) isValid = false;
            if (!validasiRequiredInput("panjang_lb_edit")) isValid = false;
            if (!validasiRequiredInput("lebar_lb_edit")) isValid = false;
            if (!validasiRequiredInput("panjang_lt_edit")) isValid = false;
            if (!validasiRequiredInput("lebar_lt_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_hak_tanah_edit")) isValid = false;
            if (!validasiRequiredSelect2("select_pbg_edit")) isValid = false;
            if (!validasiRequiredRadio("sumber_air_edit")) isValid = false;
            if (!validasiRequiredRadio("sumber_listrik_edit")) isValid = false;

            if (!validasiRequiredInput("pic_edit")) isValid = false;
            if (!validasiRequiredInput("telephone_edit")) isValid = false;

            if ( isValid ) {

                var tgl_waktu = $('#tgl_waktu_edit').val();
                var bentuk_objek = $('#select_bentuk_objek_edit').val();
                var jenis_objek = $('#select_jenis_objek_edit').val();
                var objek_sewa_beli = $('#select_objek_sewa_beli_edit').val();
                var alamat_lengkap = $('#txt_alamat_edit').val();
                var RT = $('#rt_edit').val();
                var RW = $('#rw_edit').val();
                var kota = $('#select_kota_edit').val();
                var kecamatan = $('#select_kecamatan_edit').val();
                var kelurahan = $('#select_kelurahan_edit').val();
                var wilayah = $('#wilayah_edit').val();
                var lokasi = $('#lokasi_edit').val();
                var panjang_lb = $('#panjang_lb_edit').val();
                var lebar_lb = $('#lebar_lb_edit').val();
                // var luas_bangunan = panjang_lb * lebar_lb;
                var panjang_lt = $('#panjang_lt_edit').val();
                var lebar_lt = $('#lebar_lt_edit').val();
                // var luas_tanah = panjang_lt * lebar_lt;
                var hak_tanah = $('#select_hak_tanah_edit').val();
                var pbg = $('#select_pbg_edit').val();
                var keterangan_pbg = $('#keterangan_pbg_edit').val();
                var estimasi_biaya = $('#estimasi_biaya_edit').val();
                var periode_sewa = $('#periode_sewa_edit').val();
                var keterangan = $('#keterangan_edit').val();

                const selectedRadioSumberAir = document.querySelector(
                    'input[name="sumber_air_edit"]:checked');
                const sumber_air = selectedRadioSumberAir ? selectedRadioSumberAir.value : null;
                var keterangan_sumber_air = $('#keterangan_sumber_air_edit').val();


                const selectedRadioSumberListrik = document.querySelector(
                    'input[name="sumber_listrik_edit"]:checked');
                const sumber_listrik = selectedRadioSumberListrik ? selectedRadioSumberListrik.value : null;
                var keterangan_sumber_listrik = $('#keterangan_sumber_listrik_edit').val();

                var pic = $('#pic_edit').val();
                var telephone = $('#telephone_edit').val();

                const formData = new FormData();
                const files = selectedFilesEdit;

                const fields = {
                    id: idBan,
                    tgl_waktu,
                    bentuk_objek,
                    jenis_objek,
                    objek_sewa_beli,
                    alamat_lengkap,
                    RT,
                    RW,
                    kota,
                    kecamatan,
                    kelurahan,
                    wilayah,
                    lokasi,
                    panjang_lb,
                    lebar_lb,
                    panjang_lt,
                    lebar_lt,
                    hak_tanah,
                    pbg,
                    keterangan_pbg,
                    estimasi_biaya,
                    periode_sewa,
                    sumber_air,
                    keterangan_sumber_air,
                    sumber_listrik,
                    keterangan_sumber_listrik,
                    keterangan,
                    pic,
                    telephone,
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
                    url: "{{ url('/post-edit-pengajuan-objek') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {

                        Swal.fire({
                            title: 'Sedang diproses...',
                            text: 'Mohon tunggu, data Pengajuan sedang disimpan.',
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

                        hideLoading();
                        Swal.fire({
                            icon: 'error',
                            title: "Error",
                            text: error.responseJSON?.message ?? 'Gagal mengirim data Pengajuan Objek.'
                        });

                    }
                });

            }

        });

        // ========================= VIEW DATA =========================
        $(document).on('click', '#view_pengajuan_objek', function() {

            event.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            $('#select_bentuk_objek_view, #select_jenis_objek_view, #select_objek_sewa_beli_view, #select_kota_view, #select_hak_tanah_view, #select_kecamatan_view, #select_pbg_view, #select_kelurahan_view')
            .select2({
                dropdownParent: $('#viewModal'),
                placeholder: {
                    id: '-1',
                    text: 'Select an option'
                },
                multiple: false
            });

            $('#tgl_waktu_view, #select_bentuk_objek_view, #select_jenis_objek_view, #select_objek_sewa_beli_view, #txt_alamat_view, #rt_view, #rw_view, #select_kota_view, #select_kecamatan_view, #select_kelurahan_view, #wilayah_view, #lokasi_view, #panjang_lb_view, #lebar_lb_view, #panjang_lt_view, #lebar_lt_view, #select_hak_tanah_view, #select_pbg_view, #keterangan_pbg_view, #estimasi_biaya_view, #periode_sewa_view, #keterangan_view, #pic_view, #telephone_view').prop('disabled', true);

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-pengajuan-objek-by-id') }}",
                dataType: 'json',
                data: {
                    id: idBan
                },
                success: function(response) {

                    $('#tgl_waktu_view').val(response.tanggal_pengajuan);
                    $('#select_bentuk_objek_view').val(response.bentuk_objek).trigger('change');
                    $('#select_jenis_objek_view').val(response.jenis_objek).trigger('change');
                    $('#select_objek_sewa_beli_view').val(response.sewa_beli).trigger('change');
                    $('#txt_alamat_view').val(response.alamat_lengkap);
                    $('#rt_view').val(response.RT);
                    $('#rw_view').val(response.RW);

                    onChangeSelectCityEdit('{{ route("cities") }}', response.Kota, 'select_kota_view', 'kota');
                    onChangeSelectEdit('{{ route("districts") }}', response.Kota, response.Kecamatan, 'select_kecamatan_view', 'kecamatan');
                    onChangeSelectEdit('{{ route("villages") }}', response.Kecamatan, response.Kelurahan, 'select_kelurahan_view', 'kelurahan');

                    $('#select_kecamatan_view').prop('disabled', true);
                    $('#select_kelurahan_view').prop('disabled', true);

                    $('#wilayah_view').val(response.Wilayah);
                    $('#lokasi_view').val(response.lokasi);
                    $('#panjang_lb_view').val(response.panjang_bangunan);
                    $('#lebar_lb_view').val(response.lebar_bangunan);
                    $('#panjang_lt_view').val(response.panjang_tanah);
                    $('#lebar_lt_view').val(response.lebar_tanah);
                    $('#select_hak_tanah_view').val(response.hak_atas_tanah).trigger('change');
                    $('#select_pbg_view').val(response.PBG).trigger('change');
                    $('#keterangan_pbg_view').val(response.Keterangan_PBG);
                    $('#estimasi_biaya_view').val(formatNumberRupiahEdit(response.perkiraan_biaya_sewa));
                    $('#periode_sewa_view').val(response.periode_sewa);

                    if (response.sumber_air === "Ada") {
                        $('#radio-air-ada-view').prop('checked', true);
                    } else if (response.sumber_air === "Tidak Ada") {
                        $('#radio-air-tidak-ada-view').prop('checked', true);
                    }

                    $('#keterangan_sumber_air_view').val(response.keterangan_sumber_air);

                    if (response.sumber_listrik === "Ada") {
                        $('#radio-listrik-ada-view').prop('checked', true);
                    } else if (response.sumber_listrik === "Tidak Ada") {
                        $('#radio-listrik-tidak-ada-view').prop('checked', true);
                    }

                    $('#keterangan_sumber_listrik_view').val(response.keterangan_sumber_listrik);

                    $('#keterangan_view').val(response.Keterangan);
                    $('#pic_view').val(response.PIC);
                    $('#telephone_view').val(response.tlp_PIC);

                    if ( response.status_pengajuan == 2 ) {

                        $('#label_alasan').removeAttr('hidden');
                        $('#alasan_view_container').removeAttr('hidden');
                        $('#alasan_view').val(response.reject_reason);

                    } else {

                        $('#label_alasan').attr('hidden', true);
                        $('#alasan_view_container').attr('hidden', true);

                    }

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

            loadAttachmentsPreview(idBan);

            window.openFullscreenImage = openFullscreenImage;

        });

        function loadAttachmentsPreview(dataId) {

            $.ajax({
                type: 'GET',
                url: "{{ url('/get-attachment-pengajuan-objek-by-id') }}",
                data: { 'pengajuan_objek_id': dataId },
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

        // ========================= CLICK BUTTON APPROVE =========================
        $(document).on('click', '#button_approve_modal_view', function() {

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data Pengajuan Objek akan disetujui.",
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
                        url: "{{ url('/post-approve-pengajuan-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idBan,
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
                                text: error.responseJSON?.message ?? 'Gagal mengirim data Pengajuan Objek.'
                            });

                        }
                    });

                }

            });

        });

        // ========================= CLICK BUTTON REJECT =========================
        $(document).on('click', '#button_reject_modal_view', async function() {


            const { value: reason, isConfirmed } = await Swal.fire({
                title: "Alasan Ditolak",
                inputLabel: "Masukkan alasan mengapa Pengajuan Objek ini ditolak!",
                input: "textarea",
                showCancelButton: true,
                cancelButtonText: "Kembali",
                confirmButtonText: "Submit",
                confirmButtonColor: "#d33",
            });

            if (isConfirmed) {
                if (reason) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/post-reject-pengajuan-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idBan,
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
                                text: error.responseJSON?.message ?? 'Gagal mengirim data Pengajuan Objek.'
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Alasan Wajib Diisi',
                        text: 'Untuk melanjutkan proses Reject, alasan wajib diisi!',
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

        // ========================= CLICK BUTTON DELETE =========================
        $('.button_delete').on('click', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            Swal.fire({
                icon: "question",
                title: "Hapus Pengajuan",
                text: "Apakah Anda yakin ingin menghapus data Pengajuan Objek ini?",
                showCancelButton: true,
                cancelButtonText: "Kembali",
                confirmButtonText: "Ya, Hapus!",
                confirmButtonColor: "#d33",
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
                        url: "{{ url('/post-delete-pengajuan-objek') }}",
                        dataType: 'json',
                        data: {
                            id: idBan,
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
                                text: error.responseJSON.message ??
                                    'Failed submit change password request',
                                target: document.getElementById('dialog_add'),
                                showConfirmButton: true,
                                confirmButtonColor: "#c1141b",
                                customClass: {
                                    confirmButton: 'custom-confirm-button-swal'
                                },
                            });
                            $(".submitAdd").prop('disabled', false);
                        },
                    });

                }

            });

        });


    </script>

</x-app-layout>
