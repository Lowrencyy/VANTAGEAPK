
<div class="col-span-1">
    <!-- HR Request Details Modal -->
<div
    id="hr-request-modal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60"
>
    <div class="sm:max-w-md w-full mx-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/70">
            <div>
                <p class="text-[11px] uppercase tracking-wide text-slate-400 dark:text-slate-500">
                    HR Request Details
                </p>
                <h3 id="hr-modal-title" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                    Request title
                </h3>
            </div>
            <button
                id="hr-modal-close"
                type="button"
                class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-500 dark:text-slate-300"
            >
                <span class="material-symbols-rounded text-base">close</span>
            </button>
        </div>

        <!-- Body -->
        <div class="px-4 py-3 space-y-3 text-[12px] text-slate-700 dark:text-slate-200">
            <!-- Top badges -->
            <div class="flex flex-wrap gap-2">
                <span
                    id="hr-modal-type-pill"
                    class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200 text-[11px]"
                >
                    Type: Reimbursement
                </span>
                <span
                    id="hr-modal-status-pill"
                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px]"
                >
                    Status: —
                </span>
                <span
                    id="hr-modal-amount-pill"
                    class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200 text-[11px]"
                >
                    Amount: —
                </span>
            </div>

            <!-- Approved by -->
            <div class="border border-slate-100 dark:border-slate-700 rounded-md px-3 py-2 bg-slate-50/60 dark:bg-slate-900/60">
                <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-0.5">
                    Approved / Handled by
                </p>
                <p id="hr-modal-approved-by" class="text-[12px] text-slate-700 dark:text-slate-100">
                    —
                </p>
            </div>

            <!-- Latest update -->
            <div>
                <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-0.5">
                    Latest update
                </p>
                <p id="hr-modal-updated" class="text-[12px] text-slate-700 dark:text-slate-200">
                    —
                </p>
            </div>

            <!-- Notes / description -->
            <div>
                <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-0.5">
                    Details &amp; notes
                </p>
                <p id="hr-modal-notes" class="text-[12px] text-slate-700 dark:text-slate-200">
                    —
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700 flex justify-end gap-2 bg-slate-50/80 dark:bg-slate-900/80">
            <button
                type="button"
                id="hr-modal-close-footer"
                class="btn border border-slate-300 dark:border-slate-600 text-[12px] px-3 py-1.5 hover:bg-slate-100 dark:hover:bg-slate-800"
            >
                Close
            </button>
            <!-- Optional: future action button (e.g. "Open full request") -->
            <button
                type="button"
                class="btn bg-primary text-white text-[12px] px-3 py-1.5"
            >
                OK
            </button>
        </div>
    </div>
</div>

    <div class="card h-full flex flex-col">
        <!-- Header -->
        <div class="card-header flex justify-between items-center border-b border-gray-200/80 dark:border-gray-700/80 bg-slate-50/70 dark:bg-slate-900/40">
            <div>
                <h4 class="card-title leading-tight">HR Requests &amp; Approvals</h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Reimbursement, leave, and other HR actions
                </p>
            </div>
            <div>
                <select class="form-select form-select-sm text-[11px] h-7 py-1 px-2">
                    <option selected>This Month</option>
                    <option value="1">This Week</option>
                    <option value="2">Last Month</option>
                </select>
            </div>
        </div>

        <!-- Body -->
        <div class="py-4 flex-1 flex flex-col">
            <div class="px-6 space-y-4 flex-1 flex flex-col">

                <!-- Top mini stats (clickable filters) -->
                <div class="grid grid-cols-3 gap-2 text-center text-[10px]">
                    <!-- Pending -->
                    <button
                        type="button"
                        class="hr-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-amber-400 hover:bg-amber-50/40 hover:dark:bg-amber-500/10 transition-all flex flex-col items-center"
                        data-filter="pending"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Pending
                        </p>
                        <p class="text-xs font-semibold text-amber-500">
                            <span id="hr-pending-count">3</span>
                            <span class="text-[10px] text-slate-400">items</span>
                        </p>
                    </button>

                    <!-- Approved -->
                    <button
                        type="button"
                        class="hr-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-emerald-400 hover:bg-emerald-50/40 hover:dark:bg-emerald-500/10 transition-all flex flex-col items-center"
                        data-filter="approved"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Approved
                        </p>
                        <p class="text-xs font-semibold text-emerald-500">
                            <span id="hr-approved-count">5</span>
                            <span class="text-[10px] text-slate-400">items</span>
                        </p>
                    </button>

                    <!-- Rejected -->
                    <button
                        type="button"
                        class="hr-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-red-400 hover:bg-red-50/40 hover:dark:bg-red-500/10 transition-all flex flex-col items-center"
                        data-filter="rejected"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Rejected
                        </p>
                        <p class="text-xs font-semibold text-red-500">
                            <span id="hr-rejected-count">1</span>
                            <span class="text-[10px] text-slate-400">item</span>
                        </p>
                    </button>
                </div>

                <!-- Scrollable HR request list -->
                <div id="hr-request-list" data-simplebar style="max-height: 260px;">
                    <div class="space-y-3">

                        <!-- Pending reimbursement -->
                        <div
                            class="border border-amber-100 dark:border-amber-500/30 rounded-md px-3 py-2 bg-amber-50/40 dark:bg-amber-500/10"
                            data-hr-item
                            data-status="pending"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Reimbursement • Grab receipt
                                </p>
                                <span class="text-[10px] text-amber-600 dark:text-amber-300 font-medium">
                                    ₱ 420 • Pending
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Submitted to HR • 2 hours ago
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                Status: Waiting for HR approval
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Category: Transport
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Reimbursement • Grab receipt"
                                    data-type="Reimbursement"
                                    data-amount="₱ 420"
                                    data-status="Pending"
                                    data-approved-by="—"
                                    data-updated="Submitted 2 hours ago"
                                    data-notes="Grab ride home from client meeting. OR attached in request details."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Approved reimbursement -->
                        <div
                            class="border border-emerald-100 dark:border-emerald-500/30 rounded-md px-3 py-2 bg-emerald-50/40 dark:bg-emerald-500/10"
                            data-hr-item
                            data-status="approved"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Reimbursement • Internet allowance
                                </p>
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-300 font-medium">
                                    ₱ 1,500 • Approved
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Approved by: HR Manager • Yesterday
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                Payout schedule: Next cutoff
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Category: Monthly allowance
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Reimbursement • Internet allowance"
                                    data-type="Reimbursement"
                                    data-amount="₱ 1,500"
                                    data-status="Approved"
                                    data-approved-by="HR Manager • Maria Santos"
                                    data-updated="Approved yesterday • Will be paid on next payroll cutoff."
                                    data-notes="Internet bill for November 2025. Valid SOA and receipt attached."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Pending leave -->
                        <div
                            class="border border-amber-100 dark:border-amber-500/30 rounded-md px-3 py-2"
                            data-hr-item
                            data-status="pending"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Leave Request • Vacation Leave
                                </p>
                                <span class="text-[10px] text-amber-600 dark:text-amber-300 font-medium">
                                    12–13 Dec • Pending
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Reason: Family event
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                Awaiting PM &amp; HR approval
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Type: Vacation Leave
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Leave Request • Vacation Leave"
                                    data-type="Leave"
                                    data-amount="2 days"
                                    data-status="Pending"
                                    data-approved-by="PM &amp; HR (pending)"
                                    data-updated="Requested for 12–13 December 2025."
                                    data-notes="Family event outside the city. Employee will ensure all deliverables are handed over before leave dates."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Approved leave -->
                        <div
                            class="border border-emerald-100 dark:border-emerald-500/30 rounded-md px-3 py-2"
                            data-hr-item
                            data-status="approved"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Leave Request • Sick Leave
                                </p>
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-300 font-medium">
                                    25 Nov • Approved
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Approved by HR • 25 Nov 2025
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                Marked as paid leave
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Type: Sick Leave
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Leave Request • Sick Leave"
                                    data-type="Leave"
                                    data-amount="1 day"
                                    data-status="Approved"
                                    data-approved-by="HR • Carlos Reyes"
                                    data-updated="Leave taken and recorded on 25 November 2025."
                                    data-notes="Employee submitted medical certificate. Day counted as paid sick leave."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Rejected request -->
                        <div
                            class="border border-red-100 dark:border-red-500/30 rounded-md px-3 py-2 bg-red-50/50 dark:bg-red-500/10"
                            data-hr-item
                            data-status="rejected"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Reimbursement • Uber trip
                                </p>
                                <span class="text-[10px] text-red-600 dark:text-red-300 font-medium">
                                    ₱ 380 • Rejected
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Reason: Missing official receipt
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                Action: Re-upload receipt and resubmit
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Handled by: HR Assistant
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Reimbursement • Uber trip"
                                    data-type="Reimbursement"
                                    data-amount="₱ 380"
                                    data-status="Rejected"
                                    data-approved-by="HR Assistant • Denise Cruz"
                                    data-updated="Request rejected due to missing official OR."
                                    data-notes="Please attach the official OR from Uber and create a new reimbursement request for review."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Another pending (example) -->
                        <div
                            class="border border-amber-100 dark:border-amber-500/30 rounded-md px-3 py-2"
                            data-hr-item
                            data-status="pending"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Profile Update • Bank details
                                </p>
                                <span class="text-[10px] text-amber-600 dark:text-amber-300 font-medium">
                                    Pending
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                New account submitted • 3 days ago
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                HR verification in progress
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Type: Profile Update
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Profile Update • Bank details"
                                    data-type="Profile Update"
                                    data-amount="—"
                                    data-status="Pending"
                                    data-approved-by="HR (pending verification)"
                                    data-updated="Bank details submitted 3 days ago."
                                    data-notes="HR will verify new bank account name vs employee record before applying to payroll."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                        <!-- Another approved (example) -->
                        <div
                            class="border border-emerald-100 dark:border-emerald-500/30 rounded-md px-3 py-2"
                            data-hr-item
                            data-status="approved"
                        >
                            <div class="flex justify-between items-center mb-0.5 gap-2">
                                <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                    Overtime Request • Saturday Deployment
                                </p>
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-300 font-medium">
                                    3 hrs • Approved
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                Approved by PM &amp; HR • 22 Nov 2025
                            </p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                OT will be reflected on next payroll
                            </p>

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">
                                    Type: Overtime
                                </p>
                                <button
                                    type="button"
                                    class="hr-view-details text-[11px] font-medium text-primary hover:text-primary/80 hover:underline"
                                    data-title="Overtime Request • Saturday Deployment"
                                    data-type="Overtime"
                                    data-amount="3 hours"
                                    data-status="Approved"
                                    data-approved-by="PM • Leo Ramirez, HR • Carla Cruz"
                                    data-updated="OT approved and tagged for next payroll."
                                    data-notes="OT work for Saturday system deployment. Logged in attendance and validated by PM."
                                >
                                    View details
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>