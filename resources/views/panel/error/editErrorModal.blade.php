{{--<div class="modal fade" id="editErrorModal" role="dialog" aria-hidden="true">--}}
{{--    <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <span>{{ __("Edit Error") }}</span>--}}
{{--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body" id="error-edit-modal-body">--}}
{{--                <form action="#"--}}
{{--                      class="formAjax"--}}
{{--                      method="POST"--}}
{{--                      data-method="PATCH"--}}
{{--                      data-flash="true"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="editErrorModal"--}}
{{--                      data-table-reload="true">--}}
{{--                    <input type="hidden" name="id" id="id" value="0">--}}
{{--                    @csrf--}}
{{--                    @method('PATCH')--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'name',--}}
{{--                                'label' => 'Name',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                              'name' => 'en_name',--}}
{{--                              'label' => 'English name',--}}
{{--                              'required' => 'required',--}}
{{--                              'attributes' => 'ltr',--}}
{{--                              'class' => 'ltr'--}}
{{--                          ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--@push('js')--}}
{{--    <script>--}}
{{--        let parentEditErrorModal = $('#error-edit-modal-body');--}}
{{--        $('#editErrorModal').on('show.bs.modal', function (event) {--}}
{{--            let id = $(event.relatedTarget).data('id');--}}
{{--            const fullPath = "{{ route('errors.info', 'id=:path') }}";--}}
{{--            const fullUrl = fullPath.replace(':path', id);--}}
{{--            ajaxSender(fullUrl, 'get', 'get', '', function (response) {--}}
{{--                const data = response.data;--}}
{{--                const formUrl = "{{ route('errors.update',':path')  }}";--}}
{{--                const fullFormUrl = formUrl.replace(':path', data.id);--}}
{{--                $(parentEditErrorModal).find("form").attr('action', fullFormUrl);--}}
{{--                $(parentEditErrorModal).find("#id").val(data.id);--}}
{{--                $(parentEditErrorModal).find("#name").val(data.name);--}}
{{--                $(parentEditErrorModal).find("#en_name").val(data.en_name);--}}

{{--            });--}}
{{--        });--}}

{{--    </script>--}}
{{--@endpush--}}
