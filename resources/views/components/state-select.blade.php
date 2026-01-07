<div class="form-group">
    <label for="{{ isset($id) ? $id : 'state_id' }}">
        {{ __("State") }}
        <i class="text-danger">*</i>
    </label>
    <select {{ $attributes->merge(['class' => 'select2 form-control state_id ']) }}
            id="{{ isset($id) ? $id : 'state_id' }}" name="state_id">
    </select>
    @include('components.form.error', ['name'=>'state_id'])
</div>
@push('js')
    <script>
        @if(isset($countryId))
        stateList({{ isset($countryId) ? $countryId : request()->get('country_id',null) }},{{ isset($selected) ? $selected : request()->get('state_id','') }});
        @endif
        function stateList(parent = null, selected = null) {
            const stateSelect = $("select.state_id");
            const obj = JSON.parse(localStorage.getItem('api_list'));
            let children = null;
            const filter = stateSelect.data('filter');
            if (obj.data.countries.find(x => x.id == parent)) {
                children = obj.data.countries.find(x => x.id == parent).states;
            }
            const text = makeOptionSelect("{{ __("Please choose") }}", children, selected, filter);
            $("select.state_id").html(text);

        }
    </script>
@endpush