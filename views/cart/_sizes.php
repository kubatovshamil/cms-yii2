<?php
/**
 * @var $product app\models\PrintProducts
 * @var $type app\models\Types
 * @var $print app\models\Prints
 * @var $sex int
 * @var $id_size
 */
use yii\widgets\ActiveForm;
use app\components\ThumbHelper;
use app\components\Cart;
use app\models\Sizes;
$cart = new Cart();
$size_ids = [];
if($product->id_sex == 1){
    $size_ids = explode(',',$type->wom_sizes);
}else{
    $size_ids = explode(',',$type->men_sizes);
}
$sizes = Sizes::find()->where(['id_size'=>$size_ids])->asArray()->all();
?>
<?= $this->render('_fast_form') ?>


