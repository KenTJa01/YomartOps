<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen pt-[35px] transition-transform -translate-x-full bg-batman-950 lg:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 bg-batman-950 flex flex-col justify-between">
        <div class="flex flex-col no-scrollbar overflow-y-auto mx-0">
            <a href="https://flowbite.com/" class="flex mb-5 mx-auto">
                <img src="{{ asset('svg/logo-yomart-ops-landscape.svg') }}" class="h-6 me-3 sm:h-7"
                    alt="Flowbite Logo" />
            </a>
            <div class="overflow-y-auto no-scrollbar flex flex-col mt-[18px]">

                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-3 rounded-lg text-white bg-batman-950 focus:bg-batman-800 hover:bg-batman-800 {{ Request::routeIs('dashboard') ? '!bg-batman-800' : '' }}">
                            <img src="{{ asset('svg/home.svg') }}" class="w-5 h-5" />
                            <span class="ms-3 text-sm">Dashboard</span>
                        </a>
                    </li>
                    @foreach ($sidebarMenus as $menuId => $menu)

                        @if ( $menu['menu_name'] == "Kelola Toko")

                            <li>
                                <a href="{{ url($menu['menu_url']) }}"
                                    class="flex items-center p-3 rounded-lg text-white bg-batman-950 focus:bg-batman-800 hover:bg-batman-800 {{ Request::routeIs($menu['menu_name']) ? '!bg-batman-800' : '' }}">
                                    <img src="{{ asset('svg/' . $menu['menu_icon']) }}" class="w-5 h-5" />
                                    <span class="ms-3 text-sm">{{ $menu['menu_name'] }}</span>
                                </a>
                            </li>

                        @else

                            <li>
                                <button type="button"
                                    class="flex items-center w-full p-3 text-base text-white transition duration-75 rounded-lg group bg-batman-950 focus:bg-batman-800 hover:bg-batman-800"
                                    aria-controls="dropdown-{{ Str::slug($menu['menu_name'], '-') }}"
                                    data-collapse-toggle="dropdown-{{ Str::slug($menu['menu_name'], '-') }}">

                                    <img src="{{ asset('svg/' . $menu['menu_icon']) }}" class="w-5 h-5" aria-hidden="true" />
                                    <span class="flex-1 ms-3 text-left whitespace-nowrap text-sm">{{ $menu['menu_name'] }}</span>

                                    <svg class="w-3 h-3 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 4 4 4-4" />
                                    </svg>
                                </button>

                                <ul id="dropdown-{{ Str::slug($menu['menu_name'], '-') }}"
                                    class="hidden py-2 space-y-2 text-sm">
                                    @foreach ($menu['submenus'] as $submenu)

                                        @if ( $submenu['name'] != "Kelola Lokasi Internal" && $submenu['name'] != "Kelola Lokasi Eksternal" )
                                            <li>
                                                <a href="{{ url($submenu['url']) }}" class="flex items-center w-full p-3 text-white transition duration-75 rounded-lg pl-8 group hover:bg-batman-800 {{ Request::is(ltrim($submenu['url'], '/')) ? 'bg-batman-900' : '' }}">
                                                    <img src="{{ asset('svg/' . $submenu['submenu_icon']) }}" class="w-[17px] h-[17px] mr-2" />
                                                    {{ $submenu['name'] }}
                                                </a>
                                            </li>
                                        @endif

                                    @endforeach
                                </ul>
                            </li>

                        @endif


                    @endforeach



                    {{-- <div id="dropdown-cta" class="p-4 rounded-lg bg-batman-300" role="alert">
                        <div class="flex items-center mb-3">
                            <span
                                class="bg-orange-100 text-orange-800 text-sm font-semibold me-2 px-2.5 py-0.5 rounded-md ">1TCS</span>
                            <button type="button"
                                class="ms-auto -mx-1.5 -my-1.5 bg-batman-50 inline-flex justify-center items-center w-6 h-6 text-batman-900 rounded-lg focus:ring-2 focus:ring-batman-400 p-1 hover:bg-batman-200 "
                                data-dismiss-target="#dropdown-cta" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg class="w-2.5 h-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                </svg>
                            </button>
                        </div>
                        <p class="mb-3 text-sm text-batman-800 ">
                            Preview the new Flowbite dashboard navigation! You can turn the new navigation off for a
                            limited time in your profile.
                        </p>
                        <a class="text-sm text-batman-800 underline font-medium hover:text-batman-900" href="#">Turn new
                            navigation off</a>
                    </div> --}}

                </ul>
            </div>
        </div>

        <footer class="">
            <div class="w-full max-w-screen-xl mx-auto p-2 md:py-4">
                <span class="block text-xs text-white sm:text-center ">© 1TCS 2025. All rights reserved.</span>
            </div>
        </footer>
    </div>
</aside>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Cari semua submenu
    document.querySelectorAll("#logo-sidebar ul ul li a").forEach(function (submenuLink) {
        if (submenuLink.classList.contains("bg-batman-900")) {
            // Kalau submenu ini aktif, buka parent dropdown-nya
            let parentUl = submenuLink.closest("ul[id^='dropdown-']");
            if (parentUl) {
                parentUl.classList.remove("hidden"); // tampilkan dropdown
                // Tambahkan style aktif ke tombol induknya
                let parentButton = document.querySelector(
                    "button[data-collapse-toggle='" + parentUl.id + "']"
                );
                if (parentButton) {
                    parentButton.classList.add("bg-batman-900");
                }
            }
        }
    });
});
</script>
