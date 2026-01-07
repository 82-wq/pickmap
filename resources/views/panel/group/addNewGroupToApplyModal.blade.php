<div class="modal fade" id="addNewGroupToApplyModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="addNewGroupToApplyModal-parent">
            <div class="w-100 px-2 py-2">
                <div class="d-flex justify-content-between">
                    <h4>{{ __("Add new group to file") }}</h4>
                </div>
            </div>
            <hr class="my-1">
            <div class="modal-body">
                <div class="d-flex flex-wrap GroupContent"></div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const addNewGroupToApplyModalParent = $('#addNewGroupToApplyModal-parent');
        $('#addNewGroupToApplyModal').on('show.bs.modal', function (event) {
            addNewGroupToApplyModalParent.find('.GroupContent').html(loadingGif());
            ajaxSender("{{ url('/api/panel/v1/group') }}?visa_id="+Visa_ID, 'get', 'get', '', function (response) {
                let data = response.data;
                delayToRun(function (){
                    addNewGroupToApplyModalParent.find('.GroupContent').html(generateGroupItem(data));
                },1500);
            });

            function generateGroupItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += '<a href="javascript:void(0);" onclick="AddNewGroup(' + value.id + ');"  class="my-group-item position-relative text-center border border-3  border-light p-3 pb-5 mb-3 mx-2 active">';
                        row += '<img src="' + value.image_url + '" width="60px" height="60px" class="mb-2" alt="">';
                        row += '<h5>' + value.full_label + '</h5>';
                        row += '<h5 class="text-secondary">' + value.abbreviation + '</h5>';
                        row += '<span class="btn btn-primary position-absolute start-0 end-0 bottom-0">' + 'افزودن' + '</span>';
                        row += '</a>';
                    });
                } else {
                    row += 'oh noo oh no no no no';
                }
                return row;
            }
        });

        function AddNewGroup(id) {
            //id => group_id;
            let url = BASE_URL + '/' + Apply_ID + '/group?group_id=' + id;
            let parameter = 'group_id=' + id;
            // send group id t api
            ajaxSender(url, 'post', 'post', parameter, function (response) {
                let data = response.data;
                GroupListGet();
                $("#addNewGroupToApplyModal").modal("hide");
            });
        }


    </script>
@endpush