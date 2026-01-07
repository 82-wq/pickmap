<div class="form-group">
    <label for="job_code_id">
        {{ __("EOI for") }}
        <span class="text-danger">*</span>
    </label>
    <select class="select2" name="user_id" id="user_id_create_eoi_modal">
        <option value="" hidden>{{ __("Please Choose") }}</option>
        @if(!empty($getList) > 0)
            @foreach($getList as $family)
                <option value="{{ $family['id'] }}">{{ $family['full_name'] .' '."(".$family['relation'].")" }}</option>
            @endforeach
        @endif
    </select>
</div>
