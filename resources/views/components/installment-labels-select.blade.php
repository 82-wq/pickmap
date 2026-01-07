<div class="form-group">
    <label for="job_code_id">
        {{isset($label) ? __($label) : __("Payment Step")}}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ (isset($id) ? $id : (isset($name) ? $name : 'installment_label'.rand(11111,99999))) }}"
            name="{{ isset($name) ?$name: 'installment_label' }}" {{ $attributes->merge(['class' => 'select2 form-control installment_label']) }} >
        @if($InstallmentLabelsList)
            @foreach($InstallmentLabelsList as $item)
                <option value="{{ $item }}">{{ $item }}</option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>isset($name) ?$name: 'installment_label'])
</div>

