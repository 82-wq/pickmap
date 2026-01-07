<div class="card" id="SurveyIndexParent">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="w-100">
                    <div class="row">
                        <div class="col-12" id="listItems">

                        </div>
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

@include('panel.apply.edit.survey.showUserSurveyModal')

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
                    GetSurveyList(current_page);
                }
            });
        }

        function GetSurveyList(current_page) {
            let url = '/api/panel/v3/user-survey';
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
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

                function generateRow(data) {
                    // console.log(value)
                    let row = `<div class="card bg-light border" id="apply_survey_${data.id}">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex justify-content-start align-items-center gap-2">
                                            <h4 class="m-0">${data?.survey?.title}</h4>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center gap-2">

                                            <span>
                                                <a href="javascript:void(0)" data-id="${data.id}" data-bs-target="#showUserSurveyModal" data-bs-toggle="modal">
                                                    <i class="fas fa-angle-left font-18 text-primary"></i>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0  mx-0">ویزا</label>
                                            <span class="text-secondary">${data?.visa?.full_name}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0  mx-0">مرحله در زمان نظر سنجی</label>
                                            <span class="text-secondary">${data?.label?.full_name}</span>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0 mx-0">کارشناس وقت</label>
                                            <span class="text-secondary" dir="ltr">${data?.operator?.full_name}</span>
                                        </div>
<div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0  mx-0">
تاریخ پاسخ‌دهی کلاینت
                                            </label>
                                            <span class="text-secondary">${data?.created_at_jalali}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>`
                    return row;
                }
            }

        }

    </script>
@endpush
