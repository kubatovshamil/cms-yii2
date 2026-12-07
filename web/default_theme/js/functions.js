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
	form.on("submit",function(e) {
	    e.preventDefault();
		var _this = $(this);
		phone_input.removeClass(error_cls);
		if(!iti.isValidNumber() || _this.find(error_cls).length){
			phone_input.addClass(error_cls);
		}else{
		    _this[0].submit();
		}
		return false;
	});
}
function updateCartBtn(data,cb=false) {
	if(data){
		if(data.cart_number_goods && parseInt(data.cart_number_goods) > 0){
			$('#cart-block-widget .subjectforreplace_inside').css({'display':'inline-block'}).text(data.cart_number_goods);
		}else{
			$('#cart-block-widget .subjectforreplace_inside').css({'display':'none'});
		}
		$('#cart-page-info-block').html(data.cart_info_block);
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
function objSum(obj){
	var sum = 0;
	for(var el in obj) {
		if(obj.hasOwnProperty(el)) {
			sum += parseInt(obj[el]);
		}
	}
	return sum;
}
function showCartModal(data,cb=false) {
	if(data.cart_products !== undefined){
		$.magnificPopup.open({
			items: {
				src: data.cart_products,
				type: 'inline'
			},
			callbacks: {
				open: function() {},
				close: function() {}
			}
		});
		if(cb && typeof cb == "function"){
			return cb();
		}
	}
}
$(document).ready(function () {
	var csrfToken = $('meta[name="csrf-token"]').attr("content");

	if($('.subjectforreplace_car_5_items').length) {
		$('.subjectforreplace_car_5_items').owlCarousel({
			loop: true,
			margin: 0,
			nav: true,
			dots: false,
			responsive: {
				0: {
					items: 1
				},
				576: {
					items: 2
				},
				768: {
					items: 3
				},
				993: {
					items: 5
				}
			}
		});
	}

	if($('.subjectforreplace_car_4_items').length){
		$('.subjectforreplace_car_4_items').owlCarousel({
			loop: true,
			margin: 10,
			nav: true,
			autoWidth:true,
			dots: false,
			responsive: {
				0: {
					items: 1
				},
				576: {
					items: 2
				},
				768: {
					items: 3
				},
				993: {
					items: 5
				}
			}
		});
	}

	$(".subjectforreplace_btn_3x3").click(function () {
		$(".subjectforreplace_catalog").addClass('subjectforreplace_tema_3x3');
		$(".subjectforreplace_catalog").removeClass('subjectforreplace_tema_2x2');
		$(".subjectforreplace_btn_3x3").addClass('subjectforreplace_active');
		$(".subjectforreplace_btn_2x2").removeClass('subjectforreplace_active');
		return false;
	});

	$(".subjectforreplace_btn_2x2").click(function () {
		$(".subjectforreplace_catalog").addClass('subjectforreplace_tema_2x2');
		$(".subjectforreplace_catalog").removeClass('subjectforreplace_tema_3x3');
		$(".subjectforreplace_btn_2x2").addClass('subjectforreplace_active');
		$(".subjectforreplace_btn_3x3").removeClass('subjectforreplace_active');
		return false;
	});

	//Мобильное меню
	$(".subjectforreplace_nav .subjectforreplace_sub").click(function () {
		$(".subjectforreplace_nav .subjectforreplace_sub_wrap").toggleClass('subjectforreplace_block');
		//return false;
	});

	$(".subjectforreplace_ntn_menu").click(function () {
		$(".subjectforreplace_nav").toggleClass('subjectforreplace_active_nav');
		$(".subjectforreplace_ntn_menu").toggleClass('subjectforreplace_close');
		$(".subjectforreplace_over").toggleClass('subjectforreplace_block_over');
		return false;
	});

	$(document).on('click','.jsClickImageView',function () {
		var _this = $(this);
		var src = _this.data('image');
		var index = _this.index();
		$('.subjectforreplace_product_img_nav .jsClickImageView').each(function () {
			if($(this).index() == index){
				$(this).addClass('subjectforreplace_active');
			}else{
				$(this).removeClass('subjectforreplace_active');
			}
		});
		$('.product_main_image_block img').attr({src:src});
	});

	$(document).on('click','.js-btn-oneClick',function (e) {
		e.preventDefault();
		var _this = $(this);
		var _fd = _this.data();
		makeLoader();
		$.get('/cart/one-click/',_fd,function (data) {
			removeLoader();
            $.magnificPopup.open({
                items: {
                    src: data.html,
                    type: 'inline'
                },
				callbacks: {
					open: function() {
						contactForm();
					},
					close: function() {}
				}
            });
		});
	});

	$(document).on('click','.js-btn-fast-addCart',function (e) {
		e.preventDefault();
		var _this = $(this);
		var _fd = _this.data();
		makeLoader();
		$.post('/cart/fast-add-cart/',{product:_fd,_csrf:csrfToken},function (data) {
			removeLoader();
			showCartModal(data,function () {
				updateCartBtn(data);
			});
		});
	});

	$(document).on('click','.js-btn-delCartProduct',function (e) {
		e.preventDefault();
		if(confirm('Удалить этот товар?')){
			var _this = $(this);
			makeLoader();
			$.post('/cart/delete/',{index:_this.data('index'),_csrf:csrfToken},function (data) {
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
			value: _this.val(),
			_csrf:csrfToken
		},function (data) {
			removeLoader();
			updateCartBtn(data);
		});
	});

	$(document).on('change','.dop-block select,.hd-block select',function () {
		var parent = $(this).closest('div.product-thumb');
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

	$(document).on('change','.product_hd_inp,.premium_dop_inp',function () {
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
		if($(this).hasClass('product_hd_inp')){
			$('.js-btn-oneClick').data('hd',hd_inp.val());
			$('.product_dop_hd_select').val(hd_inp.attr('id'));
		}
		if($(this).hasClass('premium_dop_inp')){
			$('.js-btn-oneClick').data('dop',dop_inp.val());
			$('.product_dop_cloth_select').val(dop_inp.attr('id'));
		}
	});

    $(document).on('change','input.product-size',function () {
    	var _this = $(this);
        var parent = _this.closest('form');
		if(_this.data('komplect')){
			var obj = {};
			obj[_this.data('type')] = _this.data('size');
			parent.find('.js-btn-oneClick').data('komplect_size',JSON.stringify(obj));
			$('.product_size_select').each(function () {
				if($(this).data('type') == _this.data('type')){
					$(this).val(_this.attr('id'));
				}
			});
		} else {
			parent.find('.js-btn-oneClick').data('size',_this.val());
			$('.product_size_select').val(_this.attr('id'));
		}
    });

    $(document).on('change','.product_size_select,.product_dop_cloth_select,.product_dop_hd_select',function () {
        $('#'+$(this).val()).trigger('click');
    });

	$(document).on('click','.js-btn-addCart',function (e) {
		e.preventDefault();
		var _this = $(this);
		var form = _this.closest('form');
		makeLoader();
		$.post('/cart/add/',form.serialize(),function (data) {
			removeLoader();
			showCartModal(data,function () {
				updateCartBtn(data);
			});
		});
	});

	$(document).on('click','#cart_ajax_modal_content .continue-btn',function (e) {
		e.preventDefault();
		$.magnificPopup.close();
	});

});