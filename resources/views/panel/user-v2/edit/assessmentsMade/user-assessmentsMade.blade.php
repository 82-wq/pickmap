<div class="card" id="UserAssessmentsMade">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                {{ __("Assessments made") }}
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#AssessmentsMadeEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body" id="AssessmentsMadBody">
    </div>
</div>
@include('panel.user-v2.edit.assessmentsMade.AssessmentsMadeEditModal')


@push('js')
    <script>
        let UserAssessmentsMadeParent = $("#UserAssessmentsMade");
        let AssessmentsMadBodyBody = $("#AssessmentsMadBody");

        $(document).ready(function () {
            GetAssessmentsMade();
        });

        function GetAssessmentsMade() {

            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/assessments-made';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                AssessmentsMadBodyBody.html(generateRows(res.data));
            })

            function generateRows(data) {
                if (data.length == 0)
                    return emptyList("{{__("Empty")}}");

                let row = '';
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let deleteUrl = '/api/panel/v1/user/' + UserId + '/assessments-made/' + data.id;
                    return `<div class="d-flex w-100 py-2 px-3 mb-2 rounded-3 justify-content-between bg-light" id="AssessmentMade-${data.id}">
                    <div class="d-flex gap-3">
                        <div >
                            <p class="text-muted text-start mb-1 fs-6">
                                {{ __("Assessment result") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                        ${(data.assessment_result == "Positive" ? "{{ __("Positive") }}" : "{{ __("Negative")  }}")}
                    </p>
                </div>
                <div>
                    <p class="text-muted text-start mb-1 fs-6">
                        {{ __("Final course code") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                        ${data.final_course_code}
                    </p>
                </div>
                <div>
                    <p class="text-muted text-start mb-1 fs-6">
{{ __("Date Received") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                         ${data.show_date_received}
                        <span class="font-12">${(data.date_received_jalali ? ("(" + data.date_received_jalali + ")") : '')}</span>
                    </p>
                </div>
            </div>
            <div class="d-grid  align-items-center align-content-center justify-content-center">
                <div class="d-flex gap-2">
                    <i class="far fa-edit cursor-pointer" data-id="${data.id}" data-bs-toggle="modal" data-bs-target="#AssessmentsMadeEditModal"></i>
                    <i class="far fa-trash-alt cursor-pointer" data-id="${data.id}" data-href="${deleteUrl}" data-section="AssessmentsMade" onclick="DeleteRowItem(this)"></i>
                </div>
            </div>
        </div>`;
                }
            }
        }
    </script>
@endpush
