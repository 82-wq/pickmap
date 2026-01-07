@extends(panelBladeType(), ["page_title"=> __('Study visa grant')])

@section('content')
    <div class="container-fluid" id="StudyVisaGrantParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Study visa grant') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.studyVisaGrant.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark fw-bold mt-2">

                                        <div class="col-2 text-start">
                                            <h5>{{__("Name")}}</h5>
                                        </div>
                                        <div class="col-2 text-start">
                                            <h5>
                                                {{__("Name of educational institution")}}
                                                / عنوان رشته
                                            </h5>
                                        </div>
                                        <div class="col-1 text-start">
                                            <h5>سال/شروع ترم</h5>
                                        </div>

                                        <div class="col text-center d-xs-none ">
                                            <h5>{{__("Agent")}}</h5>
                                            <hr class="my-1">
                                            <h5>{{__("Sub Agent")}}</h5>
                                        </div>
                                        <div class="col text-center  d-xs-none">
                                            <h5>دریافت آفر</h5>
                                        </div>
                                        <div class="col text-start">
                                            <h5>دریافت COE</h5>
                                        </div>

                                        <div class="col text-start d-xs-none font-12  fw-bold">
                                            <span>دریافت نتیجه ویزا</span>
                                        </div>
{{--                                        <div class="col text-center  d-xs-none">--}}
{{--                                            <h5>حذف و اضافه</h5>--}}
{{--                                        </div>--}}
{{--                                        <div class="col text-start d-xs-none font-12 fw-bold">--}}
{{--                                            <span>--}}
{{--                                                نوع/تعداد کمیسیون--}}
{{--                                            </span>--}}
{{--                                        </div>--}}
                                        <div class="col text-center">
                                            <h5>
                                                وضعیت پیگیری
                                            </h5>
                                            <hr class="my-1">
                                            <h5>
                                                وضعیت پذیرش
                                            </h5>
                                        </div>
{{--                                        <div class="col text-center">--}}
{{--                                            <h5>{{__("Reminder")}}</h5>--}}
{{--                                        </div>--}}

                                        <div class="col text-end">
                                            <h5>{{__("Change Status")}}</h5>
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
                                        "class" => "urlAddParameterFilterStudyVisaGrant ",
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
    @include('panel.studyVisaGrant.studyVisaGrantEditModal')
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>

    <script>

        let StudyVisaGrantParent = $("#StudyVisaGrantParent");
        let listItemsParent = StudyVisaGrantParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function (){
            GetStudyVisaGrantList(1);
        });

        function downloadExcel(){
            openLoading(true,'excelDownload_Loading')
            window.location.href = window.location.href+"&export=excel";
            delayToRun(function (){openLoading(false,'excelDownload_Loading')},3000);
        }

        $('.urlAddParameterFilterStudyVisaGrant').change(function (e) {
            if($(this).attr('name') == "without_agent"){
                urlAddParameter($(this).attr('name'), $(this).is(":checked") ? '1' : '0');
            }else{
                urlAddParameter($(this).attr('name'), $(this).val());
            }
            urlAddParameter('page', 1);
            GetStudyVisaGrantList(1);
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
                    GetStudyVisaGrantList(current_page);
                }
            });
        }

        function GetStudyVisaGrantList(current_page=1){
            let url = '/api/panel/v3/study-visa-grant';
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
                if(data.length == 0) return emptyList('{{ __("Empty") }}');
                let row = '';
                data.map((item) => row += generateRow(item))
                return row;
                function generateRow(value) {
                    // console.log(value)
                    // ${value?.date_of_visa_lodgement??'--'}
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                    <div class="col-2 d-flex align-items-center">
                                        <img src="${value?.apply?.user?.avatar_url}" class="m-1 rounded-circle avatar-sm" width="40" height="40">
                                            <div>
<a href="/applies/${value?.apply_id}?section=admission&visa_id=${value.visa_id}&user_id=${value?.apply?.user_id}&apply_id=${value?.apply_id}" target="_blank" class="fw-bold mb-1" dir="rtl">
                                            ${value?.apply?.user?.full_name}
                                             </a>
                                             <p class="m-0">${value?.apply?.user?.en_first_name + ' ' + value?.apply?.user?.en_last_name}</p>
</div>
                                    </div>
                                    <div class="col-2 ">
                                        <span class="d-block font-12">
                                            ${value?.instituteData?.name??'---'}
                                        </span>
                                        <span class="d-block font-12 text-secondary">
                                            ${value?.course??'---'}
                                        </span>
                                    </div>
                                    <div class="col-1 align-items-center">
                                        <p class="text-secondary fw-bold mb-0 d-block" >${value?.start_term_year??'--'}</p>
                                        <p class="text-muted fw-bold mb-0 d-block " >${value?.start_term??'--'}</p>
                                    </div>
                                    <div class="col align-items-center justify-content-center d-xs-none text-center" >
                                         <p class="text-primary fw-bold mb-1 d-block">${value?.agent == '0' ? '--' : value?.agent}</p>
                                            <hr class="my-1">
                                          <p class="text-primary fw-bold mb-1 d-block">${value?.sub_agent == '0' ? '--' : value?.sub_agent}</p>
                                    </div>
                                    <div class="col d-flex align-items-center  justify-content-center d-xs-none">
                                        <p class="text-secondary fw-bold mb-1" title="تاریخ دریافت آفر نهایی">
                                            ${value?.date_of_receiving_the_result??'--'}</p>
                                    </div>

                                    <div class="col d-flex align-items-center d-xs-none">
                                        <p class="text-secondary fw-bold mb-1" title="تاریخ دریافت COE">
                                        ${value?.date_receipt_coe??'--'}</p>
                                    </div>


                                    <div class="col d-flex align-items-center d-xs-none">
                                        <p class="text-secondary fw-bold mb-1"  title="تاریخ دریافت نتیجه ویزا">
                                        ${value?.date_of_visa_grant??'--'}</p>
                                    </div>

                                    <div class="col align-items-center justify-content-center">
                                         <p class="text-primary fw-bold mb-1 text-center">${value?.followup_status_translate??"--"}</p>
<hr class="my-1">
                                          <p class="badge badge-soft-primary w-100 py-1 font-14">${value?.offer_status_translate??'--'}</p>
                                    </div>
                                    <div class="col d-flex align-items-center justify-content-end">
                                        <a href="javascript::void(0)" data-bs-target="#studyVisaGrantEditModal" data-bs-toggle="modal" data-id="${value?.id}"
                                            data-apply_id="${value?.apply_id}"
                                            data-user_id="${value?.user_id}"
                                            data-visa_id="${value?.visa_id}"
                                            class="btn btn-soft-primary">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
`;
                    return row;
                }


            }

        }
    </script>
@endpush
