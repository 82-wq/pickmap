<div class="card" id="UserVisaOldTravels">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold d-flex justify-content-start gap-2">
                {{ __("History of visas") }}
                <div id="UserVisaOldTravelsCounter"></div>
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#visaOldTravelsEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="VisaOldTravelsBody">
    </div>
</div>
@include('panel.user-v2.edit.visaOldTravels.visaOldTravelsEditModal')


@push('js')
    <script>
        let UserVisaOldTravelsParent = $("#UserVisaOldTravels");
        let VisaOldTravelsBody = $("#VisaOldTravelsBody");

        $(document).ready(function () {
            getVisaOldTravelData();
        });
        function getVisaOldTravelData() {
            $(VisaOldTravelsBody).html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/visa-histories';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                generateSpanCounter('UserVisaOldTravelsCounter',data.filter(item => item.is_rejected == false).length,0,data.filter(item => item.is_rejected == true).length)
                VisaOldTravelsBody.html(generateVisasRows(data));
            });

            function generateVisasRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let DeleteURL = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + data.id;;
                    let doc = "";
                    if (data?.medias) {
                        data?.medias?.forEach((ele) => {
                            doc += `<div class="text-white fw-light ${ele.status === "accepted" ? "bg-success" : ele.status === "rejected" ? "bg-danger" : ele.status === "pending" ? "bg-warning" : "bg-secondary"} px-1 rounded-pill">${ele.full_name}</div>`
                        })
                    }
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    row += `<span class="fw-bold text-dark">` + data?.visa_type + ` - ` + data?.country?.full_name + `</span>`;
                    if (data?.is_rejected == true) {
                        row += `<span class="font-12 text-warning"><i class="fa fa-exclamation-circle"></i>{{__("rejected")}}</span>`;
                    }
                    if (data?.is_rejected == false) {
                        row += `<span class="font-12 text-success"><i class="fa fa-check-circle"></i></span>`;
                    }
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data?.id}" id="${data?.id}" data-bs-target="#visaOldTravelsEditModal" data-bs-toggle="modal" class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-section="visaOldTravels" data-id="${data.id}" data-href="${DeleteURL}" onclick="DeleteRowItem(this)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    if (data?.state) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("State") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.state.full_name + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.get_at) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Get at") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.get_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.get_at_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.enter_country_at) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Enter country at") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.enter_country_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.enter_country_at_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.exit_country_at) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Exit country at") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.exit_country_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.exit_country_at_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.rejected_at) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Rejected at") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.rejected_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.rejected_at_jalali + `</span>`;
                        row += `</div>`;
                    }

                    row += `</div>`;
                    row += '<div class="d-flex gap-1 flex-wrap pt-2">'
                    row += doc
                    row += '</div>';
                    row += '</div>';
                    row += `</div>`;
                    return row;
                }
            }
        }


    </script>
@endpush
