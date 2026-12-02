<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();

$_SESSION['admin'] = [
    'name' => '陈峰展',
    'age'  => 30
];

$data = SessionEngine::encode();

SessionEngine::destroy();
//unset($_SESSION);
//重新启动会话

SessionEngine::start();

$rst = SessionEngine::decode($data);
var_dump($rst);
var_dump($_SESSION);
