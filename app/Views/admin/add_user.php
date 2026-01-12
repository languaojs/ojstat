<?php

use System\Libraries\Flasher;
use System\Libraries\FormSecurity;

$security = new FormSecurity();
$security->getInstance();
$token = $security->setTokenField();

Flasher::flash();

?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Add User</h3>
                    <p class="small text-muted"><em>This page allows you to add a new user.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add User</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <form action="<?= base_url() . '/admin/save_user' ?>" method="post" enctype="multipart/form-data">
                        <fieldset>
                            <legend>User Information</legend>
                            <div class="mb-3">
                                <label for="user_fullname" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="user_fullname" name="user_fullname" required>
                            </div>
                            <div class="mb-3">
                                <label for="user_email" class="form-label">Email</label>
                                <input type="email" name="user_email" id="user_email" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="user_link" class="form-label">Link</label>
                                <input type="text" name="user_link" id="user_link" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="user_desc" class="form-label">Description</label>
                                <textarea name="user_desc" id="user_desc" class="form-control"></textarea>
                            </div>
                        </fieldset>
                </div>
                <div class="col-sm-6">
                    <?= $token ?>
                    <fieldset>
                            <legend>Account Information</legend>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="userpass" class="form-label">Password</label>
                                <input type="password" class="form-control" id="userpass" name="userpass" required>
                            </div>
                            <div class="mb-3">
                                <label for="roleid" class="form-label">Role ID</label>
                                <input type="number" name="roleid" id="roleid" class="form-control" required>
                                <span class="small text-muted">Existing IDs: <?= $data['ids'] ?></span>
                            </div>
                        </fieldset>
                    <fieldset>
                        <legend>Profile Photo</legend>
                        <div class="mb-3">
                            <input type="file" class="form-control" id="user_img" name="user_img" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text">Allowed file types: jpg, jpeg, png, pdf. Max size: 2MB.</div>
                        </div>
                    </fieldset>
                    <div class="mb-3 d-flex justify-content-between">
                        <div>
                            <input type="checkbox" name="agree" id="agreeToAdd" required>
                            <label for="agreeToAdd">I agree to add this user.</label>
                        </div>
                        <button type="submit" name="add_user" class="btn btn-primary btn-sm">Add User</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#userLinks').addClass('menu-open');
        $('#addUserPgUrl').addClass('active');
    });
</script>