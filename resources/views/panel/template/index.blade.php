@extends(panelBladeType(), ["page_title"=> __('Templates')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className" => "text-center"],
        ["name"=>"Name", "data"=> "name", "className" => "text-center"],
        ["name"=>"Action", "data"=> 'action', "className" => "text-center", "bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Templates') ,
        ])@endcomponent
        <div class="row" id="TemplateIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="row justify-content-between">
                            <div class="col-4">
                                <input type="text"
                                       id="searchInpTemplate"
                                       class="form-control mb-2 form-control-sm"
                                       style="padding: 10px 16px !important;background: #f3f7f9 !important"
                                       placeholder="{{ __('Search in list') }} ..."
                                       onkeyup="delayToRun(function () {getTemplateData()},500)">
                            </div>
                            <div class="col">
                                @include('components.html.create_button',['name'=>'template','target'=>'formTemplateModal','modal' => true])
                            </div>
                        </div>


                        <div class="row">
                            <table class="table dt-responsive table-hover nowrap w-100 table-centered table-nowrap table-striped dataTable no-footer dtr-inline collapsed" id="listItems" style="    display: block;
    overflow-x: auto;
    white-space: nowrap;">
                                <thead class="backgroundGray ">
                                <tr>
                                    <th style="width: 15px">#</th>
                                    <th>{{ __("Title") }}</th>
                                    <th>{{ __("Category") }}</th>
                                    <th>{{ __("Tags") }}</th>
                                    <th>{{ __("Show file") }}</th>
                                    <th>{{ __("Action") }}</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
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
    @include('panel.template.formTemplateModal')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>

    <script>
        let dataTableBaseUrl = '/api/panel/v1/template?';
        let ApplyIndexParent = $("#TemplateIndexParent")
        let listItemsParent = ApplyIndexParent.find('#listItems tbody')
        var current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        let search = $("#searchInpTemplate").val({{ request()->get('search','') }});

        $(document).ready(function () {
            getTemplateData()
        });

        $('.urlAddParameterFilterApply').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getTemplateData();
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
                    getTemplateData(current_page);
                }
            });
        }

        function getTemplateData() {
            let url = dataTableBaseUrl + 'page=' + current_page + '&search=' + $("#searchInpTemplate").val() + '&limit=' + limit;
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                // let draw = response.draw;
                // let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.pagination.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
                //$(".dataTable").DataTable();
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
                } else {

                }
                return row;

                function generateRow(value, key) {
                    let row = '';
                    row += '<tr>';
                    row += '<td>' + (++key) + '</td>';
                    row += '<td >' + value.title + '</td>';
                    row += `<td>
${value?.templateCategory?.title??"---"}
/
${value?.templateCategory?.visa?.full_name??"--"}
</td>`
                    row += '<td >' + value.tags + '</td>';
                    row += '<td><a class="btn btn-outline-purple ' + (value.template_file == null ? 'disabled' : '') + '" href="javascript:void(0)" ' + (value.template_file == null ? 'disabled="disabled"' : 'onclick=openWindow("' + value.template_file + '")') + '>{{ __("Show file") }}</a></td>';
                    row +=
                        '<td>' +
                        generateDeleteButton('templates.destroy', value.id, "{{ route('template.destroy', '') }}") +
                        generateShowModalButton('templates.edit', value.id, 'formTemplateModal', 'ti-write', null) +
                        '</td>';
                    row += '</tr>';
                    return row;
                }

            }
        }
    </script>
@endpush
