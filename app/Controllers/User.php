<?php

namespace App\controllers;

if (basename($_SERVER['PHP_SELF']) == 'User.php') {
    exit("Direct access to this file is not allowed.");
}


use System\Controller;
use App\Libraries\Assets;
use System\Libraries\Session;
use System\Libraries\FormSecurity;
use System\Libraries\Upload;
use Config\Config;

class User extends Controller
{

    public function index()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJStat User | Dashboard';
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;

        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();

        $data['total_user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);
        $data['visitors'] = $this->model('Stats_model')->getVisitors2($data['total_user_journals']['siteids']);
        $data['map_data'] = $this->model('Stats_model')->getMapDataBySites($data['total_user_journals']['siteids']);
        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/index', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function profile()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Profile';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/profile', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function edit_profile()
    {
        $this->verify_access('user');
        $user = $this->get_user_data();
        $user_id = $user['uid'];
        if (isset($_POST['edit_profile'])) {
            $security = new FormSecurity();
            $security->getInstance();
            $profile_data = $security->sanitizeInput($_POST);
            $update_profile = $this->model('Account_model')->editProfile($user_id, $profile_data, 'user');
        }
    }

    public function change_password()
    {
        $this->verify_access('user');
        $user = $this->get_user_data();
        $user_id = $user['uid'];
        if (isset($_POST['change_password'])) {
            $security = new FormSecurity();
            $security->getInstance();
            $password_data = $security->sanitizeInput($_POST);
            $change_password = $this->model('Account_model')->changePassword($user_id, $password_data, 'user');
        }
    }

    public function upload_photo()
    {
        $this->verify_access('user');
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
            $this->model('Account_model')->uploadPhoto($user_id, $file_path, 'user');
        } else {
            $error_messages = $upload->display_errors();
            $error_message = implode(' ', $error_messages);
            go_to('/user/profile', 'error', 'Upload Error', $error_message);
        }
    }

    public function journals()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Journals';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/journals', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function view_journal($web_id)
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | View Journal';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['journal'] = $this->model('Journal_model')->userGetJournal($web_id, $data['user']['roleid']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($data['journal']['web_siteid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/view_journal', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function update_journal_info()
    {
        $this->verify_access('user');
        if (isset($_POST['update_journal_info'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if (!$security->validateToken() == true) {
                die('Invalid Token!');
            } else {
                $journalData = $security->sanitizeInput($_POST);
                $this->model('Journal_model')->userUpdateJournalInfo($journalData);
            }
        }
    }

    public function update_journal_index_ids()
    {
        $this->verify_access('user');
        if (isset($_POST['update_journal_index_ids'])) {
            $security = new FormSecurity();
            $security->getInstance();
            if (!$security->validateToken() == true) {
                die('Invalid Token!');
            } else {
                $journalData = $security->sanitizeInput($_POST);
                $this->model('Journal_model')->userUpdateJournalIndexIds($journalData);
            }
        }
    }

    public function update_journal_cover()
    {
        $this->verify_access('user');
        $upload = new Upload();
        $upload->initialize(
            [
                'upload_path'   => '../public/media/covers/',
                'allowed_types' => ['jpg', 'jpeg', 'png'],
                'max_size'      => 1024,
                'encrypt_name'  => true
            ]
        );

        if ($upload->do_upload('journal_cover')) {
            $upload_data = $upload->data();
            $file_path = 'covers/' . $upload_data['file_name'];
            $this->model('Journal_model')->userUpdateJournalCover($_POST['web_id'], $file_path);
        } else {
            $error_messages = $upload->display_errors();
            $error_message = implode(' ', $error_messages);
            go_to('/user/view_journal/' . $_POST['web_id'], 'error', 'Upload Error', $error_message);
        }
    }

    public function update_journal_config(){
        $this->verify_access('user');
        if(isset($_POST['save_config'])){
            $this->model('Journal_model')->userUpdateJournalConfig($_POST);
        }
    }

    public function ojstat_scripts()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | OJStat Scripts';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/ojstat_scripts', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function view_visitors()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | View Visitors';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/view_visitors', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_filtered_visitors()
    {
        $this->verify_access('user');
        if (isset($_POST['command']) && $_POST['command'] == 'get_filtered_visitors') {
            $web_siteid = $_POST['web_siteid'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $results = $this->model('Stats_model')->getFilteredVisitors($web_siteid, $startDate, $endDate);
            echo json_encode($results);
        }
    }

    public function view_countries()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal', 'datatables'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal', 'datatables']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | View Countries';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/view_countries', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function view_pageviews()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal', 'datatables'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal', 'datatables']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | View Countries';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/view_pageviews', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_filtered_countries()
    {
        $this->verify_access('user');
        if (isset($_POST['command']) && $_POST['command'] == 'get_filtered_countries') {
            $web_siteid = $_POST['web_siteid'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $results = $this->model('Stats_model')->getFilteredVisitorsByCountries($web_siteid, $startDate, $endDate);
            echo json_encode($results);
        }
    }

    public function get_filtered_pageviews()
    {
        $this->verify_access('user');
        if (isset($_POST['command']) && $_POST['command'] == 'get_filtered_pageviews') {
            $web_siteid = $_POST['web_siteid'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $results = $this->model('Stats_model')->getPageStatsBySites($web_siteid, $startDate, $endDate);
            echo json_encode($results);
        }
    }

    public function about_widget()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | About OJStat Widget';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/about_widget', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function visitors_widget()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal', 'apex'], $header_js = ['apex'], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Visitors Widget';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/visitors_widget', $data);
        $this->partial('footer', $pdata);
        exit;
    }


    public function ojstat_visitors_widget()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_widget_data') {
            $siteId = $_POST['siteId'];
            $range = $_POST['range'];
            $style = $_POST['style'];

            $widgetData = [];
            $title = '';

            switch ($range) {
                case 'yearly-visit':
                    $widgetData = $this->model('Widget_model')->getYearlyVisitorData($siteId);
                    $title = 'Yearly Visitors';
                    $timeframe = 'Years';
                    break;
                case 'monthly-visit':
                    $widgetData = $this->model('Widget_model')->getThisYearVisitorData($siteId);
                    $title = 'This Year Visitors';
                    $timeframe = 'Months';
                    break;
                case 'this-month-visit':
                    $widgetData = $this->model('Widget_model')->getThisMonthVisitorData($siteId);
                    $title = 'This Month Visitors';
                    $timeframe = 'Dates';
                    break;
                default:
                    echo json_encode(['error' => 'Invalid range']);
                    return;
            }

            $finalData = [
                'labels'             => array_column($widgetData, 'label'),
                'unique_visitors'    => array_column($widgetData, 'unique_visitors'),
                'returning_visitors' => array_column($widgetData, 'returning_visitors'),
                'total_visitors'     => array_column($widgetData, 'total_visits'),
                'title'              => $title,
                'style'               => $style,
                'timeframe'          => $timeframe
            ];

            header('Content-Type: application/json');
            echo json_encode($finalData);
        }
    }

    public function countries_widget()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = ['geocharts'], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Countries Widget';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/countries_widget', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function ojstat_countries_widget()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_widget_data') {
            $siteId = $_POST['siteId'];
            $style = $_POST['style'];

            $widgetData = $widgetData = $this->model('Widget_model')->getCountryWidgetData($siteId);
            $title = 'Visitor Countries';

            $final_results = [
                'mapData' => $widgetData,
                'title' => $title,
                'style' => $style
            ];

            header('Content-Type: application/json');
            echo json_encode($final_results);
        }
    }

    public function online_visitors_widget()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal'], $header_js = [], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Countries Widget';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/online_visitors_widget', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function indexing_widget()
    {
        $this->verify_access('user');
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['admin', 'swal', 'apex'], $header_js = ['apex'], $footer_js = ['overlayscrollbars', 'admin', 'swal']);
        $pdata['logged'] = true;
        $pdata['title'] = 'OJstat User | Indexing Widget';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'noindex, nofollow';
        $pdata['printable'] = false;


        $data['user'] = $this->get_user_data();
        $pdata['user'] = $this->get_user_data();
        $data['user_journals'] = $this->model('Journal_model')->getUserJournals($data['user']['roleid']);

        $this->partial('header', $pdata);
        $this->partial('user-menu', $pdata);
        $this->partial('user-sidebar', $pdata);
        $this->view('user/indexing_widget', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function verify_ids()
    {
        $this->verify_access('user');
        if (isset($_POST['command']) && $_POST['command'] == 'verify_ids') {
            $siteid = $_POST['siteid'];
            $gs = $_POST['gs'];
            $ici = $_POST['ici'];
            $verify_ids = $this->model('Journal_model')->verifyIds($siteid, $gs, $ici);
            echo json_encode($verify_ids);
        }
    }

    public function get_index_data()
    {
        $this->verify_access('user');
        if (isset($_POST['command']) && $_POST['command'] == 'get_index_data') {
            if ($_POST['index'] == 'gscholar') {
                $indexData = $this->model('Widget_model')->getGoogleScholarData($_POST['siteid']);
            } else if ($_POST['index'] == 'ici') {
                $indexData = $this->model('Widget_model')->getCopernicusIndexData($_POST['siteid']);
            }
            echo json_encode($indexData);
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
