<div class="card" id="UserRelativesLivingInAustralia">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold d-flex justify-content-start gap-2">
                {{ __("Relatives living in Australia") }}
                <div id="UserRelativesLivingInAustraliaCounter"></div>
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#relativesLivingInAustraliaModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body row" id="RelativesLivingInAustraliaBody">
    </div>
</div>
@include('panel.user-v2.edit.relativesLivingInAustralia.relativesLivingInAustraliaModal')


@push('js')
    <script>
        let UserRelativesLivingInAustraliaParent = $("#UserRelativesLivingInAustralia");
        let RelativesLivingInAustraliaBody = $("#RelativesLivingInAustraliaBody");

        $(document).ready(function () {
            GetRelativesLivingInAustraliaData();
        });

        function GetRelativesLivingInAustraliaData() {
            RelativesLivingInAustraliaBody.html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/australian-families';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                generateSpanCounter('UserRelativesLivingInAustraliaCounter', 0, 0, data.length)
                RelativesLivingInAustraliaBody.html(generateRows(data));
            });

            function generateRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let deleteUrl = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families/" + data.id;
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    row += `<span class="fw-bold text-dark">` + (
                        data?.relation === "father" ? "{{__("Father")}}"
                            : data?.relation === "mother" ? "{{__("Mother")}}"
                                : data?.relation === "brother" ? "{{__("Brother")}}"
                                    : data?.relation === "sister" ? "{{__("Sister")}}"
                                        : data?.relation === "grand_father" ? "{{__("Grand father")}}"
                                            : data?.relation === "grand_mother" ? "{{__("Grand mother")}}"
                                                : data?.relation === "fathers_brother" ? "{{__("Fathers brother")}}"
                                                    : data?.relation === "mothers_brother" ? "{{__("Mothers brother")}}"
                                                        : data?.relation === "fathers_sister" ? "{{__("Fathers sister")}}"
                                                            : data?.relation === "mothers_sister" ? "{{__("Mothers sister")}}" : ""
                    ) + `-` + data?.first_name + ' ' + data?.last_name + `</span>`;
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-bs-toggle="modal" data-bs-target="#relativesLivingInAustraliaModal"  class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" data-id="${data.id}" data-href="${deleteUrl}" data-section="relativesLivingInAustralia" onclick="DeleteRowItem(this)"   class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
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
                    if (data?.city) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("City") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.city.full_name + `</span>`;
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
