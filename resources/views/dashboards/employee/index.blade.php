@php
    $totalTasks   = $summary['total'] ?? 0;
    $completed    = $summary['completed'] ?? 0;
    $pending      = $summary['pending'] ?? 0;
    $inProgress   = $summary['inProgress'] ?? 0;
    $percent      = $summary['percent'] ?? 0;
@endphp

<div class="mt-1">
    <select id="task-selector"
            class="form-select form-select-sm text-[10px] h-7 py-0.5 px-2 rounded-md"
            onchange="window.location='{{ route('employee.tasks.index') }}?task_id=' + this.value">
        <option value="">All tasks…</option>
        @foreach($activeTasks as $task)
            <option value="{{ $task->id }}" {{ $selectedTaskId == $task->id ? 'selected' : '' }}>
                {{ $task->title }} ({{ $task->project?->name ?? 'No Project' }})
            </option>
        @endforeach
    </select>
</div>

<div id="employee-task-list" class="mt-3">
    @forelse($tasks as $task)
        <div class="flex items-start justify-between py-2 border-b last:border-b-0">
            <div class="flex items-start gap-2">
                <input type="checkbox"
                       class="mt-1"
                       {{ $task->status === 'completed' ? 'checked' : '' }}
                       disabled>
                <div>
                    <p class="text-xs font-semibold">
                        {{ $task->title }}
                    </p>
                    <p class="text-[11px] text-slate-500">
                        {{ $task->project?->name ?? 'No Project' }}
                        @if($task->due_date)
                            • Due {{ $task->due_date->format('M d') }}
                        @endif
                    </p>
                </div>
            </div>

            <span class="text-[10px] px-2 py-0.5 rounded-full
                @if($task->status === 'completed') bg-success/10 text-success
                @elseif($task->status === 'in_progress') bg-warning/10 text-warning
                @else bg-slate-100 text-slate-600 @endif">
                {{ ucfirst(str_replace('_',' ', $task->status)) }}
            </span>
        </div>
    @empty
        <p class="text-[11px] text-slate-500">No tasks assigned yet.</p>
    @endforelse
</div>
