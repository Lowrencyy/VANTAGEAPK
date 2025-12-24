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
/* Custom Modal Animations - Card Contained */
#confirmModal {
    animation: fadeIn 0.2s ease-out;
}

#modalContent {
    animation: scaleIn 0.3s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
}

#modalIcon {
    animation: iconBounce 0.5s ease-out;
}

@keyframes iconBounce {
    0% {
        transform: scale(0);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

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
    position: relative;
    transition: all 0.3s ease;
}

.task-priority-top {
    position: absolute;
    top: 0.5rem;
    left: 0.5rem;
    z-index: 30;
}

.task-card:hover {
    transform: translateX(4px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2) !important;
}

/* ================= ENHANCED FILTER BUTTONS ================= */
.filter-button {
    position: relative;
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    cursor: pointer;
    line-height: 1.2;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    min-width: fit-content;
    user-select: none;
    -webkit-user-select: none;
    -webkit-tap-highlight-color: transparent;
}

.filter-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.filter-button:hover::before {
    left: 100%;
}

.filter-button:hover:not(:active) {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.filter-button:active {
    transform: translateY(-1px) scale(0.98);
    transition-duration: 0.1s;
}

/* ALL Filter */
.filter-all {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #334155;
    border-color: #cbd5e1;
}

.filter-all.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
}

/* PENDING Filter */
.filter-pending {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    border-color: #fbbf24;
}

.filter-pending.active {
    background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
    color: white;
    border-color: #f59e0b;
    box-shadow: 0 4px 20px rgba(245, 158, 11, 0.4);
}

/* IN PROGRESS Filter */
.filter-in-progress {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    border-color: #60a5fa;
}

.filter-in-progress.active {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border-color: #3b82f6;
    box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
}

/* REASSIGNED Filter */
.filter-reassigned {
    background: linear-gradient(135deg, #e9d5ff, #ddd6fe);
    color: #6b21a8;
    border-color: #a78bfa;
}

.filter-reassigned.active {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    border-color: #8b5cf6;
    box-shadow: 0 4px 20px rgba(139, 92, 246, 0.4);
}

/* REOPENED Filter */
.filter-reopened {
    background: linear-gradient(135deg, #fed7aa, #fdba74);
    color: #c2410c;
    border-color: #fb923c;
}

.filter-reopened.active {
    background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
    color: white;
    border-color: #ea580c;
    box-shadow: 0 4px 20px rgba(234, 88, 12, 0.4);
}

/* COMPLETED Filter */
.filter-completed {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    border-color: #34d399;
}

.filter-completed.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-color: #10b981;
    box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4);
}

/* UNASSIGNED Filter */
.filter-unassigned {
    background: linear-gradient(135deg, #f3f4f6, #d1d5db);
    color: #374151;
    border-color: #9ca3af;
}

.filter-unassigned.active {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    border-color: #6b7280;
    box-shadow: 0 4px 20px rgba(107, 114, 128, 0.4);
}

/* Filter Icon Animations */
.filter-button i {
    transition: transform 0.3s ease;
}

.filter-button:hover i {
    transform: scale(1.2) rotate(5deg);
}

.filter-button.active i {
    animation: iconPulse 1s ease-in-out infinite;
}

@keyframes iconPulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

/* ================= PRIORITY BADGES ================= */
.priority-badge {
    font-size: 0.52rem;
    font-weight: 700;
    padding: 0.1rem 0.45rem;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    line-height: 1;
    height: 1.05rem;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

@keyframes urgent-blink {
    0%,100% {
        box-shadow: 0 0 0 0 rgba(239,68,68,.55);
        opacity: 1;
    }
    50% {
        box-shadow: 0 0 0 3px rgba(239,68,68,0);
        opacity: .9;
    }
}

.priority-urgent {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    animation: urgent-blink 1.4s infinite;
}

.priority-normal {
    background: linear-gradient(135deg, #facc15, #f59e0b);
    color: #78350f;
    box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.4);
}

.priority-low {
    background: #e5e7eb;
    color: #374151;
}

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

.deadline-timer {
    font-variant-numeric: tabular-nums;
}

.task-card-container {
    height: 100% !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
</style>

<div class="2xl:col-span-1 col-span-1" x-data="taskManager()">
    <div class="card glass-card task-card-container" style="position: relative;">
        <!-- Custom Confirmation Modal - Inside Card -->
        <div id="confirmModal" style="display: none; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.3); z-index: 1000; border-radius: 0.75rem; padding: 1rem;" onclick="closeConfirmModal(event)">
            <div id="modalContent" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 0.75rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3); width: 90%; max-width: 24rem; padding: 0; overflow: hidden;" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <div style="padding: 1.25rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background: linear-gradient(to right, #f8fafc, #f1f5f9);">
                    <h3 id="modalTitle" style="font-size: 0.9375rem; font-weight: 700; color: #1e293b; margin: 0;">Confirmation</h3>
                    <button onclick="closeConfirmModal()" style="background: transparent; border: none; cursor: pointer; color: #64748b; font-size: 1.25rem; line-height: 1; padding: 0; width: 1.75rem; height: 1.75rem; display: flex; align-items: center; justify-content: center; border-radius: 0.375rem; transition: all 0.2s;"
                            onmouseover="this.style.background='#e2e8f0'; this.style.color='#1e293b'"
                            onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
                        ×
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div style="padding: 1.25rem;">
                    <div id="modalIcon" style="width: 3.5rem; height: 3.5rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem; font-size: 1.75rem; background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                        ❓
                    </div>
                    
                    <p id="modalMessage" style="font-size: 0.875rem; color: #475569; text-align: center; margin: 0 0 1.25rem 0; line-height: 1.5;">
                        Are you sure you want to proceed?
                    </p>
                    
                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 0.625rem; justify-content: center;">
                        <button onclick="closeConfirmModal()" 
                                style="padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.8125rem; font-weight: 600; cursor: pointer; transition: all 0.2s; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;"
                                onmouseover="this.style.background='#e2e8f0'; this.style.borderColor='#cbd5e1'"
                                onmouseout="this.style.background='#f1f5f9'; this.style.borderColor='#e2e8f0'">
                            No
                        </button>
                        <button id="modalConfirmBtn" onclick="confirmModalAction()" 
                                style="padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.8125rem; font-weight: 600; cursor: pointer; transition: all 0.2s; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);"
                                onmouseover="this.style.background='linear-gradient(135deg, #2563eb, #1d4ed8)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.4)'"
                                onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #2563eb)'; this.style.boxShadow='0 2px 8px rgba(59, 130, 246, 0.3)'">
                            Yes
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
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
                                    <span id="progress-percentage" style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">{{ $summary['percent'] }}%</span>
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
                            <div id="progress-bar" style="height: 0.75rem; background: linear-gradient(to right, #3b82f6, #8b5cf6); border-radius: 9999px; transition: width 0.5s ease-out; width: {{ $summary['percent'] }}%;"></div>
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

            <!-- Quick Filters - Fully Swipeable Design -->
            @if(!$selectedTask || !request('task_id'))
                <div style="flex-shrink: 0; padding: 0.75rem 0; border-bottom: 1px solid rgba(229, 231, 235, 0.5); background: linear-gradient(to bottom, rgba(248, 250, 252, 0.5), transparent); position: relative;">
                    <style>
                        .filter-scroll-wrapper {
                            position: relative;
                            padding: 0 1rem;
                        }
                        
                        .filter-scroll-container {
                            overflow-x: scroll;
                            overflow-y: hidden;
                            -webkit-overflow-scrolling: touch;
                            scrollbar-width: none;
                            -ms-overflow-style: none;
                            scroll-behavior: smooth;
                            cursor: grab;
                            user-select: none;
                        }
                        
                        .filter-scroll-container:active {
                            cursor: grabbing;
                        }
                        
                        .filter-scroll-container::-webkit-scrollbar {
                            display: none;
                        }
                        
                        #status-filters {
                            display: inline-flex;
                            gap: 0.5rem;
                            white-space: nowrap;
                            padding-bottom: 0.5rem;
                        }
                        
                        /* Gradient fade indicators */
                        .filter-scroll-wrapper::before,
                        .filter-scroll-wrapper::after {
                            content: '';
                            position: absolute;
                            top: 0;
                            bottom: 0;
                            width: 50px;
                            pointer-events: none;
                            z-index: 10;
                            transition: opacity 0.3s;
                        }
                        
                        /* Left fade */
                        .filter-scroll-wrapper::before {
                            left: 0;
                            background: linear-gradient(to right, rgba(255, 255, 255, 0.95), transparent);
                            opacity: 0;
                        }
                        
                        /* Right fade */
                        .filter-scroll-wrapper::after {
                            right: 0;
                            background: linear-gradient(to left, rgba(255, 255, 255, 0.95), transparent);
                        }
                        
                        .filter-scroll-wrapper.can-scroll-left::before {
                            opacity: 1;
                        }
                        
                        .filter-scroll-wrapper.can-scroll-right::after {
                            opacity: 1;
                        }
                        
                        .dark .filter-scroll-wrapper::before {
                            background: linear-gradient(to right, rgba(15, 23, 42, 0.95), transparent);
                        }
                        
                        .dark .filter-scroll-wrapper::after {
                            background: linear-gradient(to left, rgba(15, 23, 42, 0.95), transparent);
                        }
                        
                        /* Scroll indicator dots */
                        .scroll-indicators {
                            display: flex;
                            justify-content: center;
                            gap: 0.375rem;
                            margin-top: 0.5rem;
                            padding: 0 1rem;
                        }
                        
                        .scroll-dot {
                            width: 6px;
                            height: 6px;
                            border-radius: 9999px;
                            background: #cbd5e1;
                            transition: all 0.3s;
                        }
                        
                        .scroll-dot.active {
                            width: 20px;
                            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                        }
                    </style>
                    
                    <div class="filter-scroll-wrapper" id="filter-scroll-wrapper">
                        <div class="filter-scroll-container" id="filter-scroll-container">
                            <div id="status-filters">
                                <button @click="filter = 'all'" 
                                        :class="filter === 'all' ? 'active' : ''"
                                        class="filter-button filter-all">
                                    <i class="mgc_list_check_line"></i> All
                                </button>
                                <button @click="filter = 'pending'" 
                                        :class="filter === 'pending' ? 'active' : ''"
                                        class="filter-button filter-pending">
                                    <i class="mgc_time_line"></i> Pending
                                </button>
                                <button @click="filter = 'in_progress'" 
                                        :class="filter === 'in_progress' ? 'active' : ''"
                                        class="filter-button filter-in-progress">
                                    <i class="mgc_play_circle_line"></i> In Progress
                                </button>
                                <button @click="filter = 'reassigned'" 
                                        :class="filter === 'reassigned' ? 'active' : ''"
                                        class="filter-button filter-reassigned">
                                    <i class="mgc_refresh_2_line"></i> Reassigned
                                </button>
                                <button @click="filter = 'reopened'" 
                                        :class="filter === 'reopened' ? 'active' : ''"
                                        class="filter-button filter-reopened">
                                    <i class="mgc_arrow_turn_backward_line"></i> Reopened
                                </button>
                                <button @click="filter = 'completed'" 
                                        :class="filter === 'completed' ? 'active' : ''"
                                        class="filter-button filter-completed">
                                    <i class="mgc_check_circle_line"></i> Completed
                                </button>
                                <button @click="filter = 'unassigned'" 
                                        :class="filter === 'unassigned' ? 'active' : ''"
                                        class="filter-button filter-unassigned">
                                    <i class="mgc_user_remove_line"></i> Unassigned
                                </button>
                            </div>
                        </div>
                        
                        <!-- Scroll indicator dots -->
                        <div class="scroll-indicators" id="scroll-indicators">
                            <!-- Dots will be generated by JavaScript -->
                        </div>
                        
                        <!-- Swipe hint (shows briefly on first load) -->
                        <div id="swipe-hint" style="display: none; position: absolute; bottom: -30px; left: 50%; transform: translateX(-50%); font-size: 0.625rem; color: #94a3b8; font-weight: 600; text-align: center; animation: fadeInOut 3s ease-in-out; pointer-events: none;">
                            <span style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                <span>👈</span> Swipe to see more <span>👉</span>
                            </span>
                        </div>
                        
                        <style>
                            @keyframes fadeInOut {
                                0%, 100% { opacity: 0; }
                                20%, 80% { opacity: 1; }
                            }
                        </style>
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
                        @php
                            // Debug: Log item count
                            if(config('app.debug')) {
                                \Log::info('Task Items Count: ' . $selectedTask->items->count());
                                foreach($selectedTask->items as $index => $item) {
                                    \Log::info("Item {$index}: " . ($item->title ?? 'NO TITLE'));
                                }
                            }
                        @endphp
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
                            <!-- TEMPORARY DEBUG - REMOVE AFTER FIXING -->
                            @if(config('app.debug'))
                                <div style="background: #fee; padding: 1rem; margin: 1rem; border: 2px solid red; border-radius: 8px; font-family: monospace; font-size: 12px;">
                                    <strong>🔍 DEBUG INFO:</strong><br>
                                    Items Count: {{ $selectedTask->items->count() }}<br><br>
                                    @foreach($selectedTask->items as $index => $item)
                                        <div style="background: white; padding: 8px; margin: 8px 0; border: 1px solid #ccc;">
                                            <strong>Item #{{ $index + 1 }}:</strong><br>
                                            - ID: {{ $item->id ?? 'NULL' }}<br>
                                            - Title: "{{ $item->title ?? 'NULL' }}"<br>
                                            - Description: "{{ $item->description ?? 'NULL' }}"<br>
                                            - Name: "{{ $item->name ?? 'NULL' }}"<br>
                                            - Is Completed: {{ $item->is_completed ? 'YES' : 'NO' }}<br>
                                            <details>
                                                <summary>Full Data:</summary>
                                                <pre style="font-size: 10px; overflow-x: auto;">{{ print_r($item->toArray(), true) }}</pre>
                                            </details>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <!-- END DEBUG -->
                            
                            @foreach($selectedTask->items as $item)
                                <div class="task-card" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: 0.75rem; border: 2px solid {{ $item->is_completed ? '#6ee7b7' : '#e5e7eb' }}; background: {{ $item->is_completed ? 'linear-gradient(135deg, rgba(16, 185, 129, 0.08), rgba(16, 185, 129, 0.15))' : 'white' }}; {{ $isLocked ? 'opacity: 0.4;' : '' }} box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-bottom: 1rem; min-height: 60px;">
                                    <div style="flex-shrink: 0;">
                                        @if($isLocked)
                                            <input type="checkbox" {{ $item->is_completed ? 'checked' : '' }} disabled
                                                   style="width: 2rem; height: 2rem; border-radius: 0.625rem; border: 3px solid #d1d5db; opacity: 0.5; cursor: not-allowed;">
                                        @else
                                            <form method="POST" action="{{ route('task.item.toggle', $item) }}" style="display: inline;" id="form-item-{{ $item->id }}">
                                                @csrf
                                                <input type="hidden" name="completed" value="{{ $item->is_completed ? 0 : 1 }}">
                                                <input type="checkbox" {{ $item->is_completed ? 'checked disabled' : '' }}
                                                       onclick="return confirmTaskCompletion(event, {{ $item->id }})"
                                                       style="width: 2rem; height: 2rem; border-radius: 0.625rem; border: 3px solid {{ $item->is_completed ? '#10b981' : '#3b82f6' }}; {{ $item->is_completed ? 'opacity: 0.5; cursor: not-allowed;' : 'cursor: pointer;' }} accent-color: #3b82f6; transition: all 0.2s;">
                                            </form>
                                        @endif
                                    </div>

                                    <div style="flex: 1; min-width: 0; overflow: visible;">
                                        <p style="font-size: 0.9375rem; font-weight: 600; line-height: 1.5; color: {{ $item->is_completed ? '#059669' : '#1f2937' }}; {{ $item->is_completed ? 'text-decoration: line-through;' : '' }} margin: 0; word-break: break-word; white-space: normal;">
                                            {{ $item->title ?? 'No title' }}
                                        </p>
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
                        @foreach($activeTasks as $task)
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
                                        @elseif($task->status === 'completed') #10b981
                                        @elseif($task->status === 'unassigned') #6b7280
                                        @else #64748b
                                        @endif;
                                        background: linear-gradient(to right, 
                                        @if($task->status === 'pending') #fef3c7, #fef9c3
                                        @elseif($task->status === 'in_progress') #dbeafe, #bfdbfe
                                        @elseif($task->status === 'reassigned') #e9d5ff, #ddd6fe
                                        @elseif($task->status === 'reopened') #fed7aa, #fdba74
                                        @elseif($task->status === 'completed') #d1fae5, #a7f3d0
                                        @elseif($task->status === 'unassigned') #f3f4f6, #e5e7eb
                                        @else #f8fafc, #f1f5f9
                                        @endif);
                                        padding: 0.75rem;
                                        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                                        text-decoration: none;
                                        margin-bottom: 0.5rem;">

                                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 0.75rem;">
                                        
                                        <div style="flex-grow: 1;">
                                            <div style="display: flex; align-items: center; gap: 0.375rem; margin-bottom: 0.25rem;">
                                                <h5 style="font-size: 0.8125rem; font-weight: 700; color: #1e293b;">
                                                    {{ $task->title }}
                                                </h5>
                                                
                                                @if($task->priority === 'urgent')
                                                    <span class="priority-badge priority-urgent">🔥 urgent</span>
                                                @elseif($task->priority === 'priority')
                                                    <span class="priority-badge priority-normal">⚡ priority</span>
                                                @else
                                                    <span class="priority-badge priority-low">• normal</span>
                                                @endif
                                            </div>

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
                                                @elseif($task->status === 'completed') background: #d1fae5; color: #065f46;
                                                @elseif($task->status === 'unassigned') background: #f3f4f6; color: #374151;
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
            } },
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

// ==================== CUSTOM MODAL FUNCTIONS ====================
let modalCallback = null;
let modalItemId = null;

function showConfirmModal(title, message, icon, iconBg, callback) {
    const modal = document.getElementById('confirmModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const modalIcon = document.getElementById('modalIcon');
    
    modalTitle.textContent = title;
    modalMessage.textContent = message;
    modalIcon.textContent = icon;
    modalIcon.style.background = iconBg;
    
    modal.style.display = 'block';
    modalCallback = callback;
}

function closeConfirmModal(event) {
    // Only close if clicking the backdrop or close button
    if (event && event.target.id !== 'confirmModal' && event.target.closest('#modalContent')) {
        return;
    }
    
    const modal = document.getElementById('confirmModal');
    modal.style.display = 'none';
    modalCallback = null;
    modalItemId = null;
}

function confirmModalAction() {
    if (modalCallback) {
        modalCallback();
    }
    closeConfirmModal();
}

function confirmTaskCompletion(event, itemId) {
    event.preventDefault();
    
    modalItemId = itemId;
    
    showConfirmModal(
        'Complete Task Item',
        'Have you finished this task item? This action will mark it as completed.',
        '✓',
        'linear-gradient(135deg, #d1fae5, #a7f3d0)',
        () => {
            playCheckSound();
            document.getElementById('form-item-' + modalItemId).submit();
        }
    );
    
    return false;
}

// Update accept task forms to use modal
document.addEventListener('DOMContentLoaded', function() {
    // Accept task buttons
    const acceptForms = document.querySelectorAll('form[action*="tasks.accept"]');
    acceptForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const taskType = this.querySelector('button').textContent.trim();
            
            showConfirmModal(
                'Accept Task',
                `Do you want to accept this task and start working on it?`,
                '👍',
                'linear-gradient(135deg, #dbeafe, #bfdbfe)',
                () => {
                    this.submit();
                }
            );
        });
    });
    
    // Finish task buttons
    const finishForms = document.querySelectorAll('form[action*="tasks.finish"]');
    finishForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            showConfirmModal(
                'Finish Task',
                'Are you sure you want to finish this task? It will be submitted for review.',
                '🎉',
                'linear-gradient(135deg, #d1fae5, #a7f3d0)',
                () => {
                    playCompletionSound();
                    triggerConfetti();
                    setTimeout(() => {
                        this.submit();
                    }, 500);
                }
            );
        });
    });
    
    initSwipeableFilters();
    console.log('✅ Task card initialized with card-contained modals');
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeConfirmModal();
    }
});

// ==================== SWIPEABLE FILTERS ====================
function initSwipeableFilters() {
    const scrollContainer = document.getElementById('filter-scroll-container');
    const wrapper = document.getElementById('filter-scroll-wrapper');
    const indicators = document.getElementById('scroll-indicators');
    
    if (!scrollContainer || !wrapper) return;
    
    let isDown = false;
    let startX;
    let scrollLeft;
    
    // Mouse drag to scroll
    scrollContainer.addEventListener('mousedown', (e) => {
        isDown = true;
        scrollContainer.style.cursor = 'grabbing';
        startX = e.pageX - scrollContainer.offsetLeft;
        scrollLeft = scrollContainer.scrollLeft;
    });
    
    scrollContainer.addEventListener('mouseleave', () => {
        isDown = false;
        scrollContainer.style.cursor = 'grab';
    });
    
    scrollContainer.addEventListener('mouseup', () => {
        isDown = false;
        scrollContainer.style.cursor = 'grab';
    });
    
    scrollContainer.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - scrollContainer.offsetLeft;
        const walk = (x - startX) * 2; // Scroll speed multiplier
        scrollContainer.scrollLeft = scrollLeft - walk;
    });
    
    // Touch scroll for mobile
    let touchStartX = 0;
    let touchScrollLeft = 0;
    
    scrollContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].pageX;
        touchScrollLeft = scrollContainer.scrollLeft;
    }, { passive: true });
    
    scrollContainer.addEventListener('touchmove', (e) => {
        const touchX = e.touches[0].pageX;
        const walk = touchStartX - touchX;
        scrollContainer.scrollLeft = touchScrollLeft + walk;
    }, { passive: true });
    
    // Update scroll indicators
    function updateScrollIndicators() {
        const scrollWidth = scrollContainer.scrollWidth;
        const clientWidth = scrollContainer.clientWidth;
        const scrollLeft = scrollContainer.scrollLeft;
        
        // Update fade indicators
        if (scrollLeft > 10) {
            wrapper.classList.add('can-scroll-left');
        } else {
            wrapper.classList.remove('can-scroll-left');
        }
        
        if (scrollLeft < scrollWidth - clientWidth - 10) {
            wrapper.classList.add('can-scroll-right');
        } else {
            wrapper.classList.remove('can-scroll-right');
        }
        
        // Update dots
        if (scrollWidth > clientWidth) {
            const totalDots = 3;
            const scrollPercent = scrollLeft / (scrollWidth - clientWidth);
            const activeDot = Math.round(scrollPercent * (totalDots - 1));
            
            // Create dots if not exist
            if (indicators && indicators.children.length === 0) {
                for (let i = 0; i < totalDots; i++) {
                    const dot = document.createElement('div');
                    dot.className = 'scroll-dot';
                    indicators.appendChild(dot);
                }
            }
            
            // Update active dot
            if (indicators) {
                Array.from(indicators.children).forEach((dot, index) => {
                    if (index === activeDot) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
        }
    }
    
    // Listen to scroll events
    scrollContainer.addEventListener('scroll', updateScrollIndicators);
    
    // Initial update
    updateScrollIndicators();
    
    // Update on window resize
    window.addEventListener('resize', updateScrollIndicators);
    
    // Show swipe hint if scrollable
    const swipeHint = document.getElementById('swipe-hint');
    if (swipeHint && scrollContainer.scrollWidth > scrollContainer.clientWidth) {
        // Check if user has seen hint before
        const hasSeenHint = localStorage.getItem('filter-swipe-hint-seen');
        if (!hasSeenHint) {
            setTimeout(() => {
                swipeHint.style.display = 'block';
            }, 500);
            // Hide after animation and mark as seen
            setTimeout(() => {
                swipeHint.style.display = 'none';
                localStorage.setItem('filter-swipe-hint-seen', 'true');
            }, 3500);
        }
    }
    
    console.log('✅ Swipeable filters initialized - Drag or swipe to scroll!');
}
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush