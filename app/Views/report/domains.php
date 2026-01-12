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
                        <div class="card-body">
                            <table class="table table-striped small" id="domainsTable">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 10px;" rowspan="2">#</th>
                                        <th rowspan="2">Domains</th>
                                        <th colspan="3" class="text-center">Visits</th>
                                    </tr>
                                    <tr>
                                        <th>New</th>
                                        <th>Returning</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no =1;
                                    foreach($data['domains'] as $dom) {
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $no++;
                                        echo "<td>";
                                        echo $dom['domain'];
                                        echo "<td>";
                                        echo $dom['new_visitors'];
                                        echo "<td>";
                                        echo $dom['returning_visitors'];
                                        echo "<td>";
                                        echo $dom['total_visitors'];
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
        $('#domainsPgUrl').addClass('active');
        Viper.is_dataTable('#domainsTable');
    })
</script>