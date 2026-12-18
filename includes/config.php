<?php
/**
 * Настройки BloomBag.
 * Укажите здесь доступы к MySQL на своём компьютере или хостинге.
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'bloombag',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'debug' => true, // На работающем сайте обязательно поменяйте на false.
        'timezone' => 'Asia/Almaty',
        'whatsapp' => '77003366282',
        'currency' => '₸',
    ],
];
