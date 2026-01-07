<div class="modal fade"
     id="changePassword"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("Change password")}}</h5>
            </div>
            <div class="modal-body">
                <form action="#" method="post">
                    <input type="hidden" name="id" id="id">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-12 col-md-6">
                            @component('components.form.input',[
                                'name' => 'password',
                                'required' => 'required',
                                'label' => 'New password',
                                'attributes' => 'oninput=chackNewPassword(this) '
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-6">
                            @component('components.form.input',[
                                'name' => 're-password',
                                'required' => 'required',
                                'label' => 'Repeat password',
                                 'attributes' => 'oninput=chackNewPassword(this) '
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" disabled class="btn btn-primary waves-effect submit" onclick="updatePassword();">
                                {{ __("Save and update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
