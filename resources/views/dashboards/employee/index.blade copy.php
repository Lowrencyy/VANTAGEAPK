<x-dashlayout>
    <main class="p-6">
        <h4 class="text-lg font-semibold mb-4">My Assigned Tasks</h4>

        @forelse($tasks as $task)
            <div class="border rounded p-3 mb-3">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm">{{ $task->title }}</span>
                            @if($task->project)
                                <span class="text-[11px] text-slate-500">
                                    (Project: {{ $task->project->name }})
                                </span>
                            @endif
                        </div>

                        @if($task->description)
                            <p class="text-[11px] text-slate-500 mt-1">
                                {{ $task->description }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-3 text-[11px] text-slate-500 mt-1">
                            @if($task->due_date)
                                <span>Due: {{ $task->due_date->format('M d, Y') }}</span>
                            @endif
                            <span>Status: {{ ucfirst(str_replace('_',' ', $task->status)) }}</span>
                            <span>Progress: {{ $task->progress }}%</span>
                        </div>
                    </div>
                </div>

                {{-- ✅ Employee checklist --}}
                <div class="mt-3 pl-3 border-l border-dashed border-slate-300 space-y-1">
                    <p class="text-[11px] font-semibold text-slate-600 mb-1">My Checklist</p>

                    @forelse($task->items as $item)
                        <form method="POST"
                              action="{{ route('employee.task-items.toggle', $item) }}"
                              class="flex items-center gap-2 text-[11px]">
                            @csrf
                            <input type="checkbox"
                                   onchange="this.form.submit()"
                                   @checked($item->is_completed)>
                            <span class="@if($item->is_completed) line-through text-slate-400 @endif">
                                {{ $item->title }}
                            </span>
                        </form>
                    @empty
                        <p class="text-[11px] text-slate-400">
                            No checklist items yet for this task.
                        </p>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">No tasks assigned to you yet.</p>
        @endforelse
    </main>
</x-dashlayout>
