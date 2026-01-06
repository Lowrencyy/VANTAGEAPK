{{-- resources/views/dashboards/employee/showprofile.blade.php --}}
<x-dashlayout>
    @php
        // -------------------------
        // Leave data (fallback)
        // -------------------------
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
            $percent = $total > 0 ? round(($available / $total) * 100) : 0;
            return compact('total', 'used', 'available', 'percent');
        };

        $vl = $calc($leave['vacation'] ?? []);
        $sl = $calc($leave['sick'] ?? []);
        $el = $calc($leave['emergency'] ?? []);
        $pl = $calc($leave['parental'] ?? []);
        $bl = $calc($leave['bereavement'] ?? []);

        // -------------------------
        // Avatar fallback (initials)
        // -------------------------
        $first = $user->first_name ?? '';
        $last  = $user->last_name ?? '';
        $initials = strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
        $photo = $user->profile_photo ?? null;

        $hash = crc32(($first.$last) ?: 'user');
        $bgClasses = ['bg-indigo-600','bg-emerald-600','bg-rose-600','bg-amber-600','bg-sky-600','bg-purple-600'];
        $bgClass = $bgClasses[$hash % count($bgClasses)];

        // JSON fallback
        $skills = $user->skills_expertise ?? [];
        $tools  = $user->technologies_tools ?? [];
        $works  = $user->work_experiences ?? [];
        $emergency = $user->emergency_contact ?? [];

        if (!is_array($skills)) $skills = [];
        if (!is_array($tools)) $tools = [];
        if (!is_array($works)) $works = [];
        if (!is_array($emergency)) $emergency = [];
    @endphp

    <div class="p-6">

        {{-- Alerts --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 dark:border-emerald-900/50 dark:bg-emerald-900/20 dark:text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">My Profile</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        View your personal information, skills, and work history.
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('profile.edit') }}"
                       class="btn bg-primary text-white hover:bg-primary/90">
                        <i class="mgc_edit_line me-1"></i>
                        Edit Profile
                    </a>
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
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-slate-100">{{ $user->name }}</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->position ?? '—' }}</p>

                            <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs dark:bg-emerald-500/10 dark:text-emerald-300">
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
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->department ?? '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Joined Date</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->join_date ?? '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Employment Type</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->employment_type ?? '—' }}</span>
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
                                <i class="mgc_location_line text-slate-400 mt-0.5"></i>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Location</p>
                                    <p class="text-sm text-slate-900 dark:text-slate-100 truncate">
                                        {{ $user->location ?? '—' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div class="border-t border-slate-200 dark:border-slate-700 pt-4 mt-4">
                            <h5 class="text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wide mb-3 mt-4">
                                Social Links
                            </h5>

                            <div class="space-y-2 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">LinkedIn</span>
                                    <span class="text-slate-900 dark:text-slate-100 truncate max-w-[60%]">
                                        {{ $user->linkedin_url ?? '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Teams</span>
                                    <span class="text-slate-900 dark:text-slate-100 truncate max-w-[60%]">
                                        {{ $user->teams_url ?? '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">WhatsApp</span>
                                    <span class="text-slate-900 dark:text-slate-100 truncate max-w-[60%]">
                                        {{ $user->whatsapp ?? '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Telegram</span>
                                    <span class="text-slate-900 dark:text-slate-100 truncate max-w-[60%]">
                                        {{ $user->telegram ?? '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right -->
            <div class="lg:col-span-2">
                <div class="space-y-6">

                    <!-- Personal Information -->
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <h4 class="card-title">Personal Information</h4>
                        </div>
                        <div class="p-6 flex-1">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Birthday</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->birthday ? \Carbon\Carbon::parse($user->birthday)->format('F d, Y') : '—' }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Gender</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->gender ? \Illuminate\Support\Str::title($user->gender) : '—' }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Marital Status</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->marital_status ? \Illuminate\Support\Str::title($user->marital_status) : '—' }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Nationality</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->nationality ?? '—' }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Blood Type</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->blood_type ?? '—' }}
                                    </p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Address</label>
                                    <p class="text-sm text-slate-900 dark:text-slate-100">
                                        {{ $user->address ?? '—' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Employment Details -->
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <h4 class="card-title">Employment Details</h4>
                        </div>

                        <div class="p-6 flex-1 space-y-0">
                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Position</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->position ?? '—' }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Department</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->department ?? '—' }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Work Arrangement</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $user->work_location ? \Illuminate\Support\Str::title(str_replace('_', ' ', (string)$user->work_location)) : '—' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Shift Schedule</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->shift_schedule ?? '—' }}</span>
                            </div>

                            <div class="flex items-center justify-between py-3">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Reporting To</span>
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $user->reportingTo?->name ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Skills + Tools + Work + Leave -->
        <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

            <!-- Skills & Tools -->
            <div class="card h-full flex flex-col">
                <div class="card-header border-b border-gray-200 dark:border-gray-700">
                    <h4 class="card-title">Skills & Expertise</h4>
                </div>

                <div class="p-6 flex-1">
                    @if(count($skills))
                        <div class="space-y-3">
                            @foreach($skills as $s)
                                @php
                                    $nm = $s['name'] ?? '';
                                    $lv = $s['level'] ?? '';
                                @endphp
                                <div class="flex items-center justify-between border-b border-dashed border-slate-200 dark:border-slate-700 pb-2">
                                    <span class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $nm ?: '—' }}</span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $lv ?: '—' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500 dark:text-slate-400">No skills added yet.</p>
                    @endif

                    <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-3">Technologies & Tools</p>

                        @if(count($tools))
                            <div class="flex flex-wrap gap-2">
                                @foreach($tools as $t)
                                    @if(trim((string)$t) !== '')
                                        <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs dark:bg-slate-800 dark:text-slate-200">
                                            {{ $t }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-500 dark:text-slate-400">No tools added yet.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Leave Balance Summary --}}
            <div class="card h-full flex flex-col">
                <div class="card-header border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h4 class="card-title text-slate-900 dark:text-slate-100">Leave Balance Summary</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Available leave credits (computed)</p>
                    </div>
                </div>

                <div class="p-6 flex-1">

                    <div class="grid grid-cols-2 gap-4 mb-5">
                        {{-- Vacation --}}
                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 bg-white dark:bg-slate-900">
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Vacation Leave</p>
                            <p class="text-xl font-bold text-slate-900 dark:text-slate-100">
                                {{ $vl['available'] }} <span class="text-xs font-medium text-slate-500 dark:text-slate-400">days</span>
                            </p>
                            <div class="mt-2 w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                <div class="h-2 rounded-full bg-primary" style="width: {{ $vl['percent'] }}%;"></div>
                            </div>
                            <div class="mt-2 flex justify-between text-[10px] text-slate-500 dark:text-slate-400">
                                <span>Used: {{ $vl['used'] }}</span><span>Total: {{ $vl['total'] }}</span>
                            </div>
                        </div>

                        {{-- Sick --}}
                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 bg-white dark:bg-slate-900">
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Sick Leave</p>
                            <p class="text-xl font-bold text-slate-900 dark:text-slate-100">
                                {{ $sl['available'] }} <span class="text-xs font-medium text-slate-500 dark:text-slate-400">days</span>
                            </p>
                            <div class="mt-2 w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                                <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $sl['percent'] }}%;"></div>
                            </div>
                            <div class="mt-2 flex justify-between text-[10px] text-slate-500 dark:text-slate-400">
                                <span>Used: {{ $sl['used'] }}</span><span>Total: {{ $sl['total'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                            <span class="text-xs text-slate-600 dark:text-slate-300">Emergency Leave</span>
                            <span class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                {{ $el['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $el['total'] }} days</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                            <span class="text-xs text-slate-600 dark:text-slate-300">Maternity / Paternity</span>
                            <span class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                {{ $pl['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $pl['total'] }} days</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-2.5 px-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-900">
                            <span class="text-xs text-slate-600 dark:text-slate-300">Bereavement Leave</span>
                            <span class="text-xs text-slate-900 dark:text-slate-100 font-semibold">
                                {{ $bl['available'] }} <span class="font-normal text-slate-500 dark:text-slate-400">/ {{ $bl['total'] }} days</span>
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Work Experiences + Emergency -->
        <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

            <!-- Work History -->
            <div class="card h-full flex flex-col">
                <div class="card-header border-b border-gray-200 dark:border-gray-700">
                    <h4 class="card-title">Work History</h4>
                </div>

                <div class="p-6 flex-1">
                    @if(count($works))
                        <div class="space-y-4">
                            @foreach($works as $w)
                                @php
                                    $pos = $w['position'] ?? '';
                                    $com = $w['company_name'] ?? '';
                                    $sd = !empty($w['work_start_date']) ? \Carbon\Carbon::parse($w['work_start_date'])->format('M Y') : null;
                                    $ed = !empty($w['work_end_date']) ? \Carbon\Carbon::parse($w['work_end_date'])->format('M Y') : 'Present';
                                    $desc = $w['role_responsibilities'] ?? '';
                                @endphp

                                <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-4 bg-white dark:bg-slate-900">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h5 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                                {{ $pos ?: '—' }}
                                            </h5>
                                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ $com ?: '—' }}</p>
                                        </div>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                            {{ $sd ? ($sd.' - '.$ed) : '—' }}
                                        </span>
                                    </div>

                                    @if(trim((string)$desc) !== '')
                                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2">{{ $desc }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500 dark:text-slate-400">No work experiences added yet.</p>
                    @endif
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="card h-full flex flex-col">
                <div class="card-header border-b border-gray-200 dark:border-gray-700">
                    <h4 class="card-title">Emergency Contact</h4>
                </div>

                <div class="p-6 flex-1">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Contact Name</label>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $emergency['name'] ?? '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Relationship</label>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $emergency['relationship'] ?? '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Phone Number</label>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $emergency['phone'] ?? '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Email Address</label>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $emergency['email'] ?? '—' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Address</label>
                            <p class="text-sm text-slate-900 dark:text-slate-100">{{ $emergency['address'] ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-dashlayout>
