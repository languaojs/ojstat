<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Statistics (Countries)</h3>
                    <p class="small text-muted"><em>This page shows you filtered statistics of your journal visitors' countries.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Statistics</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Filter Statistics <span class="small"><em>(If you do not filter the dates, OJStat will provide the all-the-time statistics)</em></span></h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Select Journal</label>
                                    <select name="siteId" class="form-select" id="siteId">
                                        <option value="none">--- Select a journal ---</option>
                                        <?php
                                        foreach ($data['user_journals']['journals'] as $web) {
                                            echo "<option value = '{$web['web_siteid']}'>{$web['web_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date Range</label>
                                    <div class="input-group">
                                        <input type="date" name="startDate" id="startDate" class="form-control" placeholder="Start">
                                        <input type="date" name="endDate" id="endDate" class="form-control" placeholder="End">
                                    </div>
                                </div>
                                <div class="col-md-4 justify-content-end d-flex align-items-end">
                                    <div>
                                        <button type="button" id="applyFilter" class="btn btn-primary">
                                            <i class="bi bi-filter"></i> Apply Filters
                                        </button>
                                        <button type="reset" id="resetFilter" class="btn btn-outline-secondary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-success text-light">
                            <h5 class="card-title" id="journalName">Filtered Countries</h5>
                        </div>
                        <div class="card-body w-100" style="height: 400px;" id="regions_div"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-danger text-light">
                            <h5 class="card-title">Country Flags</h5>
                        </div>
                        <div class="card-body" id="country-table-container">
                            <table id="countryStatsTable" class="table table-hover align-middle w-100">
                                <thead>
                                    <tr>
                                        <th>Flag</th>
                                        <th>Code</th>
                                        <th>New</th>
                                        <th>Returning</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be injected here by DataTables -->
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
        $('#statsLinks').addClass('menu-open');
        $('#countriesPgUrl').addClass('active');

        let countryTable = $('#countryStatsTable').DataTable({
            "order": [
                [4, "desc"]
            ], 
            "pageLength": 10,
            "columns": [{
                    "data": "code",
                    "orderable": false
                }, 
                {
                    "data": "code"
                }, 
                {
                    "data": "new"
                }, 
                {
                    "data": "returning"
                }, 
                {
                    "data": "total"
                } 
            ],
            "columnDefs": [{
                    "targets": 0, 
                    "render": function(data, type, row) {
                        let flag = data.toLowerCase();
                        return `<img src="<?= base_url() ?>/public/media/flags/${flag}.png" 
                                 style="width:30px; height:auto;" 
                                 class="border shadow-sm"
                                 onerror="this.src='<?= base_url() ?>/public/media/flags/undefined.png';">`;
                    }
                },
                {
                    "targets": [2, 3, 4],
                    "className": "text-center"
                }
            ]
        });

        $('#applyFilter').click(function() {
            const siteId = $('#siteId').val();
            if (siteId == 'none') {
                Swal.fire({
                    title: 'Journal Select',
                    text: 'Please select a journal!',
                    icon: 'warning',
                });
            } else {
                const journalName = $('#siteId option:selected').text();
                $('#journalName').text(journalName);
                const startDate = $('#startDate').val();
                const endDate = $('#endDate').val();
                const regions_div = $('#regions_div');

                const getFilteredCountriesUrl = "<?= base_url() . '/user/get_filtered_countries' ?>";
                jQuery.ajax({
                    url: getFilteredCountriesUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        web_siteid: siteId,
                        startDate: startDate,
                        endDate: endDate,
                        command: 'get_filtered_countries'
                    },
                    success: function(counter) {
                        google.charts.load('current', {
                            'packages': ['geochart']
                        });
                        google.charts.setOnLoadCallback(drawRegionsMap);

                        function drawRegionsMap() {
                            var data = google.visualization.arrayToDataTable(counter.mapData);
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

                        let tableData = [];
                        $.each(counter.countryStats, function(code, stats) {
                            tableData.push({
                                code: code,
                                new: stats.new,
                                returning: stats.returning,
                                total: stats.total
                            });
                        });
                        countryTable.clear().rows.add(tableData).draw();

                    }
                });
            }
        });

        $('#resetFilter').click(function() {
            $('#journalName').text("Filtered Countries");
            $('#startDate').val('');
            $('#endDate').val('');
            $('#siteId').val('none');
            $('#regions_div').empty();
            countryTable.clear().search('').draw();
        });
    });
</script>