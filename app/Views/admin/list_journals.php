<?php

use System\Libraries\Flasher;

Flasher::flash();

?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">Journals</h3>
                    <p class="small text-muted">This page lists all registered journals.</p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/admin">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Journals</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="card-title">Journal List</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-warning">
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Title</th>
                                            <th>P-ISSN</th>
                                            <th>E-ISSN</th>
                                            <th>Manager</th>
                                            <th class='text-center'>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(empty($data['journals'])) {
                                            echo "<tr class='table-danger'><td colspan='6'>Please add a journal first.</td></tr>";
                                        } else {
                                            $no = 1;
                                            foreach ($data['journals'] as $web) {
                                                echo "<tr>";
                                                echo "<td>";
                                                echo $no++;
                                                echo "<td>";
                                                echo $web['web_name'];
                                                echo "<td>";
                                                echo $web['web_pissn'];
                                                echo "<td>";
                                                echo $web['web_eissn'];
                                                echo "<td>";
                                                echo $web['web_manager'];
                                                echo "<td class='text-center'>";
                                                $edit_journal_url = base_url() . '/admin/edit_journal/' . $web['web_id'];
                                                echo "<a href = '$edit_journal_url' class='btn btn-warning btn-sm'><i class='bi bi-pencil-square'></i></a> ";
                                                echo "<button class = 'btn btn-danger btn-sm delete-btn' data-id='{$web['web_id']}'>
                                                    <i class='bi bi-trash'></i>
                                                    </button>";
                                                echo "</td>";
                                                echo "</tr>";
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
        $('#journalLinks').addClass('menu-open');
        $('#listJournalsPgUrl').addClass('active');

        $('.delete-btn').click(function() {
            const id = $(this).data('id');
            const row = $(this).closest('tr');
            Swal.fire({
                title: 'Delete Journal',
                text: 'Are you sure to delete all data of this journal?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return jQuery.ajax({
                        url: "<?= base_url() . '/admin/delete_journal' ?>",
                        type: 'POST',
                        data: {
                            id: id,
                            command: 'delete_journal'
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
                            'Journal deleted',
                            'Journal has been deleted',
                            'success'
                        );
                        row.fadeOut(400, function() {
                            $(this).remove();
                        });
                    }
                } else {
                    Swal.fire(
                        'Cancelled',
                        'Journal has not been deleted',
                        'error'
                    )
                }
            });
        });
    });
</script>