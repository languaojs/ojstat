<?php

namespace App\Libraries;

use Config\Config;

class Assets
{

    private string $baseUrl;
    private string $localCssPath;
    private string $localJsPath;

    public function __construct()
    {
        $this->baseUrl = Config::getBaseUrl();
        $this->localCssPath = $this->baseUrl . '/public/assets/css/';
        $this->localJsPath = $this->baseUrl . '/public/assets/js/';
    }

    //First, register CSS and JS assets.
    protected static function registered_css()
    {
        return [
            'bootstrap' => [
                'local' => 'bootstrap.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css'
            ],
            'jquery-ui' => [
                'local' => 'jquery-ui.min.css',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css'
            ],
            'jquery-ui-theme' => [
                'local' => 'jquery-ui.theme.css',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/theme.min.css'
            ],
            'datatables' => [
                'local' => 'datatables.min.css',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/jquery.dataTables.min.css'
            ],
            'viper' => [
                'local' => 'Viper.css',
            ],
            'aos' => [
                'local' => 'aos.css',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css'
            ],
            'bootstrap-icons' => [
                'local' => 'bootstrap-icons.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.12.1/font/bootstrap-icons.min.css'
            ],
            'swal' => [
                'local' => 'sweetalert2.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@11.26.17/dist/sweetalert2.min.css'
            ],
            'summernote' => [
                'local' => 'summernote-bs5.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css'
            ],
            'apex'=>[
                'local'=>'apexcharts.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css'
            ],
            'jsvectormap' => [
                'local' => 'jsvectormap.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css'
            ],
            'overlayscrollbars' => [
                'local' => 'overlayscrollbars.min.css',
                'cdn' => 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css'
            ],
            'admin' => [
                'local' => 'adminlte.min.css',
                'cdn' => 'none'
            ]
        ];
    }

    protected static function registered_js()
    {
        return [
            'bootstrap' => [
                'local' => 'bootstrap.min.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js'
            ],
            'jquery' => [
                'local' => 'jquery.min.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js'
            ],
            'jquery-ui' => [
                'local' => 'jquery-ui.min.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js'
            ],
            'datatables' => [
                'local' => 'datatables.min.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js'
            ],
            'viper' => [
                'local' => 'Viper.js',
            ],
            'aos' => [
                'local' => 'aos.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js'
            ],
            'popper' => [
                'local' => 'popper.min.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js'
            ],
            'printer' => [
                'local' => 'printThis.js',
            ],
            'datatables-button' => [
                'local' => 'datatables-button.js',
                'cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/datatables-buttons/3.2.0/js/dataTables.buttons.min.js'
            ],
            'datatables-jszip' => [
                'local' => 'datatables-jszip.js',
            ],
            'datatables-buttons_html5' => [
                'local' => 'datatables-buttons_html5.js'
            ],
            'datatables-pdfmake' => [
                'local' => 'datatables-pdfmake.js'
            ],
            'datatables-vfs_fonts' => [
                'local' => 'datatables-vfs_fonts.js'
            ],
            'datatables-buttons_print' => [
                'local' => 'datatables-buttons_print.js'
            ],
            'swal' => [
                'local' => 'sweetalert2.all.min.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@11.26.17/dist/sweetalert2.all.min.js'
            ],
            'summernote' => [
                'local' => 'summernote-bs5.min.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js'
            ],
            'apex'=>[
                'local'=>'apexcharts.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js'
            ],
            'jsvectormap' => [
                'local' => 'jsvectormap.min.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js'
            ],
            'overlayscrollbars' => [
                'local' => 'overlayscrollbars.browser.es6.min.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js'
            ],
            'sortable' => [
                'local' => 'Sortable.min.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js'
            ],
            'admin' => [
                'local' => 'adminlte.min.js',
                'cdn' => 'none'
            ],
            'world' => [
                'local' => 'world.js',
                'cdn' => 'https://cdn.jsdelivr.net/npm/jsvectormap/dist/maps/world.js'
            ],
            'geocharts' => [
                'local' => 'geocharts.js',
                'cdn'=> 'https://www.gstatic.com/charts/loader.js'
            ]
        ];
    }

    /**
     * Set assets to be loaded in every controllers.
     */
    protected static function setDefaultAssets()
    {

        //Consider the order of the array values; do not duplicate assets in array.
        $header_css_assets = ['bootstrap', 'jquery-ui', 'jquery-ui-theme', 'bootstrap-icons', 'viper']; //add default CSS to the header.
        $header_js_assets = ['jquery', 'jquery-ui']; //add defaul JS assets to the header.
        $footer_js_assets = ['popper','bootstrap', 'viper']; //add defaul JS assets to the footer.

        return array(
            'header_css' => $header_css_assets,
            'header_js' => $header_js_assets,
            'footer_js' => $footer_js_assets
        );
    }

    /**
     * Adding and merging assets by nicknames.
     */
    public static function setAssets(string $source, array $add_to_header_css = [], array $add_to_header_js = [], array $add_to_footer_js = [])
    {
        //Getting default CSS and JS assets.
        $assets = self::setDefaultAssets();
        $header_css = $assets['header_css'];
        $header_js = $assets['header_js'];
        $footer_js = $assets['footer_js'];

        //Merging with additional assets.
        if (!empty($add_to_header_css)) {
            $header_css = array_merge($header_css, $add_to_header_css);
        }
        if (!empty($add_to_header_js)) {
            $header_js = array_merge($header_js, $add_to_header_js);
        }
        if (!empty($add_to_footer_js)) {
            $footer_js = array_merge($footer_js, $add_to_footer_js);
        }

        $final_assets = array(
            'source' => $source,
            'header_css' => array_unique($header_css),
            'header_js' => array_unique($header_js),
            'footer_js' => array_unique($footer_js)
        );
        return $final_assets;
    }

    /**
     * Generating tags for CSS assets;
     * @param string $source: local or cdn;
     * @param array @cssAssetsNickname: assets nickname to add;
     * @return array CSS tags
     */
    public static function loadCssAssets(string $source, array $cssAssetsNickname)
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new self();
        }

        $tags = [];

        $registeredCssAssets = self::registered_css();

        foreach ($cssAssetsNickname as $cssNickname) {
            if (isset($registeredCssAssets[$cssNickname]) && $registeredCssAssets[$cssNickname]['local'] !== 'none') {
                if ($source === 'cdn' && $registeredCssAssets[$cssNickname]['cdn'] !== 'none') {
                    $tags[] = '<link rel="stylesheet" href="' . htmlspecialchars($registeredCssAssets[$cssNickname]['cdn']) . '">';
                } else {
                    $localPath = $instance->localCssPath . $registeredCssAssets[$cssNickname]['local'];
                    $tags[] = '<link rel="stylesheet" href="' . htmlspecialchars($localPath) . '">';
                }
            }
        }

        return $tags;
    }

    /**
     * Generating tags for JS assets;
     * @param string $source: local or cdn;
     * @param array @jsAssetsNickname: assets nickname to add;
     * @return array JS tags
     */
    public static function loadJsAssets(string $source, array $jsAssetsNickname)
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new self();
        }

        $tags = [];
        $registeredJsAssets = self::registered_js();
        foreach ($jsAssetsNickname as $jsNickname) {
            if (isset($registeredJsAssets[$jsNickname]) && $registeredJsAssets[$jsNickname]['local'] !== 'none') {
                if ($source === 'cdn' && $registeredJsAssets[$jsNickname]['cdn'] !== 'none') {
                    $tags[] = '<script src="' . htmlspecialchars($registeredJsAssets[$jsNickname]['cdn']) . '"></script>';
                } else {
                    $localPath = $instance->localJsPath . $registeredJsAssets[$jsNickname]['local'];
                    $tags[] = '<script src="' . htmlspecialchars($localPath) . '"></script>';
                }
            }
        }
        return $tags;
    }
}
