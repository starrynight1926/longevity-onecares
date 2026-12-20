<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GeneCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $groups = [
            'A' => [ // Tim mạch & mạch máu não (12)
                'Tăng huyết áp nguyên phát', 'Rối loạn lipid máu', 'Xơ vữa động mạch',
                'Bệnh mạch vành', 'Rung nhĩ', 'Đột quỵ thiếu máu cục bộ',
                'Đột quỵ xuất huyết', 'Phình động mạch chủ', 'Suy tim',
                'Tăng homocysteine', 'Huyết khối tĩnh mạch sâu', 'Thiếu máu cơ tim',
            ],
            'B' => [ // Chuyển hóa, thận & gan (11)
                'Đái tháo đường type 2', 'Kháng insulin', 'Béo phì',
                'Gout - tăng acid uric', 'Gan nhiễm mỡ không do rượu', 'Viêm gan virus B',
                'Xơ gan', 'Sỏi thận', 'Suy thận mạn',
                'Chuyển hóa rượu kém', 'Hội chứng chuyển hóa',
            ],
            'C' => [ // Cơ xương khớp (6)
                'Thoái hóa khớp gối', 'Thoát vị đĩa đệm', 'Loãng xương',
                'Viêm khớp dạng thấp', 'Đau lưng mạn', 'Chấn thương dây chằng',
            ],
            'D' => [ // Thần kinh & nhận thức (8)
                'Đau nửa đầu Migraine', 'Suy giảm trí nhớ sớm', 'Alzheimer khởi phát muộn',
                'Parkinson', 'Động kinh', 'Bệnh thần kinh ngoại biên',
                'Rối loạn tiền đình', 'Rối loạn lo âu',
            ],
            'E' => [ // Mắt (7)
                'Cận thị tiến triển', 'Thoái hóa điểm vàng', 'Đục thủy tinh thể',
                'Tăng nhãn áp - Glaucoma', 'Khô mắt', 'Võng mạc đái tháo đường',
                'Mù màu',
            ],
            'F' => [ // Miễn dịch & viêm (4)
                'Lupus ban đỏ', 'Viêm khớp vẩy nến', 'Suy giảm miễn dịch', 'Dị ứng mạn',
            ],
            'G' => [ // Hô hấp (2)
                'Hen phế quản', 'Bệnh phổi tắc nghẽn mạn tính',
            ],
            'H' => [ // Tinh thần & giấc ngủ (4)
                'Mất ngủ', 'Trầm cảm', 'Rối loạn giấc ngủ REM', 'Ngưng thở khi ngủ',
            ],
            'I' => [ // Tiêu hóa (3)
                'Viêm loét dạ dày', 'Trào ngược dạ dày thực quản', 'Hội chứng ruột kích thích',
            ],
            'J' => [ // Giác quan & chức năng (2)
                'Viêm mũi dị ứng', 'Suy giảm thính lực',
            ],
        ];

        $order = 0;
        foreach ($groups as $cat => $names) {
            foreach ($names as $name) {
                $order++;
                $code = $cat . '_' . Str::upper(Str::slug($name, '_'));
                DB::table('gene_catalog')->updateOrInsert(
                    ['code' => $code],
                    ['name_vi' => $name, 'category' => $cat, 'order_no' => $order,
                     'created_at' => $now, 'updated_at' => $now]
                );
            }
        }
    }
}
