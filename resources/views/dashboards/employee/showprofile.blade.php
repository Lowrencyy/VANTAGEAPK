<x-dashlayout>
    @php
        /**
         * ✅ Leave data (fallback)
         * Replace mo later galing DB/controller.
         */
        $leave = $leave ?? [
            'vacation'    => ['total' => 12, 'used' => 3],
            'sick'        => ['total' => 12, 'used' => 1],
            'emergency'   => ['total' => 3,  'used' => 0],
            'parental'    => ['total' => 7,  'used' => 2],
            'bereavement' => ['total' => 3,  'used' => 0],
        ];

        $calc = function ($row) {
            $total = (int)($row['total'] ?? 0);
            $used  = (int)($row['used'] ?? 0);
            $available = max($total - $used, 0);
            // percent = available portion (0-100)
            $percent = $total > 0 ? round(($available / $total) * 100) : 0;
            return compact('total', 'used', 'available', 'percent');
        };

        $vl = $calc($leave['vacation'] ?? []);
        $sl = $calc($leave['sick'] ?? []);
        $el = $calc($leave['emergency'] ?? []);
        $pl = $calc($leave['parental'] ?? []);
        $bl = $calc($leave['bereavement'] ?? []);



            $first = $user->first_name ?? '';
    $last  = $user->last_name ?? '';
    $initials = strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));

    // palitan mo 'profile_photo' depende sa column mo (ex: profile_photo_path, avatar, photo)
    $photo = $user->profile_photo ?? null;

    // optional: random-ish color based on name (para hindi pare-pareho)
    $hash = crc32(($first.$last) ?: 'user');
    $bgClasses = ['bg-indigo-600','bg-emerald-600','bg-rose-600','bg-amber-600','bg-sky-600','bg-purple-600'];
    $bgClass = $bgClasses[$hash % count($bgClasses)];
    @endphp

    <div class="flex wrapper">
        <div class="page-content w-full">
            <main class="flex-grow p-6">

                <!-- Page Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">My Profile</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Manage your personal information and view your performance
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button"
                                class="btn border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                                <i class="mgc_download_line me-1"></i>
                                Export Profile
                            </button>
                            <button type="button" class="btn bg-primary text-white hover:bg-primary/90">
                                <i class="mgc_edit_line me-1"></i>
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Profile Overview -->
                <div class="grid lg:grid-cols-3 gap-6 mb-6 items-stretch">

                    <!-- Left: Profile Card -->
                    <div class="lg:col-span-1">
                        <div class="card h-full flex flex-col">
                            <div class="p-6 flex-1">

                                <!-- Profile Photo -->
                                <div class="text-center mb-4">
                                   <div class="relative inline-block">
    @if($photo)
        <img
            src="{{ asset('storage/'.$photo) }}"
            alt="Profile"
            class="w-28 h-28 rounded-full border-4 border-white dark:border-slate-800 shadow-lg object-cover"
        >
    @else
        <div
            class="w-28 h-28 rounded-full border-4 border-white dark:border-slate-800 shadow-lg flex items-center justify-center {{ $bgClass }} text-white"
        >
            <span class="text-3xl font-extrabold tracking-wide">
                {{ $initials ?: 'U' }}
            </span>
        </div>
    @endif

    <button type="button"
        class="absolute bottom-0 right-0 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center hover:bg-primary/90 shadow-lg"
        aria-label="Change photo">
        <i class="mgc_camera_line text-sm"></i>
    </button>
</div>
                                    <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-slate-100">{{ $user->name }}</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->position }}</p>
                                    <div
                                        class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs dark:bg-emerald-500/10 dark:text-emerald-300">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                        Active
                                    </div>
                                </div>

                                <!-- Quick Stats -->
                                <div class="border-t border-slate-200 dark:border-slate-700 pt-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Employee ID</span>
                                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->id }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Department</span>
                                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->department }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Joined Date</span>
                                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->join_date }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Employment Type</span>
                                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->employment_type }}</span>
                                    </div>
                                </div>

                                <!-- Contact Info -->
                                <div class="border-t border-slate-200 dark:border-slate-700 pt-4 mt-4 space-y-3">
                                    <h5 class="text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wide mb-3 mt-4">
                                        Contact Information
                                    </h5>

                                    <div class="flex items-start gap-3">
                                        <i class="mgc_mail_line text-slate-400 mt-0.5"></i>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
                                            <p class="text-sm text-slate-900 dark:text-slate-100 truncate">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <i class="mgc_phone_line text-slate-400 mt-0.5"></i>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Phone</p>
                                            <p class="text-sm text-slate-900 dark:text-slate-100">Please Edit this on edit profile by employee</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <i class="mgc_location_line text-slate-400 mt-0.5"></i>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Location</p>
                                            <p class="text-sm text-slate-900 dark:text-slate-100">
                                                {{ $user->location }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Social Links -->
                                <div class="border-t border-slate-200 dark:border-slate-700 pt-4 mt-4">
                                    <h5 class="text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wide mb-3 mt-4">
                                        Social Links
                                    </h5>

                                    <div class="grid grid-cols-4 gap-2">
                                        <a href="#"
                                            class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#0077B5]/10 text-[#0077B5] hover:bg-[#0077B5] hover:text-white transition-all"
                                            title="LinkedIn">
                                            <i class="mgc_linkedin_line text-lg"></i>
                                        </a>

                                        <a href="#"
                                            class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white transition-all"
                                            title="WhatsApp">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                            </svg>
                                        </a>

                                        <a href="#"
                                            class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#0088cc]/10 text-[#0088cc] hover:bg-[#0088cc] hover:text-white transition-all"
                                            title="Telegram">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.562 8.161c-.18.717-1.958 9.218-2.77 12.233-.344 1.277-.677 1.704-1.113 1.745-.945.087-1.662-.626-2.576-1.226-1.429-.939-2.237-1.524-3.625-2.441-1.605-1.06-.565-1.644.351-2.597.24-.249 4.398-4.031 4.479-4.375.01-.043.019-.201-.076-.285-.095-.084-.235-.055-.336-.033-.143.032-2.422 1.539-6.838 4.514-.647.446-1.233.663-1.759.651-.58-.012-1.694-.328-2.522-.597-.827-.269-1.484-.411-1.427-.867.03-.238.355-.481.977-.73 3.824-1.666 6.373-2.764 7.647-3.293 3.64-1.511 4.393-1.776 4.887-1.784.108-.002.351.025.508.152.133.107.17.251.188.353.017.102.039.334.022.515z" />
                                            </svg>
                                        </a>

                                        <a href="#"
                                            class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#6264A7]/10 text-[#6264A7] hover:bg-[#6264A7] hover:text-white transition-all"
                                            title="Microsoft Teams">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20.625 8.127v7.746a2.252 2.252 0 01-2.25 2.25h-1.125v-9h3.375zm-4.5-3.375a2.627 2.627 0 00-2.625-2.625 2.627 2.627 0 00-2.625 2.625v.375h5.25v-.375zm-5.25 1.5v13.5h-6a2.252 2.252 0 01-2.25-2.25V6.252a2.252 2.252 0 012.25-2.25h3.75a3.752 3.752 0 012.25.75zm1.125.375H18v9h-6v-9zm-3.75 3.375H4.5v-1.5h3.75v1.5zm0 3H4.5v-1.5h3.75v1.5z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Right: Performance + Personal Info -->
                    <div class="lg:col-span-2">
                        <div class="space-y-6">

                            <!-- KPI Performance Card -->
                            <div class="card h-full flex flex-col">
                                <div class="p-6 flex-1">
                                    <!-- (keep your KPI card as-is) -->
                                    <div class="flex justify-between items-start mb-6">
                                        <div class="flex items-start gap-3">
                                            <div class="h-10 w-10 rounded-full flex items-center justify-center bg-primary/10 text-primary">
                                                <i class="mgc_trophy_line text-xl"></i>
                                            </div>
                                            <div>
                                                <div class="inline-flex items-center gap-2 mb-1">
                                                    <h4 class="card-title">Performance Overview</h4>
                                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-medium dark:bg-emerald-500/10 dark:text-emerald-300">
                                                        This Month
                                                    </span>
                                                </div>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Your performance metrics and achievements
                                                </p>
                                            </div>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">Overall KPI Score</p>
                                            <div class="inline-flex items-baseline px-3 py-1.5 rounded-lg bg-primary/5 dark:bg-primary/10">
                                                <span class="text-3xl leading-none font-bold text-primary">82</span>
                                                <span class="text-[11px] ms-1 text-slate-500 dark:text-slate-300">/100</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- KPI Stats Grid -->
                                    <div class="grid md:grid-cols-4 gap-4 mb-4">
                                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">Tasks Completed</p>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-2xl font-semibold text-slate-900 dark:text-slate-100">18</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">/ 22</span>
                                            </div>
                                            <div class="mt-2 flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400">
                                                <i class="mgc_arrow_up_line"></i>
                                                <span>+15%</span>
                                            </div>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">Avg. Rating</p>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-2xl font-semibold text-slate-900 dark:text-slate-100">4.5</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">/ 5.0</span>
                                            </div>
                                            <div class="mt-1 flex gap-0.5 text-yellow-400 text-xs">
                                                <i class="mgc_star_fill"></i><i class="mgc_star_fill"></i><i class="mgc_star_fill"></i><i class="mgc_star_fill"></i><i class="mgc_star_line"></i>
                                            </div>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">On-time Rate</p>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-2xl font-semibold text-emerald-500">82</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">%</span>
                                            </div>
                                            <div class="mt-2 w-full h-1.5 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                                <div class="h-1.5 rounded-full bg-emerald-500" style="width: 82%;"></div>
                                            </div>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">Attendance</p>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-2xl font-semibold text-slate-900 dark:text-slate-100">18</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">days</span>
                                            </div>
                                            <div class="mt-2 flex items-center gap-1 text-[10px] text-slate-500 dark:text-slate-400">
                                                <i class="mgc_time_line"></i>
                                                <span>3 late</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Badges -->
                                    <div class="border-t border-slate-200 dark:border-slate-700 pt-4">
                                        <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-2">Achievements & Badges</p>
                                        <div class="flex flex-wrap gap-2">
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px] dark:bg-emerald-500/15 dark:text-emerald-300">
                                                <i class="mgc_time_line text-xs me-1"></i> On-time Performer
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-[11px] dark:bg-blue-500/15 dark:text-blue-300">
                                                <i class="mgc_group_line text-xs me-1"></i> Team Player
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-100 text-amber-700 text-[11px] dark:bg-amber-500/15 dark:text-amber-300">
                                                <i class="mgc_trophy_line text-xs me-1"></i> Top Performer
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-purple-100 text-purple-700 text-[11px] dark:bg-purple-500/15 dark:text-purple-300">
                                                <i class="mgc_star_line text-xs me-1"></i> Quality Expert
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Information -->
                            <div class="card h-full flex flex-col">
                                <div class="card-header border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-between">
                                        <h4 class="card-title">Personal Information</h4>
                                        <button type="button" class="text-sm text-primary hover:text-primary/80">
                                            <i class="mgc_edit_line me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="p-6 flex-1">
                                    <div class="grid md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Full Name</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                                        </div>
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Date of Birth</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100" style="color:red">March 15, 1995</p>
                                        </div>
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Gender</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100" style="color:red">Male</p>
                                        </div>
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Marital Status</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100" style="color:red">Single</p>
                                        </div>
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Nationality</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100" style="color:red">Filipino</p>
                                        </div>
                                        <div>
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Blood Type</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100" style="color:red">O+</p>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block" >Address</label>
                                            <p class="text-sm text-slate-900 dark:text-slate-100">
                                              {{ $user->location }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Additional Sections -->
                <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

                    <!-- Employment Details -->
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <h4 class="card-title">Employment Details</h4>
                        </div>

                        <div class="p-6 flex-1 space-y-0">
                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Position</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->position }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Department</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->department }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Work Arrangement</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100"> {{ Str::title(str_replace('_', ' ', $user->work_location)) }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Reporting To</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">Maria Santos (PM)</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Work Location</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">Hybrid</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Shift Schedule</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->shift_schedule }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Reporting To</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->reportingTo?->name ?? '—' }}
</span>
                            </div>
                        </div>
                    </div>

                    <!-- Skills & Expertise -->
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <h4 class="card-title">Skills & Expertise</h4>
                                <button type="button" class="text-sm text-primary hover:text-primary/80">
                                    <i class="mgc_add_line me-1"></i>Add Skill
                                </button>
                            </div>
                        </div>

                        <div class="p-6 flex-1">
                            <!-- keep your skills section as-is -->
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-sm font-medium text-slate-900 dark:text-slate-100">Laravel / PHP</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Expert</span>
                                    </div>
                                    <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                        <div class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-primary" style="width: 95%;"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-sm font-medium text-slate-900 dark:text-slate-100">Vue.js / React</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Advanced</span>
                                    </div>
                                    <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                        <div class="h-2 rounded-full bg-gradient-to-r from-emerald-500 to-green-500" style="width: 85%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                                <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-3">Technologies & Tools</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs dark:bg-slate-800 dark:text-slate-200">PHP</span>
                                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs dark:bg-slate-800 dark:text-slate-200">Laravel</span>
                                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs dark:bg-slate-800 dark:text-slate-200">Vue.js</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Work History + Leave Balance -->
                <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

                    <!-- Work History -->
                    <div class="card h-full flex flex-col">
                        <!-- keep your work history as-is -->
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <h4 class="card-title">Work History</h4>
                                <button type="button" class="text-sm text-primary hover:text-primary/80">
                                    <i class="mgc_add_line me-1"></i>Add Experience
                                </button>
                            </div>
                        </div>

                        <div class="p-6 flex-1">
                            <div class="relative">
                                <div class="absolute left-8 top-6 bottom-6 w-px bg-slate-200 dark:bg-slate-700"></div>

                                <div class="space-y-6">
                                    <div class="grid grid-cols-[64px_1fr] gap-4 items-start">
                                        <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-4 bg-white dark:bg-slate-900">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex items-start gap-2">
                                                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                                        <i class="mgc_briefcase_line"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="text-sm font-semibold text-slate-900 dark:text-slate-100 leading-tight">
                                                            Full Stack Developer
                                                        </h5>
                                                        <p class="text-xs text-slate-600 dark:text-slate-300">Vantage Solutions Inc.</p>
                                                    </div>
                                                </div>

                                                <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] dark:bg-emerald-500/10 dark:text-emerald-300">
                                                    Current
                                                </span>
                                            </div>

                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">
                                                Jan 2024 - Present • 11 months
                                            </p>

                                            <p class="text-xs text-slate-600 dark:text-slate-300 mt-2">
                                                Developing HRMS solutions, API integrations, and database optimization.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- ✅ Leave Balance Summary (AVAILABLE) --}}
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="card-title text-slate-900 dark:text-slate-100">Leave Balance Summary</h4>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        Available leave credits (computed)
                                    </p>
                                </div>
                                <a href="#"
                                   class="text-xs font-semibold text-primary hover:text-primary/80 inline-flex items-center gap-1">
                                    <i class="mgc_calendar_line"></i> View History
                                </a>
                            </div>
                        </div>

                        <div class="p-6 flex-1">

                            <div class="grid grid-cols-2 gap-4 mb-5">

                                {{-- Vacation --}}
                                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 bg-white dark:bg-slate-900">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                            <i class="mgc_calendar_line text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Vacation Leave</p>
                                            <p class="text-xl font-bold text-slate-900 dark:text-slate-100">
                                                {{ $vl['available'] }}
                                                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">days</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex justify-between text-[10px] text-slate-500 dark:text-slate-400">
                                        <span>Used: {{ $vl['used'] }}</span>
                                        <span>Total: {{ $vl['total'] }}</span>
                                    </div>

                                    <div class="mt-2 w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                        <div class="h-2 rounded-full bg-primary" style="width: {{ $vl['percent'] }}%;"></div>
                                    </div>
                                </div>

                                {{-- Sick --}}
                                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 bg-white dark:bg-slate-900">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                                            <i class="mgc_first_aid_kit_line text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Sick Leave</p>
                                            <p class="text-xl font-bold text-slate-900 dark:text-slate-100">
                                                {{ $sl['available'] }}
                                                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">days</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex justify-between text-[10px] text-slate-500 dark:text-slate-400">
                                        <span>Used: {{ $sl['used'] }}</span>
                                        <span>Total: {{ $sl['total'] }}</span>
                                    </div>

                                    <div class="mt-2 w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                        <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $sl['percent'] }}%;"></div>
                                    </div>
                                </div>

                            </div>

                            {{-- Smaller rows --}}
                            <div class="space-y-2">

                                <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                        <span class="text-xs text-slate-600 dark:text-slate-300">Emergency Leave</span>
                                    </div>
                                    <div class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                        {{ $el['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $el['total'] }} days</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                                        <span class="text-xs text-slate-600 dark:text-slate-300">Maternity / Paternity</span>
                                    </div>
                                    <div class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                        {{ $pl['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $pl['total'] }} days</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                        <span class="text-xs text-slate-600 dark:text-slate-300">Bereavement Leave</span>
                                    </div>
                                    <div class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                        {{ $bl['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $bl['total'] }} days</span>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

                <!-- Emergency Contact -->
                <div class="card h-full flex flex-col">
                    <div class="card-header border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h4 class="card-title">Emergency Contact</h4>
                            <button type="button" class="text-sm text-primary hover:text-primary/80">
                                <i class="mgc_edit_line me-1"></i>Edit
                            </button>
                        </div>
                    </div>

                    <div class="p-6 flex-1">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Contact Name</label>
                                <p class="text-sm text-slate-900 dark:text-slate-100">Maria Dela Cruz</p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Relationship</label>
                                <p class="text-sm text-slate-900 dark:text-slate-100">Mother</p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Phone Number</label>
                                <p class="text-sm text-slate-900 dark:text-slate-100">+63 917 987 6543</p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Email Address</label>
                                <p class="text-sm text-slate-900 dark:text-slate-100">maria.delacruz@email.com</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Address</label>
                                <p class="text-sm text-slate-900 dark:text-slate-100">456 Secondary St, Quezon City, Metro Manila</p>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</x-dashlayout>
