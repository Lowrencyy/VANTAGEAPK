<x-dashlayout>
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
        --color-sla
        te-light: #f8fafc;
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

    .project-card-ongoing {
        --accent-color: var(--color-sunset-orange);
    }

    .project-card-completed {
        --accent-color: var(--color-forest-green);
    }

    .project-card-paused {
        --accent-color: var(--color-rose-red);
    }

    .project-card-canceled {
        --accent-color: var(--color-slate-gray);
    }

    .project-header {
        background: linear-gradient(135deg, var(--header-from), var(--header-to));
        padding: 1.5rem;
        border-radius: 14px 14px 0 0;
        color: white;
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

    .status-ongoing {
        background: var(--color-sunset-light);
        color: var(--color-sunset-orange);
    }

    .status-completed {
        background: var(--color-forest-light);
        color: var(--color-forest-green);
    }

    .status-paused {
        background: var(--color-rose-light);
        color: var(--color-rose-red);
    }

    .status-canceled {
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
                <span class="text-sm text-white font-medium">Ongoing</span>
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
                <span class="text-sm text-white font-medium">Paused</span>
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
                    My Projects
                </h4>
                <p class="text-white/80 text-sm">
                    Projects assigned to you as Project Manager, with status and key dates.
                </p>
            </div>
        </div>
    </div>

    <!-- Flash message -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Projects Cards Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                @php
                    $status = $project->status;
                    $statusClass = match($status) {
                        'ongoing'   => 'project-card-ongoing status-ongoing',
                        'completed' => 'project-card-completed status-completed',
                        'paused'    => 'project-card-paused status-paused',
                        'canceled'  => 'project-card-canceled status-canceled',
                        default     => 'project-card-ongoing status-ongoing',
                    };
                @endphp
                
                <div class="project-card {{ 'project-card-' . $status }} shadow-md">
                    <!-- Project Header -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs font-semibold text-black-600 text-black">#{{ $project->id }}</span>
                                    <span class="status-badge {{ 'status-' . $status }}">
                                        <span class="w-2 h-2 rounded-full bg-current"></span>
                                        {{ ucfirst($status) }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-500 mb-1 text-black">
                                    {{ $project->name }}
                                </h3>
                                @if($project->code)
                                    <p class="text-xs text-slate-500 font-mono bg-slate-100 inline-block px-2 py-1 rounded text-black">
                                        {{ $project->code }}
                                    </p>
                                @endif

                                <div class="flex items-center gap-2 text-xs text-slate-500 mt-2">
    <i class="mgc_user_3_line text-slate-400"></i>
    <span class="font-semibold text-slate-600">Assigned to:</span>
   <div class="font-semibold text-slate-600 Capitalize"> {{ $project->projectManager->name ?? '—' }}</div>
</div>


                                @php
    $p = $project->progress;

    $scaleClass =
        $p < 30 ? 'scale-low' :
        ($p < 70 ? 'scale-mid' : 'scale-high');
@endphp

{{-- Project Progress Scale --}}
<div class="mt-4">
    <div class="flex justify-between items-center mb-1">
        <span class="text-xs font-semibold text-slate-700">Progress</span>
        <span class="text-xs font-bold text-slate-700">{{ $p }}%</span>
    </div>

    <div class="project-scale">
        <div
            class="project-scale-fill {{ $scaleClass }}"
            style="width: {{ $p }}%"
        ></div>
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
                        <a href="{{ route('pm.projects.show', $project) }}" class="action-button w-full justify-center">
                            <i class="mgc_eye_line"></i>
                            View & Manage Tasks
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
                No projects have been assigned to you yet. Check back later!
            </p>
        </div>
    @endif

</main>
</x-dashlayout>