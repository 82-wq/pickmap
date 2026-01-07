<div class="modal fade" id="createItemModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="create-item-info-modal-body">
                <form action="{{ route('items.store') }}"
                      method="POST"
                      class="formAjax2"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createExecutiveModal"
                      data-method="POST"
                      data-table-reload="true">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="0">
                        <input name="itemable_type" type="hidden" value="App\Models\Visa">
                        <input name="itemable_id" type="hidden" value="{{ request()->get('visa_id') }}">
                        <input name="for" type="hidden" value="ExecutiveSteps">
                        <div class="col-sm-8">
                            <x-item-parent-list visaId="{{ request()->get('visa_id') }}" for="{{ request()->get('for') }}" required/>
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                'name' => 'type',
                                'items' => \App\Constants\ItemConstant::TYPES,
                                'label' => 'Type',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Item Name',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'English name',
                                'required' => 'required',
                                 'attributes' => 'dir=ltr',
                                'class' => 'text-left'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'attributes' => 'rows=6 '
                            ])@endcomponent
                        </div>
                        <hr>
                        <div class="col-sm-12 mb-2">
                            <div class="checkbox checkbox-primary">
                                <input id="checkboxmoreinfo" type="checkbox" name="more_info">
                                <label for="checkboxmoreinfo">
                                    {{ __("Do you want to get more information from the person?") }}
                                    <span class="mx-2">{{ __("Questions") }} ({{__("max questions")}} = 15)</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12" id="MoreInfo">
                            <div class="form-group multiple-form-group" data-max="15">
                                <div class="form-group input-group">
                                    <input type="text" name="child[0][name]" class="form-control w-20 name0"
                                           placeholder="{{ __("Question title") }}">
                                    <input type="text" name="child[0][en_name]" class="form-control w-20 name0"
                                           placeholder="{{ __("Question english title") }}">
                                    <input type="text" name="child[0][description]"
                                           class="form-control w-auto description0"
                                           placeholder="{{__("Enter question description")}}...">
                                    <span class="input-group-btn">
											<button type="button" class="btn btn-info btn-add">+</button>
										</span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-sm-12">
                            <button class="btn btn-success waves-effect width-md waves-light" type="submit">
                                {{ __("Save And Update") }}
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

        $('#createItemModal').on('show.bs.modal', function (event) {
            const parent = $("#create-item-info-modal-body");
            $('#MoreInfo').hide();
        });


        $('#checkboxmoreinfo').change(function () {
            if ($(this).is(":checked")) {
                $('#MoreInfo').show();
            } else {
                $('#MoreInfo').hide();
            }
        });


        (function ($) {
            $(function () {
                var i = 1;
                var addFormGroup = function (event) {
                    b = i++;
                    event.preventDefault();

                    var $formGroup = $(this).closest('.form-group');
                    var $multipleFormGroup = $formGroup.closest('.multiple-form-group');
                    var $formGroupClone = $formGroup.clone();

                    $(this).toggleClass('btn-primary btn-add btn-danger btn-remove').html('–');

                    $formGroupClone.find('input.name0').val('').attr('name', 'child[' + (b) + '][name]');
                    $formGroupClone.find('input.en_name0').val('').attr('name', 'child[' + (b) + '][en_name]');
                    $formGroupClone.find('input.description0').val('').attr('name', 'child[' + (b) + '][description]');
                    $formGroupClone.insertAfter($formGroup);

                    var $lastFormGroupLast = $multipleFormGroup.find('.form-group:last');
                    if ($multipleFormGroup.data('max') <= countFormGroup($multipleFormGroup)) {
                        $lastFormGroupLast.find('.btn-add').attr('disabled', true);
                    }
                };

                var removeFormGroup = function (event) {
                    event.preventDefault();

                    var $formGroup = $(this).closest('.form-group');
                    var $multipleFormGroup = $formGroup.closest('.multiple-form-group');

                    var $lastFormGroupLast = $multipleFormGroup.find('.form-group:last');
                    if ($multipleFormGroup.data('max') >= countFormGroup($multipleFormGroup)) {
                        $lastFormGroupLast.find('.btn-add').attr('disabled', false);
                    }

                    $formGroup.remove();
                };

                var countFormGroup = function ($form) {
                    return $form.find('.form-group').length;
                };

                $(document).on('click', '.btn-add', addFormGroup);
                $(document).on('click', '.btn-remove', removeFormGroup);

            });
        })(jQuery);
    </script>
@endpush
