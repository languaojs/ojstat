<?php

use System\Libraries\Flasher;
use Config\Config;

Flasher::flash();

?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">List Users</h3>
                    <p class="small text-muted"><em>This page lists all registered users or journal managers.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Users</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Registered Users (only user can edit their profiles)</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-warning">
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th class='text-center'>Role ID</th>
                                            <th class='text-center'>Status</th>
                                            <th class='text-center'>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(empty($data['users'])) {
                                            echo "<tr class='table-danger'><td colspan='6'>Please add a user first.</td></tr>";
                                        } else {
                                            $no = 1;
                                            foreach ($data['users'] as $user) {
                                                echo '<tr>';
                                                echo '<td>';
                                                echo $no++;
                                                echo '<td>';
                                                echo $user['user_fullname'] . ' (' . $user['userstatus'] . ' ' . $user['userrole'] . ')';
                                                echo '<td>';
                                                echo $user['user_email'];
                                                echo "<td class='text-center'>";
                                                echo $user['roleid'];
                                                
                                                echo "<td class='text-center'>";
                                                if ($user['userstatus'] == 'active') {
                                                    $newstatus = 'inactive';
                                                    $label = 'Deactivate';
                                                } else {
                                                    $newstatus = 'active';
                                                    $label = 'Activate';
                                                }
                                                echo "<button class='btn btn-sm btn-default change-user-status' data-id='{$user['userid']}' data-status='{$newstatus}'>{$label}</button>";
                                                echo "<td class='text-center'>";
                                                if($user['user_journal'] == 0) {
                                                    echo "<button class='btn btn-sm btn-danger delete-user' data-id='{$user['userid']}'><i class='bi bi-trash'></i></button>";
                                                } else {
                                                    echo "<button class='btn btn-danger btn-sm no-delete'><i class='bi bi-trash'></i></button>";
                                                }
                                                echo '<td>';
                                                echo '</td>';
                                                echo '</tr>';
                                            }
                                        }
                                        ?>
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
        $('#userLinks').addClass('menu-open');
        $('#listUsersPgUrl').addClass('active');

        $('.change-user-status').click(function() {
            const id = $(this).data('id');
            const status = $(this).data('status');
            Swal.fire({
                title: 'Change User Status',
                text: 'Are you sure to change user status?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return jQuery.ajax({
                        url: "<?= Config::getBaseUrl() . '/admin/change_user_status' ?>",
                        type: 'POST',
                        data: {
                            id: id,
                            status: status,
                            command: 'change_user_status'
                        }
                    }).done(function(response) {
                        return response;
                    }).fail(function() {
                        Swal.showValidationMessage('Request failed!');
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value.trim() === 'success') {
                        Swal.fire(
                            'Status changed',
                            'User status has been changed',
                            'success'
                        );
                    }
                } else {
                    Swal.fire(
                        'Cancelled',
                        'User status has not been changed',
                        'error'
                    )
                }
            });
        });

        $('.delete-user').click(function() {
            const id = $(this).data('id');
            const img = $(this).data('img');
            const row = $(this).closest('tr');
            Swal.fire({
                title: 'Delete User',
                text: 'Are you sure to delete this user?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085dd',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return jQuery.ajax({
                        url: "<?= Config::getBaseUrl() . '/admin/delete_user' ?>",
                        type: 'POST',
                        data: {
                            id: id,
                            img: img,
                            command: 'delete_user'
                        }
                    }).done(function(response) {
                        return response;
                    }).fail(function() {
                        Swal.showValidationMessage('Request failed!');
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value.trim() === 'success') {
                        Swal.fire(
                            'User deleted',
                            'User has been deleted',
                            'success'
                        );
                        row.fadeOut(400, function() {
                            $(this).remove();
                        });
                    }
                } else {
                    Swal.fire(
                        'Cancelled',
                        'User has not been deleted',
                        'error'
                    )
                }
            });
        });
        $('.no-delete').click(function(){
            Swal.fire({
                title: 'User deletion prohibited',
                text: 'This user still manages a journal',
                icon: 'error'
            });
        });
    });
</script>