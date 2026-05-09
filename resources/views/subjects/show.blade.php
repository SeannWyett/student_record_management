<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">{{ $subject->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Subject details and information.</p>
            </div>

            <div class="mt-4 sm:mt-0 flex gap-2">
                <a href="{{ route('subjects.edit', $subject) }}" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Edit Subject
                </a>
                <a href="{{ route('subjects.index') }}" class="inline-flex items-center rounded-2xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">
                    Back to Subjects
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6">
                <div class="space-y-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Subject Code</p>
                            <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $subject->code ?? 'N/A' }}</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Units</p>
                            <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $subject->units ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Subject Name</p>
                        <p class="mt-2 text-base font-medium text-slate-900 dark:text-white">{{ $subject->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
