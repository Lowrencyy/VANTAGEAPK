<x-dashlayout>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .section-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 1.25rem;
            border-radius: 16px;
            color: white;
        }
    </style>

    {{-- IMPORTANT: ito yung content area, dito natin ibo-bound yung modal para hindi tumama sa sidebar --}}
    <main class="p-6 flex flex-col gap-6" data-modal-scope>

        {{-- Header --}}
        <div class="section-header shadow-lg">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h4 class="text-2xl font-bold text-white mb-1">User Management</h4>
                    <p class="text-black/80 text-sm">All Employee Users (CRUD)</p>
                </div>

                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold transition">
                    <i class="mgc_add_line text-xl"></i>
                    Add Employee
                </a>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Table --}}
        <div class="glass-card rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 border-b border-slate-200 flex items-center justify-between">
                <div class="font-bold text-slate-900">All Employee Users</div>
                <div class="text-sm text-slate-600">Total: {{ $users->count() }}</div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-900 text-black">
                        <tr class="text-left">
                            <th class="px-4 py-3 w-[80px]">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Position</th>
                            <th class="px-4 py-3">Employment Type</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Work Location</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3 w-[180px]">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 bg-white text-slate-900">
                        @forelse($users as $u)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-800">#{{ $u->id }}</td>

                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">
                                        {{ $u->first_name }} {{ $u->last_name }}
                                    </div>
                                    <div class="text-xs text-slate-700">{{ $u->email }}</div>
                                </td>

                                <td class="px-4 py-3 text-slate-800">
                                    {{ optional($u->department)->name ?? ($u->department ?? '—') }}
                                </td>

                                <td class="px-4 py-3 text-slate-800">{{ $u->position ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $u->employment_type ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $u->location ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $u->work_location ?? '—' }}</td>

                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full bg-slate-100 text-slate-900 text-xs font-semibold">
                                        {{ $u->role }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button"
                                                class="px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-black font-semibold transition inline-flex items-center gap-1"
                                                data-modal-open="editUserModal-{{ $u->id }}">
                                            <i class="mgc_edit_2_line"></i> Edit
                                        </button>

                                        <button type="button"
                                                class="px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-black font-semibold transition inline-flex items-center gap-1"
                                                data-modal-open="deleteUserModal-{{ $u->id }}">
                                            <i class="mgc_delete_2_line"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-10 text-center text-slate-600">
                                    No employee users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ✅ MODALS MUST BE OUTSIDE TABLE (IMPORTANT!) --}}
        @foreach($users as $u)

            {{-- EDIT MODAL --}}
            <div id="editUserModal-{{ $u->id }}"
                 class="fixed top-0 z-[99999] hidden"
                 aria-hidden="true">

                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px]"
                     data-modal-close="editUserModal-{{ $u->id }}"></div>

                <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6">
                    <div class="w-full max-w-3xl">
                        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col">

                            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">Edit Employee</h3>
                                    <p class="text-xs text-slate-700">#{{ $u->id }} — {{ $u->first_name }} {{ $u->last_name }}</p>
                                </div>
                                <button type="button"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-900"
                                        data-modal-close="editUserModal-{{ $u->id }}">
                                    <i class="mgc_close_line text-2xl"></i>
                                </button>
                            </div>

                            <form method="POST" action="{{ route('admin.users.update', $u->id) }}" class="flex flex-col flex-1">
                                @csrf
                                @method('PUT')

                                <div class="p-5 overflow-y-auto flex-1">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">First Name</label>
                                            <input name="first_name" value="{{ $u->first_name }}"
                                                   class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                   required>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Last Name</label>
                                            <input name="last_name" value="{{ $u->last_name }}"
                                                   class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                   required>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Email</label>
                                            <input type="email" name="email" value="{{ $u->email }}"
                                                   class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                   required>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Position</label>
                                            <input name="position" value="{{ $u->position }}"
                                                   class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Department</label>
                                            <select name="department_id"
                                                    class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                    required>
                                                <option value="" disabled>-- Select Department --</option>
                                                @foreach($departments as $d)
                                                    <option value="{{ $d->id }}" @selected((int)$u->department_id === (int)$d->id)>
                                                        {{ $d->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Employment Type</label>
                                            <select name="employment_type"
                                                    class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                    required>
                                                <option value="regular" @selected($u->employment_type === 'regular')>Regular</option>
                                                <option value="part_time" @selected($u->employment_type === 'part_time')>Part Time</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Location</label>
                                            <input name="location" value="{{ $u->location }}"
                                                   class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-800">Work Location</label>
                                            <select name="work_location"
                                                    class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200">
                                                <option value="" @selected(empty($u->work_location))>—</option>
                                                <option value="work_from_home" @selected($u->work_location === 'work_from_home')>Work From Home</option>
                                                <option value="hybrid" @selected($u->work_location === 'hybrid')>Hybrid</option>
                                                <option value="on_site" @selected($u->work_location === 'on_site')>On Site</option>
                                            </select>
                                        </div>

                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-semibold text-slate-800">Role</label>
                                            <select name="role"
                                                    class="mt-1 w-full rounded-xl border-slate-200 focus:border-indigo-400 focus:ring-indigo-200"
                                                    required>
                                                @php
                                                    $roles = [
                                                        \App\Models\User::ROLE_ADMIN,
                                                        \App\Models\User::ROLE_EXECUTIVES,
                                                        \App\Models\User::ROLE_HR,
                                                        \App\Models\User::ROLE_ACCOUNTING,
                                                        \App\Models\User::ROLE_PROJECT_MANAGER,
                                                        \App\Models\User::ROLE_NORMAL_EMPLOYEE,
                                                        \App\Models\User::ROLE_VISITOR,
                                                    ];
                                                @endphp
                                                @foreach($roles as $r)
                                                    <option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-200 bg-slate-50">
                                    <button type="button"
                                            class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-900 font-semibold hover:bg-slate-50"
                                            data-modal-close="editUserModal-{{ $u->id }}">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-black font-semibold">
                                        Save Changes
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            {{-- DELETE MODAL --}}
            <div id="deleteUserModal-{{ $u->id }}"
                 class="fixed top-0 z-[99999] hidden"
                 aria-hidden="true">

                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px]"
                     data-modal-close="deleteUserModal-{{ $u->id }}"></div>

                <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6">
                    <div class="w-full max-w-md">
                        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
                                <div class="flex items-center gap-2">
                                    <i class="mgc_warning_line text-2xl text-rose-600"></i>
                                    <h3 class="text-lg font-bold text-slate-900">Confirm delete</h3>
                                </div>
                                <button type="button"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-900"
                                        data-modal-close="deleteUserModal-{{ $u->id }}">
                                    <i class="mgc_close_line text-2xl"></i>
                                </button>
                            </div>

                            <div class="p-5">
                                <p class="text-sm text-slate-900">
                                    Are you sure you want to delete this employee? This action cannot be undone.
                                </p>

                                <div class="mt-3 rounded-xl bg-slate-50 border border-slate-200 p-3 text-sm">
                                    <div class="font-semibold text-slate-900">
                                        #{{ $u->id }} — {{ $u->first_name }} {{ $u->last_name }}
                                    </div>
                                    <div class="text-slate-800">{{ $u->email }}</div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-200 bg-slate-50">
                                <button type="button"
                                        class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-900 font-semibold hover:bg-slate-50"
                                        data-modal-close="deleteUserModal-{{ $u->id }}">
                                    Cancel
                                </button>

                                <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-black font-semibold">
                                        Yes, Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </main>

    {{-- Modal JS: viewport-centered ALWAYS + bounded to content width (no sidebar overlap) --}}
    <script>
        (function () {
            const scope = document.querySelector('[data-modal-scope]');

            function applyBounds(modalEl) {
                if (!scope || !modalEl) return;
                const rect = scope.getBoundingClientRect();

                // Confine overlay to the content area (not sidebar)
                modalEl.style.left = rect.left + 'px';
                modalEl.style.width = rect.width + 'px';
                modalEl.style.height = '100vh';
            }

            function openModal(id) {
                const el = document.getElementById(id);
                if (!el) return;

                applyBounds(el);
                el.style.top = '0px';
                el.classList.remove('hidden');
                el.setAttribute('aria-hidden', 'false');

                // Optional: lock background scroll
                document.documentElement.classList.add('overflow-hidden');
            }

            function closeModal(id) {
                const el = document.getElementById(id);
                if (!el) return;

                el.classList.add('hidden');
                el.setAttribute('aria-hidden', 'true');

                el.style.left = '';
                el.style.width = '';
                el.style.height = '';
                el.style.top = '';

                document.documentElement.classList.remove('overflow-hidden');
            }

            document.querySelectorAll('[data-modal-open]').forEach(btn => {
                btn.addEventListener('click', () => openModal(btn.getAttribute('data-modal-open')));
            });

            document.querySelectorAll('[data-modal-close]').forEach(btn => {
                btn.addEventListener('click', () => closeModal(btn.getAttribute('data-modal-close')));
            });

            // keep centered/bounded even when resized
            window.addEventListener('resize', () => {
                document.querySelectorAll('[id^="editUserModal-"], [id^="deleteUserModal-"]').forEach(modal => {
                    if (!modal.classList.contains('hidden')) applyBounds(modal);
                });
            });

            // ESC close
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('[id^="editUserModal-"], [id^="deleteUserModal-"]').forEach(modal => {
                        if (!modal.classList.contains('hidden')) closeModal(modal.id);
                    });
                }
            });
        })();
    </script>
</x-dashlayout>
