<x-dashlayout>

@php
    use Illuminate\Support\Facades\Route;

    // Safe route resolver (para di mag crash kahit admin. prefix or wala)
    $setHeadRoute = Route::has('admin.departments.setHead')
        ? 'admin.departments.setHead'
        : (Route::has('departments.setHead') ? 'departments.setHead' : null);

    $attachRoute = Route::has('admin.departments.members.attach')
        ? 'admin.departments.members.attach'
        : 'departments.members.attach';

    $detachRoute = Route::has('admin.departments.members.detach')
        ? 'admin.departments.members.detach'
        : 'departments.members.detach';

    $roleRoute = Route::has('admin.departments.members.role')
        ? 'admin.departments.members.role'
        : 'departments.members.role';

    function initials($name) {
        $parts = explode(' ', trim($name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last  = strtoupper(substr($parts[count($parts)-1] ?? '', 0, 1));
        return $first.$last;
    }
@endphp

<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        border-radius: 20px;
        color: white;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
    }
    .stat-card-detail {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border-left: 4px solid;
        transition: .25s;
        position: relative;
        overflow: hidden;
    }
    .stat-card-detail:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.14); }
    .stat-card-status { border-left-color:#8b5cf6; }
    .stat-card-members { border-left-color:#10b981; }
    .stat-card-head { border-left-color:#3b82f6; }
    .stat-card-detail::before {
        content:'';
        position:absolute; top:0; right:0; width:110px; height:110px;
        background: currentColor; opacity:.08; border-radius:50%;
        transform: translate(35%,-35%);
    }

    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
    }
    .filter-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        align-items: center;
    }
    .filter-item { position: relative; }
    .filter-item input, .filter-item select {
        width: 100%;
        height: 44px;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        padding: 0 14px;
        font-size: 14px;
        background: #f9fafb;
        transition: .2s;
    }
    .filter-item input:focus, .filter-item select:focus {
        outline:none; border-color:#6366f1; background:white;
    }
    .filter-item.search input { padding-left: 42px; }
    .filter-item .icon {
        position:absolute; left:14px; top:50%;
        transform: translateY(-50%);
        width:18px; height:18px; color:#9ca3af;
    }
    @media (max-width: 768px) { .filter-row { grid-template-columns:1fr; } }

    .user-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display:flex; align-items:center; justify-content:center;
        font-weight: 800; font-size: 0.85rem; color: white;
        background: linear-gradient(135deg, #64748b 0%, #94a3b8 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,.18);
    }

    .card {
        background:white;
        border-radius:20px;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
        border:2px solid transparent;
        overflow:hidden;
        transition:.25s;
    }
    .card:hover { transform: translateY(-6px); box-shadow: 0 15px 40px rgba(0,0,0,.15); border-color:#e5e7eb; }

    .action-btn {
        padding: .75rem 1.15rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: .875rem;
        transition: .25s;
        display:inline-flex;
        align-items:center;
        gap:.5rem;
        border:none;
        cursor:pointer;
    }
    .action-btn:hover { transform: scale(1.03); box-shadow: 0 8px 20px rgba(0,0,0,.15); }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white; }
    .btn-danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color:white; }
    .btn-soft {
        background: #fff;
        border: 2px solid #e5e7eb;
        color:#334155;
    }
    .btn-soft:hover { background:#f8fafc; }

    .pill {
        display:inline-flex; align-items:center; gap:.5rem;
        padding:.4rem .85rem; border-radius:999px;
        font-size:.75rem; font-weight:800;
        background:#eef2ff; color:#4f46e5;
        border:2px solid #c7d2fe;
    }
    .pill-active { background:#ecfdf5; color:#047857; border-color:#bbf7d0; }
    .pill-inactive { background:#f1f5f9; color:#334155; border-color:#e2e8f0; }

    .tableWrap { overflow-x:auto; }
    table { width:100%; }
    th { font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:#64748b; padding: .9rem 1rem; background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left; }
    td { padding: 1rem; border-bottom:1px solid #f1f5f9; vertical-align: middle; }
</style>

<main class="p-6 flex flex-col gap-6">

    {{-- HEADER --}}
    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-10">
            <div>
                <a href="{{ route('admin.departments.index') }}" class="inline-flex items-center gap-2 text-white/90 hover:text-white text-sm">
                    ← Back to Departments
                </a>
                <h3 class="text-3xl font-extrabold mt-2">{{ $department->name }}</h3>
                <p class="text-white/80 text-sm">Manage head and members manually from this page.</p>
            </div>

            <div class="flex gap-3">
                <button onclick="addMemberModal.showModal()" class="action-btn btn-primary">
                    ➕ Add Member
                </button>
                <button onclick="changeHeadModal.showModal()" class="action-btn btn-soft">
                    👤 Change Head
                </button>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">✕</button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
            <div class="font-semibold mb-2">Please fix the following:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="stat-card-detail stat-card-head text-blue-600">
            <p class="text-xs text-slate-500 font-semibold">Department Head</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">
                {{ $department->head?->name ?? 'No head assigned' }}
            </p>
            <p class="text-sm text-slate-500">{{ $department->head?->email ?? '—' }}</p>
        </div>

        <div class="stat-card-detail stat-card-members text-emerald-600">
            <p class="text-xs text-slate-500 font-semibold">Members</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">{{ $department->members->count() }}</p>
            <p class="text-sm text-slate-500">Total department members</p>
        </div>

        <div class="stat-card-detail stat-card-status text-purple-600">
            <p class="text-xs text-slate-500 font-semibold">Status</p>
            <div class="mt-2">
                @if($department->is_active)
                    <span class="pill pill-active">✅ Active</span>
                @else
                    <span class="pill pill-inactive">⛔ Inactive</span>
                @endif
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="filter-section">
        <div class="filter-row">
            <div class="filter-item search">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="memberSearch" type="text" placeholder="Search members (name/email)">
            </div>
            <div class="filter-item">
                <select id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="member">member</option>
                    <option value="lead">lead</option>
                </select>
            </div>
        </div>
    </div>

    {{-- MEMBERS TABLE --}}
    <div class="card">
        <div class="p-6 border-b flex items-end justify-between gap-4">
            <div>
                <h3 class="text-xl font-extrabold text-slate-800">👥 Members</h3>
                <p class="text-sm text-slate-500">Change role, set head, or remove members.</p>
            </div>
        </div>

        <div class="tableWrap">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="memberTbody">
                    @forelse($department->members as $m)
                        <tr class="member-row"
                            data-name="{{ strtolower($m->name) }}"
                            data-email="{{ strtolower($m->email) }}"
                            data-role="{{ $m->pivot->member_role ?? 'member' }}"
                        >
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar">{{ initials($m->name) }}</div>
                                    <div>
                                        <div class="font-extrabold text-slate-800">
                                            {{ $m->name }}
                                            @if((int)$department->head_user_id === (int)$m->id)
                                                <span class="ml-2 text-xs px-2 py-0.5 rounded-full bg-black text-white">HEAD</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-500">User ID: {{ $m->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-sm text-slate-600">{{ $m->email }}</td>

                            <td>
                                <form method="POST" action="{{ route($roleRoute, [$department, $m]) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="member_role" class="h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                                        <option value="member" @selected(($m->pivot->member_role ?? 'member')==='member')>member</option>
                                        <option value="lead" @selected(($m->pivot->member_role ?? 'member')==='lead')>lead</option>
                                    </select>
                                    <button type="submit" class="action-btn btn-soft" style="padding:.6rem .9rem;">Save</button>
                                </form>
                            </td>

                            <td class="text-right">
                                <div class="inline-flex gap-2">

                                    {{-- SET HEAD (only if route exists) --}}
                                    @if($setHeadRoute)
                                        <form method="POST" action="{{ route($setHeadRoute, [$department, $m]) }}"
                                              onsubmit="return confirm('Set {{ $m->name }} as department head?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="action-btn btn-soft" style="padding:.6rem .9rem;">
                                                Set Head
                                            </button>
                                        </form>
                                    @endif

                                    {{-- REMOVE --}}
                                    <form method="POST" action="{{ route($detachRoute, [$department, $m]) }}"
                                          onsubmit="return confirm('Remove {{ $m->name }} from this department?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-danger" style="padding:.6rem .9rem;">
                                            Remove
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-500">
                                No members yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ADD MEMBER MODAL --}}
    <dialog id="addMemberModal" class="modal-overlay w-full max-w-lg" style="border-radius:20px; padding:0; border:none; box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <form method="POST" action="{{ route($attachRoute, $department) }}" class="bg-white rounded-2xl p-6 space-y-4">
            @csrf
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-extrabold text-slate-800">➕ Add Member</h3>
                <button type="button" onclick="addMemberModal.close()" class="text-slate-500 hover:text-slate-800">✕</button>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">User</label>
                <select name="user_id" class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    @forelse($availableUsers as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @empty
                        <option value="" disabled>No available users</option>
                    @endforelse
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">Role</label>
                <select name="member_role" class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    <option value="member">member</option>
                    <option value="lead">lead</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="addMemberModal.close()" class="action-btn btn-soft">Cancel</button>
                <button class="action-btn btn-primary">Add Member</button>
            </div>
        </form>
    </dialog>

    {{-- CHANGE HEAD MODAL (dropdown from existing members) --}}
    <dialog id="changeHeadModal" class="modal-overlay w-full max-w-lg" style="border-radius:20px; padding:0; border:none; box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <form method="POST" action="{{ $setHeadRoute ? route($setHeadRoute, [$department, $department->members->first()?->id ?? 0]) : '#' }}"
              class="bg-white rounded-2xl p-6 space-y-4"
              onsubmit="return {{ $setHeadRoute ? 'true' : 'false' }};">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-extrabold text-slate-800">👤 Change Head</h3>
                <button type="button" onclick="changeHeadModal.close()" class="text-slate-500 hover:text-slate-800">✕</button>
            </div>

            @if(!$setHeadRoute)
                <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800">
                    Missing route for setHead. Add route or use the per-member Set Head button after fixing routes.
                </div>
            @endif

            @csrf
            @method('PATCH')

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">Choose Member</label>
                <select id="headPicker" class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    @foreach($department->members as $m)
                        <option value="{{ $m->id }}" @selected((int)$department->head_user_id === (int)$m->id)>{{ $m->name }} ({{ $m->email }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-2">This will set the selected member as department head (and make them lead).</p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="changeHeadModal.close()" class="action-btn btn-soft">Cancel</button>
                <button type="submit" class="action-btn btn-primary" onclick="return confirm('Set selected member as head?')">
                    Update Head
                </button>
            </div>
        </form>
    </dialog>

</main>

<script>
    // SEARCH + ROLE FILTER
    document.addEventListener('DOMContentLoaded', () => {
        const search = document.getElementById('memberSearch');
        const role = document.getElementById('roleFilter');
        const rows = document.querySelectorAll('.member-row');

        function applyFilter() {
            const q = (search.value || '').toLowerCase().trim();
            const r = role.value;

            let any = false;
            rows.forEach(row => {
                const name = row.dataset.name || '';
                const email = row.dataset.email || '';
                const rowRole = row.dataset.role || '';

                const okSearch = name.includes(q) || email.includes(q);
                const okRole = r === '' ? true : rowRole === r;

                const show = okSearch && okRole;
                row.style.display = show ? '' : 'none';
                if (show) any = true;
            });
        }

        search.addEventListener('input', applyFilter);
        role.addEventListener('change', applyFilter);
        applyFilter();

        // Change-head modal: set action URL dynamically (so one form lang)
        const headPicker = document.getElementById('headPicker');
        const modal = document.getElementById('changeHeadModal');
        if (headPicker && modal) {
            modal.addEventListener('close', () => {});
            headPicker.addEventListener('change', () => {
                const selected = headPicker.value;
                @if($setHeadRoute)
                    // rebuild URL: /departments/{department}/head/{user}
                    // safest: use base url then append ids
                    const base = "{{ url('departments') }}/{{ $department->id }}/head/";
                    modal.querySelector('form').action = base + selected;
                @endif
            });

            // set initial action
            @if($setHeadRoute)
                const base = "{{ url('departments') }}/{{ $department->id }}/head/";
                modal.querySelector('form').action = base + (headPicker.value || 0);
            @endif
        }
    });
</script>

</x-dashlayout>
