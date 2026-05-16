@extends('layouts.app')

@section('title', 'إضافة مشروع')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">إضافة بيانات مشروع</h1>
    </div>
    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="panel js-record-form">
        @include('projects._form', ['button' => 'حفظ البيانات'])
    </form>
@endsection
