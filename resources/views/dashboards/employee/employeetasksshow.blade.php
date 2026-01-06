<x-dashlayout>
@php
    $status = $task->status ?? 'pending';
    $priority = $task->priority ?? 'medium';

    // ✅ accept states (DO NOT show big banner anymore)
    $needsAccept = in_array($status, ['pending', 'reopened', 'reassigned']);

    // ✅ toggle ONLY when in_progress (and item not completed)
    $canToggle = ($status === 'in_progress');

    // ✅ button logic
    $showAcceptBtn = $needsAccept; // Accept button shows here (under Task ID)
    $showFinishBtn = in_array($status, ['accepted', 'in_progress']); // Finish button replaces accept after accepted
    // NOTE: finish allowed kahit hindi 100% as you requested

    $statusLabel = match($status) {
        'in_progress' => 'In Progress',
        'pending' => 'Pending',
        'completed' => 'Completed',
        'accepted' => 'Accepted',
        'reassigned' => 'Reassigned',
        'reopened' => 'Reopened',
        'in_review' => 'In Review',
        default => ucfirst($status),
    };

    $priorityLabel = match($priority) {
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
        'priority' => 'Priority',
        default => ucfirst($priority),
    };

    $totalItems = $task->items->count();
    $completedItems = $task->items->where('is_completed', true)->count();
    $checklistProgress = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

    // ✅ Project display helpers (SAFE fallback)
    $projectName = $task->project->name ?? ($task->project->title ?? 'N/A');
    $projectDesc = $task->project->description ?? ($task->project->desc ?? null);
    $projectIdDisplay = $task->project->code ?? ($task->project->id ?? null);

    // ✅ Reassigned info detection (supports your old schema)
    $hasReassignInfo = (
        !empty($task->previous_owner_id) ||
        !empty($task->reassigned_by_id) ||
        !empty($task->reassigned_at) ||
        !empty($task->reassignment_notes)
    );

    // ✅ timestamps (formatted)
    $createdAtDisplay = $task->created_at ? $task->created_at->format('M d, Y h:i A') : '—';
    $updatedAtDisplay = $task->updated_at ? $task->updated_at->format('M d, Y h:i A') : '—';
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .task-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 16px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .info-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .priority-badge, .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .priority-low { background: #dbeafe; color: #1e40af; }
    .priority-medium { background: #fef3c7; color: #92400e; }
    .priority-high { background: #fed7aa; color: #9a3412; }
    .priority-urgent { background: #fecaca; color: #991b1b; }
    .priority-priority { background: #e9d5ff; color: #6b21a8; }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-accepted { background: #dbeafe; color: #1e40af; }
    .status-in_progress { background: #dbeafe; color: #1e40af; }
    .status-reassigned { background: #e9d5ff; color: #6b21a8; }
    .status-reopened { background: #fed7aa; color: #c2410c; }
    .status-in_review { background: #fef9c3; color: #854d0e; }
    .status-completed { background: #d1fae5; color: #065f46; }

    .checklist-item {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .checklist-item.completed { background: #f0fdf4; border-color: #86efac; }
    .checklist-item:hover:not(.disabled) { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }
    .checklist-item.disabled { opacity: 0.5; cursor: not-allowed; }

    .checklist-checkbox {
        width: 24px; height: 24px;
        border: 2px solid #cbd5e1;
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .checklist-checkbox:hover:not(.disabled) { border-color: #10b981; transform: scale(1.1); }
    .checklist-checkbox.disabled { cursor: not-allowed; }
    .checklist-item.completed .checklist-checkbox { background: #10b981; border-color: #10b981; }

    .progress-ring { transform: rotate(-90deg); }
    .progress-ring-circle { transition: stroke-dashoffset 0.5s ease; }

    .section-header {
        display: flex; align-items: center; gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
    }

    .back-button {
        background: linear-gradient(135deg, #0891b2, #a855f7);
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
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
    }
    .back-button:hover { transform: scale(1.05); box-shadow: 0 6px 20px rgba(8, 145, 178, 0.4); color: white; }

    .action-btn {
        border: none;
        padding: 0.85rem 1.25rem;
        border-radius: 9999px;
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 10px 22px rgba(0,0,0,0.18);
    }
    .action-btn:disabled { opacity: 0.7; cursor: not-allowed; box-shadow: none; }
    .btn-accept { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .btn-finish { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; }
    .btn-wait { background: rgba(255,255,255,0.18); color: white; border: 1px solid rgba(255,255,255,0.35); box-shadow: none; }
    .action-btn:hover:not(:disabled) { transform: translateY(-1px); filter: brightness(1.02); }

    .spinner {
        border: 3px solid #f3f4f6;
        border-top: 3px solid #10b981;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        animation: spin 1s linear infinite;
        display: inline-block;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    /* ✅ Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 1rem;
    }
    .modal-overlay.show { display: flex; }

    .modal-card {
        width: 100%;
        max-width: 520px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        overflow: hidden;
        transform: translateY(8px);
        opacity: 0;
        transition: all 0.2s ease;
    }
    .modal-overlay.show .modal-card {
        transform: translateY(0);
        opacity: 1;
    }
    .modal-header {
        padding: 1.25rem 1.25rem 0.75rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .modal-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ecfeff;
        color: #0e7490;
        flex-shrink: 0;
        font-size: 1.25rem;
    }
    .modal-title { font-weight: 800; font-size: 1.25rem; color: #0f172a; }
    .modal-body { padding: 0 1.25rem 1.25rem; color: #334155; }
    .modal-actions {
        padding: 1rem 1.25rem 1.25rem;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        background: #f8fafc;
    }
    .modal-btn {
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-weight: 800;
        cursor: pointer;
        transition: 0.2s ease;
    }
    .modal-btn-secondary {
        background: #e2e8f0;
        color: #0f172a;
    }
    .modal-btn-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }
    .modal-btn-finish {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }
    .modal-note {
        font-size: 0.875rem;
        color: #64748b;
        margin-top: 0.5rem;
    }

    /* ================= ✅ ADDED: Project + Details spacing (DESIGN ONLY) ================= */
    .project-box{
        background: linear-gradient(135deg, #eff6ff 0%, #eef2ff 100%);
        border: 2px solid #c7d2fe;
        border-radius: 14px;
        padding: 1rem;
    }
    .project-name{
        font-weight: 900;
        font-size: 1.05rem;
        color: #0f172a;
        line-height: 1.25;
        margin-bottom: .35rem;
    }
    .project-desc{
        font-size: .9rem;
        color: #475569;
        line-height: 1.45;
        margin-bottom: .7rem;
    }
    .project-id{
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .4rem .7rem;
        border-radius: 999px;
        border: 2px solid rgba(15,23,42,.08);
        background: rgba(255,255,255,.75);
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: .78rem;
        color: #334155;
        font-weight: 900;
    }

    .detail-row{
        padding: .75rem;
        border-radius: 14px;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
    }
    .detail-label{
        font-size: .72rem;
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: .25rem;
    }
    .detail-value{
        display:flex;
        align-items:center;
        gap:.55rem;
        color:#0f172a;
        font-weight: 900;
        font-size: .95rem;
    }

    .reassigned-row{
        border-color: #c7d2fe;
        background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);
    }
    .reassigned-note{
        margin-top: .35rem;
        font-size: .85rem;
        color:#475569;
        line-height: 1.35;
        font-weight: 700;
    }

    /* ================= ✅ BIG CHECK CONFIRM MODAL (YOUR STYLE) ================= */
    .big-check-modal{
        --c1:#22c55e;
        --c2:#16a34a;
        --ring: rgba(34,197,94,.35);
    }
    .big-check-modal .badge{
        position:relative;
        width: 84px;
        height: 84px;
        border-radius: 999px;
        display:grid;
        place-items:center;
        flex-shrink:0;
    }
    .big-check-modal .badge::before{
        content:"";
        position:absolute;
        inset:-18px;
        border-radius: 999px;
        background: radial-gradient(circle, var(--ring), transparent 60%);
        filter: blur(2px);
        opacity:.9;
        animation: cglow .35s ease-out both;
    }
    .big-check-modal .check{
        width:100%;
        height:100%;
        filter: drop-shadow(0 10px 25px rgba(0,0,0,.25));
        animation: cpop .25s ease-out .25s both;
    }
    .big-check-modal .circle,
    .big-check-modal .tick{
        fill:none;
        stroke-linecap:round;
        stroke-linejoin:round;
        stroke: url(#confirmGrad);
    }
    .big-check-modal .circle{
        stroke-width: 10;
        stroke-dasharray: 360;
        stroke-dashoffset: 360;
        animation: cdrawCircle .45s ease-out both;
    }
    .big-check-modal .tick{
        stroke-width: 12;
        stroke-dasharray: 100;
        stroke-dashoffset: 100;
        animation: cdrawTick .3s ease-out .25s both;
    }
    @keyframes cdrawCircle{ to{ stroke-dashoffset: 0; } }
    @keyframes cdrawTick{ to{ stroke-dashoffset: 0; } }
    @keyframes cpop{ 0%{transform:scale(.92)} 60%{transform:scale(1.06)} 100%{transform:scale(1)} }
    @keyframes cglow{ from{transform:scale(.9);opacity:0} to{transform:scale(1);opacity:.9} }

    /* confirm ok button (gradient by css vars) */
    .big-check-modal .modal-btn-confirm{
        background: linear-gradient(135deg, var(--c1), var(--c2));
        color:#fff;
    }
    .big-check-modal .modal-btn-confirm:disabled{
        opacity:.7;
        cursor:not-allowed;
        filter:none;
    }
</style>

<main class="p-6 max-w-6xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('employee.tasks.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Back to Tasks
        </a>
    </div>

    <div class="task-header">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <span class="status-badge status-{{ $status }}">
                        <span class="w-2 h-2 rounded-full bg-current"></span>
                        {{ $statusLabel }}
                    </span>
                    <span class="priority-badge priority-{{ $priority }}">
                        <i class="fas fa-flag"></i>
                        {{ $priorityLabel }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold mb-2">{{ $task->title }}</h1>

                {{-- ✅ ACTION BUTTON HERE (under Task ID) --}}
                <div class="flex flex-col gap-3">
                    <p class="text-white/80">Task ID: #{{ $task->id }}</p>

                    <div class="flex items-center gap-3 flex-wrap">
                        @if($showAcceptBtn)
                            <button type="button" class="action-btn btn-accept" onclick="openAcceptModal(event)" id="openAcceptBtn">
                                <i class="fas fa-check-circle"></i>
                                @if($status === 'reopened')
                                    Accept Reopened Task
                                @elseif($status === 'reassigned')
                                    Accept Reassigned Task
                                @else
                                    Accept Task
                                @endif
                            </button>
                        @elseif($showFinishBtn)
                            <button type="button" class="action-btn btn-finish" onclick="openFinishModal(event)" id="openFinishBtn">
                                <i class="fas fa-flag-checkered"></i>
                                Finish Task
                            </button>
                        @elseif($status === 'in_review')
                            <button type="button" class="action-btn btn-wait" disabled>
                                <i class="fas fa-hourglass-half"></i>
                                Waiting for Review
                            </button>
                        @elseif($status === 'completed')
                            <button type="button" class="action-btn btn-wait" disabled>
                                <i class="fas fa-check"></i>
                                Completed
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            @if($totalItems > 0)
                <div class="flex flex-col items-center">
                    <svg width="100" height="100" class="progress-ring">
                        <circle cx="50" cy="50" r="40" stroke="#ffffff20" stroke-width="8" fill="none"/>
                        <circle id="progressCircle" class="progress-ring-circle" cx="50" cy="50" r="40"
                                stroke="#ffffff" stroke-width="8" fill="none"
                                stroke-dasharray="{{ 2 * 3.14159 * 40 }}"
                                stroke-dashoffset="{{ 2 * 3.14159 * 40 * (1 - $checklistProgress / 100) }}"
                                stroke-linecap="round"/>
                    </svg>
                    <span id="progressText" class="text-white font-bold text-lg mt-2">{{ $checklistProgress }}%</span>
                    <span class="text-white/80 text-xs">Complete</span>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            @if($task->description)
                <div class="info-card">
                    <div class="section-header">
                        <div class="section-icon bg-indigo-100 text-indigo-600">
                            <i class="fas fa-align-left"></i>
                        </div>
                        <h2 class="text-xl font-bold text-slate-800">Description</h2>
                    </div>
                    <div class="prose prose-slate max-w-none">
                        <p class="text-slate-700 leading-relaxed">{{ $task->description }}</p>
                    </div>
                </div>
            @endif

            @if($totalItems > 0)
                <div class="info-card">
                    <div class="section-header">
                        <div class="section-icon bg-emerald-100 text-emerald-600">
                            <i class="fas fa-check-square"></i>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-slate-800">Checklist</h2>
                            <p class="text-sm text-slate-600">
                                <span id="completedCount">{{ $completedItems }}</span> of <span id="totalCount">{{ $totalItems }}</span> items completed
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($task->items as $item)
                            @php
                                // ✅ disable if needs accept OR not in_progress OR already completed
                                $itemDisabled = $needsAccept || !$canToggle || $item->is_completed;
                            @endphp

                            <div class="checklist-item {{ $item->is_completed ? 'completed' : '' }} {{ $itemDisabled ? 'disabled' : '' }}"
                                 data-item-id="{{ $item->id }}"
                                 data-item-title="{{ e($item->title ?? '') }}">
                                <div class="checklist-checkbox {{ $itemDisabled ? 'disabled' : '' }}"
                                     onclick="{{ !$itemDisabled ? 'confirmChecklistToggle(' . $item->id . ')' : 'return false;' }}">
                                    @if($item->is_completed)
                                        <i class="fas fa-check text-white text-sm"></i>
                                    @endif
                                </div>

                                <span class="flex-1 text-slate-800 {{ $item->is_completed ? 'line-through text-slate-500' : 'font-medium' }}">
                                  {{ $item->title ?? 'No description' }}
                                </span>

                                @if($item->is_completed)
                                    <i class="fas fa-check-circle text-emerald-500"></i>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            {{-- ✅ PROJECT CARD --}}
            <div class="info-card">
                <div class="section-header">
                    <div class="section-icon bg-blue-100 text-blue-600">
                        <i class="fas fa-folder"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Project</h3>
                </div>

                <div class="project-box">
                    <div class="project-name">
                        {{ $projectName }}
                    </div>

                    @if($projectDesc)
                        <div class="project-desc">
                            {{ $projectDesc }}
                        </div>
                    @else
                        <div class="project-desc" style="opacity:.85;">
                            No project description.
                        </div>
                    @endif

                    @if($projectIdDisplay)
                        <div class="project-id">
                            <i class="fas fa-hashtag" style="opacity:.85;"></i>
                            Project ID: {{ $projectIdDisplay }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- ✅ DETAILS CARD --}}
            <div class="info-card">
                <div class="section-header">
                    <div class="section-icon bg-amber-100 text-amber-600">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Details</h3>
                </div>

                <div class="space-y-3">
                    @if($task->due_date)
                        <div class="detail-row">
                            <div class="detail-label">Due Date</div>
                            <div class="detail-value">
                                <i class="fas fa-calendar text-amber-600"></i>
                                <span>{{ \Carbon\Carbon::parse($task->due_date)->format('F d, Y') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="detail-row">
                        <div class="detail-label">Created</div>
                        <div class="detail-value" style="font-weight:800;">
                            <i class="fas fa-clock text-slate-400"></i>
                            <span>{{ $createdAtDisplay }}</span>
                        </div>
                    </div>

                    <div class="detail-row reassigned-row">
                        <div class="detail-label">Reassigned</div>
                        <div class="detail-value">
                            <i class="fas fa-exchange-alt text-indigo-600"></i>
                            <span>
                                {{ $hasReassignInfo ? 'Yes — Reassigned' : 'No' }}
                            </span>
                        </div>

                        @if($hasReassignInfo)
                            <div class="reassigned-note">
                                @if(!empty($task->reassigned_at))
                                    <div>📌 Reassigned at: <strong>{{ \Carbon\Carbon::parse($task->reassigned_at)->format('M d, Y h:i A') }}</strong></div>
                                @endif

                                @if(!empty($task->reassignment_notes))
                                    <div style="margin-top:.35rem;">
                                        📝 Note: {{ $task->reassignment_notes }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value" style="font-weight:800;">
                            <i class="fas fa-sync text-slate-400"></i>
                            <span>{{ $updatedAtDisplay }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-card bg-gradient-to-br from-indigo-50 to-purple-50">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-line text-indigo-600"></i>
                    Quick Stats
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-white rounded-lg p-3 text-center">
                        <div class="text-2xl font-bold text-indigo-600" id="statsTotal">{{ $totalItems }}</div>
                        <div class="text-xs text-slate-600 font-medium">Total Items</div>
                    </div>
                    <div class="bg-white rounded-lg p-3 text-center">
                        <div class="text-2xl font-bold text-emerald-600" id="statsCompleted">{{ $completedItems }}</div>
                        <div class="text-xs text-slate-600 font-medium">Completed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- ✅ ACCEPT MODAL -->
<div id="acceptModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="acceptModalTitle">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-icon"><i class="fas fa-check-circle"></i></div>
            <div class="flex-1">
                <div id="acceptModalTitle" class="modal-title">
                    @if($status === 'reopened')
                        Accept reopened task?
                    @elseif($status === 'reassigned')
                        Accept reassigned task?
                    @else
                        Accept this task?
                    @endif
                </div>
                <div class="modal-note">Once accepted, the button will become “Finish Task”.</div>
            </div>
            <button class="modal-btn modal-btn-secondary" style="padding:0.5rem 0.75rem;" onclick="closeAcceptModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <p class="mt-1">
                Confirm to accept task <strong>#{{ $task->id }}</strong> — <strong>{{ $task->title }}</strong>.
            </p>
            <p id="acceptModalError" class="mt-3" style="display:none; color:#b91c1c; font-weight:800;"></p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-secondary" onclick="closeAcceptModal()" id="acceptCancelBtn">
                Cancel
            </button>
            <button class="modal-btn modal-btn-primary" onclick="acceptTask(event)" id="acceptConfirmBtn">
                <span id="acceptBtnText"><i class="fas fa-check"></i> Accept</span>
            </button>
        </div>
    </div>
</div>

<!-- ✅ FINISH MODAL -->
<div id="finishModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="finishModalTitle">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-icon" style="background:#eef2ff; color:#3730a3;"><i class="fas fa-flag-checkered"></i></div>
            <div class="flex-1">
                <div id="finishModalTitle" class="modal-title">Finish this task?</div>
                <div class="modal-note">This will submit the task for review (status: <strong>in_review</strong>).</div>
            </div>
            <button class="modal-btn modal-btn-secondary" style="padding:0.5rem 0.75rem;" onclick="closeFinishModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <p class="mt-1">
                Confirm to finish task <strong>#{{ $task->id }}</strong> — <strong>{{ $task->title }}</strong>.
            </p>
            <p id="finishModalError" class="mt-3" style="display:none; color:#b91c1c; font-weight:800;"></p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-secondary" onclick="closeFinishModal()" id="finishCancelBtn">
                Cancel
            </button>
            <button class="modal-btn modal-btn-finish" onclick="finishTask(event)" id="finishConfirmBtn">
                <span id="finishBtnText"><i class="fas fa-flag-checkered"></i> Finish</span>
            </button>
        </div>
    </div>
</div>

<!-- ✅ REUSABLE CONFIRM MODAL (CHECKLIST CONFIRM) -->
<div id="confirmModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
  <div class="modal-card big-check-modal">
    <div class="modal-header" style="align-items:center;">
      <!-- Big animated badge -->
      <div class="badge" aria-label="Confirm">
        <svg class="check" viewBox="0 0 120 120" role="img" aria-hidden="true">
          <defs>
            <linearGradient id="confirmGrad" x1="20" y1="20" x2="100" y2="100" gradientUnits="userSpaceOnUse">
              <stop offset="0" stop-color="var(--c1)"></stop>
              <stop offset="1" stop-color="var(--c2)"></stop>
            </linearGradient>
          </defs>
          <circle class="circle" cx="60" cy="60" r="50"></circle>
          <path class="tick" d="M34 62 L52 80 L88 42"></path>
        </svg>
      </div>

      <div class="flex-1">
        <div id="confirmModalTitle" class="modal-title">Confirm?</div>
        <div id="confirmModalNote" class="modal-note"></div>
      </div>

      <button class="modal-btn modal-btn-secondary" style="padding:0.5rem 0.75rem;" onclick="closeConfirmModal()">
        ✕
      </button>
    </div>

    <div class="modal-body">
      <p id="confirmModalMessage" class="mt-1"></p>
      <p id="confirmModalError" class="mt-3" style="display:none; color:#b91c1c; font-weight:800;"></p>
    </div>

    <div class="modal-actions">
      <button class="modal-btn modal-btn-secondary" onclick="closeConfirmModal()" id="confirmCancelBtn">
        Cancel
      </button>

      <button class="modal-btn modal-btn-confirm" id="confirmOkBtn">
        <span id="confirmOkText">Confirm</span>
      </button>
    </div>
  </div>
</div>

<script>
    // ===== Accept Modal =====
    function openAcceptModal(e) {
        if (e) e.preventDefault();
        document.getElementById('acceptModal').classList.add('show');
        const err = document.getElementById('acceptModalError');
        err.style.display = 'none'; err.textContent = '';
        document.body.style.overflow = 'hidden';
    }
    function closeAcceptModal() {
        document.getElementById('acceptModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    // ===== Finish Modal =====
    function openFinishModal(e) {
        if (e) e.preventDefault();
        document.getElementById('finishModal').classList.add('show');
        const err = document.getElementById('finishModalError');
        err.style.display = 'none'; err.textContent = '';
        document.body.style.overflow = 'hidden';
    }
    function closeFinishModal() {
        document.getElementById('finishModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    /* ================= ✅ REUSABLE CONFIRM MODAL JS ================= */
    let __confirmOnOk = null;

    function setConfirmTheme(theme='success'){
        const card = document.querySelector('#confirmModal .big-check-modal');
        if(!card) return;

        const themes = {
            success: { c1:'#22c55e', c2:'#16a34a', ring:'rgba(34,197,94,.35)' },
            warning: { c1:'#f97316', c2:'#ea580c', ring:'rgba(249,115,22,.35)' },
            danger:  { c1:'#ef4444', c2:'#dc2626', ring:'rgba(239,68,68,.35)' },
            info:    { c1:'#3b82f6', c2:'#2563eb', ring:'rgba(59,130,246,.28)' },
            purple:  { c1:'#8b5cf6', c2:'#6d28d9', ring:'rgba(139,92,246,.30)' },
        };
        const t = themes[theme] || themes.success;

        card.style.setProperty('--c1', t.c1);
        card.style.setProperty('--c2', t.c2);
        card.style.setProperty('--ring', t.ring);
    }

    function openConfirmModal({ theme='success', title='Confirm?', message='', note='', okText='Confirm', onOk=null } = {}) {
        setConfirmTheme(theme);

        document.getElementById('confirmModalTitle').textContent = title;
        document.getElementById('confirmModalMessage').innerHTML = message;
        document.getElementById('confirmModalNote').textContent = note;
        document.getElementById('confirmOkText').textContent = okText;

        const err = document.getElementById('confirmModalError');
        err.style.display = 'none';
        err.textContent = '';

        __confirmOnOk = onOk;

        // re-trigger badge animation
        const badge = document.querySelector('#confirmModal .badge');
        if (badge) {
            badge.classList.remove('badge');
            void badge.offsetWidth;
            badge.classList.add('badge');
        }

        document.getElementById('confirmModal').classList.add('show');
        document.body.style.overflow = 'hidden';

        document.getElementById('confirmOkBtn').onclick = async () => {
            try{
                if (typeof __confirmOnOk === 'function') await __confirmOnOk();
                closeConfirmModal();
            }catch(e){
                err.textContent = e?.message || 'Something went wrong.';
                err.style.display = 'block';
            }
        };
    }

    function closeConfirmModal(){
        document.getElementById('confirmModal').classList.remove('show');
        document.body.style.overflow = '';
        __confirmOnOk = null;
    }

    function escapeHtml(str){
        return String(str || '')
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;')
            .replaceAll('"','&quot;')
            .replaceAll("'","&#039;");
    }

    // ✅ called when user clicks checkbox
    function confirmChecklistToggle(itemId){
        const itemEl = document.querySelector(`[data-item-id="${itemId}"]`);
        const title = itemEl?.dataset?.itemTitle || '';

        openConfirmModal({
            theme: 'success',
            title: 'You already finished this task?',
            message: title
                ? `Mark this item as completed: <strong>${escapeHtml(title)}</strong>?`
                : `You already finished this task?`,
            note: 'Once confirmed, this item will be marked done and cannot be unchecked.',
            okText: 'Yes, Mark Done',
            onOk: () => toggleChecklistItem(itemId)
        });
    }

    // Close modals when clicking overlay
    document.addEventListener('click', function(e) {
        const acceptOverlay = document.getElementById('acceptModal');
        if (acceptOverlay.classList.contains('show') && e.target === acceptOverlay) closeAcceptModal();

        const finishOverlay = document.getElementById('finishModal');
        if (finishOverlay.classList.contains('show') && e.target === finishOverlay) closeFinishModal();

        const confirmOverlay = document.getElementById('confirmModal');
        if (confirmOverlay.classList.contains('show') && e.target === confirmOverlay) closeConfirmModal();
    });

    // ESC close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAcceptModal();
            closeFinishModal();
            closeConfirmModal();
        }
    });

    // ✅ Accept task (AJAX)
    function acceptTask(e) {
        if (e) e.preventDefault();

        const confirmBtn = document.getElementById('acceptConfirmBtn');
        const cancelBtn = document.getElementById('acceptCancelBtn');
        const errorEl = document.getElementById('acceptModalError');
        const btnText = document.getElementById('acceptBtnText');

        errorEl.style.display = 'none';
        errorEl.textContent = '';

        confirmBtn.disabled = true;
        cancelBtn.disabled = true;
        btnText.innerHTML = '<span class="spinner" style="width:16px;height:16px;border-width:2px;"></span> Accepting...';

        fetch('{{ route("employee.tasks.accept", $task->id) }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
        })
        .then(async (response) => {
            const contentType = response.headers.get('content-type') || '';
            let data = null;

            if (contentType.includes('application/json')) data = await response.json();
            else data = { success: response.ok };

            if (!response.ok) throw (data || { message: 'Failed to accept task' });
            return data;
        })
        .then((data) => {
            if (data && data.success) {
                location.reload(); // button becomes Finish Task
                return;
            }
            throw (data || { message: 'Failed to accept task' });
        })
        .catch((err) => {
            errorEl.textContent = err?.message || 'An error occurred while accepting the task';
            errorEl.style.display = 'block';

            confirmBtn.disabled = false;
            cancelBtn.disabled = false;
            btnText.innerHTML = '<i class="fas fa-check"></i> Accept';
        });
    }

    // ✅ Finish task (AJAX)
    function finishTask(e) {
        if (e) e.preventDefault();

        const confirmBtn = document.getElementById('finishConfirmBtn');
        const cancelBtn = document.getElementById('finishCancelBtn');
        const errorEl = document.getElementById('finishModalError');
        const btnText = document.getElementById('finishBtnText');

        errorEl.style.display = 'none';
        errorEl.textContent = '';

        confirmBtn.disabled = true;
        cancelBtn.disabled = true;
        btnText.innerHTML = '<span class="spinner" style="width:16px;height:16px;border-width:2px;"></span> Finishing...';

        fetch('{{ route("employee.tasks.finish", $task->id) }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
        })
        .then(async (response) => {
            const contentType = response.headers.get('content-type') || '';
            let data = null;

            if (contentType.includes('application/json')) data = await response.json();
            else data = { success: response.ok };

            if (!response.ok) throw (data || { message: 'Failed to finish task' });
            return data;
        })
        .then((data) => {
            if (data && data.success) {
                location.reload();
                return;
            }
            throw (data || { message: 'Failed to finish task' });
        })
        .catch((err) => {
            errorEl.textContent = err?.message || 'An error occurred while finishing the task';
            errorEl.style.display = 'block';

            confirmBtn.disabled = false;
            cancelBtn.disabled = false;
            btnText.innerHTML = '<i class="fas fa-flag-checkered"></i> Finish';
        });
    }

    // ✅ Toggle Checklist Item (lock after complete, no uncheck)
    function toggleChecklistItem(itemId) {
        const itemElement = document.querySelector(`[data-item-id="${itemId}"]`);
        if (!itemElement) return;

        const checkbox = itemElement.querySelector('.checklist-checkbox');
        if (!checkbox) return;

        checkbox.innerHTML = '<div class="spinner" style="width: 14px; height: 14px; border-width: 2px;"></div>';

        fetch('{{ route("employee.task-items.toggle", ["item" => ":id"]) }}'.replace(':id', itemId), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
        })
        .then(async (response) => {
            const data = await response.json();
            if (!response.ok) throw data;
            return data;
        })
        .then(data => {
            if (!data.success) {
                checkbox.innerHTML = '';
                return;
            }

            const textSpan = itemElement.querySelector('span');
            if (data.is_completed) {
                itemElement.classList.add('completed', 'disabled');
                checkbox.classList.add('disabled');
                checkbox.innerHTML = '<i class="fas fa-check text-white text-sm"></i>';

                if (textSpan) {
                    textSpan.classList.add('line-through', 'text-slate-500');
                    textSpan.classList.remove('font-medium');
                }

                if (!itemElement.querySelector('.fa-check-circle')) {
                    itemElement.insertAdjacentHTML('beforeend', '<i class="fas fa-check-circle text-emerald-500"></i>');
                }
            }

            updateProgress(data.completed_items, data.total_items, data.progress);
        })
        .catch(error => {
            console.error('Error:', error);
            checkbox.innerHTML = '';
        });
    }

    function updateProgress(completed, total, percentage) {
        const pt = document.getElementById('progressText');
        const cc = document.getElementById('completedCount');
        const tc = document.getElementById('totalCount');
        const sc = document.getElementById('statsCompleted');
        const st = document.getElementById('statsTotal');
        const pc = document.getElementById('progressCircle');

        if (pt) pt.textContent = percentage + '%';
        if (cc) cc.textContent = completed;
        if (tc) tc.textContent = total;
        if (sc) sc.textContent = completed;
        if (st) st.textContent = total;

        if (pc) {
            const circumference = 2 * 3.14159 * 40;
            const offset = circumference * (1 - percentage / 100);
            pc.style.strokeDashoffset = offset;
        }
    }
</script>

</x-dashlayout>
