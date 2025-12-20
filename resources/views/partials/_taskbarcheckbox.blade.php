@php
    $status = $selectedTask?->status;
    // Checkboxes are editable ONLY when status is in_progress OR reopened
    $isLocked = ! $selectedTask || ! in_array($status, ['in_progress', 'reopened']);
@endphp

<div class="col-span-1">
    <div class="card h-full flex flex-col relative">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-start gap-3">
            <div class="flex flex-col gap-1">
                <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                    My Tasks Today
                </h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Please Select Task
                </p>

                <div class="mt-1">
                    <select
                        class="form-select form-select-sm text-[10px] h-7 py-0.5 px-2 rounded-md"
                        onchange="if(this.value){ window.location='{{ route('dashboard') }}?task_id='+this.value }"
                    >
                        <option value="">Select task…</option>
                        @foreach($activeTasks as $task)
                            <option value="{{ $task->id }}"
                                @selected(optional($selectedTask)->id === $task->id)>
                                {{ $task->title }}
                                @if($task->project)
                                    ({{ $task->project->name }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Dropdown: Accept / Finished / Waiting for review -->
            <div>
                <button class="text-gray-600 dark:text-gray-400"
                        data-fc-type="dropdown"
                        data-fc-placement="left-start"
                        type="button">
                    <i class="mgc_more_1_fill text-xl"></i>
                </button>

                <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-40 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                    @if($selectedTask)
                        @if($selectedTask->status === 'pending')
                            <form method="POST" action="{{ route('employee.tasks.accept', $selectedTask) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                                    <i class="mgc_add_circle_line"></i> Accept Task
                                </button>
                            </form>
                        @elseif($selectedTask->status === 'in_progress' || $selectedTask->status === 'reopened')
                            <form method="POST" action="{{ route('employee.tasks.finish', $selectedTask) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                                    <i class="mgc_filter_3_line"></i> Finished Task
                                </button>
                            </form>
                        @elseif($selectedTask->status === 'in_review')
                            <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                                <i class="mgc_time_line"></i> Waiting for review…
                            </div>
                        @elseif($selectedTask->status === 'completed')
                            <div class="py-1.5 px-3.5 text-[11px] text-emerald-500">
                                <i class="mgc_check_circle_line"></i> Task Completed
                            </div>
                        @else
                            <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                                Status: {{ ucfirst(str_replace('_', ' ', $selectedTask->status)) }}
                            </div>
                        @endif
                    @else
                        <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                            Please select a task
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summary + Progress bar -->
        <div class="px-6 py-3 border-b border-gray-200 dark:border-gray-800 {{ $isLocked ? 'opacity-40 blur-[1px]' : '' }}">
            <div class="flex justify-between items-center mb-2">
                <span class="text-[11px] text-slate-500 dark:text-slate-400">
                    {{ $summary['completed_items'] }} of {{ $summary['total_items'] }} checklist items completed
                </span>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-slate-100">
                    {{ $summary['percent'] }}%
                </span>
            </div>
            <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                <div
                    class="h-2 bg-primary rounded-full transition-all duration-300"
                    style="width: {{ $summary['percent'] }}%;"
                ></div>
            </div>
        </div>

        <!-- Optional alert -->
        <div class="px-4 py-2 bg-warning/10 text-warning text-[11px] text-center">
            @if($selectedTask && $selectedTask->status === 'pending')
                Please accept the task first to start working on it.
            @else
                You have <span>{{ $summary['task_count'] }}</span> tasks today. Stay focused 🔥
            @endif
        </div>

        <!-- Scrollable task checklist -->
        <div id="employee-task-list"
             class="p-4 space-y-3 h-80 overflow-y-auto">

            @if($selectedTask && $selectedTask->items->count())
                {{-- Show message if task not yet accepted --}}
                @if($selectedTask->status === 'pending')
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-100 dark:bg-amber-500/10 mb-3">
                            <i class="mgc_lock_line text-3xl text-amber-500"></i>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">
                            Task Not Yet Accepted
                        </p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Click "Accept Task" in the menu above to start working on this task.
                        </p>
                    </div>
                @else
                    {{-- Show checkboxes when task is accepted (in_progress or reopened) --}}
                    @foreach($selectedTask->items as $item)
                        <div class="flex items-start border border-gray-200 dark:border-gray-700 rounded px-3 py-2 {{ $isLocked ? 'opacity-40' : '' }}">
                            <div class="flex-grow">
                                <div class="flex justify-between items-center gap-2">
                                    <h5 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        {{ $item->title }}
                                    </h5>
                                </div>
                            </div>

                            <div class="flex items-center ms-2">
                                @if($isLocked)
                                    {{-- Show disabled checkbox when locked --}}
                                    <input type="checkbox"
                                        @checked($item->is_completed)
                                        disabled
                                        class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary opacity-50 cursor-not-allowed">
                                @else
                                    {{-- Show interactive checkbox when unlocked --}}
                                    <form method="POST" action="{{ route('task.item.toggle', $item) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="completed" value="{{ $item->is_completed ? 0 : 1 }}">
                                        <input type="checkbox"
                                            @checked($item->is_completed)
                                            @if($item->is_completed) disabled @endif
                                            onchange="this.form.submit()"
                                            class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary {{ $item->is_completed ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            @else
                <p class="text-[11px] text-slate-400 text-center py-8">
                    @if($activeTasks->isEmpty())
                        You don't have any tasks assigned yet.
                    @elseif(!$selectedTask)
                        Please select a task from the dropdown above.
                    @else
                        No checklist items for this task yet.
                    @endif
                </p>
            @endif
        </div>

    </div>
</div>