<div class="form-group">
    <label for="{{ $id }}">
        {{ __("Visa") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ $id }}"
            name="{{ isset($multiple) && $multiple ? 'visa_id[]' : 'visa_id' }}"
            {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
            {{ $attributes->merge(['class' => 'select2 form-control visa_id ']) }} >


        @if(isset($placeholder))
            <option disabled>{{ __($placeholder) }}</option>
        @endif
        @if(isset($filter) && $filter)
            <option value="" {{ request()->get('visa_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($visaList as $visa)
            @if($isArraySelect)
                <option value="{{ $visa->id }}" {{ is_array($selected) && in_array($visa->id, $selected) ? 'selected' : '' }} >{{ __($visa->full_name) . (!empty($visa->subclass) ? ' ('.$visa->subclass.')' : '') }}</option>
            @else
                <option value="{{ $visa->id }}" {{ isset($selected) && $selected == $visa->id ? 'selected' : '' }}>
                    {{ __($visa->full_name) . (!empty($visa->subclass) ? ' ('.$visa->subclass.')' : '')}}
                </option>
            @endif
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'visa_id'])
</div>

@push('js')
    <script>
        {{--$("#{{ $id }}").select2({--}}
        {{--    placeholder: '{{ __($placeholder) }}',--}}
        {{--});--}}
    </script>
@endpush
