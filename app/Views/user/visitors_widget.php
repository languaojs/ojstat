<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3>Widgets for Visitors</h3>
                    <p class="small text-muted"><em>This page generates visitor widgets code.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Visitors Widget</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-light">
                            <h5>Visitors widget generator</h5>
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
                                                <option value="yearly-visit">Yearly</option>
                                                <option value="monthly-visit">Monthly</option>
                                                <option value="this-month-visit">This Month</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="chart-style" class="form-label">Chart Style</label>
                                            <select id="chart-style" class="form-control">
                                                <option value="line">Line</option>
                                                <option value="bar">Bar</option>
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
        $('#visitorsWidgetPgUrl').addClass('active');

        let visitorChart = null;

        $('#generateWidget').click(function() {
            const siteId = $('#journal-select').val();
            const range = $('#visit-range').val();
            const style = $('#chart-style').val();
            const divCode = `<div class="ojstat-widget-div"
            data-ow-apex="true"
            data-ow-gchart="false"
            data-ow-category="visitor"
            data-ow-range="${range}"
            data-ow-style="${style}"></div>`;

            const widgetGeneratorUrl = "<?= base_url() . '/user/ojstat_visitors_widget' ?>";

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
                success: function(chartData) {
                    
                    if (chartData.error) {
                        alert(chartData.error);
                        return;
                    }

                    
                    chartGenerator(
                        chartData.style,
                        chartData.labels,
                        chartData.unique_visitors,
                        chartData.returning_visitors,
                        chartData.total_visitors,
                        chartData.title,
                        chartData.timeframe
                    );

                    $('#widget-html-code').text(divCode);
                },
                error: function() {
                    alert("Failed to fetch data from server.");
                }
            });
        });

        function chartGenerator(chartStyle, labels, uniqueVisits, returningVisits, totalVisits, title, timeframe) {
            
            if (visitorChart !== null) {
                visitorChart.destroy();
            }

            const options = {
                chart: {
                    type: chartStyle,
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
                        data: uniqueVisits
                    },
                    {
                        name: 'Returning Visitors',
                        data: returningVisits
                    }
                ],
                xaxis: {
                    type: 'category',
                    categories: labels,
                    title: {
                        text: timeframe
                    }
                },
                title: {
                    text: title,
                    align: 'left'
                },
                colors: ['#008FFB', '#00E396'],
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
                }
            };

          
            visitorChart = new ApexCharts(document.querySelector("#widget-preview"), options);
            visitorChart.render();
        }
    });
</script>