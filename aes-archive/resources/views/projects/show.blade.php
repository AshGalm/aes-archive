@extends('layouts.app')

@section('title', $project->project_name)

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold text-teal-700">{{ $project->serial_number }}</p>
            <h1 class="mt-1 text-3xl font-bold">{{ $project->project_name }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('projects.edit', $project) }}" class="btn-secondary">تعديل</a>
            <a href="{{ route('projects.index') }}" class="btn-primary">قائمة البيانات</a>
        </div>
    </div>

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="panel lg:col-span-2">
            <dl class="grid gap-4 md:grid-cols-2">
                <div><dt class="meta-label">الجهة المستلمة</dt><dd class="meta-value">{{ $project->receiving_entity }}</dd></div>
                <div><dt class="meta-label">القيمة</dt><dd class="meta-value">{{ number_format((float) $project->value, 2) }}</dd></div>
                <div><dt class="meta-label">تاريخ البدء</dt><dd class="meta-value">{{ $project->start_date->format('Y-m-d') }}</dd></div>
                <div><dt class="meta-label">تاريخ الانتهاء</dt><dd class="meta-value">{{ $project->end_date->format('Y-m-d') }}</dd></div>
            </dl>
            <div class="mt-6">
                <h2 class="section-title">تفاصيل</h2>
                <p class="mt-2 whitespace-pre-line text-zinc-700">{{ $project->details ?: 'لا توجد تفاصيل.' }}</p>
            </div>
            <div class="mt-6">
                <h2 class="section-title">ملاحظات المبرمج</h2>
                <p class="mt-2 whitespace-pre-line text-zinc-700">{{ $project->programmer_notes ?: 'لا توجد ملاحظات.' }}</p>
            </div>
        </div>

        <div class="panel">
            <h2 class="section-title">صور المشروع</h2>
            <div class="mt-4 grid gap-3">
                @forelse ($project->images as $image)
                    <a href="{{ route('projects.images.show', [$project, $image]) }}" target="_blank" class="block overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                        <img src="{{ route('projects.images.show', [$project, $image]) }}" alt="{{ $image->original_name }}" class="h-44 w-full object-cover">
                        <span class="block truncate px-3 py-2 text-xs text-zinc-600">{{ $image->file_path }}</span>
                    </a>
                @empty
                    <p class="text-zinc-500">لا توجد صور لهذا المشروع.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
