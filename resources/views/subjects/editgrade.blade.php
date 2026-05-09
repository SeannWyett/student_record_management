<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Edit Grades for {{ $student->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Update the selected student's grades and remarks.</p>
            </div>

            <div class="mt-4 sm:mt-0 flex gap-2">
                <a href="{{ route('students.show', $student) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    View Profile
                </a>
                <a href="{{ route('subjects.index', ['student_id' => $student->id]) }}" class="inline-flex items-center rounded-lg bg-slate-100 px-6 py-3 text-base font-semibold text-slate-900 shadow-sm hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition duration-200">
                    Back to Grades
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(auth()->user()->role !== 'admin')
                <div class="rounded-3xl border border-rose-200 bg-rose-50 p-6 dark:border-rose-900 dark:bg-rose-900/20">
                    <p class="text-sm text-rose-800 dark:text-rose-200">Only administrators can edit grades.</p>
                </div>
            @elseif(!$enrollment)
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-900/20">
                    <p class="text-sm text-amber-800 dark:text-amber-200">No enrollment subjects found for this student.</p>
                </div>
            @else
                <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6">
                    @include('subjects._gradeform', ['enrollment' => $enrollment, 'student' => $student])
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
