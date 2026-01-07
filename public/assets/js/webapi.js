$(document).ready(function () {
    if (localStorage.getItem('api_menu')) {
        generateMenuMain();
    } else {
        refreshApiMenu();
    }
    if (!localStorage.getItem('api_list')) {
        refreshApiLocalStorage();
    }
});

function refreshApiLocalStorage() {
    $.ajax({
        type: 'get',
        method: 'get',
        url: "/api/v1/main/list",
        success: function (result) {
            localStorage.setItem('api_list', JSON.stringify(result));
            countryList();
        }
    })
}

function ajaxWebSender(url, type = 'get', method = 'post', paramert = null, callback, loading = true) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Authorization': 'Bearer ' + $('meta[name="api_token"]').attr('content'),
        }
    });
    $.ajax({
        async: true,
        url: url,
        type: type,
        _method: method,
        dataType: 'json',
        data: paramert + '&_method=' + method,
        success: function (data) {
            callback(data);
        },
        error: function (data) {
            $.each(data.responseJSON.errors, function (key, value) {
                flash(value[0], 'error');
            });
        }
    });
}

function URL_add_parameter(url, param, value) {
    var hash = {};
    var parser = document.createElement('a');

    parser.href = url;

    var parameters = parser.search.split(/\?|&/);

    for (var i = 0; i < parameters.length; i++) {
        if (!parameters[i])
            continue;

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

function urlRemoveParameter(key) {
    urlAddParameter(key,'');
}

function isChecked(name) {
    return $("input[name="+name+"]:checked").is(':checked');
}

function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
};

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
    urlAddParameter($(this).attr('data-id'), $(this).val());
    table.ajax.reload(null, false);
});
$(".country_id").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
    maximumTuitionFeeList(null, $(this).find(':selected').data('faname'));
    stateList(this.value, null);
});
$(".state_id").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});

$(".intDepartment_id").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".iran_high_school").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".iran_bachelor_group").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".gpa_decimal").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".gpa_integer").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});

$(".maximum_tuition_fee").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".languages_overall, .languages_reading, .languages_writing, .languages_speaking, .languages_listening").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});
$(".iran_bachelor_list, .iran_master_list").change(function (e) {
    urlAddParameter($(this).attr('name'), $(this).val());
});

function showMoreSearchFilter(id) {
    document.getElementById(id).classList.toggle('d-none');
    if (document.getElementById(id).classList.contains('d-none')) {
        $("span.arrow_icon_" + id).html('<i class="fa fa-angle-up"  aria-hidden="true"></i>');
    } else {
        $("span.arrow_icon_" + id).html('<i class="fa fa-angle-down" aria-hidden="true"></i>');
    }
}

function refreshApiMenu() {
    $.ajax({
        type: 'get',
        method: 'get',
        url: "https://smartapplyvisa.com/wp-json/masoud-routes/menu",
        success: function (result) {
            localStorage.setItem('api_menu', JSON.stringify(result));
            generateMenuMain();
        }
    })
}

function searchInMenu(myArray, value) {
    var arr = [];
    for (var i = 0; i < myArray.length; i++) {
        if (myArray[i].menu_item_parent === value) {
            arr.push(myArray[i]);
        }
    }
    return arr;
}

function generateMenuMain() {
    var obj = JSON.parse(localStorage.getItem('api_menu'));
    var item = '';
    item += '<ul class="navbar-nav ml-auto nav">';
    $.each(searchInMenu(obj, '0'), function (key, parent) {
        item += '<li class="nav-item dropdown">';
        item += '<a class="nav-link" data-toggle="dropdown" aria-haspopup="true" onmouseenter="showSubMenu(' + parent.ID + ');" target="_blank"  href="' + parent.url + '">' + parent.title + '</a>';
        if (searchInMenu(obj, parent.ID.toString()).length > 0) {
            item += '<div aria-labelledby="dropdownMenuButton"  onmouseleave="$(this).addClass(\'d-none\');" class="dropdown-menu p-0 text-right d-none SubsMenu Sub_menu_' + parent.ID.toString() + '" style="width: ' + searchInMenu(obj, parent.ID.toString()).length * 300 + 'px;">';
            item += '<div class="container-fluid p-0">';
            item += '<div class="row text-right" style="background:#383b3d">';
            $.each(searchInMenu(obj, parent.ID.toString()), function (key1, child1) {
                item += '<div class="col p-0">';
                item += '<h4 class="Sub_menu_title">' + child1.title + '</h4>';
                item += '<ul class="list-group pb-3">';
                $.each(searchInMenu(obj, child1.ID.toString()), function (key2, child2) {
                    item += '<li class="list-group-item">';
                    item += '<a href="' + child2.url + '">' + child2.title + '</a>';
                    item += '</li>';
                });
                item += '</ul>';
                item += '</div>';
            });
            item += '</div>';
            item += '</div>';
            item += '</div>';
        }
        item += ' </li>';
    });
    item += '</ul>';
    document.getElementById('navbar').innerHTML = item;

    item = '';
    item += '<ul class="p-0 m-0 list-style-none text-start">';
    $.each(searchInMenu(obj, '0'), function (key, parent) {
        item += '<li class="nav-item">';
        item += '<a class="nav-link py-3 px-3 text-white font-13 text-decoration-none" data-toggle="dropdown" aria-haspopup="true" onclick="showSubMenu(' + parent.ID + ',true);" href="' + ((parent.url != null) && (parent.url != "") ? parent.url : "javascript:void(0)") + '">';
        item += '<span>' + parent.title + '</span>';
        if (searchInMenu(obj, parent.ID.toString()).length > 0) item += '<span class="fa fa-chevron-down " id="arrow_icon_' + parent.ID + '"></span>';
        item += '</a>';
        if (searchInMenu(obj, parent.ID.toString()).length > 0) {
            item += '<ul class="py-0 px-3 m-0 list-style-none text-start d-none SubsMenu Sub_menu_' + parent.ID.toString() + '">';
            $.each(searchInMenu(obj, parent.ID.toString()), function (key1, child1) {
                item += '<div class="col p-0">';
                item += '<li class="nav-item">';
                item += '<a class="ps-2 py-2 text-white font-13 text-decoration-none" href="' + ((child1.url != null) && (child1.url != "") ? child1.url : "javascript:void(0)") + '" onclick="showSubMenu(' + child1.ID + ',true);">';
                item += '<span>' + child1.title + '</span>';
                if (searchInMenu(obj, child1.ID.toString()).length > 0) item += '<span class="fa fa-chevron-down " id="arrow_icon_' + child1.ID + '"></span>';
                item += '</a>';
                if (searchInMenu(obj, child1.ID.toString()).length > 0) {
                    item += '<ul class="py-0 px-3 m-0 list-style-none text-start d-none SubsMenu Sub_menu_' + child1.ID.toString() + '">';
                    $.each(searchInMenu(obj, child1.ID.toString()), function (key2, child2) {
                        item += '<li class="list-group-item">';
                        item += '<a class="ps-1 py-2 text-white d-inline-block font-13 text-decoration-none" href="' + ((child2.url != null) && (child2.url != "") ? child2.url : "javascript:void(0)") + '">' + child2.title + '</a>';
                        item += '</li>';
                    });
                    item += '</ul>';
                }
                item += '</li>';
                item += '</div>';
            });
            item += '</ul>';
        }
        item += ' </li>';
    });
    item += '</ul>';
    document.getElementById('navbarMobile').innerHTML = item;
}

function showSubMenu(id, mobile = false) {
    if (mobile == true) {
        $("span#arrow_icon_" + id).toggleClass('fa-chevron-up');
        $('.Sub_menu_' + id).toggleClass('d-none');
    } else {
        $('.SubsMenu').addClass('d-none');
        $('.Sub_menu_' + id).removeClass('d-none');
    }
}

function openNav() {
    document.getElementById("mySidenavMobile").style.width = "300px";
}

function closeNav() {
    document.getElementById("mySidenavMobile").style.width = "0";
}

//generate select
function countryList(selected = null, placeholder = 'choose country', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.country_id").data('filter');
    var text = makeOptionSelect(placeholder, obj.data.countries, selected, filter, perisan);
    $("select.country_id").html(text);
}

function stateList(parent = null, selected = null) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var children = null;
    if (obj.data.countries.find(x => x.id == parent)) {
        children = obj.data.countries.find(x => x.id == parent).states;
    }
    var filter = $("select.state_id").data('filter');
    var text = makeOptionSelect('choose state', children, selected, filter);
    $("select.state_id").html(text);
}

function iranHighSchoolGroupList(selected = null, placeholder = 'choose degree', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.iran_high_school").data('filter');
    text = makeOptionSelect(placeholder, obj.data.highSchool, selected, filter, perisan);
    $("select.iran_high_school").html(text);
}

function iranBachelorGroupList(selected = null, placeholder = 'choose degree', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.iran_bachelor_group").data('filter');
    text = '';
    $.each(obj.data.degreeGroup, function (key, value) {
        if (value.title == 'کاردانی') {
            text += makeOptionSelect(placeholder, value.subs, selected, filter, perisan);
        }
        if (value.title == 'کارشناسی') {
            $.each(value.subs, function (key2, value2) {
                text += makeOptionSelect(null, value2.subs, selected, filter, perisan);
            });
        }
    });
    $("select.iran_bachelor_group").html(text);
}

function iranBachelorList(selected = null, placeholder = 'choose degree', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.iran_bachelor_list").data('filter');
    text = makeOptionSelect(placeholder, obj.data.bachelor, selected, filter, perisan);
    $("select.iran_bachelor_list").html(text);
}

function iranMasterList(selected = null, placeholder = 'choose degree', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.iran_master_list").data('filter');
    text = makeOptionSelect(placeholder, obj.data.master, selected, filter, perisan);
    $("select.iran_master_list").html(text);
}

function intDepartmentlist(selected = null, placeholder = 'choose degree', perisan = false) {
    var obj = JSON.parse(localStorage.getItem('api_list'));
    var filter = $("select.intDepartment_id").data('filter');
    text = makeOptionSelect(placeholder, obj.data.intDepartment, selected, filter, perisan);
    $("select.intDepartment_id").html(text);
}

function maximumTuitionFeeList(selected = null, countryName = '') {
    $("select.maximum_tuition_fee").empty();
    text = '<option value="15000" ' + isSelected(15000, selected) + '>' + 'حداکثر 15 هزار دلار ' + countryName + '</option>';
    text += '<option value="20000" ' + isSelected(20000, selected) + '>' + 'حداکثر 20 هزار دلار ' + countryName + '</option>';
    text += '<option value="25000" ' + isSelected(25000, selected) + '>' + 'حداکثر 25 هزار دلار ' + countryName + '</option>';
    text += '<option value="30000" ' + isSelected(30000, selected) + '>' + 'حداکثر 30 هزار دلار ' + countryName + '</option>';
    text += '<option value="40000" ' + isSelected(40000, selected) + '>' + 'حداکثر 40 هزار دلار ' + countryName + '</option>';
    text += '<option value="50000" ' + isSelected(40000, selected) + '>' + 'حداکثر 50 هزار دلار ' + countryName + '</option>';
    text += '<option value="80000" ' + isSelected(80000, selected) + '>' + 'حداکثر 80 هزار دلار ' + countryName + '</option>';
    $("select.maximum_tuition_fee").html(text);
}

function makeOptionSelect(placeholder, data, selected = null, filter = false, persian = false) {
    if (filter) {
        text += '<option value="" selected>All item</option>';
    } else if (placeholder != null) {
        var text = '<option value="" disabled selected>' + placeholder + '</option>';
    }
    var title;
    if (data != null) {
        $.each(data, function (key, value) {
            if (value['name']) {
                title = persian ? value['name_fa'] : value['name'];
            } else {
                title = value['title'];
            }
            text += '<option data-enname="' + value['name'] + '" data-faname="' + value['name_fa'] + '" value="' + value['id'] + '" ' + isSelected(value['id'], selected) + '>' + title + '</option>';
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


function gnerateNumberInLanguagePoint(start = 0, end = 100, placeholder = null, amount = 1, selected = 5) {
    var item = '';
    if (placeholder) {
        item += '<option hidden>' + placeholder + '</option>';
    }
    for (var i = start; i <= end; i = i + amount) {
        item += '<option value="' + i + '" ' + (selected == i ? 'selected' : '') + '>' + i + '</option>';
    }
    return item;
}

$('.select2').select2();
