<?php

use System\Libraries\Flasher;

if ($data['user']['user_img'] == '') {
    $data['user']['user_img'] = get_media('avatars/avatar.png');
} else {
    $data['user']['user_img'] = get_media($data['user']['user_img']);
}

Flasher::flash();
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Profile</h3>
                    <p class="small text-muted"><em>Your biodata and photo will appear in the journal statistic report.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-8">
                <fieldset>
                    <legend>Biodata</legend>
                    <div class="d-flex justify-content-end mb-2">
                        <div class="small">
                            <input type="checkbox" id="enableEdit" class="form-check-input me-2">
                            <label for="enableEdit" class="form-check-label">Enable Edit Mode</label>
                        </div>
                    </div>
                    <form action="<?= base_url() ?>/user/edit_profile" method="post">
                        <table class="table">
                            <tr>
                                <td>Name</td>
                                <td>:</td>
                                <td>
                                    <span class="show-field"><?= $data['user']['user_fullname'] ?></span>
                                    <input type="text" name="user_fullname" id="user_fullname" value="<?= $data['user']['user_fullname'] ?>" class="form-control edit-field" style="display: none;">
                                </td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td>
                                    <span class="show-field"><?= $data['user']['user_email'] ?></span>
                                    <input type="email" name="user_email" id="user_email" value="<?= $data['user']['user_email'] ?>" class="form-control edit-field" style="display: none;" readon>
                                </td>
                            </tr>
                            <tr>
                                <td>Desc</td>
                                <td>:</td>
                                <td>
                                    <span class="show-field"><?= $data['user']['user_desc'] ?></span>
                                    <textarea name="user_desc" id="user_desc" class="form-control edit-field" style="display: none;"><?= $data['user']['user_desc'] ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Link</td>
                                <td>:</td>
                                <td>
                                    <span class="show-field"><?= $data['user']['user_link'] ?></span>
                                    <input type="text" name="user_link" id="user_link" class="form-control edit-field" style="display: none;" value="<?= $data['user']['user_link'] ?>">
                                </td>
                            </tr>
                        </table>
                        <div class="mt-2 text-end">
                            <button class="btn btn-dark btn-sm" name="edit_profile" id="editProfile" type="submit" disabled>Edit Profile</button>
                        </div>
                    </form>
                </fieldset>
                <fieldset>
                    <legend>Login Credentials</legend>
                    <form action="<?= base_url() ?>/user/change_password" method="post">
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="currentPassword" name="current_password" required>
                            <label for="currentPassword">Current Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="newPassword" name="new_password" required>
                            <label for="newPassword">New Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="confirmNewPassword" name="confirm_new_password" required>
                            <label for="confirmNewPassword">Confirm New Password</label>
                        </div>
                        <div class="form-check mb-3 small">
                            <input type="checkbox" class="form-check-input" id="showPasswordToggle">
                            <label class="form-check-label" for="showPasswordToggle">Show Passwords</label>
                        </div>
                        <div class="form-check mb-3 small">
                            <input type="checkbox" class="form-check-input" id="agreeChange" required>
                            <label class="form-check-label" for="agreeChange">I understand that I will need to log in again after changing my password.</label>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-dark btn-sm" name="change_password" type="submit" disabled>Change Password</button>
                        </div>
                    </form>
                </fieldset>
            </div>
            <div class="col-sm-4 d-flex justify-content-center align-items-start">
                <fieldset>
                    <legend>Profile Photo</legend>
                    <div class="card">
                        <img src="<?= $data['user']['user_img'] ?>" alt="Profile Photo" class="card-img-top" style="max-height: 400px;">
                        <div class="card-body">
                            <p class="card-text small">New uploaded photo will be seen in next login.</p>
                            <form action="<?= base_url() ?>/user/upload_photo" method="post" enctype="multipart/form-data">
                                <div class="mt-3">
                                    <input type="file" name="profile_photo" id="profilePhoto" class="form-control">
                                </div>
                                <div class="d-grid mt-3">
                                    <button type="submit" class="btn btn-dark btn-sm">Upload Photo</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#profilePgUrl').addClass('active');
        $('#enableEdit').change(function() {
            if ($(this).is(':checked')) {
                $('.edit-field').show();
                $('.show-field').hide();
                $('#editProfile').prop('disabled', false);
            } else {
                $('.edit-field').hide();
                $('.show-field').show();
                $('#editProfile').prop('disabled', true);
            }
        });

        $('#showPasswordToggle').change(function() {
            togglePasswordVisibility();
        });

        $('#agreeChange').change(function() {
            if ($(this).is(':checked')) {
                $('button[name="change_password"]').prop('disabled', false);
            } else {
                $('button[name="change_password"]').prop('disabled', true);
            }
        });

        function togglePasswordVisibility() {
            const currentPassword = $('#currentPassword');
            const newPassword = $('#newPassword');
            const confirmNewPassword = $('#confirmNewPassword');
            const type = currentPassword.attr('type') === 'password' ? 'text' : 'password';
            currentPassword.attr('type', type);
            newPassword.attr('type', type);
            confirmNewPassword.attr('type', type);
        }
    })
</script>