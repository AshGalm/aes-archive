@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-teal-900">إنشاء حساب</h1>
            <p class="mt-2 text-zinc-600">اسم ورقم سري للدخول إلى المنظومة</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            @csrf
            <label class="block">
                <span class="form-label">الاسم</span>
                <input class="form-input" name="name" value="{{ old('name') }}" required>
            </label>
            <label class="block">
                <span class="form-label">اسم المستخدم</span>
                <input class="form-input" name="username" value="{{ old('username') }}" required>
            </label>
            <label class="block">
                <span class="form-label">الرقم السري</span>
                <input class="form-input" type="password" name="password" required>
            </label>
            <label class="block">
                <span class="form-label">تأكيد الرقم السري</span>
                <input class="form-input" type="password" name="password_confirmation" required>
            </label>
            <button class="btn-primary w-full">تسجيل</button>
            <a href="{{ route('login') }}" class="block text-center text-sm font-semibold text-teal-700 hover:text-teal-900">لدي حساب بالفعل</a>
        </form>
    </section>
@endsection
