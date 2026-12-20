<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleReportSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // --- Patient: Ms. Trần Minh Anh ---
        // Match by record_code (owned by the base patients table). Falls back to legacy lookup.
        DB::table('patients')->updateOrInsert(
            ['record_code' => 'OC365-GEN-0001'],
            [
                'full_name' => 'Trần Minh Anh',
                'dob' => '1988-06-15',
                'gender' => 'Nữ',
                'phone' => null,
                'email' => null,
                'address' => 'Hà Nội',
                'report_date' => '2026-12-20',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $patient = DB::table('patients')->where('record_code', 'OC365-GEN-0001')->first();
        $pid = $patient->id;

        // Family history
        DB::table('family_history_items')->where('patient_id', $pid)->delete();
        foreach ([
            ['Tăng huyết áp', 'Có', 'Bố, mẹ'],
            ['Đái tháo đường type 2', 'Có', 'Mẹ'],
            ['Đột quỵ', 'Có', 'Ông nội'],
            ['Ung thư', 'Không', null],
            ['Bệnh tim mạch', 'Không rõ', null],
        ] as $f) {
            DB::table('family_history_items')->insert([
                'patient_id' => $pid, 'condition' => $f[0], 'status' => $f[1],
                'detail' => $f[2], 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Report
        DB::table('reports')->updateOrInsert(
            ['record_code' => 'OC365-GEN-0001'],
            ['patient_id' => $pid, 'report_date' => '2026-12-18',
             'overall_score' => 77, 'overall_grade' => 'B',
             'biological_age' => 36.4, 'chronological_age' => 38.5,
             'sleep_hours' => 6.5, 'steps_per_day' => 6500, 'aerobic_minutes_week' => 90,
             'diet_note' => 'Ăn mặn, ít rau xanh, nhiều tinh bột tinh chế.',
             'alcohol_note' => 'Uống rượu bia 2-3 lần/tuần, mỗi lần 1-2 đơn vị.',
             'smoking_status' => 'Không hút thuốc',
             'symptoms_text' => 'Đau nửa đầu tái phát, mất ngủ thỉnh thoảng, mỏi lưng.',
             'status' => 'published', 'created_at' => $now, 'updated_at' => $now]
        );
        $rid = DB::table('reports')->where('record_code', 'OC365-GEN-0001')->value('id');

        // Gene results — 6 high risk per SPEC, rest mixed
        $highCodes = [
            'A_TANG_HOMOCYSTEINE',
            'C_THOAT_VI_DIA_DEM',
            'B_CHUYEN_HOA_RUOU_KEM',
            'D_DAU_NUA_DAU_MIGRAINE',
            'H_MAT_NGU',
            'J_VIEM_MUI_DI_UNG',
        ];
        DB::table('report_gene_results')->where('report_id', $rid)->delete();
        $genes = DB::table('gene_catalog')->orderBy('order_no')->get();
        foreach ($genes as $i => $g) {
            $level = in_array($g->code, $highCodes, true)
                ? 'Cao'
                : ['Trung_binh', 'Trung_binh_dan_so', 'Thap'][$i % 3];
            DB::table('report_gene_results')->insert([
                'report_id' => $rid, 'gene_id' => $g->id, 'risk_level' => $level,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Cancer results — 20 rows
        DB::table('report_cancer_results')->where('report_id', $rid)->delete();
        $cancers = DB::table('cancer_catalog')->orderBy('order_no')->get();
        foreach ($cancers as $i => $c) {
            $level = ['Trung_binh', 'Trung_binh_dan_so', 'Thap', 'Trung_binh_dan_so'][$i % 4];
            if ($c->code === 'CA_UNG_THU_VU') $level = 'Trung_binh';
            DB::table('report_cancer_results')->insert([
                'report_id' => $rid, 'cancer_id' => $c->id, 'risk_level' => $level,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Lab results
        $labValues = [
            'ALB' => [43, null], 'CREA' => [80, null], 'GLU' => [5.2, null],
            'HS_CRP' => [1.8, null], 'MCV' => [89, null], 'RDW' => [13, null],
            'ALP' => [72, null], 'WBC' => [5.8, null], 'HBA1C' => [5.8, null],
            'LDL_C' => [3.2, null], 'TG' => [1.9, null], 'AST' => [22, null],
            'ALT' => [30, null], 'GGT' => [34, null], 'HBSAG' => [null, 'Âm tính'],
            'EGFR' => [87, null], 'UA' => [350, null], 'CA' => [2.32, null],
            'TSH' => [2.2, null], 'FT4' => [1.25, null], 'SPO2' => [98, null],
            'HCY' => [14.8, null],
        ];
        DB::table('report_lab_results')->where('report_id', $rid)->delete();
        foreach ($labValues as $code => [$num, $text]) {
            $lab = DB::table('lab_catalog')->where('code', $code)->first();
            if (!$lab) continue;
            DB::table('report_lab_results')->insert([
                'report_id' => $rid, 'lab_id' => $lab->id,
                'value_num' => $num, 'value_text' => $text,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Report sections — 16 rows
        DB::table('report_sections')->where('report_id', $rid)->delete();
        $sectionScores = [
            'OVERALL_SCORE' => [77, 'B', 'Tổng quát ổn định'],
            'BIO_AGE' => [null, null, 'Tuổi sinh học trẻ hơn tuổi thật 2.1 năm'],
            'CV_STROKE' => [72, 'B', 'Nguy cơ trung bình'],
            'METABOLIC' => [70, 'B', 'HbA1c cận cao - cần dự phòng'],
            'LIVER_KIDNEY' => [82, 'A', 'Chức năng gan thận tốt'],
            'MUSCULOSKELETAL' => [68, 'C', 'Thoát vị đĩa đệm nguy cơ cao'],
            'NEURO_COGNITIVE' => [75, 'B', 'Đau nửa đầu cần theo dõi'],
            'EYE' => [85, 'A', 'Ổn định'],
            'IMMUNE_INFLAM' => [78, 'B', 'hs-CRP cận cao'],
            'RESPIRATORY' => [88, 'A', 'Tốt'],
            'MENTAL_SLEEP' => [65, 'C', 'Mất ngủ cần cải thiện'],
            'DIGESTIVE' => [80, 'B', 'Tốt'],
            'CANCER_RISK' => [83, 'A', 'Nguy cơ thấp - trung bình'],
            'LIFESTYLE' => [70, 'B', 'Cần tăng vận động và giảm muối'],
            'PRIORITIES' => [null, null, '5 ưu tiên hành động 12 tháng'],
            'MONITORING_PLAN' => [null, null, 'Lịch tái khám NOW/1M/3M/6M/9M/12M'],
        ];
        foreach ($sectionScores as $code => [$score, $grade, $status]) {
            $sec = DB::table('section_catalog')->where('code', $code)->first();
            if (!$sec) continue;
            DB::table('report_sections')->insert([
                'report_id' => $rid, 'section_id' => $sec->id,
                'score' => $score, 'grade' => $grade, 'status_text' => $status,
                'interpretation_md' => '- Diễn giải tích hợp cho ' . $sec->name_vi,
                'next_action_md' => '- Hành động tiếp theo cho ' . $sec->name_vi,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Priorities — 5 rows
        DB::table('report_priorities')->where('report_id', $rid)->delete();
        $prios = [
            [1, 'Kiểm soát homocysteine & lối sống tim mạch', 'Bổ sung B6/B9/B12, giảm muối, tập aerobic 150p/tuần', 'Cao', 'heart'],
            [2, 'Giảm HbA1c về <5.7%', 'Giảm tinh bột tinh chế, tăng rau xanh, cân nặng -3kg', 'Cao', 'metabolic'],
            [3, 'Phục hồi cột sống thắt lưng', 'Vật lý trị liệu, tập core 3 buổi/tuần', 'Vua', 'bone'],
            [4, 'Điều trị đau nửa đầu & cải thiện giấc ngủ', 'Khám thần kinh, vệ sinh giấc ngủ, hạn chế caffeine', 'Vua', 'brain'],
            [5, 'Tầm soát ung thư vú định kỳ', 'Siêu âm vú + nhũ ảnh hằng năm', 'Duy_tri', 'ribbon'],
        ];
        foreach ($prios as $p) {
            DB::table('report_priorities')->insert([
                'report_id' => $rid, 'rank' => $p[0], 'title' => $p[1],
                'description' => $p[2], 'priority_level' => $p[3], 'icon_slug' => $p[4],
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Monitoring milestones — 6 rows
        DB::table('monitoring_milestones')->where('report_id', $rid)->delete();
        $miles = [
            ['NOW', 'Ngay bây giờ', 'Khởi động kế hoạch cá nhân', '- Nhận báo cáo\n- Đặt lịch khám chuyên khoa'],
            ['M1', 'Sau 1 tháng', 'Rà soát tuân thủ', '- Nhật ký ăn uống\n- Theo dõi cân nặng'],
            ['M3', 'Sau 3 tháng', 'Đánh giá sớm', '- Xét nghiệm HbA1c lại\n- Kiểm tra huyết áp'],
            ['M6', 'Sau 6 tháng', 'Đánh giá giữa kỳ', '- Toàn bộ sinh hóa\n- Siêu âm vú'],
            ['M9', 'Sau 9 tháng', 'Điều chỉnh kế hoạch', '- Khám tổng quát\n- Rà lipid máu'],
            ['M12', 'Sau 12 tháng', 'Báo cáo chu kỳ mới', '- Chụp lại toàn bộ chỉ số\n- Phát hành báo cáo 12 tháng'],
        ];
        foreach ($miles as $i => $m) {
            DB::table('monitoring_milestones')->insert([
                'report_id' => $rid, 'milestone_code' => $m[0], 'label_vi' => $m[1],
                'action_md' => $m[2], 'deliverables_md' => $m[3],
                'order_no' => $i + 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Doctor notes
        DB::table('doctor_notes')->where('report_id', $rid)->delete();
        DB::table('doctor_notes')->insert([
            'report_id' => $rid, 'doctor_name' => 'BS. Nguyễn Hoàng',
            'consulted_at' => '2026-12-18',
            'summary_md' =>
                "- Tổng quát ở mức B, tuổi sinh học trẻ hơn tuổi thật.\n" .
                "- Trọng tâm 12 tháng: homocysteine, HbA1c, cột sống.\n" .
                "- Giấc ngủ & migraine cần theo dõi chuyên khoa.\n" .
                "- Nguy cơ ung thư thấp - trung bình, duy trì tầm soát định kỳ.\n" .
                "- Dinh dưỡng: giảm muối & tinh bột tinh chế, tăng rau xanh & cá.\n" .
                "- Vận động: nâng lên 150 phút aerobic/tuần + 2 buổi sức mạnh.",
            'disclaimer_md' => 'Báo cáo chỉ mang tính tham khảo, không thay thế chẩn đoán lâm sàng.',
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }
}
