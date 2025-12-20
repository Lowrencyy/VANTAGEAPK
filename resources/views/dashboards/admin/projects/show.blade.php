<x-dashlayout>

@php
    function initials($name) {
        $parts = explode(' ', trim($name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last  = strtoupper(substr($parts[count($parts)-1] ?? '', 0, 1));
        return $first.$last;
    }
@endphp

<main class="p-6 flex flex-col gap-6">

    {{-- ================= HEADER ================= --}}
    <div class="sticky top-0 bg-slate-50 z-20 pb-4 pt-2">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-2xl font-bold">{{ $project->name }}</h3>
                <p class="text-xs text-slate-500">Project Overview</p>
            </div>

            <button onclick="teamModal.showModal()"
                    class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-lg">
                Manage Team
            </button>

            @php
                $backRoute = match(auth()->user()->role) {
                    'ADMIN' => route('admin.projects.index'),
                    'EXECUTIVES' => route('executive.projects.index'),
                    'PROJECT_MANAGER' => route('pm.projects.index'),
                    default => route('admin.projects.index')
                };
            @endphp

            <a href="{{ $backRoute }}"
               class="px-3 py-1.5 text-xs rounded-lg border bg-white">
                ← Back
            </a>
        </div>
    </div>

    {{-- ================= STATS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['Status', ucfirst($project->status)],
            ['Total Price', '₱'.number_format($project->total_price)],
            ['Client Paid', '₱'.number_format($project->client_paid)],
            ['Remaining', '₱'.number_format($project->remaining_balance)]
        ] as [$label,$value])
        <div class="bg-white border rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">{{ $label }}</p>
            <p class="font-semibold text-lg">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    {{-- ================= MAIN ================= --}}
    <div>

        {{-- TASKS --}}
        <div>
            <div class="flex justify-between items-center mb-3">
                <h4 class="text-sm font-semibold">Tasks</h4>
                <button onclick="addTaskModal.showModal()"
                        class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-lg">
                    + Add Task
                </button>
            </div>

            {{-- FILTERS --}}
            <div class="grid sm:grid-cols-3 gap-3 mb-4">
                {{-- Search Bar --}}
                <div class="relative">
                    <input
                        type="text"
                        id="taskSearch"
                        placeholder="Search tasks by title or description..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs pl-9 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <svg class="w-4 h-4 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                {{-- Status Filter --}}
                <select
                    id="statusFilter"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="in_review">In Review</option>
                    <option value="completed">Completed</option>
                </select>

                {{-- Employee Filter --}}
                <select
                    id="employeeFilter"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">All Team Members</option>
                    <option value="unassigned">Unassigned</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- No Results Message --}}
            <div id="noResults" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center mb-4">
                <p class="text-xs text-yellow-700">No tasks found matching your filters.</p>
            </div>

            <div id="taskContainer" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 max-h-[650px] overflow-y-auto pr-2">
                @foreach($project->tasks as $task)
                <div class="task-card bg-white border rounded-2xl p-4 shadow-sm flex flex-col gap-3"
                     data-status="{{ $task->status }}"
                     data-title="{{ strtolower($task->title) }}"
                     data-description="{{ strtolower($task->description) }}"
                     data-assigned="{{ $task->assigned_to_id ?? '' }}">

                    <div class="flex justify-between items-start">
                        <h5 class="font-semibold text-sm flex-1 pr-2">{{ $task->title }}</h5>
                        <div class="flex gap-2 flex-shrink-0">
                            <button onclick="editTaskModal{{ $task->id }}.showModal()"
                                    class="text-[10px] text-blue-600 underline">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-[10px]"
                                        onclick="return confirm('Delete task?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Approve Button (only show if status is in_review) --}}
                    @if($task->status === 'in_review')
                        @php
                            $approveRoute = match(auth()->user()->role) {
                                'ADMIN' => 'admin.tasks.approve',
                                'EXECUTIVES' => 'executive.tasks.approve',
                                'PROJECT_MANAGER' => 'pm.tasks.approve',
                                default => 'admin.tasks.approve'
                            };
                        @endphp
                        <form method="POST" action="{{ route($approveRoute, $task) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                    class="w-full px-3 py-2 bg-emerald-600 text-white text-xs rounded-lg hover:bg-emerald-700 transition-colors flex items-center justify-center gap-1"
                                    onclick="return confirm('Approve and mark this task as completed?')">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve & Complete
                            </button>
                        </form>
                    @endif

                    {{-- Status Badge --}}
                    <div>
                        <span class="text-[10px] px-2 py-1 rounded-full
                            {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $task->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->status === 'in_review' ? 'bg-purple-100 text-purple-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 line-clamp-2">
                        {{ $task->description }}
                    </p>

                    {{-- Assigned To --}}
                    @if($task->assignedTo)
                    <div class="flex items-center gap-2 border-t pt-2">
                        <div class="w-6 h-6 rounded-full bg-slate-300 flex items-center justify-center text-[9px] font-bold">
                            {{ initials($task->assignedTo->name) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[9px] text-slate-400">Assigned to</p>
                            <p class="text-[10px] font-medium truncate">{{ $task->assignedTo->name }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Assigned By (Creator) --}}
                    @if($task->createdBy)
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-blue-200 flex items-center justify-center text-[9px] font-bold">
                            {{ initials($task->createdBy->name) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[9px] text-slate-400">Assigned by</p>
                            <p class="text-[10px] font-medium truncate">{{ $task->createdBy->name }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Approved By --}}
                    @if($task->status === 'completed' && $task->approvedBy)
                    <div class="flex items-center gap-2 bg-green-50 -mx-4 -mb-4 px-4 py-2 rounded-b-2xl">
                        <div class="w-6 h-6 rounded-full bg-green-200 flex items-center justify-center text-[9px] font-bold">
                            {{ initials($task->approvedBy->name) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[9px] text-green-600">Approved by</p>
                            <p class="text-[10px] font-medium text-green-700 truncate">{{ $task->approvedBy->name }}</p>
                            @if($task->approved_at)
                                <p class="text-[9px] text-green-600">{{ \Carbon\Carbon::parse($task->approved_at)->format('M d, Y  h:i A') }}</p>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Dates --}}
                    <div class="border-t pt-2 space-y-1">
                        <p class="text-[10px] text-slate-600 flex items-center gap-1">
                            📝 Assigned: {{ $task->created_at ? $task->created_at->format('M d, Y  h:i A') : '—' }}
                        </p>

                        @if($task->started_at)
                        <p class="text-[10px] text-slate-600 flex items-center gap-1">
                            ▶️ Started: {{ \Carbon\Carbon::parse($task->started_at)->format('M d, Y  h:i A') }}
                        </p>
                        @endif

                        @if($task->finished_at)
                        <p class="text-[10px] text-slate-600 flex items-center gap-1">
                            ✅ Finished: {{ \Carbon\Carbon::parse($task->finished_at)->format('M d, Y  h:i A') }}
                        </p>
                        @endif

                        <p class="text-[10px] text-slate-600 flex items-center gap-1">
                            ⏰ Due: {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Not set' }}
                        </p>
                    </div>

                    {{-- Progress Bar --}}
                    <div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-2 bg-green-500 transition-all duration-300" style="width: {{ $task->progress }}%"></div>
                        </div>
                        <p class="text-right text-[10px] mt-1">{{ $task->progress }}%</p>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ================= ADD TASK MODAL ================= --}}
    <dialog id="addTaskModal" class="rounded-xl backdrop:bg-black/60 p-0 w-full max-w-3xl mx-auto">
        <form method="POST" action="{{ route('admin.projects.tasks.store',$project) }}"
              class="p-6 space-y-4 bg-white rounded-xl">
            @csrf

            <h3 class="text-sm font-semibold">Add Task</h3>

            <input name="title" required placeholder="Title"
                   class="w-full border rounded-md p-2 text-[12px]">

            <textarea name="description" rows="3"
                      class="w-full border rounded-md p-2 text-[12px]"
                      placeholder="Description"></textarea>

            <div>
                <label class="text-[11px] font-semibold">Due Date</label>
                <input type="date" name="due_date"
                       class="w-full border rounded-md p-2 text-[12px] mt-1">
            </div>

            <select name="assigned_to_id" class="w-full border rounded-md p-2 text-[12px]">
                <option value="">Select team member...</option>
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>

            <select name="status" class="w-full border rounded-md p-2 text-[12px]">
                <option value="pending">Pending</option>
            </select>

            <select name="priority" class="w-full border rounded-md p-2 text-[12px]">
                <option value="not_priority">Not Priority</option>
                <option value="priority">Priority</option>
                <option value="urgent">Urgent</option>
            </select>

            {{-- ✅ CHECKLIST (Sub-tasks) --}}
            <div class="border-t pt-3 space-y-2">
                <p class="text-[11px] font-semibold">Checklist (Sub-tasks)</p>

                <div x-data="{ items: [''] }" class="space-y-2">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex gap-2">
                            <input type="text"
                                   :name="'checklist_items[' + index + ']'"
                                   x-model="items[index]"
                                   class="w-full border rounded-md p-2 text-[12px]"
                                   placeholder="e.g. Buy materials / Install / Testing">
                            <button type="button"
                                    class="px-2 text-xs text-red-600"
                                    @click="items.splice(index, 1)"
                                    x-show="items.length > 1">
                                Remove
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            class="text-[11px] text-blue-600 underline"
                            @click="items.push('')">
                        + Add checklist item
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="addTaskModal.close()"
                        class="px-3 py-1.5 bg-slate-200 text-xs rounded-md">
                    Cancel
                </button>
                <button class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-md">
                    Save
                </button>
            </div>
        </form>
    </dialog>

    {{-- ================= EDIT TASK MODALS ================= --}}
    @foreach($project->tasks as $task)
    <dialog id="editTaskModal{{ $task->id }}"
            class="rounded-xl backdrop:bg-black/60 p-0 w-full max-w-3xl mx-auto">

        <form method="POST" action="{{ route('admin.tasks.update',$task) }}"
              class="p-6 space-y-4 bg-white rounded-xl">
            @csrf @method('PUT')

            <h3 class="text-sm font-semibold">Edit Task</h3>

            <input name="title" value="{{ $task->title }}"
                   class="w-full border rounded-md p-2 text-[12px]">

            <textarea name="description" rows="3"
                      class="w-full border rounded-md p-2 text-[12px]">{{ $task->description }}</textarea>

            <div>
                <label class="text-[11px] font-semibold">Due Date</label>
                <input type="date" name="due_date"
                       value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}"
                       class="w-full border rounded-md p-2 text-[12px] mt-1">
            </div>

            <select name="assigned_to_id" class="w-full border rounded-md p-2 text-[12px]">
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}" @selected($task->assigned_to_id==$member->id)>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="w-full border rounded-md p-2 text-[12px]">
                @foreach(['pending','not_started','in_progress','in_review','completed'] as $s)
                    <option value="{{ $s }}" @selected($task->status==$s)>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>

            <select name="priority" class="w-full border rounded-md p-2 text-[12px]">
                @foreach(['not_priority','priority','urgent'] as $p)
                    <option value="{{ $p }}" @selected($task->priority==$p)>
                        {{ ucfirst($p) }}
                    </option>
                @endforeach
            </select>

            {{-- ✅ CHECKLIST --}}
            <div class="border-t pt-3 space-y-2">
                <p class="text-[11px] font-semibold">Checklist (Sub-tasks)</p>

                @foreach($task->items as $item)
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="checklist_completed[{{ $item->id }}]" value="0">

                        <input type="checkbox"
                               name="checklist_completed[{{ $item->id }}]"
                               value="1"
                               @checked($item->is_completed)
                               class="w-4 h-4 shrink-0">

                        <input name="update_checklist[{{ $item->id }}]"
                               value="{{ $item->title }}"
                               class="w-full border rounded-md p-2 text-[12px]">
                    </div>
                @endforeach

                <div x-data="{ items:[''] }">
                    <template x-for="(item,index) in items" :key="index">
                        <input :name="'new_checklist['+index+']'"
                               class="w-full border rounded-md p-2 text-[12px] mt-2"
                               placeholder="New checklist item">
                    </template>

                    <button type="button" @click="items.push('')"
                            class="text-[11px] text-blue-600 underline">
                        + Add checklist item
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button"
                        onclick="editTaskModal{{ $task->id }}.close()"
                        class="px-3 py-1.5 bg-slate-200 text-xs rounded-md">
                    Cancel
                </button>
                <button class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-md">
                    Update
                </button>
            </div>

        </form>
    </dialog>
    @endforeach

    {{-- ================= TEAM MODAL ================= --}}
    <dialog id="teamModal"
            class="rounded-xl backdrop:bg-black/60 p-0 w-full max-w-md mx-auto">

        <div class="bg-white rounded-xl p-6 space-y-4">

            <h3 class="text-sm font-semibold">Manage Team Members</h3>

            <div class="space-y-2">
                @foreach($teamMembers as $member)
                <div class="flex justify-between items-center border-b pb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-slate-300 flex items-center justify-center text-xs font-bold">
                            {{ initials($member->name) }}
                        </div>
                        <span class="text-sm">{{ $member->name }}</span>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.projects.team.remove', [$project, $member]) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-500 text-[10px]"
                                onclick="return confirm('Remove member?')">
                            Remove
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <form method="POST"
                  action="{{ route('admin.projects.team.add', $project) }}"
                  class="pt-3 space-y-3">
                @csrf

                <label class="text-[11px] font-semibold">Add team member</label>
                <select name="user_id"
                        class="w-full border rounded-md p-2 text-[12px]">
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex justify-end gap-2">
                    <button type="button"
                            onclick="teamModal.close()"
                            class="px-3 py-1.5 bg-slate-200 text-xs rounded-md">
                        Close
                    </button>
                    <button class="px-3 py-1.5 bg-blue-600 text-white text-xs rounded-md">
                        Add Member
                    </button>
                </div>
            </form>

        </div>
    </dialog>

    {{-- ================= TOAST NOTIFICATION ================= --}}
    <div
        x-data="{
            show: {{ session()->has('success') || session()->has('error') || session()->has('info') ? 'true' : 'false' }},
            message: '{{ session('success') ?? session('error') ?? session('info') }}',
            type: '{{ session('success') ? 'success' : (session('error') ? 'error' : 'info') }}'
        }"
        x-init="if(show){ setTimeout(() => show = false, 3000) }"
        x-show="show"
        x-transition
        class="fixed top-5 right-5 z-50"
    >
        <div
            :class="{
                'bg-green-600': type === 'success',
                'bg-red-600': type === 'error',
                'bg-blue-600': type === 'info'
            }"
            class="text-white px-4 py-3 rounded-lg shadow-lg text-sm flex items-center gap-2"
        >
            <span x-show="type === 'success'">✅</span>
            <span x-show="type === 'error'">❌</span>
            <span x-show="type === 'info'">ℹ️</span>

            <span x-text="message"></span>
        </div>
    </div>

</main>

<script src="//unpkg.com/alpinejs" defer></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('taskSearch');
    const statusFilter = document.getElementById('statusFilter');
    const employeeFilter = document.getElementById('employeeFilter');
    const taskCards = document.querySelectorAll('.task-card');
    const noResults = document.getElementById('noResults');

    function filterTasks() {
        const searchTerm = (searchInput.value || '').toLowerCase();
        const selectedStatus = statusFilter.value;
        const selectedEmployee = employeeFilter.value;

        let visibleCount = 0;

        taskCards.forEach(card => {
            const title = card.dataset.title || '';
            const description = card.dataset.description || '';
            const status = card.dataset.status || '';
            const assigned = card.dataset.assigned || '';

            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);

            // All Status => show all EXCEPT completed
            // Specific status => show only that status
            const matchesStatus =
                selectedStatus === ''
                    ? status !== 'completed'
                    : status === selectedStatus;

            // Employee filter
            const matchesEmployee =
                selectedEmployee === ''
                    ? true
                    : selectedEmployee === 'unassigned'
                        ? assigned === ''
                        : assigned === selectedEmployee;

            const shouldShow = matchesSearch && matchesStatus && matchesEmployee;

            if (shouldShow) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', filterTasks);
    statusFilter.addEventListener('change', filterTasks);
    employeeFilter.addEventListener('change', filterTasks);

    // initial load
    filterTasks();
});
</script>

</x-dashlayout>
