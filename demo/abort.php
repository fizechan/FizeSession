<?php
require_once "../vendor/autoload.php";

use Fize\Session\SessionEngine;

SessionEngine::start();
if (!isset($_SESSION['count'])) {
    $_SESSION['count'] = 1;
} else {
    $_SESSION['count']++;
}
SessionEngine::abort();
echo $_SESSION['count'];