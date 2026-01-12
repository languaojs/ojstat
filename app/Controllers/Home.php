<?php

namespace App\Controllers;

if (basename($_SERVER['PHP_SELF']) == 'Home.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Controller;
use App\Libraries\Assets;
use Config\Config;

class Home extends Controller
{
    public function index()
    {
        $setup = is_setup_mode();
        $pdata['logged'] = false;
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal'], $header_js = [], $footer_js = ['swal']);

        if ($setup == true) {
            $pdata['title'] = 'Setup OJStat';
        } else {
            $pdata['title'] = 'Welcome to OJStat';
        }
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = false;

        $data = [];

        $this->partial('header', $pdata);
        $this->partial('home-menu', $pdata);
        if ($setup == true) {
            $this->view('home/setup', $data);
        } else {
            $this->view('home/index', $data);
        }
        $this->partial('footer', $pdata);
        exit;
    }
}
