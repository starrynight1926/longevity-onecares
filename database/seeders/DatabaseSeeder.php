<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@onecare.test'],
            [
                'name' => 'Admin OneCare',
                'password' => 'OneCare@2026',
                'is_admin' => true,
            ],
        );

        $this->call([
            GeneCatalogSeeder::class,
            CancerCatalogSeeder::class,
            LabCatalogSeeder::class,
            SectionCatalogSeeder::class,
            SampleReportSeeder::class,
        ]);

        $samples = [
            [
                'full_name' => 'Trần Minh Anh',
                'dob' => '1987-05-12',
                'gender' => 'nam',
                'record_code' => 'OC365-GEN-0001',
                'report_date' => '2026-12-20',
                'family_hypertension' => 'Có - bố',
                'family_diabetes' => 'Có - mẹ',
                'family_stroke' => 'Không',
                'family_cancer' => 'Có - ông nội (dạ dày)',
                'family_heart_disease' => 'Không rõ',
                'lifestyle_sleep' => '6.3 giờ/đêm',
                'lifestyle_exercise' => '5.000 bước/ngày',
                'lifestyle_nutrition' => 'Nhiều tinh bột, ít rau',
                'lifestyle_alcohol' => '2-3 lần/tuần',
                'lifestyle_smoking' => 'Không',
                'symptoms' => 'Mệt mỏi, đau đầu nhẹ buổi chiều.',
            ],
            [
                'full_name' => 'Nguyễn Thị Lan',
                'dob' => '1992-09-03',
                'gender' => 'nu',
                'record_code' => 'OC365-GEN-0002',
                'report_date' => '2026-12-19',
                'lifestyle_sleep' => '7 giờ/đêm',
                'lifestyle_exercise' => '8.000 bước/ngày',
            ],
            [
                'full_name' => 'Phạm Quốc Khánh',
                'dob' => '1975-01-28',
                'gender' => 'nam',
                'record_code' => 'OC365-GEN-0003',
                'report_date' => '2026-12-18',
                'family_hypertension' => 'Có - bản thân',
                'symptoms' => 'Thỉnh thoảng chóng mặt.',
            ],
        ];

        foreach ($samples as $data) {
            Patient::updateOrCreate(['record_code' => $data['record_code']], $data);
        }
    }
}
