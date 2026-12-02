<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

$rst1 = SessionEngine::setCookieParams(10);
$rst2 = SessionEngine::setCookieParams(10, '/');
$rst3 = SessionEngine::setCookieParams(10, '/', 'localhost');
$rst4 = SessionEngine::setCookieParams(10, '/', 'localhost', true);
$rst5 = SessionEngine::setCookieParams(10, '/', 'localhost', true, true);
SessionEngine::start();

var_dump($rst1);
var_dump($rst2);
var_dump($rst3);
var_dump($rst4);
var_dump($rst5);