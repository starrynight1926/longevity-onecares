<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CancerCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $items = [
            'Ung thư vú', 'Ung thư cổ tử cung', 'Ung thư buồng trứng', 'Ung thư nội mạc tử cung',
            'Ung thư đại trực tràng', 'Ung thư dạ dày', 'Ung thư gan', 'Ung thư tuyến tụy',
            'Ung thư phổi', 'Ung thư tuyến giáp', 'Ung thư thực quản', 'Ung thư thận',
            'Ung thư bàng quang', 'Ung thư da - Melanoma', 'U lympho không Hodgkin', 'Bệnh bạch cầu',
            'Ung thư não', 'Ung thư xương', 'Ung thư vòm họng', 'Đa u tủy xương',
        ];
        foreach ($items as $i => $name) {
            $code = 'CA_' . Str::upper(Str::slug($name, '_'));
            DB::table('cancer_catalog')->updateOrInsert(
                ['code' => $code],
                ['name_vi' => $name, 'order_no' => $i + 1,
                 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
