<?php

use System\Libraries\Flasher;
use Config\Config;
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
                    <h3 class="mb-0">Add Journal</h3>
                    <p class="small text-muted"><em>This page allows you to add a new journal.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Journal</li>
                    </ol>
                </div>
            </div>
            <form action="<?= Config::getBaseUrl() . '/admin/add_a_journal' ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-sm-6">
                        <fieldset>
                            <legend>Journal Information</legend>
                            <div class="mb-3">
                                <label for="web_name" class="form-label">Title</label>
                                <input type="text" class="form-control" id="web_name" name="web_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_desc" class="form-label">Description</label>
                                <textarea name="web_desc" id="web_desc" class="form-control"></textarea>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_pissn" class="form-label">P-ISSN (if empty, put -)</label>
                                        <input type="text" class="form-control" id="web_pissn" name="web_pissn" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_eissn" class="form-label">E-ISSN (if empty, put -)</label>
                                        <input type="text" class="form-control" id="web_eissn" name="web_eissn" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="web_url" class="form-label">Journal URL</label>
                                <input type="text" name="web_url" id="web_url" class="form-control" required>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Journal Cover</legend>
                            <div class="mb-3">
                                <input type="file" name="web_img" id="web_img" required>
                                <p class="small text-muted"><em>JPG or PNG < 1 MB</em></p>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-sm-6">
                        <fieldset>
                            <legend>Journal Index</legend>
                            <p class="small text-muted"><em>Please provide IDs, <b>not URLs</b>.</em></p>
                            <div class="mb-3">
                                <label for="web_gscholarid" class="form-label">Google Scholar ID (if empty, put -)</label>
                                <input type="text" name="web_gscholarid" id="web_gscholarid" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_ici" class="form-label">Index Copernicus ID (if empty, put -)</label>
                                <input type="text" name="web_ici" id="web_ici" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_scimago" class="form-label">Scimago ID (if empty, put -)</label>
                                <input type="text" name="web_scimago" id="web_scimago" class="form-control" required>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Journal Manager</legend>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_siteid" class="form-label">ID Journal</label>
                                        <input type="text" name="web_siteid" id="web_siteid" class="form-control" required>
                                        <span class="small text-muted">Existing IDs: <?= $data['web_ids']; ?></span>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="roleid" class="form-label">Select Manager</label>
                                        <select name="roleid" id="roleid" class="form-select">
                                            <?php
                                            foreach ($data['users'] as $user) {
                                                echo "<option value='{$user['roleid']}'>{$user['user_fullname']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 d-flex justify-content-between">
                                <div>
                                    <input type="checkbox" name="agree" id="agreeToAdd" required>
                                    <label for="agreeToAdd">I agree to add this journal.</label>
                                </div>
                                <?= $token;?>
                                <button class="btn btn-dark btn-sm" id="add_journal" name="add_journal">Add Journal</button>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#journalLinks').addClass('menu-open');
        $('#addJournalPgUrl').addClass('active');

    })
</script>