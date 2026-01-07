@extends(panelBladeType(), ["page_title"=> __('User')])

@php
    $columns = [
        ["name" => "ID", "data"=> 'id', "className"=> "text-center", "bSortable"=> true],
        ["name" => "Avatar", "data"=> 'avatar', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Name", "data"=> 'name', "className"=> "text-center", "bSortable"=> true],
        ["name" => "Email", "data"=> 'email', "className"=> "text-center", "bSortable"=> true],
        ["name" => "Gender", "data"=> 'gender', "className"=> "text-center", "bSortable"=> false],
        ["name" => "marital status", "data"=> 'is_married', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Age", "data"=> 'birth_date', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Badge", "data"=> 'badge', "className"=> "text-center", "bSortable"=> false],
        //["name" => "Children Number", "data"=> 'children_number', "className"=> "text-center", "bSortable"=> true],
        //["name" => "Children Num", "data"=> 'children_num', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Roles", "data"=> 'roles', "className"=> "text-center", "bSortable"=> false],
        //["name" => "Theme", "data"=> 'theme', "className"=> "text-center", "bSortable"=> true],
        //["name" => "Status", "data"=> 'status', "className"=> "text-center", "bSortable"=> true],
        //["name" => "Register Time", "data"=> 'created_at', "className"=> "text-center", "bSortable"=> true],
        ["name" => "Action", "data"=> 'action', "className"=> "text-center", "orderable"=> false, "bSortable"=> false],
     ];
@endphp


@push('css')
    <style>
        .mobile-number-side-code {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-left: 0 !important;
            padding-left: 5px !important;
            width: available;

        }

        .country-code-mobile ~ .select2 {
            width: 100px !important;

        }

        .country-code-mobile ~ .select2 .select2-selection {
            width: 100px !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-right: 0 !important;
            padding-right: 0px !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('User')
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                            'name'=>'users',
                            'modal' => true,
                            'target' => 'createUserModal'
                        ])
                        @include('panel.user.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('users.index'),'pageLength'=>25])@endcomponent
                    </div>
                </div>
                <div class="card">
                    <div class="card-body pb-0">
                        <div class="row text-center fw-bold border-bottom border-light border-1 py-3">
                            <div class="col-md-3">
                                نام کلاینت
                            </div>
                            <div class="col-md-2">
                                اطلاعات درحال انتظار
                            </div>
                            <div class="col-md-2">
                                مدارک درحال انتظار
                            </div>
                            <div class="col-md-2">
                                پرونده‌ها
                            </div>
                            <div class="col-md">
                                زمان ثبت‌ نام
                            </div>
                            <div class="col-md">
                                نقش
                            </div>
                            <div class="col-md"></div>
                        </div>
                    </div>
                    <div class="card-body pb-0" id="usersList">
                        <div class="row border border-light border-1 rounded transition_50 hovering-zoom-2 px-2 py-3 mb-2">
                            <div class="col-md-3 mb-1 d-grid align-items-center justify-content-center">
                                <div class="user d-flex justify-content-start align-items-center">
                                    <div class="me-1">
                                        <img src="{{ auth()->user() }}"
                                             class="rounded-circle"
                                             width="50" height="50"
                                             alt="">
                                    </div>
                                    <div class=" text-start">
                                        <p class="m-0 fw-bold text-wrap w-100 d-inline-block">{{ Str::random(20) }}</p>
                                        <p class="m-0">
                                            <span class="bg-success rounded-circle d-inline-block" style="width: 10px;height: 10px;"></span>
                                            {{ __("Active") }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 mb-1 d-grid align-items-center justify-content-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <a href="javascript:void(0)" class="position-relative d-inline-flex bg-soft-danger p-1 rounded me-3" title="I'm a Tippy tooltip!">
                                        <i class="fe-shopping-bag text-danger font-22"></i>
                                        <span class="bg-danger position-absolute badge-top-left rounded-circle p-1 m-0 text-white font-11 text-center ">
                                            3
                                        </span>
                                    </a>

                                </div>
                            </div>
                            <div class="col-md-2 mb-1 d-grid align-items-center justify-content-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <a href="javascript:void(0)" class="position-relative d-inline-flex bg-soft-danger p-1 rounded me-3" title="I'm a Tippy tooltip!">
                                        <i class="fe-shopping-bag text-danger font-22"></i>
                                        <span class="bg-danger position-absolute badge-top-left rounded-circle p-1 m-0 text-white font-11 text-center ">
                                            3
                                        </span>
                                    </a>

                                </div>
                            </div>
                            <div class="col-md-2 mb-1 d-grid align-items-center justify-content-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <a href="javascript:void(0)" class="badge position-relative d-inline-flex align-items-center justify-content-center bg-soft-primary p-1 rounded me-2 text-primary font-14">
                                        <i class="fe-link text-primary me-1"></i>
                                       ویرای 888
                                    </a>
                                    <a href="javascript:void(0)" class="badge position-relative d-inline-flex align-items-center justify-content-center bg-soft-primary p-1 rounded me-2 text-primary font-14">
                                        <i class="fe-link text-primary me-1"></i>
                                       ویرای 888
                                    </a>
                                </div>
                            </div>
                            <div class="col-md d-grid align-items-center justify-content-center">
                                <span class="d-block text-center">
                                    2021-07-20
                                </span>
                            </div>
                            <div class="col-md mb-1 d-grid align-items-center justify-content-center">
                                <span class="d-block text-center">
                                    کلاینت
                                </span>
                            </div>
                            <div class="col  mb-1 d-grid align-items-center justify-content-center">
                                <a href="#" class="btn  btn-soft-primary font-14 px-1 py-2">
                                    {{ __("Edit") }}
                                    <i class="fe-arrow-left mx-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="page-options d-flex flex-wrap align-items-center mt-4">
                            <div class="flex-fill">
                                <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                            </div>
                            <div id="numberResult"></div>
                            <div class="d-flex gap-2">
                                <label for="limit"></label>
                                @component('components.form.select',[
                                    "items" => [5,10,20,30,40,50,100,200,500],
                                    "name" => "limit",
                                    "id" => "limit",
                                    "class" => "urlAddParameterFilterApply ",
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
    @include('panel.user.createUserModal2')
@endsection


@push('js')
    <script>

        $('.urlAddParameterFilterUser').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getUserList(1);
        });

        $(document).ready(function (){
            getUserList();
        });

        $('#createUserModal').on('hidden.bs.modal', function () {
            table.data().ajax.reload(null, false);
        });

        function getUserList(current_page = 1){
            let url = '/api/panel/v1/... ';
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
                    // console.log(value)
                    let row = '';
                    row += '<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >';
                    row += '<div class="col-3 d-flex align-items-center">';
                    row += '<img src="' + value.avatar + '" class="m-1" width="40" height="40">';
                    row += '<div>';
                    row += '<h5 class="text-primary fw-bold mb-1">' + value.user_id + '</h5>';
                    row += '<h6 class="text-muted mt-0">' + value.partner_name + '</h6>';
                    row += '</div>';
                    row += '</div>';
                    row += ' <div class="col-2  col-lg-1">';
                    row += '<h5 class="fw-bold">' + value.visa_id + '</h5>';
                    row += '<h6 class="text-muted">' + (value.visa_type != null && value.visa_type != 'null' ? value.visa_type : '') + '</h6>';
                    row += '</div>';
                    row += '<div class="col-3 col-lg-4 text-center">';
                    row += '<h5 class="mb-0" style="overflow: hidden; max-width: 100%;">';
                    row += value.label_id;
                    row += '</h5>';
                    row += '<h5 class="">';
                    if (value.user_structure_count > 0) {
                        row += '<span class="badge bg-light text-dark p-1 me-1 font-12">';
                        row += '<span class="bg-warning text-white rounded-2 d-inline-block p-1  me-1">' + value.user_structure_count + '</span> ';
                        row += '{{ __("Pending steps") }}';
                        row += '</span>';
                    }
                    if (value.installments_count > 0) {

                        row += '<span class="badge bg-light text-dark p-1 me-1 font-12">';

                        row += '<span class="bg-warning text-white  rounded-2 d-inline-block p-1  me-1">' + value.installments_count + '</span>';
                        row += '{{__("Installments")}}';
                        row += ' </span>';
                    }

                    if (value.medias_count > 0) {
                        row += '<span class="badge bg-light text-dark p-1 me-1 font-12">';
                        row += '<span class="bg-warning  text-white rounded-2 d-inline-block p-1  me-1">' + value.medias_count + '</span>';
                        row += '{{__('Documents')}}';
                        row += ' </span>';
                    }
                    if (value.introductions_count > 0) {
                        row += '<span class="badge bg-light text-dark p-1 me-1 font-12">';
                        row += '<span class="bg-warning text-white rounded-2 d-inline-block p-1  me-1" >' + value.introductions_count + '</span>';
                        row += '{{__("Introduction")}}';
                        row += ' </span>';
                    }


                    row += '</h5>';
                    row += '</div>';
                    row += '<div class="col-1 text-center">';
                    row += '<h6 class="fw-bold">' + value.state_id + ' ' + value.regional + '</h6>';
                    row += '</div>';
                    row += '<div class="col-1 text-center d-none d-lg-block">';
                    row += '<h6 class="fw-bold">' + value.contract_type + '</h6>' + value.status;
                    row += '</div>';
                    row += '<div class="col-2 col-lg-1 text-center">';
                    row += '<h5 class="fw-bolder my-0">' + value.residual_credit + '</h5>';
                    row += '<h6 class="text-muted lh-1 mt-1 mb-0">' + value.gift_wallet + '</h6>';
                    row += ' <p class="text-muted lh-1 my-0"><small>{{__("Initial credit")}}</small></p>';
                    row += '</div>';
                    row += '<div class="col-1 text-end">';
                    row += value.action;
                    row += '</div>';
                    row += '</div>';
                    return row;
                }

            }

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
                        getListApplies(current_page);
                    }
                });
            }
        }
    </script>
@endpush
