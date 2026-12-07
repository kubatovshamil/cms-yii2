$(document).ready(function () {
    var city_input = document.getElementById("cart-form-city");
    var country_input = document.getElementById("cart-form-country");
    var form = document.getElementById("ordering-form");
    var address_json = {
        city: '',
        region: '',
        street: '',
        house: '',
        stroenie: '',
        flat: '',
        index: ''
    };
    var error_cls = "error";
    var iti = window.intlTelInput(city_input,{
        preferredCountries: ["ru","kz","by","ua"],
        utilsScript: "/libs/intl-tel-input/js/utils.js",
        customPlaceholder : function(selectedCountryPlaceholder,selectedCountryData){
            return "";
        }
    });

    iti.setCountry(country_input.value ? country_input.value : 'ru');

    (function () {
        var form_data = new FormData(form);
        form_data.append('action','change_country');
        getDeliveryData(form_data);
    })();


    $("#cart-form-city").suggestions(getData());

    $("#cart-form-city").on("close:countrydropdown", function(e) {
        var country = iti.getSelectedCountryData().iso2;
        var accept_countries = {
            "ru": "Россия",
            "ua": "Украина",
            "kz": "Казахстан",
            "by": "Беларусь"
        };
        country_input.value = country;
        if(country){
            if(accept_countries[country] !== undefined){
                $(this).suggestions(getData(accept_countries[country]));
            }
            var form_data = new FormData(form);
            form_data.append('action','change_country');
            getDeliveryData(form_data);
        }
    });

    $("input[data-required]").on('change keyup',function () {
       $(this).removeClass('error');
    });

    $("#ordering-form").on("beforeSubmit",function(event) {
        var _this = $(this);
        var _valid = true;
        _this.find("input[data-required]").removeClass('error').each(function () {
            if(!$(this).val()){
                $(this).addClass('error');
                _valid = false;
            }
        });
        return _valid;
    });

    $("#cart-form-address").suggestions({
        token: "ead15382139f22b3155ec8f27efb2bab2c78f7f3",
        type: "ADDRESS",
        constraints: {
            locations: {
                city: $("#cart-fast-city").val() ? $("#cart-fast-city").val() : 'Москва'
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

    $(document).on('click','.show-win-text',function (e) {
        e.preventDefault();
        $('body').append(
            '<div class="win">' +
                '<div class="win__overload"></div>'+
                '<div class="win__row">'+
                    '<div class="win__content">'+
                        $(this).data('text')+
                        '<span class="win__close">×</span>'+
                    '</div>'+
                '</div>'+
            '</div>'
        );
    });

    $(document).on('change','input[name=delivery_type]',function () {
        calcCard(parseInt($(this).data('cost')));
        setDeliveryData();
    });

    $(document).on('click','.win__close,.win__overload',function (e) {
       $(this).closest('.win').remove();
    });

    $(document).on('change','#pickup_addresses .ppi_radio',function () {
       $('#pickup_addresses .ppi_label').removeClass('selected');
       $('#cart-form-adressamoviv').text('');
       if($(this).prop('checked')){
           var value = $('#ppt-'+$(this).data('id')).text();
           $(this).closest('label').addClass('selected');
           $('#cart-form-adressamoviv').text(value);
       }else{
           $(this).closest('label').removeClass('selected');
       }
    });

    function calcCard(cost) {
        var prod_sum = parseInt($('#form-order-products-sum').data('sum'));
        $('#cart-form-delivery-cost span').text(number_format(cost,0,' ',' '));
        $('#cart-form-itog span').text(number_format((prod_sum + cost),0,' ',' '));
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
                if(data.delivery_html !== undefined){
                    $("#form-delivery-block").html(data.delivery_html);
                    calcCard(parseInt(data.delivery.recommended_price));
                    setDeliveryData();
                    pickupPoints(data);
                }
                if(cb && typeof cb == "function"){
                    return cb();
                }
            }
        });
    }

    function pickupPoints(data) {
        if(data.delivery !== undefined){
            var checked_delivery = setDeliveryData();
            makePickupPoints(data,(checked_delivery.length ? checked_delivery.data('tk') : ''));
        }
    }

    function makePickupPoints(data,tk_id='') {
        if(data.delivery !== undefined && data.delivery.pickupPoints !== undefined){
            if(data.delivery.pickupPoints !== undefined){
               var html = '';
               $.each(data.delivery.pickupPoints,function (tk,points) {
                   $.each(points,function (k,v) {
                      var value = JSON.stringify(v);
                      html +=
                          '<li id="pp-'+v.id+'" class="pickup-point '+(tk_id != tk ? 'hidden' : '')+'" data-tk="'+tk+'">' +
                                '<label class="ppi_label" for="ppi-'+v.id+'">'+
                                    '<input data-id="'+v.id+'" class="ppi_radio" id="ppi-'+v.id+'" type="radio" name="pickup_point">'+(v.point + ', '+v.address+'<br> Режим работы: '+v.work_schedule+'<br> Телефон: '+v.telephone) +
                                    '<textarea id="ppt-'+v.id+'" style="display: none;">'+value+'</textarea>'+
                                '</label>'+
                          '</li>';
                   });
               });
               $('#pickup_addresses ul').html(html);
            }
        }
    }

    function getPickupPoints(tk) {
        $('#pickup_addresses ul li').addClass('hidden');
        $('#pickup_addresses ul li[data-tk="'+tk+'"]').removeClass('hidden');
    }

    function setDeliveryData() {
        var delivery = $("#form-delivery-block").find("input[name=delivery_type]:checked");
        if(delivery.length){
            $("#cart-form-delivery").val(delivery.data('deliver'));
            $("#cart-form-payment").val(delivery.data('pay'));
            $("#cart-form-delivery_cost").val(delivery.data('cost'));
            $("#cart-form-id-delivery-price").val(delivery.data('price-id'));
            $("#cart-form-delivery_prime").val(delivery.data('prime'));
            if(delivery.data('type') == 'pickup' && delivery.data('tk') != 3){
                $('#pickup_addresses').removeClass('hidden');
                $('#delivery-address-row').addClass('hidden');
            }else{
                $('#pickup_addresses').addClass('hidden');
                $('#delivery-address-row').removeClass('hidden');
                $('#cart-form-adressamoviv').text('');
            }
            getPickupPoints(delivery.data('tk'));
            return delivery;
        }
        return false;
    }

    function getData(country){
        return {
            token: "ead15382139f22b3155ec8f27efb2bab2c78f7f3",
            type: "ADDRESS",
            constraints: {
                locations: { country: country },
            },
            language: "ru",
            hint: "",
            bounds: "city-settlement",
            formatSelected: function(suggestion){
                var address = [];
                var city = $("#cart-fast-city");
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
                    getDeliveryData(form_data);
                    $("#cart-form-address").suggestions({
                        token: "ead15382139f22b3155ec8f27efb2bab2c78f7f3",
                        type: "ADDRESS",
                        constraints: {
                            locations: {
                                city: ($("#cart-fast-city").val()).split(",")[0]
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
            }
        }
    }
});