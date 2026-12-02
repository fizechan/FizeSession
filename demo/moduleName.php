<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

$rst = SessionEngine::moduleName('redis');
var_dump($rst);

SessionEngine::savePath('192.168.56.101:6379');
SessionEngine::start();

$name = SessionEngine::moduleName();
var_dump($name);