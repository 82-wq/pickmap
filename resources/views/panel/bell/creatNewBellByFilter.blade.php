<div class="modal fade" id="creatNewBellByFilter" role="dialog" aria-labelledby="creatNewBellByFilter"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="bell-create-by-filter-modal-body">
                <form action="{{ route('bells.store') }}"
                      id="bell-create-by-filter-form"
                      method="POST">
                    <input name="is_read" type="hidden" value="0">

                    @csrf
                    @method('POST')
                    <div class="row">

                        <div class="col-sm-12">
                            @component('components.form.select',[
                                'name' => 'filter',
                                'id' => 'filterCreatNewBellByFilter',
                                'label' => 'Send notification to',
                                'items' => ['allUsers'=>'all users','someUsers'=>'some users','byVisa'=>'by visa'],
                                'itemsKeyValue' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12 d-none" id="visaBoxBellModal">
                            <div class="row">
                                <div class="col-md-6">
                                    <x-visa-list filter="{{ FALSE }}"/>
                                </div>
{{--                                <div class="col-md-6">--}}
{{--                                    @component('components.form.select',[--}}
{{--                                       'name' => 'contract_type',--}}
{{--                                       'id' => 'contractTypeCreatNewBellByFilter',--}}
{{--                                       'label' => 'Contract type',--}}
{{--                                       'items' => ['Both','Dollar','Rial'],--}}
{{--                                   ])@endcomponent--}}
{{--                                </div>--}}
                                <div class="col-md-6">
                                    @component('components.form.select',[
                                        'name' => 'contract_package_id',
                                        'id' => 'contract_package_id_filter',
                                        'label' => 'Contract package',
                                        'class' => ' urlAddParameter '
                                        ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    <x-country-select class="urlAddParameterFilterApply" selected="14" data-filter="true"/>
                                </div>
                                <div class="col-md-6">
                                    <x-state-select class="urlAddParameterFilterApply" countryId="14" data-filter="true"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 d-none" id="userBoxBellModal">
                            <x-user-list filter="{{ FALSE }}" multiple="{{ TRUE }}"/>
                        </div>
                        <hr>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                       'name' => 'title',
                                       'label' => 'Notification title',
                                       'required' => 'required',
                                   ])@endcomponent
                            @component('components.form.textarea',[
                                'name' => 'text',
                                'class' => 'text-editor',
                                'label' => 'Message Content',
                                'attributes' => 'style=height:300px '
                            ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" type="submit">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        const parent = $("#bell-create-by-filter-modal-body");

        $(parent).find('select#filterCreatNewBellByFilter').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            const value = selectedItem.val();
            // $(parent).find('#max_amount').val(selectedItem.data('max-amount'));
            $(parent).find('#user_id').val(null).trigger('change');
            if (value === 'allUsers') {
                $(parent).find('#visaBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal select,#visaBoxBellModal select').attr('disabled', 'disabled');
            } else if (value === 'someUsers') {
                $(parent).find('#visaBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal').removeClass('d-none');

                $(parent).find('#visaBoxBellModal select').attr('disabled', 'disabled');
                $(parent).find('#userBoxBellModal select').removeAttr('disabled');
            } else if (value === 'byVisa') {
                $(parent).find('#visaBoxBellModal').removeClass('d-none');
                $(parent).find('#userBoxBellModal').addClass('d-none');

                $(parent).find('#userBoxBellModal select').attr('disabled', 'disabled');
                $(parent).find('#visaBoxBellModal select').removeAttr('disabled');
            }
        });

        $(".visa_id").change(function (e) {
            let visa_id = $(this).val();

            let url2 = '/api/panel/v1/contract-packages?visa_id=' + visa_id;
            ajaxSender(url2, 'get', 'get', '', function (res) {

                // Empty select
                // $(ApplyIndexParent).find('select#contract_package_id_filter').empty().trigger("change");

                let rows = '<option value="">{{ __("Please Choose") }}</option>'
                $.each(res.data, function (key, value) {
                    rows += `<option value="${value.id}">${value.fa_name}</option>`
                })

                // Append select
                $('select#contract_package_id_filter').html(rows).select2();
            });
        })

    </script>
@endpush
