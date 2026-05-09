<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Student Profile</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Detailed student information from the record management system.</p>
            </div>

            <div class="mt-4 sm:mt-0 flex gap-2">
                <a href="{{ route('subjects.index', ['student_id' => $student->id]) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    View Grades
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-6 lg:p-8">
                        <div class="lg:grid lg:grid-cols-[1fr_auto] lg:items-start gap-8">
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-2xl font-semibold text-slate-900 dark:text-white">Profile Overview</h3>
                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">This page displays the student details. Connect the view to the controller by passing a <code>$student</code> model instance.</p>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Student Name</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $student->name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Student ID</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $student->student_id ?? 'N/A' }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Email</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $student->email ?? 'N/A' }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Phone</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $student->phone ?? 'N/A' }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Gender</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $student->gender ?? 'N/A' }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Date of Birth</p>
                                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ optional($student->date_of_birth)->format('Y M D') ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-6 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Profile Picture</p>
                                        <p class="mt-1 text-xs text-slate-400">Displayed from the student record.</p>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-center">
                                    <div class="h-40 w-40 rounded-3xl overflow-hidden border-4 border-white shadow-lg bg-white dark:bg-slate-900">
                                        <img src="{{ $student->profile_picture ? asset('storage/'.$student->profile_picture) : 'https://via.placeholder.com/320x320?text=Profile+Picture' }}" alt="Profile picture of {{ $student->name ?? 'student' }}" class="h-full w-full object-cover" />
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="mt-10 grid gap-6 lg:grid-cols-2">
                            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-6">
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Enrollment Details</h3>
                                <div class="mt-5 space-y-4 text-sm text-slate-600 dark:text-slate-300">
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Course</p>
                                        <p>{{ $student->course->name ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Year Level</p>
                                        <p>{{ $student->year_level ? $student->year_level.'rd Year' : 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Status</p>
                                        <p class="capitalize">{{ $student->status ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-6">
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Contact & Guardian</h3>
                                <div class="mt-5 space-y-4 text-sm text-slate-600 dark:text-slate-300">
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Address</p>
                                        <p>{{ $student->address ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Guardian Name</p>
                                        <p>{{ $student->guardian_name ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">Guardian Phone</p>
                                        <p>{{ $student->guardian_phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center gap-4">
                            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition duration-200 min-w-0">
                                <span class="text-black">← Back to Students</span>
                            </a>

                            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 min-w-0">
                                <span class="text-black">Edit Student</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
