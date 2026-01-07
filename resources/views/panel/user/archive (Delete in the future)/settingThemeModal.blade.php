<div class="modal fade"
     id="settingThemeModal"
     aria-labelledby="settingThemeModalTitle"
     role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="settingThemeModal_body">
            <div class="modal-header">
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      data-method="PATCH"
                      method="post"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="settingThemeModal"
                      data-flash="true"
                      enctype="multipart/form-data" id="settingThemeModalForm">
                    @method('PATCH')
                    @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-check-label" for="detached">
                                            <img src="https://visapickmap.com/assets/panel/images/detached.png"
                                                 class="img-responsive w-100" alt="">
                                            <p class="font-15 mt-2">
                                                <input class="form-check-input" type="radio" name="theme" id="detached"
                                                       value="detached">
                                                Detached
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-check-label" for="horizontal">
                                            <img src="https://visapickmap.com/assets/panel/images/horizontal.png"
                                                 class="img-responsive w-100" alt="">
                                            <p class="font-15 mt-2">
                                                <input class="form-check-input" type="radio" name="theme"
                                                       id="horizontal" value="horizontal" checked="">
                                                Horizontal
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-check-label" for="two-tone-icons">
                                            <img src="https://visapickmap.com/assets/panel/images/two-tone-icons.png"
                                                 class="img-responsive w-100" alt="">
                                            <p class="font-15 mt-2">
                                                <input class="form-check-input" type="radio" name="theme"
                                                       id="two-tone-icons" value="two-tone-icons">
                                                Two Tone Icons
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-check-label" for="vertical">
                                            <img src="https://visapickmap.com/assets/panel/images/vertical.png"
                                                 class="img-responsive w-100" alt="">
                                            <p class="font-15 mt-2">
                                                <input class="form-check-input" type="radio" name="theme" id="vertical"
                                                       value="vertical">
                                                Vertical
                                            </p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="can_change_theme" title="" class="">
                                            {{ __("Can User Change Theme?") }}
                                            <i class="text-danger">*</i>
                                        </label>
                                        <select class="form-control select2"
                                                name="can_change_theme"
                                                data-width="100%"
                                                id="can_change_theme"
                                                required="">
                                            <option value="0">{{ __("No") }}</option>
                                            <option value="1">{{__("Yes")}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="can_change_theme_details" title="" class="">
                                            {{__("Can User Change Theme Details?")}}
                                            <i class="text-danger">*</i>
                                        </label>
                                        <select class="form-control select2"
                                                name="can_change_theme_details"
                                                data-width="100%"
                                                id="can_change_theme_details"
                                                required="">
                                            <option value="0">{{__("No")}}</option>
                                            <option value="1">{{__("Yes")}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <pre class="codeShow h-100" style="position: relative;">
                                        <div class="open_grepper_editor" title="Edit &amp; Save To Grepper"></div>
                                    </pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                {{__("Save And Update")}}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let settingThemeModalParent = $("#settingThemeModal");
        $('#settingThemeModal').on('shown.bs.modal', function (event) {
            let userIdSelected = $(event.relatedTarget).data('user-id');
            let formUrl = "{{ route('users.update',':path')  }}";
            let fullFormUrl = formUrl.replace(':path', userIdSelected);
            $(settingThemeModalParent).find("form#settingThemeModalForm").attr('action', fullFormUrl);
            $(settingThemeModalParent).find("form#settingThemeModalForm input#id").val(userIdSelected);
        });
    </script>
@endpush
