<div class="modal fade" id="fileNoteCategoryModal" role="dialog" aria-labelledby="fileNoteCategoryModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("File note category") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="filenote-category-info-modal-body">
                <div class="row">
                    <div class="col-md-3">
                        <h5>{{ __("Create new") }}</h5>
                        <form action="{{ route('reservations.store')  }}"
                              class="formAjax"
                              data-close-modal-after="false"
                              data-modal-id="fileNoteCategoryModal"
                              data-table-reload="true"
                              data-table-id="tableFileNoteCategory"
                              data-flash="true"
                              data-method="POST"
                              data-log="false"
                              method="POST">
                            <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                            <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                            <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                            <input name="type" type="hidden" value="FileNote">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="col-sm-12">
                                    @component('components.form.input',[
                                        'name'=>'name',
                                        'id'=>'nameServiceCategoryModal',
                                        'class' => 'js-filter-input-form  ',
                                           'label' => 'Service Name',
                                        'autocomplete' => 'off',
                                        'dropdown' => true,
                                        'required' => 'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-12">
                                    @component('components.form.input',[
                                        'name' => 'max_amount',
                                        'label' => 'Service Duration',
                                        'required' => 'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-12">
                                    @component('components.form.select',[
                                        'items' => ['Minutes','Hour','Session'],
                                        'name' => 'unit',
                                        'label' => 'Unit',
                                        'required' => 'required',
                                        'selected' => old('unit')
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-12">
                                    <br>
                                    <button type="submit"
                                            class="btn btn-success waves-effect waves-light btn-block">
                                        {{ __("Save And Update") }}
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="col-md-9 border-start border-secondary">
                        <h5>{{ __("List of items") }}</h5>
                        @php
                            $columns = [
                                ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
                                ["name"=>"Service", "data"=> 'service_id', "className"=> "text-center"],
                                ["name"=>"Max Amount", "data"=> 'max_amount', "className"=> "text-center"],
                                ["name"=>"Use Amount", "data"=> 'use_amount', "className"=> "text-center", "bSortable"=> false],
                                ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
                            ];
                        @endphp
                        @include('components.html.datatable',[
                            'table'=>'tableFileNoteCategory',
                            'id'=>'tableFileNoteCategory',
                            'columns'=>$columns,
                            'route' => MakeUrl('reservations.index'),
                            'parameter' => ['type'=>'FileNote']
                            ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        $('#fileNoteCategoryModal').on('shown.bs.modal', function (event) {
            var parent = $("#filenote-category-info-modal-body");
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('filenotes.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            // ajaxSender(fullUrl, 'get', 'get', '', function (data) {
            //     console.log(data);
            // });

            let array = [
                {
                    en_name: "Lawyer advice-888",
                },
                {
                    en_name: "Agent advice-888",
                },
                {
                    en_name: "Agent advice-Skill",
                    time: 120,
                    unit: 'Minutes',
                },
                {
                    en_name: "Admin advice-888",
                },
                {
                    en_name: "Admin advice-Skill",
                    time: 3000,
                    unit: 'Minutes',
                },
                {
                    en_name: "CRM information",
                    time: 60,
                    unit: 'Minutes',
                }
            ];

            parent.find("#nameServiceCategoryModal-dropdown-menu").html(generateDropdownNameItem(array));

            function generateDropdownNameItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += '<a class="d-block text-decoration-none p-2 border-bottom js-box-content-item" data-en="' + value.en_name + '" data-search="' + value.en_name + '" >';
                        row += '<div class="d-flex justify-content-between align-items-center">';
                        row += '<span>' + value.en_name + '</span>';
                        row += '<button data-time="'+(value.time??'')+'" data-unit="'+(value.unit??'')+'" type="button" onclick="setItemToNameFileNoteCategoryModal(this);" class="btn btn-primary btn-sm waves-effect" data-set-value="nameServiceCategoryModal"><i class="fe-plus"></i></button>';
                        row += '</div>';
                        row += '</a>';
                    });
                }
                return row;
            }
        });

        function setItemToNameFileNoteCategoryModal(object){
            let parent = $("#filenote-category-info-modal-body");
            let value = $(object).closest('a.js-box-content-item').attr('data-en');
            let tagId = $(object).attr('data-set-value');
            let unit = $(object).attr('data-unit');
            let time = $(object).attr('data-time');
            $(tagId).val(value);

            parent.find('#max_amount').val(time??0);
            parent.find('#unit').val(unit??'Minutes').change();
        }
    </script>
@endpush
