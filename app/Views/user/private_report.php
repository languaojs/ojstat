<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <h3 class="mb-0">OJStat Private Report</h3>
                        <p class="small text-muted"><em>This page reports the statistics of each journal you are managing.</em></p>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>/user/journals">Journals</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Private Report</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row printArea">
                <div class="col-12 rounded border-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-sm-10">
                                    <h3 class="fw-bold"><?= $data['journal']['web_name'] ?></h3>
                                    <h5 class="text-muted"> Statistics Report</h5>
                                    <p class="small text-muted">P-ISSN: <?= $data['journal']['web_pissn'] ?> E-ISSN: <?= $data['journal']['web_eissn'] ?>
                                    <i class="bi bi-link-45deg"></i> <?= $data['journal']['web_url'] ?>
                                    </p>
                                </div>
                                <div class="col-sm-2 text-start text-sm-end">
                                    <img src="<?= get_media($data['journal']['web_img']) ?>" class="img-thumbnail" width="100%" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-justify">This journal Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit eum molestias sit modi perferendis quidem officiis dolorem, earum soluta a quo iure sequi enim consequatur aliquid deserunt aut nostrum maxime commodi temporibus dicta et molestiae! Doloribus cum molestias officia numquam animi, saepe explicabo ipsa? Fugiat magni molestiae eaque esse ipsam.</p>
                        </div>
                        <div class="card-footer">
                            <p class="small text-muted"><em>This report is generated using OJStat.</em></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#journalsPgUrl').addClass('active');
    });
</script>