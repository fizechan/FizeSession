<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();
$id1 = SessionEngine::id();
$rst = SessionEngine::regenerateId();
$id2 = SessionEngine::id();
var_dump($id1);
var_dump($rst);
var_dump($id2);