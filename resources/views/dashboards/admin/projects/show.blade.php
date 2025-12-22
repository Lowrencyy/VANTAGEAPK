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
                    <option value="not_started">Not Started</option>
                    <option value="in_progress">In Progress</option>
                    <option value="in_review">In Review</option>
                    <option value="completed">Completed</option>
                    <option value="reassigned">Reassigned</option>
                    <option value="reopened">Reopened</option>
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
                                    class="w-full px-3 py-2 bg-emerald-600 text-black text-xs rounded-lg hover:bg-emerald-700 transition-colors flex items-center justify-center gap-1"
                                    onclick="return confirm('Approve and mark this task as completed?')">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve & Complete
                            </button>
                        </form>
                    @endif

                    {{-- Reopen Button (only show if status is completed) --}}
                    @if($task->status === 'completed')
                        <form method="POST" action="{{ route('admin.tasks.reopen', $task) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                    class="w-full px-3 py-2 bg-orange-600 text-white text-xs rounded-lg hover:bg-orange-700 transition-colors flex items-center justify-center gap-1"
                                    onclick="return confirm('Reopen this task?')">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reopen Task
                            </button>
                        </form>
                    @endif

                    {{-- Status Badge --}}
                    <div>
                        <span class="text-[10px] px-2 py-1 rounded-full
                            {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $task->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->status === 'not_started' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $task->status === 'in_review' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $task->status === 'reassigned' ? 'bg-indigo-100 text-indigo-700' : '' }}
                            {{ $task->status === 'reopened' ? 'bg-orange-100 text-orange-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 line-clamp-2">
                        {{ $task->description }}
                    </p>

                    {{-- Reassignment Info Block --}}
                    @if($task->previous_owner_id || $task->reassigned_by_id)
                    <div class="border-t border-b {{ $task->status === 'reassigned' ? 'bg-indigo-50 border-indigo-200' : 'bg-gray-50 border-gray-200' }} -mx-4 px-4 py-3 space-y-2">
                        {{-- Previous Owner --}}
                        @if($task->previousOwner)
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full {{ $task->status === 'reassigned' ? 'bg-indigo-200' : 'bg-gray-300' }} flex items-center justify-center text-[9px] font-bold flex-shrink-0 mt-0.5">
                                {{ initials($task->previousOwner->name) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] {{ $task->status === 'reassigned' ? 'text-indigo-600' : 'text-gray-500' }} uppercase tracking-wide font-semibold">
                                    {{ $task->status === 'reassigned' ? '📤 Reassigned From' : '📋 Previously Assigned To' }}
                                </p>
                                <p class="text-[11px] font-semibold {{ $task->status === 'reassigned' ? 'text-indigo-700' : 'text-gray-700' }} truncate">
                                    {{ $task->previousOwner->name }}
                                </p>
                            </div>
                        </div>
                        @endif

                        {{-- Arrow Indicator --}}
                        @if($task->previousOwner || $task->assignedTo)
                        <div class="flex justify-center">
                            <svg class="w-4 h-4 {{ $task->status === 'reassigned' ? 'text-indigo-400' : 'text-gray-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v10.586l2.293-2.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V4a1 1 0 011-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        @endif

                        {{-- Current Assignee --}}
                        @if($task->assignedTo)
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full {{ $task->status === 'reassigned' ? 'bg-indigo-300' : 'bg-gray-400' }} flex items-center justify-center text-[9px] font-bold flex-shrink-0 mt-0.5">
                                {{ initials($task->assignedTo->name) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] {{ $task->status === 'reassigned' ? 'text-indigo-600' : 'text-gray-500' }} uppercase tracking-wide font-semibold">
                                    {{ $task->status === 'reassigned' ? '📥 Reassigned To' : '👤 Currently Assigned To' }}
                                </p>
                                <p class="text-[11px] font-semibold {{ $task->status === 'reassigned' ? 'text-indigo-700' : 'text-gray-700' }} truncate">
                                    {{ $task->assignedTo->name }}
                                </p>
                            </div>
                        </div>
                        @elseif($task->status === 'reassigned' || $task->previous_owner_id)
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[9px] font-bold flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] text-gray-500 uppercase tracking-wide font-semibold">📥 Reassigned To</p>
                                
                            </div>
                        </div>
                        @endif

                        {{-- Reassignment Meta --}}
                        @if($task->reassignedBy)
                        <div class="flex items-center gap-1.5 pt-1 border-t border-dashed {{ $task->status === 'reassigned' ? 'border-indigo-200' : 'border-gray-300' }}">
                            <svg class="w-3 h-3 {{ $task->status === 'reassigned' ? 'text-indigo-500' : 'text-gray-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-[9px] {{ $task->status === 'reassigned' ? 'text-indigo-600' : 'text-gray-500' }}">
                                {{ $task->status === 'reassigned' ? 'Reassigned' : 'Was reassigned' }} by <span class="font-semibold">{{ $task->reassignedBy->name }}</span>
                                @if($task->reassigned_at)
                                    • {{ \Carbon\Carbon::parse($task->reassigned_at)->format('M d, Y h:i A') }}
                                @endif
                            </p>
                        </div>
                        @endif

                        {{-- Reassignment Notes --}}
                        @if($task->reassignment_notes)
                        <div class="mt-2 pt-2 border-t {{ $task->status === 'reassigned' ? 'border-indigo-200' : 'border-gray-300' }}">
                            <p class="text-[9px] {{ $task->status === 'reassigned' ? 'text-indigo-600' : 'text-gray-500' }} uppercase tracking-wide mb-1 font-semibold flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                Reason / Notes:
                            </p>
                            <p class="text-[10px] {{ $task->status === 'reassigned' ? 'text-indigo-700' : 'text-gray-600' }} leading-relaxed bg-white/50 p-2 rounded border {{ $task->status === 'reassigned' ? 'border-indigo-100' : 'border-gray-200' }}">
                                {{ $task->reassignment_notes }}
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Reopened Info Block --}}
                    @if($task->reopened_by_id)
                    <div class="border-t border-b {{ $task->status === 'reopened' ? 'bg-orange-50 border-orange-200' : 'bg-gray-50 border-gray-200' }} -mx-4 px-4 py-3">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full {{ $task->status === 'reopened' ? 'bg-orange-200' : 'bg-gray-400' }} flex items-center justify-center text-[9px] font-bold flex-shrink-0 mt-0.5">
                                {{ initials($task->reopenedBy->name) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] {{ $task->status === 'reopened' ? 'text-orange-600' : 'text-gray-500' }} uppercase tracking-wide font-semibold">
                                    {{ $task->status === 'reopened' ? '🔄 Reopened By' : '🔄 Was Reopened By' }}
                                </p>
                                <p class="text-[11px] font-semibold {{ $task->status === 'reopened' ? 'text-orange-700' : 'text-gray-600' }}">
                                    {{ $task->reopenedBy->name }}
                                </p>
                                @if($task->reopened_at)
                                    <p class="text-[9px] {{ $task->status === 'reopened' ? 'text-orange-600' : 'text-gray-500' }}">
                                        {{ \Carbon\Carbon::parse($task->reopened_at)->format('M d, Y h:i A') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Reopen Notes --}}
                        @if($task->reopen_notes)
                        <div class="mt-2 pt-2 border-t {{ $task->status === 'reopened' ? 'border-orange-200' : 'border-gray-300' }}">
                            <p class="text-[9px] {{ $task->status === 'reopened' ? 'text-orange-600' : 'text-gray-500' }} uppercase tracking-wide mb-1 font-semibold flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                Reason / Notes:
                            </p>
                            <p class="text-[10px] {{ $task->status === 'reopened' ? 'text-orange-700' : 'text-gray-600' }} leading-relaxed bg-white/50 p-2 rounded border {{ $task->status === 'reopened' ? 'border-orange-100' : 'border-gray-200' }}">
                                {{ $task->reopen_notes }}
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Assigned To (if NOT part of reassignment block) --}}
                    @if($task->assignedTo && !$task->previous_owner_id && !$task->reassigned_by_id)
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
                    <div class="flex items-center gap-2 {{ $task->previous_owner_id || $task->reassigned_by_id ? '' : 'border-t pt-2' }}">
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
                    <div class="flex items-center gap-2 bg-green-50 -mx-4 px-4 py-2 border-t border-green-200">
                        <div class="w-6 h-6 rounded-full bg-green-200 flex items-center justify-center text-[9px] font-bold">
                            {{ initials($task->approvedBy->name) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[9px] text-green-600 uppercase tracking-wide font-semibold">✅ Approved by</p>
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

                        @if($task->reopened_at)
                        <p class="text-[10px] text-orange-600 flex items-center gap-1">
                            🔄 Reopened: {{ \Carbon\Carbon::parse($task->reopened_at)->format('M d, Y  h:i A') }}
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
              
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>

            <select name="status" class="w-full border rounded-md p-2 text-[12px]">
                <option value="pending">Pending</option>
                <option value="not_started">Not Started</option>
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

            <div>
                <label class="text-[11px] font-semibold">Reassign To (Optional)</label>
                <select name="assigned_to_id" class="w-full border rounded-md p-2 text-[12px]" onchange="handleReassignment(this, '{{ $task->assigned_to_id }}', {{ $task->id }})">
                   
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected($task->assigned_to_id==$member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="previous_owner_id" value="{{ $task->assigned_to_id }}">
            </div>

            {{-- Reassignment Notes Field (hidden by default) --}}
            <div id="reassignmentNotesField{{ $task->id }}" style="display: none;">
                <label class="text-[11px] font-semibold text-indigo-700 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Reason for Reassignment
                </label>
                <textarea 
                    name="reassignment_notes" 
                    rows="2"
                    class="w-full border border-indigo-300 rounded-md p-2 text-[12px] focus:ring-2 focus:ring-indigo-500 mt-1"
                    placeholder="Why is this task being reassigned? (e.g., Workload balancing, Skill mismatch, Employee unavailable...)"
                >{{ $task->reassignment_notes }}</textarea>
                <p class="text-[9px] text-indigo-600 mt-1">💡 This note will be visible to the new assignee and kept for audit trail</p>
            </div>

            <select name="status" class="w-full border rounded-md p-2 text-[12px]">
                @foreach(['pending','not_started','in_progress','in_review','completed','reassigned','reopened'] as $s)
                    <option value="{{ $s }}" @selected($task->status==$s)>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>

            <select name="priority" class="w-full border rounded-md p-2 text-[12px]">
                @foreach(['not_priority','priority','urgent'] as $p)
                    <option value="{{ $p }}" @selected($task->priority==$p)>
                        {{ ucfirst(str_replace('_', ' ', $p)) }}
                    </option>
                @endforeach
            </select>

            {{-- ✅ CHECKLIST --}}
            <div class="border-t pt-3 space-y-2">
                <p class="text-[11px] font-semibold">Checklist (Sub-tasks)</p>

                @foreach($task->items as $item)
                    <div class="flex items-center gap-2">
                        <input 
                            type="checkbox"
                            name="checklist_completed[{{ $item->id }}]"
                            value="1"
                            {{ $item->is_completed ? 'checked' : '' }}
                            class="w-4 h-4 cursor-pointer"
                        />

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

// Handle reassignment detection with notes field toggle
function handleReassignment(selectElement, originalAssignedTo, taskId) {
    const form = selectElement.closest('form');
    const statusSelect = form.querySelector('select[name="status"]');
    const newAssignedTo = selectElement.value;
    const notesField = document.getElementById('reassignmentNotesField' + taskId);
    
    // If assignment changed (and not just clearing it), show notes and set status
    if (originalAssignedTo && originalAssignedTo !== newAssignedTo) {
        statusSelect.value = 'reassigned';
        if (notesField) {
            notesField.style.display = 'block';
        }
        console.log('Task will be marked as reassigned');
    } else {
        if (notesField) {
            notesField.style.display = 'none';
        }
    }
}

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

            // All Status => show all EXCEPT completed (unless specifically selected)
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