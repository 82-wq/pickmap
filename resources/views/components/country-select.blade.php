<div class="form-group">
    <label for="{{ isset($id) ? $id : 'country_id' }}">{{ isset($label) ? __($label) : __("Country") }}<i class="text-danger">*</i></label>
    <select {{ $attributes->merge(['class' => 'select2 form-control country_id ']) }}
            id="{{ isset($id) ? $id : 'country_id' }}" name="country_id">
    </select>
    @include('components.form.error', ['name'=>'country_id'])
</div>

@push('js')
    <script>
        $(document).ready(function (){
            let x = {{ (isset($selected) && !empty($selected)) ? $selected : request()->get('country_id',0) }};
            countryList(x,"{{ isset($id) ? $id : 'country_id' }}");
        });

        function countryList(selected = null,tag = null) {
            const countrySelect = $("select.country_id");
            const obj = JSON.parse(localStorage.getItem('api_list'));
            const filter = countrySelect.data('filter');
            const text = makeOptionSelect("{{ __("Please choose") }}", obj.data.countries, selected,filter);
            if(tag){
                $("select#"+tag).html(text);
            }else{
                countrySelect.html(text);
            }
        }
    </script>
@endpush
