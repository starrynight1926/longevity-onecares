@extends('layouts.app')
@section('title', 'Dashboard — OneCare')
@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-2">Xin chào, {{ auth()->user()->name }}</h1>
    <p class="text-slate-600">Đây là dashboard rỗng. Các task CRUD OneCare sẽ gắn vào đây.</p>
</div>
@endsection
