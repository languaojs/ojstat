<?php

namespace App\Controllers;

if (basename($_SERVER['PHP_SELF']) == 'OjstatApi.php') {
    exit("Direct access to this file is not allowed.");
}

use Config\Config;
use System\Libraries\FormSecurity;
use System\Controller;

class Ojstatapi extends Controller
{

    public function index()
    {
        header('Location: ' . Config::getBaseUrl());
        exit;
    }

    public function api_gateway()
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $config = json_decode($json, true);
        switch ($config['category']) {
            case 'visitor':
                $this->getVisitorWidgetData($config);
                break;

            case 'country':
                $this->getCountryWidgetData($config);
                break;

            case 'onlinevisitor':
                $this->getOnlineVisitorWidgetData($config);
                break;

            case 'gscholar':
                $this->getGsScholarWidgetData($config);
                break;
            
            case 'gscholar-apex':
                $this->getGsScholarWidgetData($config);
                break;
            
            case 'index-copernicus':
                $this->getIciWidgetData($config);
                break;
            default:
                return false;
                break;
        }
    }

    public function getVisitorWidgetData($config)
    {
        switch ($config['range']) {
            case 'yearly-visit':
                $widgetData = $this->model('Widget_model')->getYearlyVisitorData($config['siteid']);
                $title = 'Yearly Visitors';
                $timeframe = 'Years';
                break;

            case 'monthly-visit':
                $widgetData = $this->model('Widget_model')->getThisYearVisitorData($config['siteid']);
                $title = 'This Year Visitors';
                $timeframe = 'Months';
                break;
            case 'this-month-visit':
                $widgetData = $this->model('Widget_model')->getThisMonthVisitorData($config['siteid']);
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
            'style'              => $config['style'],
            'timeframe'          => $timeframe
        ];

        header('Content-Type: application/json');
        echo json_encode($finalData);
    }

    public function getCountryWidgetData($config)
    {
        $widgetData = $widgetData = $this->model('Widget_model')->getCountryWidgetData($config['siteid']);
        $title = 'Visitor Countries';

        $final_results = [
            'mapData' => $widgetData,
            'title' => $title,
            'style' => $config['style']
        ];

        header('Content-Type: application/json');
        echo json_encode($final_results);
    }

    public function getOnlineVisitorWidgetData($config)
    {

        $siteId = $config['siteid'];

        $check_site_db_file = $this->model('Widget_model')->checkSiteDbFile($siteId);
        if ($check_site_db_file) {
            $db_file = "../public/db/livevisitor$siteId.db";
            $online_visitor = $this->model('Widget_model')->countOnlineVisitor($db_file);
            $result = [
                'online_visitors' => $online_visitor
            ];
            echo json_encode($result);
            exit;
        }
    }

    public function getGsScholarWidgetData($config)
    {
        $indexData = $this->model('Widget_model')->getGoogleScholarData($config['siteid']);
        echo json_encode($indexData);
    }

    public function getIciWidgetData($config){
        $indexData = $this->model('Widget_model')->getCopernicusIndexData($config['siteid']);
        echo json_encode($indexData);
    }

    public function ojstat_record_track(){
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $log_file = '../public/tracking.log';
        // if(!file_exists($log_file)){
        //     touch($log_file);
        //     file_put_contents($log_file, $json);
        // }else{
        //     file_put_contents($log_file, $json);
        // }
        $rawTrackingData = json_decode($json, true);
        $security = new FormSecurity();
        $security->getInstance();
        $trackingData = $security->sanitizeInput($rawTrackingData);
        $this->model('OjstatApi_Model')->recordTrack($trackingData);
    }
}
