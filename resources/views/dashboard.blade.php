<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <!-- Success Message -->
        @if(session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <!-- Gym Header Section -->
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 p-8 text-white" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black/30"></div>
            <div class="relative z-10 flex items-center justify-center">
                <div class="text-center">
                    <h1 class="mb-2 text-4xl font-bold drop-shadow-lg">Gym Bro </h1>
                    <p class="text-lg opacity-90 drop-shadow-md">Where Fitness Meets Community</p>
                </div>
            </div>
        </div> 

        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-cyan-400/50 bg-gradient-to-br from-cyan-400/20 via-blue-500/30 to-purple-600/20 p-6 backdrop-blur-sm shadow-xl shadow-cyan-500/30 dark:border-cyan-400/60 dark:from-cyan-500/30 dark:via-blue-600/40 dark:to-purple-700/30 dark:shadow-cyan-500/40 animate-pulse">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-white dark:text-neutral-100 drop-shadow-lg">Total Members</p>
                        <h3 class="mt-2 text-3xl font-bold text-white dark:text-neutral-100 drop-shadow-lg">{{ $members->count() }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-3 dark:bg-white/30 shadow-lg shadow-cyan-500/20">
                        <svg class="h-6 w-6 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-green-400/50 bg-gradient-to-br from-green-400/20 via-emerald-500/30 to-teal-600/20 p-6 backdrop-blur-sm shadow-xl shadow-green-500/30 dark:border-green-400/60 dark:from-green-500/30 dark:via-emerald-600/40 dark:to-teal-700/30 dark:shadow-green-500/40 animate-pulse">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-white dark:text-neutral-100 drop-shadow-lg">Active Workout Plans</p>
                        <h3 class="mt-2 text-3xl font-bold text-white dark:text-neutral-100 drop-shadow-lg">{{ $activeWorkoutPlans }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-3 dark:bg-white/30 shadow-lg shadow-green-500/20">
                        <svg class="h-6 w-6 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-purple-400/50 bg-gradient-to-br from-purple-400/20 via-pink-500/30 to-rose-600/20 p-6 backdrop-blur-sm shadow-xl shadow-purple-500/30 dark:border-purple-400/60 dark:from-purple-500/30 dark:via-pink-600/40 dark:to-rose-700/30 dark:shadow-purple-500/40 animate-pulse">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-white dark:text-neutral-100 drop-shadow-lg">Enrollment Rate</p>
                        <h3 class="mt-2 text-3xl font-bold text-white dark:text-neutral-100 drop-shadow-lg">94%</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-3 dark:bg-white/30 shadow-lg shadow-purple-500/20">
                        <svg class="h-6 w-6 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Member Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-gradient-to-br from-indigo-400 via-purple-500 to-pink-500 dark:border-neutral-700 dark:from-indigo-500 dark:via-purple-600 dark:to-pink-600">
            <div class="flex h-full flex-col p-6">

                <div class="flex h-full flex-col p-6">
                <div class="mb-4 flex justify-end">
                    <form method="GET" action="{{ route('members.export') }}" class="inline">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="workout_plan_filter" value="{{ request('workout_plan_filter') }}">

                        <button type="submit"
                                class="flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export to PDF
                        </button>
                    </form>
                </div>
                <!-- Add New Member Form -->
                <div class="mb-6 rounded-lg border border-cyan-400/50 bg-gradient-to-r from-cyan-500/15 via-purple-500/15 to-pink-500/15 backdrop-blur-sm p-6 shadow-xl shadow-cyan-500/30 dark:border-cyan-400/60 dark:from-cyan-500/25 dark:via-purple-500/25 dark:to-pink-500/25 dark:shadow-cyan-500/40 animate-pulse">
                    <h2 class="mb-4 text-lg font-semibold text-white dark:text-neutral-100 drop-shadow-lg">Add New Member</h2>

                    <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                        @csrf

                        <div>
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter member name" required class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Enter phone number" required class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Enter address" required class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            @error('address')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- NEW: Workout Plan Dropdown -->
                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Workout Plan</label>
                        <select name="workout_plan_id" required class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                                <option value="">Select a workout plan</option>
                                @foreach($workoutPlans as $workoutPlan)
                                    <option value="{{ $workoutPlan->id }}" {{ old('workout_plan_id') == $workoutPlan->id ? 'selected' : '' }}>
                                        {{ $workoutPlan->plan_name }} ({{ $workoutPlan->description }})
                                    </option>
                                @endforeach
                            </select>
                            @error('workout_plan_id')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Photo Upload -->
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                                Member Photo (Optional)
                            </label>
                            <input
                                type="file"
                                name="photo"
                                accept="image/jpeg,image/png,image/jpg"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                            >
                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                JPG, PNG or JPEG. Max 2MB.
                            </p>
                            @error('photo')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                Add Member
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Search & Filter Section -->
                <div class="rounded-xl border mb-10 border-neutral-200 bg-white/10 backdrop-blur-sm p-6 dark:border-neutral-700 dark:bg-black/20">
                    <h2 class="mb-4 text-lg font-semibold text-white dark:text-neutral-100">Search & Filter Members</h2>

                    <form action="{{ route('dashboard') }}" method="GET" class="grid gap-4 md:grid-cols-3">
                        <!-- Search Input -->
                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by name or email"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white"
                            >
                        </div>

                        <!-- Workout Plan Filter Dropdown -->
                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Filter by Workout Plan</label>
                            <select
                                name="workout_plan_filter"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white"
                            >
                                <option value="">All Workout Plans</option>
                                @foreach($workoutPlans as $workoutPlan)
                                    <option value="{{ $workoutPlan->id }}" {{ request('workout_plan_filter') == $workoutPlan->id ? 'selected' : '' }}>
                                        {{ $workoutPlan->plan_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-end gap-2 md:col-span-1">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                Apply Filters
                            </button>
                            <a
                                href="{{ route('dashboard') }}"
                                class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700"
                            >
                                Clear
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Member List Table -->
                <div class="flex-1 overflow-auto">
                    <h2 class="mb-4 text-lg font-semibold text-white dark:text-neutral-100">Member List</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr class="border-b border-cyan-400/30 bg-gradient-to-r from-cyan-500/10 via-purple-500/10 to-pink-500/10 backdrop-blur-sm dark:border-cyan-400/40 dark:from-cyan-500/20 dark:via-purple-500/20 dark:to-pink-500/20 shadow-lg shadow-cyan-500/20">
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-white dark:text-neutral-400 drop-shadow-lg">Photo</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Name</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Email</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Phone</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Address</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Workout Plan</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white dark:text-neutral-300 drop-shadow-lg">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                @forelse($members as $member)
                                    <tr class="transition-all duration-300 hover:bg-gradient-to-r hover:from-cyan-500/10 hover:via-purple-500/10 hover:to-pink-500/10 hover:shadow-lg hover:shadow-cyan-500/20 hover:backdrop-blur-sm">
                                        <td class="px-4 py-3 text-sm text-white dark:text-neutral-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            @if($member->photo)
                                                <img
                                                    src="{{ Storage::url($member->photo) }}?t={{ time() }}"
                                                    alt="{{ $member->name }}"
                                                    class="h-12 w-12 rounded-full object-cover ring-2 ring-blue-100 dark:ring-blue-900"
                                                >
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                                                    {{ strtoupper(substr($member->name, 0, 2)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-white dark:text-neutral-100">{{ $member->name }}</td>
                                        <td class="px-4 py-3 text-sm text-white/80 dark:text-neutral-400">{{ $member->email }}</td>
                                        <td class="px-4 py-3 text-sm text-white/80 dark:text-neutral-400">{{ $member->phone }}</td>
                                        <td class="px-4 py-3 text-sm text-white/80 dark:text-neutral-400">{{ $member->address }}</td>
                                        <td class="px-4 py-3 text-sm text-white/80 dark:text-neutral-400">
                                            {{ $member->workoutPlan ? $member->workoutPlan->plan_name : 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <button onclick="editMember({{ $member->id }}, '{{ $member->name }}', '{{ $member->email }}', '{{ $member->phone }}', '{{ $member->address }}', {{ $member->workout_plan_id }}, '{{ $member->photo }}' )"
                                                    class="text-yellow-400 transition-colors hover:text-yellow-300 dark:text-yellow-400 dark:hover:text-yellow-300">
                                                Edit
                                            </button>
                                            <span class="mx-1 text-white/60">|</span>
                                            <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this member?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 transition-colors hover:text-red-300 dark:text-red-400 dark:hover:text-red-300">Trash</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-sm text-white/70 dark:text-neutral-400">
                                            No members found. Add your first member above!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div id="editMemberModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
        <div class="w-full max-w-2xl rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">Edit Member</h2>

            <form id="editMemberForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Name</label>
                        <input type="text" id="edit_name" name="name" required
                               class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Email</label>
                        <input type="email" id="edit_email" name="email" required
                               class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Phone</label>
                        <input type="tel" id="edit_phone" name="phone" required
                               class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Address</label>
                        <input type="text" id="edit_address" name="address" required
                               class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Workout Plan</label>
                        <select id="edit_workout_plan_id" name="workout_plan_id" required
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white">
                            <option value="">Select a workout plan</option>
                            @foreach($workoutPlans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->plan_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Photo Upload in Edit Modal -->
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Member Photo
                    </label>

                    <!-- Current Photo Preview -->
                    <div id="currentPhotoPreview" class="mb-3"></div>

                    <input
                        type="file"
                        id="edit_photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/jpg"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                    >
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                        Leave empty to keep current photo. JPG, PNG or JPEG. Max 2MB.
                    </p>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeEditMemberModal()"
                            class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">
                        Cancel
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                        Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editMember(id, name, email, phone, address, workoutPlanId, photo) {
            document.getElementById('editMemberModal').classList.remove('hidden');
            document.getElementById('editMemberModal').classList.add('flex');
            document.getElementById('editMemberForm').action = `/members/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_phone').value = phone;
            document.getElementById('edit_address').value = address;
            document.getElementById('edit_workout_plan_id').value = workoutPlanId || '';

            const photoPreview = document.getElementById('currentPhotoPreview');
            if (photo) {
                photoPreview.innerHTML = `
                    <div class="flex items-center gap-3 rounded-lg border border-neutral-200 p-3 dark:border-neutral-700">
                        <img id="currentPhotoImg" src="/storage/${photo}?t=${Date.now()}" alt="${name}" class="h-16 w-16 rounded-full object-cover">
                        <div>
                            <p class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Current Photo</p>
                            <p class="text-xs text-neutral-500 dark:text-neutral-400">Upload new photo to replace</p>
                        </div>
                    </div>
                `;
            } else {
                photoPreview.innerHTML = `
                    <div class="rounded-lg border border-dashed border-neutral-300 p-4 text-center dark:border-neutral-600">
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">No photo uploaded</p>
                    </div>
                `;
            }

            // Add event listener for photo preview update
            const photoInput = document.getElementById('edit_photo');
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const photoPreview = document.getElementById('currentPhotoPreview');
                        photoPreview.innerHTML = `
                            <div class="flex items-center gap-3 rounded-lg border border-neutral-200 p-3 dark:border-neutral-700">
                                <img src="${e.target.result}" alt="New photo preview" class="h-16 w-16 rounded-full object-cover">
                                <div>
                                    <p class="text-sm font-medium text-neutral-700 dark:text-neutral-300">New Photo Preview</p>
                                    <p class="text-xs text-neutral-500 dark:text-neutral-400">${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)</p>
                                </div>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function closeEditMemberModal() {
            document.getElementById('editMemberModal').classList.add('hidden');
            document.getElementById('editMemberModal').classList.remove('flex');
        }
    </script>
</x-layouts.app>
