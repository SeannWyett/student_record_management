<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-900 dark:text-white">
            Students in {{ $subjectName }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow sm:rounded-xl">
            <div class="p-6">
                <p class="text-sm text-slate-600">
                    This page is a placeholder for the subject student list.
                    When the backend is connected, a controller should load the students
                    enrolled in <strong>{{ $subjectName }}</strong> and pass them to this view.
                </p>

                <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4">
                    <p class="font-semibold text-slate-900">Backend connection point</p>
                    <ul class="list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Use a controller action to query students for the selected subject.</li>
                        <li>Pass the students to this view as <code>$students</code>.</li>
                        <li>Render student rows inside this page once the query is ready.</li>
                    </ul>
                </div>

                <div class="mt-6 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-medium text-slate-800">Example placeholder list</p>
                    <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-slate-700">
                        Student rows will appear here after backend integration.
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
