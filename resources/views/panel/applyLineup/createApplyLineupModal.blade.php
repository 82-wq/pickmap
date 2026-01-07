<div class="modal fade" id="createApplyLineupModal" role="dialog" aria-labelledby="createApplyLineupModal"
     aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="apply-lineup-create-modal-body">
                <form action="{{ route('applylineups.store') }}" method="post" class="ajaxForm" data-method="post">
                    @csrf
                    @method('POST')
                    <input type="hidden" id="user_id" name="user_id" value="{{ request()->get('user_id') }}">
                    <input type="hidden" id="apply_id" name="apply_id" value="{{ request()->get('apply_id') }}">
                    <input type="hidden" id="visa_id" name="visa_id" value="{{ request()->get('visa_id') }}">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="lineup_id">
                                    {{ __("Type") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="lineup_id" name="lineup_id" class="form-control"></select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p id="lineup_show_date"></p>
                        </div>
                        <div class="col-12">
                            @component('components.form.input',[
                                'name' => 'date',
                                'label' => 'Date',
                                'required' => 'required',
                                'class' => 'datepicker ',
                                'attributes' => 'data-date-format=dd/mm/yyyy '
                            ])@endcomponent
                        </div>

                        <div class="col-12">
                            @component('components.form.textarea',[
                                 'name' => 'description',
                                 'label' => 'Description',
                                 'class' => 'text-editor',
                                 'attributes'=>'rows=3'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@push('js')

    <script>
        $('#createApplyLineupModal').on('shown.bs.modal', function (event) {
            const parent = $('#apply-lineup-create-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('applylineups.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (data) {

            });
        });

        $('#lineup_id').select2({
            dir: "center",
            minimumInputLength: 0,
            tags: false,
            allowClear: false,
            templateResult: formatState,
            templateSelection: formatState,
            ajax: {
                delay: 500, // wait 250 milliseconds before triggering the request
                url: "{{ route('lineups.list') }}",
                data: function (params) {
                    let query = {
                        apply_id: {{ request()->get('apply_id') }},
                        search: params.term,
                    }
                    return query;
                },
                processResults: function (data) {

                    return {
                        results: data.data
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

        $('#lineup_id').on('select2:select', function (e) {
            var data = e.params.data;
            var text = !isEmpty(data.show_date) ? "{{ __("Previously Registered Date") }} : "+data.show_date : '';
            $('#lineup_show_date').html(text);
            $('#date').val('');
        });
    </script>
@endpush

