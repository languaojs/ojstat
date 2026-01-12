<?php
use System\Libraries\Flasher;
Flasher::flash(); 
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Journals</h3>
                    <p class="small text-muted"><em>This page lists journals you are managing.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Journals</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-light">
                            <h5>Journals you are managing</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            foreach($data['user_journals']['journals'] as $journal) {
                                $img_path = get_media($journal['web_img']);
                                $desc = trimText($journal['web_desc'], 25);
                                $view_link = base_url() . '/user/view_journal/' . $journal['web_id'];
                                $public_report_link = base_url() . '/report/summary/' . $journal['web_siteid'];
                                echo "
                                <div class='d-flex'>
                                    <div class='col-sm-4 d-flex justify-content-center align-items-center'>
                                        <img src = '{$img_path}' class='img-thumbnail' alt='Journal Cover' width='50%'/>
                                    </div>
                                    <div class='col-sm-8 p-2'>
                                        <h6 class='fw-bold'>{$journal['web_name']}</h6>
                                        <p class='small'>PISSN: {$journal['web_pissn']} EISSN: {$journal['web_eissn']}</p>
                                        <div class='small text-muted mb-3'>{$desc}</div>
                                        <a href='{$view_link}' class='btn btn-dark btn-sm'>View/Edit Journal</a> <a href='{$public_report_link}' class='btn btn-success btn-sm' target='_blank'>View Public Report</a> 
                                    </div>
                                </div>
                                ";
                            } 
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function(){
        $('#journalsPgUrl').addClass('active');
    });
</script>