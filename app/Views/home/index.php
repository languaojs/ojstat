<?php 
use System\Libraries\FormSecurity;
use System\Libraries\Flasher;
$security = new FormSecurity();
$security->getInstance();
$csrf_token = $security->setTokenField();
Flasher::flash();
?>
<main>
    <div class="container">
        <div class="row mt-5 bg-light shadow rounded">
            <div class="col-sm-auto col-md-6 col-lg-6 col-xl-6 col-xxl-6 d-flex justify-content-center align-items-center p-0">
                <img src="<?= get_media('/pictures/see-stat-5.jpg') ?>" class="w-100 h-100" alt="" style="object-fit: cover;">
            </div>
            <div class=" col-sm-auto col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-5 bg-light-alt">
                <div class="mb-4 w-75 m-auto">
                    <h2 class="fw-bold">Sign in</h2>
                    <p class="text-muted">Welcome back to OJStat! Please enter your details. In the next version, login will use email.</p>
                    <form method="post" action="<?= base_url() ?>/account/login">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingInput" name="username" required>
                            <label for="floatingInput">Username</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="floatingPassword" name="userpass" required>
                            <label for="floatingPassword">Password</label>
                        </div>
                        <div class="d-grid">
                            <?= $csrf_token ?>
                            <button class="btn btn-dark btn-lg" name="login" type="submit">Sign in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
