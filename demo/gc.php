<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();

$num = SessionEngine::gc();
var_dump($num);