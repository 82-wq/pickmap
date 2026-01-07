$(document).ready(function () {
    if (!localStorage.getItem('api_list')) refreshApiLocalStorage(); else if (!localStorage.getItem('permissions')) refreshPermissionLocalStorage();

    if (!localStorage.getItem('language_list')) getLanguages();
    languageList('en', 'from_lang');
    languageList('fa', 'to_lang');
});

function checkIsPrevious(parameter) {
    if (parameter == '« قبلی' || parameter == '&laquo; قبلی' || parameter == '&laquo; Previous' || parameter == 'قبلی' || parameter == 'Previous') {
        return true;
    }
    return false;
}

function checkIsNext(parameter) {
    if (parameter == 'بعدی »' || parameter == 'بعدی &raquo;' || parameter == 'Next &raquo;' || parameter == 'بعدی' || parameter == 'Next') {
        return true;
    }
    return false;
}

function checkHttpStatusCode(code) {

    if (code === 200 || code === 201) {
        return true;
    } else if (code === 403) {
        toastr.error("Access Denied!");
        return false;
    }
    return false;
}

async function axiosGet(url, parameter = null, callback) {
    try {
        let response = await axios.get(url, {params: parameter});
        if (checkHttpStatusCode(response.status)) {
            return callback(response.data)
        } else {
            return false;
        }
    } catch (error) {
        checkHttpStatusCode(error.status)
        if (error?.response?.data?.errors) {
            Object.values(error?.response?.data?.errors).map((item) => toastr.error(item[0]));
        }
    }
}


async function axiosPost(url, body = null, callback,uploadProgressCallBack) {
    try {
        const res = await axios.post(url, body,{ headers: {
                'Content-Type': 'multipart/form-data'
            },
            onUploadProgress: (progressEvent) => {
                // Calculate the upload progress
                const { loaded, total } = progressEvent;
                const percentCompleted = Math.round((loaded * 100) / total);
                if(percentCompleted){
                    return uploadProgressCallBack(percentCompleted);
                }
                return false;
            }
        });
        if (checkHttpStatusCode(res.status)) {
            return callback(res.data)
        } else {
            return false;
        }
    } catch (error) {
        checkHttpStatusCode(error.status)
        if (error?.response?.data?.errors) {
            Object.values(error?.response?.data?.errors).map((item) => toastr.error(item[0]));
        }
    }
}


async function axiosDelete(url, body = null, callback) {
    try {
        const res = await axios.delete(url, body);
        if (checkHttpStatusCode(res.status)) {
            return callback(res.data)
        } else {
            return false;
        }
    } catch (error) {
        checkHttpStatusCode(error.status)
        if (error?.response?.data?.errors) {
            Object.values(error?.response?.data?.errors).map((item) => toastr.error(item[0]));
        }
    }
}

let debounceTimer;
function debounce(func, delay) {
    return function(...args) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            func.apply(this, args);
        }, delay);
    };
}
function getLanguages() {
    $.ajax({
        type: 'get',
        method: 'get',
        url: "/api/micro-service/translate/languages",
        cache: true,
        success: function (result) {
            localStorage.setItem('language_list', JSON.stringify(result));
        }
    });
}

function refreshApiLocalStorage() {
    // get permissions
    refreshPermissionLocalStorage()

    // get api_list
    $.ajax({
        type: 'get', method: 'get', url: "/api/panel/v1/main/list", success: function (result) {
            localStorage.setItem('api_list', JSON.stringify(result));
            flash('storage update :) ');
        }
    })
}

function refreshPermissionLocalStorage() {
    $.ajax({
        type: 'get', method: 'get', url: "/api/panel/v1/user/permissions", success: function (result) {
            localStorage.setItem('permissions', JSON.stringify(result.data));
        }
    })
}

function checkPermission(permission) {
    let localStoragePermissions = JSON.parse(localStorage.getItem('permissions'));
    if (!localStoragePermissions) {
        refreshPermissionLocalStorage();
        setTimeout(function () {
            location.reload()
        }, 1000);
    } else {
        if (localStoragePermissions.is_super_admin) {
            return true;
        } else {
            return localStoragePermissions.permissions.includes(permission);
        }
    }
}

// generate button by permission
function generateShowModalData(permission, id) {
    // permission = route.show
    if (checkPermission(permission)) {
        return '<a class="action-icon btn-modal" href="javascript:void(0);" onclick="show_modal_data(' + id + ')" title="show" data-toggle="modal" data-target="#showModalData"><i class="ti-info-alt"></i></a>';
    }
    return '';
}

function generateShowButton(permission, id, route) {
    // permission = route.show & route(permission, id)
    if (checkPermission(permission)) {
        return '<a class="action-icon btn-show" href="' + route + '/' + id + '" title="show"><i class="ti-info-alt"></i></a>';
    }
    return '';
}

function generateEditButton(permission, id, route) {
    // permission = route.edit & route(permission, id)
    if (checkPermission(permission)) {
        return '<a class="action-icon btn-edit" href="' + route + '/' + id + '" title="edit" ><i class="ti-write "></i></a>';
    }
    return '';
}

function generateDeleteButton(permission, id, route) {
    // permission = route.destroy & route(permission, id)
    //if (checkPermission(permission)) {
        return '<a class="action-icon btn-delete" data-id="' + id + '" href="javascript:void(0);" data-href="' + route + '/' + id + '" title="delete" id="btn_row_' + id + '" onclick="deleteRow(' + id + ')"><i class="ti-trash "></i></a>';
   // }
    return '';
}

function generateShowModalButton(permission, id, targetModal, icon = 'ti-info-alt', text = null) {
    // permission = route.edit
    let aText = "<i class='" + icon + "'></i>";
    if (text) {
        aText = text;
    }
    //if (checkPermission(permission)) {
        return "<a class='action-icon btn-modal' href='javascript:void(0);' data-id='" + id + "' data-bs-toggle='modal' data-bs-target='#" + targetModal + "'>" + aText + "</a>";
    //}
    return '';
}


$(".refresh_api_localStorage").on('click', function () {
    flash('please wait ... ', 'warning');
    refreshApiLocalStorage();
});

function ajaxSender(url, type = 'get', method = 'post', parameter = null, callback, loading = true, json = false) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content'), // "Authorization": 'Bearer ' + $('meta[name="api_token"]').attr('content'),
            "Accept": "application/json", // "Content-Type": "application/json", + '&_method=' + method + '&_token='
        }
    });
    $.ajax({
        async: true,
        url: url,
        type: type,
        _method: method,
        dataType: 'json',
        data: parameter + '&_method=' + method,
        success: function (data) {
            callback(data);
        },
        error: function (data) {
            $(".loaderParent").addClass("d-none");
            showLoading(false);
            $.each(data.responseJSON.errors, function (key, value) {
                flash(value[0], 'error');
            });
        },
        statusCode: {
            499: function () {
                $('.modal').modal('hide');
            }
        }
    });
}


function URL_add_parameter(url, param, value) {
    var hash = {};
    var parser = document.createElement('a');

    parser.href = url;

    var parameters = parser.search.split(/\?|&/);

    for (var i = 0; i < parameters.length; i++) {
        if (!parameters[i]) continue;

        var ary = parameters[i].split('=');
        hash[ary[0]] = ary[1];
    }

    hash[param] = value;

    var list = [];
    Object.keys(hash).forEach(function (key) {
        list.push(key + '=' + hash[key]);
    });

    parser.search = '?' + list.join('&');
    return parser.href;
}

function urlAddParameter(parameter, value) {
    history.pushState(null, null, URL_add_parameter(location.href, parameter, value));
}


function getUrlParameter(name,def = '') {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? def : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

function getUrlVars() {
    var vars = [], hash;
    var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
    for (var i = 0; i < hashes.length; i++) {
        hash = hashes[i].split('=');
        vars.push(hash[0]);
        vars[hash[0]] = hash[1];
    }
    return vars;
}

function getAllParametr() {
    var urlParams = new URLSearchParams(window.location.search);
    var country_id = urlParams.has('country_id') ? urlParams.get('country_id') : null;
    var state_id = urlParams.has('state_id') ? urlParams.get('state_id') : null;
    var city_id = urlParams.has('city_id') ? urlParams.get('city_id') : null;
    var institute_id = urlParams.has('institute_id') ? urlParams.get('institute_id') : null;
    var faculty_id = urlParams.has('faculty_id') ? urlParams.get('faculty_id') : null;
    var field_id = urlParams.has('field_id') ? urlParams.get('field_id') : null;
    return {
        'category_id': country_id,
        'state_id': state_id,
        'city_id': city_id,
        'institute_id': institute_id,
        'faculty_id': faculty_id,
        'field_id': field_id
    };
}

$('.urlAddParameter').change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
    table.data(urlParameterListObject()).ajax.reload(null, false);
});


$('.urlAddParameterFilterAddress').change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
    showAddressListTable.data(urlParameterListObject()).ajax.reload(null, false);
});

function urlParameterListObject() {
    let json = {};
    let search = location.search.substring(1);
    if (search) {
        json = JSON.parse('{"' + decodeURI(search).replace(/"/g, '\\"').replace(/&/g, '","').replace(/=/g, '":"') + '"}');
    }
    return json;
}

//redirect
function gotoedit(route, id) {
    var editurl = window.location.href;
    if (editurl.indexOf("/edit") <= 0) {
        window.location.href = '/' + route + '/' + id + '/edit';
    }
}

$('.formAjax').on('submit', function (e) {
    // return;
    e.preventDefault();
    let myform = $(this);
    let disabled = myform.find(':input:disabled').removeAttr('disabled');
    let formdata = myform.serialize();
    let log = $(this).attr('data-log');
    let id = $(this).attr('id');
    let formReset = $(this).attr('data-form-reset');
    let doInCallback = $(this).attr('data-doInCallback');
    let disableBtn = $(this).attr('data-disableBtn') ?? 'false';
    let setSelect2 = $(this).attr('data-select2');
    let showFlash = $(this).attr('data-flash');
    let showMessage = $(this).attr('data-show-messgae');
    let loaderClose = $(this).attr('data-loader-close');
    let reloadFunction = $(this).attr('data-reload-function');
    let FunctionName = $(this).attr('data-function-name');
    let FunctionRunDelay = $(this).attr('data-function-run-delay') ? $(this).attr('data-function-run-delay') : 2000;
    let storage = $(this).attr('data-localstorage-reload');
    let closeModal = $(this).attr('data-close-modal-after');
    let ModalID = $(this).attr('data-modal-id');
    let datatable = $(this).attr('data-table-reload') ? $(this).attr('data-table-reload') : 'false';
    let datatableId = $(this).attr('data-table-id');
    let pageReload = $(this).attr('data-page-reload') ? $(this).attr('data-page-reload') : 'false';
    let method = $(this).attr('data-method') ? $(this).attr('data-method') : this.method;
    // if (disableBtn == 'true'){
    //     myform.find('button[type="submit"]').prop('disabled',true)
    // }
    ajaxSender(this.action, this.method, method, formdata, function (reponse) {
        if (showFlash === 'true') {
            flash(reponse.message, 'success');
        }

        if (doInCallback) {
            eval(doInCallback)
        }

        if (showMessage === 'true') {
            flash(reponse.message, reponse.type);
        }

        if (log === 'true') {
            console.log(reponse.message);
        }
        if (storage === 'true') {
            refreshApiLocalStorage();
        }

        if (closeModal === 'true') {
            if (! reponse.type || ! reponse.type =='error') {
                $("#" + ModalID).modal('hide');
            }
            // document.getElementsByTagName('body')[0].style.overflow = 'auto';
        }
        if (reloadFunction === 'true') {
            delayToRun(function () {
                executeFunctionByName(FunctionName, window, arguments);
            }, FunctionRunDelay);
        }
        if (datatable === 'true') {
            if (datatableId) {
                $("#" + datatableId).DataTable().ajax.reload();
            } else {
                table.ajax.reload();
            }
        }
        if (pageReload === 'true') {
            location.reload();
        }
        if (formReset === 'true') {
            document.getElementById(id).reset();
        }
        if (setSelect2 === 'true') {
            delayToRun(function () {
                $(".select2").select2();
            }, 2000);
        }
        if (disableBtn == 'true'){
            myform.find('button[type="submit"]').prop('disabled',false)
        }
        $(".loaderParent").addClass('d-none');
        disabled.attr('disabled', 'disabled');
    });
    // if (disableBtn == 'true'){
    //     myform.find('button[type="submit"]').prop('disabled',false)
    // }
});


function executeFunctionByName(functionName, context /*, args */) {
    var args = Array.prototype.slice.call(arguments, 2);
    var namespaces = functionName.split(".");
    var func = namespaces.pop();
    for (var i = 0; i < namespaces.length; i++) {
        context = context[namespaces[i]];
    }
    return context[func].apply(context, args);
}

//falsh alert
function flash(message, color = 'success', isReload = false) {
    toastr[color](message);
    if (isReload) {
        location.reload()
    }
}

toastr.options = {
    "closeButton": true,
    "debug": false,
    "newestOnTop": false,
    "progressBar": true,
    "positionClass": "toast-bottom-right",
    "preventDuplicates": false,
    "onclick": null,
    "showDuration": "300",
    "hideDuration": "1000",
    "timeOut": "7000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut",
    "rtl": false
}

//onchange action
// $('select.country_id').change(function (e) {
//     stateList(this.value, null);
// });


function generateItems(visa_id = 0, parent_id = 0, where, selected = null) {
    const parameter = 'visa_id=' + visa_id + '&parent_id=' + parent_id + '&for=' + where;
    ajaxSender('/items/list', 'get', 'get', parameter, function (response) {
        let text = makeOptionSelect("please choose", response.data, selected, true);
        if (parent_id == 0) {
            $("select.parent_id").html(text);
        } else {
            $("select.item_id").html(text);
        }

    });
}

//generate select
function languageList(selected = null, id = null) {
    var obj = JSON.parse(localStorage.getItem('language_list'));
    var filter = $("select.language_id").data('filter');
    var text = '';
    $.each(obj.data, function (key, value) {
        text += '<option value="' + key + '"' + isSelected(key, selected) + '>' + value + '</option>';
    });
    $("select#" + id).html(text);
}

//generate select
function countryList(selected = null) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.country_id").data('filter');
    var text = makeOptionSelect('choose country', obj.data.countries, selected, filter);
    $("select.country_id").html(text);
}

function stateList(parent = null, selected = null) {
    const obj = JSON.parse(localStorage.getItem('api_list'));
    let children = null;
    if (obj.data.countries.find(x => x.id == parent)) {
        children = obj.data.countries.find(x => x.id == parent).states;
    }
    const text = makeOptionSelect("Please choose", children, selected, false);
    $("select.state_id").html(text);
}


function cityList(parent = null, selected = null, tag = null) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.city_id").data('filter');
    var children = null;
    var text = null;
    $.each(obj.data.countries, function (key, value) {
        if (states = value.states.find(x => x.id == parent)) {
            text = makeOptionSelect('choose city', states.cities, selected, filter);
        }
    });
    if (tag) {
        $(tag).find('select.city_id').html(text);
    } else {
        $("select.city_id").html(text);
    }
}

function serviceList(selected = null, tag = null, type = null) {

    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.service_id").data('filter');
    var text = filter ? '<option value="" selected>All items</option>' : '';
    text += '<option value="" disabled selected>Select Service</option>';
    if (obj.data.services != null) {
        if (type != null) {
            $.each(obj.data.services, function (key, value) {
                if (value.type === type) {
                    text += '<option value="' + value['id'] + '" data-price="' + value['price'] + '" data-unit="' + value['unit'] + '" data-amount="' + value['amount'] + '" ' + isSelected(value['id'], selected) + '>' + value['name'] + '</option>';
                }
            });
        } else {
            $.each(obj.data.services, function (key, value) {
                text += '<option value="' + value['id'] + '" data-price="' + value['price'] + '" data-unit="' + value['unit'] + '" data-amount="' + value['amount'] + '" ' + isSelected(value['id'], selected) + '>' + value['name'] + '</option>';
            });
        }

    }
    if (tag) {
        $(tag).find('select.service_id').html(text);
    } else {
        $("select.service_id").html(text);
    }
}


function makeOptionWithGroupSelect(placeholder, data, children = null, grandchild = null, selected = null) {
    var text = '<option value="" selected disabled>' + placeholder + '</option>';
    if (data != null) {
        $.each(data, function (key, value) {
            text += '<optgroup label="' + value['name'] + '">';
            $.each(value[children], function (key2, value2) {
                if (grandchild == null) {
                    text += '<option value="' + value2['id'] + '" ' + isSelected(value2['id'], selected) + '>' + value2['name'] + '</option>';
                } else {
                    $.each(value2[grandchild], function (key3, value3) {
                        text += '<option value="' + value3['id'] + '" ' + isSelected(value3['id'], selected) + '>' + value2['name'] + ' -> ' + value3['name'] + '</option>';
                    });
                }
            });
            text += '</optgroup>'
        });
    }
    return text;
}

function makeOptionSelect(placeholder, data, selected = null, filter = false) {
    if (filter) {
        text += '<option value="" selected>all Item</option>';
    } else if (placeholder != null) {
        var text = '<option value="" disabled selected>' + placeholder + '</option>';
    }
    var title;
    if (data != null) {
        $.each(data, function (key, value) {
            if (value['name']) {
                title = value['name'];
            } else {
                title = value['title'];
            }
            text += '<option value="' + value['id'] + '" ' + isSelected(value['id'], selected) + '>' + title + '</option>';
        });
    }
    return text;
}


function isSelected(id, selected) {
    if (Array.isArray(selected) && jQuery.inArray(id, selected) !== -1) {
        return 'selected';
    } else if (id == selected) {
        return 'selected';
    }
    return '';
}

function validateError(id) {
    var idvalue = document.getElementById(id).value;
    $('#result_span_' + id).remove();
    if (idvalue == null || idvalue == '') {
        var title = id + ' is empty!';
        flash(title, 'danger');
        $("#" + id).addClass('is-invalid');
        $("#" + id).after('<span class="text-danger" id="result_span_' + id + '">' + title + '</span>');
        return false;
    }
    return true;
}

function select_all_option(id) {
    var item = document.getElementById(id).value;
    var arr = [];
    if (item == 'all') {
        $("#" + id + " option").each(function () {
            if ($(this).val() != '' && $(this).val() != 'all') {
                arr.push($(this).val());
            }
        });
        $('#' + id).val(arr);
        $('#' + id).trigger('change');
    }
}

//other script

$(".ajaxLoader").on('click', function () {
    $(".loaderParent").removeClass("d-none");
});

$(document).ready(function () {
    $("#going_to_top_div").hide();
    $("body").removeClass('right-bar-enabled');
    // $(".form-validate").parsley();
    window.onscroll = function () {
        scrollFunction()
    };
});

function scrollFunction() {
    if (document.body.scrollTop > 450 || document.documentElement.scrollTop > 450) {
        $("#going_to_top_div").fadeIn(500);

    } else {
        $("#going_to_top_div").fadeOut(500);
    }
}

function deleteRow(id, datatableId = 'table') {
    $.confirm({
        title: 'Delete this item?', content: '', buttons: {
            confirm: {
                btnClass: 'btn-danger', action: function () {
                    ajaxSender($("#btn_row_" + id).attr('data-href'), 'post', 'delete', null, function (response) {
                        flash(response.message, 'success');
                        $("a#btn_row_" + id).closest('tr').remove();
                        customDelete();
                    });
                }
            }, cancel: function () {
            },
        }
    });
}

function deleteSweetAlert(href, callback) {
    Swal.fire({
        title: "حذف بشه؟",
        text: "برای حذف مورد انتخاب شده روی حذف کلیک کنید!",
        icon: "warning",
        showCancelButton: true,
        cancelButtonText: "نه! حذف نکن",
        confirmButtonText: "حذف",
        customClass: {
            confirmButton: 'btn-danger',
            cancelButton: 'btn-soft-secondary'
        },
    }).then((result) => {
        if (result.isConfirmed) {
            axiosDelete(href, null, function (res) {
                return callback(res);
            })
        } else {

        }
    });
}

function customDelete() {
}

function showMore(id) {
    document.getElementById(id).classList.toggle('d-none');
}

function loadingGif(width = "75%") {
    return "<img src='/assets/panel/images/search.gif' class='d-block m-auto filter_brightness_lighter' width=" + width + "/>";
}

function loadingHtml(width = "50%") {
    return '<div style="width:' + width + '" class="d-block m-auto"><div class="dot-stage"><div class="dot-floating"></div></div></div>';
}
function loadingSpinner(width = "50%",SpinnerSize = '15px',color = 'text-primary') {
    return '<div style="width:' + width + '" class="d-inline m-auto spsp"><div class="spinner-border m-0 '+color+'" style="width: '+SpinnerSize+';height: '+SpinnerSize+';" role="status"></div></div>';
}

// function loadingHtml(){
//     return '<div class="w-100 d-block m-auto p-5"><div id="loading-span" class="loading m-auto"><span> درحال بارگذاری</span></div></div>';
// }


function scroll_to(id) {
    $('html, body').animate({
        scrollTop: $("#" + id).offset().top,
    }, 500);
}

var delayToRun = (function () {
    var timer = 0;
    return function (callback, ms) {
        clearTimeout(timer);
        timer = setTimeout(callback, ms);
    };
})();

$("#success-alert").addClass("in").fadeTo(4000, 500).slideUp(300, function () {
    $("#success-alert").slideUp(300);
});

$('.dropify').dropify();

$('.select2').select2();

$(document).on('select2:open', () => {
    delayToRun(function () {
        document.querySelector('.select2-search__field').focus();
    }, 300);
});

$(".justNumber").on('keydown', function (evt) {
    var key = evt.charCode || evt.keyCode || 0;
    return (key == 8 || key == 9 || key == 46 || key == 110 || key == 190 || (key >= 35 && key <= 40) || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
});

function isEmpty(val) {
    return (val === undefined || val == null || val.length <= 0) ? true : false;
}

// function onlyNumberKey(evt) {
//     var ASCIICode = (evt.which) ? evt.which : evt.keyCode;
//     return !(ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57));
// }
function onlyNumberKey(evt, allowDecimal = true) {
    var ASCIICode = (evt.which) ? evt.which : evt.keyCode;

    // Allow numeric keys (0-9) and backspace
    if ((ASCIICode >= 48 && ASCIICode <= 57) || ASCIICode === 8) {
        return true;
    }

    // Allow decimal point if enabled and not already present in the input
    if (allowDecimal && ASCIICode === 46 && evt.target.value.indexOf('.') === -1) {
        return true;
    }

    // Disallow other characters
    return false;
}
function preDollar(text) {
    return "$" + text;
}

function numberFormat(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function runAnimation(id, type,delay = 1300) {
    $('#' + id).addClass(type + " animate__animated").one("webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend");
    delayToRun(function () {
        $('#' + id).removeClass(type + " animate__animated").one("webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend");
    }, delay);
}

$(".inputNumberEn").on('keydown', function (evt) {
    var key = evt.charCode || evt.keyCode || 0;
    return (key == 8 || key == 9 || key == 46 || key == 110 || key == 190 || (key >= 35 && key <= 40) || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
});
editor_config.selector = ".text-editor";
editor_config.path_absolute = "/";
editor_config.browser_spellcheck = true;
editor_config.setup = function (q) {
    q.on('change', function () {
        tinymce.triggerSave();
    });
};
tinymce.init(editor_config);

// tinymce.addEventListener('mousedown', event => {
//     if (event.target!== document.getElementsByClassName('text-editor')) {
//         inpdocument.getElementsByClassName('text-editor').blur();
//     }
// });


function reloadTinymce(target = '.text-editor', remove = true, delay = 100, height = 300, max_chars = 1000) {
    delayToRun(function () {
        remove ? tinymce.remove() : console.log('remove false');
        tinymce.init({
            selector: target,
            height: height,
            max_chars: max_chars,
            browser_spellcheck: true,
            plugins: ["advlist autolink lists link image charmap print preview hr anchor pagebreak", "searchreplace wordcount visualblocks visualchars code fullscreen", "insertdatetime media nonbreaking save table contextmenu directionality", "emoticons template paste textcolor colorpicker textpattern"],
            toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons",
            nowrap: false,
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            }
        });
    }, delay);
}

if (typeof table !== 'undefined') {
    new $.fn.dataTable.Buttons(table, {
        buttons: [{
            extend: 'copy',
            text: '<i class="fa fa-files-o"></i> Copy',
            titleAttr: 'Copy',
            className: 'btn btn-light mb-2'
        }, {
            extend: 'csv',
            text: '<i class="fa fa-files-o"></i> CSV',
            charset: 'UTF-8',
            bom: true,
            titleAttr: 'CSV',
            className: 'btn btn-light mb-2',
            exportOptions: {
                columns: ':visible'
            }
        }, {
            extend: 'excel',
            text: '<i class="fa fa-files-o"></i> Excel',
            titleAttr: 'Excel',
            charset: 'UTF-8',
            bom: true,
            className: 'btn btn-light mb-2',
            exportOptions: {
                columns: ':visible'
            }
        }, {
            extend: 'pdf',
            text: '<i class="fa fa-file-pdf-o"></i> PDF',
            titleAttr: 'PDF',
            charset: 'UTF-8',
            bom: true,
            className: 'btn btn-light mb-2',
            exportOptions: {
                columns: ':visible'
            }
        }, {
            extend: 'print',
            text: '<i class="fe-printer"></i> Print',
            titleAttr: 'Print',
            className: 'btn btn-light mb-2',
            exportOptions: {
                columns: ':visible'
            }
        },]
    });
    table.buttons().container().appendTo('#tableActions');
}

// $('.multi-select').multiSelect();
$('.nav-tabs a').on('click', function (e) {
    e.preventDefault()
    $(this).tab('show')
});
var collapseElementList = [].slice.call(document.querySelectorAll('.collapse'));
var collapseList = collapseElementList.map(function (collapseEl) {
    return new bootstrap.Collapse(collapseEl)
});


function initSwitchery2($class, $color, $speed, $size, $secondarycolor) {
    var elems = Array.prototype.slice.call(document.querySelectorAll($class));
    elems.forEach(function (el) {
        if ($(el).data('switchery') != true) {
            new Switchery(el, {color: $color, speed: $speed, size: $size, secondaryColor: $secondarycolor});
            el.onchange = function (e) {
                if ($(this).is(':checked')) {
                    $("#" + $(this).data("id-target")).html("Afficher");
                } else {
                    $("#" + $(this).data("id-target")).html("Masquer");
                }
            }

        }
    });
}

function handleSwitcheryElements() {
    initSwitchery2('.js-switch', '#4263dd', '1s', 'normal', '#dedede');
}

$(document).on('keyup', '.js-filter-table-input', function () {
    var val;
    var $content = $('.js-box-table-search');

    if (val = $(this).val()) {
        $('.js-box-content-table-row', $content).each(function () {
            var patt = new RegExp(val, 'i');
            if (val == '') {
                $(this).closest('tr').show();
                $(this).closest('tr').removeClass('d-none');
            }
            if (patt.test($(this).data('en')) || patt.test($(this).data('fa')) || patt.test($(this).data('search'))) {
                $(this).closest('tr').show();
                $(this).closest('tr').removeClass('d-none');
            } else {
                $(this).closest('tr').hide();
                $(this).closest('tr').addClass('d-none');
            }
        });
    } else {
        $('tr', $content).show();
    }
});

$(document).on('keyup', '.js-filter-input', function () {
    var val;
    var $content = $('.js-box-content');

    if (val = $(this).val()) {
        $('.js-box-content-item', $content).each(function () {
            var patt = new RegExp(val, 'i');
            if (val == '') {
                $(this).closest('a').show();
                $(this).closest('a').removeClass('d-none');
            }
            if (patt.test($(this).data('en')) || patt.test($(this).data('fa')) || patt.test($(this).data('search'))) {
                $(this).closest('a').show();
                $(this).closest('a').removeClass('d-none');
            } else {
                $(this).closest('a').hide();
                $(this).closest('a').addClass('d-none');
            }
        });
    } else {
        $('a', $content).show();
    }
});


$(document).on('keyup', '.js-filter-input-form', function () {
    var val;
    var $content = $(this).closest('.form-group').find('.js-box-content');
    if (val = $(this).val()) {
        $('.js-box-content-item', $content).each(function () {
            if (val == '') {
                $(this).closest('a').show();
                $(this).closest('a').removeClass('d-none');
            }
            var patt = new RegExp(val, 'i');
            if (patt.test($(this).data('en')) || patt.test($(this).data('fa')) || patt.test($(this).data('search'))) {
                $(this).closest('a').show();
                $(this).closest('a').removeClass('d-none');
            } else {
                $(this).closest('a').hide();
                $(this).closest('a').addClass('d-none');
            }
        });
    } else {
        $('a', $content).show();
    }
});

function generateDropdownMenuForInput(data, lang = "fa") {
    let row = '';
    if (data.length > 0) {
        $.each(data, function (key, value) {
            row += '<a class="dropdown-item text-wrap font-11 d-block border-bottom border-light py-2 js-box-content-item' + (lang === "fa" ? ' text-from-right ' : ' text-from-left ') + '" href="javascript:void(0)" data-id="' + value.id + '" data-fa="' + value.name + '" data-en="' + value.en_name + '" data-search="' + (lang === "fa" ? value.name : value.en_name) + '">' + (lang === "fa" ? value.name : value.en_name) + '</a>';
        });
    }
    return row;
}

$("div.form-group div.dropdown").on('click', 'a', function () {
    var parent = $(this).closest('.form-group');
    $(parent).find('input.dropdown-toggle').val($(this).text());
});


/* Get into full screen */
function GoInFullscreen(element) {
    if (element.requestFullscreen) element.requestFullscreen(); else if (element.mozRequestFullScreen) element.mozRequestFullScreen(); else if (element.webkitRequestFullscreen) element.webkitRequestFullscreen(); else if (element.msRequestFullscreen) element.msRequestFullscreen();
}

/* Get out of full screen */
function GoOutFullscreen() {
    if (document.exitFullscreen) document.exitFullscreen(); else if (document.mozCancelFullScreen) document.mozCancelFullScreen(); else if (document.webkitExitFullscreen) document.webkitExitFullscreen(); else if (document.msExitFullscreen) document.msExitFullscreen();
}

/* Is currently in full screen or not */
function IsFullScreenCurrently() {
    var full_screen_element = document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement || null;

    // If no element is in full-screen
    if (full_screen_element === null) return false; else return true;
}


$(".btn-full-screen").on('click', function () {
    $(this).closest('div.parent').toggleClass('col-md-12');
    //  let element = if(IsFullScreenCurrently())
    //     GoOutFullscreen();
    // else
    //     GoInFullscreen($(element).get(0));
});


function debounce(func, delay) {
    return function(...args) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            func.apply(this, args);
        }, delay);
    };
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}


function showLoading(show = false,id = '') {
    show ? $(".loaderParent"+(id??'')).removeClass('d-none')
        : $(".loaderParent"+(id??'')).addClass('d-none')
    return false
}


function emptyList(text = 'Empty') {
    return '<div class="alert alert-warning p-3 d-block text-center">' + text + '</div>';
}

function replaceFormatDate(date) {
    return date ? date.replaceAll('-', '/') : '';
}

function openWindow(url) {
    window.open(url, "Popup", "toolbar=no, scrollbars=no, location=no, statusbar=no, menubar=no, resizable=0, width=auto, height=auto, top=30");
}

function resetFormById(id) {
    document.getElementById(id).reset();
}

function reloadSelect2() {
    $('select.select2').select2();
    $('select.select2-multiple').select2();
    $("select.select2-tags").select2({tags: true});
}


function reloadDatepicker(UserCustomFormatDate) {
    $('.datepicker').datepicker({
        format: UserCustomFormatDate,
        todayHighlight: true,
        orientation: "bottom",
        autoClose: true,
    });
}

let countReq = 0;
function loading(count) {
    countReq += count;
    if (countReq <= 0) {
        showLoading(false)
        countReq = 0;
    } else {
        // showLoading(true)
    }
}


function cropText(text = '',length = 20){
    return text?text.substring(0, length ) + "...":'';
}


function MakeSpan (type){
    switch (type) {
        case 'borrow':
            return  '<span class="font-14 fw-normal badge bg-soft-info text-secondary">borrow</span>';
            break
        case 'installment':
            return  '<span class="font-14 fw-normal badge bg-soft-danger text-secondary">installment</span>';
            break
        case 'thirdparty':
            return  '<span class="font-14 fw-normal badge bg-soft-success text-secondary">third party</span>';
            break
        case 'Unpaid':
            return  '<span class="font-14 fw-normal badge bg-soft-danger text-secondary">Unpaid</span>';
            break
        case 'AskingForPayment':
            return  '<span class="font-14 fw-normal badge bg-soft-danger text-secondary">Asking For Payment</span>';
            break
        case 'DifficultyPaying':
            return  '<span class="font-14 fw-normal badge bg-soft-danger text-secondary">Difficulty Paying</span>';
            break
        case 'Pending':
            return  '<span class="font-14 fw-normal badge bg-soft-info text-secondary">Pending</span>';
            break
        case 'PaidAndReceipt':
            return  '<span class="font-14 fw-normal badge bg-soft-primary text-secondary">Paid And Receipt</span>';
            break
        case 'InvoiceAndReceipt':
            return  '<span class="font-14 fw-normal badge bg-soft-success text-secondary">Invoice And Receipt</span>';
            break
        default:
            return  '<span class="font-14 fw-normal badge bg-soft-warning text-secondary">'+type+'</span>';
    }
}


//v2
function openLoading(show, tagClass = 'loading'){
    let Loading = $("."+tagClass);
    if(show == false) Loading.addClass('d-none');
    if(show == true) Loading.removeClass('d-none');
}

function showRightClickMenu(event) {
    event.preventDefault(); // prevent default context menu from opening
    const dropdown = $(event.target).find('.dropdown');
    dropdown.show(); // show the dropdown menu
}



function GetAllParameterFromUrl() {
    let QueryString = '';
    let urlParams = new URLSearchParams(window.location.search);
    let all = [];
    urlParams.forEach((value, key) => {
        let obj = [];
        obj.key = key;
        obj.value = value;
        all.push(obj);
    });
    QueryString = '';
    all.forEach((item, index) => {
        if (item.key == 'limit') limit = item.value;
        let QS = '&' + item.key + '=' + item.value;
        // if(item.key == 'visa_id') $(".visa_id").val(item.value).change().trigger();
        QueryString += QS;
    })
    return QueryString;
}


function CopyToClipboard(TEXT){
    if(TEXT != undefined || TEXT != null){
        navigator.clipboard.writeText(TEXT);
        flash('کپی شد')
    }

}

function returnNumberFormat(object) {
    $(object).val(numberFormat($(object).val().replaceAll(',', '')))
}
