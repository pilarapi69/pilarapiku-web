@extends('layouts.app')
@section('content')
<section class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-surface-100 border border-white/5 rounded-2xl p-8">
        <h1 class="text-2xl font-bold">Reset Password</h1>
        @if($errors->any())<p class="mt-4 bg-red-900/40 text-red-200 text-sm p-3 rounded">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ $email }}" required placeholder="Email" class="w-full bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            <input type="password" name="password" required placeholder="Password baru" class="w-full bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            <input type="password" name="password_confirmation" required placeholder="Ulangi Password" class="w-full bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            <button class="w-full btn-primary text-white font-semibold py-3 rounded-lg">Reset Password</button>
        </form>
    </div>
</section>
@endsection
