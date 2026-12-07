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
<?php if(!empty($h1)){ ?>
    <h1><?= $h1 ?></h1>
<?php } else { ?><?php } ?>