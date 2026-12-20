<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        // [code, name_vi, name_en, icon_slug]
        $items = [
            ['OVERALL_SCORE', 'Điểm sức khỏe tổng quát', 'Overall Health Score', 'score'],
            ['BIO_AGE', 'Tuổi sinh học', 'Biological Age', 'age'],
            ['CV_STROKE', 'Tim mạch & đột quỵ', 'Cardiovascular & Stroke', 'heart'],
            ['METABOLIC', 'Chuyển hóa & đái tháo đường', 'Metabolic & Diabetes', 'metabolic'],
            ['LIVER_KIDNEY', 'Gan & thận', 'Liver & Kidney', 'organ'],
            ['MUSCULOSKELETAL', 'Cơ xương khớp', 'Musculoskeletal', 'bone'],
            ['NEURO_COGNITIVE', 'Thần kinh & nhận thức', 'Neuro-cognitive', 'brain'],
            ['EYE', 'Mắt & thị lực', 'Eye & Vision', 'eye'],
            ['IMMUNE_INFLAM', 'Miễn dịch & viêm', 'Immune & Inflammation', 'shield'],
            ['RESPIRATORY', 'Hô hấp', 'Respiratory', 'lung'],
            ['MENTAL_SLEEP', 'Tinh thần & giấc ngủ', 'Mental & Sleep', 'moon'],
            ['DIGESTIVE', 'Tiêu hóa & dinh dưỡng', 'Digestive & Nutrition', 'leaf'],
            ['CANCER_RISK', 'Nguy cơ ung thư', 'Cancer Risk', 'ribbon'],
            ['LIFESTYLE', 'Lối sống', 'Lifestyle', 'activity'],
            ['PRIORITIES', 'Ưu tiên hành động', 'Action Priorities', 'target'],
            ['MONITORING_PLAN', 'Kế hoạch theo dõi', 'Monitoring Plan', 'calendar'],
        ];
        foreach ($items as $i => $it) {
            [$code, $vi, $en, $icon] = $it;
            DB::table('section_catalog')->updateOrInsert(
                ['code' => $code],
                ['name_vi' => $vi, 'name_en' => $en, 'order_no' => $i + 1,
                 'icon_slug' => $icon, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
