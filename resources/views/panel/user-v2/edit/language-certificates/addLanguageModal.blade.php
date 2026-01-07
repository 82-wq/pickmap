{{--<div class="modal fade"--}}
{{--     id="addLanguageModal"--}}
{{--     aria-labelledby="addLanguageModalTitle"--}}
{{--     role="dialog">--}}
{{--    <div class="modal-dialog modal-xl modal-dialog-centered"--}}
{{--         role="document">--}}
{{--        <div class="modal-content rounded-3"--}}
{{--             id="modal_body">--}}
{{--            <div class="modal-header">--}}
{{--                <button type="button"--}}
{{--                        class="btn-close"--}}
{{--                        data-bs-dismiss="modal"--}}
{{--                        aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body p-4 pt-0"--}}
{{--                 id="addLanguageModal-body">--}}
{{--                <form method="post"--}}
{{--                      action="#"--}}
{{--                      id="addLanguageModalForm"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="addLanguageModal"--}}
{{--                      data-flash="true"--}}
{{--                      data-method="POST">--}}
{{--                    <div--}}
{{--                        class="d-flex align-items-center justify-content-between border bg-light rounded-3 py-3 px-4 mb-5">--}}
{{--                        <h3 class="fw-bold flex-fill">--}}
{{--                            افزودن مدرک زبان--}}
{{--                        </h3>--}}
{{--                        <div class="d-flex gap-3">--}}
{{--                            <div class="flex-fill border-end pe-3" dir="rtl">--}}
{{--                                <label for="Overall"--}}
{{--                                       class="form-label">وضعیت مدرک</label>--}}
{{--                                <select class="form-select select2" name="is_future" id="is_future-add-modal"--}}
{{--                                        onchange="addLanguageModalIsFuture(this)" style="width: 150px;">--}}
{{--                                    <option value="0">{{ __("Have") }}</option>--}}
{{--                                    <option value="1">{{ __("Future") }}</option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <label for="Overall"--}}
{{--                                       class="form-label">انتخاب نوع مدرک</label>--}}
{{--                                <div class="d-flex align-items-center justify-content-center gap-2"--}}
{{--                                     dir="ltr">--}}
{{--                                    <label class="fs-5 bg-white rounded-3 px-3 py-2 mb-0">--}}
{{--                                        <input type="radio"--}}
{{--                                               name="type"--}}
{{--                                               value="pte">--}}
{{--                                        PTE--}}
{{--                                    </label>--}}
{{--                                    <label class="fs-5 bg-white rounded-3 px-3 py-2 mb-0">--}}
{{--                                        <input type="radio"--}}
{{--                                               name="type"--}}
{{--                                               value="toefl">--}}
{{--                                        Toefl--}}
{{--                                    </label>--}}
{{--                                    <label class="fs-5 bg-white rounded-3 px-3 py-2 mb-0">--}}
{{--                                        <input type="radio"--}}
{{--                                               name="type"--}}
{{--                                               value="ielts">--}}
{{--                                        IELTS--}}
{{--                                    </label>--}}
{{--                                    <label class="fs-5 bg-white rounded-3 px-3 py-2 mb-0">--}}
{{--                                        <input type="radio"--}}
{{--                                               name="type"--}}
{{--                                               value="cambridge">--}}
{{--                                        Cambridge--}}
{{--                                    </label>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="d-flex align-items-end gap-2" dir="ltr">--}}
{{--                        <div>--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'overall',--}}
{{--                                'label' => 'Overall',--}}
{{--                                'type' => 'number',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'writing',--}}
{{--                                'label' => 'Writing',                                'type' => 'number',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'reading',--}}
{{--                                'label' => 'Reading',                                'type' => 'number',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'speaking',--}}
{{--                                'label' => 'Speaking',--}}
{{--                                'type' => 'number',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'listening',--}}
{{--                                'label' => 'Listening',--}}
{{--                                'type' => 'number',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-3 d-none" dir="rtl">--}}
{{--                            @component("components.form.select",[--}}
{{--                                'items' => [''=>__("Please choose"),1=>'1 month later',2=>'2 months later',3=>'3 months later',4=>'4 months later',5=>'5 months later',6=>'6 months later',7=>'7 months later',8=>'8 months later',10=>'10 months later',11=>'11 months later',12=>'12 months later'],--}}
{{--                                'itemsKeyValue'=>true,--}}
{{--                                'name' => 'get_month',--}}
{{--                                'label' => 'The date of receipt of the certificate',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="" dir="rtl">--}}
{{--                            @component("components.form.input",[--}}
{{--                               'name' => 'get_certificate_at',--}}
{{--                               'label' => 'Get certificate at',--}}
{{--                               'class' => 'datepicker',--}}
{{--                               'autocomplete' => "off",--}}
{{--                               'required' => 'required',--}}
{{--                               'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '--}}
{{--                           ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="" dir="rtl">--}}
{{--                            @component("components.form.input",[--}}
{{--                               'name' => 'certificate_expired_at',--}}
{{--                               'label' => 'Certificate expired at',--}}
{{--                               'class' => 'datepicker',--}}
{{--                               'autocomplete' => "off",--}}
{{--                               'required' => 'required',--}}
{{--                               'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '--}}
{{--                           ])@endcomponent--}}
{{--                        </div>--}}
{{--                    </div>--}}


{{--                    <div class="col-sm-12">--}}
{{--                        <br>--}}
{{--                        <button type="button"--}}
{{--                                onclick="storeLanguageStatusData(this);"--}}
{{--                                class="btn btn-lg btn-success waves-effect waves-light btn-block">--}}
{{--                            افزودن--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--@push('js')--}}
{{--    <script>--}}
{{--        function addLanguageModalIsFuture(object) {--}}
{{--            let value = $(object).val();--}}
{{--            addLanguageModalFilterShowByFuture(value);--}}
{{--        }--}}

{{--        $('#addLanguageModal').on('shown.bs.modal', function (event) {--}}
{{--            addLanguageModalFilterShowByFuture(0);--}}
{{--            resetFormById("addLanguageModalForm");--}}
{{--            delayToRun(function () {--}}
{{--                reloadSelect2();--}}
{{--            }, 500)--}}
{{--        });--}}

{{--        $('#addLanguageModal').on('hidden.bs.modal', function (event) {--}}
{{--            addLanguageModalFilterShowByFuture(0);--}}
{{--            resetFormById("addLanguageModalForm");--}}
{{--        });--}}

{{--        function addLanguageModalFilterShowByFuture(value){--}}
{{--            let modalParent = $("#addLanguageModal");--}}
{{--            if (value == 1) {--}}
{{--                modalParent.find("input#writing").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}
{{--                modalParent.find("input#reading").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}
{{--                modalParent.find("input#speaking").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}
{{--                modalParent.find("input#listening").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}
{{--                modalParent.find("select#get_month").closest('.form-group').parent().removeClass('d-none');--}}

{{--                modalParent.find("input#get_certificate_at").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}
{{--                modalParent.find("input#certificate_expired_at").val('').prop('required', false).closest('.form-group').parent().addClass('d-none');--}}

{{--            } else {--}}
{{--                modalParent.find("input#writing").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}
{{--                modalParent.find("input#reading").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}
{{--                modalParent.find("input#speaking").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}
{{--                modalParent.find("input#listening").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}

{{--                modalParent.find("select#get_month").closest('.form-group').parent().addClass('d-none');--}}

{{--                modalParent.find("input#get_certificate_at").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}
{{--                modalParent.find("input#certificate_expired_at").val('').prop('required', true).closest('.form-group').parent().removeClass('d-none');--}}

{{--            }--}}
{{--        }--}}
{{--    </script>--}}
{{--@endpush--}}

