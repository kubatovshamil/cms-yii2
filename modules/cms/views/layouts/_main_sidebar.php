<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/cms/" class="brand-link">
        <span id="pp-brand" class="brand-image img-circle elevation-3"">
            <i class="fas fa-glass-martini"></i>
        </span>
        <span class="brand-text font-weight-light">PrintBar CMS</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <? if(isset(\Yii::$app->params['cms']['main_sidebar'])){ ?>
                    <? foreach (\Yii::$app->params['cms']['main_sidebar'] as $menu_item){ ?>
                        <li class="nav-item">
                            <a href="<?=$menu_item['url']?>" class="nav-link <?=  $menu_item['url'] == '/cms/'.Yii::$app->controller->id.'/' ? 'active' : '' ?>">
                                <i class="nav-icon <?=$menu_item['icon']?>"></i>
                                <p class="text"><?=$menu_item['title']?> <span class="<?= str_replace('/','_',trim($menu_item['url'],'/')).'_actions' ?> menu_actions_count"></span></p>
                            </a>
                        </li>
                    <? } ?>
                <? } ?>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
