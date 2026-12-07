<?php
/**
 *  @var $collections array
 *  @var $install_collections array
 */
if($collections){?>
    <? foreach ($collections as $collection) {?>
        <li id="api_item_<?=$collection['id']?>">
            <div  class="icheck-primary d-inline ml-2">
                <input type="checkbox" name="collection[]" value="<?= $collection['id'] ?>" id="api_col_check_<?= $collection['id'] ?>">
                <label for="api_col_check_<?= $collection['id'] ?>"></label>
            </div>
            <span class="text"><?= $collection['title'] ?></span>
            <? if(!empty($install_collections[$collection['id']])){ ?>
                <? if($install_collections[$collection['id']]['visible']){ ?>
                    <span class="float-right text-success" title="Коллекция активная">
                        <i class="fas fa-check-double"></i>
                    </span>
                <? }else{ ?>
                    <span class="float-right text-blue" title="Коллекция установленна">
                        <i class="fa fa-check" aria-hidden="true"></i>
                    </span>
                <? } ?>
            <? } ?>
        </li>
    <? } ?>
<? } ?>

