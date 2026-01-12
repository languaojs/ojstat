<?php

namespace App\Models;

if (basename($_SERVER['PHP_SELF']) == 'OjstatApi_model.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Database;
use System\Libraries\Hasher;

class OjstatApi_Model
{
    private $con;
    public function __construct()
    {
        $this->con = new Database();
    }

    public function testRecord($test)
    {
        $this->logErrors($test);
    }

    public function recordTrack($td)
    {
        $pv_siteid = $td['pv_siteid'];
        $pv_pagetitle = $td['pv_pagetitle'];
        $pv_ip = $this->ipEncoder($td['pv_ip']);
        $pv_country = $td['pv_country'];
        $pv_countrycode = $td['pv_countrycode'];
        $pv_date = $td['pv_date'];
        $pv_time = $td['pv_time'];
        $pv_region = $td['pv_region'];
        $pv_city = $td['pv_city'];
        $pv_browser = $td['pv_browser'];
        $pv_ref = $td['pv_ref'];
        $pv_ref_dom = $this->getDomain($pv_ref);
        $pv_ref_name = $this->normalizeReferrer($pv_ref_dom);
        $pv_os = $td['pv_os'];
        $pv_device = $td['pv_device'];
        $pv_isp = $td['pv_isp'];
        $pv_duration = $td['pv_duration'];
        $pv_ipkey = $this->ipHasher($pv_ip);
        $current_path = strtolower(trim($td['pv_path']?? ''));

        if($current_path === '') {
            $this->logErrors("[WARN] Empty path received \n");
            return;
        }

        if(strpos($current_path, '/article/view') !== false){
            $record = $this->con->query("INSERT INTO stat_pageviews (pv_siteid, pv_pagetitle, pv_ip, pv_country, pv_countrycode, pv_date, pv_time, pv_region, pv_city, pv_browser, pv_os, pv_device, pv_ref, pv_ref_dom, pv_ref_name, pv_ipkey, pv_duration, pv_isp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", $pv_siteid, $pv_pagetitle, $pv_ip, $pv_country, $pv_countrycode, $pv_date, $pv_time, $pv_region, $pv_city, $pv_browser, $pv_os, $pv_device, $pv_ref, $pv_ref_dom, $pv_ref_name, $pv_ipkey, $pv_duration, $pv_isp);
            if($record) {
               $this->logErrors("[OK] Recorded: $current_path\n");
            } else {
                $this->logErrors("[DB ERROR] Failed insert for: $current_path\n");
            }
        } else {
            $this->logErrors("[EXCLUDED] $current_path \n");
        }
    }

    public function logErrors($log)
    {
        $log_file = '../public/ojstat_track.log';
        if (!file_exists($log_file)) {
            touch($log_file);
            file_put_contents($log_file, $log, FILE_APPEND | LOCK_EX);
        } else {
            file_put_contents($log_file, $log, FILE_APPEND | LOCK_EX);
        }
    }

    public function getDomain($url)
    {
        if (empty($url)) {
            return 'direct.access';
        }

        $host = parse_url($url, PHP_URL_HOST);

        return $host ?: 'direct.access';
    }


    public function normalizeReferrer($host)
    {
        if (empty($host) || !is_string($host)) {
            return 'Direct Access';
        }

        $host = strtolower($host);

        $map = [
            'classroom.google' => 'Google Classroom',
            'direct.access'    => 'Direct Access',
            'scholar.google'   => 'Google Scholar',
            'gemini.google'    => 'Google Gemini',
            'googleusercontent' => 'Google',
            'google.'          => 'Google',
            'bing.'            => 'Microsoft Bing',
            'duckduckgo.'      => 'DuckDuckGo',
            'yahoo.'           => 'Yahoo',
            'baidu.'           => 'Baidu',
            'yandex.'          => 'Yandex',
            'chatgpt.'         => 'ChatGPT',
            'openai.'          => 'OpenAI',
            'perplexity.'      => 'Perplexity AI',
            'blackbox'         => 'Blackbox AI',
            'claude.ai'        => 'Claude AI',
            'copilot.microsoft' => 'Microsoft Copilot',
            'facebook.'        => 'Facebook',
            'messenger.'       => 'Facebook Messenger',
            'instagram.'       => 'Instagram',
            'twitter.'         => 'X (Twitter)',
            't.co'             => 'X (Twitter)',
            'linkedin.'        => 'LinkedIn',
            'reddit.'          => 'Reddit',
            'pkp.sfu'          => 'PKP',
            'sfu.'             => 'PKP',
            'ojs.'             => 'OJS Platform',
            'ojstat.'          => 'OJStat Website',
            'doaj.'            => 'DOAJ',
            'crossref.'        => 'Crossref',
            'dimensions.'      => 'Dimensions',
            'scopus.'          => 'Scopus',
            'wos.'             => 'Web of Science',
            'officeapps.live.com' => 'Online MS Word',
        ];

        foreach ($map as $needle => $label) {
            if (str_contains($host, $needle)) {
                return $label;
            }
        }

        return 'Unknown to OJStat';
    }


    public function ipEncoder($ip)
    {
        return preg_replace(
            ['/\.\d*$/', '/[\da-f]*:[\da-f]*$/'],
            ['.XXX'],
            $ip
        );
    }

    public function ipHasher($ip)
    {
        return Hasher::hashIp($ip);
    }
}