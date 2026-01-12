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
                <div class="col-sm-12 col-md-7 col-lg-7 col-xl-7">
                    <div class="card">
                        <div class="card-body" id="yearlyVisitorChart"></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-5 col-lg-5 col-xl-5">
                    <div class="card mb-3">
                        <div class="card-body" id="monthlyVisitorChart"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body" id="dailyVisitorChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#statsLinks').addClass('active');
        $('#visitPgUrl').addClass('active');

        const yearlyDataUrl = "<?= base_url() . '/report/get_yearly_data/' . $data['web']['web_siteid'] ?>";
        const monthlyDataUrl = "<?= base_url() . '/report/get_monthly_data/' . $data['web']['web_siteid'] ?>";
        const dailyDataUrl = "<?= base_url() . '/report/get_daily_data/' . $data['web']['web_siteid'] ?>";
        jQuery.ajax({
            url: yearlyDataUrl,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // const data = JSON.parse(response);
                // console.log(response.visit.labels);
                renderVisitorChart('#yearlyVisitorChart', 'area', response);
            }
        });

        jQuery.ajax({
            url: monthlyDataUrl,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(response);
                renderVisitorChart('#monthlyVisitorChart', 'area', response);
            }
        });

        jQuery.ajax({
            url: dailyDataUrl,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(response);
                renderVisitorChart('#dailyVisitorChart', 'area', response);
            }
        });


        function renderVisitorChart(el, type, data) {
            const options = {
                chart: {
                    type: type,
                    height: 350,
                    zoom: {
                        enabled: false
                    },
                    toolbar: {
                        show: true
                    }
                },
                series: [{
                        name: 'Unique Visitors',
                        data: data.visit.unique_visitors
                    },
                    {
                        name: 'Returning Visitors',
                        data: data.visit.returning_visitors
                    },
                    {
                        name: 'Total Visitors',
                        data: data.visit.total_visits
                    }
                ],
                xaxis: {
                    type: 'categories',
                    categories: data.visit.labels,
                    title: {
                        text: data.timeframe
                    }
                },
                title: {
                    text: data.title,
                    align: 'left'
                },
                colors: ['#008FFB', '#00E396', '#f3117e'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5
                }
            }
            const chart = new ApexCharts(document.querySelector(el), options);
            chart.render();
        }

        function renderMonthlyVisitorChart(el, data) {
            const options = {
                chart: {
                    type: 'line',
                    height: 350
                },
                // plotOptions: {
                //     bar: {
                //         horizontal: true,
                //         barHeight: '40%',
                //         borderRadios: 4
                //     }
                // },
                series: [{
                        name: 'Unique Visitors',
                        data: data.visit.unique_visitors
                    },
                    {
                        name: 'Returning Visitors',
                        data: data.visit.returning_visitors
                    }
                ],
                xaxis: {
                    type: 'category',
                    categories: data.visit.labels,
                    title: {
                        text: data.timeframe
                    }
                },
                title: {
                    text: data.title,
                    align: 'left'
                },
                colors: ['#008FFB', '#00E396'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5
                }
            }
            const chart = new ApexCharts(document.querySelector(el), options);
            chart.render();
        }
    });
</script>