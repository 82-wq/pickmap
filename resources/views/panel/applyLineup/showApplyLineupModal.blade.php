<div class="modal fade" id="showApplyLineupModal" role="dialog" aria-labelledby="showApplyLineupModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <span id="showApplyLineupModalLineupName"></span>
                <span class="mx-2">|</span>
                <span id="showApplyLineupModalFullName"></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="apply-lineup-info-modal-body">
                <h5>
                    <i class="fe-bell"></i>
                    {{ __("Alarm List") }}:
                </h5>
                <div id="bellsList"></div>

                <div id="desk"></div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        $('#showApplyLineupModal').on('show.bs.modal', function (event) {
            const parent = $('#apply-lineup-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('applylineups.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);

            $(".desc").remove();

            let bells = '';
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response;
                $('#showApplyLineupModalLineupName').html(data.lineup.full_name);
                $('#showApplyLineupModalFullName').html(data.apply.user.full_name);
                if(data.bells.length > 0){
                    $.each(data.bells, function (key, value) {
                        bells += '<div class="card border-'+ (value.is_show_date ? 'info' : 'secondary') +' border mb-3">';
                        bells += '<div class="card-header d-flex justify-content-between">';
                        bells += '<span>{{ __("Notification send date") }}: '+value.show_show_date+'</span>';
                        bells += '<span class="font-16">'+ (value.is_read ? '<i class="fe-eye text-success"></i>' : '<i class="fe-eye-off "></i>') +'</span>';
                        bells += '</div>';
                        bells += '<div class="card-body">';
                        bells += '<h4 class="card-title text-'+ (value.is_show_date ? 'info' : 'secondary') +'">'+value.title+'</h4>';
                        bells += '<p class="card-text">'+value.text+'</p>';
                        bells += '</div>';
                        bells += '</div>';
                    });

                }else{
                    bells = '<div class="alert alert-info" role="alert"><i class="mdi mdi-alert-circle-outline me-2"></i>{{ __("No alarm set for the above") }}</div>';
                }
                $(parent).find("#bellsList").html(bells);
                if (response.descriptions && Array.isArray(response.descriptions))
                {
                    console.log(response.descriptions);
                    for (iterator of response.descriptions)
                    {
                        $('#desk').append(`<div class="alert alert-light desc">${iterator.description}</div>`)
                    }
                }
            });
        });
    </script>
@endpush

