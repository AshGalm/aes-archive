@extends('layouts.app')

@section('title', 'بيانات المشاريع')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">بيانات المشاريع</h1>
            <p class="mt-2 text-zinc-600">عرض وتعديل وحذف بيانات المشاريع المؤرشفة.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn-primary">إضافة بيانات</a>
    </div>

    <section class="panel">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم تسلسلي</th>
                        <th>اسم المشروع</th>
                        <th>الجهة</th>
                        <th>تاريخ البدء</th>
                        <th>تاريخ الانتهاء</th>
                        <th>القيمة</th>
                        <th>صور</th>
                        <th>عمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr class="js-row">
                            <td>{{ $project->serial_number }}</td>
                            <td>
                                <a class="font-bold text-teal-800 hover:text-teal-950" href="{{ route('projects.show', $project) }}">{{ $project->project_name }}</a>
                            </td>
                            <td>{{ $project->receiving_entity }}</td>
                            <td>{{ $project->start_date->format('Y-m-d') }}</td>
                            <td>{{ $project->end_date->format('Y-m-d') }}</td>
                            <td>{{ number_format((float) $project->value, 2) }}</td>
                            <td>{{ $project->images_count }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="btn-secondary" href="{{ route('projects.edit', $project) }}">تعديل</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('هل تريد حذف بيانات المشروع؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md bg-red-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-red-700">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8">لا توجد بيانات بعد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $projects->links() }}</div>
    </section>
@endsection
