<div class="modal fade" id="changeStatusMediaModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="media-info-modal-body" style="padding: 0px 10px 10px;">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <iframe id="mediaIframe" src="" style="width: 100%;height: 730px;"></iframe>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5 id="document_name" class="d-block text-start bold"></h5>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <p class="mb-0">
                                                <span class="text-warning">{{ __("Warning") }}</span>  : {{ __("If this document contains important date, please enter the date manually in the below box.") }}
                                            </p>
                                    </div>
                                    <form action="{{ route('applylineups.store')  }}"
                                          class="formAjax" method="POST"
                                          data-log="false"
                                          data-flash="true"
                                          data-method="POST"
                                          id="ApplyLineupForm">
                                        <input name="apply_id" id="apply_id" type="hidden" value="">
                                        <input name="user_id" id="user_id" type="hidden" value="">
                                        <input name="visa_id" id="visa_id" type="hidden" value="">
                                        <input name="redirectBack" type="hidden" value="{{ url()->previous() }}?section=dateInformation">
                                        @csrf
                                        @method('POST')
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="lineup_id">
                                                        {{ __("Important date title") }}
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <select id="lineup_id" name="lineup_id" class="form-control"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <p id="lineup_show_date"></p>
                                            </div>
                                            <div class="col-md-12">
                                                @component('components.form.input',[
                                                    'name' => 'date',
                                                    'class' => 'datepicker',
                                                    'id' => 'datepicker',
                                                    'label' => 'Date',
                                                    'attributes' => 'data-date-format=dd/mm/yyyy ',
                                                    "autocomplete" => "off",
                                                     'value' => date('Y/m/d')
                                                ])@endcomponent
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col text-end">
                                                <button class="btn btn-success btn-block w-auto px-3" type="button" onclick="$('form#ApplyLineupForm').submit();">
                                                    {{ __("Add date") }}
                                                    <i class="fe-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <hr class="my-2">
                                <div class="col-md-12">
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
                                        <div class="form-group">
                                            @component('components.form.select',[
                                                 'items' => \App\Constants\MediaConstant::STATUSES,
                                                 'name' => 'status',
                                                 'id' => 'statusChangeStatusMediaModal',
                                                 'label' => 'Status (Send for application)',
                                                 'required' => 'required'
                                             ])@endcomponent
                                        </div>
                                        <div class="form-group">
                                            <label for="mediaNote">{{ __("Note") }}</label>
                                            <textarea class="form-control" name="note" id="mediaNote" rows="2"></textarea>
                                        </div>
                                        <div class="form-group">
                                            @component('components.form.select',[
                                                 'items' => \App\Constants\MediaConstant::STATUSES_SUBMIT,
                                                 'name' => 'status_submit',
                                                 'id' => 'statusSubmitChangeStatusMediaModal',
                                                 'label' => 'Submit status',
                                             ])@endcomponent
                                        </div>
                                        <div class="form-group">
                                            <label for="mediaNote">{{ __("Admin Note") }}</label>
                                            <textarea class="form-control" name="admin_note" id="mediaAdminNote" rows="4"></textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col text-end">
                                                <button class="btn btn-success btn-block w-auto px-3" type="submit">
                                                    {{ __("Save And Update") }}
                                                    <i class="fe-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        $('#changeStatusMediaModal').on('show.bs.modal', function (event) {
            var parent = $("#media-info-modal-body");
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('medias.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', "", function (response) {
                const data = response.data;
                const formUrl = "{{ route('medias.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form#formChangeStatusMediaModal").attr('action', fullFormUrl);
                $(parent).find('#document_name').html(data.document_name);
                $(parent).find('#media_id').val(data.id);
                $(parent).find('#mediaNote').val(data.note);
                $(parent).find('#mediaAdminNote').val(data.admin_note);
                $(parent).find('#datepicker').val(data.updated_at);
                $(parent).find('#user_id').val(data.user_id);
                $(parent).find('#visa_id').val(data.visa_id);
                $(parent).find('#apply_id').val(data.apply_id);
                $(parent).find('#statusChangeStatusMediaModal').val(data.status);
                $(parent).find('#statusChangeStatusMediaModal').trigger('change');
                $(parent).find('#statusSubmitChangeStatusMediaModal').val(data.status_submit);
                $(parent).find('#statusSubmitChangeStatusMediaModal').trigger('change');

                if (isEmpty(data.url)) {
                    $(parent).find("#mediaIframe").attr('src', 'https://www.getillustrations.com/packs/cubic-illustration-scene-builder-tool/scenes/_1x/loading%20_%20man,%20waiting,%20paper,%20document_md.png');
                } else {
                    $(parent).find("#mediaIframe").attr('src', data.url);
                }


            });
        });

        $('#lineup_id').select2({
            dir: "center",
            minimumInputLength: 0,
            tags: false,
            allowClear: false,
            templateResult: formatState,
            templateSelection: formatState,
            ajax: {
                delay: 500, // wait 250 milliseconds before triggering the request
                url: "{{ route('lineups.list') }}",
                data: function (params) {
                    var query = {
                        apply_id: $('#apply_id').val(),
                        mobile: params.term,
                    }
                    return query;
                },
                processResults: function (data) {
                    // console.log(data);
                    return {
                        results: data.data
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
                '<span class="'+ state.class +'" data-date="'+state.show_date+'">'+state.full_name+'</span>'

            );
            return $state;
        };

        $('#lineup_id').on('select2:select', function (e) {
            var data = e.params.data;
            var text = !isEmpty(data.show_date) ? "{{ __("Previously Registered Date") }} : "+data.show_date : '';
            $('#lineup_show_date').html(text);
            $('#datepicker').val('');
        });

        // '<span class="'+ state.class +'">' + state.full_name + '</span>'


        function addApplyLineup() {
            $("#ApplyLineupForm").submit();
        }
    </script>
@endpush
