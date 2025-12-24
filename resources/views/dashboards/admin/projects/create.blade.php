<x-dashlayout>

    <h1 class="text-center text-2xl font-bold mt-6">
        Admin Dashboard
    </h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mt-4 mb-4 p-3 rounded bg-green-100 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mt-4 mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-8 max-w-xl mx-auto bg-white shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-4">Create New User Account</h2>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1" for="name">Full Name</label>
                <input id="name"
                       type="text"
                       name="name"
                       class="form-input w-full"
                       value="{{ old('name') }}"
                       required>
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1" for="email">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       class="form-input w-full"
                       value="{{ old('email') }}"
                       required>
            </div>

            {{-- Role --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1" for="role">Role</label>
                <select id="role" name="role" class="form-select w-full" required>
                    <option value="">-- Select Role --</option>
                    <option value="{{ \App\Models\User::ROLE_EXECUTIVES }}">Executives</option>
                    <option value="{{ \App\Models\User::ROLE_HR }}">HR</option>
                    <option value="{{ \App\Models\User::ROLE_ACCOUNTING }}">Accounting</option>
                    <option value="{{ \App\Models\User::ROLE_PROJECT_MANAGER }}">Project Manager</option>
                    <option value="{{ \App\Models\User::ROLE_NORMAL_EMPLOYEE }}">Normal Employee</option>
                    <option value="{{ \App\Models\User::ROLE_VISITOR }}">Visitor</option>
                    {{-- <option value="{{ \App\Models\User::ROLE_ADMIN }}">Admin</option> --}}
                </select>
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1" for="password">Password</label>
                <input id="password"
                       type="password"
                       name="password"
                       class="form-input w-full"
                       required>
            </div>

            {{-- Confirm Password --}}
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       class="form-input w-full"
                       required>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn bg-primary text-white">
                    Create User
                </button>
            </div>
        </form>
    </div>

</x-dashlayout>
