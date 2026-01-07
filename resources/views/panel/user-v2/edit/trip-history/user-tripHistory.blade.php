<div class="card" id="userTripHistory">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold d-flex justify-content-start gap-2">
                {{ __("Trip history") }}
                <div id="UserVisaOldTravelsCounter"></div>
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#tripHistoryEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="tripHistoryBody">
    </div>
</div>
@include('panel.user-v2.edit.trip-history.tripHistoryEditModal')


@push('js')
    <script>
        let userTripHistoryParent = $("#userTripHistory");
        let tripHistoryBody = $("#tripHistoryBody");

        $(document).ready(function () {
            getTripHistoryData();
        });
        function getTripHistoryData() {
            $(tripHistoryBody).html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/trip-histories';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                // generateSpanCounter('UserVisaOldTravelsCounter',data.filter(item => item.is_rejected == false).length,0,data.filter(item => item.is_rejected == true).length)
                tripHistoryBody.html(generateRows(data));
            });

            function generateRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let DeleteURL = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/trip-histories/" + data.id;;
                    let doc = "";
                    if (data?.medias) {
                        data?.medias?.forEach((ele) => {
                            doc += `<div class="text-white fw-light ${ele.status === "accepted" ? "bg-success" : ele.status === "rejected" ? "bg-danger" : ele.status === "pending" ? "bg-warning" : "bg-secondary"} px-1 rounded-pill">${ele.full_name}</div>`
                        })
                    }
                    let row = ``;
                    row += `<div class="col-12 col-12">`;
                    row += `<div class="card px-3 py-3 bg-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    row += `<span class="fw-bold text-dark">` + data?.country?.full_name + `</span>`;
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data?.id}" id="${data?.id}" data-bs-target="#tripHistoryEditModal" data-bs-toggle="modal" class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-section="tripHistory" data-id="${data.id}" data-href="${DeleteURL}" onclick="DeleteRowItem(this)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    if (data?.country) {
                        row += `<div class="col-sm-3 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Country") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.country.full_name + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.state) {
                        row += `<div class="col-sm-3 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("State") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.state.full_name + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.enter_country_at) {
                        row += `<div class="col-sm-3 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Date") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.enter_country_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.show_enter_country_at_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.exit_country_at) {
                        row += `<div class="col-sm-3 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Exit country at") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.exit_country_at + `</span>`;
                        row += `<span class="d-block font-13">` + data?.show_exit_country_at_jalali + `</span>`;
                        row += `</div>`;
                    }
                    row += `</div>`;
                    row += '<div class="d-flex gap-1 flex-wrap pt-2">'
                    row +=  doc
                    row += '</div>';
                    row += '</div>';
                    row += `</div>`;
                    return row;
                }
            }
        }


    </script>
@endpush
