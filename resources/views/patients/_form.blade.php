@php
    $v = fn($f, $d = null) => old($f, $patient->$f ?? $d);
    $dateVal = fn($f) => $v($f) ? \Illuminate\Support\Carbon::parse($v($f))->format('Y-m-d') : '';
    $input = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200 focus:outline-none';
    $label = 'block text-sm font-medium text-slate-700 mb-1';
@endphp

<div class="space-y-6">

    {{-- ========= A. HÀNH CHÍNH ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">A. Hành chính</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="{{ $label }}">Mã hồ sơ <span class="text-rose-500">*</span></label>
                <input type="text" name="record_code" value="{{ $v('record_code') }}" class="{{ $input }} font-mono @error('record_code') border-rose-400 @enderror">
                @error('record_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="{{ $label }}">PID</label>
                <input type="text" name="pid" value="{{ $v('pid') }}" class="{{ $input }} font-mono">
            </div>
            <div>
                <label class="{{ $label }}">Ngày báo cáo</label>
                <input type="date" name="report_date" value="{{ $dateVal('report_date') }}" class="{{ $input }}">
            </div>

            <div class="md:col-span-2">
                <label class="{{ $label }}">Họ tên <span class="text-rose-500">*</span></label>
                <input type="text" name="full_name" value="{{ $v('full_name') }}" class="{{ $input }} @error('full_name') border-rose-400 @enderror">
                @error('full_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="{{ $label }}">Ngày sinh <span class="text-rose-500">*</span></label>
                <input type="date" name="dob" value="{{ $dateVal('dob') }}" class="{{ $input }} @error('dob') border-rose-400 @enderror">
                @error('dob') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="{{ $label }}">Giới tính <span class="text-rose-500">*</span></label>
                <select name="gender" class="{{ $input }} @error('gender') border-rose-400 @enderror">
                    <option value="">— Chọn —</option>
                    <option value="nam" @selected($v('gender')==='nam')>Nam</option>
                    <option value="nu"  @selected($v('gender')==='nu')>Nữ</option>
                    <option value="khac" @selected($v('gender')==='khac')>Khác</option>
                </select>
                @error('gender') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="{{ $label }}">Nghề nghiệp</label>
                <input type="text" name="job" value="{{ $v('job') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Dân tộc</label>
                <input type="text" name="ethnicity" value="{{ $v('ethnicity') }}" class="{{ $input }}">
            </div>

            <div>
                <label class="{{ $label }}">Ngoại kiều</label>
                <input type="text" name="expat" value="{{ $v('expat') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Điện thoại</label>
                <input type="text" name="phone" value="{{ $v('phone') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Bảo hiểm</label>
                <input type="text" name="insurance" value="{{ $v('insurance') }}" class="{{ $input }}">
            </div>

            <div class="md:col-span-3">
                <label class="{{ $label }}">Địa chỉ</label>
                <input type="text" name="address" value="{{ $v('address') }}" class="{{ $input }}">
            </div>

            <div>
                <label class="{{ $label }}">Người nhà khi cần báo tin</label>
                <input type="text" name="family_contact_name" value="{{ $v('family_contact_name') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">SĐT người nhà</label>
                <input type="text" name="family_contact_phone" value="{{ $v('family_contact_phone') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Ngày khám</label>
                <input type="date" name="exam_date" value="{{ $dateVal('exam_date') }}" class="{{ $input }}">
            </div>
        </div>
    </section>

    {{-- ========= B. HỎI BỆNH ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">B. Hỏi bệnh</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="{{ $label }}">Lý do đến khám</label>
                <textarea name="chief_complaint" rows="2" class="{{ $input }}">{{ $v('chief_complaint') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="{{ $label }}">Quá trình bệnh lý</label>
                <textarea name="present_illness" rows="3" class="{{ $input }}">{{ $v('present_illness') }}</textarea>
            </div>
            <div>
                <label class="{{ $label }}">Tiền sử bản thân</label>
                <textarea name="past_history" rows="3" class="{{ $input }}">{{ $v('past_history') }}</textarea>
            </div>
            <div>
                <label class="{{ $label }}">Tiền sử gia đình</label>
                <textarea name="family_history" rows="3" class="{{ $input }}">{{ $v('family_history') }}</textarea>
            </div>
        </div>
    </section>

    {{-- ========= SINH HIỆU ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Sinh hiệu</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label class="{{ $label }}">Mạch (lần/phút)</label>
                <input type="number" name="vital_pulse" value="{{ $v('vital_pulse') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Nhiệt độ (°C)</label>
                <input type="number" step="0.1" name="vital_temp" value="{{ $v('vital_temp') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Huyết áp (mmHg)</label>
                <input type="text" name="vital_bp" value="{{ $v('vital_bp') }}" placeholder="126/76" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Nhịp thở (lần/phút)</label>
                <input type="number" name="vital_br" value="{{ $v('vital_br') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Cân nặng (kg)</label>
                <input type="number" step="0.01" name="vital_weight" value="{{ $v('vital_weight') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Chiều cao (cm)</label>
                <input type="number" step="0.1" name="vital_height" value="{{ $v('vital_height') }}" class="{{ $input }}">
            </div>
            <div class="col-span-2">
                <label class="{{ $label }}">BMI (tự tính)</label>
                <input type="text" value="{{ $patient->bmi ? $patient->bmi.' ('.$patient->bmi_label.')' : '—' }}" readonly class="{{ $input }} bg-slate-50 text-slate-500">
            </div>
        </div>
    </section>

    {{-- ========= C. KHÁM LÂM SÀNG ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">C. Khám lâm sàng</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="{{ $label }}">Toàn thân</label>
                <textarea name="exam_general" rows="3" class="{{ $input }}">{{ $v('exam_general') }}</textarea>
            </div>
            <div>
                <label class="{{ $label }}">Các bộ phận</label>
                <textarea name="exam_systems" rows="3" class="{{ $input }}">{{ $v('exam_systems') }}</textarea>
            </div>
        </div>
    </section>

    {{-- ========= D. CẬN LÂM SÀNG ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900">D. Cận lâm sàng</h2>
            <span class="text-xs text-slate-500">Để trống nếu chưa làm. Phân loại A/B/C/D để sau.</span>
        </div>

        @foreach($labGroups as $key => $g)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-2">{{ $g['label'] }}</h3>
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-3 py-2 w-[40%]">Chỉ số</th>
                                <th class="text-left px-3 py-2 w-[12%]">Đơn vị</th>
                                <th class="text-left px-3 py-2 w-[22%]">Tham chiếu</th>
                                <th class="text-left px-3 py-2 w-[12%]">Kết quả</th>
                                <th class="text-left px-3 py-2 w-[8%]">Grade</th>
                                <th class="text-left px-3 py-2">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($g['items'] as $it)
                                <tr>
                                    <td class="px-3 py-2 text-slate-800">{{ $it->name }}</td>
                                    <td class="px-3 py-2 text-slate-500">{{ $it->unit ?? '—' }}</td>
                                    <td class="px-3 py-2 text-slate-500">{{ $it->reference_range ?? '—' }}</td>
                                    <td class="px-3 py-2">
                                        <input type="text" name="lab[{{ $it->id }}][value]" value="{{ old('lab.'.$it->id.'.value', $it->value) }}" class="w-full rounded border border-slate-300 bg-white px-2 py-1 text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-200 focus:outline-none">
                                    </td>
                                    <td class="px-3 py-2">
                                        <select name="lab[{{ $it->id }}][grade]" class="w-full rounded border border-slate-300 bg-white px-2 py-1 text-sm">
                                            <option value="">—</option>
                                            @foreach(['A','B','C','D'] as $gr)
                                                <option value="{{ $gr }}" @selected(old('lab.'.$it->id.'.grade', $it->grade) === $gr)>{{ $gr }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="text" name="lab[{{ $it->id }}][note]" value="{{ old('lab.'.$it->id.'.note', $it->note) }}" class="w-full rounded border border-slate-300 bg-white px-2 py-1 text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-200 focus:outline-none">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </section>

    {{-- ========= E/F. KẾT LUẬN ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">E/F. Chẩn đoán & Hướng xử trí</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="{{ $label }}">Chẩn đoán</label>
                <textarea name="diagnosis" rows="3" class="{{ $input }}">{{ $v('diagnosis') }}</textarea>
            </div>
            <div>
                <label class="{{ $label }}">Hướng xử trí</label>
                <textarea name="treatment" rows="3" class="{{ $input }}">{{ $v('treatment') }}</textarea>
            </div>
            <div>
                <label class="{{ $label }}">Hẹn tái khám</label>
                <input type="date" name="followup_date" value="{{ $dateVal('followup_date') }}" class="{{ $input }}">
            </div>
            <div class="md:col-span-2">
                <label class="{{ $label }}">Ghi chú bác sĩ</label>
                <textarea name="notes" rows="3" class="{{ $input }}">{{ $v('notes') }}</textarea>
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
