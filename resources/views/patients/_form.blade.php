@php
    $v = fn($f, $d = null) => old($f, $patient->$f ?? $d);
    $fields_family = [
        'family_hypertension' => 'Tăng huyết áp',
        'family_diabetes' => 'Đái tháo đường',
        'family_stroke' => 'Đột quỵ',
        'family_cancer' => 'Ung thư',
        'family_heart_disease' => 'Bệnh tim mạch',
    ];
    $fields_life = [
        'lifestyle_sleep' => 'Giấc ngủ',
        'lifestyle_exercise' => 'Vận động',
        'lifestyle_nutrition' => 'Dinh dưỡng',
        'lifestyle_alcohol' => 'Rượu bia',
        'lifestyle_smoking' => 'Thuốc lá',
    ];
@endphp

<div class="space-y-6">
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Thông tin cơ bản</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Họ tên <span class="text-rose-500">*</span></label>
                <input type="text" name="full_name" value="{{ $v('full_name') }}" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 @error('full_name') border-rose-400 @enderror">
                @error('full_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mã hồ sơ <span class="text-rose-500">*</span></label>
                <input type="text" name="record_code" value="{{ $v('record_code') }}" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 font-mono @error('record_code') border-rose-400 @enderror">
                @error('record_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ngày sinh <span class="text-rose-500">*</span></label>
                <input type="date" name="dob" value="{{ $v('dob') ? \Illuminate\Support\Carbon::parse($v('dob'))->format('Y-m-d') : '' }}" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 @error('dob') border-rose-400 @enderror">
                @error('dob') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Giới tính <span class="text-rose-500">*</span></label>
                <select name="gender" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 @error('gender') border-rose-400 @enderror">
                    <option value="">— Chọn —</option>
                    <option value="nam" @selected($v('gender')==='nam')>Nam</option>
                    <option value="nu"  @selected($v('gender')==='nu')>Nữ</option>
                    <option value="khac" @selected($v('gender')==='khac')>Khác</option>
                </select>
                @error('gender') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ngày báo cáo</label>
                <input type="date" name="report_date" value="{{ $v('report_date') ? \Illuminate\Support\Carbon::parse($v('report_date'))->format('Y-m-d') : '' }}" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                @error('report_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Tiền sử gia đình</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($fields_family as $f => $label)
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">{{ $label }}</label>
                    <input type="text" name="{{ $f }}" value="{{ $v($f) }}" placeholder="VD: Có - bố" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                    @error($f) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Lối sống & triệu chứng</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($fields_life as $f => $label)
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">{{ $label }}</label>
                    <input type="text" name="{{ $f }}" value="{{ $v($f) }}" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
            @endforeach
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Triệu chứng hiện tại</label>
                <textarea name="symptoms" rows="3" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">{{ $v('symptoms') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Ghi chú</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">{{ $v('notes') }}</textarea>
            </div>
        </div>
    </section>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 text-white font-medium hover:bg-brand-700">
            {{ $submit ?? 'Lưu' }}
        </button>
        <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-slate-700 hover:bg-slate-100">Huỷ</a>
    </div>
</div>
