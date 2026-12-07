<?php
use app\components\PrintBarApi;
$api = new PrintBarApi();
?>
<div class="subjectforreplace_container">
    <div class="subjectforreplace_wrapper">
        <h2>О нас</h2>
        <?php if($api->getConfig('site_about')){ ?>
            <?= $api->getConfig('site_about'); ?>
        <?} ?>
    </div>
</div>