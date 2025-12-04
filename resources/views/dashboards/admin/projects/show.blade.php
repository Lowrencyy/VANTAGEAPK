<x-dashlayout>

<main class="p-6 flex flex-col gap-6">

    {{-- PAGE HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-slate-100">
                {{ $project->name }}
            </h3>
            <p class="text-xs text-slate-500">Manage project tasks</p>
        </div>

        <a href="{{ route('admin.projects.index') }}"
           class="px-3 py-1.5 text-xs bg-slate-200 rounded-md hover:bg-slate-300 flex items-center gap-1">
            <i class="mgc_left_line"></i> Back
        </a>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-white shadow-sm border border-slate-200">
            <p class="text-[11px] text-slate-500">Status</p>
            <p class="font-semibold">{{ ucfirst($project->status) }}</p>
        </div>

        <div class="p-4 rounded-xl bg-white shadow-sm border border-slate-200">
            <p class="text-[11px] text-slate-500">Total Price</p>
            <p class="font-semibold">₱{{ number_format($project->total_price) }}</p>
        </div>

        <div class="p-4 rounded-xl bg-white shadow-sm border border-slate-200">
            <p class="text-[11px] text-slate-500">Client Paid</p>
            <p class="font-semibold">₱{{ number_format($project->client_paid) }}</p>
        </div>

        <div class="p-4 rounded-xl bg-white shadow-sm border border-slate-200">
            <p class="text-[11px] text-slate-500">Remaining</p>
            <p class="font-semibold">₱{{ number_format($project->remaining_balance) }}</p>
        </div>
    </div>

    {{-- TASK HEADER --}}
    <div class="flex items-center justify-between mt-2">
        <h4 class="text-sm font-semibold">Project Tasks</h4>

        <button onclick="document.getElementById('addTaskModal').showModal()"
            class="px-3 py-1.5 bg-primary text-white rounded-md text-xs hover:opacity-90">
            + Add Task
        </button>
    </div>

    {{-- TASK LIST --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($project->tasks as $task)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 flex flex-col justify-between">

            {{-- DELETE BUTTON --}}
            <div class="flex justify-end">
                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                    @csrf @method('DELETE')
                    <button class="text-red-500 text-[11px] hover:underline"
                            onclick="return confirm('Delete task?')">Delete</button>
                </form>
            </div>

            {{-- MAIN --}}
            <div class="mt-1">
                <div class="flex items-center justify-between mb-1">
                    <h5 class="font-semibold text-slate-900">{{ $task->title }}</h5>

                    <button onclick="openEditModal({{ $task->id }})"
                        class="px-2 py-1 bg-primary text-white text-[11px] rounded-md hover:opacity-90">
                        Edit
                    </button>
                </div>

                <p class="text-xs text-slate-500 mb-4">
                    {{ Str::limit($task->description, 140) }}
                </p>

                {{-- PRIORITY BADGE --}}
                @php
                    $colors = [
                        'not_priority' => 'bg-slate-200 text-slate-700',
                        'priority'     => 'bg-blue-200 text-blue-700',
                        'urgent'       => 'bg-red-200 text-red-700',
                    ];
                @endphp

                <p class="text-[11px] font-semibold mb-2">
                    Priority:
                    <span class="px-2 py-1 rounded-md text-[10px] {{ $colors[$task->priority] ?? 'bg-slate-200' }}">
                        {{ ucfirst(str_replace('_',' ', $task->priority)) }}
                    </span>
                </p>

                {{-- ASSIGNED TO --}}
                <p class="text-[11px] font-semibold mb-2">
                    Assigned to:
                    <span class="text-slate-700">
                        {{ $task->assignedTo?->name ?? 'Unassigned' }}
                    </span>
                </p>

            </div>

            {{-- PROGRESS --}}
            <div class="mt-3">
                <div class="w-full bg-slate-200 h-2 rounded-full">
                    <div class="h-2 bg-green-500 rounded-full transition-all"
                         style="width: {{ $task->progress }}%"></div>
                </div>
                <p class="text-right text-[11px] mt-1">{{ $task->progress }}%</p>
            </div>

        </div>
        @empty
        <p class="text-[11px] text-slate-500">No tasks available.</p>
        @endforelse

    </div>




    {{-- ===================================================== --}}
    {{-- ADD TASK MODAL --}}
    {{-- ===================================================== --}}
    <dialog id="addTaskModal"
            class="rounded-xl backdrop:bg-black/50 p-0 w-full max-w-3xl mx-auto">

        <form method="POST"
              action="{{ route('admin.projects.tasks.store', $project) }}"
              class="p-6 space-y-4">
            @csrf

            <h3 class="text-sm font-semibold">Add New Task</h3>

            {{-- TITLE --}}
            <div>
                <label class="text-[11px]">Task Title *</label>
                <input type="text" name="title"
                       class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
            </div>

            {{-- DESCRIPTION --}}
            <div>
                <label class="text-[11px]">Description</label>
                <textarea name="description"
                          rows="3"
                          class="mt-1 w-full border rounded-md p-2 text-[12px]"></textarea>
            </div>

            {{-- PRIORITY --}}
            <div>
                <label class="text-[11px] font-semibold">Priority</label>
                <select name="priority" class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
                    <option value="not_priority">Not Priority</option>
                    <option value="priority">Priority</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>

            {{-- ASSIGN EMPLOYEE --}}
            <div>
                <label class="text-[11px] font-semibold">Assign To</label>
                <select name="assigned_to_id" class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- CHECKLIST --}}
            <div x-data="{ items:[''] }">
                <label class="text-[11px] font-semibold block mb-2">Checklist</label>

                <template x-for="(item, index) in items" :key="index">
                    <input type="text"
                           :name="'checklist_items['+index+']'"
                           class="w-full border rounded-md p-2 text-[12px] mb-2"
                           placeholder="Checklist item..."
                           x-model="items[index]">
                </template>

                <button type="button" @click="items.push('')"
                    class="text-[11px] text-primary">+ Add another</button>
            </div>

            {{-- FOOTER --}}
            <div class="flex justify-end gap-2 border-t pt-4">
                <button type="button"
                        onclick="addTaskModal.close()"
                        class="px-3 py-1.5 bg-slate-200 rounded-md text-xs">
                    Cancel
                </button>

                <button type="submit"
                        class="px-3 py-1.5 bg-primary text-white rounded-md text-xs">
                    Save Task
                </button>
            </div>
        </form>
    </dialog>




    {{-- ===================================================== --}}
    {{-- EDIT MODALS --}}
    {{-- ===================================================== --}}
    @foreach ($project->tasks as $task)
    <dialog id="editModal{{ $task->id }}"
            class="rounded-xl backdrop:bg-black/50 p-0 w-full max-w-3xl mx-auto">

        <form method="POST" action="{{ route('admin.tasks.update', $task) }}" class="p-6 space-y-4">
            @csrf @method('PUT')

            <h3 class="text-sm font-semibold">Edit Task</h3>

            {{-- TITLE --}}
            <div>
                <label class="text-[11px]">Title *</label>
                <input type="text" name="title"
                       value="{{ $task->title }}"
                       class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
            </div>

            {{-- DESCRIPTION --}}
            <div>
                <label class="text-[11px]">Description</label>
                <textarea name="description"
                          rows="3"
                          class="mt-1 w-full border rounded-md p-2 text-[12px]">{{ $task->description }}</textarea>
            </div>

            {{-- PRIORITY --}}
            <div>
                <label class="text-[11px] font-semibold">Priority</label>
                <select name="priority" class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
                    <option value="not_priority" @selected($task->priority=='not_priority')>Not Priority</option>
                    <option value="priority" @selected($task->priority=='priority')>Priority</option>
                    <option value="urgent" @selected($task->priority=='urgent')>Urgent</option>
                </select>
            </div>

            {{-- REASSIGN --}}
            <div>
                <label class="text-[11px] font-semibold">Reassign To</label>
                <select name="assigned_to_id" class="mt-1 w-full border rounded-md p-2 text-[12px]" required>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected($task->assigned_to_id==$member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- EXISTING CHECKLIST --}}
            <div>
                <label class="text-[11px] font-semibold">Checklist</label>

                @foreach($task->items as $item)
                <div class="flex items-center gap-2 mb-2">

                    <input type="text"
                           name="update_checklist[{{ $item->id }}]"
                           value="{{ $item->title }}"
                           class="border rounded-md p-2 text-[12px] w-full">

                    <button formaction="{{ route('admin.tasks.items.destroy', $item) }}"
                            formmethod="POST"
                            onclick="return confirm('Remove this item?')"
                            class="text-red-500 text-[10px] underline">
                        Remove
                    </button>

                </div>
                @endforeach
            </div>

            {{-- ADD NEW CHECKLIST --}}
            <div x-data="{ items:[''] }" class="border-t pt-4">
                <label class="text-[11px] font-semibold block mb-2">Add More Items</label>

                <template x-for="(item, index) in items" :key="index">
                    <input type="text"
                           :name="'new_checklist['+index+']'"
                           class="border rounded-md p-2 text-[12px] w-full mb-2"
                           placeholder="New checklist item"
                           x-model="items[index]">
                </template>

                <button type="button" @click="items.push('')" class="text-[11px] text-primary">
                    + Add another
                </button>
            </div>

            {{-- FOOTER --}}
            <div class="flex justify-end gap-2 border-t pt-4">
                <button type="button"
                        onclick="editModal{{ $task->id }}.close()"
                        class="px-3 py-1.5 bg-slate-200 rounded-md text-xs">
                    Cancel
                </button>

                <button type="submit"
                        class="px-3 py-1.5 bg-primary text-white rounded-md text-xs">
                    Update Task
                </button>
            </div>
        </form>
    </dialog>
    @endforeach

</main>

<script src="//unpkg.com/alpinejs" defer></script>

<script>
function openEditModal(id) {
    document.getElementById('editModal' + id).showModal();
}
</script>

</x-dashlayout>
