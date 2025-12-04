@php
    use App\Models\User;

    $role = auth()->check() ? auth()->user()->role : null;
@endphp

<div class="app-menu">

    <!-- Sidenav Brand Logo -->
    <a href="{{ route('dashboard') }}" class="logo-box">
        <!-- Light Brand Logo -->
        <div class="logo-light">
            <img src="{{ asset('assets/images/logo-light.png') }}" class="logo-lg" alt="Light logo">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>

        <!-- Dark Brand Logo -->
        <div class="logo-dark">
            <img src="{{ asset('assets/images/logo-dark.png') }}" class="logo-lg" alt="Dark logo" style="height: 80px" width="200px">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>
    </a>

    <!-- Sidenav Menu Toggle Button -->
    <button id="button-hover-toggle" class="absolute top-5 end-2 rounded-full p-1.5">
        <span class="sr-only">Menu Toggle Button</span>
        <i class="mgc_round_line text-xl"></i>
    </button>

    <!--- Menu -->
    <div class="srcollbar" data-simplebar>
        <ul class="menu" data-fc-type="accordion">

            {{-- ================== EMPLOYEE MENU ================== --}}
            @if ($role === User::ROLE_NORMAL_EMPLOYEE)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Employee Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Employee</li>

                <li class="menu-item">
                    {{-- Employee task dashboard (list of tasks assigned to user) --}}
                    <a href="{{ route('employee.tasks.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_calendar_line"></i></span>
                        <span class="menu-text">Task Dashboard</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_folder_2_line"></i></span>
                        <span class="menu-text">File Manager</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_coupon_line"></i></span>
                        <span class="menu-text">Tickets</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Payroll Dashboard</span>
                    </a>
                </li>

                {{-- Project section for employees (read-only / future use) --}}
                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Project</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            <a href="{{ route('employee.tasks.index') }}" class="menu-link">
                                <span class="menu-text">My Project Tasks</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Detail (coming soon)</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- ================== PROJECT MANAGER MENU ================== --}}
            @if ($role === User::ROLE_PROJECT_MANAGER)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Project Manager Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Projects</li>

                {{-- Direct board/list for PM (only own projects) --}}
                <li class="menu-item">
                    <a href="{{ route('pm.projects.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">My Projects</span>
                    </a>
                </li>

                {{-- Optional: nested project menu for future expansion --}}
                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Project</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            {{-- List of projects assigned to this PM --}}
                            <a href="{{ route('pm.projects.index') }}" class="menu-link">
                                <span class="menu-text">List</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Detail (coming soon)</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_folder_2_line"></i></span>
                        <span class="menu-text">File Manager</span>
                    </a>
                </li>
            @endif

            {{-- ================== HR MENU ================== --}}
            @if ($role === User::ROLE_HR)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">HR Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">HR</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_user_line"></i></span>
                        <span class="menu-text">Employees</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Payroll</span>
                    </a>
                </li>
            @endif

            {{-- ================== ACCOUNTING MENU ================== --}}
            @if ($role === User::ROLE_ACCOUNTING)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Accounting Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Accounting</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_coupon_line"></i></span>
                        <span class="menu-text">Accounts Payable</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_receipt_line"></i></span>
                        <span class="menu-text">Accounts Receivable</span>
                    </a>
                </li>
            @endif

            {{-- ================== EXECUTIVES MENU ================== --}}
            @if ($role === User::ROLE_EXECUTIVES)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Executive Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Executive</li>

                {{-- Exec view for overall projects & finances (full admin-style board) --}}
                <li class="menu-item">
                    <a href="{{ route('admin.projects.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Projects & Finances</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Project Progress View</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Project</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            {{-- Executive project list (with add project modal) --}}
                            <a href="{{ route('executive.projects.index') }}" class="menu-link">
                                <span class="menu-text">List</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Detail (coming soon)</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            {{-- Same page, create via modal --}}
                            <a href="{{ route('executive.projects.index') }}" class="menu-link">
                                <span class="menu-text">Create</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_presentation_line"></i></span>
                        <span class="menu-text">Reports</span>
                    </a>
                </li>
            @endif

            {{-- ================== ADMIN MENU ================== --}}
            @if ($role === User::ROLE_ADMIN)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Admin Dashboard</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('admin.projects.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Project Board</span>
                    </a>
                </li>

                <li class="menu-title">Administration</li>

                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_user_add_line"></i></span>
                        <span class="menu-text">User Management</span>
                    </a>
                </li>

                {{-- Project + Finance admin area --}}
                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Projects</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            <a href="{{ route('admin.projects.index') }}" class="menu-link">
                                <span class="menu-text">List &amp; Create</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Logs (coming soon)</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_file_lock_line"></i></span>
                        <span class="menu-text">System Logs</span>
                    </a>
                </li>
            @endif

            {{-- ================== VISITOR MENU ================== --}}
            @if ($role === User::ROLE_VISITOR)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Visitor Dashboard</span>
                    </a>
                </li>
            @endif

        </ul>
    </div>
</div>
