<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard | Konrix - Responsive Tailwind Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
    <meta content="Coderthemes" name="author">

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- App css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Icons css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Theme Config Js -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>

    <div class="flex wrapper">

        @include('partials._sidenav')

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">

            <!-- Topbar Start -->
            @include('partials._header')
            <!-- Topbar End -->

            <!-- Topbar Search Modal -->
            <div>
                <div id="topbar-search-modal" class="fc-modal hidden w-full h-full fixed top-0 start-0 z-50">
                    <div class="fc-modal-open:opacity-100 fc-modal-open:duration-500 opacity-0 transition-all sm:max-w-lg sm:w-full m-12 sm:mx-auto">
                        <div class="mx-auto max-w-2xl overflow-hidden rounded-xl bg-white shadow-2xl transition-all dark:bg-slate-800">
                            <div class="relative">
                                <div class="pointer-events-none absolute top-3.5 start-4 text-gray-900 text-opacity-40 dark:text-gray-200">
                                    <i class="mgc_search_line text-xl"></i>
                                </div>
                                <input type="search" class="h-12 w-full border-0 bg-transparent ps-11 pe-4 text-gray-900 placeholder-gray-500 dark:placeholder-gray-300 dark:text-gray-200 focus:ring-0 sm:text-sm" placeholder="Search...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <main class="flex-grow p-6">

                <!-- Page Title Start -->
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-slate-900 dark:text-slate-200 text-lg font-medium">Dashboard</h4>

                    <div class="md:flex hidden items-center gap-2.5 text-sm font-semibold">
                        <div class="flex items-center gap-2">
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400">Konrix</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <i class="mgc_right_line text-lg flex-shrink-0 text-slate-400 rtl:rotate-180"></i>
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400">Menu</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <i class="mgc_right_line text-lg flex-shrink-0 text-slate-400 rtl:rotate-180"></i>
                            <a href="#" class="text-sm font-medium text-slate-700 dark:text-slate-400" aria-current="page">Dashboard</a>
                        </div>
                    </div>
                </div>
                <!-- Page Title End -->

                <div class="grid 2xl:grid-cols-4 gap-6 mb-6">

                    <div class="2xl:col-span-3">

                        <!-- TOP 4 CARDS (SAME HEIGHT) -->
                        <div class="grid xl:grid-cols-4 md:grid-cols-2 gap-6 mb-6">

                            <!-- CARD 1: Copper Mining -->
                            <div class="card">
                                <div class="p-6" style="height:220px; display:flex; flex-direction:column; justify-content:space-between;">

                                    <div>
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-base mb-1 text-gray-600 dark:text-gray-400">Copper Mining</h4>
                                                <p class="font-normal text-sm text-gray-400 truncate dark:text-gray-500">New Task Assign</p>
                                            </div>

                                            <div>
                                                <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                                    <i class="mgc_more_1_fill text-xl"></i>
                                                </button>

                                                <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                                    <a class="flex items-center gap-1.5 py-1.5 px-3.5 text-sm text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700" href="javascript:void(0)">
                                                        <i class="mgc_add_circle_line"></i> Add
                                                    </a>
                                                    <a class="flex items-center gap-1.5 py-1.5 px-3.5 text-sm text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700" href="javascript:void(0)">
                                                        <i class="mgc_edit_line"></i> Edit
                                                    </a>
                                                    <a class="flex items-center gap-1.5 py-1.5 px-3.5 text-sm text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700" href="javascript:void(0)">
                                                        <i class="mgc_group_line"></i> Close Task
                                                    </a>
                                                    <a class="flex items-center gap-1.5 py-1.5 px-3.5 text-sm text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700" href="javascript:void(0)">
                                                        <i class="mgc_group_line"></i> Reactivate
                                                    </a>
                                                    <div class="h-px bg-gray-200 dark:bg-gray-700 my-2 -mx-2"></div>
                                                    <a class="flex items-center gap-1.5 py-1.5 px-3.5 text-sm text-danger hover:bg-danger/5" href="javascript:void(0)">
                                                        <i class="mgc_delete_line"></i> Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-end mt-3">
                                            <div class="flex-grow">
                                                <p class="text-[13px] text-gray-400 dark:text-gray-500 font-semibold">
                                                    <i class="mgc_alarm_2_line"></i> 4 Hrs ago
                                                </p>
                                            </div>
                                            <div class="flex">
                                                <a href="javascript:void(0);">
                                                    <img src="assets/images/users/avatar-1.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                                <a href="javascript:void(0);" class="-ms-2">
                                                    <img src="assets/images/users/avatar-2.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-semibold text-gray-500">Progress</span>
                                            <span class="text-xs font-semibold text-primary">65%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full bg-primary rounded-full transition-all duration-500 ease-out" style="width:65%;"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- CARD 2: Network Upgrade -->
                            <div class="card">
                                <div class="p-6" style="height:220px; display:flex; flex-direction:column; justify-content:space-between;">

                                    <div>
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-base mb-1 text-gray-600 dark:text-gray-400">Network Upgrade</h4>
                                                <p class="font-normal text-sm text-gray-400 truncate dark:text-gray-500">Core links optimization</p>
                                            </div>

                                            <div>
                                                <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                                    <i class="mgc_more_1_fill text-xl"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex items-end mt-3">
                                            <div class="flex-grow">
                                                <p class="text-[13px] text-gray-400 dark:text-gray-500 font-semibold">
                                                    <i class="mgc_alarm_2_line"></i> 2 Hrs ago
                                                </p>
                                            </div>
                                            <div class="flex">
                                                <a href="javascript:void(0);">
                                                    <img src="assets/images/users/avatar-3.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                                <a href="javascript:void(0);" class="-ms-2">
                                                    <img src="assets/images/users/avatar-4.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-semibold text-gray-500">Progress</span>
                                            <span class="text-xs font-semibold text-primary">40%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full bg-primary rounded-full transition-all duration-500 ease-out" style="width:40%;"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- CARD 3: Fiber Expansion -->
                            <div class="card">
                                <div class="p-6" style="height:220px; display:flex; flex-direction:column; justify-content:space-between;">

                                    <div>
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-base mb-1 text-gray-600 dark:text-gray-400">Fiber Expansion</h4>
                                                <p class="font-normal text-sm text-gray-400 truncate dark:text-gray-500">Metro rollout</p>
                                            </div>

                                            <div>
                                                <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                                    <i class="mgc_more_1_fill text-xl"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex items-end mt-3">
                                            <div class="flex-grow">
                                                <p class="text-[13px] text-gray-400 dark:text-gray-500 font-semibold">
                                                    <i class="mgc_alarm_2_line"></i> 1 Day ago
                                                </p>
                                            </div>
                                            <div class="flex">
                                                <a href="javascript:void(0);">
                                                    <img src="assets/images/users/avatar-5.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                                <a href="javascript:void(0);" class="-ms-2">
                                                    <img src="assets/images/users/avatar-6.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-semibold text-gray-500">Progress</span>
                                            <span class="text-xs font-semibold text-primary">80%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full bg-primary rounded-full transition-all duration-500 ease-out" style="width:80%;"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- CARD 4: Site Survey -->
                            <div class="card">
                                <div class="p-6" style="height:220px; display:flex; flex-direction:column; justify-content:space-between;">

                                    <div>
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-base mb-1 text-gray-600 dark:text-gray-400">Site Survey</h4>
                                                <p class="font-normal text-sm text-gray-400 truncate dark:text-gray-500">New locations queued</p>
                                            </div>

                                            <div>
                                                <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                                    <i class="mgc_more_1_fill text-xl"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex items-end mt-3">
                                            <div class="flex-grow">
                                                <p class="text-[13px] text-gray-400 dark:text-gray-500 font-semibold">
                                                    <i class="mgc_alarm_2_line"></i> 30 Min ago
                                                </p>
                                            </div>
                                            <div class="flex">
                                                <a href="javascript:void(0);">
                                                    <img src="assets/images/users/avatar-1.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                                <a href="javascript:void(0);" class="-ms-2">
                                                    <img src="assets/images/users/avatar-3.jpg" class="rounded-full h-8 w-8 border-2 border-gray-300 dark:border-gray-700" alt="friend">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-semibold text-gray-500">Progress</span>
                                            <span class="text-xs font-semibold text-primary">25%</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full bg-primary rounded-full transition-all duration-500 ease-out" style="width:25%;"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <!-- END TOP 4 CARDS -->

                        <div class="grid lg:grid-cols-3 gap-6">
                            <div class="col-span-1">
                                <div class="card">
                                    <div class="p-6">
                                        <h4 class="card-title">Monthly Target</h4>

                                        <div id="monthly-target" class="apex-charts my-8" data-colors="#0acf97,#3073F1"></div>

                                        <div class="flex justify-center">
                                            <div class="w-1/2 text-center">
                                                <h5>Pending</h5>
                                                <p class="fw-semibold text-muted">
                                                    <i class="mgc_round_fill text-primary"></i> Projects
                                                </p>
                                            </div>
                                            <div class="w-1/2 text-center">
                                                <h5>Done</h5>
                                                <p class="fw-semibold text-muted">
                                                    <i class="mgc_round_fill text-success"></i> Projects
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-2">
                                <div class="card">
                                    <div class="p-6">
                                        <div class="flex justify-between items-center">
                                            <h4 class="card-title">Project Statistics</h4>
                                            <div class="flex gap-2">
                                                <button type="button" class="btn btn-sm bg-primary/25 text-primary hover:bg-primary hover:text-white">
                                                    All
                                                </button>
                                                <button type="button" class="btn btn-sm bg-gray-400/25 text-gray-400 hover:bg-gray-400 hover:text-white">
                                                    6M
                                                </button>
                                                <button type="button" class="btn btn-sm bg-gray-400/25 text-gray-400 hover:bg-gray-400 hover:text-white">
                                                    1Y
                                                </button>
                                            </div>
                                        </div>

                                        <div dir="ltr" class="mt-2">
                                            <div id="crm-project-statistics" class="apex-charts" data-colors="#cbdcfc,#3073F1"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PROJECT SUMMARY COLUMN -->
                    <div class="col-span-1">
                        <div class="card mb-6 h-full flex flex-col">

                            <div class="px-6 py-4 flex justify-between items-center">
                                <h4 class="header-title">Project Summary</h4>
                                <div>
                                    <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                        <i class="mgc_more_1_fill text-xl"></i>
                                    </button>

                                    <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                        <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                            <i class="mgc_edit_line"></i> Edit
                                        </a>
                                        <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                            <i class="mgc_copy_2_line"></i> Finish Task
                                        </a>
                                        <div class="h-px bg-gray-200 dark:bg-gray-700 my-2 -mx-2"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="px-4 py-2 bg-warning/20 text-warning" role="alert">
                                <i class="mgc_folder_star_line me-1 text-lg align-baseline"></i>
                                You Have New Task Given By Project Manager
                            </div>
                            <div class="px-4 py-2 text-danger text-center text-sm" role="alert">
                                <h3 class="text-xs sm:text-sm font-semibold">You Have New Task Given By Project Manager</h3>
                            </div>

                            <div class="px-4 pb-4 pt-1 flex-1">
                                <div class="overflow-y-auto" data-simplebar style="max-height:400px">
                                    <div class="space-y-2" id="project-list">

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="1">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-primary bg-primary/25">
                                                    <i class="mgc_group_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="font-semibold text-sm mb-0.5">Project Discussion</h5>
                                                <p class="text-gray-400 text-xs">6 Person</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="2">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-warning bg-warning/25">
                                                    <i class="mgc_compass_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="fw-semibold text-sm mb-0.5 my-0">In Progress</h5>
                                                <p class="text-xs text-gray-500">16 Projects</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="3">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-danger bg-danger/25">
                                                    <i class="mgc_check_circle_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="fw-semibold text-sm mb-0.5 my-0">Completed Projects</h5>
                                                <p class="text-xs text-gray-500">24</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="4">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-success bg-success/25">
                                                    <i class="mgc_send_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="fw-semibold text-sm mb-0.5 my-0">Delivery Projects</h5>
                                                <p class="text-xs text-gray-500">20</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="5">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-primary bg-primary/25">
                                                    <i class="mgc_calendar_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="font-semibold text-sm mb-0.5">Client Meeting Prep</h5>
                                                <p class="text-xs text-gray-400">Slides &amp; Agenda</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="6">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-warning bg-warning/25">
                                                    <i class="mgc_time_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="font-semibold text-sm mb-0.5">Deadline Review</h5>
                                                <p class="text-xs text-gray-400">Milestones Check</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="7">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-success bg-success/25">
                                                    <i class="mgc_task_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="font-semibold text-sm mb-0.5">QA Testing</h5>
                                                <p class="text-xs text-gray-400">Module A &amp; B</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded px-3 py-2" data-project-id="8">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="w-10 h-10 flex justify-center items-center rounded-full text-danger bg-danger/25">
                                                    <i class="mgc_bug_line text-lg"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow">
                                                <h5 class="font-semibold text-sm mb-0.5">Bug Fix Round</h5>
                                                <p class="text-xs text-gray-400">Reported Issues</p>
                                            </div>
                                            <div>
                                                <input
                                                    type="checkbox"
                                                    class="project-lock-checkbox w-4 h-4 border border-gray-400 rounded cursor-pointer"
                                                    title="Mark as done"
                                                />
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- Grid End -->

                <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-6 mb-6">
                    <div class="col-span-1">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="w-12 h-12 flex justify-center items-center rounded text-primary bg-primary/25">
                                            <i class="mgc_document_2_line text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="mb-1">Active Projects</h5>
                                        <p>85</p>
                                    </div>
                                    <div>
                                        <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                            <i class="mgc_more_2_fill text-xl"></i>
                                        </button>

                                        <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Today
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Yesterday
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Week
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Month
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="w-12 h-12 flex justify-center items-center rounded text-success bg-success/25">
                                            <i class="mgc_group_line text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="mb-1">Total Employees</h5>
                                        <p>32</p>
                                    </div>
                                    <div>
                                        <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                            <i class="mgc_more_2_fill text-xl"></i>
                                        </button>

                                        <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Today
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Yesterday
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Week
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Month
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="w-12 h-12 flex justify-center items-center rounded text-info bg-info/25">
                                            <i class="mgc_star_line text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="mb-1">Project Reviews</h5>
                                        <p>40</p>
                                    </div>
                                    <div>
                                        <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                            <i class="mgc_more_2_fill text-xl"></i>
                                        </button>

                                        <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Today
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Yesterday
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Week
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Month
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="w-12 h-12 flex justify-center items-center rounded text-warning bg-warning/25">
                                            <i class="mgc_new_folder_line text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="mb-1">New Projects</h5>
                                        <p>25</p>
                                    </div>
                                    <div>
                                        <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                            <i class="mgc_more_2_fill text-xl"></i>
                                        </button>

                                        <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Today
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Yesterday
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Week
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Month
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Grid End -->

                <div class="grid 2xl:grid-cols-4 md:grid-cols-2 gap-6">
                    <div class="2xl:col-span-2 md:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between items-center">
                                    <h4 class="card-title">Project Status</h4>
                                    <div>
                                        <button class="text-gray-600 dark:text-gray-400" data-fc-type="dropdown" data-fc-placement="left-start" type="button">
                                            <i class="mgc_more_2_fill text-xl"></i>
                                        </button>

                                        <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-36 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Today
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200" href="javascript:void(0)">
                                                Yesterday
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Week
                                            </a>
                                            <a class="flex items-center gap-1.5 py-1.5 px-3.5 rounded text-sm transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="javascript:void(0)">
                                                Last Month
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 items-center gap-4">
                                    <div class="md:order-1 order-2">
                                        <div class="flex flex-col gap-6">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="mgc_round_fill h-10 w-10 flex justify-center items-center rounded-full bg-primary/25 text-lg text-primary"></i>
                                                </div>
                                                <div class="flex-grow ms-3">
                                                    <h5 class="fw-semibold mb-1">Product Design</h5>
                                                    <ul class="flex items-center gap-2">
                                                        <li class="list-inline-item">Due Date: <b>11/04</b></li>
                                                        <li class="list-inline-item">
                                                            <div class="w-1 h-1 rounded bg-gray-400"></div>
                                                        </li>
                                                        <li class="list-inline-item"><b>4</b> Employees Working</li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="mgc_round_fill h-10 w-10 flex justify-center items-center rounded-full bg-danger/25 text-lg text-danger"></i>
                                                </div>
                                                <div class="flex-grow ms-3">
                                                    <h5 class="fw-semibold mb-1">Web Development</h5>
                                                    <ul class="flex items-center gap-2">
                                                        <li class="list-inline-item">Due Date: <b>11/04</b></li>
                                                        <li class="list-inline-item">
                                                            <div class="w-1 h-1 rounded bg-gray-400"></div>
                                                        </li>
                                                        <li class="list-inline-item"><b>4</b> Employees Working</li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="mgc_round_fill h-10 w-10 flex justify-center items-center rounded-full bg-success/25 text-lg text-success"></i>
                                                </div>
                                                <div class="flex-grow ms-3">
                                                    <h5 class="fw-semibold mb-1">Illustration Design</h5>
                                                    <ul class="flex items-center gap-2">
                                                        <li class="list-inline-item">Due Date: <b>11/04</b></li>
                                                        <li class="list-inline-item">
                                                            <div class="w-1 h-1 rounded bg-gray-400"></div>
                                                        </li>
                                                        <li class="list-inline-item"><b>4</b> Employees Working</li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="mgc_round_fill h-10 w-10 flex justify-center items-center rounded-full bg-warning/25 text-lg text-warning"></i>
                                                </div>
                                                <div class="flex-grow ms-3">
                                                    <h5 class="fw-semibold mb-1">UI/UX Design</h5>
                                                    <ul class="flex items-center gap-2">
                                                        <li class="list-inline-item">Due Date: <b>11/04</b></li>
                                                        <li class="list-inline-item">
                                                            <div class="w-1 h-1 rounded bg-gray-400"></div>
                                                        </li>
                                                        <li class="list-inline-item"><b>4</b> Employees Working</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="md:order-2 order-1">
                                        <div id="project-overview-chart" class="apex-charts" data-colors="#3073F1,#ff679b,#0acf97,#ffbc00"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1">
                        <div class="card">
                            <div class="card-header">
                                <div class="flex justify-between items-center">
                                    <h4 class="card-title">Daily Task</h4>
                                    <div>
                                        <select class="form-input form-select-sm">
                                            <option selected>Today</option>
                                            <option value="1">Yesterday</option>
                                            <option value="2">Tomorrow</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="py-6">
                                <div class="px-6" data-simplebar style="max-height:304px;">
                                    <div class="space-y-4">
                                        <div class="border border-gray-200 dark:border-gray-700 rounded p-2">
                                            <ul class="flex items-center gap-2 mb-2">
                                                <a href="javascript:void(0);" class="text-base text-gray-600 dark:text-gray-400">Landing Page Design</a>
                                                <i class="mgc_round_fill text-[5px]"></i>
                                                <h5 class="text-sm font-semibold">2 Hrs ago</h5>
                                            </ul>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Create a new landing page (Saas Product)</p>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">
                                                <i class="mgc_group_line text-xl me-1 align-middle"></i>
                                                <b>5</b> People
                                            </p>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded p-2">
                                            <ul class="flex items-center gap-2 mb-2">
                                                <a href="javascript:void(0);" class="text-base text-gray-600 dark:text-gray-400">Admin Dashboard</a>
                                                <i class="mgc_round_fill text-[5px]"></i>
                                                <h5 class="text-sm font-semibold">3 Hrs ago</h5>
                                            </ul>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Create a new Admin dashboard</p>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">
                                                <i class="mgc_group_line text-xl me-1 align-middle"></i>
                                                <b>2</b> People
                                            </p>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded p-2">
                                            <ul class="flex items-center gap-2 mb-2">
                                                <a href="javascript:void(0);" class="text-base text-gray-600 dark:text-gray-400">Client Work</a>
                                                <i class="mgc_round_fill text-[5px]"></i>
                                                <h5 class="text-sm font-semibold">5 Hrs ago</h5>
                                            </ul>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Create a new Power Project (Sktech design)</p>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">
                                                <i class="mgc_group_line text-xl me-1 align-middle"></i>
                                                <b>2</b> People
                                            </p>
                                        </div>

                                        <div class="border border-gray-200 dark:border-gray-700 rounded p-2">
                                            <ul class="flex items-center gap-2 mb-2">
                                                <a href="javascript:void(0);" class="text-base text-gray-600 dark:text-gray-400">UI/UX Design</a>
                                                <i class="mgc_round_fill text-[5px]"></i>
                                                <h5 class="text-sm font-semibold">6 Hrs ago</h5>
                                            </ul>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Create a new UI Kit in figma</p>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">
                                                <i class="mgc_group_line text-xl me-1 align-middle"></i>
                                                <b>3</b> People
                                            </p>
                                        </div>

                                        <div class="flex items-center justify-center">
                                            <div class="animate-spin flex">
                                                <i class="mgc_loading_2_line text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1">
                        <div class="card">
                            <div class="card-header flex justify-between items-center">
                                <h4 class="card-title">Team Members</h4>
                                <div>
                                    <select class="form-select form-select-sm">
                                        <option selected>Active</option>
                                        <option value="1">Offline</option>
                                    </select>
                                </div>
                            </div>

                            <div class="py-6">
                                <div class="px-6" data-simplebar style="max-height:304px;">
                                    <div class="space-y-6">
                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-1.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Risa Pearson</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>UI/UX Designer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>2.5 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-2.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Margaret D. Evans</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>PHP Developer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>2 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-3.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Bryan J. Luellen</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>Front end Developer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>1 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-4.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Kathryn S. Collier</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>UI/UX Designer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>3 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-5.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Timothy Kauper</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>Backend Developer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>2 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <img class="me-3 rounded-full" src="assets/images/users/avatar-6.jpg" width="40" alt="Generic placeholder image">
                                            <div class="w-full overflow-hidden">
                                                <h5 class="font-semibold">
                                                    <a href="javascript:void(0);" class="text-gray-600 dark:text-gray-400">Zara Raws</a>
                                                </h5>
                                                <div class="flex items-center gap-2">
                                                    <div>Python Developer</div>
                                                    <i class="mgc_round_fill text-[5px]"></i>
                                                    <div>1 Year Experience</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Grid End -->

            </main>

            @include('partials._footer')

        </div>

    </div>

    <!-- Plugin Js -->
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/libs/@frostui/tailwindcss/frostui.js') }}"></script>

    <!-- App Js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <!-- Apexcharts js -->
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Dashboard Project Page js -->
    <script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>

</body>

</html>
