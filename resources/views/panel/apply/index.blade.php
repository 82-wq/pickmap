@extends(panelBladeType(), ["page_title"=> __('Apply')])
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
    </style>
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/pagination/simplePagination.css') }}">
@endpush


@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply') ,
        ])@endcomponent

        <div class="row  " id="ApplyIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-2 align-items-center">
                            <a href="{{ route('applies.index') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                            <button type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#applyCreateModal"
                                    data-id="0"
                                    class="btn btn-danger waves-effect waves-light text-nowrap">
                                <i class="fe-plus"></i>
                                {{ __("Create New") }}
                            </button>
                        </div>
                        @include('panel.apply.filter')

                        <div class="w-100">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-12 col-lg-2">
                                            <h5>{{__("Client")}}</h5>
                                        </div>


                                        <div class="col-2 col-lg-1">
                                            <h5>{{__("Visa")}}</h5>
                                        </div>

                                        <div class="col col-lg-1 text-center">
                                            <h5>{{ __("Contract package") }}</h5>
                                        </div>

                                        <div class="col col-lg-2 text-center">
                                            <h5>{{ __("Operator") }}</h5>
                                        </div>


                                        <div class="col-3 col-lg-3 text-center d-xs-none">
                                            <h5>{{__("Label")}}</h5>
                                        </div>


                                        <div class="col-1 text-center d-xs-none">
                                            <h5>{{__("State")}}</h5>
                                        </div>


                                        <div class="col text-center d-none d-lg-block ">
                                            <h5>{{__("Contract type")}}</h5>
                                        </div>





                                        <div class="col-1 text-end">
                                            <h5></h5>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12" id="listItems"></div>
                            </div>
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
    </div>

    @include('panel.apply.applyCreateModalV4')
    @include('panel.user.createUserModal2')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>
        let ApplyIndexParent = $("#ApplyIndexParent")
        let listItemsParent = ApplyIndexParent.find('#listItems')
        var Apply_ID = 0;
        var Visa_ID = 0;
        var User_ID = 0;
        var Label_ID = 0;
        var current_page = "{{ request()->get('page','1') }}";
        var limit = "{{ request()->get('limit','10') }}";
        $('.urlAddParameterFilterApply').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getListApplies(1);
        });

        $(document).ready(function () {
            getListApplies(1);
            createLabel();
        });

        function createLabel() {
            $("select#label_id").html('<option value="">{{ __("All items") }}</option>').select2();
        }

        $(".visa_id").change(function (e) {
            let visa_id = $(this).val();

            let label = $("select#label_id");
            let url = "{{ route('labels.list') }}?visa_id=" + visa_id;
            let parameter = 'visa_id=' + visa_id;
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response;
                let row = '';
                row += '<option value="">{{ __("All items") }}</option>';
                if (visa_id == '') {
                } else {
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '" style="background-color: ' + value.bg_color + '; color: ' + value.text_color + '">' + value.full_name + '</option>';
                    });
                }

                label.html(row).select2();
            })

            let url2 = '/api/panel/v1/contract-packages?visa_id=' + visa_id;
            ajaxSender(url2, 'get', 'get', '', function (res) {

                // Empty select
                // $(ApplyIndexParent).find('select#contract_package_id_filter').empty().trigger("change");

                let rows = '<option value="">{{ __("Please Choose") }}</option>'
                $.each(res.data, function (key, value) {
                   rows += `<option value="${value.id}">${value.en_name}</option>`
                })

                // Append select
                $(ApplyIndexParent).find('select#contract_package_id_filter').html(rows).select2();
            });
        })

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


        function getListApplies(current_page) {
            let route = {!!  json_encode(MakeUrl('applies.index',['user_name','visa_id','status_id','country_id','state_id'])) !!};
            let url = route.url;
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
                    // console.log(value)
                    let row = '';
                    row += '<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >';
                        row += '<div class="col-12 col-lg-2 d-flex align-items-center">';
                            row += `<div class="dropdown position-relative " > `;

                                row += '<a class="dropdown-toggle " data-bs-toggle="dropdown" aria-haspopup="false" aria-expanded="false" href="javascript:void(0)"><img src="' + value.avatar + '" class="m-1" width="40" height="40"></a>';
                                row += `<div class="dropdown-menu px-2 py-2 rounded-xl " onclick="event.stopPropagation()" style="min-width: 300px">
    <div class="d-flex justify-content-between mb-1">
        <span class="text-muted font-13">موبایل:</span>
        <span dir="ltr" class="ltr text-left fw-bold">${value?.user?.country_code + value?.user?.mobile}</span>
    </div>
    <div class="d-flex justify-content-between mb-1">
        <span class="text-muted font-13">ایمیل:</span>
        <span dir="ltr" class="ltr text-left fw-bold">${value?.user?.email}</span>
    </div>
    <div class="d-flex justify-content-between">
        <span class="text-muted font-13">کد ملی:</span>
        <span dir="ltr" class="ltr text-left fw-bold">${value?.user?.national_code}</span>
    </div>
</div>`;

                            row += `</div>`;

                            row += '<div>';
                                row += `<h5 class="text-primary fw-bold mb-1">${value.user_id}</h5>`;

                                row += '<h6 class="text-muted d-xs-none mt-0">' + value.partner_name + '</h6>';
                            row += '</div>';
                        row += '</div>';

                        row += ' <div class="col-2  col-lg-1">';
                        row += `<h5 class="fw-bold">${value.visa_id} ${value?.show_case_number?.key > 1
                            ? `<span class="font-12 text-secondary">(${value?.show_case_number?.translation})</span>`
                            : `` } </h5>`;
                        row += '<h6 class="text-muted">' + (value.visa_type != null && value.visa_type != 'null' ? value.visa_type : '') + '</h6>';
                        row += '</div>';

                        row += '<div class="col col-lg-1 text-center">';
                        row += '<span class="badge badge-soft-info fw-bolder my-0 px-2 py-1 align-center font-12 text-primary">' + value?.package?.en_name + '</span>';
                        row += '</div>';

                        row += '<div class="col col-lg-2 text-center">';
                        row += '<span class="px-2 py-1 align-center font-12 text-primary">' + value?.operator?.full_name + '</span>';
                        row += '</div>';

                        row += '<div class="col-3 col-lg-3 text-center d-xs-none">';
                        row += '<h5 class="mb-0" style="overflow: hidden; max-width: 100%;">';
                        row += value.label_id;
                        row += '</h5>';
                        row += '<h5 class="d-inline-block">';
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
                        row += '<div class="col-1 text-center d-xs-none">';
                        row += '<h6 class="fw-bold">' + value.state_id + ' ' + value.regional + '</h6>';
                        row += '</div>';
                        row += '<div class="col text-center d-none d-lg-block">';
                        row += value.status;
                        row += '</div>';

                        row += '<div class="col-1 text-end">';
                        row += value.action;
                        row += '</div>';
                    row += '</div>';
                    return row;
                }

            }
        }
    </script>
@endpush
