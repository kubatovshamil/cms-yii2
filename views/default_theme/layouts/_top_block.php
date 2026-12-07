<?php
/**
 * @var $this
 */
$h1 = '';
?>
<?php if(!empty(Yii::$app->params['seo_meta_tags']) && is_array(Yii::$app->params['seo_meta_tags'])) {
    foreach (Yii::$app->params['seo_meta_tags'] as $tag){
        if ($tag['name'] == 'h1') {
            $h1 = $tag['content'];
        }
    }
} ?>
<div class="subjectforreplace_container subjectforreplace_top_blocks">
    <div class="subjectforreplace_top_wrapper">
        <?php if(!empty($h1)){ ?>

        <?php }else{ ?>

        <?php } ?>
    </div>
</div>
