<div class="modal fade" id="adminMissionModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" id="adminMissionModal-parent">
            <div class="modal-body pt-0">
                <div>
                    <div class="row justify-content-between align-items-center bg-light px-3 py-2 mb-3">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-start">
                                <button type="button" class="btn-close me-2 mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
                                <h4>مراحل ادمین</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <h4>مسئول تائید</h4>
                        </div>
                        <div class="col-md-2 col-6">
                            <h4>تائید کننده</h4>
                        </div>
                    </div>
                    <div class="GroupContent">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const adminMissionModalParent = $('#adminMissionModal-parent');
        $('#adminMissionModal').on('show.bs.modal', function (event) {
            AdminMissionList();
        });

        function AdminMissionList(){
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/adminstep';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                console.log(data)
                adminMissionModalParent.find('.GroupContent').html(generateList(data));
            })

            function generateList(list){
                let row = '';
                if(list.length > 0){

                    $.each(list, function (key, value){
                        row += '<div class="row justify-content-between align-items-center border-bottom border-light py-2">';
                        row += '<div class="col-md-8 col-12 mb-sm-3 checkbox checkbox-primary cursor-pointer d-flex align-items-center">';
                        row += '<input id="admin_item_'+value.id+'" type="checkbox" data-status="'+value.status+'" data-form-id="'+value.id+'" name="item" value="1" '+ (value.value == 1 ? "checked=checked" : "") +' onchange="AdminMissionsFormDoneSend(this);">';
                        row += '<label for="admin_item_'+value.id+'" id="Label_admin_item_'+value.id+'" class="font-14 px-2  '+ (value.value == 1 ? "checkedItem" : "") +'">'+value.full_label+'</label>';
                        row += '</div>';
                        row += '<div class="col-md-2 col-6 d-flex align-items-center justify-content-start">';
                        if(value.expert != null){
                            row += '<img width="35px" height="35px" class="img-circle rounded-circle" src="'+value.expert.avatar_url+'" alt="" title="">';
                            row += '<div class="ps-2 text-start">';
                            row += '<span>'+value.expert.full_name+'</span>';
                            row += '</div>';
                        }

                        row += '</div>';
                        row += '<div class="col-md-2 col-6 d-flex align-items-center justify-content-start">';
                        if(value.updated_user != null) {
                            row += '<img width="35px" height="35px" class="img-circle rounded-circle" src="'+value.updated_user.avatar_url+'" alt="" title="">';
                            row += '<div class="ps-2 text-start">';
                            row += '<span>'+value.updated_user.full_name+'</span>';
                            row += '<span class="d-block font-12" dir="ltr">'+value.updated_at+'</span>';
                            row += '</div>';
                        }
                        row += '</div>';
                        row += '</div>';
                    });
                }else{
                    row += '<div class="d-block text-center">{{ __("List is empty") }}</div>';
                }

                return row;
            }
        }


        function AdminMissionsFormDoneSend(object) {
            let checked = false;
            $(object).is(":checked") ? checked = true : checked = false;
            let form_id = $(object).attr('data-form-id');
            let status = $(object).attr('data-status');
            $("#Label_admin_item_"+form_id).append('<div class="spinner-border spinner-border-sm text-warning" style="width: 12px;height: 12px;margin: 0px 10px;" role="status"><span class="sr-only">Loading...</span></div>');
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/adminstep/'+form_id;
            let parameter = 'status='+checked+'&form_id='+form_id;
            ajaxSender(url, 'post', 'PATCH', parameter, function (response) {
                AdminMissionList();
                flash('{{__("updated successfully")}}');
            });
        }
    </script>
@endpush