<div class="modal fade" id="gap-del-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
            </div>
            <div class="modal-body">{{__("Are you sure?")}}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark"
                        onclick="$('#gap-del-modal').modal('hide')"
                        data-dismiss="modal">{{__("Close")}}</button>
                <button type="button" class="btn btn-danger send-del-req"
                        onclick="deleteGap()">{{__("Yes")}}</button>
            </div>
        </div>
    </div>
</div>
