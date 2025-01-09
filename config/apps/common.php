<?php
return [
    'status_booking' => [
        'reserve'  => 1, // Đang đặt vé nhưng chưa chuyển khoản khoản
        'pending' => 2, // đợi thanh toán
        'refund' => 3,   // hoàn tiền
        'paid' => 4,    // Đã thanh toán
        'cancel' => 5, // Hủy đặt vé
        'expired' => 6, // Hết hạn đặt vé
    ],
    'type_booking' => [
        'bus' => 0,
        'train' => 1,
        'one_way'  => 2, //vé chiều đi  
        'two_way' => 3, // vé chiều về
    ],
    'sex' => [
        'female' => 0,
        'male' => 1,
        'other' => 2,
    ],
    'role' => [
        'user' => 1,
        'admin' => 2,
        'ctv_admin' => 3,
    ],
    'person_type' => [
        'Adult'         => 1,
        'Children'      => 2,
        'Student'       => 12,
        'Seniors'       => 13,
        'Union_member'  => 25
    ],
    'customer_type' => [ // tương ứng với số của person_type
        1 => 'ADT',
        2 => 'CHD',
        12 => 'STU',
        13 => 'ELD',
        25 => 'UNI'
    ],
    'clientGroups' => [
        'Adult'         => 'ADT',
        'Children'      => 'CHD',
        'Student'       => 'STU',
        'Seniors'       => 'ELD',
        'Union_member'  => 'UNI'
    ],
    'type_image' => [
        'banner' => 1,
        'slider' => 2,
    ],
    'status_qas' => [
        'published' => 1,
        'unpublished' => 0,
    ],
    'type_credit' => [
        'trial' => 0,
        'plus' => 1,
        'pro' => 2,
    ],
];
