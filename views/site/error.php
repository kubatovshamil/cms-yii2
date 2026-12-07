<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */
use yii\helpers\Html;
$this->title = $name;
?>
<div class="site-error">
    <h1><?= Html::encode($this->title) ?></h1>
    <h3>К СОЖАЛЕНИЮ, СТРАНИЦА НЕ НАЙДЕНА</h3>
	<p>Зато вы можете пойти на <a href="/">главную страницу</a> и прочитать о проекте. <br> Или посмотрите <a href="/products/">каталог</a> с нашими последними изделиями.</p>
</div>
