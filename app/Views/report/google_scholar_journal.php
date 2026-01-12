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
                    <div id="gsChart" class=" bg-light-alt border border-1 rounded p-3"></div>
                    <p id="gsChartInfo" class="small text-muted d-none"><em>This report is generated using OJStat.</em></p>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#metricsLinks').addClass('active');
        $('#gsPageUrl').addClass('active');
        const fetchUrl = "<?= base_url() . '/report/get_second_gs_data' ?>";
        const siteid = "<?= $data['web']['web_siteid'] ?>";
        jQuery.ajax({
            url: fetchUrl,
            type: 'POST',
            data: {
                siteid: siteid,
                command: 'get_second_gs_data'
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading data...',
                    text: 'Fetching Google Scholar metrics',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response) {
                const result = JSON.parse(response);
                if (result.error == 'true') {
                    Swal.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error'
                    });
                } else {
                    renderGsChart(result, '#gsChart');
                    $('#gsChartInfo').removeClass('d-none');
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Failed',
                    text: 'Unable to fetch data.',
                    icon: 'error'
                });
            },
            complete: function() {
                Swal.close();
            }
        });

        function renderGsChart(result, el) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: {
                        show: false
                    },
                    zoom: {
                        enabled: false
                    }
                },
                series: [{
                        name: 'H5-index',
                        data: result.h5index
                    },
                    {
                        name: 'H5-median',
                        data: result.h5median
                    },
                ],
                xaxis: {
                    categories: result.h5year,
                    title: {
                        text: 'Year'
                    },
                    min: 0,
                    forceNiceScale: true
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5,
                    hover: {
                        size: 7
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right'
                },
                tooltip: {
                    shared: true,
                    intersect: false
                },
                grid: {
                    strokeDashArray: 4
                },
                title: {
                    text: 'Google Scholar H5-index and H5-median',
                    align: 'left'
                }
            };

            const chart = new ApexCharts(document.querySelector(el), options);
            chart.render();
        }

        
    });
</script>