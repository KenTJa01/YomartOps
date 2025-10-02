<nav class="sticky z-30 w-[100%] bg-white border border-batman-50 rounded-lg shadow-sm">
    <div class="px-3 py-4 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                    type="button"
                    class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 ">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-5 h-5 md:w-6 md:h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                <a href="https://flowbite.com" class="flex ms-2 md:me-24">
                    <img src="{{ asset('svg/logo-yomart-ops-landscape-dark.svg') }}"
                        class="w-[130px] md:w-[150px] h-auto" alt="Yomart Ops Logo" />
                </a>
            </div>

            <div class="flex items-center">
                <div class="flex items-center ms-3">

                    <button id="dropdownAvatarNameButton" data-dropdown-toggle="dropdownAvatarName"
                        class="flex items-center text-sm pe-1 font-medium text-gray-600 rounded-full hover:text-blue-600 md:me-0 focus:ring-4 focus:ring-gray-100"
                        type="button">
                        <span class="sr-only">Open user menu</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="mr-2 bi bi-person-circle" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                        <span class="hidden sm:inline">{{ Auth::user()->username }}</span>
                        <svg class="w-2.5 h-2.5 ms-2 hidden sm:inline" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div id="dropdownAvatarName"
                        class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-md border-batman-200 w-44">
                        <div class="px-4 py-3 text-sm text-gray-900">
                            <div class="font-medium ">{{ Auth::user()->username }}</div>
                            <div class="truncate">{{ Auth::user()->name }}</div>
                        </div>
                        <ul class="py-2 text-sm text-gray-700 "
                            aria-labelledby="dropdownInformdropdownAvatarNameButtonationButton">
                            <li>
                                <a data-modal-target="authentication-modal" data-modal-toggle="authentication-modal" class="block px-4 py-2 hover:bg-gray-100">Change Password</a>
                            </li>
                        </ul>
                        <div class="py-2">
                            <form id="logout-form" action="/logout" method="post">
                                @csrf
                                <button id="button_logout" type="button"
                                    class="block px-4 py-2 w-full text-left text-sm text-ironman-600 hover:bg-ironman-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</nav>

<div id="authentication-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

    <!-- ✅ BACKDROP BLUR -->
    <div class="absolute inset-0 bg-dark/5 backdrop-blur-xs w-full" data-modal-hide="authentication-modal"></div>

    <div class="relative p-4 w-full max-w-md max-h-full">

        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900">
                    Change your Password
                </h3>
                <button type="button" id="button_close_modal_change_password" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="authentication-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <form class="space-y-4" action="#">
                    <div>
                        <label for="new_password" class="block mb-2 text-sm font-medium text-gray-900">New Password</label>
                        <div class="relative flex-1">
                            <input type="password"
                                id="new_password"
                                class="py-2.5 sm:py-3 px-4 block w-full border-gray-300 rounded-md sm:text-sm text-xs focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                            <button type="button" id="toggle-password-visibility-new-password" class="absolute top-1/2 right-3 -translate-y-1/2 hover:text-gray-700">
                                <svg id="eye-icon-new-password" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password" class="block mb-2 text-sm font-medium text-gray-900">Confirm Password</label>
                        <div class="relative flex-1">
                            <input type="password"
                                id="confirm_password"
                                class="py-2.5 sm:py-3 px-4 block w-full border-gray-300 rounded-md sm:text-sm text-xs focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                            <button type="button" id="toggle-password-visibility-confirm-password" class="absolute top-1/2 right-3 -translate-y-1/2 hover:text-gray-700">
                                <svg id="eye-icon-confirm-password" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" id="button_change_password" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

    window.addEventListener('load', function() {
        if (typeof $ !== 'undefined') {

            $(document).ready(function() {

                // AJAX CSRF setup
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // Toggle show/hide password
                const newPasswordInput = document.getElementById("new_password");
                const toggleBtnNewPass = document.getElementById("toggle-password-visibility-new-password");
                const eyeIconNewPass = document.getElementById("eye-icon-new-password");

                toggleBtnNewPass.addEventListener("click", () => {
                    const type = newPasswordInput.getAttribute("type") === "password" ? "text" : "password";
                    newPasswordInput.setAttribute("type", type);

                    // Ganti ikon (optional)
                    if (type === "text") {
                        eyeIconNewPass.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.978 9.978 0 013.042-4.568M6.1 6.1C7.672 5.072 9.757 4.5 12 4.5c4.478 0 8.27 2.944 9.544 7a9.973 9.973 0 01-4.287 5.368M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                        `;
                    } else {
                        eyeIconNewPass.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        `;
                    }
                });

                // Toggle show/hide password
                const confirmPasswordInput = document.getElementById("confirm_password");
                const toggleBtnConfirmPass = document.getElementById("toggle-password-visibility-confirm-password");
                const eyeIconConfirmPass = document.getElementById("eye-icon-confirm-password");

                toggleBtnConfirmPass.addEventListener("click", () => {
                    const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password";
                    confirmPasswordInput.setAttribute("type", type);

                    // Ganti ikon (optional)
                    if (type === "text") {
                        eyeIconConfirmPass.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.978 9.978 0 013.042-4.568M6.1 6.1C7.672 5.072 9.757 4.5 12 4.5c4.478 0 8.27 2.944 9.544 7a9.973 9.973 0 01-4.287 5.368M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                        `;
                    } else {
                        eyeIconConfirmPass.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        `;
                    }
                });

                $(document).on('click', '#button_close_modal_change_password', function(event) {

                    $('#new_password').val('');
                    $('#confirm_password').val('');

                });

                $(document).on('click', '#button_change_password', function(event) {

                    event.preventDefault();
                    var new_password = $('#new_password').val();
                    var confirm_password = $('#confirm_password').val();

                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/post-change-password') }}",
                        dataType: 'json',
                        data: {
                            new_password: new_password,
                            confirm_password: confirm_password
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
                                    document.getElementById('button_close_modal_change_password').click();
                                },
                            });
                        },
                        error: function(error) {

                            console.log(error.responseJSON);
                            Swal.fire({
                                icon: 'error',
                                title: "Error",
                                text: error.responseJSON.message ?? 'Failed submit user request',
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

                // ========================= CLICK BUTTON LOGOUT =========================
                $('#button_logout').on('click', function(e) {

                    e.preventDefault();

                    Swal.fire({
                        icon: "question",
                        title: "Logout",
                        text: "Are youm sure want to quit from this website?",
                        showCancelButton: true,
                        confirmButtonText: "Yes, Logout!",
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

                            $('#logout-form').submit();

                        }

                    });

                });
            });
        } else {
            console.error('jQuery is not loaded.');
        }
    });

</script>
