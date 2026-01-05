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

<style>
/* Custom Scrollbar for Checklist */
.checklist-scroll::-webkit-scrollbar {
    width: 6px;
}

.checklist-scroll::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 10px;
}

.checklist-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border-radius: 10px;
}

.checklist-scroll::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
}
</style>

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
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg shadow-lg shadow-indigo-500/50 transition-all duration-300 hover:shadow-xl hover:shadow-indigo-500/60 font-medium text-sm whitespace-nowrap"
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
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-folder text-xl"></i>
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
                        <i class="fas fa-clock text-xl"></i>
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
                        <i class="fas fa-check-circle text-xl"></i>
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
                        <i class="fas fa-pause-circle text-xl"></i>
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
                        <i class="fas fa-ban text-xl"></i>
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
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1 truncate">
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
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-semibold shrink-0">
                                {{ substr($project->manager?->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-500 dark:text-slate-400">Project Manager</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-white truncate">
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
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                    {{ $project->start_date ? \Illuminate\Support\Carbon::parse($project->start_date)->format('M d, Y') : '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Deadline</p>
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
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
                                    class="inline-flex items-center justify-center p-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors duration-200"
                                    data-modal-open="project-modal"
                                    data-mode="edit"
                                    data-project='@json($project)'
                                    title="Edit Project">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button type="button"
                                    class="inline-flex items-center justify-center p-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-colors duration-200"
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
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No Projects Yet</h3>
            <p class="text-slate-600 dark:text-slate-400 text-center mb-6 max-w-md">
                Get started by creating your first project. Track progress, manage finances, and collaborate with your team.
            </p>
            <button type="button"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg shadow-lg transition-all duration-300"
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
                <h3 class="text-xl font-bold text-slate-900 dark:text-white" id="receipt-modal-title">Receipt</h3>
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

    {{-- Project Modal - EXACTLY LIKE ADD TASK MODAL --}}
    <dialog id="project-modal" class="rounded-2xl p-0 border-0 shadow-2xl w-full max-w-3xl backdrop:bg-black/50">
        <form method="POST" id="project-form" enctype="multipart/form-data"
              x-data="{ 
                  items: [], 
                  newItem: '',
                  addItem() {
                      if (this.newItem.trim()) {
                          this.items.push(this.newItem.trim());
                          this.newItem = '';
                      }
                  },
                  removeItem(index) {
                      this.items.splice(index, 1);
                  }
              }"
              class="bg-white rounded-2xl p-8 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <h3 class="text-xl font-bold text-slate-800 mb-4" id="project-modal-title">➕ Add New Project</h3>

            <input name="name" required placeholder="Project Name" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

            <input name="code" placeholder="Project Code (Optional)" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

            <textarea name="description" rows="3" placeholder="Project Description" style="width: 100%; border-radius: 12px; border: 2px solid #e5e7eb; padding: 14px;"></textarea>

            <div class="grid grid-cols-2 gap-4">
                <select name="project_manager_id" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
                    <option value="">Select Project Manager</option>
                    @foreach($projectManagers as $pm)
                        <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                    @endforeach
                </select>

                <select name="status" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
                    <option value="planning">Planning</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="paused">Paused</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <input type="date" name="start_date" placeholder="Start Date" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

                <input type="date" name="deadline" placeholder="Deadline" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <input type="text" name="total_price" class="price-input" placeholder="₱ Total Price" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

                <input type="text" name="client_paid" class="price-input" placeholder="₱ Downpayment" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

                <input type="text" name="total_expenses" class="price-input" placeholder="₱ Total Expenses" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Downpayment Receipt</label>
                    <input type="file" name="downpayment_receipt" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 8px 14px;">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Full Payment Receipt</label>
                    <input type="file" name="fullpayment_receipt" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 8px 14px;">
                </div>
            </div>

            <hr class="my-6">

            <h4 class="text-lg font-bold text-slate-800 mb-4">📋 Initial Task (Optional)</h4>

            <input name="task_title" placeholder="Task Title" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

            <textarea name="task_description" rows="3" placeholder="Task Description" style="width: 100%; border-radius: 12px; border: 2px solid #e5e7eb; padding: 14px;"></textarea>

            <input type="date" name="task_due_date" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">

            <div class="grid grid-cols-2 gap-4">
                <select name="task_assigned_to_id" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
                    <option value="">Select Team Member</option>
                    @foreach($assignableUsers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>

                <select name="task_priority" style="width: 100%; height: 44px; border-radius: 12px; border: 2px solid #e5e7eb; padding: 0 14px;">
                    <option value="not_priority">Not Priority</option>
                    <option value="priority">Priority</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>

            {{-- ✅ BEAUTIFUL CHECKLIST SECTION --}}
            <div class="relative mt-6 p-6 rounded-2xl bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 border-2 border-indigo-100">
                
                {{-- Header with Icon --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-black">Checklist Items</h4>
                        <p class="text-xs text-gray-600">Break down your task (optional)</p>
                    </div>
                </div>
                
                {{-- Add Item Input --}}
                <div class="flex gap-3 mb-4">
                    <div class="flex-1 relative">
                        <input 
                            type="text" 
                            x-model="newItem"
                            @keydown.enter.prevent="addItem()"
                            placeholder="Type and press Enter to add..." 
                            class="w-full h-12 pl-12 pr-4 border-2 border-white bg-white text-black placeholder-gray-400 rounded-xl focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition shadow-sm">
                        <svg class="w-5 h-5 text-indigo-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <button 
                        type="button"
                        @click="addItem()"
                        class="px-6 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl font-semibold transition shadow-lg hover:shadow-xl flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add
                    </button>
                </div>

                {{-- Items List with Custom Scrollbar --}}
                <div class="space-y-2 max-h-60 overflow-y-auto pr-2 checklist-scroll">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="group flex items-center gap-3 p-3 bg-white rounded-xl border-2 border-transparent hover:border-indigo-200 transition shadow-sm hover:shadow-md">
                            <div class="flex-shrink-0 w-7 h-7 rounded-lg bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center shadow-md">
                                <span class="text-white text-xs font-bold" x-text="index + 1"></span>
                            </div>
                            <span class="flex-1 text-sm text-black font-medium" x-text="item"></span>
                            <button 
                                type="button"
                                @click="removeItem(index)"
                                class="opacity-0 group-hover:opacity-100 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                Remove
                            </button>
                            <input type="hidden" name="checklist_items[]" :value="item">
                        </div>
                    </template>
                </div>

                {{-- Empty State --}}
                <div x-show="items.length === 0" class="text-center py-8">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-black">No items added yet</p>
                    <p class="text-xs text-gray-600 mt-1">Add checklist items to organize your task</p>
                </div>

                {{-- Counter Badge --}}
                <div x-show="items.length > 0" class="mt-4 flex items-center justify-between px-4 py-3 bg-white rounded-xl border-2 border-indigo-100 shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span class="text-sm font-semibold text-black">Total Items</span>
                    </div>
                    <span class="px-3 py-1 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-xs font-bold rounded-full shadow-md" x-text="items.length"></span>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="document.getElementById('project-modal').close()" class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg font-semibold shadow-lg">
                    <i class="fas fa-check mr-2"></i>
                    Save Project
                </button>
            </div>
        </form>
    </dialog>

    {{-- Delete Modal --}}
    <div id="project-delete-modal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="left: 260px;">
        <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-md shadow-2xl">
            <div class="p-6">
                <div class="h-16 w-16 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-3xl text-rose-600 dark:text-rose-400"></i>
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

<script src="//unpkg.com/alpinejs" defer></script>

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

            if (target === 'project-modal') {
                const modal = document.getElementById('project-modal');
                const form = document.getElementById('project-form');
                const methodEl = document.getElementById('form-method');
                const titleEl = document.getElementById('project-modal-title');

                if (!form) {
                    console.error('Form not found!');
                    return;
                }

                if (mode === 'create') {
                    form.action = "{{ route('admin.projects.store') }}";
                    methodEl.value = 'POST';
                    titleEl.textContent = '➕ Add New Project';
                    form.reset();

                } else if (mode === 'edit') {
                    const projectData = this.getAttribute('data-project');
                    
                    if (!projectData) {
                        console.error('No project data found!');
                        return;
                    }

                    try {
                        const project = JSON.parse(projectData);

                        form.action = "{{ url('admin/projects') }}/" + project.id;
                        methodEl.value = 'PUT';
                        titleEl.textContent = '✏️ Edit Project';

                        form.querySelector('[name="name"]').value = project.name || '';
                        form.querySelector('[name="code"]').value = project.code || '';
                        form.querySelector('[name="project_manager_id"]').value = project.project_manager_id || '';
                        form.querySelector('[name="status"]').value = project.status || 'planning';
                        form.querySelector('[name="description"]').value = project.description || '';

                        if (project.start_date) {
                            form.querySelector('[name="start_date"]').value = project.start_date.substring(0, 10);
                        }
                        if (project.deadline) {
                            form.querySelector('[name="deadline"]').value = project.deadline.substring(0, 10);
                        }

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

                modal.showModal();
            }
        });
    });

    // Form submission handler
    const projectForm = document.getElementById('project-form');
    if (projectForm) {
        projectForm.addEventListener('submit', function (e) {
            const methodValue = document.getElementById('form-method').value;

            this.querySelectorAll('input[name="_method"]').forEach(el => {
                if (el.id !== 'form-method') {
                    el.remove();
                }
            });

            if (methodValue === 'PUT') {
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';
                this.appendChild(methodInput);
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
            document.getElementById('project-modal').close();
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