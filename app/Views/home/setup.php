<?php

?>
<main>
    <div class="container">
        <div class="row mt-4 mb-3">
            <div class="col-12">
                <h1>OJStat SETUP</h1>
                <hr class="custom-hr-default bg-dark">
                <div class="alert alert-secondary" role="alert">
                    <p>Your OJStat is now in setup mode. If this is the first time you install OJStat, please proceed with the installation process. If you have already installed OJStat version 0.1.3 (or 1.3) and is upgrading to OJStat version 0.1.4, (or 1.4), please proceed with the installation and continue to the upgrade process. If you have already installed OJStat version 0.1.4, (or 1.4), please skip this setup and change the <code>OJSTAT_SETUP</code> in the configuration file to <code>false</code>.</p>
                </div>
            </div>
        </div>
        <div class="row mb-3 bg-white rounded p-3" id="ojstat_install">
            <div class="col-sm-12 col-md-8 col-lg-8">
                <h2>Instructions</h2>
                <p class="small">The installation process includes steps 1-3, while the upgrading process continues to steps 4-6:</p>
                <ol class="small">
                    <li>Tables creation</li>
                    <li>Fields creation</li>
                    <li>Administrator account</li>
                    <li>Old tables and fields removal</li>
                    <li>Data synchronization</li>
                    <li>Finalizations</li>
                </ol>
                <p class="small text-pink">Please make sure that you have provided the necessary database credentials and configuration details in the configuration file (<code>config/Config.php</code>).</p>
                <p class="small">Now, please proceed with the steps sequentially and observe the setup log. The check icon <i class="bi bi-check text-success"></i> or info icon <i class="bi bi-info text-info"></i> indicates a successful step completion.</p>
                <ul class="nav nav-tabs" id="installationTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="ins-step1-tab" data-bs-toggle="tab" data-bs-target="#ins-step1" type="button" role="tab" aria-controls="ins-step1" aria-selected="true">Step 1: Tables creation</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ins-step2-tab" data-bs-toggle="tab" data-bs-target="#ins-step2" type="button" role="tab" aria-controls="ins-step2" aria-selected="false">Step 2: Fields creation</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ins-step3-tab" data-bs-toggle="tab" data-bs-target="#ins-step3" type="button" role="tab" aria-controls="ins-step3" aria-selected="false">Step 3: Administrator account</button>
                    </li>
                </ul>
                <div class="tab-content" id="installTabContent">
                    <div class="tab-pane fade show active p-3" id="ins-step1" role="tabpanel" aria-labelledby="ins-step1-tab">
                        <button class="btn btn-dark btn-sm mb-3" id="create-table">Create Tables</button>
                    </div>
                    <div class="tab-pane fade p-3" id="ins-step2" role="tabpanel" aria-labelledby="ins-step2-tab">
                        <button class="btn btn-dark btn-sm mb-3" id="create-field">Create Fields</button>
                    </div>
                    <div class="tab-pane fade p-3" id="ins-step3" role="tabpanel" aria-labelledby="ins-step3-tab">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                                <div class="form-group mb-3">
                                    <label for="admin_userfullname" class="form-label small">Administrator Full Name:</label>
                                    <input type="text" class="form-control form-control-sm" id="admin_userfullname" placeholder="Enter administrator full name">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="admin_email" class="form-label small">Administrator Email:</label>
                                    <input type="text" class="form-control form-control-sm" id="admin_email" placeholder="Enter administrator email">
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                                <div class="form-group mb-3">
                                    <label for="admin_username" class="form-label small">Administrator Username:</label>
                                    <input type="text" class="form-control form-control-sm" id="admin_username" placeholder="Enter administrator username">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="admin_password" class="form-label small">Administrator Password:</label>
                                    <input type="password" class="form-control form-control-sm" id="admin_password" placeholder="Enter administrator password">
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-dark btn-sm" id="create-admin">Create Administrator</button>
                    </div>
                </div>
                <hr class="custom-hr-default bg-dark">
                <ul class="nav nav-tabs" id="upgradeTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="ins-step4-tab" data-bs-toggle="tab" data-bs-target="#ins-step4" type="button" role="tab" aria-controls="ins-step4" aria-selected="true">Step 4: Old tables and fields removal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ins-step5-tab" data-bs-toggle="tab" data-bs-target="#ins-step5" type="button" role="tab" aria-controls="ins-step5" aria-selected="false">Step 5: Data synchronization</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ins-step6-tab" data-bs-toggle="tab" data-bs-target="#ins-step6" type="button" role="tab" aria-controls="ins-step6" aria-selected="false">Step 6: Finalizations</button>
                    </li>
                </ul>
                <div class="tab-content" id="upgradeTabContent">
                    <div class="tab-pane fade show active p-3" id="ins-step4" role="tabpanel" aria-labelledby="ins-step4-tab">
                        <button class="btn btn-dark btn-sm mb-3" id="remove-old-tables">Remove Old Tables and Fields</button>
                    </div>
                    <div class="tab-pane fade p-3" id="ins-step5" role="tabpanel" aria-labelledby="ins-step5-tab">
                        <p>Please be aware that synchronizing journal data may take a lot of time and resource, based on the data amount. Avoid synchronizing journal data in one run. Gradual synchronization is preferred. Please check the remaining data amount to sync.</p>
                        <button class="btn btn-dark btn-sm mb-3" id="get-data-to-sync">Check Data to Sync ( <span id="sync-data-num"></span> )</button>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Enter the number of data to sync" aria-label="Recipient's username" aria-describedby="data-sync" id="data-to-sync" />
                            <button class="btn btn-dark" type="button" id="init-data-sync">Sync Data</button>
                        </div>

                    </div>
                    <div class="tab-pane fade p-3" id="ins-step6" role="tabpanel" aria-labelledby="ins-step6-tab">
                        <p>In the OJStat version 0.1.3 (or 1.3), there are errors in the country code that need to be corrected. Thus, in this last step, before reindexing the data, you need to fix the country code. However, if you are using OJStat version 0.1.4 (or 1.4), this is unnecessary.</p>
                        <button class="btn btn-dark btn-sm" id="fix-country-code">Fix Country Code</button>
                        <button class="btn btn-dark btn-sm" id="reindex-tables">Finalize Installation (Reindexing)</button>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 col-lg-4">
                <h2>Setup Log:</h2>
                <div class="small" id="instal-logs"></div>
            </div>
            <div class="alert alert-warning">
                <strong>Important:</strong> After completing the setup process, please remember to change the <code>OJSTAT_SETUP</code> constant in the configuration file (<code>config/Config.php</code>) to <code>false</code> to disable the setup mode.
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function() {

        $('#create-table').click(async function() {
            const tables = [{
                    name: 'stat_users',
                    key: 'userid',
                    nick: 'Users table'
                },
                {
                    name: 'stat_config',
                    key: 'configid',
                    nick: 'Config table'
                },
                {
                    name: 'stat_webs',
                    key: 'web_id',
                    nick: 'Webs table'
                },
                {
                    name: 'stat_pageviews',
                    key: 'pv_id',
                    nick: 'Pageviews table'
                }
            ];

            const consolelog = $('#instal-logs');
            consolelog.empty();
            $(this).prop('disabled', true);

            const create_table_url = "<?= base_url() . '/setup/create_table'; ?>";
            consolelog.append('Starting table creation...<br>');

            for (const table of tables) {
                try {
                    const response = await jQuery.ajax({
                        url: create_table_url,
                        type: 'POST',
                        data: {
                            tableName: table.name,
                            tableKey: table.key,
                            tableNick: table.nick
                        },
                        dataType: 'json'
                    });

                    if (response.error === 0) {
                        consolelog.append(response.message + '<br>');
                    } else {
                        consolelog.append(response.message + '<br>');
                    }
                } catch (error) {
                    consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error creating table ${table.name}: ${error.message}<br>`);
                }
            }
            $(this).prop('disabled', false);
        });


        $('#create-field').click(async function() {
            const fields = [{
                    tablename: 'stat_users',
                    fields: [{
                            name: 'username',
                            type: 'VARCHAR(50)'
                        },
                        {
                            name: 'userpass',
                            type: 'TEXT'
                        },
                        {
                            name: 'userrole',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'roleid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'userstatus',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'user_fullname',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'user_img_url',
                            type: 'TEXT'
                        },
                        {
                            name: 'user_email',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'user_link',
                            type: 'TEXT'
                        },
                        {
                            name: 'user_desc',
                            type: 'TEXT'
                        }
                    ]
                },
                {
                    tablename: 'stat_webs',
                    fields: [{
                            name: 'web_siteid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'roleid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'web_name',
                            type: 'TEXT'
                        },
                        {
                            name: 'web_url',
                            type: 'TEXT'
                        },
                        {
                            name: 'web_img',
                            type: 'TEXT'
                        },
                        {
                            name: 'web_desc',
                            type: 'TEXT'
                        },
                        {
                            name: 'web_pissn',
                            type: 'VARCHAR(15)'
                        },
                        {
                            name: 'web_eissn',
                            type: 'VARCHAR(15)'
                        },
                        {
                            name: 'web_ici',
                            type: 'VARCHAR(50)'
                        },
                        {
                            name: 'web_scimago',
                            type: 'VARCHAR(50)'
                        },
                        {
                            name: 'web_gscholarid',
                            type: 'VARCHAR(50)'
                        }
                    ]
                },
                {
                    tablename: 'stat_pageviews',
                    fields: [{
                            name: 'pv_siteid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'pv_pagetitle',
                            type: 'TEXT'
                        },
                        {
                            name: 'pv_ip',
                            type: 'VARCHAR(50)'
                        },
                        {
                            name: 'pv_country',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_countrycode',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'pv_date',
                            type: 'DATE'
                        },
                        {
                            name: 'pv_time',
                            type: 'TIME'
                        },
                        {
                            name: 'pv_region',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_city',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_browser',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_os',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_device',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_ref',
                            type: 'TEXT'
                        },
                        {
                            name: 'pv_ref_dom',
                            type: 'TEXT'
                        },
                        {
                            name: 'pv_ref_name',
                            type: 'VARCHAR(50)'
                        },
                        {
                            name: 'pv_ipkey',
                            type: 'VARCHAR(150)'
                        },
                        {
                            name: 'pv_duration',
                            type: 'INT(11)'
                        },
                        {
                            name: 'pv_isp',
                            type: 'VARCHAR(150)'
                        }
                    ]
                },
                {
                    tablename: 'stat_config',
                    fields: [{
                            name: 'siteid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'roleid',
                            type: 'INT(11)'
                        },
                        {
                            name: 'config_gs',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_ici',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_scimago',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_vistat',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_uniquevis',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_country',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_pageview',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_domain',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_system',
                            type: 'VARCHAR(10)'
                        },
                        {
                            name: 'config_api_key',
                            type: 'TEXT'
                        },
                        {
                            name: 'config_gs_type',
                            type: 'VARCHAR(10)'
                        }
                    ]
                }
            ];
            // Similar implementation for field creation
            const consolelog = $('#instal-logs');
            const create_fields_url = "<?= base_url() . '/setup/create_field'; ?>";
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting fields creation...<br>');

            for (const table of fields) {
                for (const field of table.fields) {
                    try {
                        const response = await jQuery.ajax({
                            url: create_fields_url,
                            type: 'POST',
                            data: {
                                tableName: table.tablename,
                                fieldName: field.name,
                                fieldType: field.type,
                                command: 'create_field'
                            },
                            dataType: 'json'
                        });

                        if (response.error === 0) {
                            consolelog.append(response.message + '<br>');
                        } else {
                            consolelog.append(response.message + '<br>');
                        }
                    } catch (error) {
                        consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error creating field ${field.name} in table ${table.tablename}: ${error.message}<br>`);
                    }
                }
            }
            $(this).prop('disabled', false);
        });

        $('#create-admin').click(async function() {
            const adminFullName = $('#admin_userfullname').val().trim();
            const adminUsername = $('#admin_username').val().trim();
            const adminPassword = $('#admin_password').val().trim();
            const adminEmail = $('#admin_email').val().trim();

            if(adminFullName === '' || adminUsername === '' || adminPassword === '' || adminEmail === '') {
                alert('Please fill in all administrator account fields.');
                return;
            }

            const create_admin_url = "<?= base_url() . '/setup/create_admin'; ?>";
            const consolelog = $('#instal-logs');
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting admin account creation...<br>');

            try {
                const response = await jQuery.ajax({
                    url: create_admin_url,
                    type: 'POST',
                    data: {
                        fullname: adminFullName,
                        username: adminUsername,
                        password: adminPassword,
                        email: adminEmail,
                        command: 'create_admin'
                    },
                    dataType: 'json'
                });

                if (response.error === 0) {
                    consolelog.append(response.message + '<br>');
                } else {
                    consolelog.append(response.message + '<br>');
                }
            } catch (error) {
                consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error creating administrator account: ${error.message}<br>`);
            }
            $(this).prop('disabled', false);
        });

        $('#remove-old-tables').click(async function() {
            const tabfields_to_remove = [{
                    table: 'stat_webs',
                    fields: ['web_cf', 'web_mora']
                },
                {
                    table: 'stat_config',
                    fields: ['config_cf', 'config_mora']
                },
                {
                    table: 'stat_pageviews',
                    fields: ['pv_lat', 'pv_long', 'pv_vistime']
                }
            ];
            const consolelog = $('#instal-logs');
            const remove_old_tables_url = "<?= base_url() . '/setup/remove_old_tables'; ?>";
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting old tables and fields removal...<br>');

            for (const table of tabfields_to_remove) {
                for (const field of table.fields) {
                    try {
                        const response = await jQuery.ajax({
                            url: remove_old_tables_url,
                            type: 'POST',
                            data: {
                                tableName: table.table,
                                fieldName: field,
                                command: 'remove_old_fields'
                            },
                            dataType: 'json'
                        });
                        if (response.error === 0) {
                            consolelog.append(response.message + '<br>');
                        } else {
                            consolelog.append(response.message + '<br>');
                        }
                    } catch (error) {
                        consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error removing old field ${field} from table ${table.table}: ${error.message}<br>`);
                    }
                }
            }
            $(this).prop('disabled', false);
        });

        $('#get-data-to-sync').click(function() {
            const sync_data_span = $('#sync-data-num');
            const get_data_sync_url = "<?= base_url() . '/setup/count_data_to_sync'; ?>";
            $(this).prop('disabled', true);
            sync_data_span.empty();
            jQuery.ajax({
                url: get_data_sync_url,
                type: 'POST',
                data: {
                    command: 'get_data_num'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.error === 0) {
                        sync_data_span.text(response.data_size);
                    } else {
                        sync_data_span.text('Error retrieving data number');
                    }
                    $('#get-data-to-sync').prop('disabled', false);
                },
                error: function() {
                    sync_data_span.text('Error retrieving data number');
                    $('#get-data-to-sync').prop('disabled', false);
                }
            });
        });

        $('#init-data-sync').click(async function() {
            const data_to_sync = $('#data-to-sync').val();
            if (data_to_sync === '' || isNaN(data_to_sync) || parseInt(data_to_sync) <= 0) {
                alert('Please enter a valid number of data to sync.');
                return;
            }
            const consolelog = $('#instal-logs');
            const init_data_sync_url = "<?= base_url() . '/setup/init_data_sync'; ?>";
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting data synchronization...<br>');
            try {
                const response = await jQuery.ajax({
                    url: init_data_sync_url,
                    type: 'POST',
                    data: {
                        data_size: data_to_sync,
                        command: 'init_data_sync'
                    },
                    dataType: 'json'
                });
                if (response.error === 0) {
                    consolelog.append(response.message + '<br>');
                    const data = response.data;
                    // console.log(data);
                    for (const item of data) {
                        sync_data(item);
                    }
                } else {
                    consolelog.append(response.message + '<br>');
                }
            } catch (error) {
                consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error during data synchronization: ${error.message}<br>`);
            }
            $(this).prop('disabled', false);
        });

        async function sync_data(data) {
            const sync_data_url = "<?= base_url() . '/setup/sync_data'; ?>";
            const consolelog = $('#instal-logs');
            try {
                const response = await jQuery.ajax({
                    url: sync_data_url,
                    type: 'POST',
                    data: {
                        data_item: data,
                        command: 'sync_data_item'
                    },
                    dataType: 'json'
                });
                if (response.error === 0) {
                    consolelog.append(response.message + '<br>');
                } else {
                    consolelog.append(response.message + '<br>');
                }
            } catch (error) {
                consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error syncing data item: ${error.message}<br>`);
            }
        }

        $('#fix-country-code').click(async function() {
            const consolelog = $('#instal-logs');
            const fix_country_code_url = "<?= base_url() . '/setup/fix_country_code'; ?>";
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting country code fixing...<br>');
            try {
                const response = await jQuery.ajax({
                    url: fix_country_code_url,
                    type: 'POST',
                    data: {
                        command: 'fix_country_code'
                    },
                    dataType: 'json'
                });
                if (response.error === 0) {
                    consolelog.append(response.message + '<br>');
                } else {
                    consolelog.append(response.message + '<br>');
                }
            } catch (error) {
                console.log(error);
            }
            $(this).prop('disabled', false);
        });

        $('#reindex-tables').click(async function() {
            const tables = [{
                    name: 'stat_users',
                    key: 'userid',
                    nick: 'Users table'
                },
                {
                    name: 'stat_config',
                    key: 'configid',
                    nick: 'Config table'
                },
                {
                    name: 'stat_webs',
                    key: 'web_id',
                    nick: 'Webs table'
                },
                {
                    name: 'stat_pageviews',
                    key: 'pv_id',
                    nick: 'Pageviews table'
                }
            ];
            const consolelog = $('#instal-logs');
            const reindex_tables_url = "<?= base_url() . '/setup/reindex_tables'; ?>";
            $(this).prop('disabled', true);
            consolelog.empty();
            consolelog.append('Starting reindexing tables...<br>');
            for (const table of tables) {
                try {
                    const response = await jQuery.ajax({
                        url: reindex_tables_url,
                        type: 'POST',
                        data: {
                            tableName: table.name,
                            tableKey: table.key,
                            tableNick: table.nick,
                            command: 'reindex_tables'
                        },
                        dataType: 'json'
                    });

                    if (response.error === 0) {
                        consolelog.append(response.message + '<br>');
                    } else {
                        consolelog.append(response.message + '<br>');
                    }
                } catch (error) {
                    consolelog.append(`<i class='bi bi-exclamation text-danger'></i> Error reindexing table ${table.name}: ${error.message}<br>`);
                }
            }
            $(this).prop('disabled', false);
        });
    });
</script>