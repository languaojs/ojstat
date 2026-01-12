<?php

use System\Libraries\Flasher;
use Config\Config;
use System\Libraries\FormSecurity;
$security = new FormSecurity();
$security->getInstance();
$token = $security->setTokenField();
Flasher::flash();

if(is_internal_url($data['journal']['web_img'])){
    $journal_cover = get_media($data['journal']['web_img']);
    $img_info = 'internal';
} else {
    $journal_cover = $data['journal']['web_img'];
    $img_info = 'external';
}

?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Journal</h3>
                    <p class="small text-muted"><em>This page allows you to edit journal info.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin">Admin</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin/list_journals">List Journals</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Journal</li>
                    </ol>
                </div>
            </div>
            <form action="<?= Config::getBaseUrl() . '/admin/save_journal' ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-sm-6">
                        <fieldset>
                            <legend>Journal Information</legend>
                            <div class="mb-3">
                                <label for="web_name" class="form-label">Title</label>
                                <input type="text" class="form-control" id="web_name" name="web_name" value="<?= $data['journal']['web_name'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_desc" class="form-label">Description</label>
                                <textarea name="web_desc" id="web_desc" class="form-control"><?= $data['journal']['web_desc'] ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_pissn" class="form-label">P-ISSN (if empty, put -)</label>
                                        <input type="text" class="form-control" id="web_pissn" name="web_pissn" value="<?= $data['journal']['web_pissn'] ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_eissn" class="form-label">E-ISSN (if empty, put -)</label>
                                        <input type="text" class="form-control" id="web_eissn" name="web_eissn" value="<?= $data['journal']['web_eissn'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="web_url" class="form-label">Journal URL</label>
                                <input type="text" name="web_url" id="web_url" class="form-control" value="<?= $data['journal']['web_url'] ?>" required>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Journal Cover</legend>
                            <div class="card mb-3">
                                <div class="d-flex justify-content-center align-items-center">
                                    <img src="<?= $journal_cover ?>" alt="Journal Cover" class="card-img-top w-75" style="max-height: 400px;">
                                </div>
                                <div class="card-body">
                                    <p class="small text-muted"><em>You need to update the journal cover, although using the same image.</em></p>
                                    <input type="file" name="web_img" id="web_img" required>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-sm-6">
                        <fieldset>
                            <legend>Journal Index</legend>
                            <div class="mb-3">
                                <label for="web_gscholarid" class="form-label">Google Scholar ID (if empty, put -)</label>
                                <input type="text" name="web_gscholarid" id="web_gscholarid" class="form-control" value="<?= $data['journal']['web_gscholarid'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_ici" class="form-label">Index Copernicus ID (if empty, put -)</label>
                                <input type="text" name="web_ici" id="web_ici" class="form-control" value="<?= $data['journal']['web_ici'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_scimago" class="form-label">Scimago ID (if empty, put -)</label>
                                <input type="text" name="web_scimago" id="web_scimago" class="form-control" value="<?= $data['journal']['web_scimago'] ?>" required>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Journal Manager (currently <?= $data['journal']['user_fullname'] ?>)</legend>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="web_siteid" class="form-label">Journal ID (not changeable)</label>
                                        <input type="text" name="web_siteid" id="web_siteid" class="form-control" value="<?= $data['journal']['web_siteid'] ?>" required readonly>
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
                                    <label for="agreeToAdd">I agree to add edit journal.</label>
                                </div>
                                <?= $token;?>
                                <input type="hidden" name="web_id" value="<?= $data['journal']['web_id'] ?>" readonly>
                                <input type="hidden" name="img_info" value="<?= $img_info ?>">
                                <input type="hidden" name="old_web_img" value="<?= $data['journal']['web_img'] ?>" readonly>
                                <button class="btn btn-dark btn-sm" id="save_journal" name="save_journal">Save Journal</button>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
<script>
    $(document).ready(function(){
        $('#journalLinks').addClass('menu-open');
        $('#listJournalsPgUrl').addClass('active');
    })
</script>