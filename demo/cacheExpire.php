<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::cacheExpire(30);
$cache_expire = SessionEngine::cacheExpire();

SessionEngine::start();

echo "The cached session pages expire after $cache_expire minutes";