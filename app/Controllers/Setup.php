<?php

namespace App\Controllers;

use System\Libraries\FormSecurity;

if (basename($_SERVER['PHP_SELF']) == 'Home.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Controller;
use Config\Config;

class Setup extends Controller
{

    public function __construct()
    {
        $setup = is_setup_mode();
        if ($setup == false) {
            header('Location: ' . Config::getBaseUrl());
            exit;
        }
    }

    public function index(){
        header('Location: ' . Config::getBaseUrl());
        exit;
    }

    public function create_table()
    {
        if (isset($_POST['tableName']) && isset($_POST['tableKey'])) {
            $security = new FormSecurity();
            $security->getInstance();
            $table = $security->sanitizeInput($_POST);
            $result = $this->model('Setup_model')->createTable($table['tableName'], $table['tableKey'], $table['tableNick']);

        }
    }

    public function create_field()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'create_field') {
            $security = new FormSecurity();
            $security->getInstance();
            $field = $security->sanitizeInput($_POST);
            $result = $this->model('Setup_model')->createField($_POST['tableName'], $_POST['fieldName'], $_POST['fieldType']);
        }
    }

    public function create_admin()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'create_admin') {
            $security = new FormSecurity();
            $security->getInstance();
            $admin = $security->sanitizeInput($_POST);
            $result = $this->model('Setup_model')->createAdminAccount($admin['fullname'], $admin['username'], $admin['password'], $admin['email']);
        }
    }

    public function remove_old_tables()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'remove_old_fields') {
            $security = new FormSecurity();
            $security->getInstance();
            $old_tables = $security->sanitizeInput($_POST);
            $result = $this->model('Setup_model')->removeOldTablesAndFields($old_tables['tableName'], $old_tables['fieldName']);
        }
    }

    public function count_data_to_sync()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_data_num') {
            $this->model('Setup_model')->countDataToSync();
        }
    }

    public function init_data_sync()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'init_data_sync') {
            $this->model('Setup_model')->getDataToSync($_POST['data_size']);
        }
    }

    public function sync_data()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'sync_data_item') {
            $security = new FormSecurity();
            $security->getInstance();
            $data_item = $security->sanitizeInput($_POST['data_item']);
            $this->model('Setup_model')->syncDataItem($data_item);
        }
    }

    public function fix_country_code()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'fix_country_code') {
            $this->model('Setup_model')->fixCountryCode();
        }
    }

    public function reindex_tables()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'reindex_tables') {
            $security = new FormSecurity();
            $security->getInstance();
            $data_item = $security->sanitizeInput($_POST);
            $this->model('Setup_model')->reindexTables($data_item['tableName'], $data_item['tableKey'], $data_item['tableNick']);
        }
    }
}
