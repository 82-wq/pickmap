<div class="card" id="UserAddress">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold d-flex justify-content-start gap-2">
                {{ __("Address") }}
                <div id="UserAddressCounter"></div>
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#addressEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="addressBody">
    </div>
</div>
@include('panel.user-v2.edit.address.addressEditModal')
@push('js')
    <script>
        let UserAddressParent = $("#UserAddress");
        let addressBody = $("#addressBody");

        $(document).ready(function () {
            getAddressData();
        });

        function getAddressData(){

            addressBody.html(loadingHtml());
            let url = '{{ url('/') }}/api/panel/v1/addresses?user_id='+UserId;
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                generateSpanCounter('UserAddressCounter', 0, 0, data.length)
                addressBody.html(generateRows(data));
            });

            function generateRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let DeleteURL = '{{url('/')}}/api/panel/v1/addresses/' + data.id;;
                    let row = ``;
                    row += `<div class="col-12 ">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;

                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data?.id}" id="${data?.id}" data-bs-target="#addressEditModal" data-bs-toggle="modal" class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-href="${DeleteURL}" data-id="${data.id}" data-section="address" onclick="DeleteRowItem(this)" class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row mt-2">`;
                    row += `<p class="text-left">`;
                    if (data?.address) {
                        row += `<span class="fw-bold text-dark">${data.address}</span>`;
                    } else {
                        row += `<span class="fw-bold text-dark">----------</span>`;
                    }
                    if (data?.status == 'notAccepted') {
                        row += `<span class="font-12 d-inline text-warning mx-2"><i class="fa fa-exclamation-circle"></i>rejected</span>`;
                    }
                    if (data?.status == 'waiting') {
                        row += `<span class="font-12 d-inline text-info mx-2"><i class="fa fa-info-circle"></i>waiting</span>`;
                    }
                    if (data?.status == 'accepted') {
                        row += `<span class="font-12 d-inline text-success mx-2"><i class="fa fa-check-circle"></i></span>`;
                    }
                    row += `</p>`;
                    row += `</div>`;
                    row += `<div class="row" dir="ltr">`;
                    if (data?.from_date) {
                        row += `<div class="col-sm-3 pt-2  text-left">`;
                        row += `<span class="d-block font-12 text-muted">From date</span>`;
                        row += `<span class="d-block font-16">` + data?.from_date + `</span>`;
                        row += `<span class="d-block font-13">` + data?.show_from_date_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.to_date) {
                        row += `<div class="col-sm-3 pt-2  text-left">`;
                        row += `<span class="d-block font-12 text-muted">To date</span>`;
                        row += `<span class="d-block font-16">` + data?.to_date + `<span class="font-12">${(data?.is_until_now && data?.is_until_now == 1 ? " (Up to now) " : "")}</span>` + `</span>`;
                        row += `<span class="d-block font-13">` + data?.show_to_date_jalali + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.country && data?.state && data?.city) {
                        row += `<div class="col-3 pt-2  text-left">`;
                        row += `<span class="d-block font-12 text-muted">Location</span>`;
                        row += `<span class="d-inline font-16">` + data?.country.name+', ' + `</span>`;
                        row += `<span class="d-inline font-16">` + data?.state.name+', ' + `</span>`;
                        row += `<span class="d-inline font-16">` + data?.city.name+'' + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.zip_code) {
                        row += `<div class="col-3 pt-2  text-left">`;
                        row += `<span class="d-block font-12 text-muted">zip code</span>`;
                        row += `<span class="d-inline font-16">` + data?.zip_code +', ' + `</span>`;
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
