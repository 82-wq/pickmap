<div class="form-group">
    <label for="user_idWithAvatar">
        {{ isset($label) ? __($label) : __("Choose client") }}
        <span class="text-danger">*</span>
    </label>
    <select id="user_idWithAvatar" name="user_id" {{ $attributes->merge(['class' => 'select2 form-control user_id ']) }} >
        @foreach($userList as $u)
            <option value="{{ $u->id }}" data-avatar="{{ $u->avatar_url }}" data-apply-number="{{ strtoupper(substr($u->en_last_name,0,4) . substr($u->en_first_name,0,2))  . '.' . date('y').'.'.rand(1000,9999) }}">{{ $u->full_name }} ({{ $u->national_code }})</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'user_id'])
</div>

@push('js')
    <script>
        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span><img src="' + state.element.getAttribute('data-avatar') + '" class="rounded img-circle overflow-hidden" style="border-radius: 50% !important;" width="35px" height="35px" /><span class="mx-2 d-inline-block">' + state.text + '</span></span>'
            );
            return $state;
        }

        $("select#user_idWithAvatar").select2({
            placeholder: '{{ __("Please Choose") }}',
            templateResult: formatState,
            selectOnClose: true,

        });

        $('select#user_idWithAvatar').on('select2:select', function (e) {
            document.getElementById('file_number').value = e.params.data.element.getAttribute('data-apply-number');
        });
    </script>
@endpush
