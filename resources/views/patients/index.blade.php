@extends('layouts.app')
@section('title', 'Danh sách hồ sơ')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Hồ sơ bệnh nhân</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý & tra cứu hồ sơ OneCare365.</p>
        </div>
        <a href="{{ route('patients.create') }}" class="inline-flex items-center gap-1 rounded-lg bg-brand-600 px-4 py-2 text-white text-sm font-medium hover:bg-brand-700">
            + Thêm hồ sơ
        </a>
    </div>

    <form method="GET" action="{{ route('patients.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Tìm theo họ tên hoặc mã hồ sơ…"
               class="w-full max-w-md rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-900">Tìm</button>
        @if($q !== '')
            <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Xoá lọc</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">Mã HS</th>
                    <th class="px-4 py-3 text-left font-medium">Họ tên</th>
                    <th class="px-4 py-3 text-left font-medium">Giới tính</th>
                    <th class="px-4 py-3 text-left font-medium">Ngày sinh</th>
                    <th class="px-4 py-3 text-left font-medium">Ngày BC</th>
                    <th class="px-4 py-3 text-right font-medium">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($patients as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $p->record_code }}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $p->full_name }}</td>
                    <td class="px-4 py-3 text-slate-600">
                        @switch($p->gender)
                            @case('nam') Nam @break
                            @case('nu') Nữ @break
                            @default Khác
                        @endswitch
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->dob?->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $p->report_date?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('patients.show', $p) }}" class="text-slate-600 hover:text-brand-700">Xem</a>
                        <a href="{{ route('patients.edit', $p) }}" class="ml-3 text-brand-700 hover:underline">Sửa</a>
                        <form method="POST" action="{{ route('patients.destroy', $p) }}" class="inline" onsubmit="return confirm('Xoá hồ sơ {{ $p->record_code }}?')">
                            @csrf @method('DELETE')
                            <button class="ml-3 text-rose-600 hover:underline">Xoá</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                        Chưa có hồ sơ nào. <a href="{{ route('patients.create') }}" class="text-brand-700 font-medium hover:underline">Tạo hồ sơ đầu tiên</a>.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $patients->links() }}
    </div>
@endsection
