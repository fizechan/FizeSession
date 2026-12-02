<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

$id = SessionEngine::createId();
var_dump($id);

$id = SessionEngine::createId('pres-');
var_dump($id);