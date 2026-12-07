<a href="#" class="subjectforreplace_btn_1 js-btn-oneClick"
   data-id="<?=$product->id_product?>"
   data-type="<?=$product->id_type?>"
   data-sex="<?=$product->id_sex?>"
   data-size=""
   data-dop="0"
   data-hd="0"
   data-dop_color='<?= $dop_colors ? json_encode([
       'name'=>($dop_colors['type'] == 6 ? 'Внутренний '.$dop_colors['color_name'] : $dop_colors['color_name']),
       'type'=>'2',
       'cost'=>'0',
       'color'=>$dop_colors['color_name'],
       'color_type'=>$dop_colors['type']
   ]) : ''?>'
   data-komplect="<?= $komplect_data ? 1 : 0 ?>"
   data-komplect_data='<?= $komplect_data ? json_encode($komplect_data) : '' ?>'
>Купить в 1 клик</a>
<a href="#" class="subjectforreplace_btn_2 js-btn-fast-addCart"
   data-id_product="<?=$product->id_product?>"
   data-id_type="<?=$product->id_type?>"
   data-id_sex="<?=$product->id_sex?>"
   data-id_size="5"
   data-dop="0"
   data-hd="0"
   data-dop_color='<?= $dop_colors ? json_encode([
       'name'=>($dop_colors['type'] == 6 ? 'Внутренний '.$dop_colors['color_name'] : $dop_colors['color_name']),
       'type'=>'2',
       'cost'=>'0',
       'color'=>$dop_colors['color_name'],
       'color_type'=>$dop_colors['type']
   ]) : ''?>'
   data-komplect="<?= $komplect_data ? 1 : 0 ?>"
   data-komplect_data='<?= $komplect_data ? json_encode($komplect_data) : '' ?>'
   data-count="1"
>В корзину</a>