<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();

$info = SessionEngine::getCookieParams();
var_dump($info);