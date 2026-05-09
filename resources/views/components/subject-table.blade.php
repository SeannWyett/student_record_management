{{--
    Usage:
    <x-subject-table :enrollments="$enrollments" />

    Connect this to the backend by passing a collection of enrollment models,
    ideally loaded with their subject relation, for example:
    $student->enrollments()->with('subject')->get();
--}}

@props([
    'rows' => collect(),
    'title' => 'Enrolled Subjects',
    'description' => 'Shows the subjects the student is enrolled in and the current grade.',
])

<div class="overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700">
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
            <thead class="bg-slate-50 dark:bg-slate-800">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Code</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Subject</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Grade</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Semester</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">School Year</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                @forelse($rows as $row)
                    @php
                        $subject = data_get($row, 'subject', $row);
                        $grade = $row->grade ?? data_get($subject, 'pivot.grade');
                        $semester = $row->semester ?? data_get($subject, 'pivot.semester');
                        $schoolYear = $row->school_year ?? data_get($subject, 'pivot.school_year');
                    @endphp
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700 dark:text-slate-200">{{ $subject->code ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700 dark:text-slate-200">{{ $subject->name ?? 'Unknown Subject' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">{{ $grade !== null ? $grade : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">{{ $semester ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">{{ $schoolYear ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                            No enrolled subjects found. Pass <code>:rows="@{{ $rows }}"</code> from the controller.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
