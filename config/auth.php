<?php

use App\Models\TbUser;

return [

    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'tb_users',
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'tb_users',
        ],
    ],

    'providers' => [
        'tb_users' => [
            'driver' => 'eloquent',
            'model'  => TbUser::class,
        ],
    ],

    'passwords' => [
        'tb_users' => [
            'provider' => 'tb_users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
