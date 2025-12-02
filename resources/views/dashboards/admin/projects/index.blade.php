<x-dashlayout>

    @php
        $totalProjects   = $projects->total();
        $ongoingCount    = $projects->where('status', 'ongoing')->count();
        $completedCount  = $projects->where('status', 'completed')->count();
        $pausedCount     = $projects->where('status', 'paused')->count();
    @endphp

    <main class="p-6 flex flex-col gap-6">

        <!-- Top Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- Total Projects -->
            <div class="card flex items-center gap-4 p-4">
                <div
                    class="h-14 w-14 rounded-full flex items-center justify-center bg-primary/10 text-primary text-2xl">
                    <i class="mgc_folder_2_line"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-slate-500">Total Projects</span>
                    <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                        {{ $totalProjects }}
                    </span>
                </div>
            </div>

            <!-- Ongoing -->
            <div class="card flex items-center gap-4 p-4">
                <div
                    class="h-14 w-14 rounded-full flex items-center justify-center bg-warning/10 text-warning text-2xl">
                    <i class="mgc_time_line"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-slate-500">Ongoing Projects</span>
                    <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                        {{ $ongoingCount }}
                    </span>
                </div>
            </div>

            <!-- Completed -->
            <div class="card flex items-center gap-4 p-4">
                <div
                    class="h-14 w-14 rounded-full flex items-center justify-center bg-success/10 text-success text-2xl">
                    <i class="mgc_check_line"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-slate-500">Completed Projects</span>
                    <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                        {{ $completedCount }}
                    </span>
                </div>
            </div>

            <!-- Paused -->
            <div class="card flex items-center gap-4 p-4">
                <div
                    class="h-14 w-14 rounded-full flex items-center justify-center bg-danger/10 text-danger text-2xl">
                    <i class="mgc_close_line"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-slate-500">Paused Projects</span>
                    <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                        {{ $pausedCount }}
                    </span>
                </div>
            </div>

        </div>

        <!-- Projects Table Card -->
        <div class="card p-6">

            <!-- Header row -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                <div>
                    <h4 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                        Projects
                    </h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Overview of all projects with status, finances, and key dates.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" class="btn bg-slate-100 text-slate-700 text-xs">
                        <i class="mgc_settings_4_line me-1"></i> Filters
                    </button>
                    <button type="button" class="btn bg-slate-100 text-slate-700 text-xs">
                        Import
                    </button>
                    <button type="button" class="btn bg-slate-100 text-slate-700 text-xs">
                        Export
                    </button>

                    {{-- MAIN ADD PROJECT BUTTON (opens modal) --}}
                    <button type="button"
                            class="btn bg-danger text-white text-xs"
                            data-modal-open="project-modal"
                            data-mode="create">
                        <i class="mgc_add_line me-1"></i> Add Project
                    </button>
                </div>
            </div>

            <!-- Flash message -->
            @if(session('success'))
                <div class="alert alert-success text-xs mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="table min-w-full text-xs md:text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 text-left">ID</th>
                            <th class="py-2 text-left">Project</th>
                            <th class="py-2 text-left">Project Manager</th>
                            <th class="py-2 text-left">Status</th>
                            <th class="py-2 text-right">Price</th>
                            <th class="py-2 text-right">Paid</th>
                            <th class="py-2 text-right">Remaining</th>
                            <th class="py-2 text-left">Created Date</th>
                            <th class="py-2 text-left">Start Date</th>
                            <th class="py-2 text-left">Due Date</th>
                            <th class="py-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr class="border-b">
                                <!-- ID -->
                                <td class="py-2 align-top">
                                    <span class="font-semibold text-slate-800 dark:text-slate-100">
                                        #{{ $project->id }}
                                    </span>
                                </td>

                                <!-- Project name + description -->
                                <td class="py-2 align-top max-w-xs">
                                    <div class="font-medium text-slate-800 dark:text-slate-100">
                                        {{ $project->name }}
                                    </div>
                                    @if($project->code)
                                        <div class="text-[11px] text-slate-500">
                                            Code: {{ $project->code }}
                                        </div>
                                    @endif
                                    @if($project->description)
                                        <div class="text-[11px] text-slate-500 line-clamp-2">
                                            {{ $project->description }}
                                        </div>
                                    @endif
                                </td>

                                <!-- PM -->
                                <td class="py-2 align-top">
                                    <div class="text-[13px] text-slate-800 dark:text-slate-100">
                                        {{ $project->manager?->name ?? 'Unassigned' }}
                                    </div>
                                </td>

                                <!-- Status badge -->
                                <td class="py-2 align-top">
                                    @php
                                        $status = $project->status;
                                        $statusClasses = match($status) {
                                            'ongoing'   => 'bg-warning/10 text-warning',
                                            'completed' => 'bg-success/10 text-success',
                                            'paused'    => 'bg-danger/10 text-danger',
                                            default     => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClasses }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                <!-- Finance -->
                                <td class="py-2 align-top text-right">
                                    {{ number_format($project->total_price ?? 0, 2) }}
                                </td>
                                <td class="py-2 align-top text-right">
                                    {{ number_format($project->client_paid ?? 0, 2) }}
                                </td>
                                <td class="py-2 align-top text-right">
                                    {{ number_format($project->remaining_balance, 2) }}
                                </td>

                                <!-- Dates -->
                                <td class="py-2 align-top">
                                    {{ optional($project->created_at)->format('Y-m-d') }}
                                </td>
                                <td class="py-2 align-top">
                                    {{ $project->start_date ?? '—' }}
                                </td>
                                <td class="py-2 align-top">
                                    {{ $project->deadline ?? '—' }}
                                </td>

                                <!-- Actions -->
                                <td class="py-2 align-top text-center">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- View -->
                                        <button type="button"
                                                class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-slate-100 text-slate-700 text-sm"
                                                title="View"
                                                data-modal-open="project-view-modal"
                                                data-view-name="{{ $project->name }}"
                                                data-view-code="{{ $project->code }}"
                                                data-view-description="{{ $project->description }}"
                                                data-view-manager="{{ $project->manager?->name ?? 'Unassigned' }}"
                                                data-view-status="{{ $project->status }}"
                                                data-view-price="{{ $project->total_price }}"
                                                data-view-paid="{{ $project->client_paid }}"
                                                data-view-remaining="{{ $project->remaining_balance }}"
                                                data-view-start="{{ $project->start_date }}"
                                                data-view-deadline="{{ $project->deadline }}"
                                                data-view-created="{{ optional($project->created_at)->format('Y-m-d H:i') }}"
                                                data-view-downpayment-url="{{ $project->downpayment_receipt_path ? Storage::disk('public')->url($project->downpayment_receipt_path) : '' }}"
                                                data-view-fullpayment-url="{{ $project->fullpayment_receipt_path ? Storage::disk('public')->url($project->fullpayment_receipt_path) : '' }}">
                                            <i class="mgc_eye_line"></i>
                                        </button>

                                        <!-- Edit -->
                                        <button type="button"
                                                class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-primary/10 text-primary text-sm"
                                                title="Edit"
                                                data-modal-open="project-modal"
                                                data-mode="edit"
                                                data-id="{{ $project->id }}"
                                                data-name="{{ $project->name }}"
                                                data-code="{{ $project->code }}"
                                                data-manager-id="{{ $project->project_manager_id }}"
                                                data-status="{{ $project->status }}"
                                                data-price="{{ $project->total_price }}"
                                                data-paid="{{ $project->client_paid }}"
                                                data-expenses="{{ $project->total_expenses }}"
                                                data-start="{{ $project->start_date }}"
                                                data-deadline="{{ $project->deadline }}"
                                                data-description="{{ $project->description }}"
                                                data-update-url="{{ route('admin.projects.update', $project) }}">
                                            <i class="mgc_edit_2_line"></i>
                                        </button>

                                        <!-- Delete -->
                                        <button type="button"
                                                class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-danger/10 text-danger text-sm"
                                                title="Delete"
                                                data-modal-open="project-delete-modal"
                                                data-delete-url="{{ route('admin.projects.destroy', $project) }}"
                                                data-delete-label="{{ $project->name }}">
                                            <i class="mgc_delete_2_line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="py-6 text-center text-xs text-slate-500">
                                    No projects found. Click <strong>Add Project</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $projects->links() }}
            </div>
        </div>

        {{-- ============= MODALS ============= --}}

        <!-- 1) CREATE / EDIT PROJECT MODAL (2XL) -->
        <div id="project-modal"
             class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl w-full max-w-2xl mx-3">
                <div class="flex items-center justify-between px-5 py-3 border-b dark:border-slate-700">
                    <h3 id="project-modal-title"
                        class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        Add Project
                    </h3>
                    <button type="button"
                            class="h-8 w-8 inline-flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                            data-modal-close="project-modal">
                        <i class="mgc_close_line text-lg"></i>
                    </button>
                </div>

                <form id="project-form"
                      method="POST"
                      enctype="multipart/form-data"
                      class="px-5 py-4 space-y-4">
                    @csrf
                    {{-- For edit mode, JS will insert hidden _method=PUT --}}
                    <input type="hidden" id="project-form-method" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Project Name *
                            </label>
                            <input type="text" name="name" id="project-name" class="form-input mt-1" required>
                        </div>

                        <!-- Code -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Code
                            </label>
                            <input type="text" name="code" id="project-code" class="form-input mt-1">
                        </div>

                        <!-- Project Manager -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Project Manager
                            </label>
                            <select name="project_manager_id" id="project-manager" class="form-select mt-1">
                                <option value="">— Select PM —</option>
                                @foreach($projectManagers as $pm)
                                    <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Status
                            </label>
                            <select name="status" id="project-status" class="form-select mt-1">
                                <option value="planning">Planning</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="paused">Paused</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <!-- Start date -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Start Date
                            </label>
                            <input type="date" name="start_date" id="project-start" class="form-input mt-1">
                        </div>

                        <!-- Deadline -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Deadline
                            </label>
                            <input type="date" name="deadline" id="project-deadline" class="form-input mt-1">
                        </div>

                        <!-- Total Price -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Total Price
                            </label>
                            <input type="number" step="0.01" name="total_price" id="project-price" class="form-input mt-1">
                        </div>

                        <!-- Client Paid -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Client Paid
                            </label>
                            <input type="number" step="0.01" name="client_paid" id="project-paid" class="form-input mt-1">
                        </div>

                        <!-- Total Expenses -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Total Expenses
                            </label>
                            <input type="number" step="0.01" name="total_expenses" id="project-expenses" class="form-input mt-1">
                        </div>

                        <!-- Downpayment Receipt -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Downpayment Receipt
                            </label>
                            <input type="file" name="downpayment_receipt" class="form-input mt-1 text-xs">
                            <p class="text-[10px] text-slate-400 mt-1">
                                (Optional) PDF / image of initial payment.
                            </p>
                        </div>

                        <!-- Full Payment Receipt -->
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                                Full Payment Receipt
                            </label>
                            <input type="file" name="fullpayment_receipt" class="form-input mt-1 text-xs">
                            <p class="text-[10px] text-slate-400 mt-1">
                                (Optional) PDF / image when fully paid.
                            </p>
                        </div>

                    </div>

                    <!-- Description -->
                    <div>
                        <label class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Description
                        </label>
                        <textarea name="description" id="project-description"
                                  class="form-textarea mt-1" rows="3"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t dark:border-slate-700 mt-2">
                        <button type="button"
                                class="btn bg-slate-100 text-slate-700 text-xs"
                                data-modal-close="project-modal">
                            Cancel
                        </button>
                        <button type="submit"
                                id="project-modal-submit"
                                class="btn bg-primary text-white text-xs">
                            Save Project
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2) VIEW PROJECT MODAL (2XL, READ ONLY, WITH RECEIPT IMAGE PREVIEW) -->
        <div id="project-view-modal"
             class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl w-full max-w-2xl mx-3">
                <div class="flex items-center justify-between px-5 py-3 border-b dark:border-slate-700">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        Project Details
                    </h3>
                    <button type="button"
                            class="h-8 w-8 inline-flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                            data-modal-close="project-view-modal">
                        <i class="mgc_close_line text-lg"></i>
                    </button>
                </div>

                <div class="px-5 py-4 space-y-4 text-xs md:text-sm text-slate-700 dark:text-slate-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-semibold">Project</p>
                            <p id="view-name"></p>
                            <p class="text-[11px] text-slate-400">Code: <span id="view-code"></span></p>
                        </div>
                        <div>
                            <p class="font-semibold">Project Manager</p>
                            <p id="view-manager"></p>
                        </div>
                        <div>
                            <p class="font-semibold">Status</p>
                            <p id="view-status"></p>
                        </div>
                        <div>
                            <p class="font-semibold">Financials</p>
                            <p>Price: <span id="view-price"></span></p>
                            <p>Paid: <span id="view-paid"></span></p>
                            <p>Remaining: <span id="view-remaining"></span></p>
                        </div>

                        <div>
                            <p class="font-semibold">Receipts</p>
                            <div class="flex flex-col gap-1 text-[11px] md:text-xs">
                                <a id="view-downpayment-link"
                                   href="#"
                                   target="_blank"
                                   class="hidden text-primary underline">
                                    View downpayment receipt
                                </a>
                                <div id="view-downpayment-wrapper" class="hidden mt-1">
                                    <p class="font-semibold text-[11px] mb-1">Downpayment Preview</p>
                                    <img id="view-downpayment-img"
                                         src=""
                                         alt="Downpayment receipt preview"
                                         class="w-full max-h-56 object-contain rounded border border-slate-200 dark:border-slate-700">
                                </div>

                                <a id="view-fullpayment-link"
                                   href="#"
                                   target="_blank"
                                   class="hidden text-primary underline mt-2">
                                    View full payment receipt
                                </a>
                                <div id="view-fullpayment-wrapper" class="hidden mt-1">
                                    <p class="font-semibold text-[11px] mb-1">Full Payment Preview</p>
                                    <img id="view-fullpayment-img"
                                         src=""
                                         alt="Full payment receipt preview"
                                         class="w-full max-h-56 object-contain rounded border border-slate-200 dark:border-slate-700">
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold">Dates</p>
                            <p>Created: <span id="view-created"></span></p>
                            <p>Start: <span id="view-start"></span></p>
                            <p>Deadline: <span id="view-deadline"></span></p>
                        </div>
                    </div>

                    <div>
                        <p class="font-semibold mb-1">Description</p>
                        <p id="view-description" class="text-xs md:text-sm whitespace-pre-line"></p>
                    </div>

                    <div class="flex justify-end pt-2 border-t dark:border-slate-700 mt-2">
                        <button type="button"
                                class="btn bg-slate-100 text-slate-700 text-xs"
                                data-modal-close="project-view-modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3) DELETE CONFIRM MODAL -->
        <div id="project-delete-modal"
             class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl w-full max-w-md mx-3">
                <div class="flex items-center justify-between px-5 py-3 border-b dark:border-slate-700">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        Delete Project
                    </h3>
                    <button type="button"
                            class="h-8 w-8 inline-flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                            data-modal-close="project-delete-modal">
                        <i class="mgc_close_line text-lg"></i>
                    </button>
                </div>

                <form id="project-delete-form" method="POST" class="px-5 py-4 space-y-4">
                    @csrf
                    @method('DELETE')

                    <p class="text-xs md:text-sm text-slate-700 dark:text-slate-200">
                        Are you sure you want to delete this project:
                        <span id="delete-label" class="font-semibold"></span> ?
                        This action cannot be undone.
                    </p>

                    <div class="flex justify-end gap-2 pt-2 border-t dark:border-slate-700 mt-2">
                        <button type="button"
                                class="btn bg-slate-100 text-slate-700 text-xs"
                                data-modal-close="project-delete-modal">
                            Cancel
                        </button>
                        <button type="submit"
                                class="btn bg-danger text-white text-xs">
                            Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    {{-- SIMPLE MODAL JS (NO DEPENDENCY) --}}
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
            // OPEN buttons
            document.querySelectorAll('[data-modal-open]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const target = this.getAttribute('data-modal-open');

                    // CREATE / EDIT modal
                    if (target === 'project-modal') {
                        const mode = this.getAttribute('data-mode') || 'create';
                        const form = document.getElementById('project-form');
                        const methodHidden = document.getElementById('project-form-method');
                        const title = document.getElementById('project-modal-title');
                        const submit = document.getElementById('project-modal-submit');

                        // reset inputs
                        form.reset();
                        document.getElementById('project-manager').value = '';
                        document.getElementById('project-status').value = 'planning';

                        if (mode === 'edit') {
                            title.textContent = 'Edit Project';
                            submit.textContent = 'Update Project';

                            const updateUrl = this.getAttribute('data-update-url');
                            form.action = updateUrl;
                            methodHidden.value = 'PUT';

                            // set values
                            document.getElementById('project-name').value        = this.getAttribute('data-name') || '';
                            document.getElementById('project-code').value        = this.getAttribute('data-code') || '';
                            document.getElementById('project-manager').value     = this.getAttribute('data-manager-id') || '';
                            document.getElementById('project-status').value      = this.getAttribute('data-status') || 'planning';
                            document.getElementById('project-price').value       = this.getAttribute('data-price') || '';
                            document.getElementById('project-paid').value        = this.getAttribute('data-paid') || '';
                            document.getElementById('project-expenses').value    = this.getAttribute('data-expenses') || '';
                            document.getElementById('project-start').value       = this.getAttribute('data-start') || '';
                            document.getElementById('project-deadline').value    = this.getAttribute('data-deadline') || '';
                            document.getElementById('project-description').value = this.getAttribute('data-description') || '';
                        } else {
                            title.textContent = 'Add Project';
                            submit.textContent = 'Save Project';

                            form.action = "{{ route('admin.projects.store') }}";
                            methodHidden.value = 'POST';
                        }

                        openModal('project-modal');
                    }

                    // VIEW modal
                    if (target === 'project-view-modal') {
                        document.getElementById('view-name').textContent        = this.getAttribute('data-view-name') || '';
                        document.getElementById('view-code').textContent        = this.getAttribute('data-view-code') || '—';
                        document.getElementById('view-manager').textContent     = this.getAttribute('data-view-manager') || 'Unassigned';
                        document.getElementById('view-status').textContent      = (this.getAttribute('data-view-status') || '').toUpperCase();
                        document.getElementById('view-price').textContent       = this.getAttribute('data-view-price') || '0.00';
                        document.getElementById('view-paid').textContent        = this.getAttribute('data-view-paid') || '0.00';
                        document.getElementById('view-remaining').textContent   = this.getAttribute('data-view-remaining') || '0.00';
                        document.getElementById('view-created').textContent     = this.getAttribute('data-view-created') || '';
                        document.getElementById('view-start').textContent       = this.getAttribute('data-view-start') || '—';
                        document.getElementById('view-deadline').textContent    = this.getAttribute('data-view-deadline') || '—';
                        document.getElementById('view-description').textContent = this.getAttribute('data-view-description') || '';

                        const dpUrl = this.getAttribute('data-view-downpayment-url') || '';
                        const fpUrl = this.getAttribute('data-view-fullpayment-url') || '';

                        const dpLink   = document.getElementById('view-downpayment-link');
                        const fpLink   = document.getElementById('view-fullpayment-link');
                        const dpWrap   = document.getElementById('view-downpayment-wrapper');
                        const fpWrap   = document.getElementById('view-fullpayment-wrapper');
                        const dpImg    = document.getElementById('view-downpayment-img');
                        const fpImg    = document.getElementById('view-fullpayment-img');

                        // Downpayment
                        if (dpUrl) {
                            dpLink.href = dpUrl;
                            dpLink.classList.remove('hidden');

                            dpImg.src = dpUrl;
                            dpWrap.classList.remove('hidden');
                        } else {
                            dpLink.classList.add('hidden');
                            dpWrap.classList.add('hidden');
                            dpImg.removeAttribute('src');
                        }

                        // Full payment
                        if (fpUrl) {
                            fpLink.href = fpUrl;
                            fpLink.classList.remove('hidden');

                            fpImg.src = fpUrl;
                            fpWrap.classList.remove('hidden');
                        } else {
                            fpLink.classList.add('hidden');
                            fpWrap.classList.add('hidden');
                            fpImg.removeAttribute('src');
                        }

                        openModal('project-view-modal');
                    }

                    // DELETE modal
                    if (target === 'project-delete-modal') {
                        const url   = this.getAttribute('data-delete-url');
                        const label = this.getAttribute('data-delete-label') || '';
                        const form  = document.getElementById('project-delete-form');

                        form.action = url;
                        document.getElementById('delete-label').textContent = label;

                        openModal('project-delete-modal');
                    }
                });
            });

            // CLOSE buttons
            document.querySelectorAll('[data-modal-close]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const target = this.getAttribute('data-modal-close');
                    closeModal(target);
                });
            });

            // Fix method spoofing on submit (for edit)
            const projectForm = document.getElementById('project-form');
            projectForm.addEventListener('submit', function () {
                const methodHidden = document.getElementById('project-form-method').value;
                // remove existing _method
                this.querySelectorAll('input[name="_method"]').forEach(el => el.remove());
                if (methodHidden === 'PUT') {
                    const m = document.createElement('input');
                    m.type = 'hidden';
                    m.name = '_method';
                    m.value = 'PUT';
                    this.appendChild(m);
                }
            });
        });
    </script>

</x-dashlayout>
