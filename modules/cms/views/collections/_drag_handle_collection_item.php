<?php
/**
 * @var $item app\models\Collections;
 */
use \yii\helpers\Url;
?>
<li id="item_<?=$item->id_collection?>">
    <!-- drag handle -->
    <span class="handle">
        <i class="fas fa-ellipsis-v"></i>
        <i class="fas fa-ellipsis-v"></i>
    </span>
    <!--  ajax spinner  -->
    <span class="list-spinner">
        <i class="fas fa-spinner fa-pulse"></i>
    </span>
    <!--  ajax spinner  -->
    <!--  inner-collections  -->
    <span class="inner-collections js-btn-action-sub-collections <?= $item->sub_collections_count ? 'text-primary cursor-pointer' : 'text-muted opac-3'?>"
          data-parent="<?=$item->id_collection?>"
          data-inner="<?= $item->sub_collections_count ?>"
          title="<?= $item->sub_collections_count ? 'Есть подколлекции ('.$item->sub_collections_count.')' : ''?>"
    >
        <i class="fas fa-list i_list"></i>
        <i class="fas fa-angle-down i_angle"></i>
    </span>
    <!--  inner-collections  -->
    <!-- checkbox -->
    <div class="icheck-primary d-inline ml-2" title="Видимость колекции">
        <input class="js-visibility-collection-action"
               type="checkbox"
               name="collection[]"
               value="<?= $item->id_collection ?>"
               id="check_<?= $item->id_collection ?>"
               <?= $item->visible ? 'checked': ''?>
        >
        <label for="check_<?= $item->id_collection ?>"></label>
    </div>
    <?if($item->is_pb){?><small class="text-muted mr-3">&copy;PrintBar</small><?}?> <span style=""><?= $item->caption ?></span>
    <!-- General tools such as edit or delete-->
    <div class="float-right">
        <a class="mr-2 text-blue seo-btn" type="button" data-toggle="modal" data-target="#collection_seo_modal" data-collection="<?=$item->id_collection?>">сео</a>
        <? if($item->id_parent){?>
            <a class="mr-2 text-info" href="/cms/products/index/?ProductSearch[id_my_collection]=<?=$item['id_collection']?>" title="продукты">
                <i class="fab fa-product-hunt"></i>
            </a>
            <? if($item->is_pb) {?>
                <!-- id_my_collection -->
                <a class="mr-2 text-green" href="/cms/prints/index/?id_collection=<?=$item['id_pb']?>" title="продукты принтбар">
                    <i class="fas fa-glass-martini"></i>
                </a>
            <?} else { ?>
                <a class="mr-2 text-green" href="/cms/prints/index/?id_my_collection=<?=$item['id_collection']?>" title="продукты принтбар">
                    <i class="fas fa-glass-martini"></i>
                </a>
            <? } ?>
        <? } ?>
        <? if($item->id_parent == 0 && $item->is_pb){ ?>
            <!--
                <a href="#"
                   class="mr-2 text-green js-action-collection"
                   data-id="<?=$item->id_collection?>"
                   data-action="update-printbar"
                   title="обновить коллекцию принтибар"
                >
                    <i class="fas fa-cloud-download-alt"></i>
                </a>
            -->
        <? }?>
        <? if(!$item->is_pb) {?>
            <? if($item->id_parent == 0){ ?>
                <a href="#"
                   class="mr-2 text-green"
                   data-id="<?=$item->id_collection?>"
                   data-action="edit"
                   title="добавить коллекцию"
                   data-toggle="modal"
                   data-target="#new-collection-modal"
                   onclick="window.__parent_collection_id='<?=$item->id_collection?>'"
                >
                    <i class="fas fa-plus"></i>
                </a>
            <? } ?>
            <a href="#"
               class="mr-2 text-blue"
               data-id="<?=$item->id_collection?>"
               data-action="edit"
               title="редактировать коллекцию"
               data-toggle="modal"
               data-target="#update-collection-modal"
               onclick="window.__update_collection_id='<?=$item->id_collection?>'; window.__update_collection_parent='<?=$item->id_parent?>';"
            >
                <i class="fas fa-edit"></i>
            </a>
        <? } ?>
        <a href="#"
           class="mr-2 text-danger js-action-collection"
           data-id="<?=$item->id_collection?>"
           data-action="delete"
           title="удалить коллекцию <?= $item->is_pb ? 'принтибар' : ''?>"
        >
            <i class="fas fa-trash"></i>
        </a>
    </div>
    <ul id="sub-collections-list-<?=$item->id_collection?>" class="sub-collections-list todo-list border-top" data-parent="<?=$item->id_collection?>"></ul>
</li>