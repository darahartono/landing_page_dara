<?php
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));
require_once "core/Controller.php";
require_once "controllers/HomeController.php";

$home = new HomeController();
$home->index();