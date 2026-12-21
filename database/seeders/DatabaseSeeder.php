<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use App\Support\LabTemplate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@longevity.com'],
            [
                'name' => 'Admin OneCare',
                'password' => '59@ntn',
                'is_admin' => true,
            ],
        );

        $samples = [
            [
                'record_code' => 'OC365-GEN-0001',
                'pid' => 'HCM_207-000261',
                'full_name' => 'Hà Tiểu Bình',
                'dob' => '1992-06-22',
                'gender' => 'nam',
                'phone' => '0918855330',
                'address' => '23H Phú Thọ, Phường 01, Quận 11, TP. Hồ Chí Minh',
                'exam_date' => '2026-12-20',
                'report_date' => '2026-12-20',
                'present_illness' => 'Khách đến kiểm tra sức khoẻ.',
                'past_history' => 'Tăng huyết áp, bệnh tim thiếu máu cục bộ, stent mạch vành.',
                'vital_pulse' => 69, 'vital_temp' => 36.5, 'vital_bp' => '126/76',
                'vital_br' => 20, 'vital_weight' => 82.5, 'vital_height' => 175,
                'exam_general' => 'Thể tạng thừa cân, da niêm hồng.',
                'exam_systems' => 'Các cơ quan chưa phát hiện bất thường.',
                'diagnosis' => 'Cao huyết áp vô căn (I10), Bệnh tim mạch do xơ vữa động mạch (I25.0).',
                'treatment' => 'Tư vấn, giải thích.',
                'followup_date' => '2027-01-20',
            ],
            [
                'record_code' => 'OC365-GEN-0002',
                'pid' => 'HCM_207-000255',
                'full_name' => 'Đỗ Thị Ngọ',
                'dob' => '1966-01-25',
                'gender' => 'nu',
                'phone' => '0902810877',
                'address' => '308/19 Nguyễn Tri Phương, Vườn Lài, TP.HCM',
                'exam_date' => '2026-12-19',
                'report_date' => '2026-12-19',
                'present_illness' => 'Khách đến khám kiểm tra các xét nghiệm được giới thiệu.',
                'past_history' => 'Hay lo lắng, hồi hộp.',
                'vital_pulse' => 75, 'vital_temp' => 36.8, 'vital_bp' => '158/90',
                'vital_br' => 20, 'vital_weight' => 51.65, 'vital_height' => 157,
                'exam_general' => 'Thể tạng trung bình, da niêm hồng.',
                'exam_systems' => 'Các cơ quan chưa phát hiện bất thường.',
                'diagnosis' => 'Khám sức khoẻ tổng quát (Z00.0).',
            ],
            [
                'record_code' => 'OC365-GEN-0003',
                'pid' => 'HCM_207-000231',
                'full_name' => 'Đặng Thanh Tùng',
                'dob' => '1985-07-30',
                'gender' => 'nam',
                'phone' => '0398187686',
                'address' => '41 Lê Thị Riêng, Khu Phố 5, Phường Bến Thành, TP.HCM',
                'exam_date' => '2026-12-11',
                'report_date' => '2026-12-11',
                'present_illness' => 'Khác đến kiểm tra sức khoẻ và xét nghiệm.',
                'family_history' => 'Ba bị tiểu đường.',
                'vital_pulse' => 56, 'vital_temp' => 37.1, 'vital_bp' => '106/65',
                'vital_br' => 20, 'vital_weight' => 101.5, 'vital_height' => 174,
                'exam_general' => 'Thể tạng béo phì.',
                'exam_systems' => 'Các cơ quan chưa phát hiện bất thường.',
                'diagnosis' => 'Thoái hoá khớp gối (M17), Gan nhiễm mỡ (K76.0).',
                'treatment' => 'Tư vấn, giải thích.',
                'followup_date' => '2027-01-11',
            ],
        ];

        foreach ($samples as $data) {
            $patient = Patient::updateOrCreate(['record_code' => $data['record_code']], $data);

            if ($patient->labItems()->count() === 0) {
                $rows = [];
                foreach (LabTemplate::items() as $i => $tpl) {
                    $rows[] = array_merge($tpl, [
                        'patient_id' => $patient->id,
                        'value' => null, 'grade' => null, 'note' => null,
                        'order_no' => $i,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                \App\Models\PatientLabItem::insert($rows);
            }
        }
    }
}
