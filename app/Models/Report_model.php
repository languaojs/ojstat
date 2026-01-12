<?php

namespace App\models;

use System\Database;
use voku\helper\HtmlDomParser;
use App\Libraries\AcademicIndexValidator as Validator;
use DateTime;
use InvalidArgumentException;


class Report_model
{

    private $con;
    private $validator;
    public function __construct()
    {
        $this->con = new Database();
        $this->validator = new Validator;
    }

    public function getExcludedPages()
    {
        return ['%login%', '%admin%', '%register%', '%setup%', '%submission%', '%api%', '%wizard%', '%about the journal%', '%archives%', '%contact%', '%Vol%No%', '%issues%', '%announcements%'];
    }

    public function getBots()
    {
        return ['%bot%', '%spider%', '%crawler%', '%slurp%', '%gpt%', '%headless%', '%python%', '%curl%', '%wget%'];
    }

    public function getAllJournals() {
        $get_journals = $this->con->query("SELECT * FROM stat_webs");
        $journals = $get_journals->fetchAll();
        return $journals;
    }

    public function getYearlyVisitorData($siteid)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteid];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $mainQuery = "SELECT YEAR(pv_date) AS labels, COUNT(DISTINCT pv_ipkey) AS unique_visitors, COUNT(pv_ipkey) AS total_visits, CAST(SUM(ip_visits > 1) AS UNSIGNED) AS returning_visitors FROM (SELECT pv_date, pv_ipkey, COUNT(*) AS ip_visits FROM stat_pageviews WHERE $baseWhere GROUP BY YEAR(pv_date), pv_ipkey) t GROUP BY YEAR(pv_date) ORDER BY labels ASC";

        $mainQuery2 = "SELECT year_num AS labels, COUNT(*) AS unique_visitors, SUM(ip_visits) AS total_visits, CAST(SUM(ip_visits > 1) AS UNSIGNED) AS returning_visitors FROM (SELECT YEAR(pv_date) AS year_num, pv_ipkey, COUNT(*) AS ip_visits FROM stat_pageviews WHERE $baseWhere GROUP BY YEAR(pv_date), pv_ipkey) t GROUP BY year_num ORDER BY labels ASC; ";
        $getData = $this->con->query($mainQuery2, ...$baseParams);
        $results = $getData->fetchAll();
        $final = [
            'labels' => array_column($results, 'labels'),
            'unique_visitors' => array_column($results, 'unique_visitors'),
            'returning_visitors' => array_column($results, 'returning_visitors'),
            'total_visits' => array_column($results, 'total_visits')
        ];
        return $final;
    }

    public function getMonthlyVisitorData($siteid)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots  = $this->getBots();

        $year = date('Y');

        $baseWhere  = "pv_siteid = ?";
        $baseParams = [$siteid];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ?";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ?";
            $baseParams[] = $bot;
        }

        $baseWhere .= " AND YEAR(pv_date) = ?";
        $baseParams[] = $year;

        $mainQuery = "SELECT month_num AS labels, CAST(COUNT(*) AS UNSIGNED) AS unique_visitors, CAST(SUM(ip_visits) AS UNSIGNED) AS total_visits, CAST(SUM(ip_visits > 1) AS UNSIGNED) AS returning_visitors FROM (SELECT YEAR(pv_date)  AS year_num, MONTH(pv_date) AS month_num, pv_ipkey, COUNT(*) AS ip_visits FROM stat_pageviews WHERE $baseWhere GROUP BY YEAR(pv_date), MONTH(pv_date), pv_ipkey) t GROUP BY month_num ORDER BY month_num ASC;";

        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();

        foreach ($results as &$res) {
            $dateObj = DateTime::createFromFormat('!m', $res['labels']);
            $res['labels'] = $dateObj->format('M');
            $res['unique_visitors']    = (int) $res['unique_visitors'];
            $res['returning_visitors'] = (int) $res['returning_visitors'];
            $res['total_visits']       = (int) $res['total_visits'];
        }

        return [
            'labels'             => array_column($results, 'labels'),
            'unique_visitors'    => array_column($results, 'unique_visitors'),
            'returning_visitors' => array_column($results, 'returning_visitors'),
            'total_visits'       => array_column($results, 'total_visits')
        ];
    }

    public function getDailyVisitorData($siteid)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots  = $this->getBots();

        $year  = date('Y');
        $month = date('m');

        $baseWhere  = "pv_siteid = ?";
        $baseParams = [$siteid];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ?";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ?";
            $baseParams[] = $bot;
        }

        $baseWhere .= " AND YEAR(pv_date) = ?";
        $baseParams[] = $year;

        $baseWhere .= " AND MONTH(pv_date) = ?";
        $baseParams[] = $month;

        $mainQuery = "SELECT DAY(pv_date) AS labels, CAST(COUNT(*) AS UNSIGNED) AS unique_visitors, CAST(SUM(ip_visits) AS UNSIGNED) AS total_visits, CAST(SUM(ip_visits > 1) AS UNSIGNED) AS returning_visitors FROM (SELECT pv_date,pv_ipkey, COUNT(*) AS ip_visits FROM stat_pageviews WHERE $baseWhere GROUP BY DATE(pv_date), pv_ipkey) t GROUP BY DAY(pv_date) ORDER BY labels ASC;";

        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();
        foreach ($results as &$res) {
            $res['labels']             = (int) $res['labels'];
            $res['unique_visitors']    = (int) $res['unique_visitors'];
            $res['total_visits']       = (int) $res['total_visits'];
            $res['returning_visitors'] = (int) $res['returning_visitors'];
        }

        return [
            'labels'             => array_column($results, 'labels'),
            'unique_visitors'    => array_column($results, 'unique_visitors'),
            'returning_visitors' => array_column($results, 'returning_visitors'),
            'total_visits'       => array_column($results, 'total_visits')
        ];
    }


    public function getJournalInfo($siteid)
    {
        $get_journal = $this->con->query("SELECT * FROM stat_webs WHERE web_siteid = ? LIMIT 1", $siteid);
        $num_gj = $get_journal->numRows();
        if ($num_gj == 0) {
            go_to('/report', 'error', '', 'The journal has not been registered');
        } else {
            $journal_info = $get_journal->fetchArray();
            $get_manager = $this->con->query("SELECT roleid, user_fullname, user_img_url, user_email, user_link, user_desc FROM stat_users WHERE roleid = ? LIMIT 1", $journal_info['roleid']);
            $manager = $get_manager->fetchArray();
            $journal = array_merge($journal_info, $manager);
            return $journal;
        }
    }

    public function countUniqueCountries($siteid)
    {
        $get_unique_countries = $this->con->query("SELECT DISTINCT pv_country FROM stat_pageviews WHERE pv_siteid = ?", $siteid);
        $count_uc = $get_unique_countries->numRows();
        return $count_uc;
    }

    public function getFirstDate($siteid)
    {
        $get_first_date = $this->con->query("SELECT DATE(pv_date)AS firstDate FROM stat_pageviews WHERE pv_siteid = ? ORDER BY pv_date ASC LIMIT 1", $siteid);
        $first_date = $get_first_date->fetchArray();
        return date('F d, Y', strtotime($first_date['firstDate']));
    }

    public function getLastDate($siteid)
    {
        $get_last_date = $this->con->query("SELECT DATE(pv_date)AS firstDate FROM stat_pageviews WHERE pv_siteid = ? ORDER BY pv_date DESC LIMIT 1", $siteid);
        $last_date = $get_last_date->fetchArray();
        return date('F d, Y', strtotime($last_date['firstDate']));
    }

    public function getTopCountries($siteid)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteid];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $mainQuery = "SELECT pv_country, COUNT(*)AS total FROM stat_pageviews WHERE $baseWhere GROUP BY pv_country ORDER BY total DESC LIMIT 1";
        $getData = $this->con->query($mainQuery, ...$baseParams);
        $results = $getData->fetchAll();
        return $results;
    }

    public function fetchGsYearlyCitations($siteid)
    {
        $gs_data = [];
        $gs_data['index_type'] = 'Google Scholar';
        $gs_data['timeframe'] = 'Years';
        $get_gs_id = $this->con->query("SELECT web_gscholarid FROM stat_webs WHERE web_siteid = ? LIMIT 1", $siteid);
        $count = $get_gs_id->numRows();

        if ($count == 0) {
            $gs_data['error'] = 'true';
            $gs_data['message'] = 'The journal has not been registered';
        } else {
            $gs_id_data = $get_gs_id->fetchArray();
            $gs_id = $gs_id_data['web_gscholarid'];
            $isValid = $this->validator->isValidGoogleScholarId($gs_id);
            if ($isValid == false) {
                $gs_data['error'] = 'true';
                $gs_data['message'] = 'Google Scholar ID is not valid';
                $gs_data['years'] = 0;
                $gs_data['citations'] = 0;
            } else {
                $gs_data['error'] = 'false';
                $gs_data['message'] = 'Google Scholar ID is valid';
                $gs_id = $gs_id_data['web_gscholarid'];
                $url = "https://scholar.google.com/citations?user=" . urlencode($gs_id) . "&hl=en";
                $dom = HtmlDomParser::file_get_html($url);

                if (!$dom) {
                    return null;
                }

                /** @var \voku\helper\SimpleHtmlDom[] $yearNodes */
                $yearNodes = iterator_to_array(
                    $dom->find('#gsc_rsb_cit .gsc_g_t')
                );

                /** @var \voku\helper\SimpleHtmlDom[] $valueNodes */
                $valueNodes = iterator_to_array(
                    $dom->find('#gsc_rsb_cit .gsc_g_a')
                );

                if (count($yearNodes) !== count($valueNodes) || count($yearNodes) === 0) {
                    return null;
                }

                $years = [];
                $citations = [];

                foreach ($yearNodes as $i => $yearNode) {
                    $year = (int) trim($yearNode->text());
                    $count = (int) str_replace(',', '', $valueNodes[$i]->text());

                    $years[] = $year;
                    $citations[] = $count;
                }
                $gs_data['years'] = $years;
                $gs_data['citations'] = $citations;
            }
        }
        return $gs_data;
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

    public function getScimagoData($siteid)
    {

        $stmt = $this->con->query(
            "SELECT web_scimago FROM stat_webs WHERE web_siteid = ? LIMIT 1",
            $siteid
        );

        $row = $stmt->fetchArray();
        if (!$row || empty($row['web_scimago'])) {
            return null;
        }

        $scimagoid = $row['web_scimago'];
        $url = "https://www.scimagojr.com/journalsearch.php?q={$scimagoid}&tip=sid&clean=0";

        $htmlString = $this->fetchHtmlWithCurl($url);

        if (!$htmlString) {
            return null;
        }

        $dom = HtmlDomParser::str_get_html($htmlString['html']);
        if (!$dom) {
            return null;
        }


        $box = $dom->findOne('div.hindexnumber.hindex-white');
        $img = $dom->findOne('img.imgwidget');

        if ($box) {
            $data['sjr'] = $box->findOne('span.hsjr')?->text();
        }
        if ($img) {
            $data['img'] = $img->getAttribute('src');
        }
        return $data;
    }

    public function fetchHtmlWithCurl(string $url)
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            CURLOPT_VERBOSE        => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_REFERER => $url
        ]);

        $html = curl_exec($ch);

        if ($html === false) {
            return null;
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $res = [
            'status' => $status,
            'html'   => $html
        ];

        return $res;
    }

    public function getCountryFlagsCount($siteid)
    {

        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $baseWhere = "pv_siteid = ?";
        $baseParams = [$siteid];

        foreach ($excludePages as $page) {
            $baseWhere .= " AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $baseWhere .= " AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $sqlBreakdown = "SELECT pv_countrycode, pv_country,
                            COUNT(DISTINCT pv_ipkey) as total_unique,
                            SUM(is_returning) as returning_count
                     FROM (
                        SELECT pv_countrycode, pv_ipkey, pv_country,
                               CASE WHEN COUNT(*) > 1 THEN 1 ELSE 0 END as is_returning
                        FROM stat_pageviews
                        WHERE $baseWhere
                        GROUP BY pv_countrycode, pv_ipkey
                     ) as subquery
                     GROUP BY pv_countrycode 
                     ORDER BY total_unique DESC";

        $resBreakdown = $this->con->query($sqlBreakdown, ...$baseParams);
        $breakdownRows = $resBreakdown->fetchAll();

        $countryStats = [];
        foreach ($breakdownRows as $row) {
            $total = (int)$row['total_unique'];
            $returning = (int)$row['returning_count'];
            $code = !empty($row['pv_countrycode']) ? $row['pv_countrycode'] : '??';
            $country = !empty($row['pv_country']) ? $row['pv_country'] : 'Unknown';

            $countryStats[$code] = [
                'country' => $country,
                'new' => $total - $returning,
                'returning' => $returning,
                'total' => $total
            ];
        }
        return $countryStats;
    }

    public function getDomainsData($siteid)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots  = $this->getBots();

        $whereSql = "pv_siteid = ?";
        $params   = [$siteid];

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ?";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ?";
            $params[] = $bot;
        }

        $sql = "
        SELECT
            pv_ref_dom,
            pv_ipkey,
            COUNT(*) AS visits
        FROM stat_pageviews
        WHERE $whereSql
        GROUP BY pv_ref_dom, pv_ipkey
    ";

        $stmt = $this->con->query($sql, ...$params);
        $rows = $stmt->fetchAll();

        
        $data = [];

        foreach ($rows as $row) {
            $normalized = $this->normalizeReferrer($row['pv_ref_dom']);
            $ipVisits   = (int)$row['visits'];

            if (!isset($data[$normalized])) {
                $data[$normalized] = [
                    'domain'             => $normalized,
                    'total_visitors'     => 0,
                    'returning_visitors' => 0
                ];
            }

            $data[$normalized]['total_visitors']++;

            if ($ipVisits > 1) {
                $data[$normalized]['returning_visitors']++;
            }
        }

        $result = [];

        foreach ($data as $row) {
            $new = $row['total_visitors'] - $row['returning_visitors'];

            $result[] = [
                'domain'             => $row['domain'],
                'total_visitors'     => $row['total_visitors'],
                'new_visitors'       => $new,
                'returning_visitors' => $row['returning_visitors']
            ];
        }

        usort($result, function ($a, $b) {
            return $b['total_visitors'] <=> $a['total_visitors'];
        });

        return $result;
    }

    public function normalizeReferrer($host)
    {
        $host = strtolower($host);

        $map = [
            'classroom.google' => 'Google Clasroom',
            'direct.access' => 'Direct Access',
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
            'jurnal.'          => 'Journals',
            'garuda.'          => 'Garuda Kemdikbud',
            'arjuna.'          => 'Arjuna Kemdikbud',
            'sinta.'           => 'Sinta Database',
            'lldikti'          => 'L2DIKTI',
            'kemdikbud'        => 'Kemdikbud',
            'ristek'           => 'Kemdikbud Ristek',
            '.ilibs'           => 'ILiBS',
            'doaj.'            => 'DOAJ',
            'crossref.'        => 'Crossref',
            'dimensions.'      => 'Dimensions',
            'scopus.'          => 'Scopus',
            'wos.'             => 'Web of Science',
            'canva.'           => 'Canva',
            'plagia'           => 'Plagiarism Checker',
            'turnitin.'        => 'Turnitin',
            '.panda' => 'BOT or SPAM',
            'cljtscd' => 'BOT or SPAM',
            'officeapps.live.com' => 'Online MS Word',
            'sister' => 'Kemdikbud Ristek',
        ];


        foreach ($map as $needle => $label) {
            if (str_contains($host, $needle)) {
                return $label;
            }
        }
        return 'Unknown to OJStat';
    }

    public function getAllDomains($siteid)
    {
        $get_domains = $this->con->query("SELECT pv_ref_dom FROM stat_pageviews WHERE pv_siteid = ? GROUP BY pv_ref_dom", $siteid);
        $get_domains_data = $get_domains->fetchAll();
        return $get_domains_data;
    }

    public function getVisitorSystemData($siteid, $field)
    {
        $allowed = ['pv_browser', 'pv_os', 'pv_device', 'pv_pagetitle'];
        if (!in_array($field, $allowed, true)) {
            throw new InvalidArgumentException('Invalid field');
        }

        $excludePages = $this->getExcludedPages();
        $excludeBots  = $this->getBots();

        $whereSql = "pv_siteid = ?";
        $params   = [$siteid];

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ?";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ?";
            $params[] = $bot;
        }

        $sql = "
        SELECT
            {$field} AS label,
            pv_ipkey,
            COUNT(*) AS visits
        FROM stat_pageviews
        WHERE $whereSql
        GROUP BY {$field}, pv_ipkey
    ";

        $stmt = $this->con->query($sql, ...$params);
        $rows = $stmt->fetchAll();

        $data = [];

        foreach ($rows as $row) {
            $label    = $row['label'] ?: 'Unknown';
            $visits   = (int)$row['visits'];

            if (!isset($data[$label])) {
                $data[$label] = [
                    'label'              => $label,
                    'total_visitors'     => 0,
                    'returning_visitors' => 0
                ];
            }

            $data[$label]['total_visitors']++;

            if ($visits > 1) {
                $data[$label]['returning_visitors']++;
            }
        }

        $result = [];

        foreach ($data as $row) {
            $new = $row['total_visitors'] - $row['returning_visitors'];

            $result[] = [
                'label'              => $row['label'],
                'total_visitors'     => $row['total_visitors'],
                'new_visitors'       => $new,
                'returning_visitors' => $row['returning_visitors']
            ];
        }

        usort($result, fn($a, $b) => $b['total_visitors'] <=> $a['total_visitors']);

        return $result;
    }
}
