<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                @if(auth()->user()->role === 'admin')
                    <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">
                        {{ $student ? $student->name . "'s Grades" : 'Student Grades' }}
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">View grades for enrolled subjects.</p>
                @else
                    <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">My Grades</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">View your grades across all enrolled subjects.</p>
                @endif
            </div>

            <div class="mt-4 sm:mt-0 flex gap-2">
                @if(auth()->user()->role === 'admin' && $student)
                    <a href="{{ route('subjects.addsemester', $student) }}" class="relative z-10 inline-flex items-center rounded-lg bg-green-500 px-6 py-3 text-base font-semibold text-black shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200">
                        Add Semester Record
                    </a>
                    <a href="{{ route('subjects.editgrade', $student) }}" class="relative z-10 inline-flex items-center rounded-lg bg-slate-100 px-6 py-3 text-base font-semibold text-slate-900 shadow-sm hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition duration-200">
                        Edit Grades
                    </a>
                    <a href="{{ route('students.show', $student) }}" class="relative z-10 inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                        View Profile
                    </a>
                @elseif($student)
                    <a href="{{ route('students.show', $student) }}" class="relative z-10 inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                        View Profile
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(auth()->user()->role === 'user' && !$student)
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-900/20">
                    <p class="text-sm text-amber-800 dark:text-amber-200">You don't have any enrollments yet. Please contact an administrator.</p>
                </div>
            @elseif(auth()->user()->role === 'admin' && !$student)
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-900/20">
                    <p class="text-sm text-amber-800 dark:text-amber-200">Please select a student to view their grades. Use the ?student_id=ID parameter in the URL.</p>
                </div>
            @else

                    @if($semesterGroups->isEmpty())
                        <div class="overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
                            <div class="px-6 py-10 text-center">
                                <p class="text-sm text-slate-500 dark:text-slate-400">No enrolled subjects found.</p>
                            </div>
                        </div>
                    @else
                        <div class="space-y-8">
                            @foreach($semesterGroups as $semester => $semesterGroup)
                                @php
                                    $yearLevelGroups = $semesterGroup->groupBy('year_level');
                                @endphp

                                <div>
                                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">{{ $semester }}</h3>

                                    <div class="space-y-6">
                                        @foreach($yearLevelGroups as $yearLevel => $groupRows)
                                            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-4">
                                                <div class="mb-4 flex items-center justify-between gap-4">
                                                    <div>
                                                        <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Year {{ $yearLevel }}</h4>
                                                        <p class="text-sm text-slate-500 dark:text-slate-400">Subjects enrolled for {{ $semester }}, Year {{ $yearLevel }}.</p>
                                                    </div>
                                                </div>

                                                <x-subject-table
                                                    :rows="$groupRows"
                                                    title="Subjects for {{ $semester }} - Year {{ $yearLevel }}"
                                                    description="Enrolled subjects for {{ $semester }} in year level {{ $yearLevel }}."
                                                />
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
</x-app-layout>
