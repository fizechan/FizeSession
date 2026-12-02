<?php
require_once "../../../vendor/autoload.php";

use Fize\Session\Handler\FileHandler;
use Fize\Session\SessionEngine;

$class = '\\fize\\session\\handler\\File';
$handler = new FileHandler();
SessionEngine::setSaveHandler($handler);
SessionEngine::savePath(__DIR__ . '/../../temp');

SessionEngine::start();

echo '打开 session';