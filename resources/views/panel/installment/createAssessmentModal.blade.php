<div class="modal fade" id="createAssessmentModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>
                    {{ __("Create New Installment") }}
                </span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('installments.store')  }}"
                      class="formAjax"
                      data-modal-id="createAssessmentModal"
                      data-close-modal-after="true"
                      data-reload-function="true"
                      data-function-name="fetchInstallments"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="gst_percentage" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            <x-category-installment-list
                                    filter="{{ False }}"
                                    table="installments"
                                    type="assessment"
                                    id="categoryIdAssessmentCreate"/>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group my-group">
                                    <label for="price" class="w-100">{{ __("Price") }}<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"
                                           onkeypress="return onlyNumberKey(event)"
                                           id="price"
                                           name="price">
                                    <label>
                                        <select name="unit" class="form-control" style="max-width: 65px;border-radius: 5px 0 0 5px;" disabled>
                                            <option value="Dollar" selected>{{ __("Dollar") }}</option>
                                            <option value="Rial">{{ __("Rial") }}</option>
                                        </select>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="w-100" for="gst_percentage">
                                    {{ __('GST') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group my-group">
                                    <input type="number" class="form-control" onkeypress="return onlyNumberKey(event)" name="gst_percentage" id="gst_percentage" value="0" autocomplete="off">
                                    <div class="input-group-text" style="max-width: 46px;">%</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="w-100" for="gst_percentage">
                                    {{ __('SureCharge') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group my-group">
                                    <input type="text"
                                           class="form-control"
                                           onkeypress="return onlyNumberKey(event)"
                                           name="sure_charge"
                                           id="sure_charge"
                                           value="0.0" >
                                    <div class="input-group-text" style="max-width: 46px;">%</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 ">
                            <x-installment-labels-select
                                name="payment_step"
                                label="Payment Step(english)"
                            />
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-block">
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
        $('#createAssessmentModal').on('show.bs.modal', function (event) {
            $(".installment_label").select2({
                tags: true,
                dropdownParent: $('#createAssessmentModal')
            });
        });
    </script>
@endpush
