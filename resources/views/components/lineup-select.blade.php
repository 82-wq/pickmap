<div class="form-group">
    <label for="{{ $id }}" class="mb-2">
        {{ __("Lineup") }}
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
    <select id="{{ $id }}" dir="ltr" name="{{ isset($multiple) && $multiple ? 'lineup_id[]' : 'lineup_id' }}"
            {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
            {{ $attributes->merge(['class' => 'form-control']) }}>
        @foreach($LineupList as $lineup)
            @if($isArraySelect)
               <option value="{{ $lineup->id }}" {{ is_array($selected) && in_array($lineup->id, $selected) ? 'selected' : '' }}>{{ $lineup->name }}</option>
            @else
                <option value="{{ $lineup->id }}" {{ $selected ==$lineup->id ? 'selected' : '' }}>{{ $lineup->name }}</option>
            @endif
        @endforeach
    </select>
</div>