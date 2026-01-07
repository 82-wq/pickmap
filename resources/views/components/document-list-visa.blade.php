<div class="form-group">
    <label for="{{ $id }}" class="mb-2">
        {{ __("Documents") }}
        <span class="text-danger">*</span>
    </label>
    <div class="row" dir="ltr">
        <div class="col-sm-6">
            <p class="text-start">
                {{ __("All items") }}
            </p>
        </div>
        <div class="col-sm-6">
            <p class="text-start">
                {{ __("Selected") }}
            </p>
        </div>
    </div>
    <select id="{{ $id }}" dir="ltr" name="{{ isset($multiple) && $multiple ? 'document_id[]' : 'document_id' }}"
            {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
            {{ $attributes->merge(['class' => 'form-control']) }}>
        @foreach($documentList as $document)
            @if($isArraySelect)
                <option value="{{ $document->id }}" {{ is_array($selected) && in_array($document->id, $selected) ? 'selected' : '' }}>{{ $document->name }}</option>
            @else
                <option value="{{ $document->id }}" {{ $selected == $document->id ? 'selected' : '' }}>{{ $document->name }}</option>
            @endif
        @endforeach
    </select>
</div>