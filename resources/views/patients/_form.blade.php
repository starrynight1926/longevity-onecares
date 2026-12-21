@php
    $v = fn($f, $d = null) => old($f, $patient->$f ?? $d);
    $dateVal = fn($f) => $v($f) ? \Illuminate\Support\Carbon::parse($v($f))->format('Y-m-d') : '';
    $input = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200 focus:outline-none';
    $label = 'block text-sm font-medium text-slate-700 mb-1';
@endphp

<div class="space-y-6">

    {{-- ========= A. HÀNH CHÍNH ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Thông tin cá nhân</h2>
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
        <h2 class="text-base font-semibold text-slate-900 mb-4">Tiểu sử và bệnh lý</h2>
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
        <h2 class="text-base font-semibold text-slate-900 mb-4">Chỉ số sinh tồn</h2>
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
        <h2 class="text-base font-semibold text-slate-900 mb-4">Khám lâm sàng</h2>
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
            <h2 class="text-base font-semibold text-slate-900">Cận lâm sàng</h2>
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

    {{-- ========= 6. CHẨN ĐOÁN HÌNH ẢNH ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6" id="imaging-section">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-900">Chẩn đoán hình ảnh</h2>
            <button type="button" id="btn-add-imaging" class="rounded-lg bg-brand-600 px-3 py-1.5 text-white text-sm hover:bg-brand-700">+ Thêm dịch vụ</button>
        </div>

        <div id="imaging-list" class="space-y-4">
            @foreach($patient->imaging ?? [] as $i => $it)
                <div class="rounded-lg border border-slate-200 p-4 bg-slate-50" data-imaging-row>
                    <input type="hidden" name="imaging[ex{{ $it->id }}][id]" value="{{ $it->id }}">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <div class="text-xs text-slate-500">{{ \App\Support\ImagingCatalog::GROUPS[$it->group] ?? $it->group }} @if($it->code) · <span class="font-mono">{{ $it->code }}</span>@endif</div>
                            <div class="text-sm font-semibold text-slate-800">{{ $it->name }}</div>
                        </div>
                        <label class="text-xs text-rose-600 inline-flex items-center gap-1 cursor-pointer">
                            <input type="checkbox" name="imaging[ex{{ $it->id }}][remove]" value="1" class="rounded"> Xoá dịch vụ này
                        </label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <label class="{{ $label }}">Ảnh kết quả ({{ $it->images->count() + ($it->image_path ? 1 : 0) }})</label>
                                <div class="grid grid-cols-2 gap-2 mb-2">
                                    @if($it->image_path && $it->images->every(fn($i) => $i->path !== $it->image_path))
                                        <div class="relative">
                                            <a href="{{ asset('storage/'.$it->image_path) }}" target="_blank"><img src="{{ asset('storage/'.$it->image_path) }}" class="h-28 w-full object-cover rounded border border-slate-300"></a>
                                        </div>
                                    @endif
                                    @foreach($it->images as $img)
                                        <div class="relative">
                                            <a href="{{ asset('storage/'.$img->path) }}" target="_blank"><img src="{{ asset('storage/'.$img->path) }}" class="h-28 w-full object-cover rounded border border-slate-300"></a>
                                            <label class="absolute top-1 right-1 bg-white/90 rounded px-1.5 py-0.5 text-[11px] text-rose-600 cursor-pointer border border-rose-300">
                                                <input type="checkbox" name="imaging[ex{{ $it->id }}][remove_image][]" value="{{ $img->id }}" class="mr-1"> Xoá
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="file" name="imaging[ex{{ $it->id }}][images][]" accept="image/*" multiple class="block w-full text-sm">
                                <p class="text-xs text-slate-500 mt-1">Chọn một hoặc nhiều ảnh để thêm (mỗi ảnh ≤ 5MB).</p>
                            </div>
                            <div>
                                <label class="{{ $label }}">Kết luận</label>
                                <textarea name="imaging[ex{{ $it->id }}][conclusion]" rows="3" class="{{ $input }}" placeholder="VD: POLYPE TÚI MẬT.">{{ $it->conclusion }}</textarea>
                            </div>
                            <div>
                                <label class="{{ $label }}">Bác sĩ khám</label>
                                <input type="text" name="imaging[ex{{ $it->id }}][doctor_name]" value="{{ $it->doctor_name }}" placeholder="VD: BSCKI. Hoàng Tiến Nam" class="{{ $input }}">
                            </div>
                        </div>
                        <div>
                            <label class="{{ $label }}">Mô tả chi tiết</label>
                            <textarea name="imaging[ex{{ $it->id }}][description]" rows="12" class="{{ $input }} font-mono text-[13px]" placeholder="VD:&#10;Gan: Kích thước bình thường, nhu mô đều, không có khối khu trú.&#10;Túi mật: Thành không dày, lòng có echo dày...&#10;Thận phải: ...">{{ $it->description }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if(empty($patient->imaging) || $patient->imaging->isEmpty())
            <p id="imaging-empty" class="text-sm text-slate-500">Chưa có dịch vụ nào. Bấm <strong>+ Thêm dịch vụ</strong> để chọn.</p>
        @endif

        {{-- Template cho new row (ẩn, JS clone) --}}
        <template id="imaging-row-template">
            <div class="rounded-lg border border-slate-200 p-4 bg-white" data-imaging-row>
                <input type="hidden" name="__KEY__[code]" data-field="code">
                <input type="hidden" name="__KEY__[group]" data-field="group">
                <input type="hidden" name="__KEY__[name]" data-field="name">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <div class="text-xs text-slate-500" data-field="group-label"></div>
                        <div class="text-sm font-semibold text-slate-800" data-field="name-label"></div>
                    </div>
                    <button type="button" class="text-xs text-rose-600 hover:underline" data-remove-row>Xoá dòng</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div>
                            <label class="{{ $label }}">Ảnh kết quả</label>
                            <input type="file" name="__KEY__[images][]" accept="image/*" multiple class="block w-full text-sm">
                            <p class="text-xs text-slate-500 mt-1">Chọn nhiều ảnh (mỗi ảnh ≤ 5MB).</p>
                        </div>
                        <div>
                            <label class="{{ $label }}">Kết luận</label>
                            <textarea name="__KEY__[conclusion]" rows="3" class="{{ $input }}" placeholder="VD: POLYPE TÚI MẬT."></textarea>
                        </div>
                        <div>
                            <label class="{{ $label }}">Bác sĩ khám</label>
                            <input type="text" name="__KEY__[doctor_name]" placeholder="VD: BSCKI. Hoàng Tiến Nam" class="{{ $input }}">
                        </div>
                    </div>
                    <div>
                        <label class="{{ $label }}">Mô tả chi tiết</label>
                        <textarea name="__KEY__[description]" rows="12" class="{{ $input }} font-mono text-[13px]" placeholder="VD:&#10;Gan: Kích thước bình thường, nhu mô đều.&#10;Túi mật: Thành không dày, lòng có echo dày..."></textarea>
                    </div>
                </div>
            </div>
        </template>
    </section>

    {{-- Modal catalog --}}
    <div id="imaging-catalog-modal" style="display:none; position:fixed; inset:0; z-index:100; background:rgba(0,0,0,.5); align-items:center; justify-content:center;">
        <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-[94%] max-h-[82vh] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Chọn dịch vụ chẩn đoán hình ảnh</h3>
                <button type="button" id="imaging-modal-close" class="text-slate-500 hover:text-slate-800 text-xl leading-none">&times;</button>
            </div>
            <div class="px-5 py-3 border-b border-slate-100">
                <input type="text" id="imaging-filter" placeholder="Tìm theo tên hoặc mã..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
                @foreach($imagingCatalog as $gkey => $g)
                    <div class="imaging-group" data-group-label="{{ $g['label'] }}">
                        <h4 class="text-xs font-semibold uppercase text-slate-500 mb-2">{{ $g['label'] }}</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($g['items'] as $it)
                                <button type="button" class="imaging-pick text-left rounded-lg border border-slate-200 px-3 py-2 hover:border-brand-500 hover:bg-brand-50 flex items-start gap-2"
                                        data-code="{{ $it['code'] }}"
                                        data-group="{{ $it['group'] }}"
                                        data-group-label="{{ $g['label'] }}"
                                        data-name="{{ $it['name'] }}">
                                    <span class="text-xs font-mono text-slate-400 mt-0.5">{{ $it['code'] }}</span>
                                    <span class="text-sm text-slate-800">{{ $it['name'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
    (function(){
        const modal = document.getElementById('imaging-catalog-modal');
        const openBtn = document.getElementById('btn-add-imaging');
        const closeBtn = document.getElementById('imaging-modal-close');
        const filterInput = document.getElementById('imaging-filter');
        const list = document.getElementById('imaging-list');
        const empty = document.getElementById('imaging-empty');
        const tpl = document.getElementById('imaging-row-template');
        let seq = 0;

        openBtn.addEventListener('click', () => { modal.style.display = 'flex'; filterInput.value=''; applyFilter(''); filterInput.focus(); });
        closeBtn.addEventListener('click', () => modal.style.display = 'none');
        modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

        filterInput.addEventListener('input', e => applyFilter(e.target.value.toLowerCase()));
        function applyFilter(q) {
            document.querySelectorAll('.imaging-group').forEach(grp => {
                let shown = 0;
                grp.querySelectorAll('.imaging-pick').forEach(b => {
                    const txt = (b.dataset.code + ' ' + b.dataset.name).toLowerCase();
                    const ok = !q || txt.includes(q);
                    b.style.display = ok ? '' : 'none';
                    if (ok) shown++;
                });
                grp.style.display = shown ? '' : 'none';
            });
        }

        document.querySelectorAll('.imaging-pick').forEach(btn => {
            btn.addEventListener('click', () => {
                seq++;
                const key = 'imaging[new' + Date.now() + '_' + seq + ']';
                const frag = tpl.content.cloneNode(true);
                const row = frag.querySelector('[data-imaging-row]');
                row.querySelectorAll('[name]').forEach(el => el.name = el.name.replace('__KEY__', key));
                row.querySelector('[data-field="code"]').value = btn.dataset.code || '';
                row.querySelector('[data-field="group"]').value = btn.dataset.group || '';
                row.querySelector('[data-field="name"]').value = btn.dataset.name || '';
                row.querySelector('[data-field="group-label"]').textContent = btn.dataset.groupLabel + (btn.dataset.code ? ' · ' + btn.dataset.code : '');
                row.querySelector('[data-field="name-label"]').textContent = btn.dataset.name;
                row.querySelector('[data-remove-row]').addEventListener('click', () => row.remove());
                list.appendChild(row);
                if (empty) empty.style.display = 'none';
                modal.style.display = 'none';
            });
        });
    })();
    </script>

    {{-- ========= 7. CHẨN ĐOÁN & ĐIỀU TRỊ ========= --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Chẩn đoán & Điều trị</h2>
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
