<x-dashlayout>
@php
    $totalProjects   = $projects->total();
    $ongoingCount    = $projects->where('status', 'ongoing')->count();
    $completedCount  = $projects->where('status', 'completed')->count();
    $pausedCount     = $projects->where('status', 'paused')->count();
    $canceledCount   = $projects->where('status', 'canceled')->count();
@endphp

<!-- Add FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-slate-900 dark:text-slate-100 rounded-lg shadow-lg shadow-indigo-500/50 transition-all duration-300 hover:shadow-xl hover:shadow-indigo-500/60 font-medium text-sm whitespace-nowrap"
                data-modal-open="project-modal"
                data-mode="create">
            <i class="fas fa-plus"></i>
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
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-black shadow-lg">
                        <i class="fas fa-folder text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Total Projects</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-black mt-1">{{ $totalProjects }}</p>
            </div>
        </div>

        <!-- Ongoing -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-black shadow-lg">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Ongoing</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-black mt-1">{{ $ongoingCount }}</p>
            </div>
        </div>

        <!-- Completed -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-emerald-500/10 to-green-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center text-black shadow-lg">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Completed</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-black mt-1">{{ $completedCount }}</p>
            </div>
        </div>

        <!-- Paused -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-rose-500/10 to-red-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-rose-500 to-red-600 flex items-center justify-center text-black shadow-lg">
                        <i class="fas fa-pause-circle text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Paused</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-black mt-1">{{ $pausedCount }}</p>
            </div>
        </div>

        <!-- Canceled -->
        <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-slate-500/10 to-gray-500/10 rounded-full -mr-12 -mt-12"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-slate-500 to-gray-600 flex items-center justify-center text-black shadow-lg">
                        <i class="fas fa-ban text-xl"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">Canceled</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-black mt-1">{{ $canceledCount }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 text-emerald-800 dark:text-emerald-200">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-xl text-rose-600 dark:text-rose-400"></i>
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

                    // Calculate project progress
                    $totalTasks = $project->tasks->count();
                    $completedTasks = $project->tasks->where('status', 'completed')->count();
                    $projectProgress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
                @endphp

                <div class="group relative bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-slate-200 dark:border-slate-700">
                    <!-- Gradient Top Bar -->
                    <div class="h-2 bg-gradient-to-r {{ $statusConfig['gradient'] }}"></div>
                    
                    <div class="p-6">
                        <!-- Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-black mb-1 truncate">
                                    {{ $project->name }}
                                </h3>
                                @if($project->code)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">
                                        {{ $project->code }}
                                    </p>
                                @endif
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} {{ $statusConfig['border'] }} border ml-3 shrink-0">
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
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-black text-xs font-semibold shrink-0">
                                {{ substr($project->manager?->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-500 dark:text-slate-400">Project Manager</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-black truncate">
                                    {{ $project->manager?->name ?? 'Unassigned' }}
                                </p>
                            </div>
                        </div>

                        <!-- Financial Info -->
                        <div class="space-y-3 mb-4">
                            <!-- Total Price -->
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-slate-600 dark:text-slate-400">Total Price</span>
                                <span class="text-sm font-bold text-slate-900 dark:text-black">₱{{ number_format($total, 2) }}</span>
                            </div>

                            <!-- Project Progress -->
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs text-slate-600 dark:text-slate-400">Project Progress</span>
                                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ $completedTasks }}/{{ $totalTasks }} tasks · {{ number_format($projectProgress, 1) }}%
                                    </span>
                                </div>
                                <!-- Progress Bar with inline styles -->
                                <div style="width: 100%; height: 12px; background-color: #e2e8f0; border-radius: 9999px; overflow: hidden; box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);">
                                    <div style="height: 100%; background: linear-gradient(to right, #6366f1, #a855f7, #9333ea); border-radius: 9999px; transition: width 0.7s ease-out; width: {{ $projectProgress }}%;"></div>
                                </div>
                            </div>

                            <!-- Paid & Remaining -->
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-lg p-2.5 border border-emerald-200 dark:border-emerald-800">
                                    <p class="text-[10px] text-emerald-600 dark:text-emerald-400 mb-0.5 font-medium uppercase tracking-wide">Paid</p>
                                    <p class="text-sm font-bold text-emerald-700 dark:text-emerald-300">₱{{ number_format($paid, 2) }}</p>
                                    <button type="button"
                                            class="text-[10px] text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 underline mt-1 flex items-center gap-1"
                                            onclick="viewReceipt('{{ $project->downpayment_receipt ? asset('storage/' . $project->downpayment_receipt) : '' }}', 'Downpayment Receipt')">
                                        <i class="fas fa-eye"></i>
                                        View Receipt
                                    </button>
                                </div>
                                <div class="bg-rose-50 dark:bg-rose-900/20 rounded-lg p-2.5 border border-rose-200 dark:border-rose-800">
                                    <p class="text-[10px] text-rose-600 dark:text-rose-400 mb-0.5 font-medium uppercase tracking-wide">Remaining</p>
                                    <p class="text-sm font-bold text-rose-700 dark:text-rose-300">₱{{ number_format($remaining, 2) }}</p>
                                    <button type="button"
                                            class="text-[10px] text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300 underline mt-1 flex items-center gap-1"
                                            onclick="viewReceipt('{{ $project->fullpayment_receipt ? asset('storage/' . $project->fullpayment_receipt) : '' }}', 'Full Payment Receipt')">
                                        <i class="fas fa-eye"></i>
                                        View Receipt
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-2 gap-3 mb-4 pb-4 border-b border-slate-200 dark:border-slate-700">
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Start Date</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-black">
                                    {{ $project->start_date ? \Illuminate\Support\Carbon::parse($project->start_date)->format('M d, Y') : '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Deadline</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-black">
                                    {{ $project->deadline ? \Illuminate\Support\Carbon::parse($project->deadline)->format('M d, Y') : '—' }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" 
                               class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </a>
                            
                            <button type="button"
                                    class="inline-flex items-center justify-center p-2.5 bg-indigo-600 hover:bg-indigo-700 text-black rounded-lg transition-colors duration-200"
                                    data-modal-open="project-modal"
                                    data-mode="edit"
                                    data-project='@json($project)'
                                    title="Edit Project">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button type="button"
                                    class="inline-flex items-center justify-center p-2.5 bg-rose-600 hover:bg-rose-700 text-black rounded-lg transition-colors duration-200"
                                    data-modal-open="project-delete-modal"
                                    data-delete-url="{{ route('admin.projects.destroy', $project) }}"
                                    data-delete-label="{{ $project->name }}"
                                    title="Delete Project">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hover Effect Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/0 to-purple-500/0 group-hover:from-indigo-500/5 group-hover:to-purple-500/5 transition-all duration-300 pointer-events-none rounded-2xl"></div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-16 px-4">
            <div class="h-24 w-24 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 flex items-center justify-center mb-6">
                <i class="fas fa-folder text-5xl text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900 dark:text-black mb-2">No Projects Yet</h3>
            <p class="text-slate-600 dark:text-slate-400 text-center mb-6 max-w-md">
                Get started by creating your first project. Track progress, manage finances, and collaborate with your team.
            </p>
            <button type="button"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-black font-medium rounded-lg shadow-lg transition-all duration-300"
                    data-modal-open="project-modal"
                    data-mode="create">
                <i class="fas fa-plus"></i>
                <span>Create Your First Project</span>
            </button>
        </div>
    @endif

    <!-- Pagination -->
    @if($projects->hasPages())
        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @endif

    {{-- Receipt Viewer Modal --}}
    <div id="receipt-modal" class="fixed inset-0 hidden z-[60] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4" style="left: 260px;">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-2xl">
            <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-4 z-10 flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900 dark:text-black" id="receipt-modal-title">Receipt</h3>
                <button type="button" 
                        onclick="closeModal('receipt-modal')"
                        class="h-8 w-8 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center text-slate-500 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 overflow-auto max-h-[calc(90vh-80px)]">
                <div id="receipt-content" class="flex items-center justify-center">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    {{-- Project Modal --}}
    <div id="project-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="left: 260px;">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-6 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-black" id="project-modal-title">Add Project</h3>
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
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-black mb-4 flex items-center gap-2">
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
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-black mb-4 flex items-center gap-2">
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
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-black mb-4 flex items-center gap-2">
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
                        <h4 class="text-sm font-semibold text-slate-900 dark:text-black mb-4 flex items-center gap-2">
                            <div class="h-6 w-6 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                <i class="fas fa-file text-purple-600 dark:text-purple-400 text-sm"></i>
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
        <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-300 flex items-center gap-2">
            <div class="h-6 w-6 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                <i class="fas fa-tasks text-blue-600 dark:text-blue-400 text-sm"></i>
            </div>
            Initial Tasks
        </h4>
        <button type="button" id="add-task-btn" class="btn btn-sm bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:hover:bg-indigo-800/50 text-indigo-700 dark:text-indigo-300 rounded-lg px-3 py-1.5">
            <i class="fas fa-plus mr-1"></i>
            Add Task
        </button>
    </div>

    <div id="tasks-container" class="space-y-4">
        <div class="task-row bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
                <label class="flex flex-col">
                    <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Task Name</span>
                    <input type="text" name="tasks[0][name]" placeholder="Task name" class="form-input rounded-lg text-sm">
                </label>

                <label class="flex flex-col">
                    <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Assign To</span>
                   <select name="tasks[0][assigned_to]" class="form-select rounded-lg text-sm" required>
    <option value="">— Assign to Team Member —</option>
    @foreach($assignableUsers as $user)
        <option value="{{ $user->id }}">{{ $user->name }}</option>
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
                
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </label>
            </div>

            <!-- Checklist Section -->
            <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-600">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-1">
                        <i class="fas fa-check-square text-slate-500"></i>
                        Checklist Items
                    </span>
                    <button type="button" 
                            class="add-checklist-btn text-xs bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 px-2 py-1 rounded"
                            data-task-index="0">
                        <i class="fas fa-plus mr-1"></i>
                        Add Item
                    </button>
                </div>
                <div class="checklist-container space-y-2" data-task-index="0">
                    <div class="checklist-item flex items-center gap-2">
                        <input type="text" 
                               name="tasks[0][checklist][0]" 
                               placeholder="Checklist item..." 
                               class="form-input rounded text-xs flex-1">
                        <button type="button" 
                                class="remove-checklist-btn text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300"
                                title="Remove item">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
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
                            class="btn bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-black rounded-lg px-6 shadow-lg">
                        <i class="fas fa-check mr-2"></i>
                        Save Project
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="project-delete-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="left: 260px;">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-md shadow-2xl">
            <div class="p-6">
                <div class="h-16 w-16 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-3xl text-rose-600 dark:text-rose-400"></i>
                </div>
                <h3 class="text-xl font-bold text-center text-slate-900 dark:text-black mb-2">Confirm Deletion</h3>
                <p class="text-sm text-center text-slate-600 dark:text-slate-400 mb-6">
                    Are you sure you want to delete <span id="delete-label" class="font-semibold text-slate-900 dark:text-black"></span>? This action cannot be undone.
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
                                class="flex-1 btn bg-rose-600 hover:bg-rose-700 text-black rounded-lg">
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
    
    // Clear receipt content when closing receipt modal
    if (id === 'receipt-modal') {
        const content = document.getElementById('receipt-content');
        if (content) content.innerHTML = '';
    }
}

function viewReceipt(url, title) {
    const modalTitle = document.getElementById('receipt-modal-title');
    const content = document.getElementById('receipt-content');
    
    if (!modalTitle || !content) {
        console.error('Receipt modal elements not found');
        return;
    }
    
    modalTitle.textContent = title;
    
    // Check if there's a receipt
    if (!url || url === '') {
        content.innerHTML = `
            <div class="text-center py-16">
                <div class="h-24 w-24 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-receipt text-4xl text-slate-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-300 mb-2">No Receipt Uploaded</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400">This project doesn't have a receipt yet.</p>
            </div>
        `;
    } else {
        // Check if it's a PDF or image
        const isPDF = url.toLowerCase().endsWith('.pdf');
        
        if (isPDF) {
            content.innerHTML = '<iframe src="' + url + '" class="w-full h-[70vh] border-0 rounded-lg"></iframe>';
        } else {
            content.innerHTML = '<img src="' + url + '" alt="' + title + '" class="max-w-full h-auto rounded-lg shadow-lg">';
        }
    }
    
    openModal('receipt-modal');
}

document.addEventListener('DOMContentLoaded', function () {
    let taskIndex = 1;
    let checklistIndexes = {}; // Track checklist index per task

    function resetTasks(container) {
        container.innerHTML = `
            <div class="task-row bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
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
                           
                            <option value="not_priority">Not Priority</option>
                <option value="priority">Priority</option>
                <option value="urgent">Urgent</option>
                        </select>
                    </label>
                </div>

                <!-- Checklist Section -->
                <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-600">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-1">
                            <i class="fas fa-check-square text-slate-500"></i>
                            Checklist Items
                        </span>
                        <button type="button" 
                                class="add-checklist-btn text-xs bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 px-2 py-1 rounded"
                                data-task-index="0">
                            <i class="fas fa-plus mr-1"></i>
                            Add Item
                        </button>
                    </div>
                    <div class="checklist-container space-y-2" data-task-index="0">
                        <div class="checklist-item flex items-center gap-2">
                            <input type="text" 
                                   name="tasks[0][checklist][0]" 
                                   placeholder="Checklist item..." 
                                   class="form-input rounded text-xs flex-1">
                            <button type="button" 
                                    class="remove-checklist-btn text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300"
                                    title="Remove item">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        taskIndex = 1;
        checklistIndexes = {0: 1};
        attachChecklistHandlers();
    }

    // Add new task row
    const addTaskBtn = document.getElementById('add-task-btn');
    if (addTaskBtn) {
        addTaskBtn.addEventListener('click', function () {
            const container = document.getElementById('tasks-container');
            const template  = container.querySelector('.task-row').cloneNode(true);

            // Update task inputs
            template.querySelectorAll('input, select').forEach(el => {
                const name = el.getAttribute('name');
                if (name) {
                    el.setAttribute('name', name.replace(/tasks\[\d+\]/, 'tasks[' + taskIndex + ']'));
                    el.value = '';
                }
            });

            // Update checklist button and container
            const checklistBtn = template.querySelector('.add-checklist-btn');
            const checklistContainer = template.querySelector('.checklist-container');
            if (checklistBtn) checklistBtn.setAttribute('data-task-index', taskIndex);
            if (checklistContainer) {
                checklistContainer.setAttribute('data-task-index', taskIndex);
                checklistContainer.innerHTML = `
                    <div class="checklist-item flex items-center gap-2">
                        <input type="text" 
                               name="tasks[${taskIndex}][checklist][0]" 
                               placeholder="Checklist item..." 
                               class="form-input rounded text-xs flex-1">
                        <button type="button" 
                                class="remove-checklist-btn text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300"
                                title="Remove item">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
            }

            container.appendChild(template);
            checklistIndexes[taskIndex] = 1;
            taskIndex++;
            attachChecklistHandlers();
        });
    }

    // Attach checklist handlers
    function attachChecklistHandlers() {
        // Add checklist item
        document.querySelectorAll('.add-checklist-btn').forEach(btn => {
            btn.replaceWith(btn.cloneNode(true)); // Remove old listeners
        });

        document.querySelectorAll('.add-checklist-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const taskIdx = this.getAttribute('data-task-index');
                const container = document.querySelector(`.checklist-container[data-task-index="${taskIdx}"]`);
                
                if (!checklistIndexes[taskIdx]) checklistIndexes[taskIdx] = 1;
                
                const newItem = document.createElement('div');
                newItem.className = 'checklist-item flex items-center gap-2';
                newItem.innerHTML = `
                    <input type="text" 
                           name="tasks[${taskIdx}][checklist][${checklistIndexes[taskIdx]}]" 
                           placeholder="Checklist item..." 
                           class="form-input rounded text-xs flex-1">
                    <button type="button" 
                            class="remove-checklist-btn text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300"
                            title="Remove item">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                container.appendChild(newItem);
                checklistIndexes[taskIdx]++;
                attachChecklistHandlers();
            });
        });

        // Remove checklist item
        document.querySelectorAll('.remove-checklist-btn').forEach(btn => {
            btn.replaceWith(btn.cloneNode(true)); // Remove old listeners
        });

        document.querySelectorAll('.remove-checklist-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const item = this.closest('.checklist-item');
                const container = item.parentElement;
                
                // Keep at least one checklist item
                if (container.querySelectorAll('.checklist-item').length > 1) {
                    item.remove();
                } else {
                    item.querySelector('input').value = '';
                }
            });
        });
    }

    // Initial attachment
    attachChecklistHandlers();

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

            // Delete Modal
            if (target === 'project-delete-modal') {
                const url   = this.getAttribute('data-delete-url');
                const label = this.getAttribute('data-delete-label') || '';
                const form = document.getElementById('delete-form');
                
                if (form && url) {
                    form.action = url;
                    const labelEl = document.getElementById('delete-label');
                    if (labelEl) {
                        labelEl.textContent = label;
                    }
                    openModal('project-delete-modal');
                }
                return;
            }

            // Project Modal
            if (target === 'project-modal') {
                const form      = document.getElementById('project-form');
                const methodEl  = document.getElementById('form-method');
                const titleEl   = document.getElementById('project-modal-title');
                const container = document.getElementById('tasks-container');

                if (!form) {
                    console.error('Form not found!');
                    return;
                }

                if (mode === 'create') {
                    form.action         = "{{ route('admin.projects.store') }}";
                    methodEl.value      = 'POST';
                    titleEl.textContent = 'Add Project';
                    form.reset();
                    resetTasks(container);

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

                        // Populate form fields
                        const nameInput = form.querySelector('[name="name"]');
                        const codeInput = form.querySelector('[name="code"]');
                        const managerSelect = form.querySelector('[name="project_manager_id"]');
                        const statusSelect = form.querySelector('[name="status"]');
                        const descriptionTextarea = form.querySelector('[name="description"]');
                        const startDateInput = form.querySelector('[name="start_date"]');
                        const deadlineInput = form.querySelector('[name="deadline"]');
                        const totalPriceInput = form.querySelector('[name="total_price"]');
                        const clientPaidInput = form.querySelector('[name="client_paid"]');
                        const totalExpensesInput = form.querySelector('[name="total_expenses"]');

                        if (nameInput) nameInput.value = project.name || '';
                        if (codeInput) codeInput.value = project.code || '';
                        if (managerSelect) managerSelect.value = project.project_manager_id || '';
                        if (statusSelect) statusSelect.value = project.status || 'planning';
                        if (descriptionTextarea) descriptionTextarea.value = project.description || '';

                        // Handle dates
                        if (startDateInput) {
                            const startDate = project.start_date ? project.start_date.substring(0, 10) : '';
                            startDateInput.value = startDate;
                        }
                        if (deadlineInput) {
                            const deadlineDate = project.deadline ? project.deadline.substring(0, 10) : '';
                            deadlineInput.value = deadlineDate;
                        }

                        // Handle prices
                        if (totalPriceInput) {
                            totalPriceInput.value = project.total_price != null 
                                ? '₱' + Number(project.total_price).toLocaleString('en-PH') 
                                : '';
                        }
                        if (clientPaidInput) {
                            clientPaidInput.value = project.client_paid != null 
                                ? '₱' + Number(project.client_paid).toLocaleString('en-PH') 
                                : '';
                        }
                        if (totalExpensesInput) {
                            totalExpensesInput.value = project.total_expenses != null 
                                ? '₱' + Number(project.total_expenses).toLocaleString('en-PH') 
                                : '';
                        }

                        resetTasks(container);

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
            closeModal('project-delete-modal');
            closeModal('receipt-modal');
        }
    });
});

// Auto-dismiss flash messages after 5 seconds
setTimeout(function() {
    const successMsg = document.querySelector('.bg-emerald-50');
    if (successMsg) {
        successMsg.style.transition = 'opacity 0.5s';
        successMsg.style.opacity = '0';
        setTimeout(() => successMsg.remove(), 500);
    }
}, 5000);
</script>

</x-dashlayout>