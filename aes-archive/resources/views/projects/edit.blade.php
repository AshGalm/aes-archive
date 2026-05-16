@extends('layouts.app')

@section('title', 'تعديل مشروع')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">تعديل بيانات مشروع</h1>
    </div>
    <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data" class="panel js-record-form">
        @method('PUT')
        @include('projects._form', ['button' => 'تحديث البيانات'])
    </form>
@endsection
