<?php

return [
    'commission' => [
        'bus' => 30000,
        'train' => 0.05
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
        'two_way' => 3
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
    'zalo_mkt_plane' => [
        '6' => 1,
        '1' => 30,
        '2' => 90,
        '3' => 180,
        '4' => 365,
        '5' => 3650
    ],

    'zalo_mkt_plan_name' => [
        '6' => 'Trial',
        '1' => '1 Month',
        '2' => '3 Month',
        '3' => '6 Month',
        '4' => '1 Year',
        '5' => 'Lifetime'
    ]
];
