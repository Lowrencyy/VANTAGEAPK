<x-dashlayout>
@php
    $department = $department ?? null;
@endphp

<div class="flex wrapper">
    <div class="page-content">
        <main class="flex-grow p-6">

            <!-- Page Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Create New User</h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Add a new employee to the system</p>
                    </div>

                    {{-- ✅ FIXED: route name inside admin group --}}
                    <a href="{{ route('admin.usersmanagement') }}"
                       class="btn border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i class="mgc_arrow_left_line me-1"></i>
                        Back to Users
                    </a>
                </div>
            </div>

            {{-- Success message --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 dark:bg-emerald-500/10 dark:border-emerald-500/30">
                    <div class="flex items-start gap-3">
                        <i class="mgc_check_circle_line text-emerald-600 dark:text-emerald-400 text-xl flex-shrink-0 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-300">Success!</p>
                            <p class="text-sm text-emerald-700 dark:text-emerald-400">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 dark:bg-red-500/10 dark:border-red-500/30">
                    <div class="flex items-start gap-3">
                        <i class="mgc_alert_triangle_line text-red-600 dark:text-red-400 text-xl flex-shrink-0 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-red-800 dark:text-red-300 mb-2">Please fix the following errors:</p>
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm text-red-700 dark:text-red-400 flex items-start gap-2">
                                        <span class="mt-1">•</span>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <!-- Personal Information Section -->
                <div class="card mb-6">
                    <div class="card-header border-b border-gray-200 dark:border-gray-700 bg-slate-50/70 dark:bg-slate-900/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                <i class="mgc_user_3_line text-lg"></i>
                            </div>
                            <div>
                                <h4 class="card-title">Personal Information</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Basic employee details</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="first_name">
                                    First Name <span class="text-red-500">*</span>
                                </label>
                                <input id="first_name"
                                       type="text"
                                       name="first_name"
                                       class="form-input w-full"
                                       value="{{ old('first_name') }}"
                                       placeholder="e.g. Juan"
                                       required>
                                @error('first_name')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="last_name">
                                    Last Name <span class="text-red-500">*</span>
                                </label>
                                <input id="last_name"
                                       type="text"
                                       name="last_name"
                                       class="form-input w-full"
                                       value="{{ old('last_name') }}"
                                       placeholder="e.g. Dela Cruz"
                                       required>
                                @error('last_name')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="email">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input id="email"
                                       type="email"
                                       name="email"
                                       class="form-input w-full"
                                       value="{{ old('email') }}"
                                       placeholder="e.g. juan.delacruz@company.com"
                                       required>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">This will be used for login credentials</p>
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employment Information Section -->
                <div class="card mb-6">
                    <div class="card-header border-b border-gray-200 dark:border-gray-700 bg-slate-50/70 dark:bg-slate-900/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-600 flex items-center justify-center">
                                <i class="mgc_briefcase_line text-lg"></i>
                            </div>
                            <div>
                                <h4 class="card-title">Employment Information</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Job position and work details</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Department -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="department_id">
                                    Department <span class="text-red-500">*</span>
                                </label>

                                <select id="department_id" name="department_id" class="form-select w-full" required>
                                    <option value="">-- Select Department --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('department_id')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Position -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="position">
                                    Position <span class="text-red-500">*</span>
                                </label>
                                <input id="position"
                                       type="text"
                                       name="position"
                                       class="form-input w-full"
                                       value="{{ old('position') }}"
                                       placeholder="e.g. Full Stack Developer"
                                       required>
                                @error('position')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Join Date -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="join_date">
                                    Join Date <span class="text-red-500">*</span>
                                </label>
                                <input id="join_date"
                                       type="date"
                                       name="join_date"
                                       class="form-input w-full"
                                       value="{{ old('join_date', date('Y-m-d')) }}"
                                       required>
                                @error('join_date')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Employment Type -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="employment_type">
                                    Employment Type <span class="text-red-500">*</span>
                                </label>
                                <select id="employment_type" name="employment_type" class="form-select w-full" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="regular"   {{ old('employment_type')=='regular' ? 'selected' : '' }}>Full-time</option>
                                    <option value="part_time" {{ old('employment_type')=='part_time' ? 'selected' : '' }}>Part-time</option>
                                </select>

                                @error('employment_type')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Team Assignment (AUTO FILTERED) -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="team_id">
                                    Team Assignment
                                </label>

                                <select id="team_id" name="team_id" class="form-select w-full">
                                    <option value="">-- Select Department First --</option>
                                </select>

                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Auto list based on selected department</p>

                                @error('team_id')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Reports To (AUTO DEPARTMENT HEAD ONLY) -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Reports To
                                </label>

                                <select id="reporting_to_user_id_display" class="form-select w-full" disabled>
                                    <option value="">-- Auto: Department Head --</option>
                                </select>

                                <input type="hidden" id="reporting_to_user_id" name="reporting_to_user_id" value="{{ old('reporting_to_user_id') }}">

                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Auto-set to the selected department head</p>

                                @error('reporting_to_user_id')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Work Location & Schedule Section -->
                <div class="card mb-6">
                    <div class="card-header border-b border-gray-200 dark:border-gray-700 bg-slate-50/70 dark:bg-slate-900/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-500/10 text-amber-600 flex items-center justify-center">
                                <i class="mgc_location_line text-lg"></i>
                            </div>
                            <div>
                                <h4 class="card-title">Work Location & Schedule</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Where and when the employee works</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Location -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="location">
                                    Office Location
                                </label>
                                <input id="location"
                                       type="text"
                                       name="location"
                                       class="form-input w-full"
                                       value="{{ old('location') }}"
                                       placeholder="e.g. Pasig City, Metro Manila">
                                @error('location')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Work Location -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="work_location">
                                    Work Arrangement
                                </label>
                                <select id="work_location" name="work_location" class="form-select w-full">
                                    <option value="">-- Select Arrangement --</option>
                                    <option value="on_site"        {{ old('work_location')=='on_site' ? 'selected' : '' }}>Onsite</option>
                                    <option value="hybrid"         {{ old('work_location')=='hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    <option value="work_from_home" {{ old('work_location')=='work_from_home' ? 'selected' : '' }}>Remote</option>
                                </select>

                                @error('work_location')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Shift Schedule -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="shift_schedule">
                                    Shift Schedule
                                </label>
                                <input id="shift_schedule"
                                       type="text"
                                       name="shift_schedule"
                                       class="form-input w-full"
                                       value="{{ old('shift_schedule') }}"
                                       placeholder="e.g. 9:00 AM - 6:00 PM">
                                @error('shift_schedule')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account & Access Section -->
                <div class="card mb-6">
                    <div class="card-header border-b border-gray-200 dark:border-gray-700 bg-slate-50/70 dark:bg-slate-900/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-purple-500/10 text-purple-600 flex items-center justify-center">
                                <i class="mgc_shield_user_line text-lg"></i>
                            </div>
                            <div>
                                <h4 class="card-title">Account & Access</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Login credentials and role assignment</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="role">
                                    User Role <span class="text-red-500">*</span>
                                </label>
                                <select id="role" name="role" class="form-select w-full" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="{{ \App\Models\User::ROLE_EXECUTIVES }}" {{ old('role') == \App\Models\User::ROLE_EXECUTIVES ? 'selected' : '' }}>Executives</option>
                                    <option value="{{ \App\Models\User::ROLE_HR }}" {{ old('role') == \App\Models\User::ROLE_HR ? 'selected' : '' }}>HR</option>
                                    <option value="{{ \App\Models\User::ROLE_ACCOUNTING }}" {{ old('role') == \App\Models\User::ROLE_ACCOUNTING ? 'selected' : '' }}>Accounting</option>
                                    <option value="{{ \App\Models\User::ROLE_PROJECT_MANAGER }}" {{ old('role') == \App\Models\User::ROLE_PROJECT_MANAGER ? 'selected' : '' }}>Project Manager</option>
                                    <option value="{{ \App\Models\User::ROLE_NORMAL_EMPLOYEE }}" {{ old('role') == \App\Models\User::ROLE_NORMAL_EMPLOYEE ? 'selected' : '' }}>Normal Employee</option>
                                    <option value="{{ \App\Models\User::ROLE_VISITOR }}" {{ old('role') == \App\Models\User::ROLE_VISITOR ? 'selected' : '' }}>Visitor</option>
                                </select>
                                @error('role')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="password">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input id="password" type="password" name="password" class="form-input w-full" required>
                                @error('password')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="password_confirmation">
                                    Confirm Password <span class="text-red-500">*</span>
                                </label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-input w-full" required>
                                @error('password_confirmation')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3">
                    {{-- ✅ FIXED: cancel goes back to users list --}}
                    <a href="{{ route('admin.usersmanagement') }}"
                       class="btn border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                        Cancel
                    </a>

                    <button type="submit" class="btn bg-primary text-white hover:bg-primary/90">
                        <i class="mgc_user_add_line me-1"></i>
                        Create User Account
                    </button>
                </div>

            </form>

        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const deptSelect     = document.getElementById('department_id');
    const teamSelect     = document.getElementById('team_id');
    const reportDisplay  = document.getElementById('reporting_to_user_id_display');
    const reportHidden   = document.getElementById('reporting_to_user_id');

    const teamsByDept = @json(
      ($departments ?? collect())->mapWithKeys(fn($d) => [
        $d->id => ($d->teams ?? collect())->map(fn($t) => ['id'=>$t->id,'name'=>$t->name])->values()
      ])
    );

    const deptHeads = @json(
        ($departments ?? collect())->mapWithKeys(fn($d) => [
            $d->id => [
                'id'   => $d->head?->id,
                'name' => $d->head?->name,
            ]
        ])
    );

    const oldTeamId = @json(old('team_id'));

    function refreshTeams(deptId) {
        teamSelect.innerHTML = '';

        const def = document.createElement('option');
        def.value = '';
        def.textContent = '-- No Team (Optional) --';
        teamSelect.appendChild(def);

        const teams = teamsByDept[deptId] || [];
        teams.forEach(t => {
            const opt = document.createElement('option');
            opt.value = t.id;
            opt.textContent = t.name;
            teamSelect.appendChild(opt);
        });

        if (oldTeamId && teams.some(t => String(t.id) === String(oldTeamId))) {
            teamSelect.value = String(oldTeamId);
        } else {
            teamSelect.value = '';
        }
    }

    function refreshReportsTo(deptId) {
        reportDisplay.innerHTML = '';

        const head = deptHeads[deptId] || null;

        if (head && head.id) {
            const opt = document.createElement('option');
            opt.value = head.id;
            opt.textContent = head.name + ' (Department Head)';
            reportDisplay.appendChild(opt);

            reportHidden.value = head.id;
        } else {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No department head set';
            reportDisplay.appendChild(opt);

            reportHidden.value = '';
        }
    }

    function onDeptChange() {
        const deptId = deptSelect.value;

        if (!deptId) {
            teamSelect.innerHTML = '<option value="">-- Select Department First --</option>';
            reportDisplay.innerHTML = '<option value="">-- Auto: Department Head --</option>';
            reportHidden.value = '';
            return;
        }

        refreshTeams(deptId);
        refreshReportsTo(deptId);
    }

    deptSelect.addEventListener('change', onDeptChange);
    onDeptChange();
});
</script>

</x-dashlayout>
