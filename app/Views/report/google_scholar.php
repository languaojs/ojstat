<main class="container">
    <div class="row mt-5">
        <div class="col-12 printArea">
            <div class="row mb-3">
                <div class="col-sm-8 col-md-8 col-lg-8 col-xl-8">
                    <h3><?= $data['web']['web_name'] ?></h3>
                    <p>P-ISSN: <?= $data['web']['web_pissn'] ?> E-ISSN: <?= $data['web']['web_eissn'] ?> <br> <span class="small"> <i class="bi bi-link-45deg"></i> <a href="<?= $data['web']['web_url'] ?>" class="link-secondary text-decoration-none" target="_blank"><?= $data['web']['web_url'] ?></a></span></p>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 text-sm-end">
                    <div id="gs-index-previewer" style="display:none">
                        <div class="ojstat-widget-div" data-ow-apex="false" data-ow-gchart="false" data-ow-category="gscholar" data-gs-id="" id="gs-widget" style="border:1px solid #d2e3fc;border-radius:8px;padding:14px;max-width:340px;font-family:Arial,Helvetica,sans-serif;background:#f8f9fa;">
                            <div style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#1a73e8;display:flex;align-items:center;">
                                <span style="display:inline-block;width:8px;height:8px;background:#1a73e8;border-radius:50%;margin-right:8px;"></span>
                                Google Scholar Index
                            </div>
                            <table style="width:100%;border-collapse:collapse;font-size:13px;color:#3c4043;">
                                <tr style="background:#e8f0fe;">
                                    <th></th>
                                    <th id="gs-label-all" style="text-align:right;font-weight:normal;"></th>
                                    <th id="gs-label-since" style="text-align:right;font-weight:normal;"></th>
                                </tr>

                                <tr>
                                    <td style="padding:6px 0;">Citations</td>
                                    <td id="gs-citations-all" style="padding:6px 0;text-align:right;font-weight:bold;"></td>
                                    <td id="gs-citations-since" style="padding:6px 0;text-align:right;"></td>
                                </tr>

                                <tr style="background:#fff;">
                                    <td style="padding:6px 0;">h-index</td>
                                    <td id="gs-h-all" style="padding:6px 0;text-align:right;font-weight:bold;color:#1a73e8;"></td>
                                    <td id="gs-h-since" style="padding:6px 0;text-align:right;"></td>
                                </tr>

                                <tr>
                                    <td style="padding:6px 0;">i10-index</td>
                                    <td id="gs-i10-all" style="padding:6px 0;text-align:right;font-weight:bold;color:#188038;"></td>
                                    <td id="gs-i10-since" style="padding:6px 0;text-align:right;"></td>
                                </tr>
                            </table>

                            <div style="margin-top:10px;font-size:11px;color:#5f6368;text-align:right;">
                                Source: Google Scholar
                            </div>
                        </div>
                    </div>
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
        const fetchUrl = "<?= base_url() . '/report/get_gs_data' ?>";
        const siteid = "<?= $data['web']['web_siteid'] ?>";
        jQuery.ajax({
            url: fetchUrl,
            type: 'POST',
            data: {
                siteid: siteid,
                command: 'get_gs_data'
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
                    renderSecondChart(siteid);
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

        function renderGsChart(data, el) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 300
                },
                series: [{
                    name: 'Citations',
                    data: data.citations
                }],
                xaxis: {
                    type: 'category',
                    categories: data.years,
                    title: {
                        text: data.timeframe
                    }
                },
                title: {
                    text: 'Google Scholar Citations',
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

        function renderSecondChart(siteid) {
            const url = "<?= base_url() . '/report/get_second_gs_data' ?>";
            jQuery.ajax({
                url: url,
                type: 'POST',
                data: {
                    siteid: siteid,
                    command: 'get_second_gs_data'
                },
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result !== null && result.index_type == 'Google Scholar') {
                        $('#ici-index-previewer').hide();
                        $('#gs-index-previewer').show();
                        $('#gs-label-all').text(result.labels.all);
                        $('#gs-label-since').text(result.labels.since);
                        $('#gs-citations-all').text(result.citations.all);
                        $('#gs-citations-since').text(result.citations.since);
                        $('#gs-h-all').text(result.h_index.all);
                        $('#gs-h-since').text(result.h_index.since);
                        $('#gs-i10-all').text(result.i10_index.all);
                        $('#gs-i10-since').text(result.i10_index.since);

                    }
                }
            });
        }
    });
</script>