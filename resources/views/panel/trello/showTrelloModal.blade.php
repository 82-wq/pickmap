<div class="modal fade" id="showTrelloModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __('Admin Executive Step') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="trello-info-modal-body"></div>
        </div>
    </div>
</div>

@push('js')
    <script>
        @if(request()->has('visa_id'))
            function showTrelloModel(parent_id = 0) {
                $.ajax({
                    url: '{{ route('trello.index') }}',
                    type: 'get',
                    data: 'apply_id={{ request()->get('apply_id') }}&visa_id={{ request()->get('visa_id') }}&user_id={{ request()->get('user_id') }}&parent_id_show=' + parent_id,
                    success: function (data) {
                        $("#trello-info-modal-body").html(data);
                    },
                });
            }
        @endif
        function changeLAbelApply(bg_color, text_color, text) {
            var box = document.getElementById('apply_label_badge');
            box.innerHTML = "<span class='float-right badge p-1 text-center d-inline-block' style='background:" + bg_color + " ;color: " + text_color + " ;'>" + text + "</span>";
        }
    </script>
@endpush