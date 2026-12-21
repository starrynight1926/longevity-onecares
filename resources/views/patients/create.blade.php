@extends('layouts.app')
@section('title', 'Thêm hồ sơ')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900 mb-6">Thêm hồ sơ bệnh nhân</h1>
    <form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data">
        @csrf
        @include('patients._form', ['submit' => 'Tạo hồ sơ'])
    </form>
@endsection
