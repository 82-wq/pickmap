<div class="form-group">
    <label for="lineup">
        {{ __("Type") }}
        <span class="text-danger">*</span>
    </label>
    <select id="lineup" name="lineup_id" class="select2 form-control">
        @foreach($LineupList as $lineup)
            <option value="{{ $lineup->id }}">{{ $lineup->name }} {{ !empty($lineup->apply) ? '(قبلا ثبت شده)' : '' }}</option>
        @endforeach
    </select>
</div>
