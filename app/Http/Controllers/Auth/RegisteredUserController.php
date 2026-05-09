<?php

namespace App\Http\Controllers\Auth;

use App\Mail\UserRegistered;
use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,user'],
            'student_id' => ['required_if:role,user', 'nullable', 'string', 'max:255'],
            'admin_code' => ['required_if:role,admin', 'nullable', 'string'],
        ], [
            'role.required' => 'The role field is required.',
            'role.in' => 'The selected role is invalid. Please choose either admin or user.',
            'student_id.required_if' => 'The student ID field is required when registering as a user.',
        ]);

        if ($request->role === 'admin' && $request->admin_code !== config('app.admin_code')) {
            return back()
                ->withInput()
                ->withErrors(['admin_code' => 'Invalid admin registration code.']);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        event(new Registered($user));

        // Send welcome email notification
        Mail::to($user->email)->send(new UserRegistered($user));

        Auth::login($user);

        if ($request->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // For student role, find or create student record
        $student = Student::firstOrCreate(
            ['student_id' => $request->student_id],
            [
                'name' => $request->name,
                'email' => $request->email,
            ]
        );

        // Check if student is already linked to another user
        if ($student->user_id !== null && $student->user_id !== $user->id) {
            $user->delete();
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'This student ID is already associated with another user account.',
                ]);
        }

        // Link the student to the user
        $student->update([
            'user_id' => $user->id,
            'email' => $request->email,
        ]);

        return redirect(route('students.show', $student));
    }
}
