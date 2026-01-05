<x-dashlayout>

@php
    function initials($name) {
        $parts = explode(' ', trim($name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last  = strtoupper(substr($parts[count($parts)-1] ?? '', 0, 1));
        return $first.$last;
    }

    // route name fallback (para di mag 500)
    $setHeadRoute = \Illuminate\Support\Facades\Route::has('admin.departments.setHead')
        ? 'admin.departments.setHead'
        : (\Illuminate\Support\Facades\Route::has('departments.setHead') ? 'departments.setHead' : null);

    $attachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.members.attach')
        ? 'admin.departments.members.attach'
        : (\Illuminate\Support\Facades\Route::has('departments.members.attach') ? 'departments.members.attach' : null);

    $detachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.members.detach')
        ? 'admin.departments.members.detach'
        : (\Illuminate\Support\Facades\Route::has('departments.members.detach') ? 'departments.members.detach' : null);

    $roleRoute = \Illuminate\Support\Facades\Route::has('admin.departments.members.role')
        ? 'admin.departments.members.role'
        : (\Illuminate\Support\Facades\Route::has('departments.members.role') ? 'departments.members.role' : null);

    // ✅ Teams routes (safe fallbacks)
    $teamStoreRoute = \Illuminate\Support\Facades\Route::has('admin.departments.teams.store')
        ? 'admin.departments.teams.store' : null;

    $teamUpdateRoute = \Illuminate\Support\Facades\Route::has('admin.departments.teams.update')
        ? 'admin.departments.teams.update' : null;

    $teamDestroyRoute = \Illuminate\Support\Facades\Route::has('admin.departments.teams.destroy')
        ? 'admin.departments.teams.destroy' : null;

    // ✅ Team members routes
    $teamMemberAttachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.teams.members.attach')
        ? 'admin.departments.teams.members.attach' : null;

    $teamMemberDetachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.teams.members.detach')
        ? 'admin.departments.teams.members.detach' : null;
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

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border-left: 4px solid;
        transition: .25s;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.14); }
    .stat-head { border-left-color:#3b82f6; }
    .stat-members { border-left-color:#10b981; }
    .stat-status { border-left-color:#8b5cf6; }
    .stat-teams { border-left-color:#f59e0b; }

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

    .card {
        background:white;
        border-radius:20px;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
        border:2px solid transparent;
        overflow:hidden;
    }

    .user-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display:flex; align-items:center; justify-content:center;
        font-weight: 800; font-size: 0.85rem; color: white;
        background: linear-gradient(135deg, #64748b 0%, #94a3b8 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,.18);
    }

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
    .btn-soft { background:#fff; border:2px solid #e5e7eb; color:#334155; }
    .btn-soft:hover { background:#f8fafc; }
    .btn-warning { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color:white; }

    table { width:100%; }
    th { font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:#64748b; padding:.9rem 1rem; background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left; }
    td { padding: 1rem; border-bottom:1px solid #f1f5f9; vertical-align: middle; }

    dialog::backdrop { background: rgba(0,0,0,.5); }
</style>

<main class="p-6 flex flex-col gap-6">

    {{-- HEADER --}}
    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-10">
            <div>
                <a href="{{ route('admin.departments.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-bold transition">
                    ← Back
                </a>

                <h3 class="text-3xl font-extrabold mt-3">{{ $department->name }}</h3>
                <p class="text-white/80 text-sm">Manual management: add members here, change role, set head, create teams.</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <button type="button" onclick="addMemberModal.showModal()" class="action-btn btn-primary">➕ Add Member</button>

                @if($teamStoreRoute)
                    <button type="button" onclick="addTeamModal.showModal()" class="action-btn btn-warning">➕ Add Team</button>
                @endif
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
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card stat-head">
            <p class="text-xs text-slate-500 font-semibold">Department Head</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">{{ $department->head?->name ?? 'No head' }}</p>
            <p class="text-sm text-slate-500">{{ $department->head?->email ?? '—' }}</p>
        </div>

        <div class="stat-card stat-members">
            <p class="text-xs text-slate-500 font-semibold">Members</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">{{ $department->members->count() }}</p>
            <p class="text-sm text-slate-500">Total members</p>
        </div>

        <div class="stat-card stat-teams">
            <p class="text-xs text-slate-500 font-semibold">Teams</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">{{ $department->teams?->count() ?? 0 }}</p>
            <p class="text-sm text-slate-500">Inside this department</p>
        </div>

        <div class="stat-card stat-status">
            <p class="text-xs text-slate-500 font-semibold">Status</p>
            <p class="font-extrabold text-xl text-slate-800 mt-1">{{ $department->is_active ? 'Active' : 'Inactive' }}</p>
            <p class="text-sm text-slate-500">No deactivate button here</p>
        </div>
    </div>

    {{-- ==================== TEAMS SECTION ==================== --}}
    <div class="card">
        <div class="p-6 border-b flex items-start justify-between gap-4">
            <div>
                <h3 class="text-xl font-extrabold text-slate-800">🧩 Teams</h3>
                <p class="text-sm text-slate-500">Create teams, set leader, add/remove members per team.</p>
            </div>

            @if(!$teamStoreRoute || !$teamMemberAttachRoute || !$teamMemberDetachRoute)
                <div class="p-3 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm">
                    Some team routes missing — buttons may hide.
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Team</th>
                        <th>Leader</th>
                        <th>Members</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($department->teams ?? collect() as $t)
                    @php
                        $teamLabel = $t->name ?? $t->team_name ?? ('Team #'.$t->id);
                        $teamMembers = $t->members ?? collect();
                    @endphp

                    <tr>
                        <td class="font-extrabold text-slate-800">{{ $teamLabel }}</td>

                        <td class="text-slate-600">
                            {{ $t->leader?->name ?? '—' }}
                            @if($t->leader?->email)
                                <div class="text-xs text-slate-500">{{ $t->leader->email }}</div>
                            @endif
                        </td>

                        <td class="text-slate-700 font-semibold">
                            {{ $teamMembers->count() }}
                        </td>

                        <td class="text-right">
                            <div class="inline-flex gap-2 flex-wrap justify-end">

                                {{-- Update Leader --}}
                                @if($teamUpdateRoute)
                                    <form method="POST" action="{{ route($teamUpdateRoute, [$department, $t]) }}" class="inline-flex gap-2 items-center">
                                        @csrf
                                        @method('PATCH')

                                        <select name="leader_user_id" class="h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                                            <option value="">-- No Leader --</option>
                                            @foreach($department->members as $m)
                                                <option value="{{ $m->id }}" @selected((int)$t->leader_user_id === (int)$m->id)>
                                                    {{ $m->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button class="action-btn btn-soft" style="padding:.6rem .9rem;">Save</button>
                                    </form>
                                @endif

                                {{-- Manage Members --}}
                                @if($teamMemberAttachRoute && $teamMemberDetachRoute)
                                    <button type="button"
                                            onclick="teamManageModal{{ $t->id }}.showModal()"
                                            class="action-btn btn-primary"
                                            style="padding:.6rem .9rem;">
                                        Manage Members
                                    </button>
                                @endif

                                {{-- Delete Team --}}
                                @if($teamDestroyRoute)
                                    <form method="POST" action="{{ route($teamDestroyRoute, [$department, $t]) }}"
                                          onsubmit="return confirm('Delete team {{ $teamLabel }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn btn-danger" style="padding:.6rem .9rem;">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- ==================== MANAGE TEAM MEMBERS MODAL ==================== --}}
                    @if($teamMemberAttachRoute && $teamMemberDetachRoute)
                    <dialog id="teamManageModal{{ $t->id }}" class="w-full max-w-2xl" style="border-radius:20px; padding:0; border:none; box-shadow:0 20px 60px rgba(0,0,0,.3);">
                        <div class="bg-white rounded-2xl p-6 space-y-5">

                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-xl font-extrabold text-slate-800">👥 Team: {{ $teamLabel }}</h3>
                                    <p class="text-sm text-slate-500">Add/remove members inside this team.</p>
                                </div>
                                <button type="button" onclick="teamManageModal{{ $t->id }}.close()" class="text-slate-500 hover:text-slate-800">✕</button>
                            </div>

                            {{-- Add member to team --}}
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="font-bold text-slate-700 mb-2">➕ Add Member</div>

                                <div class="filter-item search mb-3">
                                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input id="teamAddSearch{{ $t->id }}" type="text" placeholder="Search dept members to add...">
                                </div>

                                <form method="POST" action="{{ route($teamMemberAttachRoute, [$department, $t]) }}" class="flex flex-col sm:flex-row gap-3">
                                    @csrf

                                    <select id="teamAddSelect{{ $t->id }}" name="user_id"
                                            class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-white focus:outline-none focus:border-indigo-500">
                                        <option value="" disabled selected>Select member</option>
                                        @foreach(($deptUsers ?? $department->members) as $m)
                                            <option value="{{ $m->id }}"
                                                    data-name="{{ strtolower($m->name) }}"
                                                    data-email="{{ strtolower($m->email) }}">
                                                {{ $m->name }} ({{ $m->email }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <button class="action-btn btn-primary" style="justify-content:center;">
                                        Add to Team
                                    </button>
                                </form>

                                <div class="text-xs text-slate-500 mt-2">
                                    *Dept members lang ang pwedeng i-add sa team.
                                </div>
                            </div>

                            {{-- Current team members --}}
                            <div>
                                <div class="font-bold text-slate-700 mb-2">✅ Current Members ({{ $teamMembers->count() }})</div>

                                @if($teamMembers->count() === 0)
                                    <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800">
                                        No members in this team yet.
                                    </div>
                                @else
                                    <div class="space-y-2">
                                        @foreach($teamMembers as $mem)
                                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-200 bg-white">
                                                <div class="flex items-center gap-3">
                                                    <div class="user-avatar">{{ initials($mem->name) }}</div>
                                                    <div>
                                                        <div class="font-extrabold text-slate-800">
                                                            {{ $mem->name }}
                                                            @if((int)$t->leader_user_id === (int)$mem->id)
                                                                <span class="ml-2 text-xs px-2 py-0.5 rounded-full bg-black text-white">LEADER</span>
                                                            @endif
                                                        </div>
                                                        <div class="text-xs text-slate-500">{{ $mem->email }}</div>
                                                    </div>
                                                </div>

                                                <form method="POST" action="{{ route($teamMemberDetachRoute, [$department, $t, $mem]) }}"
                                                      onsubmit="return confirm('Remove {{ $mem->name }} from this team?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="action-btn btn-danger" style="padding:.55rem .9rem;">Remove</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="flex justify-end">
                                <button type="button" onclick="teamManageModal{{ $t->id }}.close()" class="action-btn btn-soft">Close</button>
                            </div>
                        </div>
                    </dialog>
                    @endif

                @empty
                    <tr>
                        <td colspan="4" class="p-10 text-center text-slate-500">No teams yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ==================== MEMBERS FILTER ==================== --}}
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
        <div class="p-6 border-b">
            <h3 class="text-xl font-extrabold text-slate-800">👥 Members</h3>
            <p class="text-sm text-slate-500">Set head / change role / remove members.</p>
        </div>

        <div class="overflow-x-auto">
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
                                @if($roleRoute)
                                    <form method="POST" action="{{ route($roleRoute, [$department, $m]) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="member_role" class="h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                                            <option value="member" @selected(($m->pivot->member_role ?? 'member')==='member')>member</option>
                                            <option value="lead" @selected(($m->pivot->member_role ?? 'member')==='lead')>lead</option>
                                        </select>
                                        <button type="submit" class="action-btn btn-soft" style="padding:.6rem .9rem;">Save</button>
                                    </form>
                                @else
                                    <span class="text-sm text-slate-500">Route not set</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <div class="inline-flex gap-2 flex-wrap justify-end">

                                    {{-- Set Head --}}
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

                                    {{-- Remove --}}
                                    @if($detachRoute)
                                        <form method="POST" action="{{ route($detachRoute, [$department, $m]) }}"
                                              onsubmit="return confirm('Remove {{ $m->name }} from this department?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-danger" style="padding:.6rem .9rem;">
                                                Remove
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-500">No members yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ==================== ADD MEMBER MODAL ==================== --}}
    <dialog id="addMemberModal" class="w-full max-w-lg" style="border-radius:20px; padding:0; border:none; box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <form method="POST" action="{{ $attachRoute ? route($attachRoute, $department) : '#' }}" class="bg-white rounded-2xl p-6 space-y-4">
            @csrf

            <div class="flex items-center justify-between">
                <h3 class="text-xl font-extrabold text-slate-800">➕ Add Member</h3>
                <button type="button" onclick="addMemberModal.close()" class="text-slate-500 hover:text-slate-800">✕</button>
            </div>

            @if(!$attachRoute)
                <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800">
                    Missing attach route.
                </div>
            @endif

            {{-- Search inside modal --}}
            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">Search User</label>
                <div class="relative">
                    <input id="addMemberSearch"
                           type="text"
                           placeholder="Type name or email..."
                           class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 pr-10 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">🔎</span>
                </div>
                <p class="text-xs text-slate-500 mt-2">Live filter ito sa list sa baba.</p>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">User</label>

                <select id="addMemberSelect"
                        name="user_id"
                        size="7"
                        class="w-full rounded-xl border-2 border-gray-200 px-3 py-2 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    @forelse($availableUsers as $u)
                        <option value="{{ $u->id }}"
                                data-name="{{ strtolower($u->name) }}"
                                data-email="{{ strtolower($u->email) }}">
                            {{ $u->name }} ({{ $u->email }})
                        </option>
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

    {{-- ==================== ADD TEAM MODAL ==================== --}}
    @if($teamStoreRoute)
    <dialog id="addTeamModal" class="w-full max-w-lg" style="border-radius:20px; padding:0; border:none; box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <form method="POST" action="{{ route($teamStoreRoute, $department) }}" class="bg-white rounded-2xl p-6 space-y-4">
            @csrf

            <div class="flex items-center justify-between">
                <h3 class="text-xl font-extrabold text-slate-800">➕ Add Team</h3>
                <button type="button" onclick="addTeamModal.close()" class="text-slate-500 hover:text-slate-800">✕</button>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">Team Name</label>
                <input name="name" required placeholder="e.g. Team A"
                       class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700 block mb-2">Team Leader (optional)</label>
                <select name="leader_user_id" class="w-full h-11 rounded-xl border-2 border-gray-200 px-3 bg-gray-50 focus:outline-none focus:border-indigo-500">
                    <option value="">-- No Leader --</option>
                    @foreach($department->members as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->email }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-2">Leader must be a department member.</p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="addTeamModal.close()" class="action-btn btn-soft">Cancel</button>
                <button class="action-btn btn-warning">Create Team</button>
            </div>
        </form>
    </dialog>
    @endif

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // ==========================
    // Members table filter
    // ==========================
    const search = document.getElementById('memberSearch');
    const role = document.getElementById('roleFilter');
    const rows = document.querySelectorAll('.member-row');

    function applyFilter() {
        const q = (search?.value || '').toLowerCase().trim();
        const r = role?.value || '';

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const email = row.dataset.email || '';
            const rowRole = row.dataset.role || '';
            const okSearch = name.includes(q) || email.includes(q);
            const okRole = r === '' ? true : rowRole === r;
            row.style.display = (okSearch && okRole) ? '' : 'none';
        });
    }

    if (search) search.addEventListener('input', applyFilter);
    if (role) role.addEventListener('change', applyFilter);
    applyFilter();

    // ==========================
    // Add Member modal filter
    // ==========================
    const addSearch = document.getElementById('addMemberSearch');
    const addSelect = document.getElementById('addMemberSelect');

    function filterAddMemberOptions() {
        if (!addSearch || !addSelect) return;

        const q = (addSearch.value || '').toLowerCase().trim();
        const options = Array.from(addSelect.options);

        let firstVisible = null;

        options.forEach(opt => {
            if (opt.disabled) return;

            const name = (opt.dataset.name || '').toLowerCase();
            const email = (opt.dataset.email || '').toLowerCase();

            const show = q === '' || name.includes(q) || email.includes(q);
            opt.hidden = !show;

            if (show && !firstVisible) firstVisible = opt;
        });

        if (firstVisible) addSelect.value = firstVisible.value;
    }

    if (addSearch) addSearch.addEventListener('input', filterAddMemberOptions);

    // reset modal filter on close
    const memberModal = document.getElementById('addMemberModal');
    if (memberModal) {
        memberModal.addEventListener('close', () => {
            if (addSearch) addSearch.value = '';
            if (addSelect) Array.from(addSelect.options).forEach(o => o.hidden = false);
        });
    }

    // ==========================
    // Team manage modal filters (per team)
    // ==========================
    @foreach($department->teams ?? collect() as $t)
        (function() {
            const s = document.getElementById('teamAddSearch{{ $t->id }}');
            const sel = document.getElementById('teamAddSelect{{ $t->id }}');

            if (!s || !sel) return;

            function applyTeamAddFilter() {
                const q = (s.value || '').toLowerCase().trim();
                const opts = Array.from(sel.options);
                let firstVisible = null;

                opts.forEach(opt => {
                    if (!opt.value) return; // skip placeholder
                    const name = (opt.dataset.name || '');
                    const email = (opt.dataset.email || '');
                    const show = q === '' || name.includes(q) || email.includes(q);
                    opt.hidden = !show;
                    if (show && !firstVisible) firstVisible = opt;
                });

                if (firstVisible) sel.value = firstVisible.value;
            }

            s.addEventListener('input', applyTeamAddFilter);

            const dlg = document.getElementById('teamManageModal{{ $t->id }}');
            if (dlg) {
                dlg.addEventListener('close', () => {
                    s.value = '';
                    Array.from(sel.options).forEach(o => o.hidden = false);
                    sel.selectedIndex = 0;
                });
            }
        })();
    @endforeach

});
</script>

</x-dashlayout>
