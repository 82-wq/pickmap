<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="d-flex justify-content-end align-items-center  mb-2">
            <a href="{{ MakeFilterDeleteUrl('lineupreport','applyLineup') }}"
               class="btn btn-outline-danger">
                {{ __("Del filter") }}
            </a>
        </div>
        <div class="row">
            <div class="col-md-3">
                <x-user-list class="urlAddParameter" filter="true"/>
            </div>
            <div class="col-md-3">
                <x-user-list-by-role-select
                    name="operator_id"
                    id="lineupreport_filter_operator_id2"
                    title="Choose operator"
                    class="urlAddParameter"
                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>
            <div class="col-sm-3">
                <x-visa-list filter="true" class="urlAddParameter"
                             :selected="isset($lineup) ? $lineup->visas->pluck('id')->toArray() : []"/>
            </div>
            <div class="col-md-3">
                @component('components.form.select',[
                    'name' => 'contract_package_id',
                    'id' => 'contract_package_id_filter',
                    'label' => 'Contract package',
                    'class' => ' urlAddParameter '
                    ])@endcomponent
            </div>
            <div class="col-md-3">
                <x-category-list table="lineups" class="urlAddParameter" filter="true"/>
            </div>
            <div class="col-sm-3">
                <label for="lineup_id">
                    {{ __("Important date title") }}
                </label>
                <select id="lineup_id" name="lineup_id" class="form-control urlAddParameter"></select>
            </div>



            <div class="col-md-3">
                @component("components.form.input",[
                    'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                    'name' => 'from_date',
                    'label' => 'From date',
                    'class' => 'datepicker urlAddParameter',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker'
                ])@endcomponent
            </div>
            <div class="col-md-3">
                @component("components.form.input",[
                    'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : NULL,
                    'name' => 'to_date',
                    'label' => 'To date',
                    'class' => 'datepicker urlAddParameter',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker'
                ])@endcomponent
            </div>


        </div>
    </form>
</div>


@push('js')
    <script>

        $('#lineup_id').select2({
            dir: "center",
            minimumInputLength: 0,
            tags: false,
            allowClear: false,
            templateResult: formatState,
            templateSelection: formatState,
            ajax: {
                delay: 500, // wait 250 milliseconds before triggering the request
                url: "{{ url('/lineups/listJsonFilterByCategoryId') }}",
                data: function (params) {
                    var query = {
                        user_id: $('#user_id').val(),
                        category_id: $('#category_id').val(),
                        visa_id: $('#visa_id').val(),
                        search: params.term,
                    }
                    return query;
                },
                processResults: function (data) {
                    let allItem = data.data
                    let firstItem = {'id': '0', 'full_name': "{{__('All Item')}}"}
                    allItem.splice(0, 0, firstItem);
                    return {
                        results: allItem
                    };
                },
                cache: true
            }
        });

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span class="'+ state.class +'" data-date="'+state.show_date+'">'+state.full_name+'</span>'
            );
            return $state;
        };

        $('.datepicker').datepicker({
            orientation: "bottom"
        });

    </script>
@endpush
