<?php


namespace app\assets;

use yii\web\AssetBundle;

class CmsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        '/plugins/fontawesome-free/css/all.min.css',
        '/plugins/pace-progress/themes/black/pace-theme-flat-top.css',
        '/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css',
        '/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css',
        '/plugins/icheck-bootstrap/icheck-bootstrap.min.css',
        '/plugins/select2/css/select2.min.css',
        '/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css',
        '/plugins/jqvmap/jqvmap.min.css',
        '/dist/css/adminlte.min.css',
        '/plugins/overlayScrollbars/css/OverlayScrollbars.min.css',
        '/plugins/daterangepicker/daterangepicker.css',
        '/plugins/summernote/summernote-bs4.css',
        '/plugins/bootstrap-select/css/bootstrap-select.css',
        'https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700',
        '/css/app.css?v=0.0.1'
    ];
    public $js = [
        //'/plugins/jquery/jquery.min.js',
        '/plugins/jquery-ui/jquery-ui.min.js',
        '/plugins/bootstrap/js/bootstrap.bundle.min.js',
        '/plugins/pace-progress/pace.min.js',
        '/plugins/moment/moment.min.js',
        '/plugins/daterangepicker/daterangepicker.js',
        '/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js',
        '/plugins/summernote/summernote-bs4.min.js',
        '/plugins/select2/js/select2.full.min.js',
        '/plugins/sweetalert2/sweetalert2.min.js',
        '/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js',
        '/plugins/bootstrap-select/js/bootstrap-select.js',
        '/plugins/bootstrap-select/js/i18n/defaults-ru_RU.js',
        '/dist/js/adminlte.min.js',
        '/js/app.js?v=0.0.1'
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}