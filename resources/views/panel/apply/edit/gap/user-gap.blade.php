<div class="card" id="UserGap">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                {{ __("Gap") }}
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#gapEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
                <div class="btn-group" id="gap-status-items"></div>
            </div>
        </div>
    </div>

    <div class="card-body" id="GapBody">
    </div>
</div>
@include('panel.user-v2.edit.gap.gapEditModal')

@push('js')
    <script>
        let UserGapParent = $("#UserGap");
        let GapBody = $("#GapBody");
        let UserId = getUrlParameter('user_id');
        let ApplyId = getUrlParameter('apply_id');
        let VisaId = getUrlParameter('visa_id');

        $(document).ready(function () {
            getGapData();
        });

        function getGapData() {
            openLoading(true)
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/gaps';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let GapData = res.data.gaps;
                let GapStatusList = res.data.status;
                let GapStatus = res.data.gap_status;
                GapBody.html(generateRows(GapData));
                if (res.data.is_gap_experience_force) {
                    $('#is_gap_experience_force').removeClass('d-none');
                    $('#is_gap_experience_force_check').prop('checked', true);
                } else {
                    $('#is_gap_experience_force').addClass('d-none');
                    $('#is_gap_experience_force_check').prop('checked', false);
                }

                GenerateSectionStatus('gap_status', res.data.status, res.data.gap_status, '#gap-status-items');
                openLoading(false)
            })

            function generateRows(data) {
                let row = '';
                if(data.length == 0){
                    row += emptyList("{{ __("Empty") }}");
                    return row;
                }
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(item){
                    let DeleteURL =  "/api/panel/v1/user/" + UserId + "/gaps/" + item.id;
                    let doc = "";
                    if(item?.medias){
                        item?.medias?.forEach((ele)=> {
                            doc += `<div class="text-white fw-light ${ele.status === "accepted" ? "bg-success" : ele.status === "rejected" ? "bg-danger" : ele.status === "pending" ? "bg-warning" :"bg-secondary" } px-1 rounded-pill">${ele.full_name}</div>`
                        })
                    }
                    let row = `
                    <div class="mb-2 cursor-pointer">
                        <div class="border rounded-3 p-3 bg-light shadow-hover gap-exp-box-${item.id}">
                            <div class="mb-2 d-flex">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap" style="font-size:18px">${item.title}</div>
                            </div>

                            <div class="d-flex align-items-center flex-wrap justify-content-start" style="gap: 20px 20px; ">
                                <div>
                                    <div class="text-muted text-nowrap" style="font-size:12px">{{ __("Start date") }}</div>
                                    <div class="text-dark text-nowrap" style="font-size:16px">
                                    ${item.from_date ?? '--'}
                                    <span class="more-info-text d-block font-11 ">${item.from_date_jalali ?? '--'}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted text-nowrap" style="font-size:12px">
                                     {{ __("End date") }}
                    </div>
                                    <div class="text-dark text-nowrap" style="font-size:16px">
${item.to_date ?? '--'}
                                     <span class="more-info-text d-block font-11 ">${item.to_date_jalali ?? '--'}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                                </div>
                                <div class="d-flex gap-1">
                                    <div  data-id="${item.id}" id="${item.id}" data-bs-target="#gapEditModal"
                        data-bs-toggle="modal" ><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                    <div class="dropdown">
                                        <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                        </i>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" data-id="${item.id}" data-section="gap" data-href="${DeleteURL}"  onclick="DeleteRowItem(this)">
                                                {{__("Delete")}}
                    </button>
                 </div>
             </div>
         </div>
     </div>
 </div>
</div>`

                    return row;
                }
            }
        }
    </script>
@endpush
