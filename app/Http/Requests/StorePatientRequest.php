<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient')?->id ?? null;

        return [
            // Hành chính
            'record_code' => ['required', 'string', 'max:50', Rule::unique('patients', 'record_code')->ignore($patientId)],
            'pid' => 'nullable|string|max:50',
            'full_name' => 'required|string|max:150',
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:nam,nu,khac',
            'job' => 'nullable|string|max:100',
            'ethnicity' => 'nullable|string|max:50',
            'expat' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:32',
            'insurance' => 'nullable|string|max:100',
            'family_contact_name' => 'nullable|string|max:150',
            'family_contact_phone' => 'nullable|string|max:32',
            'exam_date' => 'nullable|date',
            'report_date' => 'nullable|date',

            // Hỏi bệnh
            'chief_complaint' => 'nullable|string',
            'present_illness' => 'nullable|string',
            'past_history' => 'nullable|string',
            'family_history' => 'nullable|string',

            // Sinh hiệu
            'vital_pulse' => 'nullable|integer|min:0|max:300',
            'vital_temp' => 'nullable|numeric|min:30|max:45',
            'vital_bp' => 'nullable|string|max:20',
            'vital_br' => 'nullable|integer|min:0|max:100',
            'vital_weight' => 'nullable|numeric|min:0|max:500',
            'vital_height' => 'nullable|numeric|min:0|max:300',

            // Khám LS
            'exam_general' => 'nullable|string',
            'exam_systems' => 'nullable|string',

            // Kết luận
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'followup_date' => 'nullable|date',
            'notes' => 'nullable|string',

            // Lab items (array theo id)
            'lab' => 'nullable|array',
            'lab.*.value' => 'nullable|string|max:100',
            'lab.*.grade' => 'nullable|in:A,B,C,D',
            'lab.*.note' => 'nullable|string|max:255',

            // Imaging items (dynamic — xử lý riêng ở controller)
            'imaging' => 'nullable|array',
            'imaging.*.id' => 'nullable|integer',
            'imaging.*.code' => 'nullable|string|max:20',
            'imaging.*.group' => 'nullable|string|max:40',
            'imaging.*.name' => 'nullable|string|max:255',
            'imaging.*.description' => 'nullable|string',
            'imaging.*.conclusion' => 'nullable|string',
            'imaging.*.doctor_name' => 'nullable|string|max:150',
            'imaging.*.remove' => 'nullable',
            'imaging.*.image' => 'nullable|image|max:5120',
            'imaging.*.images' => 'nullable|array',
            'imaging.*.images.*' => 'nullable|image|max:5120',
            'imaging.*.remove_image' => 'nullable|array',
            'imaging.*.remove_image.*' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Vui lòng nhập họ tên.',
            'dob.required' => 'Vui lòng chọn ngày sinh.',
            'dob.before' => 'Ngày sinh phải trước hôm nay.',
            'gender.required' => 'Chọn giới tính.',
            'record_code.required' => 'Vui lòng nhập mã hồ sơ.',
            'record_code.unique' => 'Mã hồ sơ đã tồn tại.',
        ];
    }
}
