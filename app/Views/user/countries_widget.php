<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3>Widgets for Countries</h3>
                    <p class="small text-muted"><em>This page generates country/map widget code.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Countries Widget</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-light">
                            <h5>Countries widget generator</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4">
                                    <fieldset>
                                        <legend>Preferences</legend>
                                        <div class="mb-3">
                                            <label for="journal-select" class="form-label">Select a journal</label>
                                            <select id="journal-select" class="form-control">
                                                <?php
                                                foreach ($data['user_journals']['journals'] as $web) {
                                                    echo "<option value = '{$web['web_siteid']}'>{$web['web_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="visit-range" class="form-label">Visit Range</label>
                                            <select id="visit-range" class="form-control">
                                                <option value="all">All the time</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="chart-style" class="form-label">Chart Style</label>
                                            <select id="chart-style" class="form-control">
                                                <option value="map">Map</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 d-grid">
                                            <button type="button" class="btn btn-sm btn-dark" id="generateWidget">Generate</button>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-sm-8">
                                    <div class="mb-3">
                                        <fieldset>
                                            <legend>Widget Preview</legend>
                                            <div id="widget-preview"></div>
                                        </fieldset>
                                    </div>
                                    <div class="mb-3">
                                        <fieldset>
                                            <legend>Widget HTML code</legend>
                                            <code id="widget-html-code"></code>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#widgetLinks').addClass('menu-open');
        $('#countriesWidgetPgUrl').addClass('active');

        $('#generateWidget').click(function() {
            const siteId = $('#journal-select').val();
            const range = $('#visit-range').val();
            const style = $('#chart-style').val();
            const divCode = `<div class="ojstat-widget-div"
            data-ow-apex="false"
            data-ow-gchart="true"
            data-ow-category="country"
            data-ow-range="${range}"
            data-ow-style="${style}"></div>`;
            google.charts.load('current', {
                'packages': ['geochart']
            });

            const widgetGeneratorUrl = "<?= base_url() . '/user/ojstat_countries_widget' ?>";

            jQuery.ajax({
                url: widgetGeneratorUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    siteId: siteId,
                    range: range,
                    style: style,
                    command: 'get_widget_data'
                },
                success: function(response) {
                    if (response.mapData) {
                        google.charts.setOnLoadCallback(drawRegionsMap);

                        function drawRegionsMap() {
                            var data = google.visualization.arrayToDataTable(response.mapData);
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

                            var chart = new google.visualization.GeoChart(document.getElementById('widget-preview'));
                            chart.draw(data, options);

                            $(window).resize(function() {
                                chart.draw(data, options);
                            });
                        }

                    }

                    $('#widget-html-code').text(divCode);
                },
                error: function() {
                    alert("Failed to fetch data from server.");
                }
            });
        });
    })
</script>