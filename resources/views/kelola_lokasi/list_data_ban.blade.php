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
    </style>

    <div class="rounded-lg">

        <div class="bg-white border border-batman-50 rounded-lg p-4 shadow-sm flex flex-col">
            <div class="flex items-center">
                <button id="button_new" type="button"
                    class="flex items-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 focus:outline-none">
                    <img src="{{ asset('svg/plus.svg') }}" class="w-3 h-3 me-2" alt="Plus Icon">
                    Tambah
                </button>
                <span class="text-lg ml-2 font-semibold text-batman-900">Data BAN</span>
            </div>

            <hr class="my-4">


            <div class="relative overflow-x-auto sm:rounded-lg">
                <table class="tableData w-full text-sm text-left rtl:text-right text-batman-900" id="tableData">
                    <thead class="text-sm text-white uppercase bg-batman-900">
                        <tr>
                            <th>ID</th>
                            <th scope="col" class="top_left_tableData px-6 py-5 !pl-[15px] border-t-0 border-l-0" style="width: 90px">No.
                            </th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">No. BAN</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">No. Objek</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">Jenis BAN</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">Lokasi</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">Sewa/Beli</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">Bentuk Objek Sewa</th>
                            <th scope="col" class="px-6 py-5 !pl-[25px] border-t-0">Status</th>
                            <th scope="col" class="top_right_tableData border-t-0 border-r-0"
                                style="width: 90px !important;">
                                <img src="{{ asset('svg/action.svg') }}" class="w-5 h-5 m-auto">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th class="bottom_left_tableData"></th>
                            <th>No. BAN</th>
                            <th>No. Objek</th>
                            <th>Jenis BAN</th>
                            <th>Lokasi</th>
                            <th>Sewa/Beli</th>
                            <th>Bentuk Objek Sewa</th>
                            <th>Status</th>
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

            @if (!empty($can_view) && count($can_view) > 0)
                <li>
                    <a href="#" id="view_ban"
                        class="button_edit_dropdown flex block px-4 py-2 text-gray-500 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor"
                            class="mt-[2px] mr-3 bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path
                                d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        View
                    </a>
                </li>
            @endif


            <li class="export_content">
                <button class="button_export flex block px-4 py-2 w-full text-gray-500 hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="mt-[2px] mr-3 bi bi-arrow-down-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v5.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293z"/>
                    </svg>
                    Export PDF
                </button>
            </li>

            @if (!empty($can_cancel) && count($can_cancel) > 0)
                <li class="cancel_content">
                    <button
                        class="button_cancel flex block px-4 py-2 w-full text-gray-500 hover:bg-red-100 hover:text-red-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                            class="mt-[2px] mr-3 bi bi-x-circle-fill" viewBox="0 0 16 16">
                            <path
                                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z" />
                        </svg>
                        Cancel
                    </button>
                </li>
            @endif
        </ul>
    </div>

    <script>
        // ========================= GLOBAL SETUP CSRF =========================
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let idBan = null;

        $(document).ready(function() {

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

                        $.ajax({
                            type: 'GET',
                            url: "{{ url('/get-ban-status-cancel') }}",
                            dataType: 'json',
                            data: {
                                id_ban: idBan,
                            },
                            success: function(response) {

                                if (response == 1) {
                                    $(".cancel_content").attr("hidden", true);
                                } else {
                                    $(".cancel_content").removeAttr("hidden");
                                }
                            },
                        });

                        e.preventDefault();

                        // Kalau klik tombol yang sama dan dropdown sedang terbuka => TUTUP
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

                        $("#view_ban").attr("href", "/data_ban/view/" + idBan);

                        dropdown.classList.remove("hidden");
                        currentTrigger = trigger;
                        isDropdownOpen = true;
                        return;
                    }

                    // Klik di luar dropdown
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.add("hidden");
                        currentTrigger = null;
                        isDropdownOpen = false;
                    }
                });

                // Jika scroll, tutup dropdown
                window.addEventListener("scroll", function() {
                    dropdown.classList.add("hidden");
                    currentTrigger = null;
                    isDropdownOpen = false;
                }, true);
            }

            // Jalankan setelah draw DataTables
            $('#tableData').on('draw.dt', function() {
                setupGlobalDropdown();
            });

            setupGlobalDropdown();

        });

        // ========================= DATATABLE =========================
        function dataTable() {
            if ($.fn.DataTable.isDataTable('#tableData')) {
                $('#tableData').DataTable().clear().destroy(); // optional jika mau re-init total
            }

            $('#tableData tfoot th').each(function(i) {
                var header_name = $('#tableData thead th').eq($(this).index()).text();
                var title = header_name.toLowerCase().replace(/\s+/g, "_");

                if (i != 0 && i != 1 && i != 9) {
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
                ajax: {
                    type: 'GET',
                    url: `{{ route('get-ban-list-datatable') }}`,
                    data: {},
                },
                columns: [
                    {
                        data: 'id', // id asli dari DB
                        name: 'id',
                        visible: false // jangan ditampilkan di tabel
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nomor_ban',
                        name: 'nomor_ban',
                    },
                    {
                        data: 'no_objek',
                        name: 'no_objek',
                    },
                    {
                        data: 'jenis_ban',
                        name: 'jenis_ban',
                    },
                    {
                        data: 'lokasi',
                        name: 'lokasi',
                    },
                    {
                        data: 'sewa_beli',
                        name: 'sewa_beli',
                    },
                    {
                        data: 'bentuk_objek_sewa',
                        name: 'bentuk_objek_sewa',
                    },
                    {
                        data: 'status',
                        name: 'status',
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
                    [0, 'desc'] // 🔑 urut berdasarkan kolom "id" DESC
                ],
                columnDefs: [{
                    className: "dt-center border border-batman-100",
                    targets: [1, 2, 3, 4, 5, 6, 7, 8, 9] // kolom id (0) ga usah ditarget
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

        // ========================= CLICK BUTTON TAMBAH =========================
        $(document).on('click', '#button_new', function() {

            window.location.href = '/kelola_lokasi/form_data_ban';

        });

        // ========================= CLICK BUTTON CANCEL =========================
        $('.button_cancel').on('click', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            Swal.fire({
                icon: "question",
                title: "Cancelation",
                text: "Apakah Anda yakin ingin membatalkan data BAN ini?",
                showCancelButton: true,
                cancelButtonText: "Back",
                confirmButtonText: "Ya, Batalkan!",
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
                        url: "{{ url('/post-cancel-ban') }}",
                        dataType: 'json',
                        data: {
                            id_ban: idBan,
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

        // ========================= CLICK BUTTON EXPORT =========================
        $('.button_export').on('click', function(e) {

            e.preventDefault();
            const dropdown = document.getElementById("globalDropdownMenu");
            dropdown.classList.add("hidden");

            Swal.fire({
                icon: "question",
                title: "Export Data",
                text: "Apakah Anda yakin ingin mengunduh data ini sebagai File PDF?",
                showCancelButton: true,
                cancelButtonText: "Back",
                confirmButtonText: "Ya, Export!",
                confirmButtonColor: "#2563EB",
                position: 'top-center',
                customClass: {
                    popup: 'custom-popup-swal'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
            }).then((result) => {

                if (result.isConfirmed) {

                    e.preventDefault();

                    let id = idBan;
                    let url = "/ban/" + id + "/export-pdf";

                    // Buka PDF di tab baru (lebih enak kalau mau langsung print)
                    window.open(url, "_blank");

                    // $.ajax({
                    //     type: 'POST',
                    //     url: "{{ url('/post-export-ban') }}",
                    //     dataType: 'json',
                    //     data: {
                    //         id_ban: idBan,
                    //     },
                    //     success: function(response) {

                    //         console.log(response);
                    //         return;

                    //         return Swal.fire({
                    //             title: response.title,
                    //             text: response.message,
                    //             timer: 5000,
                    //             icon: "success",
                    //             timerProgressBar: true,
                    //             showConfirmButton: true,
                    //             confirmButtonColor: "#333333",
                    //             customClass: {
                    //                 confirmButton: 'custom-confirm-button-swal'
                    //             },
                    //             willClose: () => {
                    //                 if (typeof response.route !== "undefined") {
                    //                     window.location.href = response.route;
                    //                 }
                    //             },
                    //         });

                    //     },
                    //     error: function(xhr) {
                    //         // tangkap response JSON kalau ada
                    //         let res = xhr.responseJSON;
                    //         if (res && res.message) {
                    //             alert(res.message);
                    //         } else {
                    //             alert("Terjadi error tidak terduga.");
                    //             console.error(xhr.responseText);
                    //         }
                    //     }
                    // });

                }

            });

        });
    </script>

</x-app-layout>
