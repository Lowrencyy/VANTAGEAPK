<x-dashlayout>

    @if($selectedTask)
    <span class="text-[10px] text-slate-400">
        [debug: {{ $selectedTask->status }}]
    </span>
@endif


<div class="flex wrapper">

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">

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
                 <!-- dashboard menu title  -->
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

                <!-- 4 task above  -->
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
                                        <h5 class="mb-1">Ongoing Task</h5>
                                        <p class="text-2xl leading-none font-bold text-primary">85</p>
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
                                            <i class="mgc_task_line text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="mb-1 ">Pending Task</h5>
                                        <p class="text-2xl leading-none font-bold text-primary">32</p>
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
                                        <h5 class="mb-1">Task On Review</h5>
                                        <p class="text-2xl leading-none font-bold text-primary">40</p>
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
                </div> 

                <!-- this is the grid of 4 task above  -->

                <!-- ================= ROW: Monthly Target + Project Statistics + My Tasks Today ================= -->
                <div class="grid 2xl:grid-cols-4 gap-6 mb-6 items-stretch">

                    <div class="2xl:col-span-3">
    <div class="grid lg:grid-cols-3 gap-6 h-full">
        <!-- 🔁 LEFT CARD: EMPLOYEE TIME + SIGN IN STATUS -->
        

        <!-- span for time  -->
  <div class="col-span-1">
    <div class="card h-full flex flex-col">
        <div class="p-6 flex-1 flex flex-col">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h4 class="card-title">Today Overview</h4>
                    <p id="employee-clock-date"
                       class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                        <!-- auto-filled by JS -->
                    </p>
                </div>
                <span
                    class="text-[11px] px-2 py-1 rounded-full bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    Asia/Manila
                </span>
            </div>

            <!-- TIME + ANALOG CLOCK -->
            <div class="mt-4 mb-5 flex items-center gap-3">
                <!-- analog -->
                <div class="hidden sm:flex justify-center items-center">
                    <div class="today-analog-clock">
                        <div class="clock-face">
                            <!-- markers -->
                            <div class="marker marker-1"><div class="marker-dot"></div></div>
                            <div class="marker marker-2"><div class="marker-dot"></div></div>
                            <div class="marker marker-3"><div class="marker-dot"></div></div>
                            <div class="marker marker-4"><div class="marker-dot"></div></div>
                            <div class="marker marker-5"><div class="marker-dot"></div></div>
                            <div class="marker marker-6"><div class="marker-dot"></div></div>
                            <div class="marker marker-7"><div class="marker-dot"></div></div>
                            <div class="marker marker-8"><div class="marker-dot"></div></div>
                            <div class="marker marker-9"><div class="marker-dot"></div></div>
                            <div class="marker marker-10"><div class="marker-dot"></div></div>
                            <div class="marker marker-11"><div class="marker-dot"></div></div>
                            <div class="marker marker-12"><div class="marker-dot"></div></div>

                            <!-- numbers -->
                            <div class="number number-1"><span class="number-1-text">1</span></div>
                            <div class="number number-2"><span class="number-2-text">2</span></div>
                            <div class="number number-3"><span class="number-3-text">3</span></div>
                            <div class="number number-4"><span class="number-4-text">4</span></div>
                            <div class="number number-5"><span class="number-5-text">5</span></div>
                            <div class="number number-6"><span class="number-6-text">6</span></div>
                            <div class="number number-7"><span class="number-7-text">7</span></div>
                            <div class="number number-8"><span class="number-8-text">8</span></div>
                            <div class="number number-9"><span class="number-9-text">9</span></div>
                            <div class="number number-10"><span class="number-10-text">10</span></div>
                            <div class="number number-11"><span class="number-11-text">11</span></div>
                            <div class="number number-12"><span class="number-12-text">12</span></div>

                            <!-- hands -->
                            <div class="hand hour-hand"></div>
                            <div class="hand minute-hand"></div>
                            <div class="hand second-hand"></div>
                            <div class="center-pin"></div>
                        </div>
                    </div>
                </div>

                <!-- digital time -->
                <div class="flex-1">
                    <span id="employee-clock-time"
                          class="block text-4xl font-extrabold text-slate-900 dark:text-slate-100 leading-none">
                        --:-- --
                    </span>
                    <p class="mt-1 mb-3 text-[11px] text-slate-500 dark:text-slate-400">
                        Current time • Asia/Manila
                    </p>

                       <button id="employee-signin-btn"
                            type="button"
                            class="btn btn-sm bg-primary text-white hover:bg-primary/90 whitespace-nowrap">
                        Sign In
                    </button>
                </div>
                
            </div>

            <!-- SIGN IN / OUT + STATUS -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="pr-3">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-0.5">
                            Attendance Status
                        </p>
                        <p id="employee-status-text"
                           class="text-xs font-semibold text-slate-800 dark:text-slate-100">
                            You are currently <span class="text-red-500">not signed in</span>.
                        </p>
                        <p id="employee-signin-info"
                           class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                            Not signed in yet today.
                        </p>
                    </div>
                 
                </div>

                <div class="grid grid-cols-2 gap-3 mt-3">
                    <!-- Shift Info -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                            Shift
                        </p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-1">
                            9:00 AM – 6:00 PM
                        </p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Standard working hours
                        </p>
                    </div>

                    <!-- Worked Hours Today -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                            Worked Hours (Today)
                        </p>
                        <p id="employee-worked-hours"
                           class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-1">
                            0h 00m
                        </p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Updates after you sign in
                        </p>
                    </div>
                </div>

                <!-- Mini legend -->
                <div class="mt-4 border-t pt-3 border-dashed border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-300">
                                Signed in today
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-300">
                                Not yet signed in
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- end p-6 -->
    </div>
</div>
        <!-- end time  -->



       
<!-- performance kpi -->


       <div class="lg:col-span-2">
    <div class="card h-full flex flex-col">
        <div class="p-6 flex-1 flex flex-col gap-4">

            <!-- HEADER -->
            <div class="flex justify-between items-start">
                <div class="flex items-start gap-3">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center bg-primary/10 text-primary">
                        <i class="mgc_trophy_line text-xl"></i>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 mb-1">
                            <h4 class="card-title">Performance Snapshot</h4>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-medium dark:bg-emerald-500/10 dark:text-emerald-300">
                                Employee KPI
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            KPI based on deadlines, completed tasks and feedback this month
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                        Overall KPI Score
                    </p>
                    <div class="inline-flex items-baseline px-3 py-1.5 rounded-lg bg-primary/5 dark:bg-primary/10">
                        <span id="kpi-score"
                              class="text-3xl leading-none font-bold text-primary">
                            82
                        </span>
                        <span class="text-[11px] ms-1 text-slate-500 dark:text-slate-300">
                            /100
                        </span>
                    </div>
                    <p class="mt-1 text-[10px] text-slate-400 dark:text-slate-500">
                        This month • On track
                    </p>
                </div>
            </div>

            <!-- KPI PROGRESS BLOCK -->
            <div class="rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/40 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-0.5">
                            Deadline Performance
                        </p>
                        <p class="text-[11px] text-slate-600 dark:text-slate-200">
                            Based on tasks completed on or before their deadline.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 text-[11px] px-2 py-0.5 dark:bg-emerald-500/10 dark:text-emerald-300">
                            <i class="mgc_time_line text-xs me-1"></i>
                            <span id="kpi-percent-label">82% on-time</span>
                        </span>
                    </div>
                </div>

                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-gray-700">
                    <div id="kpi-progress-bar"
                         class="h-2 rounded-full bg-gradient-to-r from-emerald-500 via-primary to-blue-500 transition-all duration-300"
                         style="width: 82%;"></div>
                </div>

                <div class="mt-2 flex items-center justify-between text-[10px] text-slate-500 dark:text-slate-400">
                    <span>0% delayed tasks target this sprint.</span>
                    <span>Higher is better</span>
                </div>
            </div>

            <!-- QUICK STATS -->
            <div class="grid md:grid-cols-3 gap-3">
                <!-- Rating -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                            Monthly Rating
                        </p>
                        <div class="flex items-baseline gap-1">
                            <span id="kpi-rating"
                                  class="text-xl font-semibold text-slate-900 dark:text-slate-100 ">
                                4.5
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                / 5.0
                            </span>
                        </div>
                        <div class="mt-1 flex gap-0.5 text-yellow-400 text-xs">
                            <i class="mgc_star_fill"></i>
                            <i class="mgc_star_fill"></i>
                            <i class="mgc_star_fill"></i>
                            <i class="mgc_star_fill"></i>
                            <i class="mgc_star_line"></i>
                        </div>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-500 dark:text-slate-400">
                        Average feedback score from project managers.
                    </p>
                </div>

                <!-- Feedback Count -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                            Feedback from PM
                        </p>
                        <div class="flex items-baseline gap-1">
                            <span id="kpi-feedback-count"
                                  class="text-xl font-semibold text-slate-900 dark:text-slate-100">
                                6
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                this month
                            </span>
                        </div>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-500 dark:text-slate-400">
                        Includes comments on quality, ownership and communication.
                    </p>
                </div>

                <!-- Deadlines met -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                            Deadlines Met
                        </p>
                        <div class="flex items-baseline gap-1">
                            <span id="kpi-deadline-met"
                                  class="text-xl font-semibold text-emerald-500">
                                18
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                / 22 tasks
                            </span>
                        </div>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-500 dark:text-slate-400">
                        Tasks completed on or before due date this month.
                    </p>
                </div>
            </div>

            <!-- BADGES + FEEDBACK -->
            <div class="mt-2 grid md:grid-cols-3 gap-3">
                <!-- Badges -->
                <div class="md:col-span-1">
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-1">
                        Badges
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] dark:bg-emerald-500/15 dark:text-emerald-300">
                            <i class="mgc_time_line text-xs me-1"></i> On-time
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-[11px] dark:bg-blue-500/15 dark:text-blue-300">
                            <i class="mgc_group_line text-xs me-1"></i> Team Player
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] dark:bg-amber-500/15 dark:text-amber-300">
                            <i class="mgc_trophy_line text-xs me-1"></i> Top Performer
                        </span>
                    </div>
                </div>

                <!-- Latest Feedback -->
                <div class="md:col-span-2">
                    <div class="border border-dashed border-gray-300 dark:border-gray-700 rounded-xl p-3.5 bg-slate-50/70 dark:bg-slate-900/50 h-full flex flex-col">
                        <div class="flex justify-between items-center mb-1.5">
                            <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-100">
                                Latest Feedback from PM
                            </p>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">
                                3 days ago
                            </span>
                        </div>
                        <p id="kpi-latest-feedback"
                           class="text-[11px] text-slate-600 dark:text-slate-300">
                            "Great job delivering the HRMS module before the deadline with minimal bugs.
                            Keep up the consistency on your next sprint."
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- performance kpi end -->

    </div>
</div>


                    <!-- ============================= -->
                    <!-- 🔥 CUSTOM EMPLOYEE TASK WIDGET -->
                    <!-- ============================= -->
                    <!-- this is the task list   -->
                          
                    
                 @include('partials._taskbarcheckbox')
                    <!-- this is the span end  task list-->


<span ></span>
                </div> <!-- Grid End -->

                <div class="grid 2xl:grid-cols-4 md:grid-cols-2 gap-6">
                    <div class="2xl:col-span-2 md:col-span-2">
                      <div class="card">
    <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <div>
                <h4 class="card-title">Pending Task Deadlines</h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Based on tasks assigned to your account
                </p>
            </div>
           <div>
    <button class="text-gray-600 dark:text-gray-400"
            data-fc-type="dropdown"
            data-fc-placement="left-start"
            type="button">
        <i class="mgc_more_1_fill text-xl"></i>
    </button>

    <div class="hidden fc-dropdown fc-dropdown-open:opacity-100 opacity-0 w-40 z-50 mt-2 transition-[margin,opacity] duration-300 bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 rounded-lg p-2">
        @if(!$selectedTask)
            <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                Select a task first.
            </div>
        @else
            @php
                // make sure status is normalized
                $taskStatus = strtolower($selectedTask->status);
            @endphp

            @if($taskStatus === 'pending')
                <form method="POST" action="{{ route('employee.tasks.accept', $selectedTask) }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                        <i class="mgc_add_circle_line"></i> Accept Task
                    </button>
                </form>
            @elseif($taskStatus === 'in_progress')
                <form method="POST" action="{{ route('employee.tasks.finish', $selectedTask) }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left flex items-center gap-1.5 py-1.5 px-3.5 rounded text-xs transition-all duration-300 bg-transparent text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                        <i class="mgc_filter_3_line"></i> Finished Task
                    </button>
                </form>
            @elseif($taskStatus === 'in_review')
                <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                    Waiting for review…
                </div>
            @else
                <div class="py-1.5 px-3.5 text-[11px] text-slate-400">
                    No actions available.
                </div>
            @endif
        @endif
    </div>
</div>

        </div>

        <!-- Small summary row -->
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="border border-gray-200 dark:border-gray-700 rounded-md p-2">
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mb-1">
                    Due Today
                </p>
                <div class="flex items-baseline gap-1">
                    <span id="deadline-today-count"
                          class="text-lg font-semibold text-amber-500">
                        3
                    </span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400">
                        tasks
                    </span>
                </div>
            </div>
            <div class="border border-gray-200 dark:border-gray-700 rounded-md p-2">
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mb-1">
                    This Week
                </p>
                <div class="flex items-baseline gap-1">
                    <span id="deadline-week-count"
                          class="text-lg font-semibold text-primary">
                        7
                    </span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400">
                        tasks
                    </span>
                </div>
            </div>
            <div class="border border-gray-200 dark:border-gray-700 rounded-md p-2">
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mb-1">
                    Overdue
                </p>
                <div class="flex items-baseline gap-1">
                    <span id="deadline-overdue-count"
                          class="text-lg font-semibold text-red-500">
                        1
                    </span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400">
                        task
                    </span>
                </div>
            </div>
        </div>

        <!-- ✅ SCROLLABLE LIST ONLY (parang sa screenshot) -->
        <div class="border border-gray-200 dark:border-gray-700 rounded-lg divide-y divide-gray-100 dark:divide-gray-800 max-h-56 overflow-y-auto">
            <!-- Row 1 -->
            <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-800/60">
                <div class="flex-shrink-0">
                    <div class="w-7 h-7 rounded-full border border-amber-200 bg-amber-50 flex items-center justify-center dark:bg-amber-500/10 dark:border-amber-500/40">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                        Finish Reimbursement Form UI
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        Vantage HRMS • Frontend
                    </p>
                </div>
                <div class="flex-shrink-0 text-right">
                    <p class="text-[11px] font-medium text-slate-500 dark:text-slate-300">
                        Today • <span class="text-amber-500">4:00 PM</span>
                    </p>
                </div>
            </div>

            <!-- Row 2 -->
            <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-800/60">
                <div class="flex-shrink-0">
                    <div class="w-7 h-7 rounded-full border border-blue-200 bg-blue-50 flex items-center justify-center dark:bg-blue-500/10 dark:border-blue-500/40">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                        Implement Attendance Check-in Logic
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        Vantage HRMS • Backend
                    </p>
                </div>
                <div class="flex-shrink-0 text-right">
                    <p class="text-[11px] font-medium text-slate-500 dark:text-slate-300">
                        Tomorrow • <span class="text-blue-500">6:00 PM</span>
                    </p>
                </div>
            </div>

            <!-- Row 3 -->
            <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-800/60">
                <div class="flex-shrink-0">
                    <div class="w-7 h-7 rounded-full border border-indigo-200 bg-indigo-50 flex items-center justify-center dark:bg-indigo-500/10 dark:border-indigo-500/40">
                        <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                        Review Employee Dashboard UX
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        Internal • UI/UX Polish
                    </p>
                </div>
                <div class="flex-shrink-0 text-right">
                    <p class="text-[11px] font-medium text-indigo-500">
                        In 3 days • 5:30 PM
                    </p>
                </div>
            </div>

            <!-- Row 4 (Overdue) -->
            <div class="flex items-center gap-3 px-4 py-3 bg-red-50/60 dark:bg-red-500/5 hover:bg-red-50 dark:hover:bg-red-500/10">
                <div class="flex-shrink-0">
                    <div class="w-7 h-7 rounded-full border border-red-200 bg-red-50 flex items-center justify-center dark:bg-red-500/10 dark:border-red-500/40">
                        <span class="w-2 h-2 rounded-full bg-red-400"></span>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                        Fix Overdue Reimbursement Bug
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        Reimbursement Module • Critical
                    </p>
                </div>
                <div class="flex-shrink-0 text-right">
                    <p class="text-[11px] font-medium text-red-500">
                        2 days overdue
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


                    </div>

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



<div class="col-span-1">
    <div class="card h-full flex flex-col">
        <!-- Header -->
        <div class="card-header flex justify-between items-center border-b border-gray-200/80 dark:border-gray-700/80 bg-slate-50/70 dark:bg-slate-900/40">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                    <i class="mgc_calendar_time_line text-lg"></i>
                </div>
                <div>
                    <h4 class="card-title leading-tight">Attendance &amp; Leave Summary</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        This month's presence overview
                    </p>
                </div>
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
                    <!-- Present -->
                    <button
                        type="button"
                        class="att-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-emerald-400 hover:bg-emerald-50/40 hover:dark:bg-emerald-500/10 transition-all flex flex-col items-center"
                        data-filter="present"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Present
                        </p>
                        <p class="text-xs font-semibold text-emerald-500">
                            <span id="att-present-days">18</span>
                            <span class="text-[10px] text-slate-400">days</span>
                        </p>
                    </button>

                    <!-- Late -->
                    <button
                        type="button"
                        class="att-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-amber-400 hover:bg-amber-50/40 hover:dark:bg-amber-500/10 transition-all flex flex-col items-center"
                        data-filter="late"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Late
                        </p>
                        <p class="text-xs font-semibold text-amber-500">
                            <span id="att-late-days">3</span>
                            <span class="text-[10px] text-slate-400">days</span>
                        </p>
                    </button>

                    <!-- Absent -->
                    <button
                        type="button"
                        class="att-filter-btn border border-gray-200 dark:border-gray-700 rounded-md px-2.5 py-1.5 bg-white/70 dark:bg-slate-900/40 hover:border-red-400 hover:bg-red-50/40 hover:dark:bg-red-500/10 transition-all flex flex-col items-center"
                        data-filter="absent"
                    >
                        <p class="text-slate-500 dark:text-slate-400 mb-0.5">
                            Absent
                        </p>
                        <p class="text-xs font-semibold text-red-500">
                            <span id="att-absent-days">2</span>
                            <span class="text-[10px] text-slate-400">days</span>
                        </p>
                    </button>
                </div>

                <!-- Scrollable attendance list (ito lang ang scrollable) -->
                <div id="attendance-list" data-simplebar style="max-height: 260px;">
                    <div class="space-y-3">

                        <!-- Today • Present -->
                        <div
                            class="flex items-start gap-3 border border-primary/20 dark:border-primary/40 rounded-md px-3 py-2 bg-primary/5 dark:bg-primary/10"
                            data-att-item
                            data-status="present"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-semibold">
                                    T
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5 gap-2">
                                    <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        Today • Present
                                    </p>
                                    <span class="text-[10px] text-primary font-medium">
                                        On time
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Time in: 09:01 AM • Time out: 06:02 PM
                                </p>
                            </div>
                        </div>

                        <!-- Example day: Late -->
                        <div
                            class="flex items-start gap-3 border border-amber-100 dark:border-amber-500/30 rounded-md px-3 py-2"
                            data-att-item
                            data-status="late"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-7 h-7 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-semibold dark:bg-amber-500/10 dark:text-amber-300">
                                    M
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5 gap-2">
                                    <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        01 Dec 2025 • Late
                                    </p>
                                    <span class="text-[10px] text-amber-500 font-medium">
                                        +12 mins
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Time in: 09:12 AM • Time out: 06:10 PM
                                </p>
                            </div>
                        </div>

                        <!-- Example day: Present -->
                        <div
                            class="flex items-start gap-3 border border-gray-200 dark:border-gray-700 rounded-md px-3 py-2"
                            data-att-item
                            data-status="present"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs font-semibold dark:bg-emerald-500/10 dark:text-emerald-300">
                                    F
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5 gap-2">
                                    <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        29 Nov 2025 • Present
                                    </p>
                                    <span class="text-[10px] text-emerald-500 font-medium">
                                        Normal
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Time in: 09:05 AM • Time out: 06:01 PM
                                </p>
                            </div>
                        </div>

                        <!-- Example day: On Leave (tratuhin as Absent sa filter) -->
                        <div
                            class="flex items-start gap-3 border border-blue-100 dark:border-blue-500/30 rounded-md px-3 py-2 bg-blue-50/40 dark:bg-blue-500/10"
                            data-att-item
                            data-status="absent"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-semibold dark:bg-blue-500/10 dark:text-blue-300">
                                    Th
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5 gap-2">
                                    <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        28 Nov 2025 • On Leave
                                    </p>
                                    <span class="text-[10px] text-blue-600 font-medium">
                                        VL approved
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Reason: Family appointment • Full day
                                </p>
                            </div>
                        </div>

                        <!-- Example day: Absent -->
                        <div
                            class="flex items-start gap-3 border border-red-100 dark:border-red-500/30 rounded-md px-3 py-2 bg-red-50/50 dark:bg-red-500/10"
                            data-att-item
                            data-status="absent"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-7 h-7 rounded-full bg-red-50 text-red-600 flex items-center justify-center text-xs font-semibold dark:bg-red-500/10 dark:text-red-300">
                                    W
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5 gap-2">
                                    <p class="text-[12px] font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        27 Nov 2025 • Absent
                                    </p>
                                    <span class="text-[10px] text-red-500 font-medium">
                                        No time in
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Please coordinate with HR to regularize this day.
                                </p>
                            </div>
                        </div>

                        <!-- Pwede ka mag-duplicate pa ng blocks above for more days -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



                </div> <!-- Grid End -->

            </main>


        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>




</x-dashlayout>
  <!-- Plugin Js -->
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>
    <script src="assets/libs/@frostui/tailwindcss/frostui.js"></script>

    <!-- App Js -->
    <script src="assets/js/app.js"></script>

    <!-- Apexcharts js -->
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Dashboard Project Page js -->
    <script src="assets/js/pages/dashboard.js"></script>

    <!-- ✅ Task Progress Logic + Auto move checked tasks to bottom -->
<!-- ✅ Task Progress Logic + Auto move checked tasks to bottom + MODAL confirm -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        /* ==========================================================
         * ✅ TASK WIDGET: progress + reorder + modal confirm
         * ========================================================== */
        const taskContainer   = document.getElementById('employee-task-list');

        const summaryText     = document.getElementById('task-summary-text');
        const summaryPercent  = document.getElementById('task-summary-percent');
        const summaryBar      = document.getElementById('task-summary-bar');
        const taskCountLabel  = document.getElementById('task-count-label');

        // 🔔 Modal elements (scoped to My Tasks Today card)
        const modal           = document.getElementById('task-modal');
        const modalText       = document.getElementById('task-modal-text');
        const modalYes        = document.getElementById('task-modal-yes');
        const modalNo         = document.getElementById('task-modal-no');
        const modalClose      = document.getElementById('task-modal-close');

        let pendingRow        = null;
        let pendingCheckbox   = null;

        function getTaskRows() {
            if (!taskContainer) return [];
            return Array.from(taskContainer.querySelectorAll('[data-task-row]'));
        }

        function updateTasks() {
            if (!taskContainer) return;

            const rows       = getTaskRows();
            const checkboxes = taskContainer.querySelectorAll('.employee-task-checkbox');

            const total         = checkboxes.length;
            let completed       = 0;
            const pendingRows   = [];
            const completedRows = [];

            rows.forEach(function (row) {
                const cb    = row.querySelector('.employee-task-checkbox');
                const title = row.querySelector('.task-title');
                if (!cb) return;

                if (cb.checked) {
                    completed++;
                    row.classList.add('bg-gray-50', 'dark:bg-gray-900/40', 'opacity-80');
                    if (title) title.classList.add('line-through');
                    completedRows.push(row);
                } else {
                    row.classList.remove('bg-gray-50', 'dark:bg-gray-900/40', 'opacity-80');
                    if (title) title.classList.remove('line-through');
                    pendingRows.push(row);
                }
            });

            // 🔁 Reorder DOM: pending tasks first, completed tasks at the bottom
            while (taskContainer.firstChild) {
                taskContainer.removeChild(taskContainer.firstChild);
            }
            pendingRows.forEach(row => taskContainer.appendChild(row));
            completedRows.forEach(row => taskContainer.appendChild(row));

            const percent = total ? Math.round((completed / total) * 100) : 0;

            if (summaryText) {
                summaryText.textContent = completed + ' of ' + total + ' tasks completed';
            }
            if (summaryPercent) {
                summaryPercent.textContent = percent + '%';
            }
            if (summaryBar) {
                summaryBar.style.width = percent + '%';
            }
            if (taskCountLabel) {
                taskCountLabel.textContent = total;
            }
        }

        function openModal(titleText) {
            if (!modal || !modalText) return;

            if (titleText) {
                modalText.textContent =
                    'You already finished "' + titleText.trim() + '". Mark as completed?';
            } else {
                modalText.textContent = 'You already finished this task. Mark as completed?';
            }
            modal.classList.remove('hidden');
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            pendingRow      = null;
            pendingCheckbox = null;
        }

        // ✅ Attach listeners (with modal confirm + lock after YES)
        if (taskContainer) {
            taskContainer.querySelectorAll('.employee-task-checkbox').forEach(function (cb) {
                const row   = cb.closest('[data-task-row]');
                const title = row ? row.querySelector('.task-title') : null;

                // Kung pre-checked na sa load, i-lock na agad (ibig sabihin done na sa DB)
                if (cb.checked) {
                    cb.disabled = true;
                    cb.dataset.locked = '1';
                }

                cb.addEventListener('change', function () {
                    // Skip kung locked na
                    if (cb.dataset.locked === '1') return;

                    if (cb.checked) {
                        // ✅ Show modal, hawakan muna kung aling row/checkbox
                        pendingRow      = row;
                        pendingCheckbox = cb;
                        openModal(title ? title.textContent : null);
                    } else {
                        // Kung na-uncheck lang (walang modal scenario)
                        pendingRow      = null;
                        pendingCheckbox = null;
                        updateTasks();
                    }
                });
            });
        }

        // ✅ YES → lock checkbox, reorder, update progress
        if (modalYes) {
            modalYes.addEventListener('click', function () {
                if (pendingCheckbox) {
                    pendingCheckbox.disabled = true;
                    pendingCheckbox.dataset.locked = '1';
                }
                closeModal();
                updateTasks();
            });
        }

        // ✅ NO → ibalik sa unchecked, walang lock, walang finalize
        if (modalNo) {
            modalNo.addEventListener('click', function () {
                if (pendingCheckbox) {
                    pendingCheckbox.checked = false;
                }
                closeModal();
                updateTasks();
            });
        }

        // ❌ X close behaves same as "No"
        if (modalClose) {
            modalClose.addEventListener('click', function () {
                if (pendingCheckbox) {
                    pendingCheckbox.checked = false;
                }
                closeModal();
                updateTasks();
            });
        }

        // Initial render (para sa pre-checked / existing state)
        updateTasks();


        /* ==========================================================
         * ⏰ EMPLOYEE TIME + SIGN IN WIDGET
         * ========================================================== */
        const timeEl   = document.getElementById('employee-clock-time');
        const dateEl   = document.getElementById('employee-clock-date');
        const btn      = document.getElementById('employee-signin-btn');
        const statusEl = document.getElementById('employee-status-text');
        const workedEl = document.getElementById('employee-worked-hours');

        let signedIn   = false;
        let signInTime = null;

        function updateClock() {
            if (!timeEl || !dateEl) return;

            const now = new Date();

            // Time in Asia/Manila
            const timeStr = now.toLocaleTimeString('en-PH', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
                timeZone: 'Asia/Manila',
            });

            const dateStr = now.toLocaleDateString('en-PH', {
                weekday: 'long',
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                timeZone: 'Asia/Manila',
            });

            timeEl.textContent = timeStr;
            dateEl.textContent = dateStr;

            // Update worked hours (simple calc from signInTime)
            if (signedIn && signInTime && workedEl) {
                const nowPH = new Date(
                    now.toLocaleString('en-US', { timeZone: 'Asia/Manila' })
                );
                const diffMs  = nowPH - signInTime;
                const diffMin = Math.floor(diffMs / 60000);
                const h       = Math.floor(diffMin / 60);
                const m       = diffMin % 60;
                workedEl.textContent = h + 'h ' + (m < 10 ? '0' + m : m) + 'm';
            }
        }

        // Initial clock + interval
        updateClock();
        setInterval(updateClock, 1000);

        if (btn && statusEl) {
            btn.addEventListener('click', function () {
                if (!signedIn) {
                    // SIGN IN
                    signedIn = true;

                    // Save sign-in time in Asia/Manila
                    const nowPHStr = new Date().toLocaleString('en-US', {
                        timeZone: 'Asia/Manila',
                    });
                    signInTime = new Date(nowPHStr);

                    statusEl.innerHTML =
                        'You are currently <span class="text-emerald-500">signed in</span>.';
                    btn.textContent = 'Sign Out';
                    btn.classList.remove('bg-primary');
                    btn.classList.add('bg-red-500');
                } else {
                    // SIGN OUT
                    signedIn   = false;
                    signInTime = null;

                    statusEl.innerHTML =
                        'You are currently <span class="text-red-500">not signed in</span>.';
                    btn.textContent = 'Sign In';
                    btn.classList.remove('bg-red-500');
                    btn.classList.add('bg-primary');

                    if (workedEl) {
                        workedEl.textContent = '0h 00m';
                    }
                }
            });
        }
    });


      document.addEventListener('DOMContentLoaded', function () {
        const filterButtons = document.querySelectorAll('.att-filter-btn');
        const listContainer = document.getElementById('attendance-list');

        if (!listContainer) return;

        const items = listContainer.querySelectorAll('[data-att-item]');
        let currentFilter = 'all';

        function applyAttendanceFilter() {
            items.forEach(function (item) {
                const status = item.dataset.status; // present | late | absent

                if (currentFilter === 'all' || currentFilter === status) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const selected = this.dataset.filter;

                // Kung same filter ulit ang klinick, balik sa "all"
                if (currentFilter === selected) {
                    currentFilter = 'all';
                } else {
                    currentFilter = selected;
                }

                // UI state ng buttons (active ring/bg)
                filterButtons.forEach(function (b) {
                    b.classList.remove(
                        'ring-1',
                        'ring-primary',
                        'bg-primary/5',
                        'dark:bg-primary/15'
                    );
                });

                if (currentFilter !== 'all') {
                    this.classList.add(
                        'ring-1',
                        'ring-primary',
                        'bg-primary/5',
                        'dark:bg-primary/15'
                    );
                }

                applyAttendanceFilter();
            });
        });

        // Initial render (no filter – show all)
        applyAttendanceFilter();
    });

      document.addEventListener('DOMContentLoaded', function () {
        const hrFilterButtons = document.querySelectorAll('.hr-filter-btn');
        const hrListContainer = document.getElementById('hr-request-list');

        if (!hrListContainer) return;

        const hrItems = hrListContainer.querySelectorAll('[data-hr-item]');
        let currentHrFilter = 'all';

        function applyHrFilter() {
            hrItems.forEach(function (item) {
                const status = item.dataset.status; // pending | approved | rejected

                if (currentHrFilter === 'all' || currentHrFilter === status) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        hrFilterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const selected = this.dataset.filter;

                // same click = toggle off (back to all)
                if (currentHrFilter === selected) {
                    currentHrFilter = 'all';
                } else {
                    currentHrFilter = selected;
                }

                // UI state for buttons
                hrFilterButtons.forEach(function (b) {
                    b.classList.remove(
                        'ring-1',
                        'ring-primary',
                        'bg-primary/5',
                        'dark:bg-primary/15'
                    );
                });

                if (currentHrFilter !== 'all') {
                    this.classList.add(
                        'ring-1',
                        'ring-primary',
                        'bg-primary/5',
                        'dark:bg-primary/15'
                    );
                }

                applyHrFilter();
            });
        });

        // Initial render
        applyHrFilter();
    });


       document.addEventListener('DOMContentLoaded', function () {
        // ==========================
        // HR FILTER
        // ==========================
        const hrFilterButtons = document.querySelectorAll('.hr-filter-btn');
        const hrListContainer = document.getElementById('hr-request-list');

        let currentHrFilter = 'all';

        if (hrListContainer) {
            const hrItems = hrListContainer.querySelectorAll('[data-hr-item]');

            function applyHrFilter() {
                hrItems.forEach(function (item) {
                    const status = item.dataset.status; // pending | approved | rejected

                    if (currentHrFilter === 'all' || currentHrFilter === status) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });
            }

            hrFilterButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const selected = this.dataset.filter;

                    // same filter clicked again = reset to ALL
                    if (currentHrFilter === selected) {
                        currentHrFilter = 'all';
                    } else {
                        currentHrFilter = selected;
                    }

                    // UI state for buttons
                    hrFilterButtons.forEach(function (b) {
                        b.classList.remove(
                            'ring-1',
                            'ring-primary',
                            'bg-primary/5',
                            'dark:bg-primary/15'
                        );
                    });

                    if (currentHrFilter !== 'all') {
                        this.classList.add(
                            'ring-1',
                            'ring-primary',
                            'bg-primary/5',
                            'dark:bg-primary/15'
                        );
                    }

                    applyHrFilter();
                });
            });

            applyHrFilter();
        }

        // ==========================
        // HR VIEW DETAILS MODAL
        // ==========================
        const hrModal = document.getElementById('hr-request-modal');
        const hrModalTitle = document.getElementById('hr-modal-title');
        const hrModalTypePill = document.getElementById('hr-modal-type-pill');
        const hrModalStatusPill = document.getElementById('hr-modal-status-pill');
        const hrModalAmountPill = document.getElementById('hr-modal-amount-pill');
        const hrModalApprovedBy = document.getElementById('hr-modal-approved-by');
        const hrModalUpdated = document.getElementById('hr-modal-updated');
        const hrModalNotes = document.getElementById('hr-modal-notes');

        const hrModalClose = document.getElementById('hr-modal-close');
        const hrModalCloseFooter = document.getElementById('hr-modal-close-footer');

        function setStatusPill(statusText) {
            // clear classes
            hrModalStatusPill.className =
                'inline-flex items-center px-2.5 py-1 rounded-full text-[11px]';

            const base = 'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] ';

            const status = statusText.toLowerCase();

            if (status.includes('pending')) {
                hrModalStatusPill.className =
                    base + 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-200';
            } else if (status.includes('approved')) {
                hrModalStatusPill.className =
                    base + 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-200';
            } else if (status.includes('rejected')) {
                hrModalStatusPill.className =
                    base + 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-200';
            } else {
                hrModalStatusPill.className =
                    base + 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200';
            }

            hrModalStatusPill.textContent = 'Status: ' + statusText;
        }

        function openHrModal(data) {
            if (!hrModal) return;

            hrModalTitle.textContent = data.title || 'HR Request';
            hrModalTypePill.textContent = 'Type: ' + (data.type || '—');
            hrModalAmountPill.textContent = 'Amount: ' + (data.amount || '—');

            setStatusPill(data.status || '—');

            hrModalApprovedBy.innerHTML = data.approvedBy || '—';
            hrModalUpdated.textContent = data.updated || '—';
            hrModalNotes.textContent = data.notes || '—';

            hrModal.classList.remove('hidden');
        }

        function closeHrModal() {
            if (!hrModal) return;
            hrModal.classList.add('hidden');
        }

        // Attach listeners sa lahat ng "View details"
        document.querySelectorAll('.hr-view-details').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const data = {
                    title: this.dataset.title,
                    type: this.dataset.type,
                    amount: this.dataset.amount,
                    status: this.dataset.status,
                    approvedBy: this.dataset.approvedBy,
                    updated: this.dataset.updated,
                    notes: this.dataset.notes,
                };

                openHrModal(data);
            });
        });

        if (hrModalClose) {
            hrModalClose.addEventListener('click', closeHrModal);
        }
        if (hrModalCloseFooter) {
            hrModalCloseFooter.addEventListener('click', closeHrModal);
        }

        // Optional: close modal when clicking outside panel
        if (hrModal) {
            hrModal.addEventListener('click', function (e) {
                if (e.target === hrModal) {
                    closeHrModal();
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
    const timeEl          = document.getElementById('employee-clock-time');
    const dateEl          = document.getElementById('employee-clock-date');
    const statusTextEl    = document.getElementById('employee-status-text');
    const signinInfoEl    = document.getElementById('employee-signin-info');
    const signinBtn       = document.getElementById('employee-signin-btn');
    const workedHoursEl   = document.getElementById('employee-worked-hours');

    let signedIn   = false;
    let signedInAt = null;

    // ⏰ update digital time + date
    function updateClock() {
        const now = new Date();

        const timeStr = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
        });

        const dateStr = now.toLocaleDateString('en-US', {
            weekday: 'long',
            month: 'short',
            day: '2-digit',
            year: 'numeric',
        });

        if (timeEl) timeEl.textContent = timeStr;
        if (dateEl) dateEl.textContent = dateStr;

        // worked hours kung naka-sign in
        if (signedIn && signedInAt && workedHoursEl) {
            const diffMs       = now - signedInAt;
            const totalMinutes = Math.floor(diffMs / 60000);
            const hours        = Math.floor(totalMinutes / 60);
            const minutes      = totalMinutes % 60;
            workedHoursEl.textContent = `${hours}h ${String(minutes).padStart(2,'0')}m`;
        }
    }

    updateClock();
    setInterval(updateClock, 1000);

    // 🔁 sign in / sign out toggle
    if (signinBtn) {
        signinBtn.addEventListener('click', function () {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true,
            });

            if (!signedIn) {
                // SIGN IN
                signedIn   = true;
                signedInAt = now;

                statusTextEl.innerHTML =
                    'You are currently <span class="text-emerald-500">signed in</span>.';

                signinInfoEl.textContent =
                    `Signed in today at ${timeStr}.`;

                signinBtn.textContent = 'Sign Out';
                signinBtn.classList.remove('bg-primary', 'hover:bg-primary/90');
                signinBtn.classList.add('bg-red-500', 'hover:bg-red-600');

                if (workedHoursEl) workedHoursEl.textContent = '0h 00m';
            } else {
                // SIGN OUT
                signedIn = false;

                statusTextEl.innerHTML =
                    'You are currently <span class="text-red-500">not signed in</span>.';

                signinInfoEl.textContent =
                    `Last sign out at ${timeStr}.`;

                signinBtn.textContent = 'Sign In';
                signinBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                signinBtn.classList.add('bg-primary', 'hover:bg-primary/90');
            }
        });
    }
});
</script>
