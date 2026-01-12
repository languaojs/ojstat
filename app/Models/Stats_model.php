<?php

namespace App\Models;

if (basename($_SERVER['PHP_SELF']) == 'Stats_model.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Database;

class Stats_model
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

    public function getVisitorsByCountries()
    {
        $excludedPages = $this->getExcludedPages();
        $exludeBots = $this->getBots();
        $onepage = '%login%';

        $baseSql = "SELECT pv_country, COUNT(DISTINCT pv_ipkey) AS total FROM stat_pageviews ";
        $baseWhere = "WHERE pv_pagetitle NOT LIKE ? ";
        $baseParams = [$onepage];

        foreach($excludedPages as $page){
            $baseWhere .= "AND pv_pagetitle NOT LIKE ? ";
            $baseParams[] = $page;
        }

        foreach($exludeBots as $bot){
            $baseWhere .= "AND pv_browser NOT LIKE ? ";
            $baseParams[] = $bot;
        }

        $baseSql .= $baseWhere;

        $sql = $baseSql;
        $params = $baseParams;

        $sql .= " GROUP BY pv_country";

        $get_visitors = $this->con->query($sql, ...$params);
        $results = $get_visitors->fetchAll();

        $visitorData = array_column($results, 'total', 'pv_country');
        $googleArray = [
            ['Country', 'Visitors']
        ];

        foreach ($visitorData as $code => $count) {
            $googleArray[] = [(string)$code, (int)$count];
        }

        return json_encode($googleArray);
    }

    public function getVisitors()
    {
        $excludedPages = $this->getExcludedPages();
        $exludeBots = $this->getBots();
        $onepage = '%login%';

        $whereSql = "pv_pagetitle NOT LIKE ? ";
        $params = [$onepage];

        foreach($excludedPages as $page){
            $whereSql .= "AND pv_pagetitle NOT LIKE ? ";
            $params[] = $page;
        }

        foreach($exludeBots as $bot){
            $whereSql .= "AND pv_browser NOT LIKE ? ";
            $params[] = $bot;
        }

        $sqlTotal = "SELECT COUNT(pv_ipkey)AS total FROM stat_pageviews WHERE $whereSql";
        $resTotal = $this->con->query($sqlTotal, ...$params);
        $totalVisitsData = $resTotal->fetchArray();
        $totalVisits = (int)($totalVisitsData['total'] ?? 0);


        $sqlUnique = "SELECT COUNT(DISTINCT pv_ipkey) AS totalUnique FROM stat_pageviews WHERE $whereSql";
        $resUnique = $this->con->query($sqlUnique, ...$params);
        $uniqueData = $resUnique->fetchArray();
        $totalUnique = (int)($uniqueData['totalUnique'] ?? 0);

        $sqlReturning = "SELECT COUNT(*) AS totalReturning FROM (
                        SELECT pv_ipkey FROM stat_pageviews 
                        WHERE $whereSql 
                        GROUP BY pv_ipkey HAVING COUNT(*) > 1
                    ) AS subquery";
        $resReturning = $this->con->query($sqlReturning, ...$params);
        $returningData = $resReturning->fetchArray();
        $returningCount = (int)($returningData['totalReturning'] ?? 0);

        $returningPercent = 0;
        $newPercent = 0;

        if ($totalUnique > 0) {
            $returningPercent = ($returningCount / $totalUnique) * 100;
            $newPercent = 100 - $returningPercent;
        }

        return [
            'total_unique' => $totalUnique,
            'new_visitors_percent' => round($newPercent, 2) . '%',
            'returning_visitors_percent' => round($returningPercent, 2) . '%',
            'total_visits' => $totalVisits
        ];
    }

    public function getFilteredVisitorsByCountries($siteId, $startDate = null, $endDate = null)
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

        $dateWhere = $baseWhere;
        $dateParams = $baseParams;

        if ($startDate && !$endDate) $endDate = $startDate;
        if (!$startDate && $endDate) $startDate = $endDate;

        if ($startDate && $endDate) {
            $dateWhere .= " AND pv_date BETWEEN ? AND ? ";
            $dateParams[] = $startDate;
            $dateParams[] = $endDate;
        }

        $sqlMap = "SELECT pv_country, COUNT(DISTINCT pv_ipkey) AS total 
               FROM stat_pageviews 
               WHERE $dateWhere 
               GROUP BY pv_country";
        $resMap = $this->con->query($sqlMap, ...$dateParams);
        $mapRows = $resMap->fetchAll();

        $googleArray = [['Country', 'Visitors']];
        foreach ($mapRows as $row) {
            $googleArray[] = [!empty($row['pv_country']) ? (string)$row['pv_country'] : 'Unknown', (int)$row['total']];
        }

        $sqlBreakdown = "SELECT pv_countrycode, 
                            COUNT(DISTINCT pv_ipkey) as total_unique,
                            SUM(is_returning) as returning_count
                     FROM (
                        SELECT pv_countrycode, pv_ipkey,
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

            $countryStats[$code] = [
                'new' => $total - $returning,
                'returning' => $returning,
                'total' => $total
            ];
        }

        return [
            'mapData' => $googleArray,
            'countryStats' => $countryStats
        ];
    }


    public function getVisitors2($siteIds = [])
    {
        $excludePages = $this->getExcludedPages();

        $excludeBots = $this->getBots();

        $whereSql = "1=1";
        $params = [];


        if (!empty($siteIds)) {
            if (is_array($siteIds)) {
                $placeholders = implode(',', array_fill(0, count($siteIds), '?'));
                $whereSql .= " AND pv_siteid IN ($placeholders)";
                foreach ($siteIds as $id) {
                    $params[] = $id;
                }
            } else {
                $whereSql .= " AND pv_siteid = ?";
                $params[] = $siteIds;
            }
        }

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ?";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ?";
            $params[] = $bot;
        }

        $sqlTotal = "SELECT COUNT(pv_ipkey) AS total FROM stat_pageviews WHERE $whereSql";
        $resTotal = $this->con->query($sqlTotal, ...$params);
        $totalVisits = (int)($resTotal->fetchArray()['total'] ?? 0);

        $sqlUnique = "SELECT COUNT(DISTINCT pv_ipkey) AS totalUnique FROM stat_pageviews WHERE $whereSql";
        $resUnique = $this->con->query($sqlUnique, ...$params);
        $totalUnique = (int)($resUnique->fetchArray()['totalUnique'] ?? 0);

        $sqlReturning = "SELECT COUNT(*) AS totalReturning FROM (
                        SELECT pv_ipkey FROM stat_pageviews 
                        WHERE $whereSql 
                        GROUP BY pv_ipkey HAVING COUNT(*) > 1
                    ) AS subquery";
        $resReturning = $this->con->query($sqlReturning, ...$params);
        $returningCount = (int)($resReturning->fetchArray()['totalReturning'] ?? 0);

        $returningPercent = 0;
        $newPercent = 0;
        if ($totalUnique > 0) {
            $returningPercent = ($returningCount / $totalUnique) * 100;
            $newPercent = 100 - $returningPercent;
        }

        return [
            'total_unique' => $totalUnique,
            'new_visitors_percent' => round($newPercent, 2) . '%',
            'returning_visitors_percent' => round($returningPercent, 2) . '%',
            'total_visits' => $totalVisits
        ];
    }

    public function getMapDataBySites($siteIds = [])
    {
        $excludePages = $this->getExcludedPages();

        $excludeBots = $this->getBots();

        $whereSql = "1=1";
        $params = [];

        if (!empty($siteIds) && is_array($siteIds)) {
            $placeholders = implode(',', array_fill(0, count($siteIds), '?'));
            $whereSql .= " AND pv_siteid IN ($placeholders)";
            foreach ($siteIds as $id) {
                $params[] = $id;
            }
        }

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ?";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ?";
            $params[] = $bot;
        }

        $sql = "SELECT pv_country, COUNT(DISTINCT pv_ipkey) AS total 
            FROM stat_pageviews 
            WHERE $whereSql 
            GROUP BY pv_country";

        $result = $this->con->query($sql, ...$params);
        $rows = $result->fetchAll();

        $googleArray = [
            ['Country', 'Visitors']
        ];

        foreach ($rows as $row) {
            $countryName = !empty($row['pv_country']) ? (string)$row['pv_country'] : 'Unknown';
            $googleArray[] = [$countryName, (int)$row['total']];
        }

        return json_encode($googleArray);
    }

    public function getFilteredVisitors($siteId, $startDate = null, $endDate = null)
    {
        $excludePages = $this->getExcludedPages();

        $excludeBots = $this->getBots();

        $whereSql = "pv_siteid = ? ";
        $params = [$siteId];

        if ($startDate && !$endDate) $endDate = $startDate;
        if (!$startDate && $endDate) $startDate = $endDate;

        if ($startDate && $endDate) {
            $whereSql .= " AND pv_date BETWEEN ? AND ? ";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ? ";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ? ";
            $params[] = $bot;
        }

        $sqlUnique = "SELECT COUNT(DISTINCT pv_ipkey) AS total FROM stat_pageviews WHERE $whereSql";
        $resUnique = $this->con->query($sqlUnique, ...$params);
        $dataUnique = $resUnique->fetchArray();
        $uniqueCount = (int)($dataUnique['total'] ?? 0);

        $sqlReturning = "SELECT COUNT(*) AS total FROM (
                        SELECT pv_ipkey FROM stat_pageviews 
                        WHERE $whereSql 
                        GROUP BY pv_ipkey HAVING COUNT(*) > 1
                    ) AS subquery";
        $resReturning = $this->con->query($sqlReturning, ...$params);
        $dataReturning = $resReturning->fetchArray();
        $returningCount = (int)($dataReturning['total'] ?? 0);

        $returningPercent = 0;
        $newPercent = 0;
        if ($uniqueCount > 0) {
            $returningPercent = ($returningCount / $uniqueCount) * 100;
            $newPercent = 100 - $returningPercent;
        }

        return [
            'total_unique'      => $uniqueCount,
            'new_count'         => ($uniqueCount - $returningCount),
            'returning_count'   => $returningCount,
            'new_percent'       => round($newPercent, 2) . '%',
            'returning_percent' => round($returningPercent, 2) . '%'
        ];
    }

    public function getPageStatsBySites($siteIds = [], $startDate = null, $endDate = null)
    {
        $excludePages = $this->getExcludedPages();
        $excludeBots = $this->getBots();

        $whereSql = "1=1";
        $params = [];

        if (!empty($siteIds)) {
            if (is_array($siteIds)) {
                $placeholders = implode(',', array_fill(0, count($siteIds), '?'));
                $whereSql .= " AND pv_siteid IN ($placeholders)";
                foreach ($siteIds as $id) {
                    $params[] = $id;
                }
            } else {
                $whereSql .= " AND pv_siteid = ?";
                $params[] = $siteIds;
            }
        }

        if ($startDate && !$endDate) $endDate = $startDate;
        if (!$startDate && $endDate) $startDate = $endDate;

        if ($startDate && $endDate) {
            $whereSql .= " AND pv_date BETWEEN ? AND ? ";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        foreach ($excludePages as $page) {
            $whereSql .= " AND pv_pagetitle NOT LIKE ?";
            $params[] = $page;
        }

        foreach ($excludeBots as $bot) {
            $whereSql .= " AND pv_browser NOT LIKE ?";
            $params[] = $bot;
        }

        $sql = "SELECT 
                pv_pagetitle, 
                COUNT(pv_ipkey) AS total_visits,
                COUNT(DISTINCT pv_ipkey) AS total_unique,
                SUM(is_returning) AS returning_count
            FROM (
                SELECT 
                    pv_pagetitle, 
                    pv_ipkey,
                    CASE WHEN COUNT(*) > 1 THEN 1 ELSE 0 END as is_returning
                FROM stat_pageviews
                WHERE $whereSql
                GROUP BY pv_pagetitle, pv_ipkey
            ) AS subquery
            GROUP BY pv_pagetitle
            ORDER BY total_visits DESC";

        $result = $this->con->query($sql, ...$params);
        $rows = $result->fetchAll();

        $pageStats = [];
        foreach ($rows as $row) {
            $unique = (int)$row['total_unique'];
            $returning = (int)$row['returning_count'];
            $newCount = $unique - $returning;
            $retPercent = ($unique > 0) ? round(($returning / $unique) * 100, 2) : 0;
            $newPercent = ($unique > 0) ? round(100 - $retPercent, 2) : 0;

            $pageStats[] = [
                'title'             => $row['pv_pagetitle'],
                'total_visits'      => (int)$row['total_visits'],
                'total_unique'      => $unique,
                'new_count'         => $newCount,
                'returning_count'   => $returning,
                'new_percent'       => $newPercent . '%',
                'returning_percent' => $retPercent . '%'
            ];
        }

        return $pageStats;
    }
}
