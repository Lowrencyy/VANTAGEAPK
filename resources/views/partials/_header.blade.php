<header class="app-header flex items-center px-4 gap-3">
    <!-- Sidenav Menu Toggle Button -->
    <button id="button-toggle-menu" class="nav-link p-2" type="button">
        <span class="sr-only">Menu Toggle Button</span>
        <span class="flex items-center justify-center h-6 w-6">
            <i class="mgc_menu_line text-xl"></i>
        </span>
    </button>

    <!-- Topbar Brand Logo -->
    <a href="{{ url('/') }}" class="logo-box">
        <!-- Light Brand Logo -->
        <div class="logo-light">
            <img src="{{ asset('assets/images/logo-light.png') }}" class="logo-lg h-6" alt="Light logo">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>

        <!-- Dark Brand Logo -->
        <div class="logo-dark">
            <img src="{{ asset('assets/images/logo-dark.png') }}" class="logo-lg h-6" alt="Dark logo">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>
    </a>

    <!-- Topbar Search Modal Button -->
    <button type="button"
            data-fc-type="modal"
            data-fc-target="topbar-search-modal"
            class="nav-link p-2 me-auto">
        <span class="sr-only">Search</span>
        <span class="flex items-center justify-center h-6 w-6">
            <i class="mgc_search_line text-2xl"></i>
        </span>
    </button>

    <!-- Fullscreen Toggle Button -->
    <div class="md:flex hidden">
        <button data-toggle="fullscreen" type="button" class="nav-link p-2">
            <span class="sr-only">Fullscreen Mode</span>
            <span class="flex items-center justify-center h-6 w-6">
                <i class="mgc_fullscreen_line text-2xl"></i>
            </span>
        </button>
    </div>

    <!-- Notification Bell Button -->
    <div class="relative md:flex hidden">
        <!-- ✅ trigger -->
        <button data-fc-type="dropdown"
                data-fc-placement="bottom-end"
                type="button"
                class="nav-link p-2 fc-dropdown">
            <span class="sr-only">View notifications</span>
            <span class="flex items-center justify-center h-6 w-6">
                <i class="mgc_notification_line text-2xl"></i>
            </span>
        </button>

        <!-- ✅ menu -->
        <div class="fc-dropdown fc-dropdown-open:opacity-100 hidden opacity-0 w-80 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg">
            <div class="p-2 border-b border-dashed border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h6 class="text-sm">Notification</h6>
                    <a href="javascript:void(0);" class="text-gray-500 underline">
                        <small>Clear All</small>
                    </a>
                </div>
            </div>

            <div class="p-4 h-80" data-simplebar>
                <h5 class="text-xs text-gray-500 mb-2">Today</h5>

                <a href="javascript:void(0);" class="block mb-4">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="flex justify-center items-center h-9 w-9 rounded-full text-white bg-primary">
                                    <i class="mgc_message_3_line text-lg"></i>
                                </div>
                            </div>
                            <div class="flex-grow truncate ms-2">
                                <h5 class="text-sm font-semibold mb-1">
                                    Datacorp
                                    <small class="font-normal text-gray-500 ms-1">1 min ago</small>
                                </h5>
                                <small class="noti-item-subtitle text-muted">Caleb Flakelar commented on Admin</small>
                            </div>
                        </div>
                    </div>
                </a>

                <h5 class="text-xs text-gray-500 mb-2">Yesterday</h5>

                <a href="javascript:void(0);" class="block">
                    <div class="card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <img src="{{ asset('assets/images/users/avatar-4.jpg') }}" class="rounded-full h-9 w-9" alt="">
                            </div>
                            <div class="flex-grow truncate ms-2">
                                <h5 class="text-sm font-semibold mb-1">Karen Robinson</h5>
                                <small class="noti-item-subtitle text-muted">Wow ! this admin looks good and awesome design</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <a href="javascript:void(0);" class="p-2 border-t border-dashed border-gray-200 dark:border-gray-700 block text-center text-primary underline font-semibold">
                View All
            </a>
        </div>
    </div>

    <!-- Light/Dark Toggle Button -->
    <div class="flex">
        <button id="light-dark-mode" type="button" class="nav-link p-2">
            <span class="sr-only">Light/Dark Mode</span>
            <span class="flex items-center justify-center h-6 w-6">
                <i class="mgc_moon_line text-2xl"></i>
            </span>
        </button>
    </div>

    <!-- ✅ Profile Dropdown (smaller circle + bigger dropdown + settings) -->
    @php
        $u = auth()->user();
        $fullName = $u?->name ?? 'Employee User';
        $parts = preg_split('/\s+/', trim($fullName));
        $first = $parts[0] ?? 'E';
        $last = $parts[count($parts)-1] ?? $first;
        $initials = strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));

        // ✅ palitan kung ano column mo talaga (example: employee_image, profile_picture, avatar)
        $photo = $u?->profile_photo;
        $hasPhoto = !empty($photo);
    @endphp

    <div class="relative">
        <!-- ✅ trigger (same size as other icons) -->
        <button data-fc-type="dropdown"
                data-fc-placement="bottom-end"
                type="button"
                class="nav-link fc-dropdown p-0">
            @if($hasPhoto)
                <img src="{{ asset($photo) }}"
                     alt="user-image"
                     class="rounded-full h-9 w-9 object-cover ring-1 ring-gray-200 dark:ring-gray-700">
            @else
                <div class="h-9 w-9 rounded-full bg-primary/15 text-primary flex items-center justify-center font-bold text-xs select-none ring-1 ring-gray-200 dark:ring-gray-700">
                    {{ $initials }}
                </div>
            @endif
        </button>

        <!-- ✅ menu (bigger dropdown) -->
        <div class="fc-dropdown fc-dropdown-open:opacity-100 hidden opacity-0
                    w-72 z-50 transition-[margin,opacity] duration-300 mt-2
                    bg-white shadow-xl border rounded-xl p-2
                    border-gray-200 dark:border-gray-700 dark:bg-gray-800">

            <!-- Header -->
            <div class="px-3 py-3 flex items-center gap-3">
                @if($hasPhoto)
                    <img src="{{ asset($photo) }}" class="h-10 w-10 rounded-full object-cover" alt="user">
                @else
                    <div class="h-10 w-10 rounded-full bg-primary/15 text-primary flex items-center justify-center font-bold text-sm select-none">
                        {{ $initials }}
                    </div>
                @endif

                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">
                        {{ $fullName }}
                    </p>
                    <p class="text-[12px] text-slate-500 dark:text-slate-400 truncate">
                        {{ $u?->email }}
                    </p>
                </div>
            </div>

            <hr class="my-2 -mx-2 border-gray-200 dark:border-gray-700">

            <!-- Quick links -->
            <a class="flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                      dark:text-gray-300 dark:hover:bg-gray-700"
               href="{{ url('/profile') }}">
                <i class="mgc_user_3_line me-2 text-lg"></i>
                <span>My Profile</span>
            </a>

            <!-- Account Settings -->
            <div class="mt-1">
                <p class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">
                    Account Settings
                </p>

                <a class="flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                          dark:text-gray-300 dark:hover:bg-gray-700"
                   href="{{ url('/profile/edit') }}">
                    <i class="mgc_edit_line me-2 text-lg"></i>
                    <span>Update Profile</span>
                </a>

                <a class="flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                          dark:text-gray-300 dark:hover:bg-gray-700"
                   href="{{ url('/profile/password') }}">
                    <i class="mgc_lock_line me-2 text-lg"></i>
                    <span>Change Password</span>
                </a>

                <a class="flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                          dark:text-gray-300 dark:hover:bg-gray-700"
                   href="{{ url('/profile/security') }}">
                    <i class="mgc_shield_line me-2 text-lg"></i>
                    <span>Security &amp; Privacy</span>
                </a>

                <a class="flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                          dark:text-gray-300 dark:hover:bg-gray-700"
                   href="{{ url('/help') }}">
                    <i class="mgc_information_line me-2 text-lg"></i>
                    <span>Help &amp; Support</span>
                </a>
            </div>

            <hr class="my-2 -mx-2 border-gray-200 dark:border-gray-700">

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left flex items-center py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100
                               dark:text-gray-300 dark:hover:bg-gray-700">
                    <i class="mgc_exit_line me-2 text-lg"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</header>
