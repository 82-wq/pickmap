@can('eoi.index')
    <div class="card" id="eoiParent">
        <div class="card-body">
            @include('panel.apply.edit.eoi.filter')
            <div class="w-100 px-3">
                <div class="row border-bottom py-2">
                    <div class="col-md fw-bold">{{ __("Type") }}</div>
                    <div class="col-md-3 fw-bold">{{ __("Job code") }}</div>
                    <div class="col-md fw-bold">{{ __("EOI for") }}</div>
                    <div class="col-md-2 fw-bold">{{ __("State").'/'.__("Subclass") }}</div>
                    <div class="col-md fw-bold">{{ __("EOI Status") }}</div>
                    <div class="col-md fw-bold">{{ __("Created at") }}</div>
                    <div class="col-md fw-bold">{{ __("Last updated") }}</div>
                    <div class="col-md fw-bold">{{ __("Submit by") }}</div>
                    <div class="col"></div>
                </div>
                <div id="eoiList"></div>
                <div class="page-options d-flex flex-wrap align-items-center mt-4">
                    <div class="flex-fill">
                        <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                    </div>
                    <div id="numberResult"></div>
                    <div class="d-flex gap-2">
                        <label for="limit"></label>
                        @component('components.form.select',[
                            "items" => [5,10,20,30,40,50,100,200,500],
                            "name" => "limit",
                            "id" => "limit",
                            "class" => "urlAddParameterFilterEOI ",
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

    @include('panel.apply.edit.eoi.createEoiModal')
    @include('panel.apply.edit.eoi.editEoiModal')
@endcan



@push('js')
    <script>
        let eoiParent = $("#eoiParent")
        let eoiList = eoiParent.find("#eoiList")
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetEOIList();
        });


        $('.urlAddParameterFilterEOI').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetEOIList(1);
        });


        function GetEOIList() {
            let URL = `{{ url('/') }}/api/panel/v3/eoi`;
            let para = GetAllParameterFromUrl();
            eoiList.html(loadingHtml());
            ajaxSender(URL, 'get', '', para, function (res) {
                let data = res?.data;
                let recordsTotal = res.meta.total;
                eoiList.html(generateRows(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));


                function generateRows(data) {
                    if (data.length == 0) return emptyList('{{ __("Empty") }}');
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/eoi/${data.id}`
                        return `<div class="row py-2 border-bottom border-light" id="eoi-${data?.id}">
                                    <div class="col-md d-flex align-items-center">
                                        ${generateType(data?.type)}
                                    </div>
                                    <div class="col-md-3 d-flex align-items-center">
                                        <div class="d-block">
                                            <span>${data?.job_code?.code}</span>
                                            <span class="d-block fw-bold">${data?.job_code?.name}</span>
                                        </div>
                                    </div>
                                    <div class="col-md d-flex align-items-center">
                                         <span class="d-block ">${data?.user?.full_name}</span>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-center">
                                        <div class="d-block">
                                            <span class="d-block ">${data?.state?.name}</span>
                                            <span class="d-block fw-bold text-start" dir="ltr">${data?.subclass}</span>
                                        </div>
                                    </div>
                                    <div class="col-md d-flex align-items-center">
                                         <span class="d-block ">${data?.status?data?.status.replaceAll('_',' '):'---'}</span>
                                    </div>
                                    <div class="col-md d-flex align-items-center">
                                        <span>${data?.created_at}</span>
                                    </div>
                                    <div class="col-md d-flex align-items-center">
                                        <span>${data?.updated_at??'---'}</span>
                                    </div>
                                    <div class="col-md d-flex align-items-center">
                                        <span>${data?.operator?.full_name??'---'}</span>
                                    </div>
                                    <div class="col-md d-flex gap-2 align-items-center justify-content-end">
                                        <a href="javascript:void(0)" data-id="${data?.id}" data-bs-toggle="modal"
                                            data-bs-target="#editEoiModal"><i class="fa fa-pencil-alt text-primary"></i></a>
                                        <a href="javascript:void(0)" data-id="${data?.id}" data-href="${DELETE_URL}" onclick="DeleteEOIRow(this);">
                                        <i class="fa fa-trash-alt text-muted"></i>
                                        </a>

                                    </div>


                                </div>`;

                        function generateType(type){
                            if(type == 'ROI'){
                                return `<span class="badge bg-primary text-white">${type}</span>`;
                            }else if(type == 'EOI'){
                                return `<span class="badge bg-success text-white">${type}</span>`;
                            }else if(type == 'Matrix'){
                                return `<span class="badge bg-info text-white">${type}</span>`;
                            }else{
                                return `<span class="badge bg-secondary text-white">${type}</span>`;
                            }
                        }
                        function filterValue(value) {
                            let newVal = ``;
                            if (value == '491_family') {
                                newVal = '491 Family';
                            } else if (value == 'receive_the_final_invitation') {
                                newVal = '{{ __("Receive the final invitation") }}'
                            } else if (value == 'final_invitation_rejection') {
                                newVal = '{{ __("Final invitation rejection") }}'
                            } else if (value == 'withdrawal_of_the_applicant') {
                                newVal = '{{ __("Withdrawal of the applicant") }}'
                            } else if (value == 'the_visa_was_lodged') {
                                newVal = '{{ __("The visa was lodged") }}'
                            } else if (value == 'received') {
                                newVal = '{{ __("Visa received") }}'
                            } else if (value == 'rejected') {
                                newVal = '{{ __("The visa was rejected") }}'
                            } else {
                                newVal = value;
                            }
                            return newVal;

                        }
                    }
                }

                function paginate(max, currentPage, callback) {
                    let maxPage = Math.ceil(max);
                    $('#pagination').pagination({
                        items: maxPage,
                        currentPage: currentPage,
                        cssStyle: '',
                        prevText: '<span aria-hidden="true">&laquo;</span>',
                        nextText: '<span aria-hidden="true">&raquo;</span>',
                        onPageClick: function (page, evt) {
                            current_page = page;
                            history.pushState(null, null, URL_add_parameter(location.href, 'page', current_page));
                            GetEOIList(current_page);
                        }
                    });
                }
            })

        }


        function DeleteEOIRow(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($(object).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest(`div#eoi-${$(object).attr('data-id')}`).remove();
                                customDelete();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

    </script>
@endpush
