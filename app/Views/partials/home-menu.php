<?php

use Config\Config;

if (basename($_SERVER['PHP_SELF']) == 'home-menu.php') {
    exit("Direct access to this file is not allowed.");
}

?>
<nav class="navbar navbar-expand-lg bg-light shadow">
    <div class="container">
        <a class="navbar-brand text-dark fw-bold" href="<?= Config::getBaseUrl(); ?>">
            <img src="<?= logo() ?>" alt="" width="50%">
        </a>
        <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button> -->
        <!-- <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small">
                <?php
                if ($pdata['printable'] == true) {
                    echo "<li class='nav-item'><a class='nav-link' href='javascript:void(0);' onclick=\"Viper.aPrint('.printArea');\"><i class='fa fa-print'></i></a></li>";
                }
                ?>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Link</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Dropdown
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-secondary p-2 rounded-2">
                        <li><a class="dropdown-item rounded-1" href="#">Action</a></li>
                        <li><a class="dropdown-item rounded-1" href="#">Another action</a></li>
                        <li><a class="dropdown-item rounded-1" href="#">Something else here</a></li>
                    </ul>
                </li>
            </ul>
        </div> -->
    </div>
</nav>