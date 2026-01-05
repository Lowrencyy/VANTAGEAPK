<x-dashlayout>

          <!-- Page Title Start -->
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-slate-900 dark:text-slate-200 text-lg font-medium">Welcome Back </h4>

                    <div class="md:flex hidden items-center gap-2.5 text-sm font-semibold">
                        <div class="flex items-center gap-2">
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400">Telcovantage</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <i class="mgc_right_line text-lg flex-shrink-0 text-slate-400 rtl:rotate-180"></i>
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400">Extra Pages</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <i class="mgc_right_line text-lg flex-shrink-0 text-slate-400 rtl:rotate-180"></i>
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400" aria-current="page">Starter Page</a>
                        </div>
                    </div>
                </div>
                <!-- Page Title End -->
@php
    $totalProjects   = $totalProjects ?? 0;
    $ongoingCount    = $ongoingProjects ?? 0;
    $completedCount  = $completedProjects ?? 0;
    $pausedCount     = $pausedProjects ?? 0;
    $canceledCount   = $canceledProjects ?? 0;
@endphp

<!-- Add FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --color-ocean-blue: #0891b2;
        --color-ocean-light: #ecfeff;
        --color-sunset-orange: #f97316;
        --color-sunset-light: #fff7ed;
        --color-forest-green: #16a34a;
        --color-forest-light: #f0fdf4;
        --color-rose-red: #e11d48;
        --color-rose-light: #fff1f2;
        --color-lavender: #a855f7;
        --color-lavender-light: #faf5ff;
        --color-slate-gray: #475569;
        --color-slate-light: #f8fafc;
    }

    .project-scale {
        position: relative;
        height: 14px;
        background: #e5e7eb;
        border-radius: 999px;
        overflow: hidden;
    }

    .project-scale-fill {
        height: 100%;
        width: 0;
        border-radius: 999px;
        transition: width .6s ease;
    }

    .scale-low    { background: linear-gradient(90deg, #ef4444, #f87171); }
    .scale-mid    { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .scale-high   { background: linear-gradient(90deg, #10b981, #34d399); }

    .scale-ticks {
        display: flex;
        justify-content: space-between;
        font-size: 10px;
        color: #64748b;
        margin-top: 6px;
    }

    .stat-card {
        background: linear-gradient(135deg, var(--bg-from), var(--bg-to));
        border: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-card-total {
        --bg-from: #667eea;
        --bg-to: #764ba2;
    }

    .stat-card-ongoing {
        --bg-from: #f97316;
        --bg-to: #fb923c;
    }

    .stat-card-completed {
        --bg-from: #10b981;
        --bg-to: #34d399;
    }

    .stat-card-paused {
        --bg-from: #ef4444;
        --bg-to: #f87171;
    }

    .stat-card-canceled {
        --bg-from: #64748b;
        --bg-to: #94a3b8;
    }

    .project-card {
        background: white;
        border-radius: 16px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .project-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--accent-color);
    }

    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        border-color: var(--accent-color);
    }

    .project-card-in_progress {
        --accent-color: var(--color-sunset-orange);
    }

    .project-card-completed {
        --accent-color: var(--color-forest-green);
    }

    .project-card-on_hold {
        --accent-color: var(--color-rose-red);
    }

    .project-card-planning {
        --accent-color: var(--color-slate-gray);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-in_progress {
        background: var(--color-sunset-light);
        color: var(--color-sunset-orange);
    }

    .status-completed {
        background: var(--color-forest-light);
        color: var(--color-forest-green);
    }

    .status-on_hold {
        background: var(--color-rose-light);
        color: var(--color-rose-red);
    }

    .status-planning {
        background: var(--color-slate-light);
        color: var(--color-slate-gray);
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: var(--color-slate-light);
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .info-item:hover {
        background: #e2e8f0;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: white;
        font-size: 1.25rem;
    }

    .action-button {
        background: linear-gradient(135deg, var(--color-ocean-blue), var(--color-lavender));
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .action-button:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(8, 145, 178, 0.3);
        color: white;
    }

    .section-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 1.5rem;
        border-radius: 16px;
        color: white;
        margin-bottom: 1.5rem;
    }

    .empty-state {
        background: linear-gradient(135deg, var(--color-lavender-light), var(--color-ocean-light));
        border-radius: 16px;
        padding: 3rem;
        text-align: center;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: var(--color-lavender);
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .project-card {
            margin-bottom: 1rem;
        }
    }
</style>

<main class="p-6 flex flex-col gap-6">

    <!-- Top Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="stat-card stat-card-total flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="mgc_folder_2_line"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Total Projects</span>
                <span class="text-3xl font-bold text-white">
                    {{ $totalProjects }}
                </span>
            </div>
        </div>

        <div class="stat-card stat-card-ongoing flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="mgc_time_line"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">In Progress</span>
                <span class="text-3xl font-bold text-white">
                    {{ $ongoingCount }}
                </span>
            </div>
        </div>

        <div class="stat-card stat-card-completed flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="mgc_check_line"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Completed</span>
                <span class="text-3xl font-bold text-white">
                    {{ $completedCount }}
                </span>
            </div>
        </div>

        <div class="stat-card stat-card-paused flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="mgc_close_line"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">On Hold</span>
                <span class="text-3xl font-bold text-white">
                    {{ $pausedCount }}
                </span>
            </div>
        </div>

        <div class="stat-card stat-card-canceled flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="mgc_forbid_line"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Canceled</span>
                <span class="text-3xl font-bold text-white">
                    {{ $canceledCount }}
                </span>
            </div>
        </div>
    </div>

    <!-- Projects Section Header -->
    <div class="section-header shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h4 class="text-2xl font-bold text-white mb-1">
                    All Projects
                </h4>
                <p class="text-white/80 text-sm">
                    Manage all projects in the system
                </p>
            </div>
            <button type="button"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-slate-50 text-indigo-600 rounded-lg shadow transition-all duration-200 font-medium text-sm whitespace-nowrap"
                    data-modal-open="project-modal"
                    data-mode="create">
                <i class="fas fa-plus"></i>
                <span>New Project</span>
            </button>
        </div>
    </div>

    <!-- Flash message -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-lg">
            <ul class="text-rose-700 font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Projects Cards Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                @php
                    $status = $project->status;
                    $statusLabel = match($status) {
                        'in_progress' => 'In Progress',
                        'on_hold' => 'On Hold',
                        'completed' => 'Completed',
                        'planning' => 'Planning',
                        default => ucfirst($status),
                    };
                @endphp
                
                <div class="project-card project-card-{{ $status }} shadow-md">
                    <!-- Project Header -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs font-semibold text-black">#{{ $project->id }}</span>
                                    <span class="status-badge status-{{ $status }}">
                                        <span class="w-2 h-2 rounded-full bg-current"></span>
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 mb-1 text-black">
                                    {{ $project->name }}
                                </h3>
                                @if($project->code)
                                    <p class="text-xs text-slate-500 font-mono bg-slate-100 inline-block px-2 py-1 rounded text-black">
                                        {{ $project->code }}
                                    </p>
                                @endif

                                <div class="flex items-center gap-2 text-xs text-slate-500 mt-2">
                                    <i class="mgc_user_3_line text-slate-400"></i>
                                    <span class="font-semibold text-slate-600">Manager:</span>
                                    <div class="font-semibold text-slate-600 capitalize">
                                        {{ $project->manager->name ?? '—' }}
                                    </div>
                                </div>

                                @php
                                    $p = $project->progress ?? 0;
                                    $scaleClass = $p < 30 ? 'scale-low' : ($p < 70 ? 'scale-mid' : 'scale-high');
                                @endphp

                                {{-- Project Progress Scale --}}
                                <div class="mt-4">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-semibold text-slate-700">Progress</span>
                                        <span class="text-xs font-bold text-slate-700">{{ $p }}%</span>
                                    </div>

                                    <div class="project-scale">
                                        <div class="project-scale-fill {{ $scaleClass }}" style="width: {{ $p }}%"></div>
                                    </div>

                                    <div class="scale-ticks">
                                        <span>0</span>
                                        <span>25</span>
                                        <span>50</span>
                                        <span>75</span>
                                        <span>100</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Project Info -->
                        <div class="space-y-3 mb-6">
                            <div class="info-item">
                                <div class="info-icon text-green-600">
                                    <i class="mgc_calendar_line"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-slate-500 font-medium">Start Date</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $project->start_date ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon text-red-600">
                                    <i class="mgc_alarm_2_line"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-slate-500 font-medium">Deadline</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $project->deadline ?? '—' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('admin.projects.show', $project) }}" class="action-button w-full justify-center">
                            <i class="mgc_eye_line"></i>
                            View & Manage Project
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="mgc_folder_search_line"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">No Projects Yet</h3>
            <p class="text-slate-600 mb-4">
                Get started by creating your first project.
            </p>
        </div>
    @endif

    {{-- Project Modal --}}
    <div id="project-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="left: 260px;">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-6 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white" id="project-modal-title">Add Project</h3>
                    <button type="button" 
                            onclick="closeModal('project-modal')"
                            class="h-8 w-8 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center text-slate-500 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="project-form" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div class="space-y-6">
                    <!-- Basic Info Section -->
                    <div>
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div class="h-6 w-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                <i class="fas fa-info-circle text-indigo-600 dark:text-indigo-400 text-sm"></i>
                            </div>
                            Basic Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Project Name <span class="text-rose-500">*</span>
                                </span>
                                <input type="text" name="name" class="form-input rounded-lg" required placeholder="Enter project name">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Project Code</span>
                                <input type="text" name="code" class="form-input rounded-lg" placeholder="Optional code">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Project Manager</span>
                                <select name="project_manager_id" class="form-select rounded-lg">
                                    <option value="">— Select Manager —</option>
                                    @foreach($projectManagers as $pm)
                                        <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Status</span>
                                <select name="status" class="form-select rounded-lg">
                                    <option value="planning">Planning</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="on_hold">On Hold</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </label>
                        </div>

                        <div class="mt-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Description</span>
                                <textarea name="description" class="form-textarea rounded-lg" rows="3" placeholder="Project details and notes"></textarea>
                            </label>
                        </div>
                    </div>

                    <!-- Timeline Section -->
                    <div>
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div class="h-6 w-6 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <i class="fas fa-calendar text-amber-600 dark:text-amber-400 text-sm"></i>
                            </div>
                            Timeline
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Start Date</span>
                                <input type="date" name="start_date" class="form-input rounded-lg">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Deadline</span>
                                <input type="date" name="deadline" class="form-input rounded-lg">
                            </label>
                        </div>
                    </div>

                    <!-- Financial Section -->
                    <div>
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div class="h-6 w-6 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-emerald-600 dark:text-emerald-400 text-sm"></i>
                            </div>
                            Financial Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total Price</span>
                                <input type="text" name="total_price" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Client Paid</span>
                                <input type="text" name="client_paid" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total Expenses</span>
                                <input type="text" name="total_expenses" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <button type="button" 
                            class="btn bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg px-6"
                            onclick="closeModal('project-modal')">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="btn bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg px-6 shadow-lg">
                        <i class="fas fa-check mr-2"></i>
                        Save Project
                    </button>
                </div>
            </form>
        </div>
    </div>

</main>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.error('Modal not found:', id);
        return;
    }
    el.classList.remove('hidden');
    el.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.classList.remove('flex');
    document.body.style.overflow = '';
}

document.addEventListener('DOMContentLoaded', function () {
    // Auto-format price inputs
    const priceInputs = document.querySelectorAll('.price-input');
    priceInputs.forEach(input => {
        input.addEventListener('input', function () {
            let raw = this.value.replace(/[^\d]/g, '');
            if (!raw) {
                this.value = '';
                return;
            }
            const num = parseInt(raw, 10);
            this.value = '₱' + num.toLocaleString('en-PH');
        });
    });

    // Modal handlers
    const modalButtons = document.querySelectorAll('[data-modal-open]');
    
    modalButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            const target = this.getAttribute('data-modal-open');
            const mode   = this.getAttribute('data-mode') || 'create';

            if (target === 'project-modal') {
                const form      = document.getElementById('project-form');
                const methodEl  = document.getElementById('form-method');
                const titleEl   = document.getElementById('project-modal-title');

                if (!form) {
                    console.error('Form not found!');
                    return;
                }

                if (mode === 'create') {
                    form.action         = "{{ route('admin.projects.store') }}";
                    methodEl.value      = 'POST';
                    titleEl.textContent = 'Add Project';
                    form.reset();
                } else if (mode === 'edit') {
                    const projectData = this.getAttribute('data-project');
                    
                    if (!projectData) {
                        console.error('No project data found!');
                        return;
                    }

                    try {
                        const project = JSON.parse(projectData);

                        form.action         = "{{ url('admin/projects') }}/" + project.id;
                        methodEl.value      = 'PUT';
                        titleEl.textContent = 'Edit Project';

                        // Populate basic fields
                        form.querySelector('[name="name"]').value = project.name || '';
                        form.querySelector('[name="code"]').value = project.code || '';
                        form.querySelector('[name="project_manager_id"]').value = project.project_manager_id || '';
                        form.querySelector('[name="status"]').value = project.status || 'planning';
                        form.querySelector('[name="description"]').value = project.description || '';

                        // Handle dates
                        if (project.start_date) {
                            form.querySelector('[name="start_date"]').value = project.start_date.substring(0, 10);
                        }
                        if (project.deadline) {
                            form.querySelector('[name="deadline"]').value = project.deadline.substring(0, 10);
                        }

                        // Handle prices
                        if (project.total_price != null) {
                            form.querySelector('[name="total_price"]').value = '₱' + Number(project.total_price).toLocaleString('en-PH');
                        }
                        if (project.client_paid != null) {
                            form.querySelector('[name="client_paid"]').value = '₱' + Number(project.client_paid).toLocaleString('en-PH');
                        }
                        if (project.total_expenses != null) {
                            form.querySelector('[name="total_expenses"]').value = '₱' + Number(project.total_expenses).toLocaleString('en-PH');
                        }
                    } catch (error) {
                        console.error('Error parsing project data:', error);
                        alert('Error loading project data. Please try again.');
                        return;
                    }
                }

                openModal('project-modal');
            }
        });
    });

    // Form submission handler
    const projectForm = document.getElementById('project-form');
    if (projectForm) {
        projectForm.addEventListener('submit', function (e) {
            const methodValue = document.getElementById('form-method').value;

            // Remove old _method inputs
            this.querySelectorAll('input[name="_method"]').forEach(el => {
                if (el.id !== 'form-method') {
                    el.remove();
                }
            });

            // Add _method for PUT requests
            if (methodValue === 'PUT') {
                const methodInput = document.createElement('input');
                methodInput.type  = 'hidden';
                methodInput.name  = '_method';
                methodInput.value = 'PUT';
                this.appendChild(methodInput);
            }

            // Clean up price fields before submission
            const priceFields = this.querySelectorAll('.price-input');
            priceFields.forEach(input => {
                input.value = input.value.replace(/[₱,]/g, '');
            });
        });
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal('project-modal');
        }
    });
});

// Auto-dismiss flash messages after 5 seconds
setTimeout(function() {
    const successMsg = document.querySelector('.bg-green-50');
    if (successMsg) {
        successMsg.style.transition = 'opacity 0.5s';
        successMsg.style.opacity = '0';
        setTimeout(() => successMsg.remove(), 500);
    }
}, 5000);
</script>

</x-dashlayout>