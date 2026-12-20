<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        // [code, name, unit, ref_low, ref_high, group]
        $items = [
            ['WBC', 'Bạch cầu', '10^9/L', 4.0, 10.0, 'huyet_hoc'],
            ['RBC', 'Hồng cầu', '10^12/L', 3.9, 5.2, 'huyet_hoc'],
            ['HGB', 'Hemoglobin', 'g/L', 120, 160, 'huyet_hoc'],
            ['MCV', 'Thể tích TB hồng cầu', 'fL', 80, 100, 'huyet_hoc'],
            ['RDW', 'Dải phân bố HC', '%', 11.5, 14.5, 'huyet_hoc'],
            ['PLT', 'Tiểu cầu', '10^9/L', 150, 400, 'huyet_hoc'],
            ['GLU', 'Đường huyết đói', 'mmol/L', 3.9, 5.6, 'chuyen_hoa'],
            ['HBA1C', 'HbA1c', '%', null, 5.7, 'chuyen_hoa'],
            ['CHOL', 'Cholesterol toàn phần', 'mmol/L', null, 5.2, 'chuyen_hoa'],
            ['LDL_C', 'LDL-cholesterol', 'mmol/L', null, 3.4, 'chuyen_hoa'],
            ['HDL_C', 'HDL-cholesterol', 'mmol/L', 1.0, null, 'chuyen_hoa'],
            ['TG', 'Triglyceride', 'mmol/L', null, 1.7, 'chuyen_hoa'],
            ['AST', 'AST', 'U/L', null, 35, 'gan'],
            ['ALT', 'ALT', 'U/L', null, 35, 'gan'],
            ['GGT', 'GGT', 'U/L', null, 38, 'gan'],
            ['ALP', 'Phosphatase kiềm', 'U/L', 35, 105, 'gan'],
            ['ALB', 'Albumin', 'g/L', 35, 50, 'gan'],
            ['HBSAG', 'HBsAg', '-', null, null, 'gan'],
            ['CREA', 'Creatinine', 'µmol/L', 53, 97, 'than'],
            ['EGFR', 'eGFR', 'mL/ph/1.73m2', 90, null, 'than'],
            ['UA', 'Acid uric', 'µmol/L', 150, 360, 'than'],
            ['CA', 'Calci máu', 'mmol/L', 2.15, 2.55, 'chuyen_hoa'],
            ['TSH', 'TSH', 'mIU/L', 0.4, 4.0, 'noi_tiet'],
            ['FT4', 'FT4', 'ng/dL', 0.9, 1.7, 'noi_tiet'],
            ['HS_CRP', 'hs-CRP', 'mg/L', null, 3.0, 'viem'],
            ['HCY', 'Homocysteine', 'µmol/L', null, 15, 'tim'],
            ['SPO2', 'SpO2', '%', 95, null, 'kham'],
            ['BP', 'Huyết áp', 'mmHg', null, null, 'kham'],
            ['BMI', 'BMI', 'kg/m2', 18.5, 24.9, 'kham'],
            ['CA125', 'CA 125', 'U/mL', null, 35, 'ung_thu'],
            ['CA153', 'CA 15-3', 'U/mL', null, 30, 'ung_thu'],
            ['CEA', 'CEA', 'ng/mL', null, 5, 'ung_thu'],
        ];
        foreach ($items as $it) {
            [$code, $name, $unit, $lo, $hi, $grp] = $it;
            DB::table('lab_catalog')->updateOrInsert(
                ['code' => $code],
                ['name' => $name, 'unit' => $unit, 'ref_low' => $lo, 'ref_high' => $hi,
                 'group' => $grp, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
