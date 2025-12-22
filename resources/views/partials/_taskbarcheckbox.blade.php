@php
    $status = $selectedTask?->status;
    // Checkboxes are editable ONLY when status is in_progress, reassigned, OR reopened
    $isLocked = ! $selectedTask || ! in_array($status, ['in_progress', 'reassigned', 'reopened']);
    
    // Filter out completed and in_review tasks
    $displayableTasks = $activeTasks->filter(fn($task) => !in_array($task->status, ['completed', 'in_review']));
    
    // Group tasks by priority - urgent always first, priority second, everything else last
    $urgentTasks = $displayableTasks->filter(fn($task) => $task->priority === 'urgent');
    $priorityTasks = $displayableTasks->filter(fn($task) => $task->priority === 'priority');
    $otherTasks = $displayableTasks->filter(fn($task) => !in_array($task->priority, ['urgent', 'priority']));
    
    // Dynamic header message based on task priorities
    $headerMessage = '';
    $headerIcon = '';
    if($urgentTasks->isNotEmpty()) {
        $headerMessage = 'Urgent tasks need attention!';
        $headerIcon = '🔥';
    } elseif($priorityTasks->isNotEmpty()) {
        $headerMessage = 'Priority tasks waiting';
        $headerIcon = '⚡';
    } elseif($otherTasks->isNotEmpty()) {
        $headerMessage = 'All caught up!';
        $headerIcon = '✨';
    } else {
        $headerMessage = 'No active tasks today!';
        $headerIcon = '🎉';
    }
@endphp

<!-- Audio for task completion -->
<audio id="task-complete-sound" preload="auto">
    <source src="https://cdn.pixabay.com/download/audio/2021/08/04/audio_0625c1539c.mp3" type="audio/mpeg">
</audio>

<style>
/* Custom Scrollbar */
#employee-task-list::-webkit-scrollbar {
    width: 6px;
}

#employee-task-list::-webkit-scrollbar-track {
    background: transparent;
}

#employee-task-list::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #3b82f6, #8b5cf6);
    border-radius: 10px;
}

#employee-task-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #2563eb, #7c3aed);
}

/* Glass Morphism Effect */
.glass-card {
    background: rgba(255, 255, 255, 0.9) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    border: 1px solid rgba(255, 255, 255, 0.5) !important;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15) !important;
}

.dark .glass-card {
    background: rgba(15, 23, 42, 0.9) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
}

/* Task Card Animations */
.task-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.task-card:hover {
    transform: translateX(4px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2) !important;
}



/* Pulse animation for urgent tasks */
@keyframes pulse-urgent {
    0%, 100% { 
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
    }
    50% { 
        opacity: 0.9;
        box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
    }
}

.urgent-pulse {
    animation: pulse-urgent 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Deadline Timer Styles */
.deadline-timer {
    font-variant-numeric: tabular-nums;
}

/* Card container with fixed height to match left cards */
.task-card-container {
    height: 100% !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
</style>

<div class="2xl:col-span-1 col-span-1" x-data="taskManager()">
    <div class="card glass-card task-card-container">
        <!-- Confetti Canvas - Inside Card -->
        <canvas id="confetti-canvas" style="position: absolute; inset: 0; pointer-events: none; z-index: 100; display: none; border-radius: 0.75rem;"></canvas>
        
        <!-- Animated Background Gradient -->
        <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(219, 234, 254, 0.5), rgba(243, 232, 255, 0.5), rgba(252, 231, 243, 0.5)); opacity: 0.5; pointer-events: none;"></div>
        
        <!-- Content Wrapper -->
        <div style="position: relative; z-index: 10; height: 100%; display: flex; flex-direction: column;">
            
            <!-- Header - Fixed -->
            <div style="flex-shrink: 0; padding: 1.5rem; border-bottom: 1px solid rgba(229, 231, 235, 0.5);">
                <div style="display: flex; justify-content: space-between; align-items: start; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <h4 style="font-size: 1.125rem; font-weight: 700; background: linear-gradient(to right, #2563eb, #9333ea); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                My Tasks Today
                            </h4>
                            @if($displayableTasks->isNotEmpty())
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white;">
                                    {{ $displayableTasks->count() }}
                                </span>
                            @endif
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="font-size: 1.25rem;">{{ $headerIcon }}</span>
                            <p style="font-size: 0.75rem; font-weight: 500; color: #475569;">
                                {{ $headerMessage }}
                            </p>
                        </div>
                    </div>

                    <!-- Quick Stats & Actions -->
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        @if($selectedTask)
                            <div style="position: relative; width: 3rem; height: 3rem;" title="{{ $summary['percent'] }}% Complete">
                                <svg style="width: 3rem; height: 3rem; transform: rotate(-90deg);">
                                    <circle cx="24" cy="24" r="20" stroke="#e5e7eb" stroke-width="3" fill="none" />
                                    <circle cx="24" cy="24" r="20" stroke="#3b82f6" stroke-width="3" fill="none" 
                                            stroke-dasharray="{{ 2 * 3.14159 * 20 }}" 
                                            stroke-dashoffset="{{ 2 * 3.14159 * 20 * (1 - $summary['percent'] / 100) }}"
                                            stroke-linecap="round"
                                            style="transition: stroke-dashoffset 0.35s;" />
                                </svg>
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">{{ $summary['percent'] }}%</span>
                                </div>
                            </div>
                        @endif

                        @if($selectedTask)
                            <div>
                                <button style="padding: 0.5rem; border-radius: 0.5rem; transition: background-color 0.2s; color: #6b7280; background: transparent; border: none; cursor: pointer;"
                                        onmouseover="this.style.backgroundColor='#f3f4f6'"
                                        onmouseout="this.style.backgroundColor='transparent'"
                                        data-fc-type="dropdown"
                                        data-fc-placement="left-start"
                                        type="button">
                                    <i class="mgc_more_1_fill" style="font-size: 1.25rem;"></i>
                                </button>

                                <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0" style="width: 12rem; z-index: 50; margin-top: 0.5rem; transition: margin 0.3s, opacity 0.3s; background: white; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 0.5rem;">
                                    @if($selectedTask->status === 'pending' || $selectedTask->status === 'reassigned' || $selectedTask->status === 'reopened')
                                        <form method="POST" action="{{ route('employee.tasks.accept', $selectedTask) }}">
                                            @csrf
                                            <button type="submit" style="width: 100%; text-align: left; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; border-radius: 0.5rem; font-size: 0.875rem; transition: background-color 0.2s; background: transparent; color: #1f2937; border: none; cursor: pointer;"
                                                    onmouseover="this.style.backgroundColor='#eff6ff'"
                                                    onmouseout="this.style.backgroundColor='transparent'">
                                                <i class="mgc_check_circle_line" style="color: #3b82f6;"></i> 
                                                @if($selectedTask->status === 'reopened')
                                                    Accept Reopened Task
                                                @elseif($selectedTask->status === 'reassigned')
                                                    Accept Reassigned Task
                                                @else
                                                    Accept Task
                                                @endif
                                            </button>
                                        </form>
                                    @elseif($selectedTask->status === 'in_progress')
                                        <form method="POST" action="{{ route('employee.tasks.finish', $selectedTask) }}" onsubmit="playCompletionSound(); triggerConfetti();">
                                            @csrf
                                            <button type="submit" style="width: 100%; text-align: left; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; border-radius: 0.5rem; font-size: 0.875rem; transition: background-color 0.2s; background: transparent; color: #1f2937; border: none; cursor: pointer;"
                                                    onmouseover="this.style.backgroundColor='#ecfdf5'"
                                                    onmouseout="this.style.backgroundColor='transparent'">
                                                <i class="mgc_checkbox_circle_line" style="color: #10b981;"></i> Finish Task
                                            </button>
                                        </form>
                                    @elseif($selectedTask->status === 'in_review')
                                        <div style="padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #64748b; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="mgc_time_line" style="color: #f59e0b;"></i> Waiting for review…
                                        </div>
                                    @elseif($selectedTask->status === 'completed')
                                        <div style="padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #10b981; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="mgc_check_circle_fill"></i> Task Completed
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($selectedTask)
                    <div style="margin-bottom: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.75rem; color: #64748b;">
                                {{ $summary['completed_items'] }} of {{ $summary['total_items'] }} completed
                            </span>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">
                                {{ $summary['percent'] }}%
                            </span>
                        </div>
                        <div style="width: 100%; height: 0.75rem; background: #e5e7eb; border-radius: 9999px; overflow: hidden; box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);">
                            <div style="height: 0.75rem; background: linear-gradient(to right, #3b82f6, #8b5cf6); border-radius: 9999px; transition: width 0.5s ease-out; width: {{ $summary['percent'] }}%;"></div>
                        </div>
                    </div>

                    @if($selectedTask->deadline)
                        <div style="margin-bottom: 0.75rem; padding: 0.75rem; border-radius: 0.5rem; background: linear-gradient(to right, #fef3c7, #fed7aa); border: 1px solid rgba(251, 191, 36, 0.3);">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="mgc_alarm_2_line" style="color: #d97706;"></i>
                                    <span style="font-size: 0.75rem; font-weight: 500; color: #92400e;">Deadline</span>
                                </div>
                                <div class="deadline-timer" style="font-size: 0.875rem; font-weight: 700; color: #78350f;" 
                                     x-data="countdownTimer('{{ $selectedTask->deadline }}')"
                                     x-text="timeRemaining">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div style="padding: 0.75rem; border-radius: 0.5rem; background: linear-gradient(to right, #dbeafe, #e9d5ff); font-size: 0.75rem; text-align: center; font-weight: 500;">
                        @if($selectedTask->status === 'pending')
                            <span style="color: #92400e;">⚠️ Please accept the task first to start working</span>
                        @elseif($selectedTask->status === 'reassigned' && isset($selectedTask->previousOwner))
                            <span style="color: #6b21a8;">🔄 Reassigned from <strong>{{ $selectedTask->previousOwner->name }}</strong></span>
                        @elseif($selectedTask->status === 'reopened' && isset($selectedTask->reopenedBy))
                            <span style="color: #c2410c;">🔓 Reopened by <strong>{{ $selectedTask->reopenedBy->name }}</strong> - Please complete remaining work</span>
                        @else
                            <span style="color: #1e40af;">🚀 {{ $summary['task_count'] }} tasks today. Stay focused!</span>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Quick Filters - Fixed -->
            @if(!$selectedTask || !request('task_id'))
                <div style="flex-shrink: 0; padding: 0.5rem 1rem; border-bottom: 1px solid rgba(229, 231, 235, 0.5);">
                    <div style="display: flex; gap: 0.25rem; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
                        <style>
                            #status-filters::-webkit-scrollbar {
                                display: none;
                            }
                        </style>
                        <div id="status-filters" style="display: flex; gap: 0.25rem; min-width: max-content;">
                            <button @click="filter = 'all'" 
                                    :style="filter === 'all' ? 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;' : 'background: #f1f5f9; color: #334155;'"
                                    style="padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.5625rem; font-weight: 600; white-space: nowrap; transition: all 0.2s; border: none; cursor: pointer; line-height: 1;">
                                <i class="mgc_list_check_line" style="margin-right: 0.125rem; font-size: 0.5625rem;"></i> All
                            </button>
                            <button @click="filter = 'pending'" 
                                    :style="filter === 'pending' ? 'background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); color: white;' : 'background: #fef3c7; color: #92400e;'"
                                    style="padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.5625rem; font-weight: 600; white-space: nowrap; transition: all 0.2s; border: none; cursor: pointer; line-height: 1;">
                                <i class="mgc_time_line" style="margin-right: 0.125rem; font-size: 0.5625rem;"></i> Pending
                            </button>
                            <button @click="filter = 'in_progress'" 
                                    :style="filter === 'in_progress' ? 'background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;' : 'background: #dbeafe; color: #1e40af;'"
                                    style="padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.5625rem; font-weight: 600; white-space: nowrap; transition: all 0.2s; border: none; cursor: pointer; line-height: 1;">
                                <i class="mgc_play_circle_line" style="margin-right: 0.125rem; font-size: 0.5625rem;"></i> In Progress
                            </button>
                            <button @click="filter = 'reassigned'" 
                                    :style="filter === 'reassigned' ? 'background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;' : 'background: #e9d5ff; color: #6b21a8;'"
                                    style="padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.5625rem; font-weight: 600; white-space: nowrap; transition: all 0.2s; border: none; cursor: pointer; line-height: 1;">
                                <i class="mgc_refresh_2_line" style="margin-right: 0.125rem; font-size: 0.5625rem;"></i> Reassigned
                            </button>
                            <button @click="filter = 'reopened'" 
                                    :style="filter === 'reopened' ? 'background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: white;' : 'background: #fed7aa; color: #c2410c;'"
                                    style="padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.5625rem; font-weight: 600; white-space: nowrap; transition: all 0.2s; border: none; cursor: pointer; line-height: 1;">
                                <i class="mgc_arrow_turn_backward_line" style="margin-right: 0.125rem; font-size: 0.5625rem;"></i> Reopened
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Scrollable Task List - Shows 3 tasks, then scroll -->
            <div id="employee-task-list" style="flex: 1; min-height: 0; padding: 1rem; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; max-height: 280px;">

                @if($selectedTask && request('task_id'))
                    <div style="margin-bottom: 1rem;">
                        <a href="{{ route('dashboard') }}" 
                           style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 0.5rem; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; font-size: 0.875rem; font-weight: 500; transition: all 0.3s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); text-decoration: none;"
                           onmouseover="this.style.background='linear-gradient(135deg, #2563eb, #7c3aed)'; this.style.boxShadow='0 10px 15px -3px rgba(0, 0, 0, 0.1)'"
                           onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #8b5cf6)'; this.style.boxShadow='0 4px 6px -1px rgba(0, 0, 0, 0.1)'">
                            <i class="mgc_arrow_left_line"></i>
                            Back to task list
                        </a>
                    </div>

                    @if($selectedTask->items->count())
                        @if($selectedTask->status === 'pending' || $selectedTask->status === 'reassigned' || $selectedTask->status === 'reopened')
                            <div style="text-align: center; padding: 3rem 0;">
                                <div style="display: inline-flex; align-items: center; justify-content: center; width: 5rem; height: 5rem; border-radius: 9999px; background: linear-gradient(135deg, 
                                    @if($selectedTask->status === 'reopened') #fed7aa, #fdba74
                                    @elseif($selectedTask->status === 'reassigned') #c7d2fe, #a5b4fc
                                    @else #fef3c7, #fed7aa
                                    @endif); margin-bottom: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                                    <i class="mgc_lock_line" style="font-size: 2.5rem; color: 
                                        @if($selectedTask->status === 'reopened') #ea580c
                                        @elseif($selectedTask->status === 'reassigned') #4f46e5
                                        @else #d97706
                                        @endif;"></i>
                                </div>
                                <p style="font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                                    @if($selectedTask->status === 'reopened')
                                        Task Has Been Reopened
                                    @elseif($selectedTask->status === 'reassigned')
                                        Task Reassigned to You
                                    @else
                                        Task Not Yet Accepted
                                    @endif
                                </p>
                                <p style="font-size: 0.875rem; color: #64748b;">
                                    @if($selectedTask->status === 'reopened')
                                        Click "Accept Reopened Task" to continue working
                                    @elseif($selectedTask->status === 'reassigned')
                                        Click "Accept Reassigned Task" to start working
                                    @else
                                        Click "Accept Task" in the menu above to start working
                                    @endif
                                </p>
                            </div>
                        @else
                            @foreach($selectedTask->items as $item)
                                <div class="task-card" style="display: flex; align-items: start; gap: 0.5rem; padding: 0.75rem; border-radius: 0.75rem; border: 2px solid {{ $item->is_completed ? '#a7f3d0' : '#e5e7eb' }}; background: {{ $item->is_completed ? 'rgba(16, 185, 129, 0.05)' : 'white' }}; {{ $isLocked ? 'opacity: 0.4;' : '' }} box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); margin-bottom: 0.5rem;">
                                    <div style="flex-grow: 1;">
                                        <h5 style="font-size: 0.8125rem; font-weight: 600; {{ $item->is_completed ? 'text-decoration: line-through; color: #64748b;' : 'color: #1e293b;' }}">
                                            {{ $item->title }}
                                        </h5>
                                        @if($item->description)
                                            <p style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">{{ $item->description }}</p>
                                        @endif
                                    </div>

                                    <div style="display: flex; align-items: center;">
                                        @if($isLocked)
                                            <input type="checkbox" {{ $item->is_completed ? 'checked' : '' }} disabled
                                                   style="width: 1.125rem; height: 1.125rem; border-radius: 0.5rem; border: 2px solid #d1d5db; opacity: 0.5; cursor: not-allowed;">
                                        @else
                                            <form method="POST" action="{{ route('task.item.toggle', $item) }}" style="display: inline;">
                                                @csrf
                                                <input type="hidden" name="completed" value="{{ $item->is_completed ? 0 : 1 }}">
                                                <input type="checkbox" {{ $item->is_completed ? 'checked disabled' : '' }}
                                                       onclick="return confirmTaskCompletion(event)"
                                                       style="width: 1.125rem; height: 1.125rem; border-radius: 0.5rem; border: 2px solid {{ $item->is_completed ? '#10b981' : '#d1d5db' }}; {{ $item->is_completed ? 'opacity: 0.5; cursor: not-allowed;' : 'cursor: pointer;' }} accent-color: #3b82f6;">
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @else
                        <div style="text-align: center; padding: 3rem 0;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; width: 5rem; height: 5rem; border-radius: 9999px; background: linear-gradient(135deg, #f1f5f9, #e2e8f0); margin-bottom: 1rem;">
                                <i class="mgc_file_search_line" style="font-size: 2.5rem; color: #94a3b8;"></i>
                            </div>
                            <p style="font-size: 0.875rem; color: #64748b;">
                                No checklist items for this task yet.
                            </p>
                        </div>
                    @endif

                @else
                    @if($displayableTasks->isEmpty())
                        <div style="text-align: center; padding: 3rem 0;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; width: 6rem; height: 6rem; border-radius: 9999px; background: linear-gradient(135deg, #d1fae5, #a7f3d0); margin-bottom: 1rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
                                <i class="mgc_party_popper_line" style="font-size: 3rem; color: #059669;"></i>
                            </div>
                            <p style="font-size: 1.125rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                                All Clear! 🎉
                            </p>
                            <p style="font-size: 0.875rem; color: #64748b;">
                                You have no active tasks. Enjoy your day!
                            </p>
                        </div>
                    @else
                     @foreach($displayableTasks as $task)
    <div 
        x-show="filter === 'all' || filter === '{{ trim(strtolower($task->status)) }}'" 
        x-transition
    >
        <a href="{{ route('dashboard') }}?task_id={{ $task->id }}"
           class="task-card"
           style="display: block; overflow: hidden; border-radius: 0.75rem; border-left: 4px solid 
                @if($task->status === 'pending') #f59e0b
                @elseif($task->status === 'in_progress') #3b82f6
                @elseif($task->status === 'reassigned') #8b5cf6
                @elseif($task->status === 'reopened') #ea580c
                @else #64748b
                @endif;
                background: linear-gradient(to right, 
                @if($task->status === 'pending') #fef3c7, #fef9c3
                @elseif($task->status === 'in_progress') #dbeafe, #bfdbfe
                @elseif($task->status === 'reassigned') #e9d5ff, #ddd6fe
                @elseif($task->status === 'reopened') #fed7aa, #fdba74
                @else #f8fafc, #f1f5f9
                @endif);
                padding: 0.75rem;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                text-decoration: none;
                margin-bottom: 0.5rem;"
        >
            <div style="display: flex; justify-content: space-between; align-items: start; gap: 0.75rem;">
                <div style="flex-grow: 1;">
                    <h5 style="font-size: 0.8125rem; font-weight: 700; color: #1e293b; margin-bottom: 0.125rem;">
                        {{ $task->title }}
                    </h5>

                    @if($task->project)
                        <p style="font-size: 0.6875rem; color: #475569; display: flex; align-items: center; gap: 0.25rem;">
                            <i class="mgc_folder_line" style="font-size: 0.6875rem;"></i>
                            {{ $task->project->name }}
                        </p>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.25rem;">
                    <span style="font-size: 0.6875rem; padding: 0.2rem 0.5rem; border-radius: 9999px; font-weight: 600;
                        @if($task->status === 'pending') background: #fef3c7; color: #92400e;
                        @elseif($task->status === 'in_progress') background: #dbeafe; color: #1e40af;
                        @elseif($task->status === 'reassigned') background: #e9d5ff; color: #6b21a8;
                        @elseif($task->status === 'reopened') background: #fed7aa; color: #c2410c;
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>

                    @if($task->status === 'reassigned' && isset($task->previousOwner))
                        <span style="font-size: 0.625rem; background: #e9d5ff; color: #6b21a8; padding: 0.125rem 0.5rem; border-radius: 9999px;">
                            From: {{ $task->previousOwner->name }}
                        </span>
                    @endif

                    @if($task->status === 'reopened' && isset($task->reopenedBy))
                        <span style="font-size: 0.625rem; background: #fed7aa; color: #c2410c; padding: 0.125rem 0.5rem; border-radius: 9999px;">
                            By: {{ $task->reopenedBy->name }}
                        </span>
                    @endif
                </div>
            </div>
        </a>
    </div>
@endforeach

                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function taskManager() {
    return {
        filter: 'all'
    }
}

function countdownTimer(deadline) {
    return {
        timeRemaining: '',
        interval: null,
        init() {
            this.updateTimer();
            this.interval = setInterval(() => {
                this.updateTimer();
            }, 1000);
        },
        updateTimer() {
            const now = new Date().getTime();
            const target = new Date(deadline).getTime();
            const distance = target - now;

            if (distance < 0) {
                this.timeRemaining = 'Overdue!';
                clearInterval(this.interval);
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            if (days > 0) {
                this.timeRemaining = `${days}d ${hours}h ${minutes}m`;
            } else if (hours > 0) {
                this.timeRemaining = `${hours}h ${minutes}m ${seconds}s`;
            } else {
                this.timeRemaining = `${minutes}m ${seconds}s`;
            }
        },
        destroy() {
            clearInterval(this.interval);
        }
    }
}

function playCompletionSound() {
    const audio = document.getElementById('task-complete-sound');
    if (audio) {
        audio.play().catch(e => console.log('Audio play failed:', e));
    }
}

function playCheckSound() {
    const audio = new Audio('https://cdn.pixabay.com/download/audio/2022/03/15/audio_4deabc2188.mp3');
    audio.volume = 0.3;
    audio.play().catch(e => console.log('Audio play failed:', e));
}

// Confetti Burst/Explosion Animation - Contained in Card
function triggerConfetti() {
    const canvas = document.getElementById('confetti-canvas');
    if (!canvas) return;
    
    const card = canvas.closest('.glass-card');
    if (!card) return;
    
    const rect = card.getBoundingClientRect();
    
    canvas.style.display = 'block';
    const ctx = canvas.getContext('2d');
    canvas.width = rect.width;
    canvas.height = rect.height;

    const confettiCount = 150;
    const confetti = [];
    const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f9ca24', '#6c5ce7', '#a29bfe', '#fd79a8', '#fdcb6e', '#ff6348', '#1dd1a1'];
    
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;

    for (let i = 0; i < confettiCount; i++) {
        const angle = (Math.PI * 2 * i) / confettiCount;
        const velocity = Math.random() * 12 + 8;
        
        confetti.push({
            x: centerX,
            y: centerY,
            vx: Math.cos(angle) * velocity,
            vy: Math.sin(angle) * velocity,
            r: Math.random() * 6 + 3,
            color: colors[Math.floor(Math.random() * colors.length)],
            rotation: Math.random() * 360,
            rotationSpeed: Math.random() * 10 - 5,
            gravity: 0.4,
            friction: 0.98,
            opacity: 1
        });
    }

    let animationFrame;
    let frame = 0;
    
    function drawConfetti() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        confetti.forEach((c, index) => {
            c.vy += c.gravity;
            c.vx *= c.friction;
            c.vy *= c.friction;
            c.x += c.vx;
            c.y += c.vy;
            c.rotation += c.rotationSpeed;
            
            if (frame > 50) {
                c.opacity -= 0.025;
            }

            ctx.save();
            ctx.translate(c.x, c.y);
            ctx.rotate(c.rotation * Math.PI / 180);
            ctx.globalAlpha = Math.max(0, c.opacity);
            ctx.fillStyle = c.color;
            ctx.fillRect(-c.r / 2, -c.r / 2, c.r, c.r * 2);
            ctx.restore();
        });

        frame++;
        
        if (frame < 100) {
            animationFrame = requestAnimationFrame(drawConfetti);
        } else {
            canvas.style.display = 'none';
        }
    }

    drawConfetti();
}

// Confirmation before checking checkbox
function confirmTaskCompletion(event) {
    event.preventDefault();
    
    if (confirm('Have you finished this task?')) {
        event.target.closest('form').submit();
    }
    
    return false;
}
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush