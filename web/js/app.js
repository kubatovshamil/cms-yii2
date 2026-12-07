$(function () {
    "use strict";
    window.__Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    function app() {
        initSelect2();
        initTooltips();
        initSelectPicker();
        initTransliterateInput();
        initUpdateCenter(function (data) {
           if(data.count && parseInt(data.count) > 0){
                $('.cms_update-center_actions').html('<span class="badge badge-danger right">'+data.count+'</span>');
                if($('#update-center-updates-cart').length){
                    $('#update-center-updates-cart').html(data.view);
                }
           }else{
               if($('#update-center-updates-cart').length){
                   $('#update-center-updates-cart').html('<p>Нет доступных обновлений</p>');
               }
           }
        });
    }
    app();
});
function transliterate(s,opt={}){
    s = String(s);
    opt = Object(opt);
    var defaults = {
        'delimiter': '_',
        'limit': undefined,
        'lowercase': true,
        'replacements': {},
        'transliterate': (typeof(XRegExp) === 'undefined') ? true : false
    };
    for (var k in defaults) {
        if (!opt.hasOwnProperty(k)) {
            opt[k] = defaults[k];
        }
    }
    var char_map = {
        'А': 'A', 'Б': 'B', 'В': 'V', 'Г': 'G', 'Д': 'D', 'Е': 'E', 'Ё': 'Yo', 'Ж': 'Zh',
        'З': 'Z', 'И': 'I', 'Й': 'J', 'К': 'K', 'Л': 'L', 'М': 'M', 'Н': 'N', 'О': 'O',
        'П': 'P', 'Р': 'R', 'С': 'S', 'Т': 'T', 'У': 'U', 'Ф': 'F', 'Х': 'H', 'Ц': 'C',
        'Ч': 'Ch', 'Ш': 'Sh', 'Щ': 'Sh', 'Ъ': '', 'Ы': 'Y', 'Ь': '', 'Э': 'E', 'Ю': 'Yu',
        'Я': 'Ya',
        'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'е': 'e', 'ё': 'yo', 'ж': 'zh',
        'з': 'z', 'и': 'i', 'й': 'j', 'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o',
        'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u', 'ф': 'f', 'х': 'h', 'ц': 'c',
        'ч': 'ch', 'ш': 'sh', 'щ': 'sh', 'ъ': '', 'ы': 'y', 'ь': '', 'э': 'e', 'ю': 'yu',
        'я': 'ya',
    };
    // Make custom replacements
    for (var k in opt.replacements) {
        s = s.replace(RegExp(k, 'g'), opt.replacements[k]);
    }
    if (opt.transliterate) {
        for (var k in char_map) {
            s = s.replace(RegExp(k, 'g'), char_map[k]);
        }
    }
    var alnum = (typeof(XRegExp) === 'undefined') ? RegExp('[^a-z0-9]+', 'ig') : XRegExp('[^\\p{L}\\p{N}]+', 'ig');
    s = s.replace(alnum, opt.delimiter);
    s = s.replace(RegExp('[' + opt.delimiter + ']{2,}', 'g'), opt.delimiter);
    s = s.substring(0, opt.limit);
    s = s.replace(RegExp('(^' + opt.delimiter + '|' + opt.delimiter + '$)', 'g'), '');
    return opt.lowercase ? s.toLowerCase() : s;
}
function initTransliterateInput() {
    $(document).on('input','.transliterate-input',function () {
        var _this = $(this);
        var t = _this.val();
        var tt = transliterate(t);
        var el_to = $(_this.data('to'));
        el_to.val(tt);
    });
}
function initSelect2() {
    if($('.select2').length){
        $('.select2').each(function () {
            var _this = $(this);
            _this.select2({
                theme: 'bootstrap4',
                placeholder: _this.data('placeholder'),
                allowClear: true
            });
        });
    }
}
function initSelectPicker() {
    if($('.selectpicker').length){
        $('.selectpicker').each(function () {
            $(this).selectpicker();
        });
    }
}
function initTooltips() {
    if($('[data-toggle=tooltip]').length){
        $('[data-toggle=tooltip]').tooltip();
    }
}
function showLader(append_to='body') {
    var loader =
    '<div id="app-loader-content">' +
        '<div class="app-loader-body">' +
            '<div class="lds-roller">' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
                '<div></div>' +
            '</div>' +
        '</div>' +
    '</div>';
    $(append_to).append(loader);
}
function removeLoader() {
    $('#app-loader-content').remove();
}
function initUpdateCenter(cb='') {
    if(!$('body').hasClass('login-page')){
        $.ajax({
            url: '/cms/update-center/find-updates/',
            data: {},
            cache: false,
            processData: false,
            contentType: false,
            type: 'POST',
            success: function (data) {
                if(cb && typeof cb === "function"){
                    cb(data);
                }
            }
        });
    }
}
