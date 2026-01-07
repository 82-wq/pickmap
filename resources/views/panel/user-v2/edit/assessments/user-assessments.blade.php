<div class="card" id="UserAssessments">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                {{ __("Assessments already done") }}
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#AssessmentsEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="AssessmentsBody">
    </div>
</div>
@include('panel.user-v2.edit.assessments.AssessmentsEditModal')


@push('js')
    <script>
        let UserAssessmentsParent = $("#UserAssessments");
        let AssessmentsBody = $("#AssessmentsBody");

        $(document).ready(function () {
            GetAssessmentsData();
        });

        function GetAssessmentsData() {
            AssessmentsBody.html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/assessments';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                // getDocumentAssessments();
                generateSpanCounter('assessments-counter', 0, 0, data.length)
                AssessmentsBody.html(generateRows(data));
            });

            function generateRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let deleteUrl = '{{url('/')}}/api/panel/v1/user/' + UserId + '/assessments/' + data.id;
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    if (data?.course_code) {
                        row += `<span class="fw-bold text-dark">کد رشته: ${data.course_code}</span>`;
                    } else {
                        row += `<span class="fw-bold text-dark">----------</span>`;
                    }
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-bs-toggle="modal" data-bs-target="#AssessmentsEditModal"  class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-href="${deleteUrl}" data-section="assessments" onclick="DeleteRowItem(this)"   class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    if (data?.assessment_organization) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Organization") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.assessment_organization + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.assessment_date) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Date Received") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.assessment_date + `</span>`;
                        row += `<span class="d-block font-13">` + data?.assessment_date_jalali + `</span>`;
                        row += `</div>`;
                    }
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    return row;
                }
            }
        }
    </script>
@endpush
