<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Statistics (Pageviews)</h3>
                    <p class="small text-muted"><em>This page shows you filtered statistic of your journal page views.</em></p>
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
                            <h5 class="mb-0">Filter Statistics< <span class="small"><em>(If you do not filter the dates, OJStat will provide the all-the-time statistics)</em></span>/h5>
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
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-success text-light">
                            <h5 class="card-title" id="journalName">PageViews</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="pageViewStatsTable" class="table table-hover align-middle w-100">
                                    <thead>
                                        <tr>
                                            <th>Titles</th>
                                            <th>New</th>
                                            <th>Returning</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                    </tbody>
                                </table>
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
        $('#statsLinks').addClass('menu-open');
        $('#pageviewsPgUrl').addClass('active');

        let pageviewTable = $('#pageViewStatsTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "searching": true,
            "order": [
                [3, "desc"]
            ], 
            "pageLength": 10,
            "columns": [{
                    "data": "title",
                    "searchable": true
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
                const getFilteredPageviewsUrl = "<?= base_url() . '/user/get_filtered_pageviews' ?>";
                jQuery.ajax({
                    url: getFilteredPageviewsUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        web_siteid: siteId,
                        startDate: startDate,
                        endDate: endDate,
                        command: 'get_filtered_pageviews'
                    },
                    success: function(counter) {
                        
                        let tableData = [];
                        $.each(counter, function(i, stats) {
                            tableData.push({
                                title: stats.title,
                                new: stats.new_count,
                                returning: stats.returning_count,
                                total: stats.total_visits
                            });
                        });
                        pageviewTable.clear().rows.add(tableData).draw();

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
            pageviewTable.clear().search('').draw();
        });

    })
</script>