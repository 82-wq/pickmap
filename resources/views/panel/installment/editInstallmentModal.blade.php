<div class="modal fade" id="editInstallmentModal" role="dialog" aria-labelledby="editInstallmentModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Edit Installment") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="installment-edit-info-modal-body">
                <form action="#"
                      class="formAjax"
                      method="POST"
                      data-close-modal-after="true"
                      data-modal-id="editInstallmentModal"
                      data-reload-function="true"
                      data-function-name="fetchInstallments"
                      data-flash="true"
                      data-method="PATCH">
                    <input name="id" type="hidden" id="id" value="">
                    <input name="type" type="hidden" id="type" value="updateAll">
                    <input name="apply_id" id="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" id="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" id="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6">
                            <x-visa-list id="visaIdEditInstallmentModal" selected="{{ request()->get('visa_id') }}" filter="{{ FALSE }}" disabled/>
                        </div>
                        <div class="col-md-6">
                            <x-category-list filter="{{ False }}" table="installments" id="categoryIdInstallmentEdit" disabled/>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group my-group">
                                    <label for="price" class="w-100">
                                        {{ __("Price") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control"
                                           onkeypress="return onlyNumberKey(event)"
                                           id="price"
                                           name="price">
                                    <label>
                                        <select name="unit" class="form-control" style="max-width: 65px;border-radius: 5px 0 0 5px;">
                                            @foreach(\App\Constants\InstallmentConstant::Units as $unit)
                                                <option value="{{ $unit }}">{{ __($unit) }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'gst_percentage',
                                'autocomplete' => 'off',
                                'type' => 'number',
                                'class'=> 'inputNumberEn',
                                'label' => 'GST',
                                'value' =>'10',
                                'required' => 'required',
                                'attributes' => 'min="0" max="100" ',
                                'inputGroup' => true,
                                'inputAppend' => true,
                                'inputAppendText' => '%'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'sure_charge',
                                'autocomplete' => 'off',
                                'type' => 'text',
                                'placeholder' => '0.0',
                                'class'=> 'inputNumberEn',
                                'label' => 'SureCharge',
                                'value' =>'0',
                                'required' => 'required',
                                'inputGroup' => true,
                                'inputAppend' => true,
                                'inputAppendText' => '%'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="w-100" for="sort">
                                    {{ __('Sort') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="">
                                    <input type="number" class="form-control" onkeypress="return onlyNumberKey(event)" name="sort" id="sort" min="0" max="100" value="0" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <x-installment-labels-select
                                name="payment_step"
                                label="Payment Step(english)"
                            />
                        </div>
                        <div class="col-md-6">
                            <x-installment-labels-select
                                name="invoice_step"
                                label="Invoice Step(english)"
                            />
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#editInstallmentModal').on('show.bs.modal', function (event) {
            $(".installment_label").select2({
                tags: true,
                dropdownParent: $('#editInstallmentModal')
            });
            const parent = $('#installment-edit-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            let url = `{{ url('/') }}/installments/${id}`
            ajaxSender(url, 'get', 'get', '', function (response) {
                const data = response.data;
                $(parent).find("form").attr('action', `{{ url('/') }}/installments/${data.id}`);

                $(parent).find("#id").val(data.id);
                $(parent).find("#apply_id").val(data.apply_id);
                $(parent).find("#user_id").val(data.user_id);
                $(parent).find("#visa_id").val(data.visa_id);
                $(parent).find("select[name='payment_step']").val(data.payment_step).change();
                $(parent).find("select[name='invoice_step']").val(data.invoice_step).change();
                $(parent).find("#price").val(data.price);
                $(parent).find("#unit").val(data.unit).change();
                $(parent).find("#gst_percentage").val(data.gst_percentage);
                $(parent).find("#sure_charge").val(data.sure_charge);
                $(parent).find("#sort").val(data.sort);
                $(parent).find("#categoryIdInstallmentEdit").val(data.category_id).change();
                $(parent).find('#visaIdEditInstallmentModal').val(data.visa_id).change();

            });
        });
    </script>
@endpush
