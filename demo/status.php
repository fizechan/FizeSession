<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

unset($_SESSION);

$status1 = SessionEngine::status();

SessionEngine::start();

$status2 = SessionEngine::status();

$_SESSION['admin'] = [
    'name' => '陈峰展',
    'age'  => 30,
    'time' => date('Y-m-d H:i:s')
];

$status3 = SessionEngine::status();

var_dump($status1);
var_dump($status2);
var_dump($status3);