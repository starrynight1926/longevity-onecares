@extends('layouts.app')
@section('title', 'Đăng nhập — OneCare')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-semibold mb-4">Đăng nhập OneCare</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Tài khoản</label>
            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                   class="w-full border border-slate-300 rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Mật khẩu</label>
            <input type="password" name="password" required
                   class="w-full border border-slate-300 rounded px-3 py-2">
        </div>
        <label class="inline-flex items-center text-sm">
            <input type="checkbox" name="remember" class="mr-2"> Ghi nhớ đăng nhập
        </label>
        <button class="w-full bg-slate-900 text-white rounded py-2 hover:bg-slate-700">Đăng nhập</button>
    </form>
</div>
@endsection
