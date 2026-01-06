<div class="grid lg:grid-cols-4 md:grid-cols-2 gap-6 mb-6">

    {{-- IN PROGRESS --}}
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
                        <h5 class="mb-1">In Progress Task</h5>
                        <p class="text-2xl leading-none font-bold text-primary">
                            {{ $taskCounts->in_progress ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PENDING --}}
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
                        <h5 class="mb-1">Pending Task</h5>
                        <p class="text-2xl leading-none font-bold text-primary">
                            {{ $taskCounts->pending ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- IN REVIEW --}}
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
                        <p class="text-2xl leading-none font-bold text-primary">
                            {{ $taskCounts->in_review ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- COMPLETED --}}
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
                        <h5 class="mb-1">Finished Task</h5>
                        <p class="text-2xl leading-none font-bold text-primary">
                            {{ $taskCounts->completed ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
