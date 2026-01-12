<?php

namespace App\Controllers;

if (basename($_SERVER['PHP_SELF']) == 'Account.php') {
    exit("Direct access to this file is not allowed.");
}

use Config\Config;
use System\Libraries\FormSecurity;
use System\Controller;
use System\Libraries\Session;

class Account extends Controller
{

    public function index()
    {
        header('Location: ' . Config::getBaseUrl());
        exit;
    }

    public function login() {
        if(isset($_POST['login'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if(!$security->validateToken() == true) {
                go_to('/home', 'error', 'login', 'invalid token');
            } else {
                //Process login
                $login_data = $security->sanitizeInput($_POST);
                $this->model('Account_model')->validateLogin($login_data);
            }
        }
    }

    public function logout(){
        Session::logout();
    }
}
