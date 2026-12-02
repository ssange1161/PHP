<?php
error_reporting(E_ALL);
ob_start(); // чтобы header()/setcookie() работали после вывода шапки

require_once 'core/init.php';

require_once 'app/__header.php';
require_once 'app/__router.php';
require_once 'app/__footer.php';
