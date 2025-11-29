<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('CORE_PATH', BASE_PATH . '/core');


require_once APP_PATH . '/config/config.php';


require_once CORE_PATH . '/App.php';
require_once CORE_PATH . '/Controller.php';
require_once CORE_PATH . '/Model.php';
require_once APP_PATH . '/helpers/functions.php';


require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Barberia.php';
require_once APP_PATH . '/models/Barbero.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/Servicio.php';
require_once APP_PATH . '/models/Cita.php';

session_start();

use Core\App;

$app = new App();
