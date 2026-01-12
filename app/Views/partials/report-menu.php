<?php

use Config\Config;

if (basename($_SERVER['PHP_SELF']) == 'report-menu.php') {
    exit("Direct access to this file is not allowed.");
}

?>
<nav class="navbar navbar-expand-lg bg-light shadow">
    <div class="container">
        <a class="navbar-brand text-dark fw-bold" href="<?= Config::getBaseUrl(); ?>/report">
            <img src="<?= logo() ?>" alt="" width="50%">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small">
                <?php
                if ($pdata['printable'] == true) {
                    echo "<li class='nav-item'><a class='nav-link' href='javascript:void(0);' onclick=\"Viper.aPrint('.printArea');\"><i class='bi bi-printer'></i></a></li>";
                }
                ?>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= Config::getBaseUrl() . '/report/summary/' . $pdata['siteid'] ?>" id="summaryPgUrl">Summary</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="metricsLinks">
                        Metrics
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php
                        $gs_link = base_url() . '/report/google_scholar/' . $pdata['siteid'];
                        $ici_link = base_url() . '/report/index_copernicus/' . $pdata['siteid'];
                        $scimago_link = base_url() . '/report/scimago/' . $pdata['siteid'];


                        if($pdata['config']['config_gs'] == 'show' && $pdata['gs_id'] == true) {
                            echo "<li><a class='dropdown-item' href='{$gs_link}' id='gsPageUrl'>Google Scholar</a></li>";
                        }

                        if($pdata['config']['config_ici'] == 'show' && $pdata['ici_id'] == true) {
                            echo "<li><a class='dropdown-item' href='{$ici_link}' id='iciPageUrl'>Index Copernicus</a></li>";
                        }

                        if($pdata['config']['config_scimago'] == 'show' && $pdata['scimago_id'] == true) {
                            echo "<li><a class='dropdown-item' href='{$scimago_link}' id='scimagoPageUrl'>Index Scimago</a></li>";
                        }
                        ?>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="statsLinks">
                        Statistics
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php
                        if($pdata['config']['config_vistat'] == 'show') {
                            $vistat_link = base_url() . '/report/visitors/' . $pdata['siteid'];
                            echo "<li><a class='dropdown-item' href='{$vistat_link}' id='visitPgUrl'>Visitors</a></li>";
                        }

                        if($pdata['config']['config_country'] == 'show') {
                            $countries_link = base_url() . '/report/countries/' . $pdata['siteid'];
                            echo "<li><a class='dropdown-item' href='{$countries_link}' id='countriesPgUrl'>Countries</a></li>";
                        }

                        if($pdata['config']['config_domain'] == 'show') {
                            $countries_link = base_url() . '/report/domains/' . $pdata['siteid'];
                            echo "<li><a class='dropdown-item' href='{$countries_link}' id='domainsPgUrl'>Domains</a></li>";
                        }

                        if($pdata['config']['config_system'] == 'show') {
                            $systems_link = base_url() . '/report/systems/' . $pdata['siteid'];
                            echo "<li><a class='dropdown-item' href='{$systems_link}' id='systemsPgUrl'>Systems</a></li>";
                        }

                        if($pdata['config']['config_pageview'] == 'show') {
                            $pageviews_link = base_url() . '/report/pageviews/' . $pdata['siteid'];
                            echo "<li><a class='dropdown-item' href='{$pageviews_link}' id='pageviewsPgUrl'>Pageviews</a></li>";
                        }
                        ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>