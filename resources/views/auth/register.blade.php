<x-guest-layout>
    <style>
        body {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%) !important;
        }
    </style>
        <div class="min-h-screen flex items-center justify-center px-4 py-8">
            <div class="w-full max-w-[340px]">
                <div class="bg-white border border-blue-100 shadow-sm rounded-3xl p-4">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-2.5 w-11 h-11 rounded-full bg-blue-600 flex items-center justify-center text-white shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747C22 10.998 17.5 6.253 12 6.253z"></path>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-semibold text-blue-900">Register</h1>
                        <p class="mt-1 text-sm text-slate-500">Create your Student Record Management account.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-2 text-sm">
                        @csrf

                        <div>
                            <label for="name" class="block font-medium text-slate-700">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('name')" class="mt-1 text-[11px]" />
                        </div>

                        <div>
                            <label for="email" class="block font-medium text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                        </div>

                        <div>
                            <label for="role" class="block font-medium text-slate-700">Role</label>
                            <select id="role" name="role" required class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500">
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select role</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Student</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-1 text-xs" />
                        </div>
                        
                        <div id="student_id_field">
                            <label for="student_id" class="block font-medium text-slate-700">Student ID</label>
                            <input id="student_id" name="student_id" type="text" value="{{ old('student_id') }}" autocomplete="student-id" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('student_id')" class="mt-1 text-xs" />
                        </div>

                        <div id="admin_code_field">
                            <label for="admin_code" class="block font-medium text-slate-700">Admin Code</label>
                            <input id="admin_code" name="admin_code" type="password" value="{{ old('admin_code') }}" autocomplete="admin-code" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('admin_code')" class="mt-1 text-xs" />
                        </div>

                        <div>
                            <label for="password" class="block font-medium text-slate-700">Password</label>
                            <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                        </div>

                        <div>
                            <label for="password_confirmation" class="block font-medium text-slate-700">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-blue-500" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">Already registered?</a>
                            <button type="submit" class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-black transition hover:bg-blue-700">Register</button>
                        </div>
                    </form>
                </div>

                <p class="mt-3 text-center text-[10px] text-slate-500">Welcome to the Student Record Management system.</p>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const roleSelect = document.getElementById('role');
                const studentField = document.getElementById('student_id_field');
                const adminCodeField = document.getElementById('admin_code_field');

                function toggleStudentField() {
                    const role = roleSelect.value;

                    studentField.style.display = role === 'user' ? 'block' : 'none';
                    adminCodeField.style.display = role === 'admin' ? 'block' : 'none';
                }

                roleSelect.addEventListener('change', toggleStudentField);
                toggleStudentField();
            });
        </script>
</x-guest-layout>
