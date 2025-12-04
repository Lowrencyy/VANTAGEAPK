<x-dashlayout>
@php
    $totalProjects   = $projects->total();
    $ongoingCount    = $projects->where('status', 'ongoing')->count();
    $completedCount  = $projects->where('status', 'completed')->count();
    $pausedCount     = $projects->where('status', 'paused')->count();
    $canceledCount   = $projects->where('status', 'canceled')->count();
@endphp

<main class="p-6 flex flex-col gap-6">

    <!-- Top Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Total -->
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-primary/10 text-primary text-2xl">
                <i class="mgc_folder_2_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Total Projects</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">{{ $totalProjects }}</span>
            </div>
        </div>

        <!-- Ongoing -->
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-warning/10 text-warning text-2xl">
                <i class="mgc_time_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Ongoing Projects</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">{{ $ongoingCount }}</span>
            </div>
        </div>

        <!-- Completed -->
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-success/10 text-success text-2xl">
                <i class="mgc_check_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Completed Projects</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">{{ $completedCount }}</span>
            </div>
        </div>

        <!-- Paused -->
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-danger/10 text-danger text-2xl">
                <i class="mgc_time_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Paused Projects</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">{{ $pausedCount }}</span>
            </div>
        </div>

        <!-- Canceled -->
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-slate-200 text-slate-700 text-2xl">
                <i class="mgc_forbid_2_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Canceled Projects</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">{{ $canceledCount }}</span>
            </div>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="card p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h4 class="text-base font-semibold text-slate-800 dark:text-slate-100">Projects</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Overview of all projects with status, finances, and key dates.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        class="btn bg-slate-100 text-slate-700 text-xs"
                        data-modal-open="project-modal"
                        data-mode="create">
                    <i class="mgc_add_line me-1"></i> Add Project
                </button>
            </div>
        </div>

        <!-- Flash message -->
        @if(session('success'))
            <div class="alert alert-success text-xs mb-4">{{ session('success') }}</div>
        @endif

        <!-- Validation errors -->
        @if($errors->any())
            <div class="alert alert-danger text-xs mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="table min-w-full text-xs md:text-sm">
                <thead>
                    <tr class="border-b">
                        <th>ID</th>
                        <th>Project</th>
                        <th>Manager</th>
                        <th>Status</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Downpayment</th>
                        <th class="text-right">Remaining</th>
                        <th>Created</th>
                        <th>Start</th>
                        <th>Due</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        @php
                            $total     = $project->total_price ?? 0;
                            $paid      = $project->client_paid ?? 0;
                            $remaining = $project->remaining_balance ?? ($total - $paid);
                            $status    = $project->status;

                            $statusClasses = match($status) {
                                'ongoing'   => 'bg-warning/10 text-warning',
                                'completed' => 'bg-success/10 text-success',
                                'paused'    => 'bg-danger/10 text-danger',
                                'canceled'  => 'bg-slate-200 text-slate-600',
                                default     => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="border-b">
                            <td>#{{ $project->id }}</td>
                            <td class="max-w-xs">
                                <div>{{ $project->name }}</div>
                                @if($project->code)
                                    <div class="text-[11px] text-slate-500">Code: {{ $project->code }}</div>
                                @endif
                                @if($project->description)
                                    <div class="text-[11px] text-slate-500 line-clamp-2">{{ $project->description }}</div>
                                @endif
                            </td>
                            <td>{{ $project->manager?->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClasses }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="text-right">₱{{ number_format($total, 2) }}</td>
                            <td class="text-right">₱{{ number_format($paid, 2) }}</td>
                            <td class="text-right">₱{{ number_format($remaining, 2) }}</td>
                            <td>{{ $project->created_at->format('Y-m-d') }}</td>
                            <td>
                                {{ $project->start_date
                                    ? \Illuminate\Support\Carbon::parse($project->start_date)->format('Y-m-d')
                                    : '—' }}
                            </td>
                            <td>
                                {{ $project->deadline
                                    ? \Illuminate\Support\Carbon::parse($project->deadline)->format('Y-m-d')
                                    : '—' }}
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.projects.show',$project) }}" class="btn btn-sm">View</a>

                                    <button type="button"
                                            class="btn btn-sm bg-primary text-white"
                                            data-modal-open="project-modal"
                                            data-mode="edit"
                                            data-project='@json($project)'>
                                        <i class="mgc_edit_line"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm bg-danger text-white"
                                            data-modal-open="project-delete-modal"
                                            data-delete-url="{{ route('admin.projects.destroy',$project) }}"
                                            data-delete-label="{{ $project->name }}">
                                        <i class="mgc_delete_2_line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-6 text-center text-xs text-slate-500">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $projects->links() }}</div>
    </div>

    {{-- Project Modal --}}
    <div id="project-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-xl w-full max-w-2xl p-5">
            <h3 class="text-lg font-semibold mb-3" id="project-modal-title">Add Project</h3>

            <form id="project-form" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                {{-- Top project fields --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    {{-- Project Name --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">
                            Project Name <span class="text-red-500">*</span>
                        </span>
                        <input type="text" name="name" class="form-input" required placeholder="Enter project name">
                    </label>

                    {{-- Code --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Project Code</span>
                        <input type="text" name="code" class="form-input" placeholder="Optional project code">
                    </label>

                    {{-- Project Manager --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Project Manager</span>
                        <select name="project_manager_id" class="form-select">
                            <option value="">— Select PM —</option>
                            @foreach($projectManagers as $pm)
                                <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    {{-- Status --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Status</span>
                        <select name="status" class="form-select">
                            <option value="planning">Planning</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="paused">Paused</option>
                            <option value="completed">Completed</option>
                            <option value="canceled">Canceled</option>
                        </select>
                    </label>

                    {{-- Start Date --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Start Date</span>
                        <input type="date" name="start_date" class="form-input">
                    </label>

                    {{-- Deadline --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Deadline</span>
                        <input type="date" name="deadline" class="form-input">
                    </label>

                    {{-- Total Price --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Total Price</span>
                        <input type="text" name="total_price" class="form-input price-input" placeholder="₱0.00">
                    </label>

                    {{-- Client Downpayment --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Client Downpayment</span>
                        <input type="text" name="client_paid" class="form-input price-input" placeholder="₱0.00">
                    </label>

                    {{-- Total Expenses --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Total Expenses</span>
                        <input type="text" name="total_expenses" class="form-input price-input" placeholder="₱0.00">
                    </label>

                    {{-- Downpayment Receipt --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Downpayment Receipt</span>
                        <input type="file" name="downpayment_receipt" class="form-input">
                        <span class="text-[10px] text-slate-400 mt-1">Optional — image or PDF of initial payment.</span>
                    </label>

                    {{-- Full Payment Receipt --}}
                    <label class="flex flex-col text-xs">
                        <span class="font-semibold text-slate-700 mb-1">Full Payment Receipt</span>
                        <input type="file" name="fullpayment_receipt" class="form-input">
                        <span class="text-[10px] text-slate-400 mt-1">Optional — image or PDF when fully paid.</span>
                    </label>
                </div>

                {{-- Description --}}
                <label class="flex flex-col text-xs mt-3">
                    <span class="font-semibold text-slate-700 mb-1">Description</span>
                    <textarea name="description"
                              class="form-textarea w-full"
                              rows="3"
                              placeholder="Short description / notes about this project"></textarea>
                </label>

                {{-- Tasks --}}
                <div class="mt-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-slate-700">Tasks (optional)</span>
                        <span class="text-[11px] text-slate-400">Use this to create initial tasks for this project.</span>
                    </div>

                    <div id="tasks-container" class="space-y-2">
                        <div class="task-row grid grid-cols-1 md:grid-cols-4 gap-2">
                            <label class="flex flex-col text-xs">
                                <span class="mb-1">Task Name</span>
                                <input type="text" name="tasks[0][name]" placeholder="Task Name" class="form-input">
                            </label>

                            <label class="flex flex-col text-xs">
                                <span class="mb-1">Assign To</span>
                                <select name="tasks[0][assigned_to]" class="form-select">
                                    <option value="">— Assign To —</option>
                                    @foreach($projectManagers as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="flex flex-col text-xs">
                                <span class="mb-1">Due Date</span>
                                <input type="date" name="tasks[0][due_date]" class="form-input">
                            </label>

                            <label class="flex flex-col text-xs">
                                <span class="mb-1">Priority</span>
                                <select name="tasks[0][priority]" class="form-select">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </label>
                        </div>
                    </div>

                    <button type="button" id="add-task-btn" class="btn bg-primary text-white mt-2">
                        + Add Another Task
                    </button>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" class="btn bg-gray-200" onclick="closeModal('project-modal')">
                        Cancel
                    </button>
                    <button type="submit" class="btn bg-primary text-white">
                        Save Project
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="project-delete-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-xl w-full max-w-md p-5">
            <h3 class="text-lg font-semibold mb-3">Confirm Delete</h3>
            <p class="text-sm text-gray-700 mb-4">
                Are you sure you want to delete <span id="delete-label" class="font-semibold"></span>?
            </p>
            <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn bg-gray-200" onclick="closeModal('project-delete-modal')">
                        Cancel
                    </button>
                    <button type="submit" class="btn bg-danger text-white">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

</main>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.classList.add('flex');
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', function () {

    let taskIndex = 1;

    function resetTasks(container) {
        container.innerHTML = `
            <div class="task-row grid grid-cols-1 md:grid-cols-4 gap-2">
                <label class="flex flex-col text-xs">
                    <span class="mb-1">Task Name</span>
                    <input type="text" name="tasks[0][name]" placeholder="Task Name" class="form-input">
                </label>

                <label class="flex flex-col text-xs">
                    <span class="mb-1">Assign To</span>
                    <select name="tasks[0][assigned_to]" class="form-select">
                        <option value="">— Assign To —</option>
                        @foreach($projectManagers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col text-xs">
                    <span class="mb-1">Due Date</span>
                    <input type="date" name="tasks[0][due_date]" class="form-input">
                </label>

                <label class="flex flex-col text-xs">
                    <span class="mb-1">Priority</span>
                    <select name="tasks[0][priority]" class="form-select">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </label>
            </div>
        `;
        taskIndex = 1;
    }

    // Add new task row
    const addTaskBtn = document.getElementById('add-task-btn');
    if (addTaskBtn) {
        addTaskBtn.addEventListener('click', function () {
            const container = document.getElementById('tasks-container');
            const template  = container.querySelector('.task-row').cloneNode(true);

            template.querySelectorAll('input, select').forEach(el => {
                const name = el.getAttribute('name');
                el.setAttribute('name', name.replace(/\d+/, taskIndex));
                el.value = '';
            });

            container.appendChild(template);
            taskIndex++;
        });
    }

    // 💰 Auto-format ₱ + comma while typing
    const priceInputs = document.querySelectorAll('.price-input');
    priceInputs.forEach(input => {
        input.addEventListener('input', function () {
            // remove non-digits
            let raw = this.value.replace(/[^\d]/g, '');

            if (!raw) {
                this.value = '';
                return;
            }

            const num = parseInt(raw, 10);
            // format with peso + commas
            this.value = '₱' + num.toLocaleString('en-PH');
        });
    });

    // Open modals
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-modal-open');
            const mode   = this.getAttribute('data-mode') || 'create';

            // DELETE MODAL
            if (target === 'project-delete-modal') {
                const url   = this.getAttribute('data-delete-url');
                const label = this.getAttribute('data-delete-label') || '';

                const form = document.getElementById('delete-form');
                form.action = url;
                document.getElementById('delete-label').textContent = label;

                openModal('project-delete-modal');
                return;
            }

            // CREATE / EDIT MODAL
            if (target === 'project-modal') {
                const form      = document.getElementById('project-form');
                const methodEl  = document.getElementById('form-method');
                const titleEl   = document.getElementById('project-modal-title');
                const container = document.getElementById('tasks-container');

                if (mode === 'create') {
                    // Create mode
                    form.action         = "{{ route('admin.projects.store') }}";
                    methodEl.value      = 'POST';
                    titleEl.textContent = 'Add Project';
                    form.reset();
                    resetTasks(container);

                } else if (mode === 'edit') {
                    // Edit mode
                    const project = JSON.parse(this.dataset.project);

                    form.action         = "{{ url('admin/projects') }}/" + project.id;
                    methodEl.value      = 'PUT';
                    titleEl.textContent = 'Edit Project';

                    // Fill fields
                    form.querySelector('[name=name]').value               = project.name ?? '';
                    form.querySelector('[name=code]').value               = project.code ?? '';
                    form.querySelector('[name=project_manager_id]').value = project.project_manager_id ?? '';
                    form.querySelector('[name=status]').value             = project.status ?? 'planning';

                    // ✅ Dates: force YYYY-MM-DD only (strip time part if present)
                    const startRaw    = project.start_date || '';
                    const deadlineRaw = project.deadline || '';

                    const startDate    = startRaw ? startRaw.substring(0, 10) : '';
                    const deadlineDate = deadlineRaw ? deadlineRaw.substring(0, 10) : '';

                    form.querySelector('[name=start_date]').value = startDate;
                    form.querySelector('[name=deadline]').value   = deadlineDate;

                    const priceField   = form.querySelector('[name=total_price]');
                    const paidField    = form.querySelector('[name=client_paid]');
                    const expenseField = form.querySelector('[name=total_expenses]');

                    priceField.value   = project.total_price    != null ? '₱' + Number(project.total_price).toLocaleString('en-PH') : '';
                    paidField.value    = project.client_paid    != null ? '₱' + Number(project.client_paid).toLocaleString('en-PH') : '';
                    expenseField.value = project.total_expenses != null ? '₱' + Number(project.total_expenses).toLocaleString('en-PH') : '';

                    form.querySelector('[name=description]').value = project.description ?? '';

                    resetTasks(container);
                }

                openModal('project-modal');
            }
        });
    });

    // Method spoofing sa submit (for PUT) + linis ng ₱ at comma
    const projectForm = document.getElementById('project-form');
    if (projectForm) {
        projectForm.addEventListener('submit', function () {
            const methodValue = document.getElementById('form-method').value;

            // remove existing _method
            this.querySelectorAll('input[name="_method"]').forEach(el => el.remove());

            if (methodValue === 'PUT') {
                const m = document.createElement('input');
                m.type  = 'hidden';
                m.name  = '_method';
                m.value = 'PUT';
                this.appendChild(m);
            }

            // strip ₱ and commas before send to backend
            const priceFields = this.querySelectorAll('.price-input');
            priceFields.forEach(input => {
                input.value = input.value.replace(/[₱,]/g, '');
            });
        });
    }
});
</script>

</x-dashlayout>
