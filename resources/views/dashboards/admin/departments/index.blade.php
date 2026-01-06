<x-dashlayout>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="p-6 max-w-7xl mx-auto">

            {{-- Success Alert with Animation --}}
            @if(session('success'))
                <div class="mb-6 animate-slide-down">
                    <div class="p-4 rounded-2xl bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-green-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-green-900 font-semibold">{{ session('success') }}</span>
                            </div>
                            <button onclick="this.closest('.animate-slide-down').remove()" class="text-green-700 hover:text-green-900 transition p-2 rounded-xl hover:bg-green-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Error Alert --}}
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-extrabold text-red-900 mb-2">Please fix the following errors:</div>
                            <ul class="space-y-1">
                                @foreach($errors->all() as $err)
                                    <li class="text-sm text-red-800 flex items-start gap-2">
                                        <span class="text-red-400 mt-0.5">•</span>
                                        <span>{{ $err }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Header Section --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-slate-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold tracking-tight  bg-clip-text bg-gradient-to-r from-indigo-700 to-purple-700 text-indigo-600">
                            Departments
                        </h1>
                        <p class="text-slate-600">Manage departments and assign members to teams</p>
                    </div>
                </div>
            </div>

            {{-- Filters & Search --}}
            <div class="mb-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex items-center gap-2">
                        {{-- Tabs --}}
                        <div class="flex gap-2 p-1 bg-gray-100 rounded-xl">
                            <a href="{{ route('admin.departments.index', ['status' => 'active']) }}"
                               class="px-6 py-2 rounded-lg text-sm font-bold transition-all
                               {{ ($status ?? 'active') === 'active' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                Active
                                <span class="ml-2 text-xs {{ ($status ?? 'active') === 'active' ? 'text-slate-600' : 'text-slate-400' }}">
                                    {{ $departments->where('is_active', true)->count() }}
                                </span>
                            </a>

                            <a href="{{ route('admin.departments.index', ['status' => 'inactive']) }}"
                               class="px-6 py-2 rounded-lg text-sm font-bold transition-all
                               {{ ($status ?? 'active') === 'inactive' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                Inactive
                                <span class="ml-2 text-xs {{ ($status ?? 'active') === 'inactive' ? 'text-slate-600' : 'text-slate-400' }}">
                                    {{ $departments->where('is_active', false)->count() }}
                                </span>
                            </a>
                        </div>

                        {{-- Add Department Button --}}
                        <button onclick="openModal('create')"
                                class="group px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-slate-50 hover:from-indigo-700 hover:to-purple-700 transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="text-sm font-bold">Add Department</span>
                        </button>
                    </div>

                    {{-- Search --}}
                    <div class="relative w-full lg:w-80">
                        <input id="searchInput" type="text" placeholder="Search departments..."
                               class="w-full pl-11 pr-10 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white text-slate-900 placeholder:text-slate-400">
                        <div class="absolute left-4 top-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button id="searchClear" type="button"
                                class="hidden absolute right-3 top-2.5 p-1.5 rounded-lg cursor-pointer text-slate-400 hover:text-slate-700 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Table Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-indigo-100">
                                <th class="py-4 px-6 text-left text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Department</th>
                                <th class="py-4 px-6 text-left text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Head</th>
                                <th class="py-4 px-6 text-left text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Members</th>
                                <th class="py-4 px-6 text-left text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Description</th>
                                <th class="py-4 px-6 text-left text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Status</th>
                                <th class="py-4 px-6 text-right text-xs font-extrabold text-indigo-900 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($departments as $dept)
                                @php
                                    $payload = [
                                        'id' => $dept->id,
                                        'name' => $dept->name,
                                        'head_user_id' => $dept->head_user_id,
                                        'description' => $dept->description,
                                        'is_active' => (bool) $dept->is_active,
                                    ];
                                @endphp

                                <tr class="dept-row hover:bg-gray-50 transition-colors group" data-name="{{ strtolower($dept->name) }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center group-hover:from-indigo-200 group-hover:to-purple-200 transition-colors border border-indigo-200/40">
                                                <span class="text-lg font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-700 to-purple-700">
                                                    {{ strtoupper(substr($dept->name, 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-indigo-600">{{ $dept->name }}</div>
                                                <div class="text-xs text-slate-500">ID: #{{ $dept->id }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        @if($dept->head)
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-100 to-orange-200 flex items-center justify-center border border-amber-200/50">
                                                    <span class="text-xs font-extrabold text-orange-800">{{ strtoupper(substr($dept->head->name, 0, 1)) }}</span>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-slate-900">{{ $dept->head->name }}</div>
                                                    <div class="text-xs text-slate-500">{{ $dept->head->email }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-sm text-slate-400">No head assigned</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6">
                                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gradient-to-r from-cyan-50 to-blue-50 border border-cyan-200">
                                            <svg class="w-4 h-4 text-cyan-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <span class="text-sm font-extrabold text-cyan-800">{{ $dept->members_count ?? ($dept->members?->count() ?? 0) }}</span>
                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        <div class="text-sm text-slate-600 max-w-xs truncate">
                                            {{ $dept->description ?? '—' }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        @if($dept->is_active)
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-extrabold bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border border-green-200">
                                                <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-extrabold bg-gray-100 text-slate-600 border border-gray-200">
                                                <span class="w-2 h-2 rounded-full bg-gray-400 mr-2"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.departments.show', $dept) }}"
                                               class="px-4 py-2 rounded-xl border-2 border-indigo-200 text-sm font-bold text-indigo-800 hover:bg-indigo-50 transition-all flex items-center gap-2">
                                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </a>

                                            <button onclick='openModal("edit", @json($payload))'
                                                    class="px-4 py-2 rounded-xl border-2 border-amber-200 text-sm font-bold text-amber-800 hover:bg-amber-50 transition-all flex items-center gap-2">
                                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </button>

                                            <button onclick='openDeleteModal(@json(["id"=>$dept->id,"name"=>$dept->name]))'
                                                    class="px-4 py-2 rounded-xl border-2 border-red-200 text-sm font-bold text-red-800 hover:bg-red-50 transition-all flex items-center gap-2">
                                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                                                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            </div>
                                            <p class="text-slate-700 font-bold">No departments found</p>
                                            <p class="text-sm text-slate-500 mt-1">Get started by creating your first department</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Create/Edit Modal --}}
    <div id="departmentModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all animate-scale-in">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 flex items-center justify-between">
                <h3 id="modalTitle" class="text-xl font-extrabold text-slate-50">Add Department</h3>
                <button onclick="closeModal()" class="text-slate-200 hover:text-slate-50 transition-colors p-2 rounded-xl hover:bg-white/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="departmentForm" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Department Name
                        <span class="text-red-500">*</span>
                    </label>
                    <input id="name" type="text" name="name" required
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-slate-900 placeholder:text-slate-400"
                           placeholder="e.g. IT Department">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Department Head
                        <span class="text-xs font-normal text-slate-400">(optional)</span>
                    </label>
                    <select id="head_user_id" name="head_user_id"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-slate-900">
                        <option value="">-- Select Head --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Description
                        <span class="text-xs font-normal text-slate-400">(optional)</span>
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all resize-none text-slate-900 placeholder:text-slate-400"
                              placeholder="Brief description of the department..."></textarea>
                </div>

                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-5 h-5 text-indigo-600 border-2 border-gray-300 rounded focus:ring-indigo-500 focus:ring-2" checked>
                    <label for="is_active" class="text-sm font-bold text-slate-900">Mark as active</label>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-slate-50 font-extrabold hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Save Department
                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 py-3 rounded-xl border-2 border-gray-200 text-slate-700 font-extrabold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all animate-scale-in">
            <div class="p-8">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>

                <h3 class="text-xl font-extrabold text-slate-900 text-center mb-2">Delete Department</h3>
                <p class="text-slate-600 text-center mb-6">
                    Are you sure you want to delete
                    <span class="font-extrabold text-slate-900" id="deleteDeptName"></span>?
                    <br>
                    <span class="text-sm text-red-700 font-semibold">This action cannot be undone.</span>
                </p>

                <form id="deleteForm" method="POST" class="flex gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 px-6 py-3 rounded-xl border-2 border-gray-200 text-slate-700 font-extrabold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-6 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-700 text-slate-50 font-extrabold hover:from-red-700 hover:to-red-800 transition-all shadow-lg hover:shadow-xl">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <style>
        @keyframes slide-down {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes scale-in {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-slide-down { animation: slide-down 0.3s ease-out; }
        .animate-scale-in { animation: scale-in 0.2s ease-out; }
    </style>

    <script>
        // Enhanced Search with Clear Button
        const searchInput = document.getElementById('searchInput');
        const searchClear = document.getElementById('searchClear');

        if (searchInput && searchClear) {
            searchInput.addEventListener('input', function() {
                const query = (this.value || '').toLowerCase().trim();

                searchClear.classList.toggle('hidden', query === '');

                document.querySelectorAll('.dept-row').forEach(row => {
                    const name = row.dataset.name || '';
                    row.style.display = name.includes(query) ? '' : 'none';
                });
            });

            searchClear.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.focus();
            });
        }

        function openModal(mode, data = null) {
            const modal = document.getElementById('departmentModal');
            const form = document.getElementById('departmentForm');
            const title = document.getElementById('modalTitle');
            const method = document.getElementById('formMethod');

            form.reset();

            if (mode === 'create') {
                title.textContent = 'Add Department';
                form.action = '{{ route("admin.departments.store") }}';
                method.value = 'POST';
                document.getElementById('is_active').checked = true;
            }

            if (mode === 'edit' && data) {
                title.textContent = 'Edit Department';
                form.action = '{{ url("admin/departments") }}/' + data.id;
                method.value = 'PUT';
                document.getElementById('name').value = data.name || '';
                document.getElementById('head_user_id').value = data.head_user_id || '';
                document.getElementById('description').value = data.description || '';
                document.getElementById('is_active').checked = !!data.is_active;
            }

            modal.classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('departmentModal')?.classList.add('hidden');
        }

        function openDeleteModal(data) {
            document.getElementById('deleteDeptName').textContent = data.name;
            document.getElementById('deleteForm').action = '{{ url("admin/departments") }}/' + data.id;
            document.getElementById('deleteModal')?.classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal')?.classList.add('hidden');
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeDeleteModal();
            }
        });

        // Click outside to close
        document.getElementById('departmentModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.getElementById('deleteModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</x-dashlayout>
