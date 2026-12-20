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
            'full_name' => 'required|string|max:150',
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:nam,nu,khac',
            'record_code' => [
                'required', 'string', 'max:50',
                Rule::unique('patients', 'record_code')->ignore($patientId),
            ],
            'report_date' => 'nullable|date',
            'family_hypertension' => 'nullable|string|max:255',
            'family_diabetes' => 'nullable|string|max:255',
            'family_stroke' => 'nullable|string|max:255',
            'family_cancer' => 'nullable|string|max:255',
            'family_heart_disease' => 'nullable|string|max:255',
            'lifestyle_sleep' => 'nullable|string|max:255',
            'lifestyle_exercise' => 'nullable|string|max:255',
            'lifestyle_nutrition' => 'nullable|string|max:255',
            'lifestyle_alcohol' => 'nullable|string|max:255',
            'lifestyle_smoking' => 'nullable|string|max:255',
            'symptoms' => 'nullable|string',
            'notes' => 'nullable|string',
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
