<x-dashlayout>
<main class="p-6 flex flex-col gap-6">

    <!-- Top Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-primary/10 text-primary text-2xl">
                <i class="mgc_folder_2_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">My Projects (Total)</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                    {{ $totalProjects }}
                </span>
            </div>
        </div>

        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-warning/10 text-warning text-2xl">
                <i class="mgc_time_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Ongoing</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                    {{ $ongoingCount }}
                </span>
            </div>
        </div>

        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-success/10 text-success text-2xl">
                <i class="mgc_check_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Completed</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                    {{ $completedCount }}
                </span>
            </div>
        </div>

        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-danger/10 text-danger text-2xl">
                <i class="mgc_close_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Paused</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                    {{ $pausedCount }}
                </span>
            </div>
        </div>

        <div class="card flex items-center gap-4 p-4">
            <div class="h-14 w-14 rounded-full flex items-center justify-center bg-slate-800/10 text-slate-800 text-2xl">
                <i class="mgc_forbid_line"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xs text-slate-500">Canceled</span>
                <span class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                    {{ $canceledCount }}
                </span>
            </div>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="card p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h4 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                    My Projects
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Projects assigned to you as Project Manager, with status and key dates.
                </p>
            </div>
            {{-- Wala talagang Add Project button for PM --}}
        </div>

        <!-- Flash message -->
        @if(session('success'))
            <div class="alert alert-success text-xs mb-4">{{ session('success') }}</div>
        @endif

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="table min-w-full text-xs md:text-sm">
                <thead>
                    <tr class="border-b">
                        <th>ID</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Start</th>
                        <th>Due</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        @php
                            $status = $project->status;

                            $statusClasses = match($status) {
                                'ongoing'   => 'bg-warning/10 text-warning',
                                'completed' => 'bg-success/10 text-success',
                                'paused'    => 'bg-danger/10 text-danger',
                                'canceled'  => 'bg-slate-700/10 text-slate-700',
                                default     => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="border-b">
                            <td>#{{ $project->id }}</td>

                            <td class="max-w-xs">
                                <div class="font-medium text-slate-800 dark:text-slate-100">
                                    {{ $project->name }}
                                </div>
                                @if($project->code)
                                    <div class="text-[11px] text-slate-500">
                                        Code: {{ $project->code }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClasses }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td>{{ $project->start_date ?? '—' }}</td>
                            <td>{{ $project->deadline ?? '—' }}</td>

                            <td class="text-center">
                                <a href="{{ route('pm.projects.show', $project) }}"
                                   class="inline-flex items-center justify-center px-3 py-1 rounded-full border text-xs">
                                    View & Tasks
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-xs text-slate-500">
                                No projects assigned to you yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    </div>

</main>
</x-dashlayout>
