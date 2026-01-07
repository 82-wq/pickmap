@extends(panelBladeType(), ["page_title"=> __('User Alerts')])

@push('css')
    <style>
        .filter .form-control {
            font-size: 16px !important;
            padding: 10.5px 16px;
            border: 2px solid #F5F6F8;
            /* background-color: #fcfdfd; */
            background-color: #FFFFFF;
            border-radius: 12px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('User Alerts') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12 card"
                 id="userAlertBody">
                <div class="card-body">

                    <div class="filter">
                        @include('panel.userAlert.filter')
                    </div>
                    <div class="">
                        <div class="row g-0 user-alert-table  dataTables_scrollBody d-block " style="overflow-x: scroll">
                            <table border="0" class="table dt-responsive table-hover nowrap w-100 table-centered table-nowrap table-striped dataTable no-footer dtr-inline collapsed">
                                <thead>
                                <tr class="text-center">
                                    <th class="text-start font-11">{{ __("Title") }}</th>
                                    <th class="text-start font-11">{{ __("Title (English)") }}</th>
                                    <th class="text-start font-11">{{ __("Slug (English)") }}</th>
                                    <th class="font-11">{{ __("Visa") }}</th>
                                    <th class="text-center font-11">{{ __("is active alert?") }}</th>
                                    <th class="font-11">{{ __("Repeat") }}</th>
                                    <th class="font-11" style="width: 150px !important;">{{ __("Status") }}</th>
                                </tr>
                                </thead>
                                <tbody class=""></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="page-options d-flex flex-wrap align-items-center mt-4">
                        <div class="flex-fill">
                            <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                        </div>
                        <div id="numberResult"></div>
                        <div class="d-flex gap-2">
                            <label for="limit"></label>
                            @component('components.form.select',[
                                "items" => [10,20,50,100,200],
                                "name" => "limit",
                                "id" => "limit",
                                "class" => "urlAddParameterFilterUserAlert ",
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

    @include('panel.userAlert.createUserAlertModal')
    @include('panel.userAlert.userAlertRepeatModal')
@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>
        let parentUserAlert = $("#userAlertBody");
        var limit = "{{ request()->get('limit','10') }}";
        var current_page = "{{ request()->get('page','1') }}"

        $(document).ready(function () {
            getUserAlerts()
        });
        $('.urlAddParameterFilterUserAlert').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            getUserAlerts(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            getUserAlerts(1);
        }

        function getUserAlerts(current_page) {
            let url = '/api/panel/v1/user-alerts';
            let parameter = GetParameterFromUrl();
            // parentUserAlert.html(loadingHtml("50%"));
            let loading = `<tr><td colspan="8" class="text-warning fw-bold py-3 text-center ">${loadingHtml()}</td></tr>`;
            $(parentUserAlert).find('.user-alert-table tbody').html(loading);
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let recordsTotal = response.meta.total;
                $(parentUserAlert).find('.user-alert-table tbody').html(generateRows(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
            })

            function generateRows(data) {
                let row = '';
                if (data.length == 0) {
                    return '<tr><td colspan="8" class="text-warning fw-bold py-3 text-center ">{{__("List is empty")}}</td></tr>';
                }
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(value) {
                    let row = '';
                    row += '<tr class="text-center py-3 border-bottom border-light ">';
                    row += '<td class="text-start ">' + value.fa_name + '</td>';
                    row += '<td class="text-start ">' + value.en_name + '</td>';
                    row += '<td class="text-start ">' + value.en_slug + '</td>';
                    row += '<td>' + generateVisas(value.visas ?? []) + '</td>';
                    row += '<td class="text-start">' + generateIsActive(value.is_active) + '</td>';
                    row += `<td><button type="button" data-id="${value.id}" data-bs-toggle="modal" data-bs-target="#userAlertRepeatModal" class="btn btn-soft-info btn-xs me-2"><i class="fe-repeat"></i><span class="d-inline-block" style="    width: 25px !important;">${value.repeat?.length}</span></button></td>`;
                    row += '<td class="text-center" >';
                    row += '<button type="button" data-id="' + value.id + '" onclick="deleteUserAlertModal(this)" class="btn btn-soft-danger me-2"><i class="fe-trash-2"></i></button>';
                    row += '<button type="button" data-id="' + value.id + '"  data-open-dropdown="0" data-reload-topbar="1" data-bs-target="#createUserAlertModal" data-bs-toggle="modal" class="btn btn-soft-primary"><i class="fe-edit"></i></button>';
                    row += '</td>';
                    row += '</tr>';
                    return row;
                }

                function generateIsActive(value) {
                    if (value) {
                        return '<i style="color: green;font-size: 22px" class="fa fa-check text-center d-block"></i>';
                    } else {
                        return '';
                    }
                }

                function generateVisas(value) {
                    if (value.length == 0) return '';
                    let row = '<div class="">';
                    $.each(value, function (key, visa) {
                        row += '<a href="javascript: void(0);" class="d-inline-block">';
                        row += `<span class="me-1 badge bg-soft-primary text-primary p-1">${visa.name}</span>`;
                        row += '</a>';
                    });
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
                        getUserAlerts(current_page);
                    }
                });
            }
        }

        function deleteUserAlertModal(object, modal = false) {
            let id = $(object).attr('data-id');
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            let url = '/api/panel/v1/user-alerts/' + id;
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append("_method", "DELETE");
                            data.append("id", id);
                            $.ajax({
                                url: url,
                                type: 'post',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    if (!modal) {
                                        $(object).closest('tr').remove();
                                        getUserAlerts(1);
                                    } else {
                                        $('#createUserAlertModal').modal('hide');
                                    }
                                    showLoading(false);
                                    flash(response.message, 'success');
                                },
                                error: function (data) {
                                    showLoading(false);
                                    $.each(data.responseJSON.errors, function (key, value) {
                                        flash(value[0], 'error');
                                    });
                                },
                            });
                        }
                    }, cancel: function () {},
                }
            });
        }

    </script>
@endpush

