<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Visitors</h3>
                    <p class="small text-muted"><em>This page shows you filtered visit statistics to your journals.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Visitor Statistics</li>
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
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-success text-light">
                            <h5 class="card-title" id="journalName">Filtered Visitors</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-3 col-6">
                                   
                                    <div class="small-box text-bg-warning">
                                        <div class="inner">
                                            <h3 id="newCount">0</h3>
                                            <p>Total New Visitors</p>
                                        </div>
                                        <svg
                                            class="small-box-icon"
                                            fill="currentColor"
                                            viewBox="0 0 16 16"
                                            xmlns="http://www.w3.org/2000/svg"
                                            aria-hidden="true">
                                            <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
                                        </svg>
                                    </div>
                                   
                                </div>
                                <div class="col-lg-3 col-6">
                                   
                                    <div class="small-box text-bg-primary">
                                        <div class="inner">
                                            <h3 id="newPercent">0%</h3>
                                            <p>New Percentage</p>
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
                                    
                                    <div class="small-box text-bg-success">
                                        <div class="inner">
                                            <h3 id="returningCount">0</h3>
                                            <p>Total Returning Visitors</p>
                                        </div>
                                        <svg
                                            class="small-box-icon"
                                            fill="currentColor"
                                            viewBox="0 0 16 16"
                                            xmlns="http://www.w3.org/2000/svg"
                                            aria-hidden="true">
                                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                                        </svg>
                                    </div>
                                   
                                </div>
                                
                                <div class="col-lg-3 col-6">
                                    
                                    <div class="small-box text-bg-danger">
                                        <div class="inner">
                                            <h3 id="returningPercent">0%</h3>
                                            <p>Returning Percentage</p>
                                        </div>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor"
                                            class="small-box-icon"
                                            viewBox="0 0 16 16"
                                            aria-hidden="true">
                                            <path d="M8 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
                                            <path d="m5.93 6.704-.846 8.451a.768.768 0 0 0 1.523.203l.81-4.865a.59.59 0 0 1 1.165 0l.81 4.865a.768.768 0 0 0 1.523-.203l-.845-8.451A1.5 1.5 0 0 1 10.5 5.5L13 2.284a.796.796 0 0 0-1.239-.998L9.634 3.84a.7.7 0 0 1-.33.235c-.23.074-.665.176-1.304.176-.64 0-1.074-.102-1.305-.176a.7.7 0 0 1-.329-.235L4.239 1.286a.796.796 0 0 0-1.24.998l2.5 3.216c.317.316.475.758.43 1.204Z"/>
                                        </svg>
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
        $('#statsLinks').addClass('menu-open');
        $('#visitorsPgUrl').addClass('active');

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
                const getFilteredVisitorUrl = "<?= base_url() . '/user/get_filtered_visitors' ?>";
                jQuery.ajax({
                    url: getFilteredVisitorUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        web_siteid: siteId,
                        startDate: startDate,
                        endDate: endDate,
                        command: 'get_filtered_visitors'
                    },
                    success: function(counter) {
                        
                        $('#newCount').text(counter.new_count);
                        $('#newPercent').text(counter.new_percent);
                        $('#returningCount').text(counter.returning_count);
                        $('#returningPercent').text(counter.returning_percent);
                    }
                });
            }
        });

        $('#resetFilter').click(function() {
            $('#journalName').text("Filtered Visitors");
            $('#startDate').val('');
            $('#endDate').val('');
            $('#siteId').val('none');
            $('#newCount').text('0');
            $('#newPercent').text('0%');
            $('#returningCount').text('0');
            $('#returningPercent').text('0%');
        });
    });
</script>