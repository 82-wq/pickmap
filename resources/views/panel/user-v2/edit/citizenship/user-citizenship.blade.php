<div class="card" id="UserCitizenship">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                {{ __("Citizenship") }}
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#CitizenshipEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="CitizenshipBody">
    </div>
</div>
@include('panel.user-v2.edit.citizenship.CitizenshipEditModal')


@push('js')
    <script>

        let UserCitizenshipParent = $("#UserCitizenship");
        let CitizenshipBody = $("#CitizenshipBody");

        $(document).ready(function () {
            getCitizenshipData();
        });

        function getCitizenshipData() {
            CitizenshipBody.html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/citizenship?type=citizenship';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                generateSpanCounter(
                    'citizenship-counter',
                    data.filter(item=>item.status == 'failed').length,
                    data.filter(item=>item.status == 'waiting').length,
                    data.filter(item=>item.status == 'accepted').length)
                CitizenshipBody.html(generateCitizenshipRows(data));
            });

            function generateCitizenshipRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let deleteUrl = '{{url('/')}}/api/panel/v1/user/' + UserId + '/citizenship/' + data.id;
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    if (data?.country) {
                        row += `<span class="fw-bold text-dark">{{ __("Citizenship") }} ${data.country.full_name}</span>`;
                    } else {
                        row += `<span class="fw-bold text-dark">----------</span>`;
                    }
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-bs-toggle="modal" data-bs-target="#CitizenshipEditModal" class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-href="${deleteUrl}" data-section="citizenship" onclick="DeleteRowItem(this)"   class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    if (data?.start_date) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Start date") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.start_date + `</span>`;
                        row += `<span class="d-block font-13">` + data?.start_date_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.end_date) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("End date") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.end_date + `</span>`;
                        row += `<span class="d-block font-13">` + data?.end_date_jalali + `</span>`;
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
