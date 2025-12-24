<x-dashlayout>
@php
    $totalProjects   = $projects->total();
    $ongoingCount    = $projects->where('status', 'ongoing')->count();
    $completedCount  = $projects->where('status', 'completed')->count();
    $pausedCount     = $projects->where('status', 'paused')->count();
    $canceledCount   = $projects->where('status', 'canceled')->count();
@endphp

<main class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 p-6">

    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    Project Management
                </h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">
                    Manage and track all your projects in one place
                </p>
            </div>
            <button type="button"
                    class="btn bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white shadow-lg shadow-indigo-500/50 transition-all duration-300 hover:shadow-xl hover:shadow-indigo-500/60"
                    data-modal-open="project-modal"
                    data-mode="create">
                <i class="mgc_add_line me-2"></i>
                <span>New Project</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- Total -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-indigo-500/10 to-purple-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                        <i class="mgc_folder_2_line text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Total Projects</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $totalProjects }}</p>
            </div>
        </div>

        <!-- Ongoing -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white shadow-lg">
                        <i class="mgc_time_line text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Ongoing</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $ongoingCount }}</p>
            </div>
        </div>

        <!-- Completed -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-emerald-500/10 to-green-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center text-white shadow-lg">
                        <i class="mgc_check_line text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Completed</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $completedCount }}</p>
            </div>
        </div>

        <!-- Paused -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-rose-500/10 to-red-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-rose-500 to-red-600 flex items-center justify-center text-white shadow-lg">
                        <i class="mgc_pause_line text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Paused</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $pausedCount }}</p>
            </div>
        </div>

        <!-- Canceled -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-slate-500/10 to-gray-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-slate-500 to-gray-600 flex items-center justify-center text-white shadow-lg">
                        <i class="mgc_forbid_2_line text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Canceled</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $canceledCount }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 text-emerald-800 dark:text-emerald-200">
            <div class="flex items-center gap-3">
                <i class="mgc_check_circle_line text-xl"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 p-4">
            <div class="flex items-start gap-3">
                <i class="mgc_alert_line text-xl text-rose-600 dark:text-rose-400"></i>
                <ul class="space-y-1 text-sm text-rose-800 dark:text-rose-200">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
            @foreach($projects as $project)
                @php
                    $total     = $project->total_price ?? 0;
                    $paid      = $project->client_paid ?? 0;
                    $remaining = $project->remaining_balance ?? ($total - $paid);
                    $status    = $project->status;

                    $statusConfig = match($status) {
                        'ongoing'   => ['bg' => 'bg-amber-100 dark:bg-amber-900/30', 'text' => 'text-amber-800 dark:text-amber-200', 'border' => 'border-amber-300 dark:border-amber-700', 'gradient' => 'from-amber-500 to-orange-600'],
                        'completed' => ['bg' => 'bg-emerald-100 dark:bg-emerald-900/30', 'text' => 'text-emerald-800 dark:text-emerald-200', 'border' => 'border-emerald-300 dark:border-emerald-700', 'gradient' => 'from-emerald-500 to-green-600'],
                        'paused'    => ['bg' => 'bg-rose-100 dark:bg-rose-900/30', 'text' => 'text-rose-800 dark:text-rose-200', 'border' => 'border-rose-300 dark:border-rose-700', 'gradient' => 'from-rose-500 to-red-600'],
                        'canceled'  => ['bg' => 'bg-slate-100 dark:bg-slate-700/30', 'text' => 'text-slate-800 dark:text-slate-200', 'border' => 'border-slate-300 dark:border-slate-600', 'gradient' => 'from-slate-500 to-gray-600'],
                        default     => ['bg' => 'bg-blue-100 dark:bg-blue-900/30', 'text' => 'text-blue-800 dark:text-blue-200', 'border' => 'border-blue-300 dark:border-blue-700', 'gradient' => 'from-blue-500 to-indigo-600'],
                    };

                    // Calculate project progress based on completed tasks
                    $totalTasks = $project->tasks()->count();
                    $completedTasks = $project->tasks()->where('status', 'completed')->count();
                    $projectProgress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                @endphp

                <div class="group relative bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-slate-200 dark:border-slate-700">
                    <!-- Gradient Top Bar -->
                    <div class="h-2 bg-gradient-to-r {{ $statusConfig['gradient'] }}"></div>
                    
                    <div class="p-6">
                        <!-- Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1 truncate">
                                    {{ $project->name }}
                                </h3>
                                @if($project->code)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">
                                        {{ $project->code }}
                                    </p>
                                @endif
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} {{ $statusConfig['border'] }} border ml-3">
                                {{ ucfirst($status) }}
                            </span>
                        </div>

                        <!-- Description -->
                        @if($project->description)
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 line-clamp-2">
                                {{ $project->description }}
                            </p>
                        @endif

                        <!-- Project Manager -->
                        <div class="flex items-center gap-2 mb-4 pb-4 border-b border-slate-200 dark:border-slate-700">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-semibold">
                                {{ substr($project->manager?->name ?? 'U', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Project Manager</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                    {{ $project->manager?->name ?? 'Unassigned' }}
                                </p>
                            </div>
                        </div>

                        <!-- Financial Info -->
                        <div class="space-y-3 mb-4">
                            <!-- Total Price -->
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-slate-600 dark:text-slate-400">Total Price</span>
                                <span class="text-sm font-bold text-slate-900 dark:text-white">₱{{ number_format($total, 2) }}</span>
                            </div>

                            <!-- Project Progress -->
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs text-slate-600 dark:text-slate-400">Project Progress</span>
                                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ $completedTasks }}/{{ $totalTasks }} tasks · {{ number_format($projectProgress, 0) }}%
                                    </span>
                                </div>
                                <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full transition-all duration-500" 
                                         style="width: {{ $projectProgress }}%"></div>
                                </div>
                            </div>

                            <!-- Paid & Remaining -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-lg p-2">
                                    <p class="text-[10px] text-emerald-600 dark:text-emerald-400 mb-0.5">Paid</p>
                                    <p class="text-sm font-bold text-emerald-700 dark:text-emerald-300">₱{{ number_format($paid, 2) }}</p>
                                </div>
                                <div class="bg-rose-50 dark:bg-rose-900/20 rounded-lg p-2">
                                    <p class="text-[10px] text-rose-600 dark:text-rose-400 mb-0.5">Remaining</p>
                                    <p class="text-sm font-bold text-rose-700 dark:text-rose-300">₱{{ number_format($remaining, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-2 gap-3 mb-4 pb-4 border-b border-slate-200 dark:border-slate-700">
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Start Date</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                    {{ $project->start_date ? \Illuminate\Support\Carbon::parse($project->start_date)->format('M d, Y') : '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Deadline</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                    {{ $project->deadline ? \Illuminate\Support\Carbon::parse($project->deadline)->format('M d, Y') : '—' }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" 
                               class="flex-1 btn bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm transition-colors duration-200">
                                <i class="mgc_eye_line me-1"></i>
                                View
                            </a>
                            
                            <button type="button"
                                    class="btn bg-indigo-600 hover:bg-indigo-700 text-white text-sm transition-colors duration-200"
                                    data-modal-open="project-modal"
                                    data-mode="edit"
                                    data-project='@json($project)'>
                                <i class="mgc_edit_line"></i>
                            </button>

                            <button type="button"
                                    class="btn bg-rose-600 hover:bg-rose-700 text-white text-sm transition-colors duration-200"
                                    data-modal-open="project-delete-modal"
                                    data-delete-url="{{ route('admin.projects.destroy', $project) }}"
                                    data-delete-label="{{ $project->name }}">
                                <i class="mgc_delete_2_line"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hover Effect Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/0 to-purple-500/0 group-hover:from-indigo-500/5 group-hover:to-purple-500/5 transition-all duration-300 pointer-events-none"></div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-16 px-4">
            <div class="h-24 w-24 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center mb-6">
                <i class="mgc_folder_2_line text-5xl text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No Projects Yet</h3>
            <p class="text-slate-600 dark:text-slate-400 text-center mb-6 max-w-md">
                Get started by creating your first project. Track progress, manage finances, and collaborate with your team.
            </p>
            <button type="button"
                    class="btn bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white shadow-lg"
                    data-modal-open="project-modal"
                    data-mode="create">
                <i class="mgc_add_line me-2"></i>
                Create Your First Project
            </button>
        </div>
    @endif

    <!-- Pagination -->
    @if($projects->hasPages())
        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @endif

    {{-- Project Modal --}}
    <div id="project-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-6 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white" id="project-modal-title">Add Project</h3>
                    <button type="button" 
                            onclick="closeModal('project-modal')"
                            class="h-8 w-8 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center text-slate-500 transition-colors">
                        <i class="mgc_close_line text-xl"></i>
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
                                <i class="mgc_information_line text-indigo-600 dark:text-indigo-400 text-sm"></i>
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
                                    <option value="ongoing">Ongoing</option>
                                    <option value="paused">Paused</option>
                                    <option value="completed">Completed</option>
                                    <option value="canceled">Canceled</option>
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
                                <i class="mgc_calendar_line text-amber-600 dark:text-amber-400 text-sm"></i>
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
                                <i class="mgc_currency_line text-emerald-600 dark:text-emerald-400 text-sm"></i>
                            </div>
                            Financial Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total Price</span>
                                <input type="text" name="total_price" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Downpayment</span>
                                <input type="text" name="client_paid" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total Expenses</span>
                                <input type="text" name="total_expenses" class="form-input rounded-lg price-input" placeholder="₱0.00">
                            </label>
                        </div>
                    </div>

                    <!-- Receipts Section -->
                    <div>
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <div class="h-6 w-6 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                <i class="mgc_file_line text-purple-600 dark:text-purple-400 text-sm"></i>
                            </div>
                            Receipts
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Downpayment Receipt</span>
                                <input type="file" name="downpayment_receipt" class="form-input rounded-lg">
                                <span class="text-xs text-slate-500 mt-1">Image or PDF</span>
                            </label>

                            <label class="flex flex-col">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Full Payment Receipt</span>
                                <input type="file" name="fullpayment_receipt" class="form-input rounded-lg">
                                <span class="text-xs text-slate-500 mt-1">Image or PDF</span>
                            </label>
                        </div>
                    </div>

                    <!-- Tasks Section -->
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <div class="h-6 w-6 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                    <i class="mgc_task_line text-blue-600 dark:text-blue-400 text-sm"></i>
                                </div>
                                Initial Tasks
                            </h4>
                            <button type="button" id="add-task-btn" class="btn btn-sm bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:hover:bg-indigo-800/50 text-indigo-700 dark:text-indigo-300 rounded-lg">
                                <i class="mgc_add_line me-1"></i>
                                Add Task
                            </button>
                        </div>

                        <div id="tasks-container" class="space-y-3">
                            <div class="task-row bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                                    <label class="flex flex-col">
                                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Task Name</span>
                                        <input type="text" name="tasks[0][name]" placeholder="Task name" class="form-input rounded-lg text-sm">
                                    </label>

                                    <label class="flex flex-col">
                                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Assign To</span>
                                        <select name="tasks[0][assigned_to]" class="form-select rounded-lg text-sm">
                                            <option value="">— Assign —</option>
                                            @foreach($projectManagers as $u)
                                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                                            @endforeach
                                        </select>
                                    </label>

                                    <label class="flex flex-col">
                                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Due Date</span>
                                        <input type="date" name="tasks[0][due_date]" class="form-input rounded-lg text-sm">
                                    </label>

                                    <label class="flex flex-col">
                                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Priority</span>
                                        <select name="tasks[0][priority]" class="form-select rounded-lg text-sm">
                                            <option value="low">Low</option>
                                            <option value="medium">Medium</option>
                                            <option value="high">High</option>
                                            <option value="urgent">Urgent</option>
                                        </select>
                                    </label>
                                </div>
                            </div>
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
                        <i class="mgc_check_line me-2"></i>
                        Save Project
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="project-delete-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-md shadow-2xl">
            <div class="p-6">
                <div class="h-16 w-16 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center mx-auto mb-4">
                    <i class="mgc_alert_line text-3xl text-rose-600 dark:text-rose-400"></i>
                </div>
                <h3 class="text-xl font-bold text-center text-slate-900 dark:text-white mb-2">Confirm Deletion</h3>
                <p class="text-sm text-center text-slate-600 dark:text-slate-400 mb-6">
                    Are you sure you want to delete <span id="delete-label" class="font-semibold text-slate-900 dark:text-white"></span>? This action cannot be undone.
                </p>
                <form id="delete-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="flex items-center gap-3">
                        <button type="button" 
                                class="flex-1 btn bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg"
                                onclick="closeModal('project-delete-modal')">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 btn bg-rose-600 hover:bg-rose-700 text-white rounded-lg">
                            Delete Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</main>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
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
    let taskIndex = 1;

    function resetTasks(container) {
        container.innerHTML = `
            <div class="task-row bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                    <label class="flex flex-col">
                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Task Name</span>
                        <input type="text" name="tasks[0][name]" placeholder="Task name" class="form-input rounded-lg text-sm">
                    </label>

                    <label class="flex flex-col">
                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Assign To</span>
                        <select name="tasks[0][assigned_to]" class="form-select rounded-lg text-sm">
                            <option value="">— Assign —</option>
                            @foreach($projectManagers as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col">
                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Due Date</span>
                        <input type="date" name="tasks[0][due_date]" class="form-input rounded-lg text-sm">
                    </label>

                    <label class="flex flex-col">
                        <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Priority</span>
                        <select name="tasks[0][priority]" class="form-select rounded-lg text-sm">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </label>
                </div>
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
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-modal-open');
            const mode   = this.getAttribute('data-mode') || 'create';

            if (target === 'project-delete-modal') {
                const url   = this.getAttribute('data-delete-url');
                const label = this.getAttribute('data-delete-label') || '';
                const form = document.getElementById('delete-form');
                form.action = url;
                document.getElementById('delete-label').textContent = label;
                openModal('project-delete-modal');
                return;
            }

            if (target === 'project-modal') {
                const form      = document.getElementById('project-form');
                const methodEl  = document.getElementById('form-method');
                const titleEl   = document.getElementById('project-modal-title');
                const container = document.getElementById('tasks-container');

                if (mode === 'create') {
                    form.action         = "{{ route('admin.projects.store') }}";
                    methodEl.value      = 'POST';
                    titleEl.textContent = 'Add Project';
                    form.reset();
                    resetTasks(container);

                } else if (mode === 'edit') {
                    const project = JSON.parse(this.dataset.project);

                    form.action         = "{{ url('admin/projects') }}/" + project.id;
                    methodEl.value      = 'PUT';
                    titleEl.textContent = 'Edit Project';

                    form.querySelector('[name=name]').value               = project.name ?? '';
                    form.querySelector('[name=code]').value               = project.code ?? '';
                    form.querySelector('[name=project_manager_id]').value = project.project_manager_id ?? '';
                    form.querySelector('[name=status]').value             = project.status ?? 'planning';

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

    // Form submission handler
    const projectForm = document.getElementById('project-form');
    if (projectForm) {
        projectForm.addEventListener('submit', function () {
            const methodValue = document.getElementById('form-method').value;

            this.querySelectorAll('input[name="_method"]').forEach(el => el.remove());

            if (methodValue === 'PUT') {
                const m = document.createElement('input');
                m.type  = 'hidden';
                m.name  = '_method';
                m.value = 'PUT';
                this.appendChild(m);
            }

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
            closeModal('project-delete-modal');
        }
    });
});
</script>

</x-dashlayout>