<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-900 dark:text-white">
            Courses
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow sm:rounded-xl">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-6">
                    Available Courses
                </h3>

                @if($courses->isEmpty())
                    <p class="text-slate-600">No courses available at this time.</p>
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($courses as $course)
                            <div class="flex">
                                <x-button
                                    :text="$course->name"
                                    route="courses.show"
                                    :route-params="['course' => $course->id]"
                                />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
