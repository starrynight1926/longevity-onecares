@extends('layouts.app')
@section('title', 'Sửa hồ sơ')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900 mb-6">Sửa hồ sơ: <span class="font-mono text-brand-700">{{ $patient->record_code }}</span></h1>
    <form method="POST" action="{{ route('patients.update', $patient) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('patients._form', ['submit' => 'Cập nhật'])
    </form>
@endsection
