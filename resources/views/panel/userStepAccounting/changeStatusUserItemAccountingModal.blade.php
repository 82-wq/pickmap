<div class="modal fade" id="changeStatusUserItemAccountingModal" role="dialog" aria-labelledby="changeStatusUserItemAccountingModal"
     aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="user-item-accounting-info-modal-body">
                <form action="#"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="changeStatusUserItemAccountingModal"
                      data-table-reload="true"
                      data-flash="true"
                      data-method="PATCH"
                      data-log="false"
                      method="POST" >
                    <input type="hidden" name="user_id"  value="{{ request()->get('visa_id') }}">
                    <input type="hidden" name="visa_id"  value="{{ request()->get('visa_id') }}">
                    <input type="hidden" name="apply_id" value="{{ request()->get('apply_id') }}">
                    <input type="hidden" name="item_id"  value=""  id="item_id">
                    @csrf
                    @method("PATCH")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <p class="fw-bold">
                                    {{ __("User Name") }}:
                                    <span id="username"></span>
                                </p>
                                <p class="fw-bold">
                                    {{ __("Step item") }}:
                                    <span id="step_item"></span>
                                </p>
                                <p class="fw-bold">
                                    {{ __("Value") }}:
                                    <span id="value" dir="ltr"></span>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="col-sm-12 m-auto">
                            @component('components.form.select',[
                               'items' => \App\Constants\UserItemConstant::STATUSES,
                               'name' => 'status',
                               'id' => 'statusChangeStatusUserItemAccountingModal',
                               'label' => 'Status'
                           ])@endcomponent
                        </div>
                        <div class="col-md-12 mt-2">
                            @component('components.form.textarea',[
                                'name' => 'note',
                                'label' => 'Note',
                                'id' => 'note',
                                'attributes' => 'rows=8'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">
                                {{ __("Save and update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        $('#changeStatusUserItemAccountingModal').on('show.bs.modal', function (event) {
            const parent = $('#user-item-accounting-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('accounting.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('accounting.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#step_item").html(data.name);
                $(parent).find("#username").html(data.user.full_name);
                $(parent).find("#step_item").html(data.item.name);
                $(parent).find("#value").html(data.show_value);
                $(parent).find("#item_id").val(data.id);
                $(parent).find("#note").val(data.note);
                $(parent).find('#statusChangeStatusUserItemAccountingModal').val(data.status);
                $(parent).find('#statusChangeStatusUserItemAccountingModal').trigger('change');
            });
        });
    </script>
@endpush