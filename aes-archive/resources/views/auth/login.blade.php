@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-teal-900">Aes-archive</h1>
            <p class="mt-2 text-zinc-600">دخول آمن إلى منظومة الأرشفة</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            @csrf
            <label class="block">
                <span class="form-label">اسم المستخدم</span>
                <input class="form-input" name="username" value="{{ old('username') }}" required autofocus>
            </label>
            <label class="block">
                <span class="form-label">الرقم السري</span>
                <input class="form-input" type="password" name="password" required>
            </label>
            <label class="flex items-center gap-2 text-sm text-zinc-700">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-zinc-300 text-teal-700">
                تذكرني
            </label>
            <button class="btn-primary w-full">دخول</button>
            <a href="{{ route('register') }}" class="block text-center text-sm font-semibold text-teal-700 hover:text-teal-900">إنشاء حساب جديد</a>
        </form>
    </section>
@endsection
