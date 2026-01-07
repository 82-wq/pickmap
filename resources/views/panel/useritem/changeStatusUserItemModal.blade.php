<div class="modal fade" id="changeStatusUserItemModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="user-item-info-modal-body">
                <form action="{{ route('useritems.update',['useritem'=>1]) }}" data-method="PATCH" method="POST" data-log="false">
                    @csrf
                    @method("PATCH")
                    <input name="item_id" id="item_id" type="hidden" value="">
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
                            </div>
                        </div>
                        <hr>
                        <div class="col-sm-12 m-auto">
                            <label for="status"></label>
                            <select name="status" id="status" class="select2 form-control"></select>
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
        $('#changeStatusUserItemModal').on('show.bs.modal', function (event) {
            var parent = $('#user-item-info-modal-body');
            var id = $(event.relatedTarget).data('id');
            var parameter = 'id=' + id;
            ajaxSender("{{ route('useritems.info') }}", 'get', 'get', parameter, function (data) {
                console.log(data);
               $(parent).find("#username").html(data.user.full_name);
               $(parent).find("#step_item").html(data.item.name);
               $(parent).find("#item_id").val(data.id);
               $(parent).find("#note").val(data.note);

                var text = '';
                $.each({
                    "accept" : "accept",
                    "reject" : "reject",
                    "waiting" : "waiting"
                }, function (key, value) {
                    text += '<option value="' + key + '" ' + isSelected(key, data.status) + '>' + value + '</option>';
                });
                $(parent).find("select#status").html(text);
            });
        });
    </script>
@endpush