<main class="container">
    <div class="row mt-5">
        <div class="col-12">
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
                    <div id="iciChart" class=" bg-light-alt border border-1 rounded p-3"></div>
                    <p id="iciChartInfo" class="small text-muted d-none"><em>This report is generated using OJStat.</em></p>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function(){
        $('#metricsLinks').addClass('active');
        $('#iciPageUrl').addClass('active');
        const fetchUrl = "<?= base_url() . '/report/get_ici_data' ?>";
        const siteid = "<?= $data['web']['web_siteid'] ?>";
        jQuery.ajax({
            url: fetchUrl,
            type: 'POST',
            data: {
                siteid: siteid,
                command: 'get_ici_data'
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading data...',
                    text: 'Fetching Index Copernicus Values',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response) {
                const result = JSON.parse(response);
                console.log(result);
                if (result.error == 'true') {
                    Swal.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error'
                    });
                } else {
                    renderIciChart(result, '#iciChart');
                    $('#iciChartInfo').removeClass('d-none');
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

        function renderIciChart(data, el){
            const options = {
                chart: {
                    type: 'bar',
                    height: 300
                },
                series: [{
                    name: 'ICV',
                    data: data.icv.values
                }],
                xaxis: {
                    type: 'category',
                    categories: data.icv.years,
                    title: {
                        text: 'Years'
                    }
                },
                title: {
                    text: 'Index Copernicus Values (ICV)',
                    align: 'left'
                },
                colors: ['#10b07bff'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5
                },
                tooltip: {
                    shared: true,
                    intersect: false
                },
                grid: {
                    yaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                zoom: {
                    enabled: true,
                    type: 'x',
                    autoScaleYaxis: true
                },
                toolbar:{
                    show: true,
                    tools: {
                        zoom: true,
                        zoomin: true,
                        zoomout: true,
                        pan: true,
                        reset: true
                    }
                }
            };
            const chart = new ApexCharts(document.querySelector(el), options);
            chart.render();
        }
    })
</script>