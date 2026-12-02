<?php
require_once "../../../vendor/autoload.php";

use Fize\Session\Handler\FileHandler;
use Fize\Session\SessionEngine;

$handler = new FileHandler();
SessionEngine::setSaveHandler($handler);
SessionEngine::savePath(__DIR__ . '/../../temp');
SessionEngine::cacheExpire(1);
SessionEngine::setCookieParams(60);

SessionEngine::start(['gc_maxlifetime' => 60]);
SessionEngine::gc();

echo '垃圾回收 session';