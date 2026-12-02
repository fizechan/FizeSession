<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();

$_SESSION['admin'] = [
    'name' => '陈峰展',
    'age'  => 30,
    'time' => date('Y-m-d H:i:s')
];

var_dump($_SESSION);

SessionEngine::unset();

var_dump($_SESSION);