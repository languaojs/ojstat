<?php

namespace App\Controllers;

if (basename($_SERVER['PHP_SELF']) == 'Admin.php') {
    exit("Direct access to this file is not allowed.");
}


use System\Controller;
use App\Libraries\Assets;
use Config\Config;
use System\Libraries\Session;
use System\Libraries\FormSecurity;
use System\Libraries\Upload;

class Admin extends Controller
{
    public function index()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Administrator';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();

        $data['total_journals'] = $this->model('Journal_model')->countJournals();
        $data['total_users'] = $this->model('Account_model')->countUsers();
        $data['visitorsByCountry'] = $this->model('Stats_model')->getVisitorsByCountries();
        $data['visitors'] = $this->model('Stats_model')->getVisitors();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/index', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function profile()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Administrator | Profile';

        $pdata['meta_desc'] =Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();

        $data['total_journals'] = $this->model('Journal_model')->countJournals();
        $data['total_users'] = $this->model('Account_model')->countUsers();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/profile', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function edit_profile()
    {
        $this->verify_access('admin');
        $user = $this->get_user_data();
        $user_id = $user['uid'];
        if (isset($_POST['edit_profile'])) {
            $security = new FormSecurity();
            $security->getInstance();
            $profile_data = $security->sanitizeInput($_POST);
            $update_profile = $this->model('Account_model')->editProfile($user_id, $profile_data, 'admin');
        }
    }

    public function change_password()
    {
        $this->verify_access('admin');
        $user = $this->get_user_data();
        $user_id = $user['uid'];
        if (isset($_POST['change_password'])) {
            $security = new FormSecurity();
            $security->getInstance();
            $password_data = $security->sanitizeInput($_POST);
            $change_password = $this->model('Account_model')->changePassword($user_id, $password_data, 'admin');
        }
    }

    public function upload_photo()
    {
        $this->verify_access('admin');
        $user = $this->get_user_data();
        $user_id = $user['uid'];

        $upload = new Upload();
        $upload->initialize(
            [
                'upload_path'   => '../public/media/avatars/',
                'allowed_types' => ['jpg', 'jpeg', 'png'],
                'max_size'      => 1024,
                'encrypt_name'  => true
            ]
        );

        if ($upload->do_upload('profile_photo')) {
            $upload_data = $upload->data();
            $file_path = 'avatars/' . $upload_data['file_name'];
            $this->model('Account_model')->uploadPhoto($user_id, $file_path, 'admin');
        } else {
            $error_messages = $upload->display_errors();
            $error_message = implode(' ', $error_messages);
            go_to('/admin/profile', 'error', 'Upload Error', $error_message);
        }
    }

    public function add_user()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Administrator | Add User';

        $pdata['meta_desc'] =Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $pdata['user'] = $this->get_user_data();

        $data['user'] = $this->get_user_data();
        $get_role_ids = $this->model('Account_model')->getRoleIds();
        $ids = array_column($get_role_ids, 'roleid');
        $data['ids'] = implode(', ', $ids);

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/add_user', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function save_user()
    {
        $this->verify_access('admin');
        if (isset($_POST['add_user'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if (!$security->validateToken() == true) {
                go_to('/admin/add_user', 'error', 'login', 'invalid token');
            } else {
                $user_data = $security->sanitizeInput($_POST);
                $upload = new Upload();
                $upload->initialize([
                    'upload_path'   => '../public/media/avatars/',
                    'allowed_types' => ['jpg', 'jpeg', 'png'],
                    'max_size'      => 1024,
                    'encrypt_name'  => true
                ]);
                if ($upload->do_upload('user_img')) {
                    $upload_data = $upload->data();
                    $file_path = 'avatars/' . $upload_data['file_name'];
                    $user_data['user_img_url'] =  $file_path;
                    $this->model('Account_model')->saveUser($user_data);
                } else {
                    $error_messages = $upload->display_errors();
                    $error_message = implode(' ', $error_messages);
                    go_to('/admin/add_user', 'error', 'Upload Error', $error_message);
                }
            }
        }
    }

    public function list_users()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Administrator | List Users';

        $pdata['meta_desc'] =Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $data['users'] = $this->model('Account_model')->listUsers();
        $pdata['user'] = $this->get_user_data();

        $data['total_journals'] = $this->model('Journal_model')->countJournals();
        $data['total_users'] = $this->model('Account_model')->countUsers();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/list_users', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function change_user_status()
    {
        $this->verify_access('admin');
        if (isset($_POST['command']) && $_POST['command'] == 'change_user_status') {
            $id = $_POST['id'];
            $status = $_POST['status'];
            $this->model('Account_model')->changeUserStatus($id, $status);
        }
    }

    public function delete_user()
    {
        $this->verify_access('admin');
        if (isset($_POST['command']) && $_POST['command'] == 'delete_user') {
            $id = $_POST['id'];
            $this->model('Account_model')->deleteUser($id);
        }
    }

    public function add_journal()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Admin | Add Journal';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $pdata['user'] = $this->get_user_data();

        $get_web_ids = $this->model('Journal_model')->getJournalIds();
        $ids = array_column($get_web_ids, 'web_siteid');
        $data['web_ids'] = implode(', ', $ids);
        $data['users'] = $this->model('Account_model')->listUsers();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/add_journal', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function add_a_journal()
    {
        $this->verify_access('admin');
        if (isset($_POST['add_journal'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if ($security->validateToken() !== true) {
                go_to('/admin/add_journal', 'error', 'Token', 'invalid token');
            } else {
                $journal_data = $security->sanitizeInput($_POST);
                $is_available = $this->model('Journal_model')->checkSiteId($journal_data['web_siteid']);
                if ($is_available !== 0) {
                    go_to('/admin/add_journal', 'error', 'Journal ID', 'Journal ID is unavailable!');
                } else {
                    $upload = new Upload();
                    $upload->initialize([
                        'upload_path'   => '../public/media/covers/',
                        'allowed_types' => ['jpg', 'jpeg', 'png'],
                        'max_size'      => 1024,
                        'encrypt_name'  => true
                    ]);
                    if ($upload->do_upload('web_img')) {
                        $upload_data = $upload->data();
                        $file_path = 'covers/' . $upload_data['file_name'];
                        $journal_data['web_img'] =  $file_path;
                        $this->model('Journal_model')->addJournal($journal_data);
                    } else {
                        $error_messages = $upload->display_errors();
                        $error_message = implode(' ', $error_messages);
                        go_to('/admin/add_journal', 'error', 'Upload Error', $error_message);
                    }
                }
            }
        }
    }

    public function list_journals()
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Admin | Journals';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $pdata['user'] = $this->get_user_data();

        $data['journals'] = $this->model('Journal_model')->listJournals();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/list_journals', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function edit_journal($id)
    {
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Admin | Edit Journal';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $pdata['user'] = $this->get_user_data();

        $get_web_ids = $this->model('Journal_model')->getJournalIds();
        $ids = array_column($get_web_ids, 'web_siteid');
        $data['web_ids'] = implode(', ', $ids);
        $data['users'] = $this->model('Account_model')->listUsers();
        $data['journal'] = $this->model('Journal_model')->getJournal($id);

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/edit_journal', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function save_journal()
    {
        $this->verify_access('admin');
        if (isset($_POST['save_journal'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if ($security->validateToken() !== true) {
                go_to('/admin/edit_journal', 'error', 'Token', 'invalid token');
            } else {
                if ($_POST['img_info'] == 'internal') {

                    $old_cover = '../public/media/' . $_POST['old_web_img'];
                    if (file_exists($old_cover)) {
                        unlink($old_cover);
                    }
                }
                $upload = new Upload();
                $upload->initialize([
                    'upload_path'   => '../public/media/covers/',
                    'allowed_types' => ['jpg', 'jpeg', 'png'],
                    'max_size'      => 1024,
                    'encrypt_name'  => true
                ]);
                if ($upload->do_upload('web_img')) {
                    $upload_data = $upload->data();
                    $file_path = 'covers/' . $upload_data['file_name'];
                    $_POST['web_img'] =  $file_path;
                    $all_data = $security->sanitizeInput($_POST);
                    $this->model('Journal_model')->saveJournal($all_data);
                } else {
                    $error_messages = $upload->display_errors();
                    $error_message = implode(' ', $error_messages);
                    go_to('/admin/edit_journal/' . $_POST['web_id'], 'error', 'Upload Error', $error_message);
                }
            }
        }
    }

    public function delete_journal(){
        $this->verify_access('admin');
        if(isset($_POST['command']) && $_POST['command'] == 'delete_journal'){
            $id = $_POST['id']; 
            $this->model('Journal_model')->deleteJournal($id);
        }
    }

    public function view_visitors(){
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Admin | Visitors';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['journals'] = $this->model('Journal_model')->listJournals();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/view_visitors', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_filtered_visitors(){
        $this->verify_access('admin');
        if(isset($_POST['command']) && $_POST['command'] == 'get_filtered_visitors') {
            $web_siteid = $_POST['web_siteid'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $results = $this->model('Stats_model')->getFilteredVisitors($web_siteid, $startDate, $endDate);
            echo json_encode($results);
        }
    }

    public function view_countries(){
        $this->verify_access('admin');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal', 'datatables'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal', 'datatables']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat Admin | Countries';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['journals'] = $this->model('Journal_model')->listJournals();

        $this->partial('header', $pdata);
        $this->partial('admin-menu', $pdata);
        $this->partial('admin-sidebar', $pdata);
        $this->view('admin/view_countries', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_filtered_countries(){
        $this->verify_access('admin');
        if(isset($_POST['command']) && $_POST['command'] == 'get_filtered_countries') {
            $web_siteid = $_POST['web_siteid'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $results = $this->model('Stats_model')->getFilteredVisitorsByCountries($web_siteid, $startDate, $endDate);
            echo json_encode($results);
        }
    }


    public function verify_access($role)
    {
        $get_session = Session::check_session('ojstat');
        if ($get_session == false) {
            $this->logout();
        } else {
            $retrieve_session = Session::decrypt_session('ojstat');
            if ($retrieve_session['userrole'] !== $role) {
                $this->logout();
            } else {
                return true;
            }
        }
    }

    public function get_user_data()
    {
        $retrieve_session = Session::decrypt_session('ojstat');
        return $retrieve_session;
    }



    public function logout()
    {
        Session::logout('ojstat', 'ojstat');
    }
}
