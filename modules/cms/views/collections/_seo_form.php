<?php 
/**
 * @var $this  
 * @var $model app\models\Collections
 */
?>
<div class="form-group">
    <label>URL:
        <a href="<?= $model->url ? '/'.$model->url.'/' : '/products/'.$model->ident.'/' ?>" target="_blank"><?= $model->url ? '/'.$model->url.'/' : '/products/'.$model->ident.'/' ?></a>
    </label>
    <input type="text" name="url" class="form-control" value="<?=$model->url?>">
</div>
<div class="form-group">
    <label>Заголовок H1</label>
    <input type="text" name="h1" class="form-control" value="<?=$model->h1?>">
</div>
<div class="form-group">
    <label>Мета Title</label>
    <input type="text" name="title" class="form-control" value="<?=$model->title?>">
</div>
<div class="form-group">
    <label>Мета Description</label>
    <textarea name="description" class="form-control"><?=$model->description?></textarea>
</div>
<div class="form-group">
    <label>Мета Кeywords</label>
    <textarea name="keywords" class="form-control"><?=$model->keywords?></textarea>
</div>
<div class="form-group">
    <label>Контент</label>
    <textarea id="seo_form_content_collection" name="content" class="form-control"><?=$model->content?></textarea>
</div>
<input type="hidden" name="id_collection" id="seo_form_id_product" value="<?=$model->id_collection?>">