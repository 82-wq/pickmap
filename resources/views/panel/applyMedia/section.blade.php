@php use App\Constants\UserMediaConstant; @endphp
<div class="card">
    <div class="card-body">
        <div class="bg-light rounded-3 p-3 mb-4">
            <div class="row align-items-end" id="filterSection">
                <div class="col">
                    <label>{{__('Document type')}}</label>
                    <div id="document_apply"></div>
                </div>
                <div class="col">
                    <label>{{__('User')}}</label>
                    <div id="user_apply"></div>
                </div>
                <div class="col">
                    <label>{{__('Category')}}</label>
                    <div id="category_apply"></div>
                </div>
                <div class="col">
                    <label>{{__('Status')}}</label>
                    <div id="status_apply"></div>
                </div>
                <div class="col text-end">
                    @include('components.html.button',[
                           'title' => 'Attaching documents',
                           'icon' => 'fe-plus',
                           'btnClass' => 'btn-lg btn-primary',
                           'modal' => true,
                           'target' => 'createMediaModal'
                        ])
                </div>
            </div>
        </div>
        <table class="table dt-responsive table-hover nowrap w-100 table-centered table-nowrap table-striped dataTable no-footer dtr-inline collapsed" id="ApplyTable" >
            <thead class="dataTables_scrollHead">
            <tr>
                <th class="fw-normal">{{ __("Document type") }}</th>
                <th class="fw-normal">{{ __("User") }}</th>
                <th class="fw-normal">{{ __("Category") }}</th>
                <th class="fw-normal">{{ __("Need confirm by user") }}</th>
                <th class="fw-normal">{{ __("Status") }}</th>
                <th class="fw-normal">{{ __("Connection type") }}</th>
                <th class="invisible">{{ __("Action") }}</th>
            </tr>
            </thead>
            <tbody id="ApplyMedia" class="dataTables_scrollBody">
            </tbody>
        </table>
    </div>

</div>


@include('panel.applyMedia.createMediaModal')

<div class="modal fade" id="changeStatusMediaModal" tabindex="-1" role="dialog" aria-labelledby="changeStatusMediaModal"
     aria-hidden="true">
    <div id="modalChangeDoc" class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-xl" style="max-width: 1800px;">
        <div class="modal-content rounded-3" id="media-info-modal-body">

            <div class="modal-header shadow p-3">
                <h4 class="modal-title" id="document_full_name"><small class="user_full_name"></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>

            <div class="modal-body p-3">
                <div class="row">
                    <div id="changeStatus" class="col-12 col-md-5">
                        <h4 class="fw-normal">{{ __("Important date") }}</h4>
                        <h6 class="text-muted fw-normal mb-3">{{ __("If this document contains important date, please enter the date manually in the below box.") }}</h6>
                        <form action="{{ route('applylineups.store')  }}"
                              class="formAjax" method="POST"
                              data-log="false"
                              data-flash="true"
                              data-method="POST"
                              id="ApplyLineupForm">
                            <input name="apply_id" id="apply_id" type="hidden" value="">
                            <input name="user_id" id="user_id" type="hidden" value="">
                            <input name="description_id" id="description_id" type="hidden" value="">
                            <input name="redirectBack" type="hidden"
                                   value="{{ url()->previous() }}?section=dateInformation">
                            @csrf
                            @method('POST')
                            <div class="row gx-2">

                                <div class="col-6 mb-2">
                                    <select id="lineup_id" name="lineup_id" class="form-control"></select>
                                </div>
                                <div class="col-6">
                                    @component('components.form.input',[
                                        'name' => 'date',
                                        'class' => 'datepicker',
                                        'id' => 'datepicker',
                                        'attributes' => 'data-date-format=dd/mm/yyyy ',
                                        "autocomplete" => "off",
                                        'value' => date("Y/m/d")
                                    ])@endcomponent
                                </div>
                                <div class="col-12">
                                    <p class="mb-2">{{ __("Previously Registered Date") }}:
                                        <span class="fw-bold" id="lineup_show_date"></span></p>
                                </div>

                                <div class="col-12">
                                    @component('components.form.textarea',[
                                        'name' => 'description',
                                        'label' => 'Description',
                                        'class' => 'text-editor',
                                        'attributes'=>'rows=2'
                                    ])@endcomponent
                                </div>

                                <div class="col-12 mb-2 text-end">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div></div>
                                        <button type="button" class="btn btn-primary waves-effect waves-light ms-1"
                                                onclick="$('form#ApplyLineupForm').submit();">
                                            {{ __("Save And Update") }}
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>

                        <hr class="bg-light mt-2 mb-4">
                        <form action="#"
                              data-method="PATCH"
                              method="POST"
                              class="formAjax"
                              id="formChangeStatusMediaModal"
                              data-close-modal-after="true"
                              data-modal-id="changeStatusMediaModal"
                              data-table-reload="true"
                              data-flash="true">
                            <input name="media_id" id="media_id" type="hidden" value="">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-12">
                                    @component('components.form.select',[
                                             'items' => UserMediaConstant::STATUSES,
                                             'name' => 'status',
                                             'id' => 'statusChangeStatusMediaModal',
                                             'label' => 'Status',
                                             'required' => 'required'
                                         ])@endcomponent
                                </div>



                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="text-danger" for="reject_note"><i class="fe-info"></i>
                                            {{__('Reason for rejection')}}
                                        </label>
                                        <textarea class="form-control" name="reject_note" id="MediaRejectNote"
                                                  placeholder="{{__('Enter description')}}" rows="4"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-xl-6">
                                    <div class="mb-3">
                                        <label for="reject_note">{{__('Admin note')}}</label>
                                        <textarea class="form-control"  name="admin_note" id="MediaAdminNote"
                                                  placeholder="{{__('Enter description')}}" rows="8"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-xl-6">

                                    <div class="mb-3">
                                        @component('components.form.textarea',[
                                            'name' => 'user-note',
                                            'label' => 'Notes for the user',
                                            'class'=>'text-editor-modal',
                                            'attributes' => 'rows=2',
                                            'id' => 'user-note'
                                        ])@endcomponent
                                    </div>

                                </div>

                            </div>
                        </form>
                    </div>

                    <div id="ifram" class="col-12 col-md-7">
                        <div class="d-flex flex-column bg-light rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3" id="UploadBox">
                                <h5 class="text-muted fw-normal mb-0"></h5>
                                <label for="mediaFile"
                                       class="bg-white cursor-pointer shadow-hover rounded-3 px-3 py-2 mb-0">
                                    <span class="font-18"><i class="fe-download-cloud"></i></span>
                                    <span>{{ __("Upload new file") }}</span>
                                </label>
                                <input type="file" name="file" id="mediaFile" class="form-control d-none mb-0">
                            </div>
                            <embed id="mediaIframe" src="" width="100%" height="650px" type="application/pdf">

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-between shadow">
                <button class="btn btn-success btn-block w-auto px-3" type="button" id="ChangeStatusButton"
                        onclick="AjaxSenderMediaUploadAndUpdate();">
                    {{ __("Save And Update") }}
                </button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __("Close") }}</button>
            </div>

        </div>
    </div>
</div>


@push('js')
    <script>
        let parent = $("#media-info-modal-body");
        let applyTable;
        getApplyMedia(true);

        function getApplyMedia(makeDatatable) {
            showLoading(true)
            let url = "/api/panel/v1/apply/{{ $apply->id }}/media";
            ajaxSender(url, 'get', 'get', '', function (res) {
                $("#ApplyMedia").html(makeApplyMedias(res.data));
                if (makeDatatable) {
                    ApplyTableFilter();
                }
                delayToRun(function () {
                    $('#filterSection').find('.select2').select2()
                }, 500);
                showLoading(false);
            });

            function makeApplyMedias(apply_medias) {
                let result = '';
                if (apply_medias?.length > 0) {
                    $.each(apply_medias, function (key, value) {
                        result += makeApplyMedia(value);
                    })
                }
                return result;
            }


            function makeApplyMedia(data) {
                return `<tr id="apply-media-${data?.media_id}">
                            <td><span class="fw-bold">${data?.document_full_name}</span></td>
                            <td><span class="text-muted">${data?.user_full_name}</span></td>
                            <td><span class="text-muted">${data?.category_full_name}</span></td>
                            <td class="text-center"><span class="text-muted">${data?.need_confirm_by_user ? "<i class='mdi mdi-check text-success fs-3'></i>" : ""}</span></td>
                            <td><span class="badge badge-soft-${data?.status_color} font-14 fw-normal">${data?.status_full}</span></td>
                            <td><span class="text-muted">${(data?.apply_id > 0 ? '{{__('Connected to the file')}}' : '{{__("Connected to the user")}}')}</span></td>
                            <td> <div class="d-flex align-items-center justify-content-end gap-2"><a class="action-icon btn-delete text-danger" data-id="${data?.media_id}" href="javascript:void(0);" data-href="{{ url('/') }}/api/panel/v1/user/${data?.user_id}/user-medias/${data?.media_id}" title="delete" id="btn_row_${data?.media_id}" onclick="deleteRow(${data?.media_id})"><i class="ti-trash"></i></a><button type="button" data-bs-toggle="modal" data-bs-target="#changeStatusMediaModal" data-media-id="${data?.media_id}" data-user-id="${data?.user_id}" class="btn btn-sm btn-soft-primary waves-effect waves-light ms-1">{{ __("View and review") }}</button></div> </td>
                        </tr>`;
            }
        }

        function ApplyTableFilter() {
            $('#ApplyTable').DataTable({
                initComplete: function () {
                    this.api()
                        .columns([0])
                        .every(function () {
                            let column = this;
                            let select = $('<select class="form-control select2"><option value="">{{ __("All documents") }}</option></select>')
                                .appendTo('#document_apply')
                                .on('change', function () {
                                    var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                    column.search(val ? '^' + val + '$' : '', true, false).draw();
                                });
                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function (d, j) {
                                    let regex = /(<([^>]+)>)/ig
                                    let result = d.replace(regex, "");
                                    select.append('<option value="' + result + '">' + result + '</option>');
                                });
                        });
                    this.api()
                        .columns([1])
                        .every(function () {
                            var column = this;
                            var select = $('<select class="form-control select2"><option value="">{{ __("All users") }}</option></select>')
                                .appendTo('#user_apply')
                                .on('change', function () {
                                    let val = $.fn.dataTable.util.escapeRegex($(this).val());
                                    column.search(val ? '^' + val + '$' : '', true, false).draw();
                                });

                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function (d, j) {
                                    let regex = /(<([^>]+)>)/ig
                                    let result = d.replace(regex, "");
                                    select.append('<option value="' + result + '">' + result + '</option>');
                                });
                        });
                    this.api()
                        .columns([2])
                        .every(function () {
                            var column = this;
                            var select = $('<select class="form-control select2"><option value="">{{__('all users')}}</option></select>')
                                .appendTo('#category_apply')
                                .on('change', function () {
                                    var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                    column.search(val ? '^' + val + '$' : '', true, false).draw();
                                });

                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function (d, j) {
                                    var regex = /(<([^>]+)>)/ig
                                    var result = d.replace(regex, "");
                                    select.append('<option value="' + result + '">' + result + '</option>');
                                });
                        });
                    this.api()
                        .columns([3])
                        .every(function () {
                            var column = this;
                            var select = $('<select class="form-control select2"><option value="">{{__('All statuses')}}</option></select>')
                                .appendTo('#status_apply')
                                .on('change', function () {
                                    var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                    column.search(val ? '^' + val + '$' : '', true, false).draw();
                                });

                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function (d, j) {
                                    var regex = /(<([^>]+)>)/ig
                                    var result = d.replace(regex, "");
                                    select.append('<option value="' + result + '">' + result + '</option>');
                                });
                        });
                },
            });
        }

        function AjaxSenderMediaUploadAndUpdate() {
            var media_id = $("#media_id").val();
            var user_id = $('#user_id').val()
            let url = "/api/panel/v1/user/:userId/user-medias/:mediaId";
            const fullUrl = url.replace(':mediaId', media_id).replace(':userId', user_id);
            var formdata = new FormData();
            var files = $('#mediaFile')[0].files;
            if (files.length > 0) {
                formdata?.append('file', files[0]);
            }
            formdata?.append('_method', 'PATCH');
            formdata?.append('admin_note', $("#MediaAdminNote").val());
            formdata?.append('reject_note', $("#MediaRejectNote").val());
            formdata?.append('user_note', $("#user-note").val());
            if($("#statusChangeStatusMediaModal").val()){
                formdata?.append('status', $("#statusChangeStatusMediaModal").val());
            }

            $.ajax({
                url: fullUrl,
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash(response.message, 'success');
                    showMedia(media_id);
                    getApplyMedia(false);
                    $(".loaderParent").addClass('d-none');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                    $(".loaderParent").addClass('d-none');
                },
            });

        }

        function showMedia(media_id) {
            let fullUrl = "/api/panel/v1/apply/{{ $apply->id }}/media/"+media_id;

            ajaxSender(fullUrl, 'get', 'get', "", function (response) {
                const data = response?.data;
                if (data?.need_confirm_by_user) {
                    $('#statusChangeStatusMediaModal').attr('disabled', 'disabled');
                    $('#MediaRejectNote').attr('disabled', 'disabled');
                } else {
                    $('#statusChangeStatusMediaModal').removeAttr('disabled');
                    $('#MediaRejectNote').removeAttr('disabled');
                }
                if (isEmpty(data?.apply_id)) {
                    $("#changeStatus").addClass('d-none');
                    $("#UploadBox").addClass('d-none');
                    $("#ChangeStatusButton").addClass('d-none');
                    $("#ifram").removeClass('col-md-7');
                    $("#modalChangeDoc").removeClass('modal-xl');
                } else {
                    $("#changeStatus").removeClass('d-none');
                    $("#UploadBox").removeClass('d-none');
                    $("#ChangeStatusButton").removeClass('d-none');
                    $("#ifram").addClass('col-md-7');
                    $("#modalChangeDoc").addClass('modal-xl');
                }
                $(parent).find("form#formChangeStatusMediaModal").attr('action', fullUrl);
                $(parent).find('#apply_id').val(data?.apply_id);
                $(parent).find('#user_id').val(data?.user_id);
                $(parent).find('#media_id').val(data?.media_id);
                $(parent).find('#document_full_name').html(data?.document_full_name);
                $(parent).find('#user_full_name').html(data?.user_full_name);
                $(parent).find('#MediaRejectNote').val(data?.reject_note);
                $(parent).find('#MediaAdminNote').val(data?.admin_note);
                $(parent).find('#user_note').val(data?.user_note);



                $(parent).find('#statusChangeStatusMediaModal').val(data?.status);
                $(parent).find('#statusChangeStatusMediaModal').trigger('change');
                $(parent).find('input#mediaFile').val(null);
                if (isEmpty(data?.file_url)) {
                    $(parent).find("#mediaIframe").attr('src', '/assets/images/pdf-placeholder.jpg');
                } else {
                    $(parent).find("#mediaIframe").attr('src', data?.file_url);
                }
                reloadTinymce('.text-editor-modal')
            });
        }


        // $('#lineupBtn').on('click',function(){


        //     $('form#ApplyLineupForm').submit();

        // })

        $('#changeStatusMediaModal').on('shown.bs.modal', function (event) {

            var id = $(event.relatedTarget).data('media-id');
            let fullUrl = `{{ route('description.find') }}?id=${id}&type=App\\Models\\ApplyLineup&apply_id={{ request()->get('apply_id') }}`;
            ajaxSender(fullUrl, 'get', 'get', "", function (response) {
                console.log(response);
            });


            showMedia(id);
        });


        $('#lineup_id').select2({
            dir: "center",
            minimumInputLength: 0,
            placeholder: '{{__('Choose one of the items')}}',
            tags: false,
            allowClear: false,
            templateResult: formatState,
            templateSelection: formatState,
            ajax: {
                delay: 500, // wait 250 milliseconds before triggering the request
                url: "{{ route('lineups.list') }}",
                data: function (params) {
                    var query = {
                        apply_id: {{ request()->get('apply_id') }},
                        mobile: params.term,
                    }
                    return query;
                },
                processResults: function (data) {
                    // console.log(data);
                    return {
                        results: data?.data
                    };
                },
                cache: true
            }
        });


        function formatState(state) {

            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span class="' + state.class + '" data-date="' + state.show_date + '">' + state.full_name + '</span>'
            );
            return $state;
        }

        $('#lineup_id').on('select2:select', function (e) {
            var data = e.params.data;
            var text = !isEmpty(data?.show_date) ? data?.show_date : '';
            $('#lineup_show_date').html(text);
            $('#datepicker').val('');
        });

    </script>
@endpush
