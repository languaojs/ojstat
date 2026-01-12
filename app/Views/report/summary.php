<div class="container">
    <div class="row mt-5">
        <div class="col-12 printArea">
            <div class="row">
                <div class="col-sm-8 col-md-8 col-lg-8 col-xl-8">
                    <h3><?= $data['web']['web_name'] ?></h3>
                    <p>P-ISSN: <?= $data['web']['web_pissn'] ?> E-ISSN: <?= $data['web']['web_eissn'] ?> <br> <span class="small"> <i class="bi bi-link-45deg"></i> <a href="<?= $data['web']['web_url'] ?>" class="link-secondary text-decoration-none" target="_blank"><?= $data['web']['web_url'] ?></a></span></p>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 text-sm-end">
                    <img src="<?= get_media($data['web']['web_img']) ?>" class="img-thumbnail" width="35%" alt="">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <fieldset class="mb-3">
                        <legend>Journal Description</legend>
                        <?= $data['web']['web_desc'] ?>
                    </fieldset>
                    <fieldset class="mb-3">
                        <legend>Manager Information</legend>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-md-6 col-lg-6">
                                <p>This journal is managed by <a href="<?= $data['web']['user_link'] ?>" target="_blank"><?= $data['web']['user_fullname'] ?></a>, who can be contacted at <?= $data['web']['user_email'] ?>.</p>
                                <p><?= $data['web']['user_desc'] ?></p>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center align-items-start">
                                <img src="<?= get_media($data['web']['user_img_url']) ?>" class="img-thumbnail" width="40%">
                            </div>
                        </div>
                    </fieldset>
                    <fieldset class="mb-3">
                        <legend>OJStat Summary</legend>
                        <p><em><?= $data['web']['web_name'] ?></em>, since joining OJStat from <?= $data['fd'] ?> to <?= $data['ld'] ?>, has been visited by readers from <?= $data['uc'] ?> countries. This journal has reached <?= $data['jv']['total_unique'] ?> unique visitors around the world, where <?= $data['jv']['new_count'] ?> (<?= $data['jv']['new_percent'] ?>) of the visitors are new readers, while <?= $data['jv']['returning_count'] ?> (<?= $data['jv']['returning_percent'] ?>) are returning readers. Most of the readers come from <?= $data['tc'][0] ?>. Please explore this report menus to find more information regarding the statistics of this journal.</p>
                    </fieldset>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#summaryPgUrl').addClass('active');
    })
</script>