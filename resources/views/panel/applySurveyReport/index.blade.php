@extends(panelBladeType(), ["page_title"=> __('Apply Survey Report')])


@section('content')
    <div class="container-fluid" id="ApplySurveyReportIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply Survey Report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.applySurveyReport.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-2 text-start">
                                            <h5>عنوان نظرسنجی</h5>
                                        </div>


                                        <div class="col-2 text-start">
                                            <h5>کلاینت</h5>
                                        </div>


                                        <div class="col-2 text-start d-xs-none">
                                            <h5>
                                                ویزا
                                            </h5>
                                        </div>

                                        <div class="col-2 text-start d-xs-none">
                                            <h5>
                                                مرحله در زمان نظرسنجی
                                            </h5>
                                        </div>
                                        <div class="col-2 text-start d-xs-none">
                                            <h5>
                                                کارشناس در زمان نظرسنجی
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
                                        "class" => "urlAddParameterFilterApplySurveyReport ",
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

    @include('panel.applySurveyReport.showUserSurveyModal')

@endsection

@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let ApplySurveyReportIndexParent = $("#ApplySurveyReportIndexParent")
        let listItemsParent = ApplySurveyReportIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetApplySurveyReportList(1);
        });


        $('.urlAddParameterFilterApplySurveyReport').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetApplySurveyReportList(1);
        });

        $(".visa_id").change(function (e) {
            let visa_id = $(this).val();

            let label = $("select#label_id");
            let url = "{{ route('labels.list') }}?visa_id=" + visa_id;
            let parameter = 'visa_id=' + visa_id;
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response;
                let row = '';
                if (visa_id == '') {
                    row += '<option value="">{{ __("All items") }}</option>';
                } else {
                    row += '<option value="">{{ __("All items") }}</option>';
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '" style="background-color: ' + value.bg_color + '; color: ' + value.text_color + '">' + value.full_name + '</option>';
                    });
                }

                label.html(row).select2();
            })
        })


        function FilterSurveyStatus(object) {
            let val = $(object).val();
            let selectedFromURL = "{{ request()->get('survey_is_active') ?:'' }}"
            let url = `{{ url('/') }}/api/panel/v3/apply-survey-report`;
            let para = `&survey_is_active=${val}`;
            let surveySelect = $("select#survey_id");
            urlAddParameter('survey_is_active', val);
            ajaxSender(url, 'post', 'post', para, function (res) {
                let row = '';
                row += '<option value="">{{ __("All items") }}</option>';
                $.each(res?.data, function (key, value) {
                    row += `<option value="${value?.id}">
                            ${value?.is_active ? `✔` : `❌`} -
                            ${value?.title}
                        </option>`;
                });
                surveySelect.html(row).select2();
            });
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
                    GetApplySurveyReportList(current_page);
                }
            });
        }

        function GetApplySurveyReportList(current_page) {
            let url = '/api/panel/v3/apply-survey-report';
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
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
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                    <div class="col-2 align-items-center">
                                         ${value?.survey?.title ?? '---'}
                                    </div>
                                     <div class="col-2 align-items-center">
                                         ${value?.user?.full_name ?? '---'}
                                    </div>
                                     <div class="col-2 align-items-center">
                                        <a href="/applies/${value.apply}?section=survey&visa_id=${value?.visa?.id}&user_id=${value?.user?.id}&apply_id=${value?.apply}">
                                            ${value?.visa?.full_name ?? '---'}
                                        </a>
                                    </div>

                                     <div class="col-2 align-items-center">
                                         ${value?.label?.full_name ?? '---'}
                                    </div>
                                     <div class="col-2 align-items-center">
                                         ${value?.operator?.full_name ?? '---'}
                                    </div>

                                    <div class="col d-flex gap-2 align-items-center justify-content-end">
                                         <a href="javascript:void(0)" data-id="${value.id}" data-bs-target="#showUserSurveyModal" data-bs-toggle="modal" class="btn btn-primary"><i class="fa fa-eye"></i>
                                        </a>
                                    </div>
                    </div>
                </div>
`;
                    return row;
                }


            }

        }
    </script>
@endpush
