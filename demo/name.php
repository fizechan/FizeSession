<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

$rst = SessionEngine::name('phpsession');
var_dump($rst);

SessionEngine::start();

$name = SessionEngine::name();
var_dump($name);