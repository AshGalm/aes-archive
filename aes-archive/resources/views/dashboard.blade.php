@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-zinc-950">لوحة التحكم</h1>
            <p class="mt-2 text-zinc-600">مرحبا {{ auth()->user()->name }}، هنا ملخص البيانات والتنبيهات.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn-primary">إضافة مشروع</a>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="stat-card">
            <span>عدد البيانات المدخلة</span>
            <strong>{{ $projectsCount }}</strong>
        </div>
        <div class="stat-card">
            <span>عدد الصور المحفوظة</span>
            <strong>{{ $imagesCount }}</strong>
        </div>
        <div class="stat-card">
            <span>تنبيهات قريبة</span>
            <strong>{{ $notifications->whereNull('read_at')->count() }}</strong>
        </div>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="panel">
            <div class="panel-head">
                <h2>الإشعارات</h2>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($notifications as $notification)
                    <div class="flex items-start justify-between gap-4 py-4">
                        <div>
                            <p class="font-bold {{ $notification->read_at ? 'text-zinc-500' : 'text-teal-900' }}">{{ $notification->title }}</p>
                            <p class="mt-1 text-sm text-zinc-600">{{ $notification->body }}</p>
                            <p class="mt-1 text-xs text-zinc-400">{{ $notification->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn-secondary whitespace-nowrap">تم</button>
                            </form>
                        @endunless
                    </div>
                @empty
                    <p class="py-6 text-zinc-500">لا توجد إشعارات حاليا.</p>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h2>سجل تسجيل الدخول</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>التاريخ والوقت</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentLogins as $log)
                            <tr>
                                <td>{{ $log->username }}</td>
                                <td>{{ $log->logged_in_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">لا يوجد سجل دخول بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="panel mt-8">
        <div class="panel-head">
            <h2>مشاريع اقترب أو تجاوز تاريخ انتهائها</h2>
        </div>
        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
            @forelse ($deadlineProjects as $project)
                <a href="{{ route('projects.show', $project) }}" class="rounded-md border border-amber-200 bg-amber-50 p-4 transition hover:border-amber-400 hover:bg-amber-100">
                    <p class="font-bold text-amber-950">{{ $project->project_name }}</p>
                    <p class="mt-1 text-sm text-amber-800">{{ $project->end_date->format('Y-m-d') }}</p>
                </a>
            @empty
                <p class="text-zinc-500">لا توجد تواريخ انتهاء قريبة.</p>
            @endforelse
        </div>
    </section>
@endsection
