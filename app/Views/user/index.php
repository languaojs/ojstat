<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">User Dashboard</h3>
                    <p class="small text-muted"><em>The following shows general statistics of all journals you are managing.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item active" aria-current="page">User Dashboard</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?= $data['total_user_journals']['count'] ?></h3>
                            <p>Journals</p>
                        </div>
                        <svg
                            class="small-box-icon"
                            fill="currentColor"
                            viewBox="0 0 16 16"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true">
                            <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2 M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0" />
                        </svg>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3><?= $data['visitors']['total_unique'] ?></h3>
                            <p>Unique Visits</p>
                        </div>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="small-box-icon"
                            viewBox="0 0 16 16"
                            aria-hidden="true">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                        </svg>
                    </div>
                   
                </div>
                <div class="col-lg-3 col-6">
                    
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3><?= $data['visitors']['returning_visitors_percent'] ?></h3>
                            <p>Returning Visitors</p>
                        </div>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="small-box-icon"
                            viewBox="0 0 16 16"
                            aria-hidden="true">
                            <path d="M6 6.207v9.043a.75.75 0 0 0 1.5 0V10.5a.5.5 0 0 1 1 0v4.75a.75.75 0 0 0 1.5 0v-8.5a.25.25 0 1 1 .5 0v2.5a.75.75 0 0 0 1.5 0V6.5a3 3 0 0 0-3-3H6.236a1 1 0 0 1-.447-.106l-.33-.165A.83.83 0 0 1 5 2.488V.75a.75.75 0 0 0-1.5 0v2.083c0 .715.404 1.37 1.044 1.689L5.5 5c.32.32.5.754.5 1.207 M8 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
                        </svg>
                    </div>
                    
                </div>
                <div class="col-lg-3 col-6">
                    
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <h3><?= $data['visitors']['new_visitors_percent'] ?></h3>
                            <p>New Visitors</p>
                        </div>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor"
                            class="small-box-icon"
                            viewBox="0 0 16 16"
                            aria-hidden="true">
                            <path d="M8 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
                            <path d="m5.93 6.704-.846 8.451a.768.768 0 0 0 1.523.203l.81-4.865a.59.59 0 0 1 1.165 0l.81 4.865a.768.768 0 0 0 1.523-.203l-.845-8.451A1.5 1.5 0 0 1 10.5 5.5L13 2.284a.796.796 0 0 0-1.239-.998L9.634 3.84a.7.7 0 0 1-.33.235c-.23.074-.665.176-1.304.176-.64 0-1.074-.102-1.305-.176a.7.7 0 0 1-.329-.235L4.239 1.286a.796.796 0 0 0-1.24.998l2.5 3.216c.317.316.475.758.43 1.204Z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info">
                        <span class="fw-bold">Total Visits (New + Returning) is: <?= $data['visitors']['total_visits'] ?></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <hr class="custom-hr-default bg-dark">
                    <div class="card">
                        <div class="card-header bg-dark text-light">
                            <h5 class="card-title">Unique Visitors Map of All Journals</h5>
                        </div>
                        <div class="card-body w-100" style="height: 400px;" id="regions_div"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#dashboardPgUrl').addClass('active');
        const regions_div = $('#regions_div');
       
        google.charts.load('current', {
            'packages': ['geochart']
        });
        google.charts.setOnLoadCallback(drawRegionsMap);

        function drawRegionsMap() {
            var data = google.visualization.arrayToDataTable(<?= $data['map_data']; ?>);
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

            var chart = new google.visualization.GeoChart(document.getElementById('regions_div'));
            chart.draw(data, options);

            $(window).resize(function() {
                chart.draw(data, options);
            });
        }
    });
</script>