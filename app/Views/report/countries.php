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
                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-striped w-100 small" id="flagTable">
                                <thead class="table-success">
                                    <tr>
                                        <th style="width: 10px;" rowspan="2">#</th>
                                        <th rowspan="2">Flags</th>
                                        <th rowspan="2">Countries</th>
                                        <th colspan="3" class="text-center">Visitors</th>
                                    </tr>
                                    <tr>
                                        <th>New</th>
                                        <th>Returning</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($data['flags'] as $flag => $stats) {
                                        $flagpath = get_media('flags/' . strtolower($flag) . '.png');
                                        echo "<tr>";
                                        echo "<td class='text-center'>";
                                        echo $no++;
                                        echo "<td>";
                                        echo "<img src = '{$flagpath}' class='img-thumbnail w-auto' title='{$stats['country']}'/>";
                                        echo "<td>";
                                        echo $stats['country'];
                                        echo "<td class='text-center'>";
                                        echo $stats['new'];
                                        echo "<td class='text-center'>";
                                        echo $stats['returning'];
                                        echo "<td class='text-center'>";
                                        echo $stats['total'];
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-body" id="countryMap"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#statsLinks').addClass('active');
        $('#countriesPgUrl').addClass('active');
        const siteid = <?= $data['web']['web_siteid'] ?>;
        const mapData = <?= $data['map'] ?>;
        Viper.is_dataTable('#flagTable');
        google.charts.load('current', {
            'packages': ['geochart'],
        });
        google.charts.setOnLoadCallback(drawRegionsMap);

        function drawRegionsMap() {
            var data = google.visualization.arrayToDataTable(mapData);
            var options = {
                backgroundColor: 'transparent',
                datalessRegionColor: 'rgba(255,255,255,0.1)',
                defaultColor: '#f5f5f5',
                colorAxis: {
                    colors: ['#667c91', '#42586e']
                },
                tooltip: {
                    textStyle: {
                        color: '#212529'
                    },
                    showColorCode: true,
                    isHtml: true
                },
                enableRegionInteractivity: true,
                keepAspectRatio: true,
                legend: {
                    textStyle: {
                        color: '#0f6ceeff',
                        fontSize: 12,
                        bold: true
                    },
                    numberFormat: '#,###',
                    position: 'bottom'
                }
            };

            var chart = new google.visualization.GeoChart(document.getElementById('countryMap'));
            chart.draw(data, options);

            $(window).resize(function() {
                chart.draw(data, options);
            });
        }

    });
</script>