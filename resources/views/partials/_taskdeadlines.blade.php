<div class="col-span-1">
    <div class="card h-full flex flex-col overflow-hidden">
        <!-- Header with Gradient -->
        <div class="card-header flex justify-between items-center border-b border-gray-200/80 dark:border-gray-700/80 bg-gradient-to-r from-slate-50 to-slate-100/50 dark:from-slate-900/60 dark:to-slate-900/40">
            <div>
                <h4 class="card-title leading-tight flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 dark:bg-primary/20 flex items-center justify-center">
                        <i class="mgc_time_line text-primary text-base"></i>
                    </span>
                    Pending Task Deadlines
                </h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 ml-10">
                    Based on tasks assigned to your account
                </p>
            </div>
       
        </div>

        <!-- Body -->
        <div class="py-4 flex-1 flex flex-col bg-gradient-to-b from-transparent to-slate-50/30 dark:to-slate-900/30">
            <div class="px-6 space-y-4 flex-1 flex flex-col">

                <!-- Top mini stats (clickable filters) with enhanced design -->
                <div class="grid grid-cols-3 gap-3 text-center text-[10px]">
                    <!-- Due Today -->
                    <button
                        type="button"
                        class="deadline-filter-btn deadline-filter-today group relative border-2 border-amber-200 dark:border-amber-500/30 rounded-lg px-3 py-2.5 bg-gradient-to-br from-amber-50 to-amber-100/50 dark:from-amber-500/10 dark:to-amber-500/5 hover:border-amber-400 dark:hover:border-amber-400/60 hover:shadow-lg hover:scale-105 transition-all duration-300 flex flex-col items-center"
                        data-filter="today"
                    >
                        <div class="absolute inset-0 bg-gradient-to-br from-amber-400/0 to-amber-400/0 group-hover:from-amber-400/10 group-hover:to-amber-400/5 rounded-lg transition-all duration-300"></div>
                        <div class="relative flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            <p class="text-slate-600 dark:text-slate-300 font-medium">
                                Due Today
                            </p>
                        </div>
                        <p class="relative text-lg font-bold text-amber-600 dark:text-amber-400">
                            <span id="deadline-today-count">0</span>
                        </p>
                    </button>

                    <!-- This Week -->
                    <button
                        type="button"
                       class="deadline-filter-btn deadline-filter-week group relative border-2 border-blue-200 dark:border-primary/30 rounded-lg px-3 py-2.5 bg-gradient-to-br from-blue-50 to-blue-100/50 dark:from-primary/10 dark:to-primary/5 hover:border-primary dark:hover:border-primary/70 hover:shadow-lg hover:scale-105 transition-all duration-300 flex flex-col items-center"

                        data-filter="week"
                    >
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/0 to-primary/0 group-hover:from-primary/10 group-hover:to-primary/5 rounded-lg transition-all duration-300"></div>
                        <div class="relative flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                            <p class="text-slate-600 dark:text-slate-300 font-medium">
                                This Week
                            </p>
                        </div>
                        <p class="relative text-lg font-bold text-primary">
                            <span id="deadline-week-count">0</span>
                        </p>
                    </button>

                    <!-- Overdue -->
                    <button
                        type="button"
                       class="deadline-filter-btn deadline-filter-overdue group relative border-2 border-red-200 dark:border-red-500/30 rounded-lg px-3 py-2.5 bg-gradient-to-br from-red-50 to-red-100/50 dark:from-red-500/10 dark:to-red-500/5 hover:border-red-400 dark:hover:border-red-400/60 hover:shadow-lg hover:scale-105 transition-all duration-300 flex flex-col items-center"

                        data-filter="overdue"
                    >
                        <div class="absolute inset-0 bg-gradient-to-br from-red-400/0 to-red-400/0 group-hover:from-red-400/10 group-hover:to-red-400/5 rounded-lg transition-all duration-300"></div>
                        <div class="relative flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse"></span>
                            <p class="text-slate-600 dark:text-slate-300 font-medium">
                                Overdue
                            </p>
                        </div>
                        <p class="relative text-lg font-bold text-red-600 dark:text-red-400">
                            <span id="deadline-overdue-count">0</span>
                        </p>
                    </button>
                </div>

                <!-- Scrollable task list -->
                <div id="deadline-list-wrapper" data-simplebar style="max-height: 260px;" class="rounded-lg">
                    <div id="deadline-list" class="space-y-2.5">
                        <!-- Tasks will be rendered here -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.task-item {
    animation: slideInUp 0.3s ease-out forwards;
}

.task-item:nth-child(1) { animation-delay: 0.05s; }
.task-item:nth-child(2) { animation-delay: 0.1s; }
.task-item:nth-child(3) { animation-delay: 0.15s; }
.task-item:nth-child(4) { animation-delay: 0.2s; }
.task-item:nth-child(5) { animation-delay: 0.25s; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rawTasks = @json($tasks ?? []);
    
    let tasks = rawTasks;
    if (rawTasks && typeof rawTasks === 'object' && !Array.isArray(rawTasks)) {
        tasks = Object.values(rawTasks);
    }
    
    let categorizedTasks = {
        today: [],
        week: [],
        overdue: [],
        all: []
    };
    
    let currentFilter = 'all';
    
    function categorizeTasks() {
        const now = new Date();
        
        const todayStart = new Date(now);
        todayStart.setHours(0, 0, 0, 0);
        const todayEnd = new Date(now);
        todayEnd.setHours(23, 59, 59, 999);
        
        const weekEnd = new Date(now);
        weekEnd.setDate(now.getDate() + (7 - now.getDay()));
        weekEnd.setHours(23, 59, 59, 999);
        
        categorizedTasks = {
            today: [],
            week: [],
            overdue: [],
            all: []
        };
        
        tasks.forEach((task) => {
            if (!task.due_date) return;
            
            const dueDate = new Date(task.due_date);
            if (isNaN(dueDate.getTime())) return;
            
            const dueDateNormalized = new Date(dueDate);
            dueDateNormalized.setHours(0, 0, 0, 0);
            
            let category;
            
            if (dueDateNormalized.getTime() === todayStart.getTime()) {
                category = 'today';
            } else if (dueDateNormalized < todayStart) {
                category = 'overdue';
            } else if (dueDateNormalized <= weekEnd) {
                category = 'week';
            } else {
                return;
            }
            
            const taskWithCategory = {...task, category, dueDate};
            categorizedTasks[category].push(taskWithCategory);
            categorizedTasks.all.push(taskWithCategory);
        });
        
        Object.keys(categorizedTasks).forEach(key => {
            categorizedTasks[key].sort((a, b) => a.dueDate - b.dueDate);
        });
    }
    
    function updateCounts() {
        const todayCount = categorizedTasks.today.length;
        const weekCount = categorizedTasks.week.length;
        const overdueCount = categorizedTasks.overdue.length;
        
        animateCount('deadline-today-count', todayCount);
        animateCount('deadline-week-count', weekCount);
        animateCount('deadline-overdue-count', overdueCount);
    }
    
    function animateCount(elementId, targetValue) {
        const element = document.getElementById(elementId);
        const currentValue = parseInt(element.textContent) || 0;
        
        if (currentValue === targetValue) return;
        
        const duration = 500;
        const steps = 20;
        const increment = (targetValue - currentValue) / steps;
        let current = currentValue;
        let step = 0;
        
        const timer = setInterval(() => {
            step++;
            current += increment;
            
            if (step >= steps) {
                element.textContent = targetValue;
                clearInterval(timer);
            } else {
                element.textContent = Math.round(current);
            }
        }, duration / steps);
    }
    
    function renderTasks(filter = 'all') {
        const listContainer = document.getElementById('deadline-list');
        const tasksToRender = categorizedTasks[filter] || [];
        
        if (tasksToRender.length === 0) {
            listContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-gray-800 dark:to-gray-900 flex items-center justify-center mb-4 shadow-inner">
                        <i class="mgc_task_line text-3xl text-slate-400 dark:text-gray-600"></i>
                    </div>
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mb-1">
                        ${filter === 'all' ? 'No pending deadlines' : 'No tasks in this category'}
                    </p>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500">
                        ${filter === 'all' ? "You're all caught up! 🎉" : 'Try another filter'}
                    </p>
                </div>
            `;
            return;
        }
        
        const now = new Date();
        
        const html = tasksToRender.map((task, index) => {
            const category = task.category;
            
            let colorScheme;
            if (category === 'overdue') {
                colorScheme = {
                    border: 'border-red-200 dark:border-red-500/40',
                    bg: 'bg-gradient-to-br from-red-50 to-red-100/50 dark:from-red-500/10 dark:to-red-500/5',
                    hoverBg: 'hover:from-red-100 hover:to-red-200/50 dark:hover:from-red-500/20 dark:hover:to-red-500/10',
                    text: 'text-red-600 dark:text-red-400',
                    icon: 'bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400'
                };
            } else if (category === 'today') {
                colorScheme = {
                    border: 'border-amber-200 dark:border-amber-500/40',
                    bg: 'bg-gradient-to-br from-amber-50 to-amber-100/50 dark:from-amber-500/10 dark:to-amber-500/5',
                    hoverBg: 'hover:from-amber-100 hover:to-amber-200/50 dark:hover:from-amber-500/20 dark:hover:to-amber-500/10',
                    text: 'text-amber-600 dark:text-amber-400',
                    icon: 'bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400'
                };
            } else {
                colorScheme = {
                    border: 'border-blue-200 dark:border-blue-500/40',
                    bg: 'bg-gradient-to-br from-blue-50 to-blue-100/50 dark:from-primary/10 dark:to-primary/5',
                    hoverBg: 'hover:from-blue-100 hover:to-blue-200/50 dark:hover:from-primary/20 dark:hover:to-primary/10',
                    text: 'text-blue-600 dark:text-blue-400',
                    icon: 'bg-blue-100 dark:bg-primary/20 text-blue-600 dark:text-blue-400'
                };
            }
            
            let deadlineText;
            const dueDate = task.dueDate;
            
            if (category === 'overdue') {
                const daysDiff = Math.floor((now - dueDate) / (1000 * 60 * 60 * 24));
                deadlineText = (daysDiff === 0 ? 'Just now' : daysDiff + ' day' + (daysDiff > 1 ? 's' : '') + ' overdue');
            } else if (category === 'today') {
                deadlineText = 'Today • ' + dueDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            } else {
                const daysDiff = Math.ceil((dueDate - now) / (1000 * 60 * 60 * 24));
                if (daysDiff === 1) {
                    deadlineText = 'Tomorrow • ' + dueDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                } else {
                    deadlineText = 'In ' + daysDiff + ' days • ' + dueDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                }
            }
            
            const projectName = task.project?.name || 'No Project';
            const priority = task.priority ? task.priority.charAt(0).toUpperCase() + task.priority.slice(1) : 'Normal';
            
            // Priority icon
            let priorityIcon = 'mgc_flag_3_line';
            if (priority === 'High' || priority === 'Urgent') priorityIcon = 'mgc_flag_3_fill';
            
            return `
                <a href="/employee/tasks/${task.id}" 
                   class="task-item group block border-2 ${colorScheme.border} rounded-xl px-4 py-3 ${colorScheme.bg} ${colorScheme.hoverBg} hover:shadow-xl hover:scale-[1.02] transition-all duration-300 cursor-pointer"
                   style="animation-delay: ${index * 0.05}s; opacity: 0;"
                   data-task-category="${category}">
                    
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg ${colorScheme.icon} flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                            <i class="mgc_alarm_2_line text-lg"></i>
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <h5 class="text-[13px] font-bold text-slate-900 dark:text-slate-100 truncate group-hover:text-primary transition-colors">
                                    ${task.title || 'Untitled Task'}
                                </h5>
                                <span class="flex-shrink-0 text-[10px] ${colorScheme.text} font-bold px-2 py-0.5 rounded-full bg-white/50 dark:bg-black/20 whitespace-nowrap">
                                    ${deadlineText}
                                </span>
                            </div>
                            
                            <div class="flex items-center gap-2 text-[11px] text-slate-600 dark:text-slate-400 mb-1.5">
                                <span class="flex items-center gap-1">
                                    <i class="mgc_folder_2_line text-xs"></i>
                                    ${projectName}
                                </span>
                                <span class="text-slate-300 dark:text-slate-600">•</span>
                                <span class="flex items-center gap-1">
                                    <i class="${priorityIcon} text-xs"></i>
                                    ${priority}
                                </span>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                    ${task.status || 'Pending'}
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            `;
        }).join('');
        
        listContainer.innerHTML = html;
        
        // Trigger animations
        setTimeout(() => {
            document.querySelectorAll('.task-item').forEach(item => {
                item.style.opacity = '1';
            });
        }, 10);
    }
    
    function setActiveFilter(filter) {
        if (currentFilter === filter) {
            filter = 'all';
        }
        
        document.querySelectorAll('.deadline-filter-btn').forEach(btn => {
            btn.classList.remove('ring-4', 'ring-offset-2', 'ring-offset-white', 'dark:ring-offset-slate-900');
            btn.classList.remove('ring-amber-300', 'ring-primary/30', 'ring-red-300', 'scale-105');
        });
        
        if (filter !== 'all') {
            const activeBtn = document.querySelector(`[data-filter="${filter}"]`);
            if (activeBtn) {
                activeBtn.classList.add('ring-4', 'ring-offset-2', 'ring-offset-white', 'dark:ring-offset-slate-900', 'scale-105');
                if (filter === 'today') {
                    activeBtn.classList.add('ring-amber-300');
                } else if (filter === 'week') {
                    activeBtn.classList.add('ring-primary/30');
                } else if (filter === 'overdue') {
                    activeBtn.classList.add('ring-red-300');
                }
            }
        }
        
        currentFilter = filter;
        renderTasks(filter);
    }
    
    categorizeTasks();
    updateCounts();
    renderTasks('all');
    
    document.querySelectorAll('.deadline-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            setActiveFilter(filter);
        });
    });
    
    setInterval(() => {
        categorizeTasks();
        updateCounts();
        renderTasks(currentFilter);
    }, 60000);
});
</script>