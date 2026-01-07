<style>
    .js-box-table-search tr:hover.bg-light {
        background: #d5d6d7 !important;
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
</style>
<div class="modal fade" id="showOperatorUserReportModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen  modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom" id="showOperatorUserReportModal-header">
                <div class="d-flex align-items-center">
                    <img src="" class="avatar-sm rounded-circle avatar" alt="">
                    <span class="full_name  font-body px-2" style="font-weight: 900;">...</span>
                    (<span class="userApplyListCount">0</span>)
                </div>
                <div class="col-5 d-flex align-items-center mx-2">
                    <input type="text" class="form-control js-filter-table-input"
                           placeholder="{{ __("Search by Client") }}" name="js-filter-table-input"
                           id="js-filter-table-input">
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loading"></div>
            <div class="modal-body d-none position-relative " id="showOperatorUserReportModal-body">

                <div class="dataTables_scroll" style="overflow-x: scroll">
                    <div class="dataTables_scrollHead" id="dataTables_scrollHead"
                         style="overflow: hidden; position: relative; border: 0px; width: 100%;">
                        <div class="dataTables_scrollHeadInner"
                             style="box-sizing: content-box; width: 100%; ">
                            <table class="table dt-responsive dataTable no-footer  w-100 "
                                   style=" margin-left: 0px; table-layout: fixed;">
                                <thead>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class=" dataTables_scrollBody"
                            style="position: relative; overflow: auto; max-height: 78vh; width: 100%;">
                            <table id="showOperatorUserReportModal-table"
                                   class="table w-100 dt-responsive dataTable no-footer dtr-inline"
                                   style="table-layout: fixed;"
                                   aria-describedby="scroll-vertical-datatable_info">
                                <tbody class="js-box-table-search"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            const parent = $("#showOperatorUserReportModal");
            const showOperatorUserReportModalHeader = parent.find('#showOperatorUserReportModal-header');
            const showOperatorUserReportModalBody = parent.find('#showOperatorUserReportModal-body');
            const showOperatorUserReportModalBodyTable = parent.find('#showOperatorUserReportModal-table');
            const showOperatorUserReportModalBodyDataTables_scrollHead = showOperatorUserReportModalBody.find('#dataTables_scrollHead');

            let stickyHeader = showOperatorUserReportModalBodyTable.find('.thead-sticky');
            // $(document).ready(function () {
            //     $(window).on('scroll', function () {
            //         //console.log(1)
            //         if (showOperatorUserReportModalBodyTable.offset().top > stickyHeader.offset().top) {
            //             showOperatorUserReportModalBodyTable.addClass('sticky-enabled');
            //         } else {
            //             showOperatorUserReportModalBodyTable.removeClass('sticky-enabled');
            //         }
            //     });
            // });
            $("#showOperatorUserReportModal").on('shown.bs.modal', function (event) {
                let user_id = $(event.relatedTarget).data('id');
                resetModal();
                showOperatorUserReportModalBody.addClass('d-none');
                ajaxSender('/operator-skill-report/' + user_id, 'get', 'get', '', function (res) {
                    let data = res.data;
                    //console.log(data);
                    setHeaderData(data);
                    reloadSelect2();
                    generateOperatorSkillReportModalContent(data.id)
                });

                //reset header to loadin mode
                function resetModal() {
                    showOperatorUserReportModalHeader.find(".avatar").attr('src', '{{ asset('assets/panel/images/avatar-null.png') }}');
                    showOperatorUserReportModalHeader.find(".full_name").html(loadingSpinner('50px'));
                    showOperatorUserReportModalBody.find('.apply-tab').html(loadingSpinner('50px'));
                }

                //set header data
                function setHeaderData(data) {
                    //set avatar src
                    showOperatorUserReportModalHeader.find(".avatar").attr('src', data.avatar_url);
                    //set operator name
                    showOperatorUserReportModalHeader.find(".full_name").html(data.full_name);
                    showOperatorUserReportModalHeader.find(".userApplyListCount").html(data.apply_operator.length);
                    //userApplyListChanges(null, 788)

                }
            });

            function generateOperatorSkillReportModalContent(operator_id) {
                parent.find('.loading').html(loadingHtml())
                showOperatorUserReportModalBody.addClass('d-none');
                ajaxSender(('/operator-skill-report/info?operator_id=' + operator_id), 'get', 'get', '', function (res) {
                    showOperatorUserReportModalBody.removeClass('d-none');
                    parent.find('.loading').html('')
                    let data = res.data;
                    showOperatorUserReportModalBodyDataTables_scrollHead.find('thead').html(generateTableHead(data.labels ?? []))
                    showOperatorUserReportModalBodyTable.find('tbody').html(generateTableBody(data.applies ?? [], data.labels ?? []))


                });

                function generateTableHead(labels) {
                    if (labels.length == 0)
                        return '';
                    let row = '<tr>';
                    row += `<td style="width: 200px;" class="p-0" title="{{ __("Client") }}">
                <span>
                {{ __("Client") }}</span>
                </td>`;
                    labels.map((item) => (item.position != 0 ? row += generateTrHead(item) : row += ''));
                    row += '</tr>';
                    return row;

                    function generateTrHead(item) {
                        return `<td style="" class="col p-0">${MakeLabel(item)}</td>`;
                    }
                }

                function generateTableBody(applies, labels) {
                    if (labels.length == 0)
                        return emptyList();
                    let row = '';
                    applies.map((apply, key) => row += generateTr(apply, labels, key));
                    return row;

                    function generateTr(apply, labels, key) {
                        let row = `<tr class="js-box-content-table-row" data-search="${apply?.user?.full_name}">
                                <td class="px-0" style="width: 200px; max-width: 200px;" title="${apply?.user?.full_name}"><span>${(key + 1) + '- ' + apply?.user?.full_name}</span></td>
                                ${generateApplyLabel(apply, labels)}

                            </tr>`;

                        return row;

                        function generateApplyLabel(apply, labels) {
                            let row = '';
                            // console.log('apply',apply)
                            // console.log('labels',labels)
                            let current_step_date = '';
                            $.each(labels, function (kLabel, vLabel) {
                                if (vLabel.position != 0) {
                                    let date = '';
                                    let is_current_step = false;
                                    let new_date = null;
                                    let between_two_date = '';
                                    let today = new Date();
                                    let formattedDate = today.toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: '2-digit',
                                        day: '2-digit'
                                    }).replace(/\//g, '-');

                                    if (vLabel.id == apply.label_id) {
                                        is_current_step = true;
                                    }
                                    $.each(apply.apply_label_changes ?? [], function (kApply, vApply) {
                                        if (vLabel.id == vApply.label_id) {
                                            date = vApply.show_created_at_jalali;
                                            //console.log('vApply.created_at', vApply.created_at)
                                            current_step_date = new Date(vApply.created_at);
                                            // console.log(current_step_date)
                                        }
                                    });
                                    $.each(apply.apply_label_changes ?? [], function (kApply, vApply) {
                                        if (current_step_date != '' && (parseInt(vLabel.id) + 1 == vApply.label_id)) {
                                            new_date = new Date(vApply.created_at);
                                            between_two_date = calculateDaysBetween(new_date,current_step_date) + ' {{ __("Day/s") }}';
                                            // console.log('pre_date',current_step_date)
                                            // console.log('new_date',new_date)
                                            // console.log('between_two_date',between_two_date)
                                        } else {
                                            between_two_date = '';
                                        }
                                    });

                                    if(is_current_step == true && current_step_date != ''){
                                        between_two_date = calculateDaysBetween(today,current_step_date) + ' {{ __("Day/s") }}';
                                    }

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
                                    row += `<td  style="" class="col p-0 ${is_current_step ? 'bg-light ' : ''}">
                                        <p class="text-center d-block m-0 py-1 px-1">${date ?? ''}</p>
                                        ${between_two_date != '' ? '<p class="text-center d-block m-0 py-1 px-1">'+between_two_date+'</p>' : ''}
                                        </td>`;
                                }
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
                return `<span class="font-14 fw-normal badge" style="background: ${bgColor};color: ${textColor} ;    width: 100%; padding: 10px 0;">{{ __("Step") }} ${label.position}</span>`;
            }


        </script>
@endpush
