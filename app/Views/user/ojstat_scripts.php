<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Generate OJStat Scripts</h3>
                    <p class="small text-muted"><em>This page generates scripts that link your OJS journal with OJStat.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">OJStat Link</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <p>OJStat has two script tags to put in the header of your OJS, one is required, while the other is optional.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header bg-dark text-light">
                            <h5 class="card-title">OJStat Main Link Generator <span class="text-danger fw-bold">Required</span></h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <select id="journal-select" class="form-control">
                                    <option value="none">---Select Journal---</option>
                                    <?php
                                    foreach ($data['user_journals']['journals'] as $journal) {
                                        echo "<option value='{$journal['web_siteid']}'>{$journal['web_name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3" id="script-container">
                                <p class="small">Your script tag will appear here.</p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-dark btn-sm" id="copy-tag" disabled>Copy Tag</button>
                        </div>
                    </div>
                    <p class="mt-2 small text-muted">This script tag is <b>required</b> because it functions to track and send tracking data to OJStat. Without this script tag, your OJS statistic cannot be tracked and recorded.</p>
                    <hr class="custom-hr-default bg-secondary">
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header bg-success text-light">
                            <h5 class="card-title">OJStat Widgets Link Generator <span class="text-warning fw-bold">Optional</span></h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <select id="journal-select-2" class="form-control">
                                    <option value="none">---Select Journal---</option>
                                    <?php
                                    foreach ($data['user_journals']['journals'] as $journal) {
                                        echo "<option value='{$journal['web_siteid']}'>{$journal['web_name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3" id="script-container-2">
                                <p class="small">Your script tag will appear here.</p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-dark btn-sm" id="copy-tag-2" disabled>Copy Tag</button>
                        </div>
                    </div>
                    <p class="mt-2 small text-muted">Not all users want to display widgets like online visitors, charts, etc. on their OJS. They can just put a link to the OJStat Report of their journal. If you want to use OJStat widgets, you <em><strong>must</strong></em> put this widget script tag in your header, <strong> right below the main OJStat script tag</strong>.</p>
                    <hr class="custom-hr-default bg-success">
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {
        $('#ojstatScriptsPgUrl').addClass('active');
        $('#journal-select').on('change', function() {
            const siteId = $(this).val();
            const $container = $('#script-container');
            const $copyBtn = $('#copy-tag');

            if (siteId === "none" || siteId === "") {
                $copyBtn.prop('disabled', true);
                $container.text('Your script tag will appear here.');
            } else {
                $copyBtn.prop('disabled', false);
                const baseUrl = "<?= base_url() ?>";

                const generatedCode = `<script src="${baseUrl}/public/script/ojstat_script.js?ojstatsiteid=${siteId}"><\/script>`;

                $container.text(generatedCode);
            }
        });

        $('#journal-select-2').on('change', function() {
            const siteId = $(this).val();
            const $container = $('#script-container-2');
            const $copyBtn = $('#copy-tag-2');

            if (siteId === "none" || siteId === "") {
                $copyBtn.prop('disabled', true);
                $container.text('Your script tag will appear here.');
            } else {
                $copyBtn.prop('disabled', false);
                const baseUrl = "<?= base_url() ?>";

                const generatedCode = `<script src="${baseUrl}/public/script/ojstat_widget.js?ojstatsiteid=${siteId}"><\/script>`;

                $container.text(generatedCode);
            }
        });

        $('#copy-tag').on('click', function() {
            const textToCopy = $('#script-container').text();
            navigator.clipboard.writeText(textToCopy).then(function() {
                Swal.fire({
                    icon: 'success',
                    text: 'OJStat main link copied to clipboard'
                });
            });
        });

        $('#copy-tag-2').on('click', function() {
            const textToCopy = $('#script-container-2').text();
            navigator.clipboard.writeText(textToCopy).then(function() {
                Swal.fire({
                    icon: 'success',
                    text: 'OJStat widget link copied to clipboard'
                });
            });
        });
    });
</script>