<?php

use Config\Config;

if (basename($_SERVER['PHP_SELF']) == 'admin-menu.php') {
    exit("Direct access to this file is not allowed.");
}

if($pdata['user']['user_img'] =='') {
    $pdata['user']['user_img'] = get_media('/avatar.png');
} else {
    $pdata['user']['user_img'] = get_media($pdata['user']['user_img']);
}

?>

<nav class="app-header navbar navbar-expand bg-body">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="javascript:void(0)" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>
        <!--end::Start Navbar Links-->
        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img
                        src="<?= $pdata['user']['user_img'] ?>"
                        class="user-image rounded-circle shadow"
                        alt="User Image" />
                    <span class="d-none d-md-inline"><?= $pdata['user']['user_fullname'] ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!--begin::User Image-->
                    <li class="user-header text-bg-primary">
                        <img
                            src="<?= $pdata['user']['user_img'] ?>"
                            class="rounded-circle shadow"
                            alt="User Image" />
                        <p>
                            <?= $pdata['user']['user_fullname'] ?>
                            <small><?= $pdata['user']['user_desc'] ?></small>
                        </p>
                    </li>
                    <!--end::User Image-->
                    <!--begin::Menu Footer-->
                    <li class="user-footer">
                        <a href="<?= base_url() ?>/admin/profile" class="btn btn-default btn-flat">Profile</a>
                        <a href="javascript:void(0);" class="btn btn-default btn-flat float-end" id="logoutBtn">Sign out</a>
                    </li>
                    <!--end::Menu Footer-->
                </ul>
            </li>
            <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
    </div>
    <!--end::Container-->
</nav>
<!--end::Header-->