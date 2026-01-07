@can('invitations.index')
    <div class="card" id="invitationsParent">
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-6 ">
                    <h3>
                        {{ __("Invitation") }}
                    </h3>
                </div>
                <div class="col-sm-6 d-flex justify-content-end">
                    @include('components.html.button',[
                        'modal' => true,
                        'target' => 'editInvitationModal',
                        'btnClass'  =>  'btn-danger ',
                        'icon' => 'fe-plus',
                        'title' => 'Make new invitation',
                    ])
                </div>

            </div>
            @include('panel.apply.edit.invitation-V2.filter')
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

    @include('panel.apply.edit.invitation-V2.editInvitationModal')
@endcan



@push('js')
    <script>
        let invitationsParent = $("#invitationsParent")
        let invitationsList = invitationsParent.find("#invitationsList")
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetInvitationsList();
        });


        $('.urlAddParameterFilterInvitation').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetInvitationsList(1);
        });


        function GetInvitationsList() {
            let URL = `{{ url('/') }}/api/panel/v3/invitations`;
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
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/invitations/${data.id}`
                        return ` <div class="card-body border  mb-3 bg-light rounded-3 " id="invitations-id-${data.id}">
                        <div class="row mb-2 ">
                            <div class="col-9">
                                <h4 class="m-0">${data?.state?.name ??''}</h4>
                            </div>
                            <div class="col-3 ">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="javascript:void(0)"
                                       class="text-primary h-color-green-blue"
                                       data-bs-toggle="modal"
                                       data-bs-target="#editInvitationModal"
                                       data-id="${data.id}">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
                                    <a href="javascript:void(0)"
                                       onclick="DeleteInvitationRow(this)"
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
                                ${GenerateLabelValue("{{ __("Invitation operator") }}", data?.invitation_operator?.full_name)}
                            </div>
                            <div class="col-9">
                                ${GenerateLabelValue("{{ __("Code job") }}", data?.job_code?.name)}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Date of registration eoi") }}", data?.date_of_Registration_eoi)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Score eoi") }}", data?.score_eoi)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Subclass") }}", data?.subclass)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("First invitation date") }}", data?.first_invitation_date)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("First invitation deadline") }}", data?.first_invitation_deadline)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("State application registration date") }}", data?.state_application_registration_date)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Final invitation result") }}", data?.final_invitation_result)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Receiving final invitation date") }}", data?.receiving_final_invitation_date)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Visa result") }}", data?.visa_result)}
                            </div>
                            <div class="col-3">
                                ${GenerateLabelValue("{{ __("Lodge status of case") }}", data?.lodge_status_of_case)}
                            </div>
                        </div>
                    </div>`;

                        function GenerateLabelValue(label, value) {
                            return `<label class="text-muted font-12 mb-1" for="">${label}</label>
                                <p class="text-secondary font-16">${filterValue(value)}</p>`;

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


        function DeleteInvitationRow(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($(object).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest(`div#invitations-id-${$(object).attr('data-id')}`).remove();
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
