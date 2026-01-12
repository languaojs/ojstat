<?php 
use Config\Config;
use App\Libraries\Assets;
$footer_js = Assets::loadJsAssets($pdata['assets']['source'], $pdata['assets']['footer_js']);
?>
<div id="divider" class=" my-3"></div>
<!-- View ends here -->
</main>
<footer class="bg-body-tertiary text-muted py-3 border-top app-footer">
    <div class="container mb-2">
        <div class="row mt-3 small">
            <div class="col-sm-12 col-md-4">
                <p class="small">Copyright © <?= date('Y'); ?> <?= app_name(); ?>. All rights reserved.</p>
                <hr class="custom-hr-default bg-dark">
            </div>
            <div class="col-sm-12 col-md-4 small">
                <i class="bi bi-house"></i> <?= Config::getSiteInfo()['site_address'] ?><br>
                <i class="bi bi-telephone"></i>  <?= Config::getSiteInfo()['site_phone'] ?><br>
                <i class="bi bi-envelope-at"></i> <?= Config::getSiteInfo()['site_email'] ?>
            </div>
            <div class="col-sm-12 col-md-4 small">
                <a href="https://www.ojstat.eu.org" class="text-decoration-none" target="_blank">About OJStat</a>
            </div>
        </div>
    </div>
</footer>

<?php
if($pdata['logged']==true) {
    echo "</div>";
}
foreach ($footer_js as $js) {
    echo $js;
}
?>
<script>
    const logoutUrl = "<?=  Config::getBaseUrl() . '/account/logout'?>";
    $('#logoutBtn').click(function() {
        Swal.fire({
            title: 'Logout?',
            text: 'You will be logged out from this session',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Logout',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = logoutUrl;
            }
        });
    });
</script>
</body>

</html>