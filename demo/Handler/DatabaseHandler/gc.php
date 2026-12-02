<?php
require_once "../../../vendor/autoload.php";

use Fize\Session\Handler\DatabaseHandler;
use Fize\Session\SessionEngine;

$config = [
    'db' => [
        'type' => 'mysql',
        'config' => [
            'host'     => 'localhost',
            'user'     => 'root',
            'password' => '123456',
            'dbname'   => 'gm_test'
        ]
    ],
    'table' => 'sys_session'
];
$handler = new DatabaseHandler($config);
SessionEngine::setSaveHandler($handler);
SessionEngine::cacheExpire(1);
SessionEngine::setCookieParams(60);

SessionEngine::start(['gc_maxlifetime' => 60]);
SessionEngine::gc();

echo '垃圾回收 session';