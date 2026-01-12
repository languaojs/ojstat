<?php

use System\Libraries\FormSecurity;
use System\Libraries\Flasher;

$security = new FormSecurity();
$security->getInstance();
$csrf = $security->setTokenField();
$web_id_field = "<input type='hidden' name='web_id' value='{$data['journal']['web_id']}' required readonly/>";
Flasher::flash();
if (!is_internal_url($data['journal']['web_img'])) {
    $cover_image = get_media('/covers/cover-default.png');
} else {
    $cover_image = get_media($data['journal']['web_img']);
}
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0"><?= $data['journal']['web_name'] ?></h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user/journals">Journals</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Journal</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-8 col-md-8 col-lg-8">
                    <form action="<?= base_url() . '/user/update_journal_info' ?>" method="post">
                        <fieldset>
                            <legend>Journal Info</legend>
                            <div class="mb-3">
                                <label for="web_name" class="form-label">Journal Title</label>
                                <input type="text" name="web_name" id="web_name" class="form-control" value="<?= $data['journal']['web_name'] ?>" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="web_pissn" class="form-label">P-ISSN</label>
                                    <input type="text" name="web_pissn" id="web_pissn" class="form-control" value="<?= $data['journal']['web_pissn'] ?>" required>
                                </div>
                                <div class="col-6">
                                    <label for="web_eissn" class="form-label">E-ISSN</label>
                                    <input type="text" name="web_eissn" id="web_eissn" class="form-control" value="<?= $data['journal']['web_eissn'] ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="web_desc" class="form-label">Journal Description</label>
                                <textarea name="web_desc" id="web_desc" class="form-control"><?= $data['journal']['web_desc'] ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="web_url" class="form-label">Journal URL</label>
                                <input type="text" name="web_url" id="web_url" class="form-control" value="<?= $data['journal']['web_url'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <?= $csrf ?>
                                <?= $web_id_field ?>
                                <button type="submit" class="btn btn-dark btn-sm" id="updateJournalInfo" name="update_journal_info">Update Journal Info</button>
                            </div>
                        </fieldset>
                    </form>
                    <form action="<?= base_url() . '/user/update_journal_index_ids' ?>" method="post">
                        <fieldset>
                            <legend>Journal Index IDs</legend>
                            <p class="small text-muted"><em>Please provide the IDs, <b>Not the URLs</b>.</em></p>
                            <div class="mb-3">
                                <label for="web_gscholarid" class="form-label">Google Scholar ID</label>
                                <input type="text" name="web_gscholarid" id="web_gscholarid" class="form-control" value="<?= $data['journal']['web_gscholarid'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_ici" class="form-label">Index Copernicus ID</label>
                                <input type="text" name="web_ici" id="web_ici" class="form-control" value="<?= $data['journal']['web_ici'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="web_scimago" class="form-label">Scimago ID</label>
                                <input type="text" name="web_scimago" id="web_scimago" class="form-control" value="<?= $data['journal']['web_scimago'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <?= $csrf ?>
                                <?= $web_id_field ?>
                                <button type="submit" class="btn btn-dark btn-sm" id="updateJournalIndexIds" name="update_journal_index_ids">Update Journal Index IDs</button>
                            </div>
                        </fieldset>
                    </form>
                    <form action="<?= base_url() . '/user/update_journal_config' ?>" method="post">
                        <fieldset>
                            <legend>Journal Configuration</legend>
                            <p class="small text-muted"><em>Please configure your journal report. Text in blue shows the current configuration.</em></p>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="config_gs_type">Google Scholar Account Type <span class="text-primary-d">(<?= ucfirst($data['config']['config_gs_type']); ?>)</span></label>
                                        <select name="config_gs_type" id="config_gs_type" class="form-control">
                                            <option value="user">User</option>
                                            <option value="journal">Journal</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_gs">Show Google Scholar? <span class="text-primary-d">(<?= ucfirst($data['config']['config_gs']); ?>)</span></label>
                                        <select name="config_gs" id="config_gs" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_ici">Show Index Copernicus? <span class="text-primary-d">(<?= ucfirst($data['config']['config_ici']); ?>)</span></label>
                                        <select name="config_ici" id="config_ici" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_scimago">Show Scimago? <span class="text-primary-d">(<?= ucfirst($data['config']['config_scimago']); ?>)</span></label>
                                        <select name="config_scimago" id="config_scimago" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_vistat">Show Visit Statistics? <span class="text-primary-d">(<?= ucfirst($data['config']['config_vistat']); ?>)</span></label>
                                        <select name="config_vistat" id="config_vistat" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="config_uniquevis">Show Unique Visit Statistics? <span class="text-primary-d">(<?= ucfirst($data['config']['config_uniquevis']); ?>)</span></label>
                                        <select name="config_uniquevis" id="config_uniquevis" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_country">Show Visitor Countries? <span class="text-primary-d">(<?= ucfirst($data['config']['config_country']); ?>)</span></label>
                                        <select name="config_country" id="config_country" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_pageview">Show Pageviews? <span class="text-primary-d">(<?= ucfirst($data['config']['config_pageview']); ?>)</span></label>
                                        <select name="config_pageview" id="config_pageview" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_domain">Show Visitor Domain? <span class="text-primary-d">(<?= ucfirst($data['config']['config_domain']); ?>)</span></label>
                                        <select name="config_domain" id="config_domain" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="config_system">Show Visitor OS and Devices? <span class="text-primary-d">(<?= ucfirst($data['config']['config_system']); ?>)</span></label>
                                        <select name="config_system" id="config_system" class="form-control">
                                            <option value="show">Show</option>
                                            <option value="hide">Hide</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="hidden" name="configid" value="<?= $data['config']['configid']; ?>" readonly required>
                                <input type="hidden" name="web_id" value="<?= $data['journal']['web_id']; ?>" readonly required>
                                <button type="submit" class="btn btn-dark btn-sm" id="saveConfig" name="save_config">Save Configuration</button>
                            </div>

                        </fieldset>
                    </form>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4">
                    <form action="<?= base_url() . '/user/update_journal_cover' ?>" method="post" enctype="multipart/form-data">
                        <fieldset>
                            <legend>Cover Image</legend>
                            <div class="card">
                                <img src="<?= $cover_image ?>" class="card-img-top" style="max-height: 400px;" />
                                <div class="card-body">
                                    <input type="file" name="journal_cover" id="journal_cover">
                                </div>
                                <div class="card-footer">
                                    <?= $csrf ?>
                                    <?= $web_id_field ?>
                                    <button type="submit" class="btn btn-dark btn-sm" id="updateJournalCover" name="update_journal_cover">Update Journal Cover</button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#journalsPgUrl').addClass('active');
        $('#config_gs_type').val("<?=$data['config']['config_gs_type'] ?>");
        $('#config_gs').val("<?=$data['config']['config_gs'] ?>");
        $('#config_ici').val("<?=$data['config']['config_ici'] ?>");
        $('#config_scimago').val("<?=$data['config']['config_scimago'] ?>");
        $('#config_vistat').val("<?=$data['config']['config_vistat'] ?>");
        $('#config_uniquevis').val("<?=$data['config']['config_uniquevis'] ?>");
        $('#config_country').val("<?=$data['config']['config_country'] ?>");
        $('#config_pageview').val("<?=$data['config']['config_pageview'] ?>");
        $('#config_domain').val("<?=$data['config']['config_domain'] ?>");
        $('#config_system').val("<?=$data['config']['config_system'] ?>");
    });
</script>