<x-mail::message>
# Welcome to Student Record Management System

Hello **{{ $user->name }}**,

Your account has been successfully created in the Student Record Management System.

**Account Details:**
- **Email:** {{ $user->email }}
- **Role:** {{ ucfirst($user->role) }}
- **Registration Date:** {{ $user->created_at->format('F j, Y') }}

You can now log in to your account and access the system.

<x-mail::button :url="url('/')">
Visit System
</x-mail::button>

If you have any questions, please contact the administrator.

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>