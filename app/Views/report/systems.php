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
                <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mb-2">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Browsers</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped small">
                                <thead class="table-success">
                                    <tr>
                                        <th rowspan="2">Browser</th>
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
                                    foreach($data['browsers'] as $browser) {
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $browser['label'];
                                        echo "<td>";
                                        echo $browser['new_visitors'];
                                        echo "<td>";
                                        echo $browser['returning_visitors'];
                                        echo "<td>";
                                        echo $browser['total_visitors'];
                                        echo "</td>";
                                        echo "</tr>";
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mb-2">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Operating Systems</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped small">
                                <thead class="table-warning">
                                    <tr>
                                        <th rowspan="2">OS</th>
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
                                    foreach($data['os'] as $os) {
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $os['label'];
                                        echo "<td>";
                                        echo $os['new_visitors'];
                                        echo "<td>";
                                        echo $os['returning_visitors'];
                                        echo "<td>";
                                        echo $os['total_visitors'];
                                        echo "</td>";
                                        echo "</tr>";
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mb-2">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Devices</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped small">
                                <thead class="table-danger">
                                    <tr>
                                        <th rowspan="2">Devices</th>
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
                                    foreach($data['device'] as $device) {
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $device['label'];
                                        echo "<td>";
                                        echo $device['new_visitors'];
                                        echo "<td>";
                                        echo $device['returning_visitors'];
                                        echo "<td>";
                                        echo $device['total_visitors'];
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
        $('#systemsPgUrl').addClass('active');
    });
</script>