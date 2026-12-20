<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OneCare')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    @auth
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex gap-4 items-center">
                <a href="{{ route('dashboard') }}" class="font-semibold">OneCare</a>
                <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900">Dashboard</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Khu quản lý</a>
                @endif
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <span class="text-sm text-slate-600 mr-3">{{ auth()->user()->email }}</span>
                <button class="text-sm px-3 py-1 rounded bg-slate-900 text-white hover:bg-slate-700">Logout</button>
            </form>
        </div>
    </nav>
    @endauth
    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>
