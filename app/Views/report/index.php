<?php 
use System\Libraries\Flasher;
Flasher::flash();
?>
<main class="container">
    <div class="row mt-5">
        <div class="col-12">
            <h1>Welcome to OJStat Report</h1>
            <div class="row">
                <div class="col-12">
                    <h4>Registered Journals</h4>
                    <br>
                    <div class="mt-2">
                        <?php
                        foreach ($data['journals'] as $journal) {
                            $img_path = get_media($journal['web_img']);
                            $desc = trimText($journal['web_desc'], 25);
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
                                        <a href='{$public_report_link}' class='btn btn-success btn-sm' target='_blank'>View Report</a> 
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
</main>