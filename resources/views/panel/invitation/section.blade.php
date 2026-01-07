@can('invitations.index')

    @php
        $columns = [
             ["name"=>"ID", "data" => "id", "className"=> "text-center"],
             ["name"=>"State", "data" => 'state', "className"=> "text-center max-width-200  text-wrap"],
             //["name"=>"Using date", "data" => 'date_used', "className"=> "text-center"],
             ["name"=>"Visa", "data" => 'visa', "className"=> "text-center", "bSortable"=> false],
             ["name"=>"pure score", "data" => 'score', "className"=> "text-center", "bSortable"=> false],
             ["name"=>"Get at", "data" => "date_received", "className"=> "text-center", "bSortable"=> false],
             ["name"=>"Action", "data" => 'action', "className"=> "text-center", "bSortable"=> false],
         ];
    @endphp

    <div class="card">
        <div class="card-body" id="container-eoi">
            <div class="row mb-2">
                <div class="col px-3 d-flex justify-content-between">
                    <div>
                        <h3>{{__("Invitation")}}</h3>
                    </div>
                   <div class="">
                       @include('components.html.button',[
                       'btnClass'=>'btn-primary',
                       'title'=> 'Create New',
                       'modal' => true,
                       'attr' => 'data-id=0 data-in-apply-page=1',
                       'target' => 'createNewFileNoteModal'
                   ])
                   </div>
                </div>
            </div>


            @include('panel.invitation.eoi-invitation-component')

        </div>
    </div>

    @include('panel.invitation.createNewInvitationsModal')
    @include('panel.invitation.editInvitationsModal')
    @include('panel.invitation.showInvitationModal')
    @include('panel.invitation.showEOIModal')
    @include('panel.invitation.createEOIModal')
    @include('panel.invitation.editEOIModal')

@endcan

@cannot('invitations.index')
    <div class="card alert alert-warning border border-warning">
        <div class="card-body w-100 p-3 text-center fw-bold font-20">
            {{ __("Access denied!") }}
        </div>
    </div>
@endcannot


@push('js')
    <script>

        function updateSection(applyID) {
            showLoading(true);
            $.ajax({
                url: '{{ route("eoi-invitation.index") }}?apply_id=' + applyID,
                method: "GET",
                success: function (response) {
                    $("#container-body").remove();
                    $("#container-eoi").append(response);
                    $('.btn-close').click();
                    showLoading(false);

                },
                error: function (response) {
                    alert('error');
                    showLoading(false);
                }
            });
        }

        $('button[data-bs-target="#createNewFileNoteModal"]').on('click', function () {
            $('.myuploader').attr('data-eoi-id', "");
            $("#id").val('')
            $('[name="invitationStatus"]').val("no");
            $('.invitationItem').addClass('d-none')
            $("#createNewFileNoteModalBody").find("#parent_id").val('')
        });
        $(document).on('click', '.updateEoiBtn', function () {
            parentID = $(this).attr('data-id');
            $("#createNewFileNoteModalBody").find("#parent_id").val(parentID)
        })


        $(document).on('click', '.edit-eoi-button', function () {
            $('.invitationStatus').addClass('d-none');
            $('#edit_state_id').select2("enable", false)
            $('#edit_eoi_update_date').prop('disabled', true);

        });

        $(document).on('click', '.edit-parent', function () {
            $('.invitationStatus').removeClass('d-none');
            $('#edit_state_id').select2("enable", true)
            $('#edit_eoi_update_date').prop('disabled', false);

        });

        $(document).on('change', "#eoistatus", function () {
            newvalue = $(this).val();
            id = $(this).attr('data-id')
            $.ajax({
                url: '{{ route("eoi-invitation.index") }}/' + id,
                data: {
                    "status": newvalue,
                    "_method": "PUT"
                },
                method: "POST",
                success: function (response) {
                    tagClass = 'text-success'
                    if (newvalue == 'suspend') {
                        tagClass = 'text-danger'
                    } else if (newvalue == 'withdrawn') {
                        tagClass = 'text-warning'
                    }

                    $('#section' + id).find('.status-pill').text(newvalue);
                    $('#section' + id).find('.status-pill').removeClass('text-success');
                    $('#section' + id).find('.status-pill').removeClass('text-danger');
                    $('#section' + id).find('.status-pill').removeClass('text-warning');
                    $('#section' + id).find('.status-pill').addClass(tagClass);
                },
                error: function (response) {
                    alert('error');
                }
            })


        });

        function changeStatusCard(object) {
            showLoading(true);
            let newValue = $(object).attr('data-status');
            id = $(object).attr('data-id');
            $.ajax({
                url: '{{ route("eoi-invitation.index") }}/' + id,
                data: {
                    "status": newValue,
                    "_method": "PUT"
                },
                method: "POST",
                success: function (response) {
                    let tagClass = 'text-success'
                    if (newValue === 'suspend') {
                        tagClass = 'text-danger'
                    } else if (newValue === 'withdrawn') {
                        tagClass = 'text-warning'
                    }

                    $('#section' + id).find('.status-pill').text(newValue);
                    $('#section' + id).find('.status-pill').removeClass('text-success');
                    $('#section' + id).find('.status-pill').removeClass('text-danger');
                    $('#section' + id).find('.status-pill').removeClass('text-warning');
                    $('#section' + id).find('.status-pill').addClass(tagClass);
                    showLoading(false);

                },
                error: function (response) {
                    alert('error');
                    showLoading(false);

                }
            })
        }

        function deleteEOI(id) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Yes") }}',
                        action: function () {
                            showLoading(true);
                            $.ajax({
                                url: '{{ url("eoi-invitation") }}/' + id,
                                method: 'DELETE',
                                success: function () {
                                    $("#tr" + id).remove();
                                    showLoading(false)
                                },
                                errro: function () {
                                    alert('error');
                                    showLoading(false)

                                }
                            })
                        }
                    },
                    cancel:{
                        text: "{{__("Cancel")}}",
                        action:function () {
                        },
                    }
                }
            });
                   }
    </script>
@endpush
