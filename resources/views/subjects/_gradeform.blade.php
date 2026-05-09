{{-- Reusable grade editing form for admin --}}
{{-- Usage: Include this partial in views where admin needs to edit student grades --}}
{{-- Pass $enrollment (Enrollment model with subjects loaded) --}}
{{-- Pass $student (Student model) --}}

@if(auth()->user()->role === 'admin' && $enrollment && $enrollment->subjects->isNotEmpty())
<form action="{{ route('enrollments.updategrades', $enrollment) }}" method="POST" class="space-y-6">
    @csrf
    @method('PATCH')

    {{-- Hidden input to identify the student being edited --}}
    <input type="hidden" name="student_id" value="{{ $student->id }}">

    <div class="space-y-4">
        @foreach($enrollment->subjects as $subject)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                    {{-- Subject Info --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            {{ $subject->name }}
                        </label>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Code: {{ $subject->code }} | Units: {{ $subject->units }}</p>
                    </div>

                    {{-- Grade Input --}}
                    <div>
                        <label for="grades[{{ $subject->id }}][grade]" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Grade
                        </label>
                        <input
                            type="number"
                            name="grades[{{ $subject->id }}][grade]"
                            id="grades[{{ $subject->id }}][grade]"
                            value="{{ old('grades.' . $subject->id . '.grade', $subject->pivot->grade) }}"
                            step="0.1"
                            min="0"
                            max="100"
                            class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                        >
                        @error('grades.' . $subject->id . '.grade')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remarks Select --}}
                    <div>
                        <label for="grades[{{ $subject->id }}][remarks]" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Remarks
                        </label>
                        <select
                            name="grades[{{ $subject->id }}][remarks]"
                            id="grades[{{ $subject->id }}][remarks]"
                            class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                        >
                            <option value="Pending" {{ old('grades.' . $subject->id . '.remarks', $subject->pivot->remarks) === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Passed" {{ old('grades.' . $subject->id . '.remarks', $subject->pivot->remarks) === 'Passed' ? 'selected' : '' }}>Passed</option>
                            <option value="Failed" {{ old('grades.' . $subject->id . '.remarks', $subject->pivot->remarks) === 'Failed' ? 'selected' : '' }}>Failed</option>
                            <option value="Conditional" {{ old('grades.' . $subject->id . '.remarks', $subject->pivot->remarks) === 'Conditional' ? 'selected' : '' }}>Conditional</option>
                        </select>
                        @error('grades.' . $subject->id . '.remarks')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex justify-end">
        <button type="submit" class="relative z-10 inline-flex items-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Update Grades
        </button>
    </div>
</form>
@else
    <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-900/20">
        <p class="text-sm text-amber-800 dark:text-amber-200">
            @if(auth()->user()->role !== 'admin')
                Only administrators can edit grades.
            @elseif(!$enrollment)
                No enrollment data available.
            @else
                No subjects found for this enrollment.
            @endif
        </p>
    </div>
@endif