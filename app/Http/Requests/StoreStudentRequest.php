<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user && $user->role === 'admin') {
            return true;
        }

        $student = $user->student;

        return $student && $this->route('student')->id === $student->id;
    }
    
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'student_id'      => 'nullable|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'nullable|string|max:11',
            'gender'          => 'nullable|in:Male,Female',
            'date_of_birth'   => 'nullable|date',
            'address'         => 'nullable|string',
            'courses_id'      => 'nullable|integer|exists:courses,id',
            'year_level'      => 'nullable|integer|between:1,4',
            'status'          => 'nullable|in:regular,irregular,dropped',
            'guardian_name'   => 'nullable|string|max:255',
            'guardian_phone'  => 'nullable|string|max:11',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'student_id' => 'required|unique:students,student_id',
        ];
    }
}
