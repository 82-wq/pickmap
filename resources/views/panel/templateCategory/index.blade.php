@extends(panelBladeType(), ["page_title"=> __('Template category')])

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
            'active'=> __('Template category') ,
        ])@endcomponent
        <div class="row" id="TemplateIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3 d-flex justify-content-end">
                            <button
                                onclick="templateCategoryMode = 'ADD';$('#template-category-title').val('')"
                                data-bs-toggle="modal"
                                data-bs-target="#formTemplateCategoryModal"
                                type="button"
                                class="btn btn-danger"
                            >
                                <i class="fe-plus"></i>
                                {{__("Create new")}}
                            </button>
                        </div>
                        <div class="row">
                            <table class="table table-striped table-hover dataTable text-center" id="listItems">
                                <thead class="backgroundGray">
                                <tr>
                                    <th style="width: 15px">#</th>
                                    <th>{{ __("Title") }}</th>
                                    <th>{{ __("Visa") }}</th>
                                    <th>{{ __("Action") }}</th>
                                </tr>
                                </thead>
                                <tbody id="categoryTemplateList"></tbody>
                            </table>
                        </div>

                        <div class="row">
                            <div class="page-options d-flex flex-wrap align-items-center mt-1">
                                <div class="flex-fill">
                                    <ul class="pagination pagination-success mb-0 simple-pagination"
                                        id="pagination"></ul>
                                </div>
                                <div id="numberResult"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.templateCategory.templateCategoryModal')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>

    <script>
        $(document).ready(function () {
            getTemplateCategory();
        });

        function getTemplateCategory() {
            let GetDataUrl = '/api/panel/v1/template-categories';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let row = ""
                res?.data?.forEach((item, index) => {
                    row += '<tr>';
                    row += '<td>' + (++index) + '</td>';
                    row += '<td >' + item.title + '</td>';
                    row += '<td >' + (item?.visa?.full_name ?? "") + '</td>';
                    row +=
                        `<td>
                            <a class='action-icon btn-modal' onclick='showDeleteTemplateCategoryModal(${item.id})' href='javascript:void(0);' data-bs-toggle='modal' data-bs-target='#' >
                                 <i class='ti-trash'></i>
                            </a>
                            <a class='action-icon btn-modal' onclick='editTemplateCategory(${item.id})' href='javascript:void(0);' data-bs-toggle='modal' data-bs-target='#formTemplateCategoryModal'>
                                <i class='ti-write'></i>
                            </a>
                          </td>`;
                    row += '</tr>';
                })
                $('#categoryTemplateList').html(row)
            })
        }
    </script>
@endpush


