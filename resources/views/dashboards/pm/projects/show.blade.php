<x-dashlayout>

@php
    // ✅ No "use" inside Blade.
    $setHeadRoute = \Illuminate\Support\Facades\Route::has('admin.departments.setHead')
        ? 'admin.departments.setHead'
        : (\Illuminate\Support\Facades\Route::has('departments.setHead') ? 'departments.setHead' : null);

    $attachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.members.attach')
        ? 'admin.departments.members.attach'
        : 'departments.members.attach';

    $detachRoute = \Illuminate\Support\Facades\Route::has('admin.departments.members.detach')
        ? 'admin.departments.members.detach'
        : 'departments.members.detach';

    // ✅ Initials helper (closure). Use as: {{ $initials($user->name ?? '') }}
    $initials = function (?string $name): string {
        $name = trim($name ?? '');
        if ($name === '') return '??';

        $parts = preg_split('/\s+/', $name, -1, PREG_SPLIT_NO_EMPTY);
        $letters = array_map(
            fn($p) => mb_strtoupper(mb_substr($p, 0, 1)),
            array_slice($parts, 0, 2)
        );

        return implode('', $letters) ?: '??';
    };
@endphp

{{-- ✅ FontAwesome for tiny check icons in approval modal --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* ================= FILTER UI ================= */
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
    }

    .filter-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        align-items: center;
    }

    .filter-item { position: relative; }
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

    .filter-item.search input { padding-left: 42px; }
    .filter-item .icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
    }

    @media (max-width: 768px) {
        .filter-row { grid-template-columns: 1fr; }
    }

    /* ================= THEME ================= */
    :root {
        --gradient-ocean: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-sunset: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --gradient-forest: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --gradient-fire: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --gradient-mint: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
        --gradient-purple: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    }

    .page-header {
        background: var(--gradient-ocean);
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

    .stat-card-status { --card-color: #8b5cf6; border-left-color: #8b5cf6; }
    .stat-card-price { --card-color: #3b82f6; border-left-color: #3b82f6; }
    .stat-card-paid { --card-color: #10b981; border-left-color: #10b981; }
    .stat-card-remaining { --card-color: #f59e0b; border-left-color: #f59e0b; }

    .task-card-enhanced {
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        overflow: hidden;
        animation: slideInUp 0.3s ease;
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

    .task-pending { --task-gradient: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); --task-accent: #fbbf24; }
    .task-not_started { --task-gradient: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); --task-accent: #94a3b8; }
    .task-in_progress { --task-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); --task-accent: #3b82f6; }
    .task-in_review { --task-gradient: linear-gradient(135deg, #a855f7 0%, #9333ea 100%); --task-accent: #a855f7; }
    .task-completed { --task-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%); --task-accent: #10b981; }
    .task-reassigned { --task-gradient: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); --task-accent: #6366f1; }
    .task-reopened { --task-gradient: linear-gradient(135deg, #f97316 0%, #ea580c 100%); --task-accent: #f97316; }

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

    .btn-primary { background: var(--gradient-ocean); color: white; }
    .btn-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .btn-warning { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white; }
    .btn-danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; }

    .filter-input {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.875rem;
        background: #f8fafc;
    }
    .filter-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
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

    /* ================= DIALOG MODALS ================= */
    .modal-overlay {
        border-radius: 20px;
        padding: 0;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        background: transparent;
    }
    dialog::backdrop { background: rgba(15,23,42,.55); }

    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
    }

    /* ✅ Add modal should be ~3/4 of screen */
    .modal-3-4 {
        width: 75vw;
        max-width: 1100px;
    }
    @media (max-width: 768px) {
        .modal-3-4 { width: 95vw; }
    }
    .modal-scroll {
        max-height: 75vh;
        overflow-y: auto;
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
        background: var(--gradient-ocean);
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
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .no-results-card {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        border: 2px solid #fbbf24;
    }

    /* ================= ✅ CONFIRM MODAL (REPLACES alert/confirm) ================= */
    .cmodal-overlay{
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,.55);
        display:none;
        align-items:center;
        justify-content:center;
        z-index: 99999;
        padding: 1rem;
    }
    .cmodal-overlay.show{ display:flex; }

    .cmodal-card{
        width: 100%;
        max-width: 520px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 25px 70px rgba(0,0,0,.28);
        overflow:hidden;
        transform: translateY(12px);
        opacity: 0;
        transition: .2s ease;
        --c1:#22c55e; --c2:#16a34a; --ring: rgba(34,197,94,.35);
    }
    .cmodal-overlay.show .cmodal-card{ transform: translateY(0); opacity: 1; }

    .cmodal-head{
        padding: 1.25rem 1.25rem 0.75rem;
        display:flex;
        gap: .9rem;
        align-items:center;
    }
    .cmodal-title{ font-weight: 900; font-size: 1.2rem; color:#0f172a; }
    .cmodal-note{ font-size: .9rem; color:#64748b; margin-top: .15rem; }

    .cmodal-x{
        border:none;
        background:#eef2ff;
        color:#3730a3;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        font-weight: 900;
        cursor:pointer;
    }
    .cmodal-x:hover{ filter: brightness(.98); }

    .cmodal-body{ padding: 0 1.25rem 1.25rem; }

    .cmodal-actions{
        padding: 1rem 1.25rem 1.25rem;
        display:flex;
        justify-content:flex-end;
        gap: .75rem;
        background:#f8fafc;
    }
    .cmodal-btn{
        border:none;
        border-radius: 14px;
        padding: .8rem 1rem;
        font-weight: 900;
        cursor:pointer;
        transition: .2s ease;
    }
    .cmodal-btn:disabled{ opacity:.7; cursor:not-allowed; }
    .cmodal-cancel{ background:#e2e8f0; color:#0f172a; }
    .cmodal-ok{
        background: linear-gradient(135deg, var(--c1), var(--c2));
        color:#fff;
    }
    .cmodal-btn:hover:not(:disabled){ transform: translateY(-1px); }

    .cmodal-badge{
        position:relative;
        width: 84px;
        height: 84px;
        border-radius: 999px;
        display:grid;
        place-items:center;
        flex-shrink:0;
    }
    .cmodal-badge::before{
        content:"";
        position:absolute;
        inset:-18px;
        border-radius: 999px;
        background: radial-gradient(circle, var(--ring), transparent 60%);
        filter: blur(2px);
        opacity:.9;
        animation: cglow .35s ease-out both;
    }
    .cmodal-check{
        width:100%;
        height:100%;
        filter: drop-shadow(0 10px 25px rgba(0,0,0,.25));
        animation: cpop .25s ease-out .25s both;
    }
    .cmodal-circle,.cmodal-tick{ fill:none; stroke-linecap:round; stroke-linejoin:round; }
    .cmodal-circle{
        stroke: url(#cmodalGrad);
        stroke-width: 10;
        stroke-dasharray: 360;
        stroke-dashoffset: 360;
        animation: cdrawCircle .45s ease-out both;
    }
    .cmodal-tick{
        stroke: url(#cmodalGrad);
        stroke-width: 12;
        stroke-dasharray: 100;
        stroke-dashoffset: 100;
        animation: cdrawTick .3s ease-out .25s both;
    }
    @keyframes cdrawCircle{ to{ stroke-dashoffset: 0; } }
    @keyframes cdrawTick{ to{ stroke-dashoffset: 0; } }
    @keyframes cpop{ 0%{transform:scale(.92)} 60%{transform:scale(1.06)} 100%{transform:scale(1)} }
    @keyframes cglow{ from{transform:scale(.9);opacity:0} to{transform:scale(1);opacity:.9} }

    /* ================= ✅ ADD TASK MODAL BEAUTIFY ================= */
    .modal-hero{
        border-radius: 18px;
        padding: 1.25rem 1.25rem 1rem;
        background: var(--gradient-ocean);
        color: white;
        position: relative;
        overflow: hidden;
    }
    .modal-hero::after{
        content:'';
        position:absolute;
        top:-40%;
        right:-20%;
        width:260px;
        height:260px;
        background: rgba(255,255,255,.12);
        border-radius: 50%;
    }
    .modal-hero-title{
        font-size: 1.25rem;
        font-weight: 900;
        letter-spacing: .2px;
        display:flex;
        align-items:center;
        gap:.6rem;
    }
    .modal-hero-sub{
        font-size: .85rem;
        color: rgba(255,255,255,.85);
        margin-top:.25rem;
    }
    .modal-grid{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 768px){
        .modal-grid{ grid-template-columns: 1fr; }
    }
    .field-label{
        font-size: .75rem;
        font-weight: 800;
        color:#475569;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: .35rem;
        display:flex;
        align-items:center;
        gap:.4rem;
    }
    .pill-tip{
        display:inline-flex;
        align-items:center;
        gap:.4rem;
        font-size: .75rem;
        font-weight: 800;
        padding: .45rem .7rem;
        border-radius: 999px;
        background: #eef2ff;
        color:#3730a3;
        border: 1px solid #c7d2fe;
    }
    .checklist-wrap{
        border: 2px dashed #e2e8f0;
        background: #f8fafc;
        border-radius: 16px;
        padding: 1rem;
    }

    /* ================= ✅ PRETTY TOGGLE CHECKLIST (EDIT MODAL) ================= */
    .check-item-row{
        display:flex;
        gap: 12px;
        align-items:center;
        justify-content:space-between;
        padding: .75rem;
        border-radius: 16px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        transition: .2s ease;
    }
    .check-item-row:hover{
        background: #fff;
        border-color: #c7d2fe;
        box-shadow: 0 10px 25px rgba(0,0,0,.06);
        transform: translateY(-1px);
    }

    /* hide real checkbox but keep accessible */
    .tgl-input{
        position:absolute;
        opacity:0;
        width: 1px;
        height: 1px;
        pointer-events:none;
    }

    .tgl-switch{
        width: 54px;
        height: 32px;
        border-radius: 999px;
        background: #e2e8f0;
        border: 2px solid #cbd5e1;
        display:inline-flex;
        align-items:center;
        padding: 3px;
        cursor:pointer;
        transition: .2s ease;
        flex-shrink:0;
        position: relative;
        user-select:none;
    }
    .tgl-dot{
        width: 22px;
        height: 22px;
        border-radius: 999px;
        background:#fff;
        box-shadow: 0 10px 25px rgba(0,0,0,.18);
        transform: translateX(0);
        transition: .2s ease;
    }

    /* checked styles (adjacent sibling) */
    .tgl-input:checked + .tgl-switch{
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        border-color: #22c55e;
        box-shadow: 0 10px 30px rgba(34,197,94,.25);
    }
    .tgl-input:checked + .tgl-switch .tgl-dot{
        transform: translateX(22px);
    }

    .tgl-badge{
        font-size: .75rem;
        font-weight: 900;
        padding: .35rem .65rem;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color:#64748b;
        letter-spacing: .02em;
        min-width: 62px;
        text-align:center;
    }
    .tgl-input:checked ~ .tgl-badge{
        color:#166534;
        border-color:#86efac;
        background: #dcfce7;
    }

    /* ================= ✅ ADDED: BIG LABELS / BADGES / INFO CARDS (WALANG TINANGGAL) ================= */
    .status-badge{
        display:inline-flex;
        align-items:center;
        gap:.45rem;
        padding:.45rem .85rem;
        border-radius:999px;
        font-weight:900;
        font-size:.85rem;
        border:2px solid rgba(255,255,255,.45);
        background: rgba(255,255,255,.22);
        color:#fff;
        letter-spacing:.02em;
        backdrop-filter: blur(6px);
    }
    .marker-pill{
        display:inline-flex;
        align-items:center;
        gap:.45rem;
        padding:.42rem .75rem;
        border-radius:999px;
        font-weight:900;
        font-size:.8rem;
        border:2px solid rgba(255,255,255,.40);
        background: rgba(255,255,255,.20);
        color:#fff;
    }
    .id-badge{
        display:inline-flex;
        align-items:center;
        gap:.45rem;
        padding:.42rem .75rem;
        border-radius:999px;
        font-weight:900;
        font-size:.8rem;
        border:2px solid rgba(255,255,255,.35);
        background: rgba(15,23,42,.22);
        color: rgba(255,255,255,.95);
    }

    .task-desc{
        font-size:.95rem;
        font-weight:800;
        color: rgba(255,255,255,.92);
        line-height:1.35;
        margin-bottom: .9rem;
    }
    .task-desc strong{
        font-weight: 900;
        color: #fff;
    }

    .info-card{
        border-radius:14px;
        padding:.9rem;
        border:2px solid;
        display:flex;
        gap:.75rem;
        align-items:center;
        background:#fff;
    }
    .info-assigned{
        border-color:#cbd5e1;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }
    .info-created{
        border-color:#93c5fd;
        background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    }
    .info-label{
        font-size:.85rem;
        font-weight:900;
        letter-spacing:.02em;
        margin-bottom:.1rem;
    }
    .info-name{
        font-size:1rem;
        font-weight:900;
    }

    .dates-wrap{
        border:2px solid #e2e8f0;
        background:#f8fafc;
        border-radius:14px;
        padding:.9rem;
    }
    .dates-wrap .drow{
        display:flex;
        align-items:center;
        gap:.55rem;
        font-size:.9rem;
        font-weight:800;
        color:#334155;
        margin-bottom:.35rem;
    }
    .dates-wrap .drow strong{
        font-weight:900;
        color:#0f172a;
    }
    .due-highlight{
        border:2px solid #fde68a;
        background: linear-gradient(135deg, #fffbeb 0%, #fff7ed 100%);
        border-radius:12px;
        padding:.55rem .7rem;
        font-weight:900;
        color:#92400e;
        margin-top:.5rem;
    }

    /* ================= ✅ NEW: APPROVE/DECLINE DETAILS MODAL ================= */
    .apmodal-card{
        width: 100%;
        max-width: 980px;
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 25px 80px rgba(0,0,0,.32);
        overflow: hidden;
        transform: translateY(14px);
        opacity: 0;
        transition: .2s ease;
    }
    .cmodal-overlay.show .apmodal-card{ transform: translateY(0); opacity: 1; }

    .apmodal-hero{
        padding: 1.25rem 1.25rem 1rem;
        background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .apmodal-hero::after{
        content:'';
        position:absolute;
        top:-55%;
        right:-18%;
        width:320px;
        height:320px;
        border-radius: 999px;
        background: rgba(255,255,255,.12);
    }
    .apmodal-title{
        font-weight: 900;
        font-size: 1.25rem;
        display:flex;
        align-items:center;
        gap:.6rem;
        position: relative;
        z-index: 1;
    }
    .apmodal-sub{
        margin-top:.25rem;
        font-size:.9rem;
        color: rgba(255,255,255,.88);
        position: relative;
        z-index: 1;
    }

    .apmodal-body{
        padding: 1.25rem;
        max-height: 70vh;
        overflow: auto;
        background: #fff;
    }
    .apmodal-grid{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 900px){
        .apmodal-grid{ grid-template-columns: 1fr; }
    }
    .apbox{
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 16px;
        padding: .9rem;
    }
    .aplabel{
        font-size: .72rem;
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: .3rem;
    }
    .apval{
        font-weight: 900;
        color: #0f172a;
        line-height: 1.25;
        display:flex;
        gap:.5rem;
        align-items:flex-start;
        flex-wrap: wrap;
    }
    .apchip{
        display:inline-flex;
        align-items:center;
        gap:.45rem;
        padding:.4rem .7rem;
        border-radius: 999px;
        border: 2px solid rgba(15,23,42,.08);
        background: rgba(255,255,255,.75);
        font-weight: 900;
        font-size: .78rem;
        color:#334155;
    }

    .apchecklist{
        margin-top: 12px;
        border: 2px dashed #e2e8f0;
        background: #f8fafc;
        border-radius: 18px;
        padding: 1rem;
    }
    .apcheck-title{
        font-weight: 900;
        color: #0f172a;
        margin-bottom: .6rem;
        display:flex;
        align-items:center;
        gap:.55rem;
    }
    .apitem{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap: 12px;
        padding: .75rem .85rem;
        border-radius: 14px;
        background: #fff;
        border: 2px solid #e2e8f0;
        margin-bottom: .6rem;
    }
    .apitem:last-child{ margin-bottom: 0; }
    .apitem-left{
        display:flex;
        align-items:flex-start;
        gap: 10px;
        flex: 1;
        min-width: 0;
    }
    .apmini-box{
        width: 22px;
        height: 22px;
        border-radius: 8px;
        border: 2px solid #cbd5e1;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink: 0;
        margin-top: 2px;
        background: #fff;
    }
    .apitem.done .apmini-box{
        border-color:#22c55e;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color:#fff;
    }
    .apitem-title{
        font-weight: 900;
        color:#0f172a;
        font-size: .95rem;
        line-height: 1.25;
        word-break: break-word;
    }
    .apitem-icon{
        width: 28px;
        height: 28px;
        border-radius: 999px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        border: 2px solid #e2e8f0;
        background:#f8fafc;
        color:#64748b;
        margin-top: 0;
    }
    .apitem.done .apitem-icon{
        border-color:#86efac;
        background:#dcfce7;
        color:#166534;
    }

    .apmodal-actions{
        padding: 1rem 1.25rem 1.25rem;
        display:flex;
        justify-content:flex-end;
        gap: .75rem;
        background: #f8fafc;
        border-top: 2px solid #e2e8f0;
    }
    .apbtn{
        border:none;
        border-radius: 16px;
        padding: .85rem 1.05rem;
        font-weight: 900;
        cursor:pointer;
        transition:.2s ease;
        display:inline-flex;
        align-items:center;
        gap:.55rem;
    }
    .apbtn:disabled{ opacity:.65; cursor:not-allowed; }
    .apbtn:hover:not(:disabled){ transform: translateY(-1px); }
    .apbtn-cancel{ background:#e2e8f0; color:#0f172a; }
    .apbtn-decline{ background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color:#fff; }
    .apbtn-approve{ background: linear-gradient(135deg, #10b981 0%, #059669 100%); color:#fff; }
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
                <button onclick="teamModal.showModal()" class="action-btn btn-primary">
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

                <a href="{{ $backRoute }}" class="action-btn bg-white text-purple-600 hover:bg-purple-50">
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
            <button onclick="addTaskModal.showModal()" class="action-btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Task
            </button>
        </div>

        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-item search">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="taskSearch" placeholder="Search tasks">
                </div>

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

                <div class="filter-item">
                    <select id="employeeFilter">
                        <option value="">Filter Employee</option>
                        <option value="unassigned">Unassigned</option>
                        @foreach($teamMembers as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div id="noResults" class="hidden no-results-card mb-6">
            <svg class="w-16 h-16 mx-auto mb-3 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-lg font-semibold text-yellow-800">No tasks found</p>
            <p class="text-sm text-yellow-600">Try adjusting your filters</p>
        </div>

        <div id="taskContainer" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 max-h-[750px] overflow-y-auto pr-2 mt-5">
            @foreach($project->tasks as $task)
            <div class="task-card-enhanced task-{{ $task->status }}"
                 data-status="{{ $task->status }}"
                 data-title="{{ strtolower($task->title) }}"
                 data-description="{{ strtolower($task->description) }}"
                 data-assigned="{{ $task->assigned_to_id ?? '' }}">

                <div class="task-header-gradient">
                    <div class="flex justify-between items-start mb-3">
                        <h5 class="font-bold text-lg flex-1 pr-2">{{ $task->title }}</h5>

                        <div class="flex gap-2">
                            <button type="button"
                                    onclick="editTaskModal{{ $task->id }}.showModal()"
                                    class="text-white/90 hover:text-white text-xs underline">
                                Edit
                            </button>

                            {{-- ✅ DELETE (confirm modal) --}}
                            <form id="deleteTaskForm{{ $task->id }}" method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                                @csrf @method('DELETE')
                                <button type="button" class="text-white/90 hover:text-white text-xs"
                                        onclick="confirmAction({
                                            theme: 'danger',
                                            title: 'Delete task?',
                                            message: 'This will permanently delete <strong>#{{ $task->id }}</strong> — <strong>{{ addslashes($task->title) }}</strong>.',
                                            note: 'This action cannot be undone.',
                                            okText: 'Delete',
                                            formId: 'deleteTaskForm{{ $task->id }}'
                                        })">
                                    ✕
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="task-desc">
                        <strong>Task Description:</strong> {{ $task->description }}
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="status-badge">
                            📌 {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>

                        @if($task->previous_owner_id || $task->reassigned_by_id || $task->reassigned_at || $task->reassignment_notes)
                            <span class="marker-pill">
                                🔁 Reassigned
                            </span>
                        @endif

                        <span class="id-badge">
                            🧾 TVPH-TASK: {{ $task->id }}
                        </span>
                    </div>
                </div>

                <div class="p-6 space-y-4">

                    {{-- ✅ APPROVE & COMPLETE (NOW: OPEN DETAILS MODAL WITH APPROVE/DECLINE) --}}
                    @if($task->status === 'in_review')
                        @php
                            $approveRoute = match(auth()->user()->role) {
                                'ADMIN' => 'admin.tasks.approve',
                                'EXECUTIVES' => 'executive.tasks.approve',
                                'PROJECT_MANAGER' => 'pm.tasks.approve',
                                default => 'admin.tasks.approve'
                            };

                            // ✅ Decline route fallback (you can adjust route names if needed)
                            // Priority:
                            // 1) *.tasks.decline
                            // 2) *.tasks.reject
                            // 3) admin.tasks.reopen (fallback) — should set status to reopened in controller
                            $rolePrefix = match(auth()->user()->role) {
                                'ADMIN' => 'admin',
                                'EXECUTIVES' => 'executive',
                                'PROJECT_MANAGER' => 'pm',
                                default => 'admin'
                            };

                            $declineCandidate1 = $rolePrefix . '.tasks.decline';
                            $declineCandidate2 = $rolePrefix . '.tasks.reject';

                            $declineRouteName = \Illuminate\Support\Facades\Route::has($declineCandidate1)
                                ? $declineCandidate1
                                : (\Illuminate\Support\Facades\Route::has($declineCandidate2)
                                    ? $declineCandidate2
                                    : (\Illuminate\Support\Facades\Route::has('admin.tasks.reopen') ? 'admin.tasks.reopen' : null)
                                );
                        @endphp

                        {{-- hidden approve form (real submit) --}}
                        <form id="approveForm{{ $task->id }}" method="POST" action="{{ route($approveRoute, $task) }}" class="hidden">
                            @csrf @method('PUT')
                        </form>

                        {{-- hidden decline form (real submit) --}}
                        @if($declineRouteName)
                            <form id="declineForm{{ $task->id }}" method="POST" action="{{ route($declineRouteName, $task) }}" class="hidden">
                                @csrf @method('PUT')
                            </form>
                        @endif

                        {{-- button opens detailed modal --}}
                        <button type="button"
                                class="action-btn btn-success w-full justify-center text-sm"
                                onclick="openApproveModal({{ $task->id }})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Approve & Complete
                        </button>

                        {{-- ✅ TEMPLATE: details injected into modal --}}
                        <template id="approveDetailsTpl{{ $task->id }}">
                            <div class="space-y-3">
                                <div class="apmodal-grid">
                                    <div class="apbox">
                                        <div class="aplabel">Task</div>
                                        <div class="apval">
                                            <span class="apchip">🧾 #{{ $task->id }}</span>
                                            <span class="apchip">📌 {{ ucfirst(str_replace('_',' ',$task->status)) }}</span>
                                            @if(!empty($task->priority))
                                                <span class="apchip">🚩 {{ ucfirst(str_replace('_',' ',$task->priority)) }}</span>
                                            @endif
                                            @if(!empty($task->progress))
                                                <span class="apchip">📈 {{ $task->progress }}%</span>
                                            @endif
                                        </div>
                                        <div class="apval" style="margin-top:.55rem;">
                                            <span style="font-size:1.05rem;">{{ $task->title }}</span>
                                        </div>
                                    </div>

                                    <div class="apbox">
                                        <div class="aplabel">Project</div>
                                        <div class="apval">
                                            <span class="apchip">📁 {{ $project->name }}</span>
                                            @if(!empty($project->status))
                                                <span class="apchip">✅ {{ ucfirst($project->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="apbox">
                                    <div class="aplabel">Description</div>
                                    <div class="apval" style="font-weight:800; color:#334155;">
                                        {{ $task->description ?: '—' }}
                                    </div>
                                </div>

                                <div class="apmodal-grid">
                                    <div class="apbox">
                                        <div class="aplabel">Assigned To</div>
                                        <div class="apval">
                                            👤 {{ $task->assignedTo->name ?? 'Unassigned' }}
                                        </div>
                                    </div>

                                    <div class="apbox">
                                        <div class="aplabel">Created By</div>
                                        <div class="apval">
                                            🧾 {{ $task->createdBy->name ?? '—' }}
                                        </div>
                                    </div>

                                    <div class="apbox">
                                        <div class="aplabel">Due Date</div>
                                        <div class="apval">
                                            ⏰ {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Not set' }}
                                        </div>
                                    </div>

                                    <div class="apbox">
                                        <div class="aplabel">Timeline</div>
                                        <div class="apval" style="font-weight:800; color:#334155;">
                                            <div style="display:flex; flex-direction:column; gap:.35rem;">
                                                <div>📝 Created: <strong>{{ $task->created_at ? $task->created_at->format('M d, Y h:i A') : '—' }}</strong></div>
                                                @if($task->started_at)
                                                    <div>▶️ Started: <strong>{{ \Carbon\Carbon::parse($task->started_at)->format('M d, Y h:i A') }}</strong></div>
                                                @endif
                                                @if($task->finished_at)
                                                    <div>✅ Finished: <strong>{{ \Carbon\Carbon::parse($task->finished_at)->format('M d, Y h:i A') }}</strong></div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($task->previous_owner_id || $task->reassigned_by_id || $task->reassigned_at || $task->reassignment_notes)
                                    <div class="apbox" style="border-color:#c7d2fe; background:linear-gradient(135deg,#eef2ff 0%, #fff 100%);">
                                        <div class="aplabel">Reassignment</div>
                                        <div class="apval">
                                            🔁 This task was reassigned.
                                            @if($task->reassigned_at)
                                                <span class="apchip">📅 {{ \Carbon\Carbon::parse($task->reassigned_at)->format('M d, Y h:i A') }}</span>
                                            @endif
                                        </div>
                                        @if($task->reassignment_notes)
                                            <div style="margin-top:.55rem; font-weight:800; color:#334155;">
                                                📝 Note: {{ $task->reassignment_notes }}
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if($task->items && $task->items->count() > 0)
                                    <div class="apchecklist">
                                        <div class="apcheck-title">
                                            <i class="fa-solid fa-list-check"></i>
                                            Checklist Items
                                        </div>

                                        @foreach($task->items as $it)
                                            <div class="apitem {{ $it->is_completed ? 'done' : '' }}">
                                                <div class="apitem-left">
                                                    <div class="apmini-box">
                                                        @if($it->is_completed)
                                                            <i class="fa-solid fa-check" style="font-size:.75rem;"></i>
                                                        @endif
                                                    </div>
                                                    <div class="apitem-title">
                                                        {{ $it->title ?? 'No title' }}
                                                    </div>
                                                </div>

                                                {{-- ✅ tiny icon at side (like fa-check near top of text, small) --}}
                                                <div class="apitem-icon" title="{{ $it->is_completed ? 'Done' : 'Todo' }}">
                                                    @if($it->is_completed)
                                                        <i class="fa-solid fa-check" style="font-size:.8rem;"></i>
                                                    @else
                                                        <i class="fa-regular fa-circle" style="font-size:.8rem;"></i>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="apbox">
                                        <div class="aplabel">Checklist</div>
                                        <div class="apval" style="font-weight:800; color:#334155;">No checklist items.</div>
                                    </div>
                                @endif

                                @if(!$declineRouteName)
                                    <div class="apbox" style="border-color:#fecaca; background:linear-gradient(135deg,#fff1f2 0%, #fff 100%);">
                                        <div class="aplabel">Decline Note</div>
                                        <div class="apval" style="font-weight:800; color:#7f1d1d;">
                                            Decline route not found. Please add a route like
                                            <span class="apchip">admin.tasks.decline</span> or <span class="apchip">admin.tasks.reject</span>
                                            (or allow <span class="apchip">admin.tasks.reopen</span> to handle in_review).
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </template>
                    @endif

                    {{-- ✅ REOPEN (confirm modal) --}}
                    @if($task->status === 'completed')
                        <form id="reopenForm{{ $task->id }}" method="POST" action="{{ route('admin.tasks.reopen', $task) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="button"
                                    class="action-btn btn-warning w-full justify-center text-sm"
                                    onclick="confirmAction({
                                        theme: 'warning',
                                        title: 'Reopen task?',
                                        message: 'Reopen task <strong>#{{ $task->id }}</strong> — <strong>{{ addslashes($task->title) }}</strong>?',
                                        note: 'Task will move out of completed status.',
                                        okText: 'Reopen',
                                        formId: 'reopenForm{{ $task->id }}'
                                    })">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reopen Task
                            </button>
                        </form>
                    @endif

                    {{-- ✅ Reassignment Info (SHOULD STAY even if completed) --}}
                    @if($task->previous_owner_id || $task->reassigned_by_id || $task->reassigned_at || $task->reassignment_notes)
                        <div class="reassignment-block">

                            @if($task->previousOwner)
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
                                        {{ $initials($task->previousOwner->name ?? '') }}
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
                                        {{ $initials($task->assignedTo->name ?? '') }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs text-indigo-600 font-semibold">📥 To</p>
                                        <p class="text-sm font-bold text-indigo-700">{{ $task->assignedTo->name }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($task->reassignedBy || $task->reassigned_at)
                                <div class="mt-2 pt-2 border-t border-indigo-200">
                                    <p class="text-xs text-indigo-600">
                                        @if($task->reassignedBy)
                                            By <span class="font-semibold">{{ $task->reassignedBy->name }}</span>
                                        @else
                                            <span class="font-semibold">Reassignment Logged</span>
                                        @endif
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

                            @if($task->status === 'completed')
                                <div class="mt-3 p-3 rounded-xl bg-white/70 border border-indigo-200">
                                    <p class="text-xs font-extrabold text-indigo-700">
                                        ✅ Completed but was REASSIGNED
                                    </p>
                                    <p class="text-xs text-indigo-600 mt-1">
                                        Marker: This task was reassigned to
                                        <span class="font-semibold">{{ $task->assignedTo->name ?? 'the current assignee' }}</span>
                                        @if($task->reassigned_at)
                                            on <span class="font-semibold">{{ \Carbon\Carbon::parse($task->reassigned_at)->format('M d, Y h:i A') }}</span>
                                        @endif
                                        — for tracking purposes.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Reopened Info --}}
                    @if($task->reopened_by_id)
                        <div class="reopened-block">
                            <div class="flex items-center gap-3">
                                <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #f97316 0%, #fb923c 100%);">
                                    {{ $initials($task->reopenedBy->name ?? '') }}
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

                    {{-- ✅ Regular Assigned To (ONLY if NOT reassigned) --}}
                    @if(
                        $task->assignedTo &&
                        !($task->previous_owner_id || $task->reassigned_by_id || $task->reassigned_at || $task->reassignment_notes)
                    )
                        <div class="info-card info-assigned">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #64748b 0%, #94a3b8 100%);">
                                {{ $initials($task->assignedTo->name ?? '') }}
                            </div>
                            <div>
                                <p class="info-label text-slate-700">👤 Assigned to</p>
                                <p class="info-name text-slate-900">{{ $task->assignedTo->name }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Created By --}}
                    @if($task->createdBy)
                        <div class="info-card info-created">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">
                                {{ $initials($task->createdBy->name ?? '') }}
                            </div>
                            <div>
                                <p class="info-label text-blue-700">🧾 Created by</p>
                                <p class="info-name text-blue-900">{{ $task->createdBy->name }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Approved By --}}
                    @if($task->status === 'completed' && $task->approvedBy)
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg border-2 border-green-200">
                            <div class="user-avatar" style="--avatar-bg: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                {{ $initials($task->approvedBy->name ?? '') }}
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

                    {{-- ✅ Dates (boxed + bigger labels) --}}
                    <div class="dates-wrap">
                        <div class="drow">
                            <span>📝</span>
                            <span><strong>Assigned:</strong> {{ $task->created_at ? $task->created_at->format('M d, Y h:i A') : '—' }}</span>
                        </div>

                        @if($task->started_at)
                            <div class="drow">
                                <span>▶️</span>
                                <span><strong>Started:</strong> {{ \Carbon\Carbon::parse($task->started_at)->format('M d, Y h:i A') }}</span>
                            </div>
                        @endif

                        @if($task->finished_at)
                            <div class="drow">
                                <span>✅</span>
                                <span><strong>Finished:</strong> {{ \Carbon\Carbon::parse($task->finished_at)->format('M d, Y h:i A') }}</span>
                            </div>
                        @endif

                        <div class="due-highlight">
                            ⏰ Due: {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y h:i A') : 'Not set' }}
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

    {{-- ================= ✅ BEAUTIFIED ADD TASK MODAL (3/4 SCREEN) ================= --}}
    <dialog id="addTaskModal" class="modal-overlay modal-3-4">
        <form method="POST"
              action="{{ route('admin.projects.tasks.store',$project) }}"
              class="modal-content modal-scroll space-y-5">
            @csrf

            <div class="modal-hero">
                <div class="modal-hero-title">
                    <span>➕</span> Add New Task
                    <span class="pill-tip">Quick Create</span>
                </div>
                <div class="modal-hero-sub">Fill out the details below. You can add checklist items too.</div>
            </div>

            <div>
                <div class="field-label mt-3">📝 Task Title</div>
                <input name="title" required placeholder="e.g. Install signage, Prepare design files..." class="filter-input w-full">
            </div>

            <div>
                <div class="field-label mt-3">🗒️ Description</div>
                <textarea name="description" rows="3" class="filter-input w-full" placeholder="Optional notes / instructions..."></textarea>
            </div>

            <div class="modal-grid">
                <div>
                    <div class="field-label">📅 Due Date</div>
                    <input type="date" name="due_date" class="filter-input w-full">
                </div>

                <div>
                    <div class="field-label">👤 Assign To</div>
                    <select name="assigned_to_id" class="filter-input w-full">
                        <option value="">Unassigned</option>
                        @foreach($teamMembers as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="field-label">📌 Status</div>
                    <select name="status" class="filter-input w-full">
                        <option value="pending">Pending</option>
                    </select>
                </div>

                <div>
                    <div class="field-label">🚩 Priority</div>
                    <select name="priority" class="filter-input w-full">
                        <option value="not_priority">Not Priority</option>
                        <option value="priority">Priority</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
            </div>

            <div class="checklist-wrap mt-5">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <p class="text-sm font-extrabold text-slate-700">📋 Checklist (Sub-tasks)</p>
                    <span class="text-xs text-slate-500 font-semibold">Add at least 1 if needed</span>
                </div>

                <div x-data="{ items: [''] }" class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex gap-2 items-center">
                            <input type="text"
                                   :name="'checklist_items[' + index + ']'"
                                   x-model="items[index]"
                                   class="filter-input flex-1"
                                   placeholder="Checklist item...">
                            <button type="button"
                                    class="px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-bold"
                                    @click="items.splice(index, 1)"
                                    x-show="items.length > 1">
                                Remove
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            class="text-sm text-blue-600 hover:text-blue-700 font-extrabold"
                            @click="items.push('')">
                        + Add checklist item
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="addTaskModal.close()"
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-extrabold text-sm">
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
<dialog id="editTaskModal{{ $task->id }}" class="modal-overlay modal-3-4">
    <form method="POST"
          action="{{ route('admin.tasks.update',$task) }}"
          class="modal-content modal-scroll space-y-5"
          autocomplete="off">
        @csrf
        @method('PUT')

        <div class="modal-hero">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="modal-hero-title">
                        <span>✏️</span> Edit Task
                        <span class="pill-tip">#{{ $task->id }}</span>
                    </div>
                    <div class="modal-hero-sub">
                        Update details, reassignment, and checklist items. (Design only)
                    </div>
                </div>

                <button type="button"
                        onclick="editTaskModal{{ $task->id }}.close()"
                        class="px-3 py-2 bg-white/20 hover:bg-white/30 rounded-xl font-extrabold text-white">
                    ✕
                </button>
            </div>
        </div>

        <div class="space-y-3">
            <div>
                <div class="field-label mt-3">📝 Task Title</div>
                <input name="title" value="{{ $task->title }}" class="filter-input w-full">
            </div>

            <div>
                <div class="field-label">🗒️ Description</div>
                <textarea name="description" rows="3" class="filter-input w-full">{{ $task->description }}</textarea>
            </div>
        </div>

        <div class="modal-grid">
            <div>
                <div class="field-label">📅 Due Date</div>
                <input type="date"
                       name="due_date"
                       value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}"
                       class="filter-input w-full">
            </div>

            <div>
                <div class="field-label">📌 Status</div>
                <select name="status" class="filter-input w-full">
                    @foreach(['pending','not_started','in_progress','in_review','completed','reassigned','reopened'] as $s)
                        <option value="{{ $s }}" @selected($task->status==$s)>
                            {{ ucfirst(str_replace('_',' ',$s)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="field-label">🚩 Priority</div>
                <select name="priority" class="filter-input w-full">
                    @foreach(['not_priority','priority','urgent'] as $p)
                        <option value="{{ $p }}" @selected($task->priority==$p)>
                            {{ ucfirst(str_replace('_', ' ', $p)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="field-label">👤 Reassign To (Optional)</div>
                <select name="assigned_to_id"
                        class="filter-input w-full"
                        onchange="handleReassignment(this, '{{ $task->assigned_to_id }}', {{ $task->id }})">
                    <option value="">Unassigned</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected($task->assigned_to_id==$member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>

                <input type="hidden" name="previous_owner_id" value="{{ $task->assigned_to_id }}">
            </div>
        </div>

        <div id="reassignmentNotesField{{ $task->id }}" style="display: none;" class="reassignment-block">
            <label class="text-sm font-semibold text-indigo-700 block mb-2">💡 Reason for Reassignment</label>
            <textarea name="reassignment_notes"
                      rows="2"
                      class="filter-input w-full"
                      placeholder="Why is this task being reassigned?">{{ $task->reassignment_notes }}</textarea>
            <p class="text-xs text-indigo-600 mt-1">This note will be visible to the new assignee</p>
        </div>

        <div class="checklist-wrap ">
            <div class="flex items-center justify-between gap-3 mb-3 ">
                <p class="text-sm font-extrabold text-slate-700">📋 Checklist</p>
                <span class="text-xs text-slate-500 font-semibold">Toggle to complete</span>
            </div>

            <div class="space-y-2">
                @foreach($task->items as $item)
                    <div class="check-item-row">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="checklist_completed[{{ $item->id }}]"
                                    value="1"
                                    {{ $item->is_completed ? 'checked' : '' }}
                                    class="tgl-input"
                                />
                                <span class="tgl-switch" aria-hidden="true">
                                    <span class="tgl-dot"></span>
                                </span>
                            </label>

                            <div class="flex-1 min-w-0">
                                <input
                                    name="update_checklist[{{ $item->id }}]"
                                    value="{{ $item->title }}"
                                    class="filter-input w-full"
                                />
                            </div>
                        </div>

                        <span class="tgl-badge">
                            {{ $item->is_completed ? 'Done' : 'Todo' }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4" x-data="{ items:[''] }">
                <template x-for="(item,index) in items" :key="index">
                    <input
                        :name="'new_checklist['+index+']'"
                        class="filter-input w-full mt-2"
                        placeholder="New checklist item"
                    >
                </template>

                <button type="button"
                        @click="items.push('')"
                        class="text-sm text-blue-600 hover:text-blue-700 font-semibold mt-2">
                    + Add checklist item
                </button>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="button"
                    onclick="editTaskModal{{ $task->id }}.close()"
                    class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-extrabold text-sm">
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
                            {{ $initials($member->name ?? '') }}
                        </div>
                        <span class="font-semibold text-slate-700">{{ $member->name }}</span>
                    </div>

                    <form id="removeMemberForm{{ $member->id }}" method="POST" action="{{ route('admin.projects.team.remove', [$project, $member]) }}">
                        @csrf @method('DELETE')
                        <button type="button" class="text-red-500 hover:text-red-700 text-sm font-semibold"
                                onclick="confirmAction({
                                    theme: 'danger',
                                    title: 'Remove member?',
                                    message: 'Remove <strong>{{ addslashes($member->name) }}</strong> from this project team?',
                                    note: 'They will lose access to this project tasks.',
                                    okText: 'Remove',
                                    formId: 'removeMemberForm{{ $member->id }}'
                                })">
                            Remove
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('admin.projects.team.add', $project) }}" class="pt-4 space-y-4 border-t">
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

    {{-- ================= ✅ CONFIRM MODAL HTML (existing) ================= --}}
    <div id="confirmModal" class="cmodal-overlay" role="dialog" aria-modal="true" aria-labelledby="cmodalTitle">
        <div class="cmodal-card">
            <div class="cmodal-head">
                <div class="cmodal-badge" aria-label="Confirm">
                    <svg class="cmodal-check" viewBox="0 0 120 120" role="img" aria-hidden="true">
                        <defs>
                            <linearGradient id="cmodalGrad" x1="20" y1="20" x2="100" y2="100" gradientUnits="userSpaceOnUse">
                                <stop offset="0" stop-color="var(--c1)"></stop>
                                <stop offset="1" stop-color="var(--c2)"></stop>
                            </linearGradient>
                        </defs>
                        <circle class="cmodal-circle" cx="60" cy="60" r="50"></circle>
                        <path class="cmodal-tick" d="M34 62 L52 80 L88 42"></path>
                    </svg>
                </div>

                <div class="flex-1">
                    <div id="cmodalTitle" class="cmodal-title">Confirm?</div>
                    <div id="cmodalNote" class="cmodal-note"></div>
                </div>

                <button class="cmodal-x" type="button" onclick="closeConfirmModal()">✕</button>
            </div>

            <div class="cmodal-body">
                <p id="cmodalMsg" class="text-slate-700"></p>
            </div>

            <div class="cmodal-actions">
                <button type="button" class="cmodal-btn cmodal-cancel" onclick="closeConfirmModal()">
                    Cancel
                </button>
                <button type="button" class="cmodal-btn cmodal-ok" id="cmodalOkBtn">
                    <span id="cmodalOkText">Confirm</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ================= ✅ NEW: APPROVE/DECLINE DETAILS MODAL ================= --}}
    <div id="approveModal" class="cmodal-overlay" role="dialog" aria-modal="true" aria-labelledby="approveModalTitle">
        <div class="apmodal-card">
            <div class="apmodal-hero">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div id="approveModalTitle" class="apmodal-title">
                            <span>✅</span> Approve this task for completion?
                        </div>
                        <div class="apmodal-sub">
                            Review all details below. You can Approve (complete) or Decline (reopen).
                        </div>
                    </div>
                    <button type="button" onclick="closeApproveModal()"
                            class="px-3 py-2 bg-white/20 hover:bg-white/30 rounded-xl font-extrabold text-white">
                        ✕
                    </button>
                </div>
            </div>

            <div id="approveModalBody" class="apmodal-body">
                {{-- injected via JS --}}
            </div>

            <div class="apmodal-actions">
                <button type="button" class="apbtn apbtn-cancel" onclick="closeApproveModal()">
                    Cancel
                </button>
                <button type="button" class="apbtn apbtn-decline" id="approveModalDeclineBtn">
                    <i class="fa-solid fa-rotate-left"></i>
                    Decline (Reopen)
                </button>
                <button type="button" class="apbtn apbtn-approve" id="approveModalApproveBtn">
                    <i class="fa-solid fa-check"></i>
                    Approve & Complete
                </button>
            </div>
        </div>
    </div>

</main>

<script src="//unpkg.com/alpinejs" defer></script>

<script>
/* ================= ✅ CONFIRM MODAL JS (existing) ================= */
let __confirmFormId = null;

function confirmAction({ theme='success', title='Confirm?', message='', note='', okText='Confirm', formId=null } = {}) {
    const overlay = document.getElementById('confirmModal');
    const card = overlay.querySelector('.cmodal-card');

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

    document.getElementById('cmodalTitle').textContent = title;
    document.getElementById('cmodalMsg').innerHTML = message;
    document.getElementById('cmodalNote').textContent = note;
    document.getElementById('cmodalOkText').textContent = okText;

    const badge = overlay.querySelector('.cmodal-badge');
    badge.classList.remove('cmodal-badge');
    void badge.offsetWidth;
    badge.classList.add('cmodal-badge');

    __confirmFormId = formId;

    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';

    document.getElementById('cmodalOkBtn').onclick = () => {
        if (__confirmFormId) {
            const f = document.getElementById(__confirmFormId);
            if (f) f.submit();
        }
        closeConfirmModal();
    };
}

function closeConfirmModal(){
    const overlay = document.getElementById('confirmModal');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
    __confirmFormId = null;
}

/* ================= ✅ NEW: APPROVE MODAL JS ================= */
let __approveTaskId = null;

function openApproveModal(taskId){
    const overlay = document.getElementById('approveModal');
    const body = document.getElementById('approveModalBody');

    const tpl = document.getElementById('approveDetailsTpl' + taskId);
    body.innerHTML = tpl ? tpl.innerHTML : '<div class="apbox"><div class="aplabel">Details</div><div class="apval">No details found.</div></div>';

    __approveTaskId = taskId;

    const approveBtn = document.getElementById('approveModalApproveBtn');
    const declineBtn = document.getElementById('approveModalDeclineBtn');

    // Approve -> submit approve form
    approveBtn.disabled = false;
    approveBtn.onclick = () => {
        const f = document.getElementById('approveForm' + taskId);
        if (f) f.submit();
        closeApproveModal();
    };

    // Decline -> submit decline form (set to reopened)
    const declineForm = document.getElementById('declineForm' + taskId);
    if (declineForm) {
        declineBtn.disabled = false;
        declineBtn.onclick = () => {
            declineForm.submit();
            closeApproveModal();
        };
    } else {
        declineBtn.disabled = true;
        declineBtn.onclick = null;
    }

    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeApproveModal(){
    const overlay = document.getElementById('approveModal');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
    __approveTaskId = null;
}

/* overlay click close */
document.addEventListener('click', (e) => {
    const c1 = document.getElementById('confirmModal');
    if (c1.classList.contains('show') && e.target === c1) closeConfirmModal();

    const c2 = document.getElementById('approveModal');
    if (c2.classList.contains('show') && e.target === c2) closeApproveModal();
});

/* ESC close */
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeConfirmModal();
        closeApproveModal();
    }
});

/* ================= EXISTING JS ================= */
function handleReassignment(selectElement, originalAssignedTo, taskId) {
    const form = selectElement.closest('form');
    const statusSelect = form.querySelector('select[name="status"]');
    const newAssignedTo = selectElement.value;
    const notesField = document.getElementById('reassignmentNotesField' + taskId);

    if (originalAssignedTo && originalAssignedTo !== newAssignedTo) {
        statusSelect.value = 'reassigned';
        if (notesField) notesField.style.display = 'block';
    } else {
        if (notesField) notesField.style.display = 'none';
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
            const matchesStatus = selectedStatus === '' ? status !== 'completed' : status === selectedStatus;
            const matchesEmployee =
                selectedEmployee === '' ? true :
                selectedEmployee === 'unassigned' ? assigned === '' :
                assigned === selectedEmployee;

            const shouldShow = matchesSearch && matchesStatus && matchesEmployee;

            card.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        if (visibleCount === 0) noResults.classList.remove('hidden');
        else noResults.classList.add('hidden');
    }

    searchInput.addEventListener('input', filterTasks);
    statusFilter.addEventListener('change', filterTasks);
    employeeFilter.addEventListener('change', filterTasks);

    filterTasks();
});
</script>

</x-dashlayout>
