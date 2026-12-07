<div class="modal fade" id="one-click-modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<?php
$this->registerCssFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/css/intlTelInput.css");
$this->registerJsFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/js/intlTelInput.js",['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/libs/jquery.maskedinput/js/jquery.maskedinput.min.js",['depends' => [yii\web\JqueryAsset::class]]);
?>
