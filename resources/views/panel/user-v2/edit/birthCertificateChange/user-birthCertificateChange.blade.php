<div class="card" id="UserBirthCertificateChange">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold d-flex justify-content-start gap-2">
                {{ __("Birth certificate change") }}
                <div id="UserBirthCertificateChangeCounter"></div>
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#birthCertificateChangeModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="BirthCertificateChangeBody">
    </div>
</div>
@include('panel.user-v2.edit.birthCertificateChange.birthCertificateChangeModal')


@push('js')
    <script>
        let UserBirthCertificateChangeParent = $("#UserBirthCertificateChange");
        let BirthCertificateChangeBody = $("#BirthCertificateChangeBody");

        $(document).ready(function () {
            GetBirthCertificateChangeData();
        });

        function GetBirthCertificateChangeData() {
            BirthCertificateChangeBody.html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/user-changes';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                generateSpanCounter('UserBirthCertificateChangeCounter', 0, 0, data.length)
                BirthCertificateChangeBody.html(generateRows(data));
            });

            function generateRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map(item => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let deleteUrl = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes/" + data.id;
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    if (data?.type == 'first_name') {
                        row += `<span class="fw-bold text-dark">{{ __("First name") }}</span>`;
                    } else if (data?.type == 'last_name') {
                        row += `<span class="fw-bold text-dark">{{ __("Last name") }}</span>`;
                    } else if (data?.type == 'birth_date') {
                        row += `<span class="fw-bold text-dark">{{ __("Birthdate") }}</span>`;
                    } else {
                        row += `<span class="fw-bold text-dark">----------</span>`;
                    }
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-bs-toggle="modal" data-bs-target="#birthCertificateChangeModal"  class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-href="${deleteUrl}" data-section="birthCertificateChange" onclick="DeleteRowItem(this)"   class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    row += `<div class="col-sm-12 pt-2">
                                <div class="d-flex align-items-center gap-1">
                                    <span class=" font-16 ltr">` + data?.old + `</span>
                                    <span class=" font-14"><i class="fe-arrow-left"></i></span>
                                    <span class=" font-16 ltr">` + data?.new + `</span>
                                </div>
                            </div>`
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    return row;
                }

            }
        }
    </script>
@endpush
