<?php
/* @var $this yii\web\View
 * @var $types
 */
use app\models\Prices;
use app\components\ManagePrice;
use yii\widgets\ActiveForm;
$this->title = 'Управление ценами';
$this->params['breadcrumbs'][] = $this->title;
$manage_price = new ManagePrice();
?>
<!--<div class="row">-->
<!--    <div class="col-md-12">-->
<!--        <div class="alert alert-default-dark">-->
<!---->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Список цен по типам продуктов</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <?php  $form = ActiveForm::begin(['method'=>'POST','action'=>['store-prices']]); ?>
            <table class="table table-bordered table-bordered table-striped">
                <thead>
                    <tr>
                        <?php foreach ($manage_price->getLabels() as $label){ ?>
                            <?php if($label['visible']){ ?>
                                <th><?= $label['title'] ?></th>
                            <?php } ?>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($types)){?>
                    <?php foreach ($types as $type){ ?>
                        <tr>
                            <td>
                                <?= $type['id_type'] ?>
                                <input type="hidden" name="price[<?=$type['id_type']?>][id_type]" value="<?= $type['id_type'] ?>">
                            </td>
                            <td>
                                <?= $type['caption'] ?>
                            </td>
                            <td>
                                <input name="price[<?=$type['id_type']?>][price]" type="number" class="form-control" value="<?= $type['price']?>">
                            </td>
                            <td>
                                <input name="price[<?=$type['id_type']?>][old_price]" type="number" class="form-control" value="<?= $type['old_price']?>">
                            </td>
                            <td>
                                <input name="price[<?=$type['id_type']?>][discount]" type="number" class="form-control" value="<?= $type['discount']?>">
                            </td>
                        </tr>
                    <?php } ?>
                <? } ?>
                </tbody>
            </table>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">Сохранить</button>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
