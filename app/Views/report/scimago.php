<main class="container">
    <div class="row mt-5">
        <div class="col-12 printArea">
            <div class="row mb-3">
                <div class="col-sm-8 col-md-8 col-lg-8 col-xl-8">
                    <h3><?= $data['web']['web_name'] ?></h3>
                    <p>P-ISSN: <?= $data['web']['web_pissn'] ?> E-ISSN: <?= $data['web']['web_eissn'] ?> <br> <span class="small"> <i class="bi bi-link-45deg"></i> <a href="<?= $data['web']['web_url'] ?>" class="link-secondary text-decoration-none" target="_blank"><?= $data['web']['web_url'] ?></a></span></p>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 text-sm-end">
                    <img src="<?= get_media($data['web']['web_img']) ?>" class="img-thumbnail" width="35%" alt="">
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <h1 class="display-3 fw-bold">SJR: <span id="sjr"></span></h1>
                    <img class="img-thumbnail" id="sjr-img">
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function(){
        $('#metricsLinks').addClass('active');
        $('#scimagoPageUrl').addClass('active');
        const siteid = <?= $data['web']['web_siteid'] ?>;
        const scimagoDataUrl = "<?= base_url() . '/report/get_scimago_data' ?>";
        jQuery.ajax({
            url: scimagoDataUrl,
            type: 'POST',
            dataType:'json',
            data:{
                siteid: siteid,
                command: 'get_scimago_data'
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading data...',
                    text: 'Fetching Scimago data...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(data){
                console.log(data);
                $('#sjr').html(data.sjr);
                $('#sjr-img').attr('src', data.img);
            },
            error: function() {
                Swal.fire({
                    title: 'Failed',
                    text: 'Unable to fetch data.',
                    icon: 'error'
                });
            },
            complete: function() {
                Swal.close();
            }
        });
    });
</script>