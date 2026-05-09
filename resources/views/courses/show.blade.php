<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-slate-900 dark:text-white">{{ $course->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Subjects included in this course.</p>
            </div>

            <div class="mt-4 sm:mt-0 flex gap-2">
                <a href="{{ route('subjects.create') }}?course_id={{ $course->id }}" class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    Add Subject
                </a>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 px-6 py-3 text-base font-semibold text-slate-700 shadow-md hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition duration-200 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">
                    Back to Courses
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow sm:rounded-xl">
            <div class="p-6">
                @if($course->subjects->isEmpty())
                    <p class="text-slate-600">No subjects have been assigned to this course yet.</p>
                @else
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach($course->subjects as $subject)
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $subject->name }}</h3>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Code: {{ $subject->code ?? 'N/A' }}</p>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Units: {{ $subject->units ?? 'N/A' }}</p>
                                
                                <div class="mt-4 flex gap-2">
                                    <a href="{{ route('subjects.edit', $subject) }}?course_id={{ $course->id }}" class="flex-1 rounded-full border border-blue-600 px-3 py-1 text-center text-xs font-semibold text-blue-600 hover:bg-blue-50 dark:border-blue-500 dark:text-blue-300 dark:hover:bg-slate-800">Edit</a>
                                    
                                    <form action="{{ route('subjects.destroy', $subject) }}?course_id={{ $course->id }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-full border border-rose-600 px-3 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-500 dark:text-rose-300 dark:hover:bg-slate-800">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
