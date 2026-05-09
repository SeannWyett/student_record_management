<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">Create Subject</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Add a new subject to the system.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6">
                @include('subjects._form', [
                    'action' => route('subjects.store'),
                    'method' => 'POST',
                    'subject' => null,
                ])
            </div>
        </div>
    </div>
</x-app-layout>
