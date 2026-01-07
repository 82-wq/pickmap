@extends(panelBladeType(), ["page_title"=> __('Logs')])

@push('css')
    <style>
        .filter_box input#search {
            padding: 10px !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid" id="LogIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Logs'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.logs.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row d-xs-none">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">
                                        <div class="col-md-1  text-md-start">
                                            <h5>زمان انجام</h5>
                                        </div>

                                        <div class="col-md-2 text-md-start">
                                            <h5>کاربر</h5>
                                        </div>


                                        <div class="col-md-1 text-md-start">
                                            <h5>
                                                عمل انجام شده
                                            </h5>
                                        </div>

                                        <div class="col-md-2 text-md-start">
                                            <h5>
                                                مدل / شناسه
                                            </h5>
                                        </div>

                                        <div class="col-md text-md-end">
                                            <h5>جزئیات</h5>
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
                                        "class" => "urlAddParameterFilterLog ",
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
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let LogIndexParent = $("#LogIndexParent")
        let logItemsParent = LogIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetLogList(1);
        });

        function reloadingMessages() {
            GetLogList(1);
        }

        $('.urlAddParameterFilterLog').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetLogList(1);
        });
        function SetSearchAndReload() {
            urlAddParameter('model_id', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            GetLogList(1);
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
                    GetLogList(current_page);
                }
            });
        }

        function GetLogList(current_page) {
            let url = '/logs-list';
            let parameter = GetParameterFromUrl();
            logItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.meta.total;
                logItemsParent.html(generateList(data));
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

                function generateRow(data) {
                    // console.log(value)
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                    <div class="col-md-1">
                                        <p class="text-secondary fw-bold mb-1 ltr" dir="ltr">${data?.created_at}</p>
                                        <p class="text-secondary mb-0 ltr" dir="ltr">${data?.created_at_jalali}</p>
                                    </div>
                                    <div class="col-md-2 align-items-center">
                                           <a href="/users-v2/${data?.causer_id}/edit?user_id=${data?.causer_id}&section=identityInformation">
                                                <span>${data?.causer?.full_name}</span>
                                           </a>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-center">
                                        <p>${data?.description}</p>
                                    </div>
                                    <div class="col-md-2 align-items-center">
                                        <p>${data?.subject_type} #${data?.subject_id}</p>
                                    </div>
                                    <div class="col-md align-items-center">
                                        <div dir="ltr" class="text-left">${generateProperties(data?.properties)}</div>
                                    </div>


                                 </div>
`;
                    return row;
                }

                function generateProperties(data){
                    if(data.length == 0) return '';
                    let row = ``;
                    Object.entries(data).forEach(([key, value]) => {
                        row += `<span class="d-block">${key} => ${value}</span>`; // Create a paragraph for each property
                    });
                    // data.map((key,value) => row += `${key} => ${value}`);
                    return row;
                }


            }

        }

    </script>
@endpush
