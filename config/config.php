<?php
return [
  'app' => [
  'name' => 'Gabeo Shopacc',
  'base_url' => 'http://localhost/shopgabeo'   // RẤT QUAN TRỌNG
  ],

  'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'gabeo_shop',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
  ],
  'security' => [
    'password_algo' => PASSWORD_BCRYPT,
  ],
];
