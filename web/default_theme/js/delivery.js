document.addEventListener('DOMContentLoaded', function() {
    var pickup_map;
    var geoObjects = [];
    var collections_events = {};
    var _delivery_data;
    var search_map_array = [];
    var form = document.getElementById("delivery-form");
    var city_input = document.getElementById("cart-form-city");
    var country_input = document.getElementById("cart-form-country");
    var address_json = {city: '',region: '', street: '', house: '', stroenie: '', flat: '', index: ''};
    var _dadata_token = 'ead15382139f22b3155ec8f27efb2bab2c78f7f3';
    var provider = {
        suggest: function (request, options) {
            var res = findMap(request);
            var arrayResult = [];
            var results = Math.min(options.results, res.length);
            for (var i = 0; i < results; i++) {
                arrayResult.push({displayName: res[i].address, value: res[i].address,tk:res[i]});
            }
            return ymaps.vow.resolve(arrayResult);
        }
    };
    var iti = window.intlTelInput(city_input,{
        preferredCountries: ["ru","kz","by","ua"],
        utilsScript: "/libs/intl-tel-input/js/utils.js",
        customPlaceholder : function(selectedCountryPlaceholder,selectedCountryData){
            return "";
        }
    });

    iti.setCountry(country_input.value ? country_input.value : 'ru');

    setTimeout(function () {
        var form_data = new FormData(form);
        form_data.append('action','change_country');
        getDeliveryData(form_data,function () {
            addressData();
        });
    },0);

    $("#cart-form-city").suggestions(getData()).on("close:countrydropdown", function(e) {
        var country = iti.getSelectedCountryData().iso2;
        var accept_countries = {"ru": "Россия", "ua": "Украина", "kz": "Казахстан", "by": "Беларусь"};
        country_input.value = country;
        if(country){
            if(accept_countries[country] !== undefined){
                $(this).val('').suggestions(getData(accept_countries[country]));
            }
            var form_data = new FormData(form);
            form_data.append('action','change_country');
            getDeliveryData(form_data);
        }
    });

    $(document).on('click','.subjectforreplace_tab_nav li a',function (e) {
        e.preventDefault();
        var _this = $(this);
        var _parent = _this.parent();
        var _active_cls = 'subjectforreplace_active';
        _parent.addClass(_active_cls).siblings().removeClass(_active_cls);
        $('.subjectforreplace_tabs_content').removeClass(_active_cls);
        $('#'+_parent.data('tab')).addClass(_active_cls);
        if(_parent.hasClass('active_map')){
            mapInit();
        }
    });

    $(document).on('change','input[name=delivery_type]',function () {
        var _this = $(this);
        calcCard(parseInt(_this.data('cost')));
        setDeliveryData();
        if(_this.data('type') === 'pickup' &&  _delivery_data !== undefined){
            if($('#pickup_map').length){
                setTimeout(function () {
                    deliveryTypesMap(_this);
                },0);
            }
        }
        return true;
    });

    $(document).on('submit','#delivery-form',function (e) {
        //e.preventDefault();
        //return false;
    });

    $(document).on('click','.conditions-delivery-site-pickup',function (e) {
        e.preventDefault();
        var data = $(this).data();
        var collection = new ymaps.GeoObjectCollection(null, getPointOptions());
        var placemark = new ymaps.Placemark([parseFloat(data.lat),parseFloat(data.lon)],getPointData(data),getPointOptions('green'));
        $('#cart-form-adressamoviv').text(JSON.stringify(data));
        $('#search_map_points').attr('value',data.address);
        pickup_map.geoObjects.removeAll();
        pickup_map.geoObjects.add(collection);
        collection.add(placemark);
        pickup_map.setBounds(pickup_map.geoObjects.getBounds());
        pickup_map.setZoom(13);
    });

    $(window).keydown(function(event){
        if(event.keyCode == 13) {
            event.preventDefault();
            return false;
        }
    });

    $(document).on('click','.subjectforreplace_icon-search',function (e) {
        e.preventDefault();
        return false;
    });

    $(document).on('click','#change-user-info',function (e) {
        e.preventDefault();
        $.get('/cart/user-contact-form/',{},function (data) {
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

    $(document).on('submit','#user-contact-form',function (e) {
        e.preventDefault();
        var phone_inp = $('#cart-form-phone');
        phone_inp.removeClass('error');
        if(phone_inp.val()){
            $.post('/cart/save-user-contact/',$(this).serialize(),function (data) {
                if(data.success){
                    $('#user-contact-block').html(data.html);
                    $.magnificPopup.close();
                }
            });
        }else{
            phone_inp.addClass('error');
        }
        return false;
    });

    function deliveryTypesMap(_this) {
        pickup_map.geoObjects.removeAll();
        makePickupPoints(_delivery_data,_this.data('tk'));
    }

    function calcCard(cost) {
        var prod_sum = parseInt($('#form-order-products-sum').data('sum'));
        $('#cart-form-delivery-cost span').html(number_format(cost,0,' ',' '));
        $('#cart-form-itog span').html(number_format((prod_sum + cost),0,' ',' ')+' '+'<i class="subjectforreplace_icon-rub"></i>');
    }

    function getDeliveryData(form_data,cb=false) {
        makeLoader();
        $.ajax({
            url: "/cart/get-delivery/",
            type: 'post',
            dataType: 'JSON',
            data: form_data,
            processData: false,
            contentType: false,
            success: function(data) {
                removeLoader();
                _delivery_data = data;
                pickup_map = false;
                $('#delivery-block-content').html(data.delivery_html);
                if(cb && typeof cb == "function"){
                    return cb();
                }
            }
        });
    }

    function mapInit() {
        if(!pickup_map && $('#pickup_map').length){
            pickup_map = new ymaps.Map('pickup_map', {
                center: [55.755, 37.617],
                zoom: 12
            });
            pickupPoints(_delivery_data);
            searchMap();
        }
    }

    function findMap(find) {
        return search_map_array.filter(function (value) {
            return (value.address + "").toLowerCase().indexOf(find.toLowerCase()) != -1;
        });
    }

    function searchMap() {
        var suggestView = new ymaps.SuggestView('search_map_points', {provider: provider, results: 5});
        suggestView.events.add("select", function(e) {
            if(e.get('item') && e.get('item').tk !== undefined){
                var tk = e.get('item').tk;
                var collection = new ymaps.GeoObjectCollection(null, getPointOptions());
                var placemark = new ymaps.Placemark([parseFloat(tk.lat),parseFloat(tk.lon)],getPointData(tk),getPointOptions('green'));
                pickup_map.geoObjects.removeAll();
                pickup_map.geoObjects.add(collection);
                collection.add(placemark);
                pickup_map.setBounds(pickup_map.geoObjects.getBounds());
                pickup_map.setZoom(13);
            }
        });
    }

    function pickupPoints(data) {
        if(data.delivery !== undefined){
            var checked_delivery = $("#delivery-form").find("input[name=delivery_type]:checked");
            var tk_id = checked_delivery.data('type') == 'pickup' ? checked_delivery.data('tk') : '';
            setDeliveryData();
            makePickupPoints(data,tk_id);
        }
    }

    function makePickupPoints(data,tk_id='') {
        geoObjects = [];
        search_map_array = [];
        if(data.delivery !== undefined && data.delivery.pickupPoints !== undefined){
            var i = 0;
            if(tk_id){
                var collection = new ymaps.GeoObjectCollection(null, getPointOptions());
                pickup_map.geoObjects.add(collection);
                $.each(data.delivery.pickupPoints[tk_id],function (k,v) {
                    var placemark = new ymaps.Placemark([parseFloat(v.lat),parseFloat(v.lon)],getPointData(v),getPointOptions());
                    collection.add(placemark);
                    search_map_array.push(v);
                    i++;
                });
            }else{
                $.each(data.delivery.pickupPoints,function (tk,points) {
                    var collection = new ymaps.GeoObjectCollection(null, getPointOptions());
                    pickup_map.geoObjects.add(collection);
                    $.each(points,function (k,v) {
                        var placemark = new ymaps.Placemark([parseFloat(v.lat),parseFloat(v.lon)],getPointData(v),getPointOptions());
                        collection.add(placemark);
                        search_map_array.push(v);
                        i++;
                    });
                });
            }
            pickup_map.setBounds(pickup_map.geoObjects.getBounds());
        }
    }

    function getPointData(data){
        var btn_style = 'background-color: #ee254a; display: inline-block; padding: 5px 20px; color: #fff; text-decoration: none; margin-top: 10px;';
        return {
            balloonContentHeader: '<strong>'+data.point +': '+ data.address + '</strong>',
            balloonContentBody: 'Режим работы: <strong>' + data.work_schedule + '</strong><br /> Телефон: <i>' + data.telephone + '</i><br/>'+
                '<a class="pickup_btn conditions-delivery-site-pickup" style="'+btn_style+'" data-lat="'+data.lat+'" data-lon="'+data.lon+'" data-id="'+data.id+'" data-address="'+data.address+'" data-code="'+data.code+'" data-city_code="'+data.city_code+'" data-work_schedule="'+data.work_schedule+'" data-telephone="'+data.telephone+'" data-point="'+data.point+'" href="#">Выбрать</a>',
            clusterCaption: data.address,
        };
    }

    function getPointOptions(color='red'){
        return {
            balloonMaxWidth: 300,
            preset: 'islands#'+color+'DotIcon',
            autoPanDuration: 300
        };
    }

    function setDeliveryData() {
        var delivery = $("#delivery-form").find("input[name=delivery_type]:checked");
        if(delivery.length){
            $("#cart-form-delivery").val(delivery.data('deliver'));
            $("#cart-form-payment").val(delivery.data('pay'));
            $("#cart-form-delivery_cost").val(delivery.data('cost'));
            $("#cart-form-id-delivery-price").val(delivery.data('price-id'));
            $("#cart-form-delivery_prime").val(delivery.data('prime'));
            return delivery;
        }
        return false;
    }

    function addressData() {
        $("#cart-form-address").suggestions({
            token: _dadata_token,
            type: "ADDRESS",
            constraints: {
                locations: {
                    city: ($("#cart-fast-city-hidden").val()).split(",")[0]
                }
            },
            language: "ru",
            hint: "",
            onSelect: function(suggestion,changed){
                var address_detail = $("#cart-form-address-detail");
                var data = suggestion.data;
                if(data.city) { address_json.city = data.city; }
                if(data.region) { address_json.region = data.region; }
                if(data.street_with_type) { address_json.street = data.street_with_type; }
                if(data.house) { address_json.house = data.house; }
                if(data.block_type) { address_json.stroenie = data.block_type; }
                if(data.flat_type) { address_json.flat = data.flat; }
                if(data.postal_code) { address_json.index = data.postal_code; }
                address_detail.val(JSON.stringify(address_json));
            }
        });
    }

    function getData(country=''){
        country = (country ? country : 'Россия');
        return {
            token: _dadata_token,
            type: "ADDRESS",
            constraints: {
                locations: { country: country },
            },
            language: "ru",
            hint: "",
            bounds: "city-settlement",
            formatSelected: function(suggestion){
                var address = [];
                var city = $("#cart-fast-city-hidden");
                var address_detail = $("#cart-form-address-detail");
                var data = suggestion.data;
                if(data.city){
                    address.push(data.city);
                    address_json.city = data.city;
                }
                if(data.region_with_type){
                    address.push(data.region_with_type);
                    address_json.region = data.region_with_type;
                }
                city.val(address.join(", "));
                address_detail.val(JSON.stringify(address_json));
            },
            onSelect: function(suggestion,changed){
                if(changed){
                    var form_data = new FormData(form);
                    form_data.append('action','change_city');
                    getDeliveryData(form_data,function () {
                        addressData();
                    });
                }
            }
        };
    }
});