<div class="modal fade" id="createEOIModal" role="dialog" aria-labelledby="createEOLModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Create New") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="createEOIModalBody">
                <form action="{{ route('eoi.store')  }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createEOLModal"
                      data-flash="true"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-12" id="modalAlert"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">

                            <label for="pure_score" title="" class="mb-1 ">
                                {{ __('Updated At') }}
                                <i class="text-danger">*</i>
                                <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                <span class="text-danger font-11 "></span>

                                <i class="text-success select-file-log"></i>
                            </label>


                            <input type="date" name="eoi_update_date"
                                   autocomplete="off" id="eoi_update_date"
                                   class="form-control"
                                   value="{{ now()->format('Y-m-d') }}"
                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                   placeholder=""
                                   required="required" />
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                               'name' => 'description',
                               'label' => 'Description',
                               'attributes' => 'style=height:300px ',
                               'class' => 'text-editor '
                           ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let parentEOI = $('#createEOIModalBody');

        $(parentEOI).find('select.reservation_id').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            $(parentEOI).find('#max_amount').val(selectedItem.data('max-amount'));
            $(parentEOI).find('#unit').val(selectedItem.data('unit'));
            $(parentEOI).find('.unit').html(selectedItem.data('unit-fa'));
            checkMakeFileNote();
        });

        $(parentEOI).find("#amount").on("change paste keyup", function () {
            checkMakeFileNote($(this).val());
        });

        function checkMakeFileNote(amount = 0) {
            var max_amount = $(parentEOI).find("select.reservation_id").find('option:selected').data('max-amount');
            if (amount > 0 && max_amount > 0 && amount > max_amount) {
                $(parentEOI).find("#subject").prop('disabled', true);
                $(parentEOI).find("#date_used").prop('disabled', true);
                $(parentEOI).find("#description").prop('disabled', true);
                $(parentEOI).find("#modalAlert").html('<span class="alert alert-danger d-block">{{ __("The value entered is greater than the remainder") }}</span>');
            } else if (max_amount === 0) {
                $(parentEOI).find("#subject").prop('disabled', true);
                $(parentEOI).find("#date_used").prop('disabled', true);
                $(parentEOI).find("#description").prop('disabled', true);
                $(parentEOI).find("#amount").prop('disabled', true);
                $(parentEOI).find('#modalAlert').html('<span class="alert alert-danger d-block">{{ __("This period of use has expired") }}</span>');
            } else {
                $(parentEOI).find("#subject").prop('disabled', false);
                $(parentEOI).find("#date_used").prop('disabled', false);
                $(parentEOI).find("#description").prop('disabled', false);
                $(parentEOI).find("#amount").prop('disabled', false);
                $(parentEOI).find('#modalAlert').html('');
            }
        }
    </script>
@endpush
