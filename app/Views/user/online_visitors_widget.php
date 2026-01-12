<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3>Online Visitors Widget</h3>
                    <p class="small text-muted"><em>This page generates online visitor widget code.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Online Visitors Widget</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-success text-light">
                            <h5>How the widget looks like?</h5>
                        </div>
                        <div class="card-body">
                            
                            <div style="padding: 10px; margin-bottom: 15px; border-left: 3px solid #007ab2; background: #d8e2e7ff; font-family: sans-serif;">
                                <span style="display: block; font-size: 12px; font-weight: bold; color: #333; margin-bottom: 5px;">
                                    ONLINE VISITORS: <span id="owOnlineVisitor">003</span>
                                </span>
                            </div>
                            
                        </div>
                        <div class="card-footer">
                            <code id="widgetDiv"></code>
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
        $('#onlineVisitorsWidgetPgUrl').addClass('active');
        const widgetDiv = `
        <div class="ojstat-widget-div"
        data-ow-apex="false" 
        data-ow-gchart="false"
        data-ow-category="onlinevisitor"
        data-ow-range="none"
        data-ow-style="none"
        style="padding: 10px; margin-bottom: 15px; border-left: 3px solid #007ab2; background: #d8e2e7ff; font-family: sans-serif;">
        <span style="display: block; font-size: 12px; font-weight: bold; color: #333; margin-bottom: 5px;">
        ONLINE VISITORS: <span id="owOnlineVisitor"></span>
        </span>
        </div>
        `;
        $('#widgetDiv').text(widgetDiv)

    })
</script>