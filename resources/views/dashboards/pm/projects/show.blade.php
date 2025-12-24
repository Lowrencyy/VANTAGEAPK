<x-dashlayout>

@php
    function initials($name) {
        $parts = explode(' ', trim($name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last  = strtoupper(substr($parts[count($parts)-1] ?? '', 0, 1));
        return $first.$last;
    }
@endphp

<style>

.filter-section {
    background: white;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

/* FORCE 3 COLUMNS */
.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr; /* Search wider */
    gap: 16px;
    align-items: center;
}

/* Each input */
.filter-item {
    position: relative;
}

.filter-item input,
.filter-item select {
    width: 100%;
    height: 44px;
    border-radius: 12px;
    border: 2px solid #e5e7eb;
    padding: 0 14px;
    font-size: 14px;
    background: #f9fafb;
    transition: .2s;
}

.filter-item input:focus,
.filter-item select:focus {
    outline: none;
    border-color: #6366f1;
    background: white;
}

/* Search icon */
.filter-item.search input {
    padding-left: 42px;
}

.filter-item .icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: #9ca3af;
}

/* Mobile fallback */
@media (max-width: 768px) {
    .filter-row {
        grid-template-columns: 1fr;
    }
}

    
    :root {
        --gradient-ocean: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-sunset: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --gradient-forest: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --gradient-fire: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --gradient-mint: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
        --gradient-purple: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        border-radius: 20px;
        color: white;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .stat-card-detail {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card-detail::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: var(--card-color);
        opacity: 0.1;
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    .stat-card-detail:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-card-status {
        --card-color: #8b5cf6;
        border-left-color: #8b5cf6;
    }

    .stat-card-price {
        --card-color: #3b82f6;
        border-left-color: #3b82f6;
    }

    .stat-card-paid {
        --card-color: #10b981;
        border-left-color: #10b981;
    }

    .stat-card-remaining {
        --card-color: #f59e0b;
        border-left-color: #f59e0b;
    }

    .task-card-enhanced {
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        overflow: hidden;
    }

    .task-card-enhanced:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        border-color: var(--task-accent);
    }

    .task-header-gradient {
        padding: 1.5rem;
        background: var(--task-gradient);
        color: white;
        border-radius: 18px 18px 0 0;
        position: relative;
    }

    .task-header-gradient::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        right: 0;
        height: 20px;
        background: inherit;
        filter: blur(10px);
        opacity: 0.5;
    }

    .task-pending {
        --task-gradient: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        --task-accent: #fbbf24;
    }

    .task-not_started {
        --task-gradient: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        --task-accent: #94a3b8;
    }

    .task-in_progress {
        --task-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        --task-accent: #3b82f6;
    }

    .task-in_review {
        --task-gradient: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --task-accent: #a855f7;
    }

    .task-completed {
        --task-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --task-accent: #10b981;
    }

    .task-reassigned {
        --task-gradient: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        --task-accent: #6366f1;
    }

    .task-reopened {
        --task-gradient: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        --task-accent: #f97316;
    }

    .action-btn {
        padding: 0.75rem 1.25rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .action-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .btn-warning {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        background: var(--badge-bg);
        color: var(--badge-color);
        border: 2px solid var(--badge-border);
    }

    .filter-section {
        background: white;
        padding: 1.5rem;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
    }

    .filter-input {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.875rem;
    }

    .filter-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.875rem;
        color: white;
        background: var(--avatar-bg);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .progress-bar-container {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 50px;
        overflow: hidden;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        border-radius: 50px;
        transition: width 0.5s ease;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
    }

    .modal-overlay {
        border-radius: 20px;
        padding: 0;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #1e293b;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }

    .reassignment-block, .reopened-block {
        border-radius: 12px;
        padding: 1rem;
        margin: 1rem -1rem;
        border: 2px solid;
    }

    .reassignment-block {
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
        border-color: #818cf8;
    }

    .reopened-block {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        border-color: #fb923c;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .task-card-enhanced {
        animation: slideInUp 0.3s ease;
    }

    .no-results-card {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        border: 2px solid #fbbf24;
    }
</style>

<main class="p-6 flex flex-col gap-6">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-10">
            <div>
                <h3 class="text-3xl font-bold mb-2">{{ $project->name }}</h3>
                <p class="text-white/80 text-sm">Comprehensive Project Overview & Task Management</p>
            </div>

            <div class="flex gap-3">
                <button onclick="teamModal.showModal()"
                        class="action-btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Manage Team
                </button>

                @php
                    $backRoute = match(auth()->user()->role) {
                        'ADMIN' => route('admin.projects.index'),
                        'EXECUTIVES' => route('executive.projects.index'),
                        'PROJECT_MANAGER' => route('pm.projects.index'),
                        default => route('admin.projects.index')
                    };
                @endphp

                <a href="{{ $backRoute }}"
                   class="action-btn bg-white text-purple-600 hover:bg-purple-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
            </div>
        </div>
    </div>

    {{-- ================= STATS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card-detail stat-card-status">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Status</p>
                    <p class="font-bold text-xl text-slate-800">{{ ucfirst($project->status) }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card-detail stat-card-price">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Total Price</p>
                    <p class="font-bold text-xl text-slate-800">₱{{ number_format($project->total_price) }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card-detail stat-card-paid">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Client Paid</p>
                    <p class="font-bold text-xl text-slate-800">₱{{ number_format($project->client_paid) }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card-detail stat-card-remaining">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Remaining</p>
                    <p class="font-bold text-xl text-slate-800">₱{{ number_format($project->remaining_balance) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MAIN TASKS SECTION ================= --}}
    <div>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="section-title">
                <span>📋</span> Project Tasks
            </div>
            <button onclick="addTaskModal.showModal()"
                    class="action-btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Task
            </button>
        </div>

<div class="filter-section">
    <div class="filter-row">

        <!-- Search -->
        <div class="filter-item search">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                id="taskSearch"
                placeholder="Search tasks"
            >
        </div>

        <!-- Status -->
        <div class="filter-item">
            <select id="statusFilter">
                <option value="">Status</option>
                <option value="pending">Pending</option>
                <option value="not_started">Unassigned</option>
                <option value="in_progress">In Progress</option>
                <option value="in_review">In Review</option>
                <option value="completed">Completed</option>
                <option value="reassigned">Reassigned</option>
                <option value="reopened">Reopened</option>
            </select>
        </div>

        <!-- Team -->
        <div class="filter-item">
            <select id="employeeFilter">
                <option value="">Team</option>
                <option value="unassigned">Unassigned</option>
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

    </div>
</div>


        {{-- No Results Message --}}
        <div id="noResults" class="hidden no-results-card mb-6">
            <svg class="w-16 h-16 mx-auto mb-3 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-lg font-semibold text-yellow-800">No tasks found</p>
            <p class="text-sm text-yellow-600">Try adjusting your filters</p>
        </div>

        <div id="taskContainer" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 max-h-[750px] overflow-y-auto pr-2">
            @foreach($project->tasks as $task)
            <div class="task-card-enhanced task-{{ $task->status }}"
                 data-status="{{ $task->status }}"
                 data-title="{{ strtolower($task->title) }}"
                 data-description="{{ strtolower($task->description) }}"
                 data-assigned="{{ $task->assigned_to_id ?? '' }}">

                {{-- Task Header with Gradient --}}
                <div class="task-header-gradient">
                    <div class="flex justify-between items-start mb-3">
                        <h5 class="font-bold text-lg flex-1 pr-2">{{ $task->title }}</h5>
                        <div class="flex gap-2">
                            <button onclick="editTaskModal{{ $task->id }}.showModal()"
                                    class="text-white/90 hover:text-white text-xs underline">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                                @csrf @method('DELETE')
                                <button class="text-white/90 hover:text-white text-xs"
                                        onclick="return confirm('Delete task?')">
                                    ✕
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-white/80 text-xs font-medium px-3 py-1 bg-white/20 rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                        <span class="text-white/80 text-xs">
                            #{{ $task->id }}
                        </span>
                    </div>
                </div>

                {{-- Task Body --}}
                <div class="p-6 space-y-4">
                    {{-- Approve Button --}}
                    @if($task->status === 'in_review')
                        @php
                            $approveRoute = match(auth()->user()->role) {
                                'ADMIN' => 'admin.tasks.approve',
                                'EXECUTIVES' => 'executive.tasks.approve',
                                'PROJECT_MANAGER' => 'pm.tasks.approve',
                                default => 'admin.tasks.approve'
                            };
                        @endphp
                        <form method="POST" action="{{ route($approveRoute, $task) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                    class="action-btn btn-success w-full justify-center text-sm"
                                    onclick="return confirm('Approve and mark this task as completed?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve & Complete
                            </button>
                        </form>
                    @endif

                    {{-- Reopen Button --}}
                    @if($task->status === 'completed')
                        <form method="POST" action="{{ route('admin.tasks.reopen', $task) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                    class="action-btn btn-warning w-full justify-center text-sm"
                                    onclick="return confirm('Reopen this task?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reopen Task
                            </button>
                        </form>
                    @endif

                    {{-- Description --}}
                    <p class="text-sm text-slate-600 line-clamp-3">
                        {{ $task->description }}
                    </p>

                    {{-- Reassignment Info --}}
                    @if($task->previous_owner_id || $task->reassigned_by_id)
                    <div class="reassignment-block">
                        @if($task->previousOwner)
                        <div class="flex items-center gap-3 mb-2">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
                                {{ initials($task->previousOwner->name) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-indigo-600 font-semibold">📤 From</p>
                                <p class="text-sm font-bold text-indigo-700">{{ $task->previousOwner->name }}</p>
                            </div>
                        </div>
                        @endif

                        @if($task->assignedTo)
                        <div class="flex items-center gap-3">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);">
                                {{ initials($task->assignedTo->name) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-indigo-600 font-semibold">📥 To</p>
                                <p class="text-sm font-bold text-indigo-700">{{ $task->assignedTo->name }}</p>
                            </div>
                        </div>
                        @endif

                        @if($task->reassignedBy)
                        <div class="mt-2 pt-2 border-t border-indigo-200">
                            <p class="text-xs text-indigo-600">
                                By <span class="font-semibold">{{ $task->reassignedBy->name }}</span>
                                @if($task->reassigned_at)
                                    • {{ \Carbon\Carbon::parse($task->reassigned_at)->format('M d, h:i A') }}
                                @endif
                            </p>
                        </div>
                        @endif

                        @if($task->reassignment_notes)
                        <div class="mt-2 p-2 bg-white/50 rounded-lg border border-indigo-200">
                            <p class="text-xs text-indigo-700">{{ $task->reassignment_notes }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Reopened Info --}}
                    @if($task->reopened_by_id)
                    <div class="reopened-block">
                        <div class="flex items-center gap-3">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #f97316 0%, #fb923c 100%);">
                                {{ initials($task->reopenedBy->name) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-orange-600 font-semibold">🔄 Reopened By</p>
                                <p class="text-sm font-bold text-orange-700">{{ $task->reopenedBy->name }}</p>
                                @if($task->reopened_at)
                                    <p class="text-xs text-orange-600">{{ \Carbon\Carbon::parse($task->reopened_at)->format('M d, h:i A') }}</p>
                                @endif
                            </div>
                        </div>

                        @if($task->reopen_notes)
                        <div class="mt-2 p-2 bg-white/50 rounded-lg border border-orange-200">
                            <p class="text-xs text-orange-700">{{ $task->reopen_notes }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Regular Assigned To --}}
                    @if($task->assignedTo && !$task->previous_owner_id && !$task->reassigned_by_id)
                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                        <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #64748b 0%, #94a3b8 100%);">
                            {{ initials($task->assignedTo->name) }}
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Assigned to</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $task->assignedTo->name }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Created By --}}
                    @if($task->createdBy)
                    <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg">
                        <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">
                            {{ initials($task->createdBy->name) }}
                        </div>
                        <div>
                            <p class="text-xs text-blue-600">Created by</p>
                            <p class="text-sm font-semibold text-blue-700">{{ $task->createdBy->name }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Approved By --}}
                    @if($task->status === 'completed' && $task->approvedBy)
                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg border-2 border-green-200">
                        <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                            {{ initials($task->approvedBy->name) }}
                        </div>
                        <div>
                            <p class="text-xs text-green-600 font-semibold">✅ Approved by</p>
                            <p class="text-sm font-bold text-green-700">{{ $task->approvedBy->name }}</p>
                            @if($task->approved_at)
                                <p class="text-xs text-green-600">{{ \Carbon\Carbon::parse($task->approved_at)->format('M d, h:i A') }}</p>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Dates --}}
                    <div class="space-y-2 text-xs text-slate-600">
                        <div class="flex items-center gap-2">
                            <span>📝</span>
                            <span>Assigned: {{ $task->created_at ? $task->created_at->format('M d, Y') : '—' }}</span>
                        </div>

                        @if($task->started_at)
                        <div class="flex items-center gap-2">
                            <span>▶️</span>
                            <span>Started: {{ \Carbon\Carbon::parse($task->started_at)->format('M d, Y') }}</span>
                        </div>
                        @endif

                        @if($task->finished_at)
                        <div class="flex items-center gap-2">
                            <span>✅</span>
                            <span>Finished: {{ \Carbon\Carbon::parse($task->finished_at)->format('M d, Y') }}</span>
                        </div>
                        @endif

                        <div class="flex items-center gap-2 font-semibold">
                            <span>⏰</span>
                            <span>Due: {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Not set' }}</span>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-slate-700">Progress</span>
                            <span class="text-xs font-bold text-green-600">{{ $task->progress }}%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" style="width: {{ $task->progress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ================= ADD TASK MODAL ================= --}}
    <dialog id="addTaskModal" class="modal-overlay w-full max-w-3xl">
        <form method="POST" action="{{ route('admin.projects.tasks.store',$project) }}"
              class="modal-content space-y-4">
            @csrf

            <h3 class="text-xl font-bold text-slate-800 mb-4">➕ Add New Task</h3>

            <input name="title" required placeholder="Task Title"
                   class="filter-input w-full">

            <textarea name="description" rows="3"
                      class="filter-input w-full"
                      placeholder="Task Description"></textarea>

            <div>
                <label class="text-sm font-semibold text-slate-700 block mb-2">Due Date</label>
                <input type="date" name="due_date"
                       class="filter-input w-full">
            </div>

            <select name="assigned_to_id" class="filter-input w-full">
                <option value="">Select Team Member</option>
                <option value="unassigned">Unassigned</option>
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>

            <select name="status" class="filter-input w-full">
                <option value="pending">Pending</option>
                <option value="not_started">Not Started</option>
            </select>

            <select name="priority" class="filter-input w-full">
                <option value="not_priority">Not Priority</option>
                <option value="priority">Priority</option>
                <option value="urgent">Urgent</option>
            </select>

            {{-- Checklist --}}
            <div class="border-t pt-4">
                <p class="text-sm font-semibold text-slate-700 mb-3">📋 Checklist (Sub-tasks)</p>

                <div x-data="{ items: [''] }" class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex gap-2">
                            <input type="text"
                                   :name="'checklist_items[' + index + ']'"
                                   x-model="items[index]"
                                   class="filter-input flex-1"
                                   placeholder="Checklist item...">
                            <button type="button"
                                    class="px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg"
                                    @click="items.splice(index, 1)"
                                    x-show="items.length > 1">
                                Remove
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            class="text-sm text-blue-600 hover:text-blue-700 font-semibold"
                            @click="items.push('')">
                        + Add checklist item
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="addTaskModal.close()"
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold text-sm">
                    Cancel
                </button>
                <button class="action-btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Create Task
                </button>
            </div>
        </form>
    </dialog>

    {{-- ================= EDIT TASK MODALS ================= --}}
    @foreach($project->tasks as $task)
    <dialog id="editTaskModal{{ $task->id }}" class="modal-overlay w-full max-w-3xl">
        <form method="POST" action="{{ route('admin.tasks.update',$task) }}"
              class="modal-content space-y-4">
            @csrf @method('PUT')

            <h3 class="text-xl font-bold text-slate-800 mb-4">✏️ Edit Task</h3>

            <input name="title" value="{{ $task->title }}"
                   class="filter-input w-full">

            <textarea name="description" rows="3"
                      class="filter-input w-full">{{ $task->description }}</textarea>

            <div>
                <label class="text-sm font-semibold text-slate-700 block mb-2">Due Date</label>
                <input type="date" name="due_date"
                       value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}"
                       class="filter-input w-full">
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 block mb-2">Reassign To (Optional)</label>
                <select name="assigned_to_id" class="filter-input w-full" onchange="handleReassignment(this, '{{ $task->assigned_to_id }}', {{ $task->id }})">
                    <option value="">Unassigned</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected($task->assigned_to_id==$member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="previous_owner_id" value="{{ $task->assigned_to_id }}">
            </div>

            <div id="reassignmentNotesField{{ $task->id }}" style="display: none;" class="reassignment-block">
                <label class="text-sm font-semibold text-indigo-700 block mb-2">💡 Reason for Reassignment</label>
                <textarea 
                    name="reassignment_notes" 
                    rows="2"
                    class="filter-input w-full"
                    placeholder="Why is this task being reassigned?">{{ $task->reassignment_notes }}</textarea>
                <p class="text-xs text-indigo-600 mt-1">This note will be visible to the new assignee</p>
            </div>

            <select name="status" class="filter-input w-full">
                @foreach(['pending','not_started','in_progress','in_review','completed','reassigned','reopened'] as $s)
                    <option value="{{ $s }}" @selected($task->status==$s)>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>

            <select name="priority" class="filter-input w-full">
                @foreach(['not_priority','priority','urgent'] as $p)
                    <option value="{{ $p }}" @selected($task->priority==$p)>
                        {{ ucfirst(str_replace('_', ' ', $p)) }}
                    </option>
                @endforeach
            </select>

            {{-- Checklist --}}
            <div class="border-t pt-4">
                <p class="text-sm font-semibold text-slate-700 mb-3">📋 Checklist</p>

                @foreach($task->items as $item)
                    <div class="flex items-center gap-3 mb-2">
                        <input 
                            type="checkbox"
                            name="checklist_completed[{{ $item->id }}]"
                            value="1"
                            {{ $item->is_completed ? 'checked' : '' }}
                            class="w-5 h-5 cursor-pointer rounded border-gray-300">

                        <input name="update_checklist[{{ $item->id }}]"
                               value="{{ $item->title }}"
                               class="filter-input flex-1">
                    </div>
                @endforeach

                <div x-data="{ items:[''] }">
                    <template x-for="(item,index) in items" :key="index">
                        <input :name="'new_checklist['+index+']'"
                               class="filter-input w-full mt-2"
                               placeholder="New checklist item">
                    </template>

                    <button type="button" @click="items.push('')"
                            class="text-sm text-blue-600 hover:text-blue-700 font-semibold mt-2">
                        + Add checklist item
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button"
                        onclick="editTaskModal{{ $task->id }}.close()"
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold text-sm">
                    Cancel
                </button>
                <button class="action-btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Task
                </button>
            </div>
        </form>
    </dialog>
    @endforeach

    {{-- ================= TEAM MODAL ================= --}}
    <dialog id="teamModal" class="modal-overlay w-full max-w-md">
        <div class="modal-content space-y-4">
            <h3 class="text-xl font-bold text-slate-800 mb-4">👥 Manage Team Members</h3>

            <div class="space-y-3">
                @foreach($teamMembers as $member)
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #64748b 0%, #94a3b8 100%);">
                            {{ initials($member->name) }}
                        </div>
                        <span class="font-semibold text-slate-700">{{ $member->name }}</span>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.projects.team.remove', [$project, $member]) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 text-sm font-semibold"
                                onclick="return confirm('Remove member?')">
                            Remove
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <form method="POST"
                  action="{{ route('admin.projects.team.add', $project) }}"
                  class="pt-4 space-y-4 border-t">
                @csrf

                <label class="text-sm font-semibold text-slate-700 block">Add Team Member</label>
                <select name="user_id" class="filter-input w-full">
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>

                <div class="flex justify-end gap-3">
                    <button type="button"
                            onclick="teamModal.close()"
                            class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold text-sm">
                        Close
                    </button>
                    <button class="action-btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Member
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- ================= TOAST NOTIFICATION ================= --}}
    <div
        x-data="{
            show: {{ session()->has('success') || session()->has('error') || session()->has('info') ? 'true' : 'false' }},
            message: '{{ session('success') ?? session('error') ?? session('info') }}',
            type: '{{ session('success') ? 'success' : (session('error') ? 'error' : 'info') }}'
        }"
        x-init="if(show){ setTimeout(() => show = false, 4000) }"
        x-show="show"
        x-transition
        class="fixed top-5 right-5 z-50"
    >
        <div
            :class="{
                'bg-gradient-to-r from-green-500 to-green-600': type === 'success',
                'bg-gradient-to-r from-red-500 to-red-600': type === 'error',
                'bg-gradient-to-r from-blue-500 to-blue-600': type === 'info'
            }"
            class="text-white px-6 py-4 rounded-xl shadow-2xl text-sm flex items-center gap-3 min-w-[300px]"
        >
            <span x-show="type === 'success'" class="text-2xl">✅</span>
            <span x-show="type === 'error'" class="text-2xl">❌</span>
            <span x-show="type === 'info'" class="text-2xl">ℹ️</span>
            <span x-text="message" class="font-semibold"></span>
        </div>
    </div>

</main>

<script src="//unpkg.com/alpinejs" defer></script>

<script>
function handleReassignment(selectElement, originalAssignedTo, taskId) {
    const form = selectElement.closest('form');
    const statusSelect = form.querySelector('select[name="status"]');
    const newAssignedTo = selectElement.value;
    const notesField = document.getElementById('reassignmentNotesField' + taskId);
    
    if (originalAssignedTo && originalAssignedTo !== newAssignedTo) {
        statusSelect.value = 'reassigned';
        if (notesField) {
            notesField.style.display = 'block';
        }
    } else {
        if (notesField) {
            notesField.style.display = 'none';
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('taskSearch');
    const statusFilter = document.getElementById('statusFilter');
    const employeeFilter = document.getElementById('employeeFilter');
    const taskCards = document.querySelectorAll('.task-card-enhanced');
    const noResults = document.getElementById('noResults');

    function filterTasks() {
        const searchTerm = (searchInput.value || '').toLowerCase();
        const selectedStatus = statusFilter.value;
        const selectedEmployee = employeeFilter.value;

        let visibleCount = 0;

        taskCards.forEach(card => {
            const title = card.dataset.title || '';
            const description = card.dataset.description || '';
            const status = card.dataset.status || '';
            const assigned = card.dataset.assigned || '';

            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);

            const matchesStatus =
                selectedStatus === ''
                    ? status !== 'completed'
                    : status === selectedStatus;

            const matchesEmployee =
                selectedEmployee === ''
                    ? true
                    : selectedEmployee === 'unassigned'
                        ? assigned === ''
                        : assigned === selectedEmployee;

            const shouldShow = matchesSearch && matchesStatus && matchesEmployee;

            if (shouldShow) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', filterTasks);
    statusFilter.addEventListener('change', filterTasks);
    employeeFilter.addEventListener('change', filterTasks);

    filterTasks();
});
</script>

</x-dashlayout>