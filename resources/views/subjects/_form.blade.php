{{-- Reusable subject form for create and edit --}}
{{-- Usage: Include this partial in create/edit views --}}
{{-- Pass $subject (null for create, model for edit) --}}
{{-- Set $action and $method in the including view --}}

<form action="{{ $action ?? '#' }}" method="POST" class="space-y-6">
    @csrf
    @if(isset($method) && $method === 'PUT')
        @method('PUT')
    @endif

    {{-- Hidden input to redirect back to course after update --}}
    <input type="hidden" name="redirect_course" value="{{ request()->query('course_id') }}">

    {{-- Backend connection notes:
        - Set $action to the appropriate route (e.g., route('subjects.store') for create, route('subjects.update', $subject) for edit)
        - Set $method to 'POST' for create, 'PUT' for edit
        - Pass $subject model for edit to pre-fill fields
        - Handle form submission in the controller
    --}}

    @error('subject')
        <div class="rounded-md bg-red-50 p-4 mb-6">
            <div class="flex">
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        {{ $message }}
                    </h3>
                </div>
            </div>
        </div>
    @enderror

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="code" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Subject Code</label>
            <input type="text" name="code" id="code" value="{{ old('code', $subject->code ?? '') }}" required class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            @error('code')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Subject Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $subject->name ?? '') }}" required class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            @error('name')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="units" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Units</label>
            <input type="number" name="units" id="units" value="{{ old('units', $subject->units ?? '') }}" step="0.1" min="0" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            @error('units')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            {{ $subject ? 'Update Subject' : 'Create Subject' }}
        </button>
    </div>
</form>
