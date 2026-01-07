@extends(panelBladeType(), ["page_title"=> __('گزارش قراردادها')])
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/pagination/simplePagination.css') }}">

@endpush
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply Contract Report') ,
        ])@endcomponent
        <div class="row  " id="ApplyIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-2 align-items-center">
                            @can('exportExcel')
                                <button onclick="downloadExcel();" class="btn btn-soft-success">
                                    <i class="fa fa-download"></i>
                                    Excel
                                    <span class="d-none excelDownload_Loading">
                                    <x-spinner-15px/>
                                </span>
                                </button>
                            @endcan

                            <a href="{{ url('/apply-contract-reports') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                        </div>
                        @include('panel.apply.contractReportFilter')

                        <div class="w-100">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-12 col-lg-2">
                                            <h5>{{__("Client")}}</h5>
                                        </div>

                                        <div class="col-12 col-lg-2">
                                            <h5>{{__("Visa")}}/{{ __("Contract package") }}</h5>
                                            <hr class="my-1">
                                            <h5>{{__("Label")}}</h5>
                                        </div>

                                        <div class="col-12 col-lg-1 text-start">
                                            <h5>{{ __("Status") }}</h5>
                                            <hr class="my-1">
                                            <h5>{{__("Operator")}}</h5>
                                        </div>
                                        <div class="col-12 col-lg text-start">
                                            <h5>{{ __("Contract start date") }}</h5>
                                        </div>
                                        <div class="col-12 col-lg text-start">
                                            <h5>{{ __("Contract end date") }}</h5>
                                        </div>
                                        <div class="col-12 col-lg text-start">
                                            <h5>{{ __("Delivery date to the executive team") }}</h5>
                                        </div>
                                        <div class="col-12 col-lg text-start">
                                            <h5>{{ __("Delivery date to the client") }}</h5>
                                        </div>
                                        <div class="col-12 col-lg text-start">
                                            <h5>{{ __("Contract renewal end date") }}</h5>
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
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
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
            let arrKey = [
                'without_contract_start_date',
                'without_contract_end_date',
                'without_delivery_date_to_executive',
                'without_delivery_date_to_client',
                'without_contract_renewal_end_date']
            if (arrKey.includes($(this).attr('name'))) {
                urlAddParameter($(this).attr('name'), $(this).is(":checked") ? '1' : '0');
            } else {
                urlAddParameter($(this).attr('name'), $(this).val());
            }
            urlAddParameter('page', 1);
            getListApplies(1);
        });

        $(document).ready(function () {
            getListApplies(1);
            createLabel();
        });

        function downloadExcel(){
            openLoading(true,'excelDownload_Loading')
            let newLocation = window.location.href+"&export=excel";
            window.location.href = newLocation;
            delayToRun(function (){openLoading(false,'excelDownload_Loading')},3000);
        }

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
            let url = `{{url('/')}}/api/panel/v3/apply-contract-report?pagination=1`;
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.meta?.total;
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
                    let applyProfile = `{{ url('/') }}/applies/${value?.id}?section=filenote&visa_id=${value?.visa_id}&user_id=${value?.user_id}&apply_id=${value?.id}`
                    let row = '';
                    row += `
                    <div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                        <div class="col-12 col-lg-2">
                                            <a href="${applyProfile}">${value?.user?.full_name}</a>
                                        </div>

                                        <div class="col-12 col-lg-2">
                                            <div>${value?.visa?.full_name} / ${value?.package?.en_name}</div>
                                            <hr class="my-1">
                                            <span class="badge px-2 py-1" style="color: ${value?.label?.text_color};background: ${value?.label?.bg_color}">${value?.label?.full_name}</span>
                                        </div>

                                        <div class="col-lg-1 text-start">
                                            <p>${generateStatus(value?.status)}</p>
                                            <hr class="my-1">
                                            <span>${value?.operator?.full_name}</span>
                                        </div>

                                        <div class="col text-start">
                                            <p>${value?.contract_start_date ?? '---'}</p>
                                        </div>
                                        <div class="col text-start">
                                            <p>${value?.contract_end_date ?? '---'}</p>
                                        </div>
                                        <div class="col text-start">
                                            <p>${value?.delivery_date_to_executive ?? '---'}</p>
                                        </div>
                                        <div class="col text-start">
                                            <p>${value?.delivery_date_to_client ?? '---'}</p>
                                        </div>
                                        <div class="col text-start">
                                            <p>${value?.contract_renewal_end_date ?? '---'}</p>
                                        </div>
</div>
`;

                    return row;


                    function generateStatus(status) {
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
                }

            }
        }
    </script>
@endpush
