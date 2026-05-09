<x-guest-layout>
    <div class="text-center">
        <h1 class="text-2xl font-semibold text-slate-900">{{ __('Verify Your Email Address') }}</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            {{ __('Thanks for signing up! Before getting started, please verify your email address by clicking the link we just emailed to you. If you did not receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-6 rounded-3xl border border-blue-100 bg-sky-50 px-4 py-4 text-sm text-slate-700">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 space-y-4 rounded-3xl border border-blue-100 bg-white/90 p-6 shadow-lg">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full justify-center">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
