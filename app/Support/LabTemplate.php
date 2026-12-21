<?php

namespace App\Support;

/**
 * Danh mục 48 chỉ số cận lâm sàng từ mẫu XtraPhieuInCLS.
 * Được seed vào patient_lab_items mỗi khi tạo bệnh nhân mới.
 */
class LabTemplate
{
    public const GROUPS = [
        'cbc' => 'Tổng phân tích tế bào máu',
        'lipid' => 'Mỡ máu (Lipid)',
        'glucose' => 'Đường huyết',
        'liver' => 'Chức năng gan',
        'kidney' => 'Chức năng thận',
        'electrolyte' => 'Điện giải',
        'protein' => 'Protein / Albumin',
        'iron' => 'Sắt',
        'enzyme' => 'Enzyme tim (CK)',
        'calcium' => 'Canxi',
        'inflammation' => 'Viêm (CRP)',
        'other' => 'Khác',
    ];

    /**
     * @return array<int, array{group:string,code:string,name:string,unit:?string,reference_range:?string}>
     */
    public static function items(): array
    {
        return [
            // ----- CBC (bảng công thức máu) -----
            ['group' => 'cbc', 'code' => 'wbc',      'name' => 'Số lượng bạch cầu (WBC)',              'unit' => '10^9/L', 'reference_range' => '3.50 - 9.50'],
            ['group' => 'cbc', 'code' => 'lym_pct',  'name' => 'Tỷ lệ % bạch cầu Lympho (Lym %)',       'unit' => '%',      'reference_range' => '20.5 - 50.0'],
            ['group' => 'cbc', 'code' => 'gran_pct', 'name' => 'Tỷ lệ % bạch cầu trung tính (Gran %)',  'unit' => '%',      'reference_range' => '40.0 - 75.0'],
            ['group' => 'cbc', 'code' => 'mid_pct',  'name' => 'Tỷ lệ % bạch cầu Mono/acid/bazo (Mid %)', 'unit' => '%',    'reference_range' => '3.0 - 10.0'],
            ['group' => 'cbc', 'code' => 'lym_abs',  'name' => 'Số lượng bạch cầu Lympho (Lym #)',      'unit' => '10^9/L', 'reference_range' => '1.10 - 3.20'],
            ['group' => 'cbc', 'code' => 'gran_abs', 'name' => 'Số lượng bạch cầu trung tính (Gran #)', 'unit' => '10^9/L', 'reference_range' => '1.80 - 6.30'],
            ['group' => 'cbc', 'code' => 'mid_abs',  'name' => 'Số lượng bạch cầu Mono/acid/bazo (Mid #)', 'unit' => '10^9/L', 'reference_range' => '0.10 - 0.60'],
            ['group' => 'cbc', 'code' => 'rbc',      'name' => 'Số lượng hồng cầu (RBC)',               'unit' => '10^12/L', 'reference_range' => '3.80 - 5.80'],
            ['group' => 'cbc', 'code' => 'hgb',      'name' => 'Huyết sắc tố (HGB)',                    'unit' => 'g/dL',    'reference_range' => '11.5 - 17.5'],
            ['group' => 'cbc', 'code' => 'hct',      'name' => 'Thể tích khối hồng cầu (HCT)',          'unit' => '%',       'reference_range' => '35.0 - 50.0'],
            ['group' => 'cbc', 'code' => 'mcv',      'name' => 'Thể tích trung bình HC (MCV)',          'unit' => 'fL',      'reference_range' => '82.0 - 100.0'],
            ['group' => 'cbc', 'code' => 'mch',      'name' => 'Lượng HST trung bình HC (MCH)',         'unit' => 'pg',      'reference_range' => '27.0 - 34.0'],
            ['group' => 'cbc', 'code' => 'mchc',     'name' => 'Nồng độ HST trung bình HC (MCHC)',      'unit' => 'g/dL',    'reference_range' => '31.6 - 35.4'],
            ['group' => 'cbc', 'code' => 'rdw_cv',   'name' => 'Dải phân bố hồng cầu (RDW-CV)',         'unit' => '%',       'reference_range' => '11.0 - 16.0'],
            ['group' => 'cbc', 'code' => 'rdw_sd',   'name' => 'Dải phân bố hồng cầu theo SD (RDW-SD)', 'unit' => 'fL',      'reference_range' => '35.0 - 56.0'],
            ['group' => 'cbc', 'code' => 'plt',      'name' => 'Số lượng tiểu cầu (PLT)',               'unit' => '10^9/L',  'reference_range' => '150 - 450'],
            ['group' => 'cbc', 'code' => 'mpv',      'name' => 'Thể tích trung bình tiểu cầu (MPV)',    'unit' => 'fL',      'reference_range' => '6.5 - 12.0'],
            ['group' => 'cbc', 'code' => 'pdw',      'name' => 'Dải phân bố tiểu cầu (PDW)',            'unit' => '%',       'reference_range' => '7.0 - 18.0'],
            ['group' => 'cbc', 'code' => 'pct',      'name' => 'Thể tích khối tiểu cầu (PCT)',          'unit' => '%',       'reference_range' => '0.108 - 0.282'],
            ['group' => 'cbc', 'code' => 'plcr',     'name' => 'Tỷ lệ tiểu cầu kích thước lớn (P-LCR)', 'unit' => '%',       'reference_range' => '11.0 - 45.0'],
            ['group' => 'cbc', 'code' => 'plcc',     'name' => 'Số lượng tiểu cầu kích thước lớn (P-LCC)', 'unit' => '10^9/L', 'reference_range' => '30.0 - 90.0'],

            // ----- Lipid -----
            ['group' => 'lipid', 'code' => 'tg',   'name' => 'Triglycerid (TG)',           'unit' => 'mmol/L', 'reference_range' => '< 1.7'],
            ['group' => 'lipid', 'code' => 'tc',   'name' => 'Cholesterol toàn phần (TC)', 'unit' => 'mmol/L', 'reference_range' => '< 5.18'],
            ['group' => 'lipid', 'code' => 'hdl',  'name' => 'HDL-C',                      'unit' => 'mmol/L', 'reference_range' => '≥ 1.04'],
            ['group' => 'lipid', 'code' => 'ldl',  'name' => 'LDL-C',                      'unit' => 'mmol/L', 'reference_range' => '< 3.4'],

            // ----- Glucose -----
            ['group' => 'glucose', 'code' => 'glu',   'name' => 'Glucose máu',  'unit' => 'mmol/L', 'reference_range' => '4.1 - 5.6'],
            ['group' => 'glucose', 'code' => 'hba1c', 'name' => 'HbA1c',        'unit' => '%',      'reference_range' => '< 6.0'],

            // ----- Liver -----
            ['group' => 'liver', 'code' => 'ast', 'name' => 'AST (SGOT)',                    'unit' => 'U/L', 'reference_range' => 'Nam: 0-35 · Nữ: 0-31'],
            ['group' => 'liver', 'code' => 'alt', 'name' => 'ALT (SGPT)',                    'unit' => 'U/L', 'reference_range' => 'Nam: 0-45 · Nữ: 0-34'],
            ['group' => 'liver', 'code' => 'ggt', 'name' => 'GGT (Gamma Glutamyl Transferase)', 'unit' => 'U/L', 'reference_range' => 'Nam: 0-55 · Nữ: 0-38'],

            // ----- Kidney -----
            ['group' => 'kidney', 'code' => 'urea',   'name' => 'Urê máu',                 'unit' => 'mmol/L',          'reference_range' => 'Nam: 3.2-9.2 · Nữ: 2.6-7.2'],
            ['group' => 'kidney', 'code' => 'crea',   'name' => 'Creatinin',               'unit' => 'µmol/L',          'reference_range' => 'Nam: 61.9-115 · Nữ: 53-97.2'],
            ['group' => 'kidney', 'code' => 'egfr',   'name' => 'Mức lọc cầu thận eGFR',   'unit' => 'mL/min/1.73m²',   'reference_range' => '≥ 90 bình thường'],
            ['group' => 'kidney', 'code' => 'ua',     'name' => 'Acid Uric',               'unit' => 'µmol/L',          'reference_range' => 'Nam: 210-432 · Nữ: 156-360'],

            // ----- Protein -----
            ['group' => 'protein', 'code' => 'tp',  'name' => 'Protein toàn phần', 'unit' => 'g/L', 'reference_range' => '64 - 82'],
            ['group' => 'protein', 'code' => 'alb', 'name' => 'Albumin',           'unit' => 'g/L', 'reference_range' => '35 - 53'],

            // ----- Electrolyte -----
            ['group' => 'electrolyte', 'code' => 'na',  'name' => 'Natri (Na)', 'unit' => 'mmol/L', 'reference_range' => '135 - 145'],
            ['group' => 'electrolyte', 'code' => 'k',   'name' => 'Kali (K)',   'unit' => 'mmol/L', 'reference_range' => '3.5 - 5.5'],
            ['group' => 'electrolyte', 'code' => 'cl',  'name' => 'Clo (Cl)',   'unit' => 'mmol/L', 'reference_range' => '98 - 108'],

            // ----- Calcium -----
            ['group' => 'calcium', 'code' => 'ca_tot', 'name' => 'Canxi toàn phần',     'unit' => 'mmol/L', 'reference_range' => '2.2 - 2.9'],
            ['group' => 'calcium', 'code' => 'ca_ion', 'name' => 'Canxi ion hoá',       'unit' => 'mmol/L', 'reference_range' => '1.1 - 1.4'],

            // ----- Iron -----
            ['group' => 'iron', 'code' => 'fe', 'name' => 'Sắt huyết thanh', 'unit' => 'µmol/L', 'reference_range' => 'Nam: 11.6-31.3 · Nữ: 9-30.4'],

            // ----- Enzyme tim -----
            ['group' => 'enzyme', 'code' => 'ck',    'name' => 'CK (Creatine Kinase)',    'unit' => 'U/L', 'reference_range' => 'Nam: 23-185 · Nữ: 23-166'],
            ['group' => 'enzyme', 'code' => 'ckmb',  'name' => 'CK-MB',                   'unit' => 'U/L', 'reference_range' => '0 - 23.5'],
            ['group' => 'enzyme', 'code' => 'alp',   'name' => 'ALP (Alkalin Phosphatase)', 'unit' => 'U/L', 'reference_range' => 'Nam: 53-128 · Nữ: 42-141'],

            // ----- Viêm -----
            ['group' => 'inflammation', 'code' => 'crp_hs', 'name' => 'CRP hs (C-Reactive Protein high sensitivity)', 'unit' => 'mg/L', 'reference_range' => '≤ 3 bình thường'],
        ];
    }
}
