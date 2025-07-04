<?php

return [
    'commission' => [
        'bus' => 10000,
        'train' => 10000,
        'sunworld' => 5
    ],
    'status_booking' => [
        'reserve' => 1,
        'pending' => 2,
        'refund' => 3,
        'paid' => 4,
        'cancel' => 5,
        'expired' => 6
    ],
    'type_booking' => [
        'bus' => 0,
        'train' => 1,
        'one_way' => 2,
        'two_way' => 3,
        'sunworld' => 5 
    ],
    'sex' => [
        'female' => 0,
        'male' => 1,
        'other' => 2
    ],
    'role' => [
        'user' => 1,
        'admin' => 2,
        'ctv_admin' => 3
    ],
    'person_type' => [
        'Adult' => 1,
        'Children' => 2,
        'Student' => 12,
        'Seniors' => 13,
        'Union_member' => 25
    ],
    'customer_type' => [
        1 => 'ADT',
        2 => 'CHD',
        12 => 'STU',
        13 => 'ELD',
        25 => 'UNI'
    ],
    'clientGroups' => [
        'Adult' => 'ADT',
        'Children' => 'CHD',
        'Student' => 'STU',
        'Seniors' => 'ELD',
        'Union_member' => 'UNI'
    ],
    'type_image' => [
        'banner' => 1,
        'slider' => 2
    ],
    'status_qas' => [
        'published' => 1,
        'unpublished' => 0
    ],
    'type_credit' => [
        'trial' => 0,
        'plus' => 1,
        'pro' => 2
    ],
    'zalo_mkt_plan_name' => [
        6 => [
            'name' => 'Trial',
            'duration' => 1,
            'amount' => 0
        ],
        1 => [
            'name' => '1 Month',
            'duration' => 30,
            'amount' => 50000
        ],
        2 => [
            'name' => '3 Month',
            'duration' => 90,
            'amount' => 100000
        ],
        3 => [
            'name' => '6 Month',
            'duration' => 180,
            'amount' => 150000
        ],
        4 => [
            'name' => '1 Year',
            'duration' => 365,
            'amount' => 300000
        ],
        5 => [
            'name' => 'Lifetime',
            'duration' => 0,
            'amount' => 500000
        ]
    ],
    'sunworld_booking_status' => [
        'pending' => 0,
        'paid' => 1,
        'refund' => 2,
        'cancel' => 3
    ],
    'sunworld_site_code' => [
        'HTI' => 'Sun World Hòn Thơm',
        'SBD' => 'Sun World Bà Đen Mountain',
        'BNC' => 'Sun World Bà Nà Hills',
        'SWS' => 'Sun World Sầm Sơn',
        'SWN' => 'Sun World Hà Nam',
        'SCB' => 'Sun world Cát Bà'
    ]
];
