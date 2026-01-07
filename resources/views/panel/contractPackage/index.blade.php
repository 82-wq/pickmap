@extends(panelBladeType(), ["page_title"=> __('Packages')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Packages') ,
        ])@endcomponent
        <div class="row" id="PackageIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row justify-content-between">
                            <div class="col">
                                @include('components.html.create_button',['name'=>'contract_package','target'=>'formPackageModal','modal' => true])
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>
                                    {{ __('Search in list') }} ...
                                </label>
                                <input type="text"
                                       id="searchInpTemplate"
                                       class="form-control mb-2"
                                       style="padding: 10px 16px !important;"
                                       onkeyup="delayToRun(function () {getPackageData()},500)">
                            </div>
                            <div class="col-md-2">
                                <x-visa-list-group class="urlAddParameterFilter" id="apply_filter_visa_id" filter="true"/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-striped table-hover dataTable text-center w-100" id="listItems">
                                    <thead class="backgroundGray">
                                    <tr>
                                        <th style="width: 15px">#</th>
                                        <th>{{ __("English title") }}</th>
                                        <th>{{ __("Visa Name") }}</th>
                                        <th>{{ __("Description") }}</th>
                                        <th>{{ __("Action") }}</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="page-options d-flex flex-wrap align-items-center mt-1">
                                <div class="flex-fill">
                                    <ul class="pagination pagination-success mb-0 simple-pagination"
                                        id="pagination"></ul>
                                </div>
                                <div id="numberResult"></div>
                                <div class="d-flex gap-2">
                                    <label for="limit"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.contractPackage.formPackageModal')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>

    <script>
        let dataTableBaseUrl = '/api/panel/v1/contract-packages?';
        let ApplyIndexParent = $("#PackageIndexParent")
        let listItemsParent = ApplyIndexParent.find('#listItems tbody')
        let limit = "{{ request()->get('limit','10') }}";
        var current_page = "{{ request()->get('page','1') }}";

        $('.urlAddParameterFilter').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getPackageData(1);
        });


        $(document).ready(function () {
            getPackageData()
        });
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
                    getPackageData(current_page);
                }
            });
        }
        function getPackageData() {
            let url = dataTableBaseUrl + 'page=' + current_page + '&search=' + $("#searchInpTemplate").val() + '&limit=' + limit;
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let recordsTotal = response.pagination.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + data.length + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
            });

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
                        row += generateRow(value, key);
                    });
                }
                return row;

                function generateRow(value, key) {
                    let row = '';
                    row += '<tr>';
                    row += '<td>' + value.id + '</td>';

                    row += '<td >' + value?.en_name + '</td>';
                    // row += '<td >' + value?.fa_name + '</td>';
                    row += '<td >' + value?.visa?.full_name + '</td>';
                    row += '<td >' + value?.description + '</td>';
                    // row += '<td >' + '$' + value?.fivex_credit_amount + '</td>';
                    row +=
                        '<td>' +
                        generateDeleteButton('contract_package.destroy', value?.id, "{{ route('contract-packages.destroy', '') }}") +
                        generateShowModalButton('contract_package.edit', value?.id, 'formPackageModal', 'ti-write', null) +
                        '</td>';
                    row += '</tr>';
                    return row;
                }
            }
        }
    </script>
@endpush
