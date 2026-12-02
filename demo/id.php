<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();

$id = SessionEngine::id();
var_dump($id);