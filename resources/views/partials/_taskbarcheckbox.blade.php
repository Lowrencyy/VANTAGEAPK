@php
    $status = $selectedTask?->status;
    // editable only when in_progress
    $isLocked = ! $selectedTask || ! in_array($status, ['in_progress']);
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

                <!-- 🔽 maliit na placeholder select -->
                <div class="mt-1">
                    <select
                        class="form-select form-select-sm text-[10px] h-7 py-0.5 px-2 rounded-md"
                        onchange="if(this.value){ window.location='{{ route('employee.tasks.index') }}?task_id='+this.value }"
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
                    @if($selectedTask && $selectedTask->status === 'pending')
                        <form method="POST" action="{{ route('employee.tasks.accept', $selectedTask) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                                <i class="mgc_add_circle_line"></i> Accept Task
                            </button>
                        </form>
                    @endif

                    @if($selectedTask && $selectedTask->status === 'in_progress')
                        <form method="POST" action="{{ route('employee.tasks.finish', $selectedTask) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                                <i class="mgc_filter_3_line"></i> Finished Task
                            </button>
                        </form>
                    @endif

                    @if($selectedTask && $selectedTask->status === 'in_review')
                        <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                            Waiting for review…
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summary + Progress bar (blurred visual only) -->
        <div class="px-6 py-3 border-b border-gray-200 dark:border-gray-800 {{ $isLocked ? 'opacity-40 blur-[1px]' : '' }}">
            <div class="flex justify-between items-center mb-2">
                <span id="task-summary-text" class="text-[11px] text-slate-500 dark:text-slate-400">
                    {{ $summary['completed_items'] }} of {{ $summary['total_items'] }} checklist items completed
                </span>
                <span id="task-summary-percent" class="text-[11px] font-semibold text-slate-700 dark:text-slate-100">
                    {{ $summary['percent'] }}%
                </span>
            </div>
            <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                <div
                    id="task-summary-bar"
                    class="h-2 bg-primary rounded-full transition-all duration-300"
                    style="width: {{ $summary['percent'] }}%;"
                ></div>
            </div>
        </div>

        <!-- Optional alert + helper text -->
        <div class="px-4 py-2 bg-warning/10 text-warning text-[11px] text-center">
            You have <span id="task-count-label">{{ $summary['task_count'] }}</span> tasks today. Stay focused 🔥
        </div>

        @if($selectedTask && $selectedTask->status === 'pending')
            <div class="px-4 pb-2 text-[11px] text-slate-500 text-center">
                Accept this task to start working on its checklist.
            </div>
        @endif

        @if($selectedTask && $selectedTask->status === 'in_review')
            <div class="px-4 pb-2 text-[11px] text-slate-500 text-center">
                This task is under review by your manager.
            </div>
        @endif

        <!-- ✅ MODAL (unchanged for now) -->
        <div id="task-modal"
             class="hidden absolute inset-0 z-20 bg-slate-900/60 flex items-center justify-center">
            <div class="fc-modal-open:opacity-100 duration-300 opacity-100 ease-out transition-all sm:max-w-sm sm:w-full m-3 sm:mx-auto flex flex-col bg-white border shadow-sm rounded-md dark:bg-slate-800 dark:border-gray-700">
                <div class="flex justify-between items-center py-2.5 px-4 border-b dark:border-gray-700">
                    <h3 class="font-medium text-gray-800 dark:text-white text-sm">
                        Task Completed?
                    </h3>
                    <button id="task-modal-close"
                            class="inline-flex flex-shrink-0 justify-center items-center h-8 w-8 dark:text-gray-200"
                            type="button">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>
                <div class="px-4 py-4 overflow-y-auto">
                    <p id="task-modal-text" class="text-gray-800 dark:text-gray-200 text-[12px]">
                        You already finished this task. Mark as completed?
                    </p>
                </div>
                <div class="flex justify-end items-center gap-3 p-4 border-t dark:border-slate-700">
                    <button id="task-modal-no"
                            class="btn dark:text-gray-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 hover:dark:bg-slate-700 transition-all text-xs px-3 py-1.5"
                            type="button">
                        No, go back
                    </button>
                    <button id="task-modal-yes"
                            class="btn bg-primary text-white text-xs px-3 py-1.5"
                            type="button">
                        Yes, finished
                    </button>
                </div>
            </div>
        </div>

        <!-- Scrollable task checklist (blurred visual only, real lock via disabled) -->
        <div id="employee-task-list"
             class="p-4 space-y-3 h-80 overflow-y-auto {{ $isLocked ? 'opacity-40 blur-[1px]' : '' }}">
            @if($selectedTask && $selectedTask->items->count())
                @foreach($selectedTask->items as $item)
                    <div class="flex items-start border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-task-row>
                        <div class="flex-shrink-0 me-2">
                            <div class="w-10 h-10 flex justify-center items-center rounded-full text-primary bg-primary/20">
                                <i class="mgc_group_line text-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow">
                            <div class="flex justify-between items-center gap-2">
                                <h5 class="task-title text-sm font-semibold mb-0 text-slate-800 dark:text-slate-100">
                                    {{ $item->title }}
                                </h5>

                                @php
                                    $priority = $selectedTask->priority;
                                    $priorityLabel = strtoupper($priority ?? 'normal');
                                    $priorityClass = match($priority) {
                                        'urgent' => 'bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300',
                                        'high'   => 'bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-300',
                                        'medium' => 'bg-yellow-100 text-yellow-600 dark:bg-yellow-500/20 dark:text-yellow-300',
                                        'low'    => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300',
                                        default  => 'bg-slate-100 text-slate-600 dark:bg-slate-500/20 dark:text-slate-200',
                                    };
                                @endphp

                                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $priorityClass }}">
                                    {{ $priorityLabel }}
                                </span>
                            </div>

                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-0.5">
                                {{ $selectedTask->createdBy?->name ?? 'Manager' }} • {{ $selectedTask->assignedTo?->name ?? 'You' }}
                            </p>

                            <p class="text-[11px] text-gray-400 dark:text-gray-500">
                                @if($selectedTask->due_date)
                                    Due {{ $selectedTask->due_date->format('M d, Y') }}
                                @else
                                    No due date
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center ms-2">
                            <form method="POST" action="{{ route('employee.task-items.toggle', $item) }}">
                                @csrf
                                <input
                                    type="checkbox"
                                    class="employee-task-checkbox w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary {{ $isLocked ? 'cursor-not-allowed' : '' }}"
                                    onchange="this.form.submit()"
                                    @checked($item->is_completed)
                                    @disabled($isLocked)
                                >
                            </form>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-[11px] text-slate-400">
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
