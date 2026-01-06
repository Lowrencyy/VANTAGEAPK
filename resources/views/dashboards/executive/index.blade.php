<x-dashlayout>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-slate-900">Executives Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">
            Welcome, {{ $user->name }}.
        </p>

        <div class="mt-6 card">
            <div class="p-6">
                <p class="text-sm text-slate-600">
                    Placeholder page. You can customize this later.
                </p>

                <a href="{{ route('profile.show') }}"
                   class="btn bg-primary text-white mt-4">
                    Go to My Profile
                </a>
            </div>
        </div>
    </div>
</x-dashlayout>
