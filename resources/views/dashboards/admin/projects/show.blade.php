<x-dashlayout>

    <main class="p-6 flex flex-col gap-6">

        {{-- HEADER + BACK BUTTON --}}
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                    Project: {{ $project->name }}
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Manage project details and assigned tasks.
                </p>
            </div>

            <a href="{{ route('admin.projects.index') }}"
               class="btn bg-slate-100 text-slate-700 text-xs flex items-center gap-1">
                <i class="mgc_left_line text-sm"></i>
                Back to Projects
            </a>
        </div>

        {{-- TOP SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Status --}}
           <div class="card p-4 flex flex-col gap-1">
    <span class="text-[11px] text-slate-500">Status</span>

    @php
        $status = $project->status;
        $statusClasses = match ($status) {
            'ongoing'   => 'bg-warning/10 text-warning',
            'completed' => 'bg-success/10 text-success',
            'paused'    => 'bg-danger/10 text-danger',
            default     => 'bg-slate-100 text-slate-700',
        };
    @endphp

    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClasses }}">
        {{ ucfirst($status) }}
    </span>
</div>

            {{-- Price --}}
            <div class="card p-4 flex flex-col gap-1">
                <span class="text-[11px] text-slate-500">Total Price</span>
                <span class="text-base font-semibold text-slate-900 dark:text-slate-100">
                    {{ number_format($project->total_price ?? 0, 2) }}
                </span>
            </div>

            {{-- Paid --}}
            <div class="card p-4 flex flex-col gap-1">
                <span class="text-[11px] text-slate-500">Client Paid</span>
                <span class="text-base font-semibold text-slate-900 dark:text-slate-100">
                    {{ number_format($project->client_paid ?? 0, 2) }}
                </span>
            </div>

            {{-- Remaining --}}
            <div class="card p-4 flex flex-col gap-1">
                <span class="text-[11px] text-slate-500">Remaining</span>
                <span class="text-base font-semibold text-slate-900 dark:text-slate-100">
                    {{ number_format($project->remaining_balance, 2) }}
                </span>
            </div>
        </div>

        {{-- MAIN CONTENT: LEFT = PROJECT INFO + TASKS, RIGHT = ADD TASK --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

            {{-- LEFT SIDE --}}
            <div class="md:col-span-2 flex flex-col gap-4">

                {{-- PROJECT INFO CARD --}}
                <div class="card p-4 space-y-3">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase">
                                Project Overview
                            </p>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ $project->name }}
                            </h4>

                            @if($project->code)
                                <p class="text-[11px] text-slate-500">
                                    Code: <span class="font-mono">{{ $project->code }}</span>
                                </p>
                            @endif
                        </div>

                        <div class="text-right text-[11px] text-slate-500">
                            <p>PM:
                                <span class="font-semibold text-slate-800 dark:text-slate-100">
                                    {{ $project->manager?->name ?? 'Unassigned' }}
                                </span>
                            </p>
                            <p>Created:
                                {{ optional($project->created_at)->format('Y-m-d') }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-[11px]">
                        <div>
                            <p class="text-slate-500 mb-1">Start Date</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">
                                {{ $project->start_date ?? '—' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-500 mb-1">Deadline</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">
                                {{ $project->deadline ?? '—' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-500 mb-1">Progress</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">
                                {{ $project->progress ?? 0 }}%
                            </p>
                            <div class="mt-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full"
                                     style="width: {{ min(max($project->progress ?? 0, 0), 100) }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($project->description)
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <p class="text-[11px] text-slate-500 mb-1">Description</p>
                            <p class="text-[12px] text-slate-700 dark:text-slate-200 whitespace-pre-line">
                                {{ $project->description }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- TASK LIST CARD --}}
                <div class="card p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Tasks for this Project
                        </h4>
                        <span class="text-[11px] text-slate-500">
                            Total: {{ $project->tasks->count() }}
                        </span>
                    </div>

                    @forelse($project->tasks as $task)
                        <div class="border border-slate-100 dark:border-slate-800 rounded-md p-3 mb-2 text-[12px] flex justify-between gap-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h5 class="font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $task->title }}
                                    </h5>

                                    {{-- Priority badge --}}
                                    @if($task->priority)
                                        @php
                                            $priorityColor = match($task->priority) {
                                                'high'   => 'bg-red-100 text-red-600',
                                                'medium' => 'bg-amber-100 text-amber-600',
                                                'low'    => 'bg-emerald-100 text-emerald-600',
                                                'urgent' => 'bg-red-600 text-white',
                                                default  => 'bg-slate-100 text-slate-600',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $priorityColor }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    @endif
                                </div>

                                @if($task->description)
                                    <p class="text-[11px] text-slate-500 mb-1 line-clamp-2">
                                        {{ $task->description }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap gap-3 text-[11px] text-slate-500">
                                    <span>
                                        Assigned to:
                                        <span class="font-medium text-slate-800 dark:text-slate-100">
                                            {{ $task->assignedTo?->name ?? 'Unassigned' }}
                                        </span>
                                    </span>
                                    <span>
                                        Due:
                                        <span class="font-medium text-slate-800 dark:text-slate-100">
                                            {{ $task->due_date
                                                ? \Illuminate\Support\Carbon::parse($task->due_date)->format('M d, Y')
                                                : '—' }}
                                        </span>
                                    </span>
                                    <span>
                                        Progress:
                                        <span class="font-medium text-slate-800 dark:text-slate-100">
                                            {{ $task->progress ?? 0 }}%
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col items-end gap-2 min-w-[140px]">

                                {{-- STATUS DROPDOWN --}}
                                <form method="POST"
                                      action="{{ route('admin.tasks.updateStatus', $task) }}"
                                      class="w-full">
                                    @csrf
                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="w-full text-[11px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1">
                                        <option value="pending"     @selected($task->status === 'pending')>Pending</option>
                                        <option value="in_progress" @selected($task->status === 'in_progress')>In progress</option>
                                        <option value="completed"   @selected($task->status === 'completed')>Completed</option>
                                    </select>
                                </form>

                                {{-- DELETE BUTTON --}}
                                <form method="POST"
                                      action="{{ route('admin.tasks.destroy', $task) }}"
                                      onsubmit="return confirm('Delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-[10px] text-red-500 hover:text-red-600">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-[11px] text-slate-500">
                            No tasks yet for this project.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT SIDE: ADD TASK FORM --}}
            <div class="card p-4">
                <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">
                    Add Task
                </h4>
                <p class="text-[11px] text-slate-500 mb-3">
                    Create a new task for this project, assign it to a user and set priority & due date.
                </p>

                @if ($errors->any())
                    <div class="mb-3 text-[11px] text-red-600">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.projects.tasks.store', $project) }}"
                      class="space-y-3">
                    @csrf

                    {{-- TITLE --}}
                    <div>
                        <label class="text-[11px] font-medium text-slate-600 dark:text-slate-300">
                            Task Title *
                        </label>
                        <input type="text"
                               name="title"
                               class="form-input mt-1 text-[12px]"
                               required>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div>
                        <label class="text-[11px] font-medium text-slate-600 dark:text-slate-300">
                            Description
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="form-textarea mt-1 text-[12px]"></textarea>
                    </div>

                    {{-- ASSIGNED TO --}}
                    <div>
                        <label class="text-[11px] font-medium text-slate-600 dark:text-slate-300">
                            Assign To
                        </label>
                        <select name="assigned_to_id"
                                class="form-select mt-1 text-[12px]">
                            <option value="">— Unassigned —</option>
                            @foreach($assignableUsers as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PRIORITY + DUE DATE --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[11px] font-medium text-slate-600 dark:text-slate-300">
                                Priority
                            </label>
                            <select name="priority"
                                    class="form-select mt-1 text-[12px]">
                                <option value="">— None —</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[11px] font-medium text-slate-600 dark:text-slate-300">
                                Due Date
                            </label>
                            <input type="date"
                                   name="due_date"
                                   class="form-input mt-1 text-[12px]">
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800 mt-2">
                        <button type="submit"
                                class="btn bg-primary text-white text-xs">
                            Save Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Existing task header / description / status controls here --}}

{{-- Checklist (admin view) --}}
<div class="mt-2 pl-3 border-l border-dashed border-slate-300 space-y-1">
    <p class="text-[11px] font-semibold text-slate-600">Checklist</p>

    @forelse($task->items as $item)
        <div class="flex items-center justify-between text-[11px]">
            <span>{{ $item->title }}</span>
            <form method="POST" action="{{ route('admin.tasks.items.destroy', $item) }}">
                @csrf
                @method('DELETE')
                <button class="text-red-500 hover:underline text-[10px]">
                    Remove
                </button>
            </form>
        </div>
    @empty
        <p class="text-[11px] text-slate-400">No checklist items yet.</p>
    @endforelse

    <form method="POST" action="{{ route('admin.tasks.items.store', $task) }}" class="flex items-center gap-2 mt-2">
        @csrf
        <input type="text"
               name="title"
               class="form-input form-input-sm text-[11px] flex-1"
               placeholder="Add checklist item..."
               required>
        <button type="submit" class="btn btn-sm bg-primary text-white text-[11px] px-2 py-1">
            Add
        </button>
    </form>
</div>


    </main>

</x-dashlayout>
