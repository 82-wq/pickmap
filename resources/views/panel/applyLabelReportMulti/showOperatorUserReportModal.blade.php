<style>
    .js-box-table-search tr:hover.bg-light {
        background: #d5d6d7 !important;
    }

    .user_step_item {
        position: relative;
    }

    .user_step_item:hover > div {
        /*position: absolute;*/
        /*width: 100%;*/
        /*height: 100%;*/
        display: block;
        text-align: center;
    }

    .user_step_item.active {
        background: #f7fbfc;
        box-shadow: 0px 0px 4px 2px #cccccc50;
        border-radius: 5px;
        padding: 10px 0px !important;
        transition: all 0.5s ease;
    }

    .bg-light-2 {

    }

    .user_step_item.active:hover {
        /*transform: scale(1.0);*/
        background: #ffffff;
        color: #000;
    }

    .user_step_item.active .more_details_1 {
        opacity: 0;
    }

    .user_step_item.active:hover .more_details_1 {
        opacity: 1;
        text-align: center;
    }

    .user_step_item .more_details_1 {
        opacity: 0;
    }

    .user_step_item:hover .more_details_1 {
        opacity: 1;
        text-align: center;
    }

    /*.table {*/
    /*    position: relative;*/
    /*    top: 0;*/
    /*    left: 0;*/
    /*    width: 100%;*/
    /*}*/

    /*.table > .thead-sticky {*/
    /*    position: absolute;*/
    /*    top: 0px;*/
    /*    z-index: 1;*/
    /*    width: 100%;*/
    /*    display: contents;*/
    /*}*/

    /*.sticky-enabled.table > .thead-sticky {*/
    /*    position: sticky;*/
    /*}*/
    .scale-03 {
        transform: scale(1.2);
    }

    .label-item {
        transition: all 0.5s ease;
        cursor: pointer;
    }

    .modal-right {
        position: absolute;
        right: 0;
        display: flex;
        flex-flow: column nowrap;
        justify-content: start;
        height: 100%;
        margin: 0;
        background-color: #fff;
        align-content: center;
        transform: translate(25%, 0) !important;
    }

    .modal.fade.modal-dialog.modal-right {
        transition: transform 0.3s ease-out;
        transform: translate(0, 50px);
    }

    .more-details-admission {
        min-width: 300px !important;
    }

    .container2 {
        overflow: scroll;
        height: calc(100vh - 85px);
        width: calc(100vw - 50px);
        padding-bottom: 25px;
    }

    table.listLabelTable {
        border-collapse: collapse;
    }

    table.listLabelTable th,
    table.listLabelTable td {
        min-width: 150px;
        padding: 8px 16px;
        border: 1px solid #ddd;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    table.listLabelTable thead {
        position: sticky !important;
        inset-block-start: 0 !important;
        background-color: #ddd !important;
        z-index: 10;
    }

    .child {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="showOperatorUserReportModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen  modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom" id="showOperatorUserReportModal-header">
                <div class="d-flex align-items-center">
                    <img src="" class="avatar-sm rounded-circle avatar d-none" alt="">
                    <span>{{ __("Operator") }}: </span>
                    <span class="full_name  font-body ps-1 pe-3" style="font-weight: 900;">...</span>
                    <span>{{ __("Number of applies") }}: </span>
                    <span class="userApplyListCount fw-bold ps-1">0</span>
                </div>
                <div class="col-3 d-flex align-items-center mx-2">
                    <span class="px-1" style="    min-width: fit-content;">{{ __("Client name") }}: </span>
                    <input type="text" class="form-control js-filter-table-input"
                           placeholder="{{ __("Search ...") }}" name="js-filter-table-input"
                           id="js-filter-table-input">
                </div>
                <div class="col-2 d-flex align-items-center mx-2">
                    <span class="px-1" style="    min-width: fit-content;">{{ __("Case status") }}: </span>
                    <select class="select2 form-control" name="apply_status" onchange="FetchData();" id="apply_status">
                        <option value="open">{{ __("open") }}</option>
                        <option value="canceled">{{ __("canceled") }}</option>
                        <option value="granted">{{ __("granted") }}</option>
                        <option value="rejected">{{ __("rejected") }}</option>
                    </select>
                </div>
                <div class="col-2 d-flex align-items-center mx-2 gap-3 ">

                    <div class="form-check cursor-pointer">
                        <input type="checkbox" class="form-check-input rounded-circle"
                               onchange="reloadModalContent();"
                               id="only_expired_steps">
                        <label class="form-check-label" for="only_expired_steps">{{ __("Only expired steps") }}</label>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loading"></div>
            <div class="modal-body d-none position-relative " id="showOperatorUserReportModal-body">
                <div class="container2 parent">
                    <table class="listLabelTable table table-hover child ">
                        <thead>
                        </thead>
                        <tbody class="js-box-table-search">
                        </tbody>
                    </table>
                </div>


                {{--                <div class="dataTables_scroll" style="overflow-x: scroll;overflow-y: scroll">--}}
                {{--                    <div class="dataTables_scrollHead" id="dataTables_scrollHead"--}}
                {{--                         style="overflow: hidden; position: relative; border: 0px; width: 100%;">--}}
                {{--                        <div class="dataTables_scrollHeadInner"--}}
                {{--                             style="box-sizing: content-box; width: 100%; ">--}}
                {{--                            <table class="table dt-responsive dataTable no-footer  w-100 "--}}
                {{--                                   style=" margin-left: 0px; table-layout: fixed;">--}}
                {{--                                <thead>--}}
                {{--                                </thead>--}}
                {{--                            </table>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                    <div class=" dataTables_scrollBody"--}}
                {{--                            style="position: relative; overflow: auto; max-height: 78vh; width: 100%;">--}}
                {{--                            <table id="showOperatorUserReportModal-table"--}}
                {{--                                   class="table w-100 dt-responsive table-striped dataTable no-footer dtr-inline"--}}
                {{--                                   style="table-layout: fixed;"--}}
                {{--                                   aria-describedby="scroll-vertical-datatable_info">--}}
                {{--                                <tbody class="js-box-table-search"></tbody>--}}
                {{--                            </table>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
        </div>
    </div>
    @include('panel.applyLabelReport.showUserAdmissionDetailsModal')
    @push('js')
        <script>
            const parent = $("#showOperatorUserReportModal");
            const showOperatorUserReportModalHeader = parent.find('#showOperatorUserReportModal-header');
            const showOperatorUserReportModalBody = parent.find('#showOperatorUserReportModal-body');
            const showOperatorUserReportModalBodyTable = parent.find('.listLabelTable');
            const showOperatorUserReportModalBodyDataTables_scrollHead = showOperatorUserReportModalBody.find('.listLabelTable');
            let user_id = 0;
            let stickyHeader = showOperatorUserReportModalBodyTable.find('.thead-sticky');

            let mouseDown = false;
            let startX, scrollLeft;
            const slider = document.querySelector('.parent');

            const startDragging = (e) => {
                mouseDown = true;
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            }

            const stopDragging = (e) => {
                mouseDown = false;
            }

            const move = (e) => {
                e.preventDefault();
                if (!mouseDown) {
                    return;
                }
                const x = e.pageX - slider.offsetLeft;
                const scroll = x - startX;
                slider.scrollLeft = scrollLeft - scroll;
            }

            // Add the event listeners
            slider.addEventListener('mousemove', move, false);
            slider.addEventListener('mousedown', startDragging, false);
            slider.addEventListener('mouseup', stopDragging, false);
            slider.addEventListener('mouseleave', stopDragging, false);


            $("#showOperatorUserReportModal").on('shown.bs.modal', function (event) {
                user_id = $(event.relatedTarget).data('id');
                resetModal();
                $(showOperatorUserReportModalBody).addClass('d-none');
                FetchData();
            });

            function FetchData() {

                ajaxSender('/apply-label-report/' + user_id, 'get', 'get', '', function (res) {
                    let data = res.data;
                    //console.log(data);
                    setHeaderData(data);
                    reloadSelect2();
                    generateOperatorSkillReportModalContent(data.id)
                });
            }

            //reset header to loadin mode
            function resetModal() {
                showOperatorUserReportModalHeader.find(".avatar").attr('src', '{{ asset('assets/panel/images/avatar-null.png') }}');
                showOperatorUserReportModalHeader.find(".full_name").html(loadingSpinner('50px'));
                showOperatorUserReportModalHeader.find("#expiringـstepsـonly").prop('checked', false);
                showOperatorUserReportModalHeader.find("#onlyـexpiredـsteps").prop('checked', false);
                showOperatorUserReportModalHeader.find("#apply_status").val('open');
                showOperatorUserReportModalBody.find('.apply-tab').html(loadingSpinner('50px'));
            }

            //set header data
            function setHeaderData(data) {
                //set avatar src
                showOperatorUserReportModalHeader.find(".avatar").attr('src', data.avatar_url);
                //set operator name
                showOperatorUserReportModalHeader.find(".full_name").html(data.full_name);
                showOperatorUserReportModalHeader.find(".userApplyListCount").html(data?.apply_operator);
                //userApplyListChanges(null, 788)

            }

            function generateOperatorSkillReportModalContent(operator_id) {
                parent.find('.loading').html(loadingHtml())
                // check checkbox
                //1
                let apply_status = $("#showOperatorUserReportModal").find("#apply_status").val();
                let expiring_steps_only = showOperatorUserReportModalHeader.find('#expiring_steps_only').is(':checked') ? 1 : '';
                let only_expired_steps = showOperatorUserReportModalHeader.find('#only_expired_steps').is(':checked') ? 1 : '';
                let para = `&expiring_steps_only=${expiring_steps_only}&only_expired_steps=${only_expired_steps}&apply_status=${apply_status}`;

                showOperatorUserReportModalBody.addClass('d-none');
                const urlParams = new URLSearchParams(window.location.search);
                const visa_id = urlParams.get('visa_id');
                showOperatorUserReportModalHeader.find('.userApplyListCount').html(loadingSpinner());
                ajaxSender(('/apply-label-report/info?visa_id=' + visa_id + '&operator_id=' + operator_id), 'get', 'get', para, function (res) {
                    showOperatorUserReportModalBody.removeClass('d-none');
                    parent.find('.loading').html('')
                    let data = res.data;
                    showOperatorUserReportModalHeader.find('.userApplyListCount').html(data?.applies?.length ?? 0);
                    showOperatorUserReportModalBodyDataTables_scrollHead.find('thead').html(generateTableHead(data.labels ?? []))
                    showOperatorUserReportModalBodyTable.find('tbody').html(generateTableBody(data.applies ?? [], data.labels ?? []))

                });

                function generateTableHead(labels) {
                    if (labels.length == 0)
                        return '';
                    let row = '<tr>';
                    row += `<td  class="p-0" title="{{ __("Client") }}"><span></span></td>`;
                    row += `<td  class="p-0 text-center" style="width:30px;min-width: 30px !important;max-width:30px!important" title="{{ __("Admission") }}"><span>{{  __("Admission") }}</span></td>`;
                    row += `<td  class="p-0 text-center" style="width:100px" title="{{ __("Executive status") }}"><span>{{  __("Executive status") }}</span></td>`;
                    labels.map((item) => row += generateTrHead(item));
                    row += '</tr>';
                    return row;

                    function generateTrHead(item) {
                        return `<td style=" " class=" py-2 px-1">${MakeLabel(item)}</td>`;
                    }
                }

                function generateTableBody(applies, labels) {
                    if (labels.length == 0)
                        return emptyList();
                    let row = '';
                    applies.map((apply, key) => row += generateTr(apply, labels, key));
                    return row;

                    function generateTr(apply, labels, key) {
                        let linkToApply = `{{ url('/applies') }}/${apply?.id}?apply_id=${apply?.id}&user_id=${apply?.user.id}&visa_id=${apply?.visa?.id}&section=filenote`;
                        let row = '';
                        row = `<tr class="js-box-content-table-row user_apply_row" data-label-id="${apply.label_id}" data-search="${apply?.user?.full_name}">
                                <td class="px-1"  title="${apply?.user?.full_name}">
                                    <span>${(key + 1)}. </span>
                                    <span><a href="${linkToApply}" target="_blank">${apply?.user?.full_name}</a></span>
                                </td>
  ${
                            apply.visa_id == 8 ? `<td  style="position: relative;overflow: visible;" class="text-center"><div class="dropdown"><span onclick="showAdmissionDetails(this)" id="dropdownMenuButton${apply.id}"
data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-apply-id="${apply.id}" data-user-id="${apply.user.id}" data-visa-id="${apply.visa.id}"><i class="fas fa-info-circle text-muted"></i></span><div class="dropdown-menu more-details-admission" data-popper-placement="top-start" aria-labelledby="dropdownMenuButton${apply.id}"></div></div></td>` : '<td style="width: 80px;" ></td>'
                        }
                                <td class="px-1 text-center"   title="${apply?.user?.full_name}"><span>${apply?.case_status_translation}</span></td>
                                ${generateApplyLabel(apply, labels)}

                            </tr>`;

                        return row;

                        function generateApplyLabel(apply, labels) {
                            let row = '';
                            // console.log('apply',apply)
                            // console.log('labels',labels)
                            let current_step_date = '';
                            $.each(labels, function (kLabel, vLabel) {
                                // if (vLabel.position != 0) {
                                //     let dateNEW = '';
                                let enter_step_date = '';
                                // let betweenCurrentStepDateWithToday = 0;
                                let is_current_step = false;
                                // let new_date = null;
                                // let between_two_date = 0;
                                let step_duration = 0;
                                let number_of_past_days = 0;
                                let extends_date_duration = 0;
                                let extends_date_array = [];
                                let client_in_step = step_duration + extends_date_duration;
                                // let end_date = '';
                                // let final_end_date = '';
                                // let final_end_date_jalali = '';
                                let days_in_step = 0;
                                let applyLabelChangesReportLink = 'javascript:void(0);'
                                let boxClass = "text-dark"
                                // let today = new Date();
                                // let formattedDate = today.toLocaleDateString('en-US', {
                                //     year: 'numeric',
                                //     month: '2-digit',
                                //     day: '2-digit'
                                // }).replace(/\//g, '-');

                                // if (vLabel.id == apply.label_id) {
                                //     is_current_step = true;
                                // }
                                //check is many records find or not
                                let len_apply_label_durations = apply.apply_label_durations.filter((item) => item.label_id == vLabel.id);
                                if (len_apply_label_durations.length > 0) {
                                    applyLabelChangesReportLink = `{{ url('/') }}/apply-label-changes-report?user_id=${apply.user_id}&visa_id=${apply.visa_id}`
                                }

                                $.each(apply?.apply_label_durations ?? [], function (kApply, vApply) {

                                    if (vLabel.id == vApply.label_id) {
                                        if (vApply.is_active == 1) {
                                            is_current_step = true;
                                        }
                                        //14+14+14
                                        step_duration = vApply?.label?.step_duration ?? 0;
                                        //0+20+30
                                        if (vApply.extends_date > 0) {
                                            extends_date_duration = extends_date_duration + vApply.extends_date;
                                            extends_date_array.push(vApply.extends_date);
                                        }
                                        // end_date = vApply.end_date;
                                        // final_end_date = vApply.final_end_date;
                                        // final_end_date_jalali = vApply.show_final_end_date_jalali;
                                        // date = vApply.show_created_at_jalali;
                                        //2024-02-18 | 2024-02-18 | 2024-02-03
                                        enter_step_date = vApply.created_at;
                                        // dateNEW = vApply.created_at;
                                        // console.log(vApply.created_at,vApply.id)
                                        //console.log('vApply.created_at', vApply.created_at)
                                        //9 + 9 + 24
                                        number_of_past_days = vApply?.number_of_past_days;
                                        days_in_step = days_in_step + vApply?.days_in_step;
                                        // current_step_date = new Date(vApply.created_at);
                                        // betweenCurrentStepDateWithToday = new Date(final_end_date).getTime() - new Date().getTime();
                                    }
                                });
                                // $.each(apply.apply_label_durations ?? [], function (kApply, vApply) {
                                //     if (current_step_date != '' && (parseInt(vLabel.id) + 1 == vApply.label_id)) {
                                //         new_date = new Date(vApply.created_at);
                                //         between_two_date = calculateDaysBetween(new_date,current_step_date);
                                //         // console.log('pre_date',current_step_date)
                                //         // console.log('new_date',new_date)
                                //         // console.log('between_two_date',between_two_date)
                                //     } else {
                                //         between_two_date = 0;
                                //     }
                                // });

                                // if(is_current_step == true && current_step_date != ''){
                                //     between_two_date = calculateDaysBetween(today,current_step_date);
                                // }
                                client_in_step = step_duration + extends_date_duration
                                if (number_of_past_days > client_in_step || days_in_step > client_in_step) {
                                    boxClass = "text-danger";
                                }
                                //check with this if between_two_date == 0 || -1 warning   => else normal


                                // let diffDays
                                // if (pre_date) {
                                //     let date2 = new Date(formattedDate);
                                //     let diff = date2.getTime() - pre_date.getTime();
                                //
                                //     diffDays = diff / (1000 * 60 * 60 * 24);
                                // } else {
                                //     diffDays = null
                                // }

                                // console.log('formattedDate', formattedDate)
                                // console.log('pre_date', pre_date)
                                // console.log('diffDays', diffDays)
                                // console.log(betweenCurrentStepDateWithToday)


                                // console.log('today',today,today.getTime());
                                // console.log('final_end_date',final_end_date,new Date(final_end_date).getTime());

                                if (is_current_step) {

                                    row += `<td  style="" class="col p-0 user_step_item  active ">
                                        <div class="text-center d-block">
                                        <p class="text-center d-block m-0 py-1 px-1 font-13" title="{{ __("Date of entering the stage") }}">${apply?.last_label_duration?.show_created_at ?? ''}</p>

                                        <a target="_blank" href="${applyLabelChangesReportLink}" title="{{__("The number of days in the stage")}}"  class="text-center d-block m-0 py-1 px-1 font-13 fw-bold ${boxClass}"> ${apply?.last_label_duration?.number_of_past_days + 1} {{ __("Day/s") }} ${len_apply_label_durations.length > 1 ? '*' : ''}</p>

                                        <span class="text-center more_details_1 font-10 fw-normal">${extends_date_array.map((item) => `+${item} `)}</span>
                                        </div>
                                        </td>`;
                                } else {
                                    row += `<td  style=" " class="col p-0 user_step_item">
                                        <div class="text-center d-block">
                                        <p class="text-center d-block m-0 py-1 px-1 font-13" title="{{ __("Date of entering the stage") }}">${enter_step_date ?? ''}</p>
                                        ${client_in_step != '' ? `<a target="_blank" href="${applyLabelChangesReportLink}" title="{{__("The number of days in the stage")}}"  class="text-center d-block m-0 py-1 px-1 font-13 fw-bold ${boxClass}"> ${days_in_step} {{ __("Day/s") }} ${len_apply_label_durations.length > 1 ? '*' : ''}</p>` : ''}
                                        <span class="text-center more_details_1 font-10 fw-normal">${extends_date_array.map((item) => `+${item} `)}</span>
                                        </div>
                                        </td>`;
                                }

                                // }
                            });
                            return row;
                        }

                        function calculateDaysBetween(date1, date2) {
                            // Convert both dates to milliseconds
                            var date1_ms = date1.getTime();
                            var date2_ms = date2.getTime();

                            // Calculate the difference in milliseconds
                            var difference_ms = Math.abs(date1_ms - date2_ms);

                            // Convert back to days and return
                            return Math.round(difference_ms / (1000 * 60 * 60 * 24));
                        }
                    }

                    // 46 => 0
                    // 47 => 1
                    // 48 => 2
                    // 49 => 3
                    // 50 => 4
                    // 51 => 5
                    // 52 => 6
                    // 53 => 7
                    // 54 => 8
                    // 55 => 9
                    // 56 => 10
                    // 57 => 11
                    // 58 => 12
                }
            }

            function MakeLabel(label) {
                let bgColor = label.bg_color;
                let textColor = label.auto_text_color;
                return `<span class="font-12 text-wrap overflow-hidden fw-normal badge rounded-3 label-item px-1 pt-2  " title="${label.full_name}" onclick="FilterByLabelID(this);" data-label-id="${label.id}" style="background: ${bgColor};color: ${textColor} ;    width: 100%;    line-height: 1.3;">
                ${label.full_name.length > 25 ? label.full_name.substring(0, 25) + '...' : label.full_name}
                <span class="font-12 d-block text-center pb-2">(${label.step_duration == 0 ? '-' : label.step_duration + " {{ __("Days") }}"})</span></span>`;
            }


            function reloadModalContent() {
                generateOperatorSkillReportModalContent(user_id);
            }

            function FilterByLabelID(object) {
                if ($(object).hasClass('scale-03')) {
                    $(`.label-item`).removeClass('scale-03');
                    $(`.user_apply_row`).removeClass('d-none');
                } else {
                    $(`.label-item`).removeClass('scale-03');
                    $(object).addClass('scale-03')
                    let label_id = $(object).attr('data-label-id');
                    $(`.user_apply_row`).addClass('d-none');
                    $(`.user_apply_row[data-label-id='${label_id}']`).removeClass('d-none');
                }

            }


            function showAdmissionDetails(object) {
                // $(".more-details-admission").html('').addClass('d-none');
                let parent = $(object).closest('.dropdown').find('.more-details-admission');
                let user_id = $(object).data('user-id');
                let apply_id = $(object).data('apply-id');
                let visa_id = $(object).data('visa-id');

                // parent.removeClass('d-none');
                parent.html(loadingHtml());
                let para = `&user_id=${user_id}&apply_id=${apply_id}&visa_id=${visa_id}`;
                ajaxSender('/admission-report/' + user_id, 'get', 'get', para, function (res) {
                    let data = res.data;
                    parent.html(generateRows(data));

                    function generateRows(data) {
                        let row = '';
                        if (data.length == 0) {
                            row += emptyList("{{__("Empty")}}");
                        } else {
                            data.map((item) => row += generateRow(item));
                        }
                        return row;

                        function generateRow(data) {
                            let row = `<div class="card border-bottom border-light py-2 px-2 mb-1">
<div class="d-flex justify-content-between align-items-center mb-2 ">
                    <div>
                        <span class="text-muted">
                        ${data.priority == 1 ? '{{__("First admission")}}' : ''}
                        ${data.priority == 2 ? '{{__("Second admission")}}' : ''}
                        ${data.priority == 3 ? '{{__("Third admission")}}' : ''}
                        ${data.priority == null ? '{{__("Unknown")}}' : ''}
                        </span>
                    </div>
                    <div>
                        <span class="alert badge alert-light shadow-sm border-secondary rounded-pill m-0 font-10 p-1 px-2">
                           ${data.offer_status == 'offer_received' ? '{{__("offer_received")}}' : ''}
                           ${data.offer_status == 'offer_not_received' ? '{{__("offer_not_received")}}' : ''}
                           ${data.offer_status == 'receive COE' ? '{{__("receive COE")}}' : ''}
                           ${data.offer_status == 'Send to Agent' ? '{{__("Send to Agent")}}' : ''}
                           ${data.offer_status == 'submitted' ? '{{__("submitted")}}' : ''}
                           ${data.offer_status == 'Deferred' ? '{{__("Deferred")}}' : ''}
                           ${data.offer_status == 'GTE_rejected' ? '{{__("GTE_rejected")}}' : ''}
                           ${data.offer_status == 'change_of_admission_due_to_incorrect_selection' ? '{{__("change_of_admission_due_to_incorrect_selection")}}' : ''}
                           ${data.offer_status == 'acceptance_changes_at_the_clients_request' ? '{{__("acceptance_changes_at_the_clients_request")}}' : ''}
                           ${data.offer_status == 'failure_to_accept_university' ? '{{__("failure_to_accept_university")}}' : ''}
                           ${data.offer_status == null ? '{{__("Unknown")}}' : ''}
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <span class="d-block font-10">{{ __("Date sent to the agent") }}</span>
                        <span  class="d-block font-weight-bold">${data.date_sent_to_agent ?? '---'}</span>
                    </div>
                    <div class="col">
                        <span class="d-block  font-10">{{ __("Date of application") }}</span>
                        <span  class="d-block font-weight-bold">${data.application_registration_date ?? '---'}</span>
                    </div>
                </div>
</div>`;
                            return row;
                        }

                    }
                });
            }
        </script>
@endpush
