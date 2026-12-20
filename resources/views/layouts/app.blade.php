<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OneCare365')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    colors: { brand: { 50:'#f0fdfa',100:'#ccfbf1',500:'#14b8a6',600:'#0d9488',700:'#0f766e' } }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('patients.index') }}" class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 rounded-lg bg-brand-600 text-white items-center justify-center font-bold">O</span>
                <span class="text-lg font-semibold text-brand-700">OneCare365</span>
            </a>
            <nav class="text-sm flex items-center gap-4">
                <a href="{{ route('patients.index') }}" class="text-slate-600 hover:text-brand-700">Hồ sơ bệnh nhân</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.index') }}" class="text-slate-600 hover:text-brand-700">Khu quản lý</a>
                    @endif
                    <span class="text-slate-400">{{ auth()->user()->email }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-slate-600 hover:text-brand-700">Đăng xuất</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="max-w-6xl mx-auto px-4 py-8 text-xs text-slate-400">
        &copy; {{ date('Y') }} OneCare365 — demo
    </footer>
</body>
</html>
