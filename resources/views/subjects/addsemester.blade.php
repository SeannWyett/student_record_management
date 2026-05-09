<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Add Semester Record</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Create a new semester enrollment record for {{ $student->name }}.</p>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-2">
                <a href="{{ route('students.show', $student) }}" class="inline-flex items-center rounded-lg bg-slate-100 px-6 py-3 text-base font-semibold text-slate-900 shadow-sm hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition duration-200">
                    Back to Profile
                </a>
                <a href="{{ route('subjects.index', ['student_id' => $student->id]) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    View Grades
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-6">
                        @include('subjects._semeterform', ['student' => $student])
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
