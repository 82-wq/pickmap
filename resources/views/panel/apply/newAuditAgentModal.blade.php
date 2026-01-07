<div class="modal fade" id="newEvaluatorFeeModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Choose audit agent") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('applies.update',['apply'=>$apply])  }}"
                      class="formAjax2"
                      data-modal-id="newEvaluatorFeeModal"
                      data-close-modal-after="true"
                      data-table-reload="true"
                      data-method="PATCH"
                      method="POST">
                    <input name="id" type="hidden" value="{{ isset($apply) ? $apply->id : ''}}">
                    <input name="type" type="hidden" value="applyAuditAgentUpdate">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-12">
                            <x-user-list-by-role-select
                                    name="audit_agent_id"
                                    id="audit_agent_id2"
                                    title="Choose audit"
                                    selected="{{ old('audit_agent_id',isset($apply) ? $apply->audit_agent_id : '') }}"
                                    role="auditAgent"/>
                        </div>
                        <div class="col-12">
                            <x-user-list-by-role-select
                                name="accountant_id"
                                id="accountant_id"
                                title="Choose accountant"
                                selected="{{ old('accountant_id',isset($apply) ? $apply->accountant_id : '') }}"
                                role="accountantAgent888"/>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
