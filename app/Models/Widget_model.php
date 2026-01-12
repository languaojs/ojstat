<?php

namespace App\Models;

if (basename($_SERVER['PHP_SELF']) == 'Widget_model.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Database;
use DateTime;
use voku\helper\HtmlDomParser;

class Widget_model
{

    private $con;
    public function __construct()
    {
        $this->con = new Database();
    }

    public function getExcludedPages()
    {
        return ['%login%', '%admin%', '%register%', '%setup%', '%submission%', '%api%', '%wizard%', '%about the journal%', '%archives%', '%contact%', '%Vol%No%', '%issues%', '%announcements%'];
    }

    public function getBots()
    {
        return ['%bot%', '%spider%', '%crawler%', '%slurp%', '%gpt%', '%headless%', '%python%', '%curl%', '%wget%'];
    }

    public function getYearlyVisitorData($siteId)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteId];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $mainQuery = "SELECT YEAR(pv_date) as label, COUNT(DISTINCT pv_ipkey) as unique_visitors, COUNT(pv_ipkey) as total_visits, (COUNT(pv_ipkey)-COUNT(DISTINCT pv_ipkey)) as returning_visitors FROM stat_pageviews WHERE $baseWhere GROUP BY YEAR(pv_date) ORDER BY YEAR(pv_date) ASC";

        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();

        return $results;
    }

    public function getThisYearVisitorData($siteId)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();
        $thisYear = date('Y');

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteId];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }
        $baseWhere .= " AND YEAR(pv_date) = ?";
        $baseParams[] = $thisYear;

        $mainQuery = "SELECT MONTH(pv_date) as label, COUNT(DISTINCT pv_ipkey) as unique_visitors, COUNT(pv_ipkey) as total_visits, (COUNT(pv_ipkey)-COUNT(DISTINCT pv_ipkey)) as returning_visitors FROM stat_pageviews WHERE $baseWhere GROUP BY MONTH(pv_date) ORDER BY MONTH(pv_date) ASC";

        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();

        foreach ($results as &$res) {
            $dateObj = DateTime::createFromFormat('!m', $res['label']);
            $res['label'] = $dateObj->format('F');
        }

        return $results;
    }

    public function getThisMonthVisitorData($siteId)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();
        $thisYear = date('Y');
        $thisMonth = date('m');

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteId];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $baseWhere .= " AND YEAR(pv_date) = ?";
        $baseParams[] = $thisYear;
        $baseWhere .= " AND MONTH(pv_date) = ?";
        $baseParams[] = $thisMonth;

        $mainQuery = "SELECT DATE(pv_date) as label, COUNT(DISTINCT pv_ipkey) as unique_visitors, COUNT(pv_ipkey) as total_visits, (COUNT(pv_ipkey)-COUNT(DISTINCT pv_ipkey)) as returning_visitors FROM stat_pageviews WHERE $baseWhere GROUP BY DATE(pv_date) ORDER BY DATE(pv_date) ASC";

        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();

        return $results;
    }

    public function getCountryWidgetData($siteId)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $whereSql = "pv_siteid = ?";
        $params = [$siteId];

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ? ";
            $params[] = $page;
        }
        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ? ";
            $params[] = $bot;
        }

        $sql = "SELECT 
                country, 
                SUM(hit_count) AS total_visits,
                COUNT(pv_ipkey) AS unique_visitors,
                SUM(CASE WHEN hit_count > 1 THEN 1 ELSE 0 END) AS returning_visitors
            FROM (
                SELECT 
                    pv_country AS country, 
                    pv_ipkey,
                    COUNT(*) as hit_count
                FROM stat_pageviews 
                WHERE $whereSql 
                GROUP BY pv_country, pv_ipkey
            ) AS subquery
            GROUP BY country
            ORDER BY unique_visitors DESC";

        $getData = $this->con->query($sql, ...$params);
        $results = $getData->fetchAll();

        $googleArray = [
            ['Country', 'Unique Visitors', 'Total Visits']
        ];

        foreach ($results as $row) {
            $googleArray[] = [
                !empty($row['country']) ? (string)$row['country'] : 'Unknown',
                (int)$row['unique_visitors'],
                (int)$row['total_visits']
            ];
        }

        return $googleArray;
    }

    public function getGoogleScholarData($siteid)
    {
        $get_gsid = $this->con->query("SELECT web_gscholarid FROM stat_webs WHERE web_siteid = ? LIMIT 1", $siteid);
        $gsid_data = $get_gsid->fetchArray();
        $get_config = $this->con->query("SELECT * FROM stat_config WHERE siteid = ? LIMIT 1", $siteid);
        $config_data = $get_config->fetchArray();
        $gsid = $gsid_data['web_gscholarid'];
        if ($config_data['config_gs_type'] == 'user') {
            $url = "https://scholar.google.com/citations?user=" . urlencode($gsid) . "&hl=en";
            $context = stream_context_create([
                'http' => [
                    'method'  => 'GET',
                    'header'  => "User-Agent: Mozilla/5.0 (compatible; JournalBot/1.0)\r\n",
                    'timeout' => 10,
                ],
            ]);
            $htmlString = @file_get_contents($url, false, $context);
            if ($htmlString === false) {
                return null;
            }
            $dom = HtmlDomParser::str_get_html($htmlString);
            if (!$dom) {
                return null;
            }
            /** @var \voku\helper\SimpleHtmlDom[] $cells */

            $cells = iterator_to_array(
                $dom->find('#gsc_rsb_st td.gsc_rsb_std')
            );
            $headers = $dom->find('#gsc_rsb_st th.gsc_rsb_sth');

            if (count($cells) < 6) {
                return null;
            }
            return [
                'labels' => [
                    'all' => $headers[1]->text(),
                    'since' => $headers[2]->text(),
                ],
                'citations' => [
                    'all'   => (int) $cells[0]->text(),
                    'since' => (int) $cells[1]->text(),
                ],
                'h_index' => [
                    'all'   => (int) $cells[2]->text(),
                    'since' => (int) $cells[3]->text(),
                ],
                'i10_index' => [
                    'all'   => (int) $cells[4]->text(),
                    'since' => (int) $cells[5]->text(),
                ],
                'index_type' => 'Google Scholar',
                'account_type' => 'user',
                'gs_id' => $gsid
            ];
        } else if ($config_data['config_gs_type'] == 'journal') {
            $gs_data = $this->getGsJournalData($gsid);
            return $gs_data;
        }
    }

    public function getGsJournalData($gsid, $lang = 'en')
    {
        $nowYear = (int) date('Y');
        $years   = [$nowYear - 1, $nowYear - 2, $nowYear - 3];

        $h5year   = [];
        $h5index  = [];
        $h5median = [];

        foreach ($years as $year) {

            $url = "https://scholar.google.com/citations"
                . "?hl={$lang}&view_op=list_hcore&venue={$gsid}.{$year}";

            $dom = HtmlDomParser::file_get_html($url);

            if (!$dom) {
                continue;
            }

        
            /** @var \voku\helper\SimpleHtmlDom[] $gsdata1 */
            $gsdata1 = iterator_to_array($dom->find('.gsc_mp_anchor'));

            /** @var \voku\helper\SimpleHtmlDom[] $gsdata2 */
            $gsdata2 = iterator_to_array($dom->find('p'));

            /** @var \voku\helper\SimpleHtmlDom[] $gsdata3 */
            $gsdata3 = iterator_to_array($dom->find('span'));

           
            if (!isset($gsdata3[34], $gsdata3[35])) {
                continue;
            }

            
            $h5year[]   = $year;
            $h5index[]  = (int) trim($gsdata3[34]->text());
            $h5median[] = (int) trim($gsdata3[35]->text());
        }

        if (empty($h5year)) {
            return null;
        }

        return [
            'account_type'     => 'journal',
            'index_type'    => 'Google Scholar',
            'h5year'   => $h5year,
            'h5index'  => $h5index,
            'h5median' => $h5median,
        ];
    }

    public function getCopernicusIndexData($siteid)
    {
        $get_iciid = $this->con->query("SELECT web_ici FROM stat_webs WHERE web_siteid = ? LIMIT 1", $siteid);
        $iciid_data = $get_iciid->fetchArray();
        $iciId = $iciid_data['web_ici'];

        $url = "https://journals.indexcopernicus.com/api/journalRating/getRates/{$iciId}/ICV";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; JournalBot/1.0)',
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            
            return null;
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        

        if ($status !== 200) {
            return null;
        }

        $decoded = json_decode($response, true);

        if (!is_array($decoded) || empty($decoded)) {
            return null;
        }

        
        $years  = [];
        $values = [];

        foreach ($decoded as $row) {
            if (isset($row['year'], $row['valueNum'])) {
                $years[]  = (int) $row['year'];
                $values[] = (float) $row['valueNum'];
            }
        }

        return [
            'index_type' => 'Index Copernicus',
            'valid'      => true,
            'icv'        => [
                'years'  => $years,
                'values' => $values,
            ],
            'latest' => [
                'year'  => end($years),
                'value' => end($values),
            ],
            'ici_id' => $iciId
        ];
    }

    public function checkSiteDbFile($siteId)
    {
        $check_siteId = $this->con->query("SELECT web_siteid FROM stat_webs WHERE web_siteid = ? LIMIT 1", $siteId);
        $check_result = $check_siteId->numRows();
        if ($check_result > 0) {
            $db_file = "../public/db/livevisitor$siteId.db";
            if (file_exists($db_file)) {
                return true;
            } else {
                touch($db_file);
                return true;
            }
        } else {
            return false;
        }
    }

    public function getIp()
    {
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        } else {
            $ip = "0";
        }
        return $ip;
    }

    public function countmyEach(&$arr)
    {
        $key = key($arr);
        $result = ($key == null) ? false : [$key, current($arr), 'key' => $key, 'value' => current($arr)];
        next($arr);
        return $result;
    }

    public function countOnlineVisitor($dbfile)
    {
        $expire = 300;
        $cur_ip = $this->getIp();
        $cur_time = time();
        $dbarraynew = array();

        $dbarray = unserialize(file_get_contents($dbfile));

        if (is_array($dbarray)) {
            while (list($user_ip, $user_time) = $this->countmyEach($dbarray)) {
                if (($user_ip != $cur_ip) && (($user_time + $expire) > $cur_time)) {
                    $dbary_new[$user_ip] = $user_time;
                }
            }
        }

        $dbarraynew[$cur_ip] = $cur_time;
        $fp = fopen($dbfile, 'w');
        fputs($fp, serialize($dbarraynew));
        fclose($fp);
        $out = sprintf("%03d", count($dbarraynew));
        return $out;
    }
}
