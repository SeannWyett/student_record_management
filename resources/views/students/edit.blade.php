<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Edit Student</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Update the student details below.</p>
            </div>
        </div>
    </x-slot>

    {{--
        Backend connection notes:
        - Pass the existing $student model to this view.
        - Set the form action to route('students.update', $student).
        - Use PUT method for update.
        - Handle validation and update in StudentController@update.
    --}}

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6">
                @include('students._form', [
                    'action' => route('students.update', $student),
                    'method' => 'PUT',
                    'student' => $student,
                ])
            </div>
        </div>
    </div>
</x-app-layout>
