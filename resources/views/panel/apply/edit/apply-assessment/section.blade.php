@can('apply-assessment.index')
    <div class="card" id="invitationsParent">
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-6 ">
                    <h3>
                        {{ __("Assessment") }}
                    </h3>
                </div>
                <div class="col-sm-6 d-flex justify-content-end">
                    @include('components.html.button',[
                        'modal' => true,
                        'target' => 'editApplyAssessmentModal',
                        'btnClass'  =>  'btn-danger ',
                        'icon' => 'fe-plus',
                        'title' => 'Make new Assessment',
                    ])
                </div>

            </div>
            @include('panel.apply.edit.apply-assessment.filter')
            <div class="w-100">
                <div id="invitationsList"></div>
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
                            "class" => "urlAddParameterFilterInvitation ",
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

    @include('panel.apply.edit.apply-assessment.editApplyAssessmentModal')
@endcan



@push('js')
    <script>
        let invitationsParent = $("#invitationsParent")
        let invitationsList = invitationsParent.find("#invitationsList")
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetApplyAssessmentList();
        });


        $('.urlAddParameterFilterApplyAssessment').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetApplyAssessmentList(1);
        });


        function GetApplyAssessmentList() {
            let URL = `{{ url('/') }}/api/panel/v3/apply-assessment`;
            let para = GetAllParameterFromUrl();
            invitationsList.html(loadingHtml());
            ajaxSender(URL, 'get', '', para, function (res) {
                let data = res.data;
                let recordsTotal = res.meta.total;
                invitationsList.html(generateRows(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));


                function generateRows(data) {
                    if (data.length == 0) return emptyList('{{ __("Empty") }}');
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/apply-assessment/${data.id}`
                        return ` <div class="card-body border  mb-3 bg-light rounded-3 " id="apply-assessment-id-${data.id}">
                        <div class="row mb-2 ">
                            <div class="col-6">
                                <h4 class="m-0">${data?.appraiser_organization?.name}</h4>
                            </div>
                            <div class="col-6 ">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="javascript:void(0)"
                                       class="text-primary h-color-green-blue"
                                       data-bs-toggle="modal"
                                       data-bs-target="#editApplyAssessmentModal"
                                       data-id="${data.id}">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
                                    <a href="javascript:void(0)"
                                       onclick="DeleteApplyAssessmentRow(this)"
                                       class="text-muted h-color-red"
                                       data-id="${data.id}"
                                       data-href="${DELETE_URL}">
                                        <i class="fa fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Apply operator") }}", data?.apply_assessment_operator?.full_name)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Code job") }}", data?.job_code?.name)}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Appraiser organization") }}", data?.appraiser_organization?.name)}
                            </div>
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Assessment submit date") }}", data?.assessment_submit_date)}
                            </div>
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Reference number") }}", data?.reference_number)}
                            </div>
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Assessment result") }}", data?.assessment_result)}
                            </div>
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Assessment result date") }}", data?.assessment_result_date)}
                            </div>
                            <div class="col-4">
                                ${GenerateLabelValue("{{ __("Assessment score") }}", data?.assessment_score)}
                            </div>
                        </div>
                    </div>`;

                        function GenerateLabelValue(label, value) {
                            return `<label class="text-muted font-12 mb-1" for="">${label}</label>
                                <p class="text-secondary font-16">${filterValue(value)}</p>`;

                            function filterValue(value) {
                                let newVal = ``;
                                if (value == 'advanced_diploma_degree') {
                                    newVal = '{{ __("Advanced Diploma Degree") }}';
                                } else if (value == 'bachelor_degree') {
                                    newVal = '{{ __("Bachelor Degree") }}'
                                } else if (value == 'master_degree') {
                                    newVal = '{{ __("Master Degree") }}'
                                } else if (value == 'doctoral_degree') {
                                    newVal = '{{ __("Doctoral Degree") }}'
                                } else if (value == 'positive') {
                                    newVal = '{{ __("Positive") }}'
                                } else if (value == 'negative') {
                                    newVal = '{{ __("Negative") }}'
                                }else {
                                    newVal = value;
                                }
                                return newVal;

                            }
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
                            GetInvitationsList(current_page);
                        }
                    });
                }
            })

        }


        function DeleteApplyAssessmentRow(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($(object).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest(`div#apply-assessment-id-${$(object).attr('data-id')}`).remove();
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
