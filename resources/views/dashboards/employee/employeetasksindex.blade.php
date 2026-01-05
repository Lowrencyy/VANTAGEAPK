<x-dashlayout>
@php
    // Get all tasks (not just paginated) for search functionality
    $allTasks = \App\Models\Task::where('assigned_to_id', auth()->id())
                    ->with(['project', 'createdBy', 'items'])
                    ->latest()
                    ->get();

    // Sort: Urgent first, then by status (pending, in_progress, completed)
    $allTasks = $allTasks->sortBy(function($task) {
        $priorityOrder = ['urgent' => 0, 'high' => 1, 'medium' => 2, 'low' => 3];
        $priority = isset($task->priority) ? $task->priority : 'medium';
        return $priorityOrder[$priority] ?? 2; // Default to medium (2)
    })->values();
    
    $totalTasks = $allTasks->count();
    $pendingTasks = $allTasks->where('status', 'pending')->count();
    $inProgressTasks = $allTasks->where('status', 'in_progress')->count();
    $inReviewTasks = $allTasks->where('status', 'in_review')->count();
    $completedTasks = $allTasks->where('status', 'completed')->count();
@endphp

<!-- Add FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --color-ocean-blue: #0891b2;
        --color-sunset-orange: #f97316;
        --color-forest-green: #16a34a;
        --color-rose-red: #e11d48;
        --color-lavender: #a855f7;
        --color-slate-gray: #475569;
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

    .stat-card-pending {
        --bg-from: #f59e0b;
        --bg-to: #f97316;
    }

    .stat-card-progress {
        --bg-from: #3b82f6;
        --bg-to: #2563eb;
    }

    .stat-card-review {
        --bg-from: #a855f7;
        --bg-to: #9333ea;
    }

    .stat-card-completed {
        --bg-from: #10b981;
        --bg-to: #059669;
    }

    .task-card {
        background: white;
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .task-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--accent-color);
    }

    .task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        border-color: var(--accent-color);
    }

    .task-card-pending {
        --accent-color: #f59e0b;
    }

    .task-card-in_progress {
        --accent-color: #3b82f6;
    }

    .task-card-in_review {
        --accent-color: #a855f7;
    }

    .task-card-completed {
        --accent-color: #10b981;
    }

    .priority-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .priority-low {
        background: #dbeafe;
        color: #1e40af;
    }

    .priority-medium {
        background: #fef3c7;
        color: #92400e;
    }

    .priority-high {
        background: #fed7aa;
        color: #9a3412;
    }

    .priority-urgent {
        background: #fecaca;
        color: #991b1b;
        animation: urgent-blink 1.4s infinite;
    }

    @keyframes urgent-blink {
        0%, 100% {
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        }
        50% {
            opacity: 0.7;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0);
        }
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.9rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-in_progress {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-in_review {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }

    .checklist-progress {
        height: 8px;
        background: #e5e7eb;
        border-radius: 999px;
        overflow: hidden;
    }

    .checklist-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #059669);
        border-radius: 999px;
        transition: width 0.5s ease;
    }

    .section-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 1.5rem;
        border-radius: 16px;
        color: white;
        margin-bottom: 1.5rem;
    }

    /* Search Bar */
    .search-bar {
        position: relative;
    }

  .search-bar input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    font-size: 0.875rem;
    transition: all 0.3s;
    background: white;         /* ← White background */
    color: #1e293b;           /* ← DARK TEXT (makikita mo na!) */
}
    .search-bar input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .search-bar i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    /* Filter Tabs */
    .filter-tab {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s;
        cursor: pointer;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
    }

    .filter-tab:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .filter-tab.active {
        background: white;
        color: #667eea;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Hide/Show animations */
    .task-card.hidden {
        display: none;
    }

    .task-card.fade-in {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .task-card {
            margin-bottom: 1rem;
        }
        
        .filter-tab {
            font-size: 0.75rem;
            padding: 0.4rem 0.75rem;
        }
    }
</style>

<main class="p-6 flex flex-col gap-6">

    <!-- Top Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="stat-card stat-card-total flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Total</span>
                <span class="text-3xl font-bold text-white" id="stat-total">{{ $totalTasks }}</span>
            </div>
        </div>

        <div class="stat-card stat-card-pending flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="fas fa-clock"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Pending</span>
                <span class="text-3xl font-bold text-white" id="stat-pending">{{ $pendingTasks }}</span>
            </div>
        </div>

        <div class="stat-card stat-card-progress flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">In Progress</span>
                <span class="text-3xl font-bold text-white" id="stat-progress">{{ $inProgressTasks }}</span>
            </div>
        </div>

        <div class="stat-card stat-card-review flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="fas fa-eye"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">In Review</span>
                <span class="text-3xl font-bold text-white" id="stat-review">{{ $inReviewTasks }}</span>
            </div>
        </div>

        <div class="stat-card stat-card-completed flex items-center gap-4 p-6 rounded-2xl shadow-lg">
            <div class="h-16 w-16 rounded-full flex items-center justify-center bg-white/20 text-white text-3xl relative z-10">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="flex flex-col relative z-10">
                <span class="text-sm text-white font-medium">Completed</span>
                <span class="text-3xl font-bold text-white" id="stat-completed">{{ $completedTasks }}</span>
            </div>
        </div>
    </div>

    <!-- Tasks Section Header -->
    <div class="section-header shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h4 class="text-2xl font-bold text-white mb-1">
                    My Tasks
                </h4>
                <p class="text-white/80 text-sm">
                    All tasks assigned to you
                </p>
            </div>
            
            <!-- Filter Tabs -->
            <div class="flex flex-wrap gap-2">
                <button class="filter-tab active" data-status="all">
                    All
                </button>
                <button class="filter-tab" data-status="pending">
                    Pending
                </button>
                <button class="filter-tab" data-status="in_progress">
                    In Progress
                </button>
                <button class="filter-tab" data-status="in_review">
                    In Review
                </button>
                <button class="filter-tab" data-status="completed">
                    Completed
                </button>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="taskSearch" placeholder="Search tasks by name, project, or description... (searches all tasks)">
        </div>
    </div>

    <!-- Tasks Grid -->
    <div id="tasksContainer">
        @if($allTasks->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="taskGrid">
                @foreach($allTasks as $task)
                    @php
                        $status = $task->status ?? 'pending';
                        $priority = $task->priority ?? 'medium';
                        
                        $statusLabel = match($status) {
                            'in_progress' => 'In Progress',
                            'in_review' => 'In Review',
                            'pending' => 'Pending',
                            'completed' => 'Completed',
                            default => ucfirst($status),
                        };

                        $priorityLabel = match($priority) {
                            'low' => 'Low',
                            'medium' => 'Medium',
                            'high' => 'High',
                            'urgent' => 'Urgent',
                            default => ucfirst($priority),
                        };

                        // Calculate checklist progress
                        $totalItems = $task->items->count();
                        $completedItems = $task->items->where('is_completed', true)->count();
                        $checklistProgress = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
                    @endphp
                    
                    <a href="{{ route('employee.tasks.show', $task) }}" 
                       class="task-card task-card-{{ $status }} shadow-md {{ $status === 'completed' ? 'hidden' : '' }}"
                       data-status="{{ $status }}"
                       data-priority="{{ $priority ?? 'medium' }}"
                       data-title="{{ strtolower($task->title) }}"
                       data-project="{{ strtolower($task->project->name ?? '') }}"
                       data-description="{{ strtolower($task->description ?? '') }}">
                        <div class="p-6">
                            <!-- Task Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="status-badge status-{{ $status }}">
                                            <span class="w-2 h-2 rounded-full bg-current"></span>
                                            {{ $statusLabel }}
                                        </span>
                                        <span class="priority-badge priority-{{ $priority }}">
                                            <i class="fas fa-flag"></i>
                                            {{ $priorityLabel }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-800 mb-2">
                                        {{ $task->title }}
                                    </h3>
                                    @if($task->description)
                                        <p class="text-sm text-slate-600 line-clamp-2 mb-3">
                                            {{ $task->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Project Info -->
                            <div class="bg-slate-50 rounded-lg p-3 mb-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-folder text-indigo-600"></i>
                                    <span class="text-xs font-semibold text-slate-600">Project:</span>
                                </div>
                                <p class="text-sm font-bold text-slate-800">
                                    {{ $task->project->name ?? 'N/A' }}
                                </p>
                            </div>

                            <!-- Checklist Progress -->
                            @if($totalItems > 0)
                                <div class="mb-4">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs font-semibold text-slate-600 flex items-center gap-1">
                                            <i class="fas fa-check-square text-emerald-600"></i>
                                            Checklist Progress
                                        </span>
                                        <span class="text-xs font-bold text-emerald-600">
                                            {{ $completedItems }}/{{ $totalItems }} ({{ $checklistProgress }}%)
                                        </span>
                                    </div>
                                    <div class="checklist-progress">
                                        <div class="checklist-progress-fill" style="width: {{ $checklistProgress }}%"></div>
                                    </div>
                                </div>
                            @endif

                            <!-- Task Details -->
                            <div class="space-y-2 mb-4 pb-4 border-b border-slate-200">
                                @if($task->due_date)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="fas fa-calendar text-slate-400 w-4"></i>
                                        <span class="text-slate-600">Due:</span>
                                        <span class="font-semibold text-slate-800">
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        </span>
                                    </div>
                                @endif

                                @if($task->createdBy)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="fas fa-user text-slate-400 w-4"></i>
                                        <span class="text-slate-600">Created by:</span>
                                        <span class="font-semibold text-slate-800">
                                            {{ $task->createdBy->name }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- View Button -->
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500">
                                    Click to view details
                                </span>
                                <i class="fas fa-arrow-right text-indigo-600"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- No Results Message -->
            <div id="noResults" class="hidden bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-12 text-center">
                <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-5xl text-indigo-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">No Tasks Found</h3>
                <p class="text-slate-600 mb-4">
                    Try adjusting your search or filter.
                </p>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-12 text-center">
                <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-inbox text-5xl text-indigo-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">No Tasks Yet</h3>
                <p class="text-slate-600 mb-4">
                    You don't have any tasks assigned at the moment.
                </p>
            </div>
        @endif
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('taskSearch');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const taskCards = document.querySelectorAll('.task-card');
    const taskGrid = document.getElementById('taskGrid');
    const noResults = document.getElementById('noResults');
    
    let currentFilter = 'all';
    let currentSearch = '';

    // Filter by status
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Update active tab
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            currentFilter = this.dataset.status;
            applyFilters();
        });
    });

    // Search functionality - GLOBAL SEARCH (searches ALL tasks)
    searchInput.addEventListener('input', function() {
        currentSearch = this.value.toLowerCase();
        applyFilters();
    });

    // Apply both filter and search
    function applyFilters() {
        let visibleCount = 0;
        let statusCounts = {
            total: 0,
            pending: 0,
            in_progress: 0,
            in_review: 0,
            completed: 0
        };

        taskCards.forEach(card => {
            const status = card.dataset.status;
            const priority = card.dataset.priority;
            const title = card.dataset.title;
            const project = card.dataset.project;
            const description = card.dataset.description;
            
            // Check search match FIRST (global search)
            const searchMatch = currentSearch === '' || 
                                title.includes(currentSearch) || 
                                project.includes(currentSearch) || 
                                description.includes(currentSearch);
            
            // If searching, show ALL matching tasks regardless of filter
            let shouldShow = false;
            
            if (currentSearch !== '') {
                // SEARCH MODE: Show any task that matches search
                shouldShow = searchMatch;
            } else {
                // FILTER MODE: Apply status filter
                if (currentFilter === 'all') {
                    shouldShow = status !== 'completed'; // Hide completed by default in 'all'
                } else {
                    shouldShow = status === currentFilter;
                }
            }
            
            // Show/hide card
            if (shouldShow) {
                card.classList.remove('hidden');
                card.classList.add('fade-in');
                visibleCount++;
                
                // Update counts
                statusCounts.total++;
                if (status === 'pending') statusCounts.pending++;
                if (status === 'in_progress') statusCounts.in_progress++;
                if (status === 'in_review') statusCounts.in_review++;
                if (status === 'completed') statusCounts.completed++;
            } else {
                card.classList.add('hidden');
                card.classList.remove('fade-in');
            }
        });

        // Update stats
        document.getElementById('stat-total').textContent = statusCounts.total;
        document.getElementById('stat-pending').textContent = statusCounts.pending;
        document.getElementById('stat-progress').textContent = statusCounts.in_progress;
        document.getElementById('stat-review').textContent = statusCounts.in_review;
        document.getElementById('stat-completed').textContent = statusCounts.completed;

        // Show/hide no results message
        if (visibleCount === 0) {
            taskGrid.classList.add('hidden');
            noResults.classList.remove('hidden');
        } else {
            taskGrid.classList.remove('hidden');
            noResults.classList.add('hidden');
        }
    }

    // Initial filter (hide completed by default)
    applyFilters();
    
    console.log('✅ Task filters and GLOBAL search initialized');
});
</script>

</x-dashlayout>