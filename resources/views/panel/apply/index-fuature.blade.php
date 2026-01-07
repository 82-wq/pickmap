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
                                            <h5>{{__("File Status")}}</h5>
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
                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                                        <span class="loading d-none"><x-spinner-15px /></span>
                                    </div>
                                </div>
                                <div id="numberResult"></div>
                                <div class="d-flex gap-2">
                                    <label for="limit"></label>
                                    @component('components.form.select',[
                                        "items" => [5,10,20,30,40,50,100,200,500],
                                        "name" => "limit",
                                        "id" => "limit",
                                        "class" => "urlAddParameterFilterApply ",
                                        "selected" => request()->get('limit','5'),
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

    @include('panel.apply.applyCreateModalV3')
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
        var limit = "{{ request()->get('limit','5') }}";
        $('.urlAddParameterFilterApply').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getListApplies(1);
        });

        $(document).ready(function () {
            listItemsParent.html(loadingHtml("50%"));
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
            ApplyIndexParent.find("span.loading").removeClass('d-none');
            let url = `{{ url('/api/panel/v3/applies') }}?pagination=1`;
            let parameter = GetParameterFromUrl();
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let recordsTotal = response.meta.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
                ApplyIndexParent.find("span.loading").addClass('d-none');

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
                if(data?.length === 0) return emptyList('{{__("Empty")}}')
                let row = ``;
                data.map((item)=>row += generateRow(item));
                return row;

                function generateRow(value) {
                    let APPLY_URL = `{{url('/')}}/applies/${value?.id}?section=filenote&visa_id=${value?.visa_id}&user_id=${value?.user_id}&apply_id=${value?.id}`
                    let DELETE_URL = `{{url('/')}}/api/panel/v3/applies/${value?.id}`;
                    return `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                <div class="col-12 col-lg-2 d-flex align-items-center">
                                    <img src="${value?.user?.avatar_url}" class="m-1" width="40" height="40">
                                    <div>
${
                        value?.permissions?.show ?
                            `<a href="${APPLY_URL}" class="text-primary fw-bold mb-1">${value?.user?.full_name}</a>` : `<span class="text-primary fw-bold mb-1">${value?.user?.full_name}</span>`
                    }

                                        <h6 class="text-muted d-xs-none mt-0">${value?.user_partner?.full_name??""}</h6>
                                    </div>
                                </div>
                                <div class="col-2  col-lg-1">
                                    <h5 class="fw-bold">
                                        ${value?.visa?.full_name}
                                        ${value?.visa?.subclass ?
                                            `<span class="font-12 text-secondary fw-normal">(${value?.visa?.subclass})</span>`
                                            : ''}
                                        ${value?.show_case_number?.key > 1
                                            ? `<span class="font-12 text-secondary">(${value?.show_case_number?.translation})</span>`
                                            : `` }
                                    </h5>
                                    <h6 class="text-muted">
                                        ${(value?.visa?.type != null) && (value?.visa?.type != 'null') ? value.visa?.type : ''}
                                    </h6>
                                </div>
                                <div class="col col-lg-1 text-center">
                                    <span class="badge badge-soft-info fw-bolder my-0 px-2 py-1 align-center font-12 text-primary">
                                        ${value?.package?.en_name}
                                    </span>
                                </div>
                                <div class="col col-lg-2 text-center">
                                    <span class="px-2 py-1 align-center font-12 text-primary">${value?.operator?.full_name}</span>
                                </div>
                                <div class="col-3 col-lg-3 text-center d-xs-none">
                                    <span class="badge px-2 py-1" style="background: ${value?.label?.bg_color??'#000000'}; color: ${value?.label?.text_color??'#ffffff'}">
                                        ${value?.label?.full_name??'نامشخص'}
                                    </span>
                                    <h5 class="d-inline-block">
                                          ${showCount(value?.installments_count,'اقساط')}
                                          ${showCount(value?.medias_count,'مدارک')}
                                    </h5>
                                </div>
                                <div class="col text-center font-12 d-none d-lg-block">
                                    ${value?.state?.name??'Not define yet'}
                                </div>
                                <div class="col text-center d-none d-lg-block">
                                    ${generateStatus(value?.status)}
                                </div>
                                <div class="col-1 text-end">
 ${
                        value?.permissions?.show ?
                       ` <a class="action-icon btn-show" href="${APPLY_URL}" title="show"><i class="ti-info-alt"></i></a>` : ``
                    }
                    ${
                        value?.permissions?.delete
                            ? `<a class="action-icon btn-delete" data-id="${value?.id}" href="javascript:void(0);" data-href="${DELETE_URL}" title="delete" id="btn_row_${value?.id}" onclick="deleteApplyRow(${value?.id})"><i class="ti-trash "></i></a>`
                            : ``
                    }

                                </div>
                            </div>`;

                    function generateStatus(status){
                        let text = status;
                        let className = 'bg-secondary';
                        if (status == 'in_progress') {
                            text = 'in progress';
                            className = 'bg-primary';
                        } else if (status == 'granted') {
                            className = 'bg-success';
                        } else if (status == 'refused') {
                            className = 'bg-info';
                        } else if (status == 'pend') {
                            className = 'bg-warning';
                        } else if (status == 'rescinded') {
                            className = 'bg-danger';
                        }
                        return `<span class="font-12 text-capitalize fw-normal badge ${className}">${text}</span>`;

                    }

                    function showCount(count,title){
                        if(count>0){
                            return `<span class="badge bg-light text-dark p-1 me-1 font-12">
                                        <span class="bg-warning text-white rounded-2 d-inline-block p-1  me-1" >
                                            ${count}
                                        </span>
                                        ${title}
                                    </span>`
                        }
                        return ``;
                    }
                }

            }
        }

        function deleteApplyRow(id) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($("#btn_row_" + id).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $("#btn_row_" + id).closest('div.row').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>
@endpush
