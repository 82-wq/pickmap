@extends(panelBladeType(), ["page_title"=> __('Survey')])

@push('css')
    <style>
        .filter_box input#search {
            padding: 10px !important;
        }

        .item_number {
            height: 30px;
            width: 30px;
            display: inline-block;
            background: #f3f7f9;
            border-radius: 100%;
            border: 1px solid #ddd;
            text-align: center;
            align-content: center;
            z-index: 10;
        }

        .item_number.linebefore:before {
            content: ' ';
            /*background: #e1e4e6;*/
            width: 2px;
            height: 190px;
            position: absolute;
            top: -193px;
            z-index: 1;
            border-right: 5px dashed #e1e4e6;
        }

        .item_number.linebeforelong:before {
            content: ' ';
            /*background: #e1e4e6;*/
            width: 2px;
            height: 265px;
            position: absolute;
            top: -265px;
            z-index: 1;
            border-right: 5px dashed #e1e4e6;
        }

    </style>
@endpush
@section('content')
    <div class="container-fluid" id="SurveyIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Survey'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.survey.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-3 text-start">
                                            <h5>عنوان نظرسنجی</h5>
                                        </div>


                                        <div class="col-3 text-start">
                                            <h5>ویزا</h5>
                                        </div>


                                        <div class="col-3 text-start d-xs-none">
                                            <h5>
                                                مرحله
                                            </h5>
                                        </div>

                                        <div class="col-1 text-start d-xs-none">
                                            <h5>
                                                تعداد سوالات
                                            </h5>
                                        </div>

                                        <div class="col text-end">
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
                                        "class" => "urlAddParameterFilterSurvey ",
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

    @include('panel.survey.createSurveyModal')
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let SurveyIndexParent = $("#SurveyIndexParent")
        let listItemsParent = SurveyIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetSurveyList(1);
        });


        $('.urlAddParameterFilterSurvey').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetSurveyList(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            GetSurveyList(1);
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
                    GetSurveyList(current_page);
                }
            });
        }

        function GetSurveyList(current_page) {
            let url = '/api/panel/v3/survey';
            let parameter = GetParameterFromUrl();
            // listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.meta.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
                openLoading(false, 'reloadingMessages');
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
                if (data.length == 0) return emptyList('{{ __("Empty") }}');
                let row = '';
                data.map((item) => row += generateRow(item))
                return row;

                function generateRow(value) {
                    // console.log(value)
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item ${value.status == 'closed' ? 'bg-light' : ' '}" >
                                    <div class="col-3 align-items-center">
                                         ${value?.title??'---'}
                                    </div>
                                     <div class="col-3 align-items-center">
                                         ${value?.visa?.full_name??'---'}
                                    </div>
                                     <div class="col-3 align-items-center">
                                         ${value?.label?.full_name??'---'}
                                    </div>


                                    <div class="col-1 d-flex align-items-center justify-content-start">
                                        <p class="text-secondary fw-bold mb-1">${value?.number_of_questions}</p>
                                    </div>



                                    <div class="col d-flex gap-2 align-items-center justify-content-end">
                                         ${
                                             value?.is_active == 1
                                                 ? `<span><i class="fa fa-check" title="فعال"></i></span>`
                                                 : `<span><i class="fas fa-ban" title="غیر فعال"></i></span>`
                                            }
                                        <a href="javascript:void(0)" data-bs-target="#createSurveyModal" data-bs-toggle="modal" data-id="${value.id}" class="btn btn-soft-primary">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                        <a href="/survey/${value.id}" target="_self" class="btn btn-primary"><i class="fa fa-eye"></i>
                                        </a>
                                        @role('superAdmin')
                                            <a href="javascript:void(0)" onclick="DeleteSurvey(this);" data-href="/survey/${value.id}" data-id="${value.id}"  class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></a>
                                        @endrole
                    </div>
                </div>
`;
                    return row;
                }

                function generateStatusBadge(status, status_translate) {
                    if (status == "{{ \App\Constants\TicketConstant::Status_Waiting }}") {
                        return `<span class="font-10 text-success bg-soft-success px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Answered }}") {
                        return `<span class="font-10 text-info bg-soft-info  px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Closed }}") {
                        return `<span class="font-10 text-dark bg-soft-secondary px-2 rounded-3">${status_translate}</span>`;
                    } else {
                        return `<span class="font-10 text-dark bg-soft-secondary px-2 rounded-3">${status}</span>`;
                    }
                }

                function generatePriorityBadge(priority, priority_translate) {
                    if (priority == "{{ \App\Constants\TicketConstant::Priority_Low }}") {
                        return `<span class="font-10 text-info bg-soft-info  px-2 rounded-3">${priority_translate}</span>`;
                    } else if (priority == "{{ \App\Constants\TicketConstant::Priority_Medium }}") {
                        return `<span class="font-10 text-success bg-soft-success px-2 rounded-3">${priority_translate}</span>`;
                    } else if (priority == "{{ \App\Constants\TicketConstant::Priority_High }}") {
                        return `<span class="font-10 text-danger bg-soft-danger px-2 rounded-3 pulseBunceDanger">${priority_translate}</span>`;
                    }
                }

            }

        }

        function DeleteSurvey(object) {
            let url = '{{url('/')}}/api/panel/v3/survey/' + $(object).attr('data-id');
            $.confirm({
                title: '{{ __("Are you sure to delete this item?") }}',
                content: '',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                $(object).closest('div.item').remove();
                            });
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
