@extends(panelBladeType(), ["page_title"=> __('User')])
@push('css')
    <style>
        .list-num {
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
        }

        .fw-bolder {
            font-weight: 800 !important;
        }

        #pagination a {
            cursor: pointer;
        }

        #pagination li.active a.page-link {
            background: #38414a;
            color: white;
        }

        .bg-gray2 {
            background-color: #e4e6e8;
            color: #5f5f5f;
        }

        #listItems div.item:nth-child(even) {
            background-color: #f9fbfc;
        }

        #listItems div.item:hover {
            background-color: #f6f7f8;
        }

        .userBoxCard:hover {
            background: #eee;
        }
    </style>
    <link rel="stylesheet"
          href="{{ asset('assets/panel/libs/pagination/simplePagination.css') }}">
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('User') ,
        ])@endcomponent

        <div class="row  "
             id="UserIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row d-flex justify-content-between">
                            <div class="col-md-3">
                                @component('components.form.input',[
                                    'name' => 'search',
                                    'label' => 'جستجو کاربر',
                                    'class' => 'SetSearchAndReload',
                                    'placeholder' => 'جستجو با نام و نام خانوادگی / کدملی / ایمیل ',
                                    'attributes' => ' oninput=delayToRun(function(){SetSearchAndReload()},1000); ',
                                    'dir' => 'rtl',
                                    'styleFormGroup' => 'margin-bottom:0px!important;',
                                    'value' => request()->get('search','')
                                ])@endcomponent
                            </div>
                            <div class="col-md-3">
                                @include('components.html.create_button',[
                                    'name'=>'users',
                                    'modal' => true,
                                    'target' => 'createUserModal'
                                ])
                            </div>
                        </div>
                        @include('panel.user.filter')

                        <div class="w-100">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-3">
                                            <h5>{{__("Client")}}</h5>
                                        </div>


                                        <div class="col-2">
                                            <h5>{{__("Information pending")}}</h5>
                                        </div>


                                        <div class="col-2">
                                            <h5>{{__("Documents pending")}}</h5>
                                        </div>


                                        <div class="col-2">
                                            <h5>{{__("Applies")}}</h5>
                                        </div>

                                        <div class="col-md">
                                            <h5>آخرین ورود/آخرین فعالیت</h5>
                                        </div>

                                        <div class="col-md text-center">
                                            {{ __("Gender") }}/{{ __("marital status") }}
                                        </div>

                                        <div class="col-md text-center d-none d-lg-block">
                                            <h5>{{__("Role")}}</h5>
                                        </div>

                                        <div class="col text-end">
                                            <h5></h5>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12"
                                     id="listItems"></div>
                            </div>


                            <div class="page-options d-flex flex-wrap align-items-center mt-4">
                                <div class="flex-fill">
                                    <ul class="pagination pagination-success mb-0 simple-pagination"
                                        id="pagination"></ul>
                                </div>
                                <div id="numberResult"></div>
                                <div class="d-flex gap-2">
                                    <label for="limit"></label>
                                    @component('components.form.select',[
                                        "items" => [5,10,20,30,40,50,100,200,500],
                                        "name" => "limit",
                                        "id" => "limit",
                                        "class" => "urlAddParameterFilterUser ",
                                        "selected" => request()->get('limit','10'),
                                    ])@endcomponent
                                    <style>
                                        .page-options .form-group {
                                            margin-bottom: 0 !important;
                                        }
                                    </style>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.user.createUserModal2')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}"
            type="text/javascript"></script>
    <script>
        let UserIndexParent = $("#UserIndexParent")
        let listItemsParent = UserIndexParent.find('#listItems')
        var Apply_ID = 0;
        var Visa_ID = 0;
        var User_ID = 0;
        var Label_ID = 0;
        var current_page = "{{ request()->get('page','1') }}";
        var limit = "{{ request()->get('limit','10') }}";
        $('.urlAddParameterFilterUser').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getUserList(1);
        });

        $(document).ready(function () {
            getUserList(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            getUserList(1);
        }

        function searchInUsers() {
            getUserList(1);
        }


        function paginate(max, currentPage, callback) {
            var maxPage = Math.ceil(max);
            $('#pagination').pagination({
                items: maxPage,
                currentPage: currentPage,
                cssStyle: '',
                prevText: '<span aria-hidden="true">&laquo;</span>',
                nextText: '<span aria-hidden="true">&raquo;</span>',
                onPageClick: function (page, evt) {
                    current_page = page;
                    history.pushState(null, null, URL_add_parameter(location.href, 'page', current_page));
                    getUserList(current_page);
                }
            });
        }


        function getUserList(current_page) {
            let route = {!!  json_encode(MakeUrl('users-v2.datatable',['user_name','visa_id','status_id','country_id','state_id','search'])) !!};
            let url = "{{ url('/users-v2/datatable') }}";
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.recordsTotal;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
            })

            function GetParameterFromUrl() {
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

            function generateList(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += generateRow(value);
                    });
                } else {

                }
                return row;

                function generateRow(value) {
                    let row = '';
                    row += '<div class="row align-items-center border border-light border-1 rounded transition_50 px-2 py-3 mb-2 userBoxCard">';
                    row += '<div class="col-md-3 mb-1">';
                    row += '<div class="user d-flex justify-content-start align-items-center">';
                    row += '<div class="me-1">';
                    row += '<img src="' + value.avatar + '" class="rounded-circle" width="50" height="50" alt="">';
                    row += '</div>';
                    row += '<div class=" text-start">';
                    row += '<p class="m-0 fw-bold text-wrap w-100 d-inline-block font-17">' + value.full_name + '</p>';
                    row += '<p class="m-0 font-12">' + value.birth_date + '</p>';
                    row += '</div>'
                    row += '</div>'
                    row += '</div>'
                    row += '<div class="col-md-2 mb-1">'
                    row += '<div class="d-flex align-items-center">'
                    if (value.badge.user_identity_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-id-card font-22" style="color: #D7B028;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.user_identity_count + '</span></a>'
                    }
                    if (value.badge.educations_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-graduation-cap font-22" style="color: #13ADB5;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.educations_count + '</span></a>'
                    }
                    if (value.badge.work_experiences_scenario_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-briefcase font-22" style="color: #5A7FEB;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.work_experiences_scenario_count + '</span></a>'
                    }
                    if (value.badge.language_certificates_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-language font-22" style="color: #829C65;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.language_certificates_count + '</span></a>'
                    }


                    row += '</div>'
                    row += '</div>'
                    row += '<div class="col-md-2 mb-1">'
                    row += '<div class="d-flex align-items-center">'
                    if (value.badge.user_identity_medias_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-id-card font-22" style="color: #D7B028;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.user_identity_medias_count + '</span></a>'
                    }
                    if (value.badge.educations_media_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-graduation-cap font-22" style="color: #13ADB5;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.educations_media_count + '</span></a>'
                    }
                    if (value.badge.work_experiences_scenario_media_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-briefcase text-danger font-22" style="color: #5A7FEB;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.work_experiences_scenario_media_count + '</span></a>'
                    }
                    if (value.badge.language_certificates_media_count > 0) {
                        row += '<a href="javascript:void(0)" class="position-relative d-inline-flex me-3"><i class="fas fa-language font-22" style="color: #829C65;"></i><span class="bg-danger position-absolute badge-top-left rounded-circle m-0 text-white font-11 text-center ">' + value.badge.language_certificates_media_count + '</span></a>'
                    }


                    row += '</div>'
                    row += '</div>'
                    row += '<div class="col-md-2 mb-1">';
                    row += '<div class="d-flex flex-wrap align-items-center">' + value.applies + '</div>'
                    row += '</div>'
                    row += '<div class="col-md mb-1">';
                    row += '<div class="d-flex flex-wrap align-items-center" title="آخرین ورود">' + (value.last_login_jalali??'---') + '</div>'
                    row += '<hr class="my-1"/>'
                    row += '<div class="d-flex flex-wrap align-items-center" title="آخرین فعالیت">' + (value.last_activity_jalali??'---') + '</div>'
                    row += '</div>'
                    row += '<div class="col-md">'
                    row += '    <span class="d-block text-center">' + value.gender + ' / ' + value.relation_state + '</span>'
                    row += '</div>'
                    row += '<div class="col-md mb-1">'
                    row += ' <span class="d-block text-center">' + value.roles + '</span>'
                    row += '</div>'
                    row += '<div class="col text-end mb-1">' + value.action + '</div>'
                    row += '</div>'

                    return row;
                }

            }
        }

        function deleteUserRow(object){
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = $(object).attr("data-href");
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                getUserList(1);
                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn-light',
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
