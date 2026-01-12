<?php

namespace App\controllers;

if (basename($_SERVER['PHP_SELF']) == 'Report.php') {
    exit("Direct access to this file is not allowed.");
}


use System\Controller;
use App\Libraries\Assets;
use App\Libraries\AcademicIndexValidator as Validator;
use Config\Config;

class Report extends Controller
{

    public function index()
    {

        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal'], $header_js = ['printer'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report';

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = false;

        $data['journals'] = $this->model('Report_model')->getAllJournals();

        $this->partial('header', $pdata);
        $this->partial('home-menu', $pdata);
        $this->view('report/index', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function summary($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $three_c = $this->model('Report_model')->getTopCountries($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal'], $header_js = ['printer'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;

        $data['web'] = $journal;
        $data['uc'] = $this->model('Report_model')->countUniqueCountries($siteid);
        $data['fd'] = $this->model('Report_model')->getFirstDate($siteid);
        $data['ld'] = $this->model('Report_model')->getLastDate($siteid);
        $data['jv'] = $this->model('Stats_model')->getFilteredVisitors($siteid);
        $data['tc'] = array_column($three_c, 'pv_country');
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/summary', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function google_Scholar($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'apex'], $header_js = ['printer', 'apex'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);

        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;

        $data['web'] = $journal;

        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        if ($pdata['gs_id'] == true) {
            switch ($data['config']['config_gs_type']) {
                case 'user':
                    $this->view('report/google_scholar', $data);
                    break;
                case 'journal':
                    $this->view('report/google_scholar_journal', $data);
                    break;
                default:
                    $this->view('report/google_scholar_error', $data);
                    break;
            }
        } else {
            $this->view('report/google_scholar_error', $data);
        }
        $this->partial('footer', $pdata);
        exit;
    }

    public function index_copernicus($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'apex'], $header_js = ['printer', 'apex'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/index_copernicus', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function scimago($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal'], $header_js = ['printer'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/scimago', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_scimago_data()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_scimago_data') {
            $siteid = $_POST['siteid'];
            $scimago_data = $this->model('Report_model')->getScimagoData($siteid);
            echo json_encode($scimago_data);
        }
    }

    public function get_gs_data()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_gs_data') {
            $siteid = $_POST['siteid'];
            $result = $this->model('Report_model')->fetchGsYearlyCitations($siteid);
            echo json_encode($result);
        }
    }

    public function get_second_gs_data()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_second_gs_data') {
            $siteid = $_POST['siteid'];
            $result = $this->model('Widget_model')->getGoogleScholarData($siteid);
            echo json_encode($result);
        }
    }

    public function get_ici_data()
    {
        if (isset($_POST['command']) && $_POST['command'] == 'get_ici_data') {
            $siteid = $_POST['siteid'];
            $result = $this->model('Report_model')->getCopernicusIndexData($siteid);
            echo json_encode($result);
        }
    }

    public function verifyIndexId($index, $id)
    {
        $validator = new Validator;
        if ($index == 'gs') {
            $isValid = $validator->isValidGoogleScholarId($id);
        } else if ($index == 'ici') {
            $isValid = $validator->isValidIndexCopernicusId($id);
        } else if ($index == 'scimago') {
            $isValid = $validator->isValidIndexScimagoId($id);
        } else {
            $isValid = false;
        }
        return $isValid;
    }

    public function visitors($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'apex'], $header_js = ['printer', 'apex'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/visitors', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function get_yearly_data($siteid)
    {
        $yearly_visitor = $this->model('Report_model')->getYearlyVisitorData($siteid);
        $results = [
            'visit' => $yearly_visitor,
            'title' => 'Yearly Visitors',
            'timeframe' => 'Years'
        ];
        echo json_encode($results);
    }

    public function get_monthly_data($siteid)
    {
        $monthly_visitor = $this->model('Report_model')->getMonthlyVisitorData($siteid);
        $results = [
            'visit' => $monthly_visitor,
            'title' => 'Monthly Visitors (this year)',
            'timeframe' => 'Months'
        ];
        echo json_encode($results);
    }

    public function get_daily_data($siteid)
    {
        $daily_visitor = $this->model('Report_model')->getDailyVisitorData($siteid);
        $results = [
            'visit' => $daily_visitor,
            'title' => 'Daily Visitors (this month, this year)',
            'timeframe' => 'Dates'
        ];
        echo json_encode($results);
    }

    public function countries($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }

        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'datatables'], $header_js = ['printer', 'datatables', 'geocharts'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $data['flags'] = $this->model('Report_model')->getCountryFlagsCount($siteid);
        $getMap = $this->model('Stats_model')->getFilteredVisitorsByCountries($siteid);
        $data['map'] = json_encode($getMap['mapData']);
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/countries', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function domains($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }
        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'datatables'], $header_js = ['printer', 'datatables'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $data['domains'] = $this->model('Report_model')->getDomainsData($siteid);
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/domains', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function systems($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }
        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal'], $header_js = ['printer'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $data['browsers'] = $this->model('Report_model')->getVisitorSystemData($siteid, 'pv_browser');
        $data['os'] = $this->model('Report_model')->getVisitorSystemData($siteid, 'pv_os');
        $data['device'] = $this->model('Report_model')->getVisitorSystemData($siteid, 'pv_device');
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/systems', $data);
        $this->partial('footer', $pdata);
        exit;
    }

    public function pageviews($siteid = null)
    {
        if ($siteid === null || $siteid === '') {
            go_to('/report', 'error', '', 'Please select a journal!');
        }
        $pdata['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $journal = $this->model('Report_model')->getJournalInfo($siteid);
        $pdata['assets'] = Assets::setAssets($source = 'local', $header_css = ['swal', 'datatables'], $header_js = ['printer', 'datatables'], $footer_js = ['swal']);
        $pdata['logged'] = false;
        $pdata['title'] = 'OJstat Report | ' . $journal['web_name'];
        $pdata['siteid'] = $journal['web_siteid'];
        $pdata['gs_id'] = $this->verifyIndexId('gs', $journal['web_gscholarid']);
        $pdata['ici_id'] = $this->verifyIndexId('ici', $journal['web_ici']);
        $pdata['scimago_id'] = $this->verifyIndexId('scimago', $journal['web_scimago']);
        $data['config'] = $this->model('Journal_model')->userGetJournalConfig($siteid);
        $pdata['meta_desc'] = Config::getDescription();
        $pdata['meta_robots'] = 'index, follow';
        $pdata['printable'] = true;
        $data['web'] = $journal;
        $data['pv'] = $this->model('Report_model')->getVisitorSystemData($siteid, 'pv_pagetitle');
        $this->partial('header', $pdata);
        $this->partial('report-menu', $pdata);
        $this->view('report/pageviews', $data);
        $this->partial('footer', $pdata);
        exit;
    }
}
