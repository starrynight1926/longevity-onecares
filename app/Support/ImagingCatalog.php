<?php

namespace App\Support;

class ImagingCatalog
{
    public const GROUPS = [
        'sieuam' => 'Siêu âm',
        'xquang' => 'X-quang',
        'ecg'    => 'Điện tim',
    ];

    public static function items(): array
    {
        return [
            // Siêu âm
            ['group' => 'sieuam', 'code' => '18.1',   'name' => 'Siêu âm tuyến giáp'],
            ['group' => 'sieuam', 'code' => '18.2',   'name' => 'Siêu âm các tuyến nước bọt'],
            ['group' => 'sieuam', 'code' => '18.3',   'name' => 'Siêu âm cơ phần mềm vùng cổ mặt'],
            ['group' => 'sieuam', 'code' => '18.4',   'name' => 'Siêu âm hạch vùng cổ'],
            ['group' => 'sieuam', 'code' => '18.5',   'name' => 'Siêu âm đàn hồi nhu mô tuyến giáp'],
            ['group' => 'sieuam', 'code' => '18.6',   'name' => 'Siêu âm hốc mắt'],
            ['group' => 'sieuam', 'code' => '18.9',   'name' => 'Siêu âm doppler hốc mắt'],
            ['group' => 'sieuam', 'code' => '18.10',  'name' => 'Siêu âm doppler u tuyến, hạch vùng cổ'],
            ['group' => 'sieuam', 'code' => '18.11',  'name' => 'Siêu âm màng phổi'],
            ['group' => 'sieuam', 'code' => '18.12',  'name' => 'Siêu âm thành ngực (cơ, phần mềm thành ngực)'],
            ['group' => 'sieuam', 'code' => '18.20',  'name' => 'Siêu âm ổ bụng tổng quát'],
            ['group' => 'sieuam', 'code' => '18.21',  'name' => 'Siêu âm gan mật'],
            ['group' => 'sieuam', 'code' => '18.22',  'name' => 'Siêu âm thận - tiết niệu'],
            ['group' => 'sieuam', 'code' => '18.23',  'name' => 'Siêu âm tuyến tiền liệt'],
            ['group' => 'sieuam', 'code' => '18.24',  'name' => 'Siêu âm tử cung - phần phụ'],
            ['group' => 'sieuam', 'code' => '18.25',  'name' => 'Siêu âm vú hai bên'],
            ['group' => 'sieuam', 'code' => '18.126', 'name' => 'Siêu âm đàn hồi mô Fibroscan'],

            // X-quang
            ['group' => 'xquang', 'code' => '18.90',  'name' => 'Chụp X-quang ngực thẳng'],
            ['group' => 'xquang', 'code' => '18.91',  'name' => 'Chụp X-quang ngực nghiêng'],
            ['group' => 'xquang', 'code' => '18.92',  'name' => 'Chụp X-quang cột sống cổ thẳng nghiêng'],
            ['group' => 'xquang', 'code' => '18.95',  'name' => 'Chụp X-quang cột sống thắt lưng De Sèze'],
            ['group' => 'xquang', 'code' => '18.96',  'name' => 'Chụp X-quang cột sống cùng cụt thẳng nghiêng'],
            ['group' => 'xquang', 'code' => '18.97',  'name' => 'Chụp X-quang khớp cùng chậu thẳng chếch hai bên'],
            ['group' => 'xquang', 'code' => '18.98',  'name' => 'Chụp X-quang khung chậu thẳng'],
            ['group' => 'xquang', 'code' => '18.99',  'name' => 'Chụp X-quang xương đòn thẳng hoặc chếch'],
            ['group' => 'xquang', 'code' => '18.100', 'name' => 'Chụp X-quang khớp vai thẳng'],
            ['group' => 'xquang', 'code' => '18.101', 'name' => 'Chụp X-quang khớp vai nghiêng hoặc chếch'],
            ['group' => 'xquang', 'code' => '18.102', 'name' => 'Chụp X-quang xương bả vai thẳng nghiêng'],
            ['group' => 'xquang', 'code' => '18.103', 'name' => 'Chụp X-quang xương cánh tay thẳng nghiêng'],

            // Điện tim
            ['group' => 'ecg', 'code' => '17.01', 'name' => 'Điện tâm đồ (ECG) 12 chuyển đạo'],
            ['group' => 'ecg', 'code' => '17.02', 'name' => 'Holter điện tâm đồ 24h'],
        ];
    }
}
