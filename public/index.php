<?php

define('ROOTPATH', realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR);
define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);


require_once '../vendor/autoload.php';

use Config\Config;
use System\Libraries\Session;

$environment = Config::getEnvironment();

Session::start();

$init = new System\Router();
