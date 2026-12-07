function makeLoader(){
   if(!$('#js-ajax-loading').length){
      $('body').append(
          '<div id="js-ajax-loading"><div class="loader"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Загрузка...</span></div></div>'
      );
   }
}
function removeLoader() {
   $('#js-ajax-loading').remove();
}
function updateCartBtn(data,cb=false) {
   if(data.cart_btn !== undefined){
      $('#cart-block-widget').html(data.cart_btn);
      $('#cart-amount').html((data.cart_amount !== undefined ? data.cart_amount: ''));
      $('#cart-modal-info-block').html((data.cart_counts_info !== undefined ? data.cart_counts_info : ''));
      $("#cart-form-amount").html((data.cart_form_amount !== undefined ? data.cart_form_amount: ''));
      if(cb && typeof cb == "function"){
         return cb();
      }
   }
}
function showCartModal(data,cb=false) {
   if(data.cart_products !== undefined){
      var modal = $("#cart-modal");
      modal.find('.modal-body').html(data.cart_products);
      modal.modal("show");
      if(cb && typeof cb == "function"){
         return cb();
      }
   }
}
function number_format(number, decimals, dec_point, thousands_point) {
   if (number == null || !isFinite(number)) {
      return false;
   }
   if (!decimals) {
      var len = number.toString().split('.').length;
      decimals = len > 1 ? len : 0;
   }
   if (!dec_point) {
      dec_point = '.';
   }
   if (!thousands_point) {
      thousands_point = ',';
   }
   number = parseFloat(number).toFixed(decimals);
   number = number.replace(".", dec_point);
   var splitNum = number.split(dec_point);
   splitNum[0] = splitNum[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_point);
   number = splitNum.join(dec_point);
   return number;
}
function contactForm(){
   var phone_input = $("#cart-form-phone");
   var country_input = $("#cart-form-country");
   var form = $("#ordering-form");
   var error_cls = "error";
   var iti = window.intlTelInput(phone_input[0],{
      autoHideDialCode:false,
      separateDialCode:true,
      hiddenInput: "full_phone",
      preferredCountries: ["ru","kz","by","ua"],
      utilsScript: "/libs/intl-tel-input/js/utils.js",
      customPlaceholder : function(selectedCountryPlaceholder,selectedCountryData){
         return selectedCountryPlaceholder.replace(/[0-9]/g,"_");
      }
   });
   if(phone_input.data('value')){
      iti.setNumber('+'+phone_input.data('value'));
   }
   if(country_input.data('value')){
      iti.setCountry(country_input.data('value'));
   }else{
      iti.setCountry('ru');
   }
   country_input.val(iti.getSelectedCountryData().iso2);
   $.mask.definitions["9"] = "";
   $.mask.definitions["d"] = "[0-9]";
   phone_input.mask("ddd ddd-dd-dd");
   phone_input.on("close:countrydropdown", function(e) {
      country_input.val(iti.getSelectedCountryData().iso2);
      $(this).val("");
      $(this).mask($(this).attr("placeholder").replace(/[_]/g,"d"));
   });
   phone_input.on("blur",function() {
      $(this).removeClass(error_cls);
      if ($(this).val().trim()) {
         if (iti.isValidNumber()) {
            $(this).removeClass(error_cls);
         } else {
            $(this).addClass(error_cls);
         }
      }
   });
   phone_input.on("change keyup", function () {
      $(this).removeClass(error_cls);
   });
   form.on("beforeSubmit",function(event) {
      var _this = $(this);
      phone_input.removeClass(error_cls);
      if(!iti.isValidNumber() || _this.find(error_cls).length){
         phone_input.addClass(error_cls);
      }else{
         return true;
      }
      return false;
   });
}
function objSum(obj){
   var sum = 0;
   for(var el in obj) {
      if(obj.hasOwnProperty(el)) {
         sum += parseInt(obj[el]);
      }
   }
   return sum;
}
function getImagesData(id_photo,$images_object){
   var image_data;
   $.each($images_object,function (k,v) {
      if(v.id_photo == id_photo){
         image_data = v;
         return false;
      }
   });
   return image_data;
}
$(document).ready(function () {
   $(document).on('click','a.no_active',function (e) {
      e.preventDefault();
      return false;
   });
   $(document).on('click','.jsClickImageView',function () {
      var _this = $(this);
      var src =  _this.data('image');
      $('.jsClickImageView').removeClass('active');
      _this.addClass('active');
      $('#print-image img').attr({src:src});
   });
   $(document).on('click','.jsClickSizeItem',function () {
      $(this).addClass('active').siblings().removeClass('error').removeClass('active');
      var parent = $(this).closest('form');
      var size_check = parent.find('input.product-size:checked');
      var inp = $(this).find('input.product-size');
      if(size_check.length){
         if(inp.data('komplect')){
            var obj = {};
            size_check.each(function () {
               obj[$(this).data('type')] = $(this).data('size');
            });
            parent.find('.js-btn-oneClick').data('komplect_size',JSON.stringify(obj));
         }else{
            parent.find('.js-btn-oneClick').data('size',size_check.val());
         }
      }
   });
   $(document).on('submit','#fast-sizes-order-form',function (e) {
      e.preventDefault();
      var size_check = $(this).find('input.product-size:checked');
      if(!size_check.length){
         $(this).find('input.product-size').closest('li').addClass('error');
         return false;
      } else {
         makeLoader();
         $.post('/cart/add/',$(this).serialize(),function (data) {
             window.location.replace('/cart/');
         });
      }
   });
   $(document).on('click','.js-btn-oneClick',function (e) {
      e.preventDefault();
      var _this = $(this);
      var _modal = $('#one-click-modal');
      var _form = _this.closest('form');
      var _fd = _this.data();
      makeLoader();
      $.get('/cart/one-click/',_fd,function (data) {
         removeLoader();
         _modal.find('.modal-body').html(data.html);
         _modal.modal("show");
      });
   });
   $('#one-click-modal').on('shown.bs.modal',function () {
      contactForm();
   });
   $(document).on('click','.js-btn-addCart',function (e) {
      e.preventDefault();
      var _this = $(this);
      var form = _this.closest('form');
      var size = $('.product-size:checked');
      if(size.length){
         makeLoader();
         $.post('/cart/add/',form.serialize(),function (data) {
            removeLoader();
            showCartModal(data,function () {
               updateCartBtn(data);
            });
         });
      }else{
         form.find('input.product-size').closest('li').addClass('error');
      }
   });
   $(document).on('click','.js-btn-delCartProduct',function (e) {
      e.preventDefault();
      if(confirm('Удалить этот товар?')){
         var _this = $(this);
         makeLoader();
         $.post('/cart/delete/',{index:_this.data('index')},function (data) {
            removeLoader();
            updateCartBtn(data,function () {
               _this.closest('.product-thumb').remove();
            });
         });
      }
   });
   $(document).on('change','.js-change-updateCartProduct',function () {
      var _this = $(this);
      makeLoader();
      $.post('/cart/update/',{
         index:_this.data('index'),
         param: _this.attr('name'),
         value: _this.val()
      },function (data) {
         removeLoader();
         updateCartBtn(data);
      });
   });
   $(document).on('click','.product_hd,.premium_dop',function () {
        $(this).addClass('active').parent().siblings().find('label').removeClass('active');
        var dop_inp = $('.premium_dop_inp:checked');
        var hd_inp = $('.product_hd_inp:checked');
        var old_price_block = $('.product-price-block .old-price-data');
        var price_block = $('.product-price-block .price-data');
        var premium_dop_price = dop_inp.length ? parseInt(dop_inp.attr('data-premium-price')) : 0;
        var product_hd_price = hd_inp.length ? parseInt(hd_inp.attr('data-hd-price')) : 0;
        var old_price = old_price_block.length ? parseInt(old_price_block.attr('data-old-price')) : 0;
        var price = parseInt(price_block.attr('data-price'));
        price_block.find('.number').text(number_format(price+premium_dop_price+product_hd_price,0,' ',' '));
        if(old_price){
           old_price_block.find('.number').text(number_format(old_price+premium_dop_price+product_hd_price,0,' ',' '));
        }
        if($(this).hasClass('product_hd')){
           $('.js-btn-oneClick').data('hd',hd_inp.val());
        }
        if($(this).hasClass('premium_dop')){
           $('.js-btn-oneClick').data('dop',dop_inp.val());
        }
   });
   $(document).on('change','.dop-block select,.hd-block select',function () {
      var parent = $(this).closest('li.product-thumb');
      var dop_inp = parent.find('.dop-block select').val();
      var hd_inp = parent.find('.hd-block select').val();
      var old_price_block = parent.find('.old-price-data');
      var price_block = parent.find('.price-data');
      var premium_dop_price = dop_inp ? objSum(JSON.parse(dop_inp)) : 0;
      var product_hd_price = hd_inp ? objSum(JSON.parse(hd_inp)) : 0;
      var old_price = old_price_block.length ? parseInt(old_price_block.attr('data-old-price')) : 0;
      var price = parseInt(price_block.attr('data-price'));
      price_block.find('.number').text(number_format(price+premium_dop_price+product_hd_price,0,' ',' '));
      if(old_price){
         old_price_block.find('.number').text(number_format(old_price+premium_dop_price+product_hd_price,0,' ',' '));
      }
   });
   $(document).on('click','.color-item-label',function (e) {
      var parent = $(this).parent('li.color-item');
      var active_color = $('.dop_color_inp:checked');
      parent.addClass('active').siblings().removeClass('active');
      if(active_color.length){
         $('.js-btn-oneClick').data('dop_color',active_color.val());
         $('#color_name_block').text(active_color.data('name'));
         if(window.__group_images_data !== undefined && window.__images_data !== undefined){
            var new_images = false;
            var images_group = window.__group_images_data[active_color.data('color')];
            var min_images_block = [];
            var i = 0;
            $.each(images_group,function (k,v) {
               var _data = getImagesData(k,window.__images_data);
               if(parseInt(_data.type) == parseInt(active_color.data('type'))){
                  new_images = true;
                  var image = (
                      '<div class="col-md-12 mb-15">' +
                      '<div class="min-image jsClickImageView" data-image="'+_data.link_big_photo+'">' +
                      '<img src="'+_data.link_min_photo+'">'+
                      '</div>' +
                      '</div>'
                  );
                  min_images_block.push({'sort':parseInt(_data.sort),'image':image})
               }
               if(new_images){
                  min_images_block.sort(function (a,b) {
                     if ( a.sort < b.sort ){
                        return 1;
                     }
                     if ( a.sort > b.sort){
                        return -1;
                     }
                     return 0;
                  });
                  var html = '';
                  $.each(min_images_block,function (k,v) {
                     html += v.image;
                  });
                  $('#min-images-block').html(html);
                  var active_image = $('#min-images-block').find('.min-image').first();
                  var src = active_image.find('img').attr('src');
                  active_image.addClass('active').trigger('click');
                  $('.js-btn-oneClick').data('cup_min_image',src);
                  $('input[name="product[cup_min_image]"]').val(src);
               }
            });
         }
      }
   });
   $(document).on('click','.info_modal_show',function (e) {
      e.preventDefault();
      var modal = $('#info-modal');
      modal.find('.modal-body').html($(this).data('content'));
      modal.modal('show');
   });
});