{{--<div class="modal fade" id="editAddressModal" role="dialog" aria-modal="true">--}}
{{--    <div class="modal-dialog modal-md modal-dialog-centered">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header bg-light">--}}
{{--                <span>{{ __("Edit address") }}</span>--}}
{{--                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body" id="editAddressModal-body">--}}
{{--                <form action="#"--}}
{{--                      data-method="PATCH"--}}
{{--                      method="POST"--}}
{{--                      class="formAjax"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="editAddressModal"--}}
{{--                      data-table-reload="true"--}}
{{--                      data-table-id="{{ isset($tableId) ? $tableId : 'table' }}"--}}
{{--                      data-flash="true">--}}
{{--                    @csrf--}}
{{--                    @method("POST")--}}
{{--                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">--}}
{{--                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">--}}
{{--                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-sm-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'from_date',--}}
{{--                                'label' => 'From date',--}}
{{--                                'class' => 'datepicker',--}}
{{--                                'autocomplete' => 'off',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-sm-6 ">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'to_date',--}}
{{--                                'label' => 'To date',--}}
{{--                                'class' => 'datepicker',--}}
{{--                                'autocomplete' => 'off',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12 mt-2">--}}
{{--                            @component('components.form.textarea',[--}}
{{--                                'name' => 'address',--}}
{{--                                'label' => 'Address',--}}
{{--                                'required' => 'required',--}}
{{--                                'attributes' => 'rows=4'--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <hr>--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.select',[--}}
{{--                                'items' => \App\Constants\AddressConstant::Status,--}}
{{--                                'name' => 'status',--}}
{{--                                'id' => 'statusCreateAddressModal',--}}
{{--                                'selected' => 'accepted',--}}
{{--                                'label' => 'Status',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12 mt-2">--}}
{{--                            @component('components.form.textarea',[--}}
{{--                                'name' => 'note',--}}
{{--                                'label' => 'Note',--}}
{{--                                'attributes' => 'rows=4'--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <button type="submit" class="btn btn-success btn-block">--}}
{{--                                {{ __("Save and update") }}--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--@push('js')--}}
{{--    <script>--}}
{{--        $('#editAddressModal').on('shown.bs.modal', function (event) {--}}
{{--            let id = $(event).data('id');--}}
{{--            // $("#editAddressModal-body").find("form")[0].reset();--}}
{{--        });--}}
{{--    </script>--}}
{{--@endpush--}}