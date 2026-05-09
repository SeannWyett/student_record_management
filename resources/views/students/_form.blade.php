{{-- Reusable student form for create and edit --}}
{{-- Usage: Include this partial in create/edit views --}}
{{-- Pass $student (null for create, model for edit) --}}
{{-- Set $action and $method in the including view --}}

<form action="{{ $action ?? '#' }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if(isset($method) && $method === 'PUT')
        @method('PUT')
    @endif

    {{-- Backend connection notes:
        - Set $action to the appropriate route (e.g., route('students.store') for create, route('students.update', $student) for edit)
        - Set $method to 'POST' for create, 'PUT' for edit
        - Pass $student model for edit to pre-fill fields
        - Handle form submission in the controller
        - For profile_picture, store the uploaded file and save the path to the database
    --}}

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $student->name ?? '') }}" required class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div>
            <label for="student_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Student ID</label>
            <input type="text" name="student_id" id="student_id" value="{{ old('student_id', $student->student_id ?? '') }}" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $student->email ?? '') }}" required class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Phone</label>
            <input type="tel" name="phone" id="phone" maxlength="11" pattern="[0-9]{11}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11)" value="{{ old('phone', $student->phone ?? '') }}" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div>
            <label for="gender" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Gender</label>
            <select name="gender" id="gender" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender', $student->gender ?? '') === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $student->gender ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div>
            <label for="date_of_birth" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Date of Birth</label>
            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div class="sm:col-span-2">
            <label for="address" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Address</label>
            <textarea name="address" id="address" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('address', $student->address ?? '') }}</textarea>
        </div>

        <div>
            <label for="courses_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Course</label>
            <select name="courses_id" id="courses_id" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Select Course</option>
                <option value="1" {{ old('courses_id', $student->courses_id ?? '') == 1 ? 'selected' : '' }}>Information Technology</option>
                <option value="2" {{ old('courses_id', $student->courses_id ?? '') == 2 ? 'selected' : '' }}>Computer Science</option>
                <option value="3" {{ old('courses_id', $student->courses_id ?? '') == 3 ? 'selected' : '' }}>Information System</option>
            </select>
        </div>

        <div>
            <label for="year_level" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Year Level</label>
            <select name="year_level" id="year_level" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Select Year</option>
                <option value="1" {{ old('year_level', $student->year_level ?? '') == 1 ? 'selected' : '' }}>1st Year</option>
                <option value="2" {{ old('year_level', $student->year_level ?? '') == 2 ? 'selected' : '' }}>2nd Year</option>
                <option value="3" {{ old('year_level', $student->year_level ?? '') == 3 ? 'selected' : '' }}>3rd Year</option>
                <option value="4" {{ old('year_level', $student->year_level ?? '') == 4 ? 'selected' : '' }}>4th Year</option>
            </select>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
            <select name="status" id="status" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Select Status</option>
                <option value="regular" {{ old('status', $student->status ?? '') === 'regular' ? 'selected' : '' }}>Regular</option>
                <option value="irregular" {{ old('status', $student->status ?? '') === 'irregular' ? 'selected' : '' }}>Irregular</option>
                <option value="dropped" {{ old('status', $student->status ?? '') === 'dropped' ? 'selected' : '' }}>Dropped</option>
            </select>
        </div>

        <div>
            <label for="guardian_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Guardian Name</label>
            <input type="text" name="guardian_name" id="guardian_name" value="{{ old('guardian_name', $student->guardian_name ?? '') }}" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div>
            <label for="guardian_phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Guardian Phone</label>
            <input type="tel" name="guardian_phone" id="guardian_phone" maxlength="11" pattern="[0-9]{11}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11)" value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}" class="mt-1 block w-full rounded-2xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div class="sm:col-span-2">
            <label for="profile_picture" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Profile Picture</label>
            <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="mt-1 block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-700 dark:file:text-slate-300">
            @if(isset($student) && $student->profile_picture)
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Current: <a href="{{ asset('storage/'.$student->profile_picture) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View Image</a></p>
            @endif
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            {{ $student ? 'Update Student' : 'Create Student' }}
        </button>
    </div>
</form>
