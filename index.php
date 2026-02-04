<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

define('ROOT', __DIR__);
require_once ROOT . '/helper.php';
require_once ROOT . '/routes/routes.php';
