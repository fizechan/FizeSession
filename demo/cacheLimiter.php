<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::cacheLimiter('private');
$cache_limiter = SessionEngine::cacheLimiter();

echo "The cache limiter is now set to $cache_limiter<br />";