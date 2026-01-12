<main class="container">
    <div class="row mt-5">
        <div class="col-12 printArea">
            <div class="row mb-3">
                <div class="col-sm-8 col-md-8 col-lg-8 col-xl-8">
                    <h3><?= $data['web']['web_name'] ?></h3>
                    <p>P-ISSN: <?= $data['web']['web_pissn'] ?> E-ISSN: <?= $data['web']['web_eissn'] ?> <br> <span class="small"> <i class="bi bi-link-45deg"></i> <a href="<?= $data['web']['web_url'] ?>" class="link-secondary text-decoration-none" target="_blank"><?= $data['web']['web_url'] ?></a></span></p>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 text-sm-end">
                    <img src="<?= get_media($data['web']['web_img']) ?>" class="img-thumbnail" width="35%" alt="">
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Pageviews</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped small" id="pageviewTable">
                                <thead class="table-success">
                                    <tr>
                                        <th rowspan="2">Titles</th>
                                        <th colspan="3">Visitors</th>
                                    </tr>
                                    <tr>
                                        <th>New</th>
                                        <th>Returning</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach($data['pv'] as $pv) {
                                        $get_title = explode('|', $pv['label']);
                                        $title = ucfirst($get_title[0]);
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $title;
                                        echo "<td>";
                                        echo $pv['new_visitors'];
                                        echo "<td>";
                                        echo $pv['returning_visitors'];
                                        echo "<td>";
                                        echo $pv['total_visitors'];
                                        echo "</td>";
                                        echo "</tr>";
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#statsLinks').addClass('active');
        $('#pageviewsPgUrl').addClass('active');
        Viper.is_dataTable('#pageviewTable');
    })
</script>