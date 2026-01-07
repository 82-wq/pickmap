<div class="modal fade" id="applyOperatorChangeModal">
    <div class="modal-dialog modal-md"
         role="document">
        <div class="modal-content"
             id="applyOperatorChangeModal-parent">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span>
{{--                        {{ __("Apply operator") }}--}}
                    </span>
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row">
                    <div class="col-12">
                        <div class="card-body modalform">
                            @csrf
                            @method("PATCH")
                            <div class="row">
                                <div class="col-sm-12">
                                    <x-user-list-by-role-select
                                        name="operator_id"
                                        id="applyOperatorChangeModal_operator_id"
                                        title="Choose operator"
                                        selected="{{ old('operator_id',isset($apply) ? $apply->operator_id : '') }}"
                                        :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                </div>
                                <div class="col-sm-12">
                                    <button class="btn btn-success waves-effect width-md waves-light"
                                            type="button"
                                            onclick="saveApplyOperator(this);">
                                        {{ __("Save And Update") }}
                                    </button>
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
        const applyOperatorChangeModalParent = $('#applyOperatorChangeModal-parent');
        $('#applyOperatorChangeModal').on('show.bs.modal', function (event) {

        });

        function saveApplyOperator(object) {
            let form = $(object).closest('.modalform')[0];
            let data = new FormData;
            data.append("_token", "{{ csrf_token() }}");
            data.append("_method", 'PATCH');
            data.append("type", 'changeOperator');
            data.append("apply_id", '{{ request()->get('apply_id') }}');
            data.append("id", '{{ request()->get('apply_id') }}');
            {{--data.append("user_id", '{{ request()->get('user_id') }}');--}}
            {{--data.append("visa_id", '{{ request()->get('visa_id') }}');--}}
            data.append("operator_id", $(form).find('select[name="operator_id"]').val());

            $.ajax({
                url: '{{ route('applies.update',['apply'=>$apply->id]) }}',
                type: 'post',
                _method: 'PATCH',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getOperatorData()
                    $("#applyOperatorChangeModal").modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function getOperatorData(){
            const url = new URL(window.location.href)+'&json=1';
            ajaxSender(url,'get','get','',function (res){
                $("#sidebar_apply_operator_name").html(res.apply.operator.full_name);
                runAnimation('sidebar_apply_operator_name', 'animate__zoomIn')
            });
        }
    </script>
@endpush
