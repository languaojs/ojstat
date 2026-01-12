<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Indexing Widgets</h3>
                    <p class="small text-muted"><em>This page generates Google Scholar/Index Copernicus widget code.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Indexing Widget</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-success text-light">
                            <h5 class="card-title">Indexing Widget Generator</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <fieldset>
                                        <legend>Wiidget Settings</legend>
                                        <select id="journal-select" class="form-control">
                                            <option value="none">---Select Journal---</option>
                                            <?php
                                            foreach ($data['user_journals']['journals'] as $journal) {
                                                echo "<option value='{$journal['web_siteid']}' data-gs='{$journal['web_gscholarid']}' data-ici='{$journal['web_ici']}'>{$journal['web_name']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </fieldset>
                                    <fieldset>
                                        <legend>Select Index</legend>
                                        <select id="index-select" class="form-control">
                                            <option value="none">---Select Index---</option>
                                            <option value="gscholar">Google Scholar</option>
                                            <option value="ici">Index Copernicus</option>
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="col-md-8">
                                    <fieldset>
                                        <legend class="fw-bold"><i class="bi bi-exclamation-circle"></i> Important</legend>
                                        <p class="small text-muted"><em>Please be advised that without a correct Google Scholar and Index Copernicus ID, the widget cannot be generated.</em></p>
                                    </fieldset>
                                    <fieldset>
                                        <legend>Widget Preview</legend>
                                        <div class="row">
                                            <div class="col-6">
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
                                                <div id="gs_index_previewer_two"></div>
                                            </div>
                                            <div class="col-6">
                                                <div id="ici-index-previewer" style="display:none">
                                                    <div id="ici-widget" style="border:1px solid #fde293;border-radius:8px;padding:14px;max-width:340px;font-family:Arial,Helvetica,sans-serif;background:#fffbea;">
                                                        <div style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#b45309;">
                                                            Index Copernicus Value (ICV)
                                                        </div>
                                                        <div style="font-size:13px;color:#3c4043;">
                                                            <div>
                                                                <strong>Latest ICV:</strong>
                                                                <span id="ici-latest-value"></span>
                                                                <span id="ici-latest-year" style="color:#6b7280;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset>
                                        <legend>Widget Code</legend>
                                        <code id="widgetCodeContainer"></code>
                                    </fieldset>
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
        $('#indexingWidgetPgUrl').addClass('active');
        const $indexSelect = $('#index-select');
        const originalOptions = $indexSelect.html();

        $('#journal-select').on('change', function() {
            const $selected = $(this).find(':selected');
            const siteid = $selected.val();
            const gs = $selected.data('gs');
            const ici = $selected.data('ici');
            const verifyIdsUrl = "<?= base_url() . '/user/verify_ids' ?>";

            $indexSelect.html(originalOptions);
            jQuery.ajax({
                url: verifyIdsUrl,
                type: 'POST',
                data: {
                    siteid: siteid,
                    gs: gs,
                    ici: ici,
                    command: 'verify_ids'
                },
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.gs == false) {
                        $('#index-select option[value="gscholar"]').remove();
                    }
                    if (result.ici == false) {
                        $('#index-select option[value="ici"]').remove();
                    }
                }
            });
        });

        $('#index-select').change(function() {
            if ($('#journal-select').find(':selected').val() == 'none') {
                Swal.fire({
                    title: 'Journal Select',
                    text: 'Please select a journal!',
                    icon: 'warning',
                });
                $(this).val('none');
            } else {
                const $siteid = $('#journal-select').find(':selected').val();
                const $index = $(this).val();
                const indexWidgetUrl = "<?= base_url() . '/user/get_index_data/' ?>";
                jQuery.ajax({
                    url: indexWidgetUrl,
                    type: 'POST',
                    data: {
                        siteid: $siteid,
                        index: $index,
                        command: 'get_index_data'
                    },
                    success: function(response) {
                        // console.log(response);
                        const result = JSON.parse(response);
                        if (result !== null && result.index_type == 'Google Scholar' && result.account_type == 'user') {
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

                            const widgetCode = `<div class="ojstat-widget-div" data-ow-apex="false" data-ow-gchart="false" data-ow-category="gscholar" id="gs-widget" style="border:1px solid #d2e3fc;border-radius:8px;padding:14px;max-width:340px;font-family:Arial,Helvetica,sans-serif;background:#f8f9fa;"><div style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#1a73e8;display:flex;align-items:center;"><span style="display:inline-block;width:8px;height:8px;background:#1a73e8;border-radius:50%;margin-right:8px;"></span>Google Scholar Index</div><table style="width:100%;border-collapse:collapse;font-size:13px;color:#3c4043;"><tr style="background:#e8f0fe;"><th></th><th id="gs-label-all" style="text-align:right;font-weight:normal;"></th><th id="gs-label-since" style="text-align:right;font-weight:normal;"></th></tr><tr><td style="padding:6px 0;">Citations</td><td id="gs-citations-all" style="padding:6px 0;text-align:right;font-weight:bold;"></td><td id="gs-citations-since" style="padding:6px 0;text-align:right;"></td></tr><tr style="background:#fff;"><td style="padding:6px 0;">h-index</td><td id="gs-h-all" style="padding:6px 0;text-align:right;font-weight:bold;color:#1a73e8;"></td><td id="gs-h-since" style="padding:6px 0;text-align:right;"></td></tr><tr><td style="padding:6px 0;">i10-index</td><td id="gs-i10-all" style="padding:6px 0;text-align:right;font-weight:bold;color:#188038;"></td><td id="gs-i10-since" style="padding:6px 0;text-align:right;"></td></tr></table><div style="margin-top:10px;font-size:11px;color:#5f6368;text-align:right;">Source: Google Scholar</div></div>`;
                            $('#widgetCodeContainer').text(widgetCode);
                        } else if (result.index_type == 'Index Copernicus' && result.valid) {
                            $('#gs-index-previewer').hide();
                            $('#ici-index-previewer').show();
                            $('#ici-latest-value').text(result.latest.value);
                            $('#ici-latest-year').text('(' + result.latest.year + ')');
                            const widgetCode = `<div class="ojstat-widget-div id="ici-widget" data-ow-apex="false" data-ow-gchart="false" data-ow-category="index-copernicus" style="border:1px solid #fde293;border-radius:8px;padding:14px;max-width:340px;font-family:Arial,Helvetica,sans-serif;background:#fffbea;"><div style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#b45309;">Index Copernicus Value (ICV)</div><div style="font-size:13px;color:#3c4043;"><div><strong>Latest ICV:</strong> <span id="ici-latest-value"></span> <span id="ici-latest-year" style="color:#6b7280;"></span></div></div></div>`;
                            $('#widgetCodeContainer').text(widgetCode);
                        } else if(result.index_type == 'Google Scholar' && result.account_type == 'journal'){
                            $('#gs-index-previewer').hide();
                            $('#ici-index-previewer').hide();
                            const options = {
                                chart: {
                                    type: 'bar',
                                    height: 320,
                                    toolbar: {show:false},
                                    zoom: {enabled: false}
                                },
                                series: [
                                    {name: 'H5-index', data:result.h5index},
                                    {name: 'H5-median', data:result.h5median},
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
                                    hover:{
                                        size:7
                                    }
                                },
                                legend: {
                                    position: 'top',
                                    horizontalAlign: 'right'
                                },
                                tooltip:{
                                    shared:true,
                                    intersect: false
                                },
                                grid:{
                                    strokeDashArray:4
                                },
                                title:{
                                    text: 'Google Scholar',
                                    align: 'left'
                                }
                            };
                            const chart = new ApexCharts(document.querySelector("#gs_index_previewer_two"), options);
                            chart.render();
                            const widgetCode = `<div class="ojstat-widget-div" data-ow-apex="true" data-ow-gchart="false" data-ow-range="" data-ow-category="gscholar-apex" data-ow-style="bar" id="gs-widget"></div>`;
                            $('#widgetCodeContainer').text(widgetCode);
                        }
                    }
                });
            }
        })
    });
</script>