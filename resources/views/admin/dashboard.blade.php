<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Admin Dashboard</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Monitor the current semester, enrollment totals, and subject participation.</p>
        </div>
    </x-slot>

    {{--
        Backend connection notes:
        - Pass $currentSemester from the controller to show the active semester.
        - Pass $totalStudents for total enrolled students this semester.
        - Pass $subjectTotals as a collection of subjects with an enrollment count field.
        Example: $subjectTotals = Subject::withCount(['enrollments' => function($query) use ($currentSemester) {
            $query->where('semester', $currentSemester);
        }])->get();
    --}}

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
                <div class="space-y-6">
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">

                        <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Active Enrollments</p>
                            <p class="mt-4 text-3xl font-semibold text-slate-900 dark:text-white">{{ $totalStudents ?? '0' }}</p>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Total students enrolled for the current semester.</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Subjects Tracked</p>
                            <p class="mt-4 text-3xl font-semibold text-slate-900 dark:text-white">{{ $totalSubjects ?? '0' }}</p>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Number of subjects included in the enrollment report.</p>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Total Students Per Course</h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <thead class="bg-white dark:bg-slate-900">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Course Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Enrolled Students</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-200 dark:divide-slate-700">
                                    @forelse($totalCourse ?? collect() as $course)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700 dark:text-slate-200">{{ $course->course->name ?? 'Unknown Course' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900 dark:text-white">{{ $course->total_students ?? '0' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                                No course totals available yet.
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
    </div>
</x-app-layout>
