<?php
require_once "../../../vendor/autoload.php";

use Fize\Session\Handler\FileHandler;
use Fize\Session\SessionEngine;

$handler = new FileHandler();
SessionEngine::setSaveHandler($handler);
SessionEngine::savePath(__DIR__ . '/../../temp');

SessionEngine::start();

var_dump($_SESSION);

echo '读取 session';