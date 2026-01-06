{{-- resources/views/dashboards/employee/editprofile.blade.php --}}
<x-dashlayout>
    @php
        // -------------------------
        // Leave data (optional view only)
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

        // -------------------------
        // Old inputs fallback
        // -------------------------
        $skills = old('skills_expertise', $user->skills_expertise ?? []);
        if (!is_array($skills)) $skills = [];

        $tools = old('technologies_tools', $user->technologies_tools ?? []);
        if (!is_array($tools)) $tools = [];

        $works = old('work_experiences', $user->work_experiences ?? []);
        if (!is_array($works)) $works = [];

        $emergency = old('emergency_contact', $user->emergency_contact ?? []);
        if (!is_array($emergency)) $emergency = [];
    @endphp

    <div class="flex wrapper">
        <div class="page-content w-full">
            <main class="flex-grow p-6">

                {{-- Alerts --}}
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 dark:border-emerald-900/50 dark:bg-emerald-900/20 dark:text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 dark:border-rose-900/50 dark:bg-rose-900/20 dark:text-rose-200">
                        <p class="font-semibold mb-2">May errors sa form:</p>
                        <ul class="list-disc ms-5 text-sm space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Page Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Edit Profile</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Update your personal info, socials, skills, work experience, and emergency contact.
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('profile.show') }}"
                               class="btn border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                                Cancel
                            </a>

                            <button type="submit" form="profileUpdateForm"
                                class="btn bg-primary text-white hover:bg-primary/90">
                                <i class="mgc_save_line me-1"></i>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                <form id="profileUpdateForm"
                      action="{{ route('profile.update') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Profile Overview -->
                    <div class="grid lg:grid-cols-3 gap-6 mb-6 items-stretch">

                        <!-- Left: Profile Card -->
                        <div class="lg:col-span-1">
                            <div class="card h-full flex flex-col">
                                <div class="p-6 flex-1">

                                    <!-- Profile Photo -->
                                    <div class="text-center mb-4">
                                        <div class="relative inline-block">

                                            {{-- Preview Image --}}
                                            <img
                                                id="photoPreview"
                                                src="{{ $photo ? asset('storage/'.$photo) : '' }}"
                                                alt="Profile"
                                                class="{{ $photo ? '' : 'hidden' }} w-28 h-28 rounded-full border-4 border-white dark:border-slate-800 shadow-lg object-cover"
                                            >

                                            {{-- Fallback Initials --}}
                                            <div
                                                id="photoFallback"
                                                class="{{ $photo ? 'hidden' : '' }} w-28 h-28 rounded-full border-4 border-white dark:border-slate-800 shadow-lg flex items-center justify-center {{ $bgClass }} text-white"
                                            >
                                                <span class="text-3xl font-extrabold tracking-wide">
                                                    {{ $initials ?: 'U' }}
                                                </span>
                                            </div>

                                            {{-- Hidden file input --}}
                                            <input
                                                id="profile_photo"
                                                name="profile_photo"
                                                type="file"
                                                accept="image/*"
                                                class="hidden"
                                            >

                                            <button type="button"
                                                id="btnPickPhoto"
                                                class="absolute bottom-0 right-0 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center hover:bg-primary/90 shadow-lg"
                                                aria-label="Change photo">
                                                <i class="mgc_camera_line text-sm"></i>
                                            </button>
                                        </div>

                                        <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-slate-100">
                                            {{ $user->name }}
                                        </h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->position }}</p>

                                        <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs dark:bg-emerald-500/10 dark:text-emerald-300">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                            Active
                                        </div>

                                        <p class="mt-3 text-[11px] text-slate-500 dark:text-slate-400">
                                            Tip: JPG/PNG/WEBP up to 2MB.
                                        </p>
                                    </div>

                                    <!-- Quick Stats (read-only) -->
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

                                    <!-- Contact Info (read-only) -->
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
                                                    {{ $user->location }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Right: Editable cards -->
                        <div class="lg:col-span-2">
                            <div class="space-y-6">

                                <!-- Personal Information (editable) -->
                                <div class="card h-full flex flex-col">
                                    <div class="card-header border-b border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center justify-between">
                                            <h4 class="card-title">Personal Information</h4>
                                            <span class="text-xs text-slate-500 dark:text-slate-400">Editable</span>
                                        </div>
                                    </div>

                                    <div class="p-6 flex-1">
                                        <div class="grid md:grid-cols-2 gap-6">

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Birthday</label>
                                                <input
                                                    type="date"
                                                    name="birthday"
                                                    class="form-input w-full"
                                                    value="{{ old('birthday', $user->birthday ? \Carbon\Carbon::parse($user->birthday)->format('Y-m-d') : '') }}"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Gender</label>
                                                @php $g = old('gender', $user->gender); @endphp
                                                <select name="gender" class="form-select w-full">
                                                    <option value="">Select</option>
                                                    <option value="male"   {{ $g === 'male' ? 'selected' : '' }}>Male</option>
                                                    <option value="female" {{ $g === 'female' ? 'selected' : '' }}>Female</option>
                                                    <option value="other"  {{ $g === 'other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Marital Status</label>
                                                @php $ms = old('marital_status', $user->marital_status); @endphp
                                                <select name="marital_status" class="form-select w-full">
                                                    <option value="">Select</option>
                                                    <option value="single"    {{ $ms === 'single' ? 'selected' : '' }}>Single</option>
                                                    <option value="married"   {{ $ms === 'married' ? 'selected' : '' }}>Married</option>
                                                    <option value="separated" {{ $ms === 'separated' ? 'selected' : '' }}>Separated</option>
                                                    <option value="widowed"   {{ $ms === 'widowed' ? 'selected' : '' }}>Widowed</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Nationality</label>
                                                <input type="text"
                                                    name="nationality"
                                                    class="form-input w-full"
                                                    value="{{ old('nationality', $user->nationality) }}"
                                                    placeholder="e.g. Filipino">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Blood Type</label>
                                                @php $bt = old('blood_type', $user->blood_type); @endphp
                                                <select name="blood_type" class="form-select w-full">
                                                    <option value="">Select</option>
                                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $b)
                                                        <option value="{{ $b }}" {{ $bt === $b ? 'selected' : '' }}>{{ $b }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="md:col-span-2">
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Address</label>
                                                <input type="text"
                                                    name="address"
                                                    class="form-input w-full"
                                                    value="{{ old('address', $user->address) }}"
                                                    placeholder="Complete address">
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Social Links (editable) -->
                                <div class="card h-full flex flex-col">
                                    <div class="card-header border-b border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center justify-between">
                                            <h4 class="card-title">Social Links</h4>
                                            <span class="text-xs text-slate-500 dark:text-slate-400">Editable</span>
                                        </div>
                                    </div>
                                    <div class="p-6 flex-1">
                                        <div class="grid md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">LinkedIn URL</label>
                                                <input type="url" name="linkedin_url"
                                                    class="form-input w-full"
                                                    value="{{ old('linkedin_url', $user->linkedin_url) }}"
                                                    placeholder="https://linkedin.com/in/username">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Teams URL</label>
                                                <input type="url" name="teams_url"
                                                    class="form-input w-full"
                                                    value="{{ old('teams_url', $user->teams_url) }}"
                                                    placeholder="Teams profile link (optional)">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">WhatsApp</label>
                                                <input type="text" name="whatsapp"
                                                    class="form-input w-full"
                                                    value="{{ old('whatsapp', $user->whatsapp) }}"
                                                    placeholder="+63 9xx xxx xxxx / username">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Telegram</label>
                                                <input type="text" name="telegram"
                                                    class="form-input w-full"
                                                    value="{{ old('telegram', $user->telegram) }}"
                                                    placeholder="@username / link">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- Additional Sections -->
                    <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

                        <!-- Employment Details (read-only) -->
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
                                    <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        {{ \Illuminate\Support\Str::title(str_replace('_', ' ', (string)$user->work_location)) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between py-3 border-b border-dashed border-slate-200 dark:border-slate-700">
                                    <span class="text-xs text-slate-500 dark:text-slate-400">Shift Schedule</span>
                                    <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->shift_schedule }}</span>
                                </div>

                                <div class="flex items-center justify-between py-3">
                                    <span class="text-xs text-slate-500 dark:text-slate-400">Reporting To</span>
                                    <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $user->reportingTo?->name ?? '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Skills & Expertise (editable + dynamic) -->
                        <div class="card h-full flex flex-col">
                            <div class="card-header border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <h4 class="card-title">Skills & Expertise</h4>
                                    <button type="button" id="btnAddSkill"
                                        class="text-sm text-primary hover:text-primary/80 inline-flex items-center gap-1">
                                        <i class="mgc_add_line"></i> Add Skill
                                    </button>
                                </div>
                            </div>

                            <div class="p-6 flex-1">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                                    Add your skills and proficiency level. You can edit/remove rows anytime.
                                </p>

                                <div id="skillsContainer" class="space-y-3">
                                    @php
                                        if (count($skills) === 0) $skills = [['name' => '', 'level' => '']];
                                    @endphp

                                    @foreach($skills as $i => $skill)
                                        @php $lvl = strtolower($skill['level'] ?? ''); @endphp
                                        <div class="skill-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                                            <div class="md:col-span-7">
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Skill Name</label>
                                                <input type="text"
                                                    data-skill="name"
                                                    name="skills_expertise[{{ $i }}][name]"
                                                    value="{{ $skill['name'] ?? '' }}"
                                                    class="form-input w-full"
                                                    placeholder="e.g. Laravel, React, MySQL">
                                            </div>

                                            <div class="md:col-span-4">
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Level</label>
                                                <select data-skill="level" name="skills_expertise[{{ $i }}][level]" class="form-select w-full">
                                                    <option value="" {{ $lvl=='' ? 'selected' : '' }}>Select</option>
                                                    <option value="Beginner"     {{ $lvl=='beginner' ? 'selected' : '' }}>Beginner</option>
                                                    <option value="Intermediate" {{ $lvl=='intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                    <option value="Advanced"     {{ $lvl=='advanced' ? 'selected' : '' }}>Advanced</option>
                                                    <option value="Expert"       {{ $lvl=='expert' ? 'selected' : '' }}>Expert</option>
                                                </select>
                                            </div>

                                            <div class="md:col-span-1 pt-6 flex justify-end">
                                                <button type="button"
                                                    class="btnRemoveSkill w-11 h-11 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-700 dark:text-red-400 dark:hover:bg-red-900/20 flex items-center justify-center"
                                                    title="Remove">
                                                    <i class="mgc_delete_2_line text-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <template id="skillTemplate">
                                    <div class="skill-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                                        <div class="md:col-span-7">
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Skill Name</label>
                                            <input type="text" data-skill="name" class="form-input w-full" placeholder="e.g. Laravel, React, MySQL">
                                        </div>

                                        <div class="md:col-span-4">
                                            <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Level</label>
                                            <select data-skill="level" class="form-select w-full">
                                                <option value="">Select</option>
                                                <option value="Beginner">Beginner</option>
                                                <option value="Intermediate">Intermediate</option>
                                                <option value="Advanced">Advanced</option>
                                                <option value="Expert">Expert</option>
                                            </select>
                                        </div>

                                        <div class="md:col-span-1 pt-6 flex justify-end">
                                            <button type="button"
                                                class="btnRemoveSkill w-11 h-11 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-700 dark:text-red-400 dark:hover:bg-red-900/20 flex items-center justify-center"
                                                title="Remove">
                                                <i class="mgc_delete_2_line text-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                                    <div class="flex items-center justify-between mb-3">
                                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-400">Technologies & Tools</p>
                                        <button type="button" id="btnAddTool"
                                            class="text-xs font-semibold text-primary hover:text-primary/80 inline-flex items-center gap-1">
                                            <i class="mgc_add_line"></i> Add Tool
                                        </button>
                                    </div>

                                    <div id="toolsContainer" class="space-y-2">
                                        @php if (count($tools) === 0) $tools = ['']; @endphp

                                        @foreach($tools as $i => $tool)
                                            <div class="tool-row flex gap-2 items-center">
                                                <input type="text"
                                                    data-tool="name"
                                                    name="technologies_tools[{{ $i }}]"
                                                    value="{{ $tool }}"
                                                    class="form-input w-full"
                                                    placeholder="e.g. Git, Docker, Figma, Postman">
                                                <button type="button"
                                                    class="btnRemoveTool w-11 h-11 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-700 dark:text-red-400 dark:hover:bg-red-900/20 flex items-center justify-center"
                                                    title="Remove">
                                                    <i class="mgc_delete_2_line text-lg"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>

                                    <template id="toolTemplate">
                                        <div class="tool-row flex gap-2 items-center">
                                            <input type="text" data-tool="name" class="form-input w-full" placeholder="e.g. Git, Docker, Figma, Postman">
                                            <button type="button"
                                                class="btnRemoveTool w-11 h-11 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-700 dark:text-red-400 dark:hover:bg-red-900/20 flex items-center justify-center"
                                                title="Remove">
                                                <i class="mgc_delete_2_line text-lg"></i>
                                            </button>
                                        </div>
                                    </template>

                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Work History + Leave Balance -->
                    <div class="grid lg:grid-cols-2 gap-6 mb-6 items-stretch">

                        <!-- Work Experiences (editable + dynamic) -->
                        <div class="card h-full flex flex-col">
                            <div class="card-header border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <h4 class="card-title">Work Experiences</h4>
                                    <button type="button" id="btnAddWork"
                                        class="text-sm text-primary hover:text-primary/80 inline-flex items-center gap-1">
                                        <i class="mgc_add_line"></i> Add Experience
                                    </button>
                                </div>
                            </div>

                            <div class="p-6 flex-1">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                                    Add your work history (position, company, dates, responsibilities).
                                </p>

                                <div id="workContainer" class="space-y-4">
                                    @php
                                        if (count($works) === 0) {
                                            $works = [[
                                                'position' => '',
                                                'company_name' => '',
                                                'work_start_date' => '',
                                                'work_end_date' => '',
                                                'role_responsibilities' => '',
                                            ]];
                                        }
                                    @endphp

                                    @foreach($works as $i => $w)
                                        @php
                                            $sd = !empty($w['work_start_date']) ? \Carbon\Carbon::parse($w['work_start_date'])->format('Y-m-d') : '';
                                            $ed = !empty($w['work_end_date']) ? \Carbon\Carbon::parse($w['work_end_date'])->format('Y-m-d') : '';
                                        @endphp

                                        <div class="work-row rounded-xl border border-slate-200 dark:border-slate-700 p-4 bg-white dark:bg-slate-900">
                                            <div class="flex items-center justify-between gap-2 mb-3">
                                                <p class="workTitle text-sm font-semibold text-slate-900 dark:text-slate-100">
                                                    Experience #{{ $i + 1 }}
                                                </p>
                                                <button type="button"
                                                    class="btnRemoveWork text-xs font-semibold text-rose-600 hover:text-rose-500 inline-flex items-center gap-1">
                                                    <i class="mgc_delete_2_line"></i> Remove
                                                </button>
                                            </div>

                                            <div class="grid md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Position</label>
                                                    <input type="text"
                                                        data-work="position"
                                                        name="work_experiences[{{ $i }}][position]"
                                                        value="{{ $w['position'] ?? '' }}"
                                                        class="form-input w-full"
                                                        placeholder="e.g. Full Stack Developer">
                                                </div>

                                                <div>
                                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Company Name</label>
                                                    <input type="text"
                                                        data-work="company_name"
                                                        name="work_experiences[{{ $i }}][company_name]"
                                                        value="{{ $w['company_name'] ?? '' }}"
                                                        class="form-input w-full"
                                                        placeholder="e.g. Vantage Solutions Inc.">
                                                </div>

                                                <div>
                                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Work Start Date</label>
                                                    <input type="date"
                                                        data-work="work_start_date"
                                                        name="work_experiences[{{ $i }}][work_start_date]"
                                                        value="{{ $sd }}"
                                                        class="form-input w-full">
                                                </div>

                                                <div>
                                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Work End Date</label>
                                                    <input type="date"
                                                        data-work="work_end_date"
                                                        name="work_experiences[{{ $i }}][work_end_date]"
                                                        value="{{ $ed }}"
                                                        class="form-input w-full">
                                                </div>

                                                <div class="md:col-span-2">
                                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Role & Responsibilities</label>
                                                    <textarea
                                                        data-work="role_responsibilities"
                                                        name="work_experiences[{{ $i }}][role_responsibilities]"
                                                        rows="4"
                                                        class="form-textarea w-full"
                                                        placeholder="Describe your role, responsibilities, achievements...">{{ $w['role_responsibilities'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <template id="workTemplate">
                                    <div class="work-row rounded-xl border border-slate-200 dark:border-slate-700 p-4 bg-white dark:bg-slate-900">
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <p class="workTitle text-sm font-semibold text-slate-900 dark:text-slate-100">Experience</p>
                                            <button type="button"
                                                class="btnRemoveWork text-xs font-semibold text-rose-600 hover:text-rose-500 inline-flex items-center gap-1">
                                                <i class="mgc_delete_2_line"></i> Remove
                                            </button>
                                        </div>

                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Position</label>
                                                <input type="text" data-work="position" class="form-input w-full" placeholder="e.g. Full Stack Developer">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Company Name</label>
                                                <input type="text" data-work="company_name" class="form-input w-full" placeholder="e.g. Vantage Solutions Inc.">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Work Start Date</label>
                                                <input type="date" data-work="work_start_date" class="form-input w-full">
                                            </div>

                                            <div>
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Work End Date</label>
                                                <input type="date" data-work="work_end_date" class="form-input w-full">
                                            </div>

                                            <div class="md:col-span-2">
                                                <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Role & Responsibilities</label>
                                                <textarea data-work="role_responsibilities" rows="4" class="form-textarea w-full"
                                                    placeholder="Describe your role, responsibilities, achievements..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                            </div>
                        </div>

                        {{-- Leave Balance (optional view-only) --}}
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

                    <!-- Emergency Contact (editable) -->
                    <div class="card h-full flex flex-col">
                        <div class="card-header border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <h4 class="card-title">Emergency Contact</h4>
                                <span class="text-xs text-slate-500 dark:text-slate-400">Editable</span>
                            </div>
                        </div>

                        <div class="p-6 flex-1">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Contact Name</label>
                                    <input type="text"
                                        name="emergency_contact[name]"
                                        class="form-input w-full"
                                        value="{{ $emergency['name'] ?? '' }}"
                                        placeholder="Full name">
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Relationship</label>
                                    <input type="text"
                                        name="emergency_contact[relationship]"
                                        class="form-input w-full"
                                        value="{{ $emergency['relationship'] ?? '' }}"
                                        placeholder="e.g. Mother, Spouse">
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Phone Number</label>
                                    <input type="text"
                                        name="emergency_contact[phone]"
                                        class="form-input w-full"
                                        value="{{ $emergency['phone'] ?? '' }}"
                                        placeholder="+63 9xx xxx xxxx">
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Email Address</label>
                                    <input type="email"
                                        name="emergency_contact[email]"
                                        class="form-input w-full"
                                        value="{{ $emergency['email'] ?? '' }}"
                                        placeholder="email@example.com">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 block">Address</label>
                                    <input type="text"
                                        name="emergency_contact[address]"
                                        class="form-input w-full"
                                        value="{{ $emergency['address'] ?? '' }}"
                                        placeholder="Complete address">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom save --}}
                    <div class="mt-6 flex justify-end gap-2">
                        <a href="{{ route('profile.show') }}"
                           class="btn border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Cancel
                        </a>

                        <button type="submit"
                            class="btn bg-primary text-white hover:bg-primary/90">
                            <i class="mgc_save_line me-1"></i>
                            Save Changes
                        </button>
                    </div>

                </form>

            </main>
        </div>
    </div>

    {{-- ✅ JS: photo pick + dynamic add/remove --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // -------------------------
            // Photo picker + preview
            // -------------------------
            const btnPickPhoto = document.getElementById('btnPickPhoto');
            const fileInput = document.getElementById('profile_photo');
            const photoPreview = document.getElementById('photoPreview');
            const photoFallback = document.getElementById('photoFallback');

            if (btnPickPhoto && fileInput) {
                btnPickPhoto.addEventListener('click', () => fileInput.click());

                fileInput.addEventListener('change', (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;

                    const url = URL.createObjectURL(file);
                    photoPreview.src = url;
                    photoPreview.classList.remove('hidden');
                    if (photoFallback) photoFallback.classList.add('hidden');
                });
            }

            // -------------------------
            // Skills dynamic
            // -------------------------
            const skillsContainer = document.getElementById('skillsContainer');
            const btnAddSkill = document.getElementById('btnAddSkill');
            const skillTpl = document.getElementById('skillTemplate');

            function reindexSkills() {
                const rows = skillsContainer.querySelectorAll('.skill-row');
                rows.forEach((row, index) => {
                    const nameInput = row.querySelector('[data-skill="name"]');
                    const levelSelect = row.querySelector('[data-skill="level"]');
                    if (nameInput) nameInput.name = `skills_expertise[${index}][name]`;
                    if (levelSelect) levelSelect.name = `skills_expertise[${index}][level]`;
                });
            }

            function bindRemoveSkills() {
                skillsContainer.querySelectorAll('.btnRemoveSkill').forEach(btn => {
                    btn.onclick = function () {
                        const rows = skillsContainer.querySelectorAll('.skill-row');
                        if (rows.length <= 1) {
                            const row = btn.closest('.skill-row');
                            row.querySelector('[data-skill="name"]').value = '';
                            row.querySelector('[data-skill="level"]').value = '';
                            return;
                        }
                        btn.closest('.skill-row').remove();
                        reindexSkills();
                    };
                });
            }

            if (btnAddSkill) {
                btnAddSkill.addEventListener('click', function () {
                    const clone = skillTpl.content.cloneNode(true);
                    skillsContainer.appendChild(clone);
                    reindexSkills();
                    bindRemoveSkills();
                });
            }
            if (skillsContainer) {
                bindRemoveSkills();
                reindexSkills();
            }

            // -------------------------
            // Tools dynamic
            // -------------------------
            const toolsContainer = document.getElementById('toolsContainer');
            const btnAddTool = document.getElementById('btnAddTool');
            const toolTpl = document.getElementById('toolTemplate');

            function reindexTools() {
                const rows = toolsContainer.querySelectorAll('.tool-row');
                rows.forEach((row, index) => {
                    const input = row.querySelector('[data-tool="name"]');
                    if (input) input.name = `technologies_tools[${index}]`;
                });
            }

            function bindRemoveTools() {
                toolsContainer.querySelectorAll('.btnRemoveTool').forEach(btn => {
                    btn.onclick = function () {
                        const rows = toolsContainer.querySelectorAll('.tool-row');
                        if (rows.length <= 1) {
                            const row = btn.closest('.tool-row');
                            row.querySelector('[data-tool="name"]').value = '';
                            return;
                        }
                        btn.closest('.tool-row').remove();
                        reindexTools();
                    };
                });
            }

            if (btnAddTool) {
                btnAddTool.addEventListener('click', function () {
                    const clone = toolTpl.content.cloneNode(true);
                    toolsContainer.appendChild(clone);
                    reindexTools();
                    bindRemoveTools();
                });
            }
            if (toolsContainer) {
                bindRemoveTools();
                reindexTools();
            }

            // -------------------------
            // Work experiences dynamic
            // -------------------------
            const workContainer = document.getElementById('workContainer');
            const btnAddWork = document.getElementById('btnAddWork');
            const workTpl = document.getElementById('workTemplate');

            function reindexWork() {
                const rows = workContainer.querySelectorAll('.work-row');
                rows.forEach((row, index) => {
                    const pos  = row.querySelector('[data-work="position"]');
                    const com  = row.querySelector('[data-work="company_name"]');
                    const sd   = row.querySelector('[data-work="work_start_date"]');
                    const ed   = row.querySelector('[data-work="work_end_date"]');
                    const desc = row.querySelector('[data-work="role_responsibilities"]');

                    if (pos)  pos.name  = `work_experiences[${index}][position]`;
                    if (com)  com.name  = `work_experiences[${index}][company_name]`;
                    if (sd)   sd.name   = `work_experiences[${index}][work_start_date]`;
                    if (ed)   ed.name   = `work_experiences[${index}][work_end_date]`;
                    if (desc) desc.name = `work_experiences[${index}][role_responsibilities]`;

                    const title = row.querySelector('.workTitle');
                    if (title) title.textContent = `Experience #${index + 1}`;
                });
            }

            function bindRemoveWork() {
                workContainer.querySelectorAll('.btnRemoveWork').forEach(btn => {
                    btn.onclick = function () {
                        const rows = workContainer.querySelectorAll('.work-row');
                        if (rows.length <= 1) {
                            const row = btn.closest('.work-row');
                            row.querySelectorAll('input, textarea').forEach(el => el.value = '');
                            return;
                        }
                        btn.closest('.work-row').remove();
                        reindexWork();
                    };
                });
            }

            if (btnAddWork) {
                btnAddWork.addEventListener('click', function () {
                    const clone = workTpl.content.cloneNode(true);
                    workContainer.appendChild(clone);
                    reindexWork();
                    bindRemoveWork();
                });
            }
            if (workContainer) {
                bindRemoveWork();
                reindexWork();
            }
        });
    </script>
</x-dashlayout>
