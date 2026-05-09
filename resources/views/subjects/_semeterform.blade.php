@if(auth()->user()->role !== 'admin')
    <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-900/20">
        <p class="text-sm text-amber-800 dark:text-amber-200">Only administrators can create a new semester enrollment record.</p>
    </div>
@else
    <form action="{{ route('enrollments.store', $student) }}" method="POST" class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6 space-y-6">
        @csrf

        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Create New Semester Enrollment</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400">Add a new semester record for this student and attach the matching course subjects automatically.</p>

        <input type="hidden" name="student_id" value="{{ $student->id }}">
        <input type="hidden" name="course_id" value="{{ $student->courses_id }}">

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="semester" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Semester</label>
                <select id="semester" name="semester" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @foreach(['1st Semester', '2nd Semester', 'Summer'] as $semesterOption)
                        <option value="{{ $semesterOption }}" {{ old('semester') === $semesterOption ? 'selected' : '' }}>{{ $semesterOption }}</option>
                    @endforeach
                </select>
                @error('semester')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="year_level" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Year Level</label>
                <select id="year_level" name="year_level" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @foreach([1, 2, 3, 4] as $level)
                        <option value="{{ $level }}" {{ old('year_level', $student->year_level) == $level ? 'selected' : '' }}>{{ $level }}{{ ['st','nd','rd'][($level - 1) % 10] ?? 'th' }} Year</option>
                    @endforeach
                </select>
                @error('year_level')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="school_year" class="block text-sm font-medium text-slate-700 dark:text-slate-300">School Year</label>
                <input id="school_year" name="school_year" type="text" value="{{ old('school_year', now()->year . ' - ' . (now()->year + 1)) }}" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="2025 - 2026">
                @error('school_year')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Create Semester Record
            </button>
        </div>
    </form>
@endif