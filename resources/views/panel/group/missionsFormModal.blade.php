<div id="missionsFormModal" aria-labelledby="fullWidthModalLabel" class="modal fade" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content" id="missionsFormModal-parent" style="
                      max-height: 94vh;
                      overflow-y: auto;
                      overflow-x: hidden;
                    ">
            <div class="modal-header bg-light border-bottom">

                <div class="d-flex justify-content-between align-items-center">
                    <button aria-label="بستن" class="btn-close me-2 ms-0" data-bs-dismiss="modal" type="button"></button>
                    <h4 class="modal-title" id="fullWidthModalLabel">
                        تائید مرحله
                        <span class="d-block mission-title" style="font-size: 14px;"></span>
                    </h4>
                </div>


                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge badge-soft-secondary notSendCount">3</span>
                        <small class="text-muted me-2 ms-0">ارسال نشده</small>

                        <span class="badge badge-soft-success acceptCount">1</span>
                        <small class="text-success me-2 ms-0">تائید شده</small>

                        <span class="badge badge-soft-danger rejectCount">2</span>
                        <small class="text-danger me-2 ms-0">رد شده</small>

                        <span class="badge badge-soft-warning waitCount">0</span>
                        <small class="text-warning me-2 ms-0 ">در انتظار تائید</small>
                    </div>

                    <h2 class="m-0 me-0 ms-2">
                        {{--                        <span class="badge badge-soft-success"><i class="fe-check"></i></span>--}}
                    </h2>
                </div>

            </div>
            <div class="modal-body">

            </div>
        </div>
    </div>
</div>



@push('js')

    <script type="text/template" id="form-checkbox">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">

                    <p>نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-success me-0 ms-1">تائیده شده</span>
                    </p>

                    <div class="bg-light rounded-3 p-2">
                        <div class="form-check mb-1">
                            <input class="form-check-input" id="checklist1" type="radio">
                            <label class="form-check-label fw-normal" for="checklist1">
                                بانکی ملی
                            </label>
                        </div>
                        <div class="form-check mb-1">
                            <input checked="" class="form-check-input" id="checklist2" type="radio">
                            <label class="form-check-label fw-normal" for="checklist2">
                                بانک پاسارگاد
                            </label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" id="checklist3" type="radio">
                            <label class="form-check-label fw-normal" for="checklist3">
                                بانک کشاورزی
                            </label>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <div class="d-flex align-items-center">
                            <h6 class="text-muted fw-normal my-0">1401/01/27</h6>
                            <img class="rounded-circle ms-2 me-0" height="24" src="../assets/images/users/user-9.jpg">
                        </div>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-success waves-effect waves-light flex-fill me-1 ms-0" type="button">
                            تائید
                        </button>
                        <button class="btn btn-sm btn-outline-danger waves-effect waves-light flex-fill  ms-1 me-0" type="button">
                            رد
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </script>
    <script type="text/template" id="form-radio">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">
                    <p>
                        نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-warning me-0 ms-1">در انتظار تائید</span>
                    </p>
                    <div class="bg-light rounded-3 p-2">
                        <div class="form-check mb-1">
                            <input class="form-check-input" id="checklist1" type="checkbox">
                            <label class="form-check-label fw-normal" for="checklist1">
                                بانکی ملی
                            </label>
                        </div>
                        <div class="form-check mb-1">
                            <input checked="" class="form-check-input" id="checklist2" type="checkbox">
                            <label class="form-check-label fw-normal" for="checklist2">
                                بانک پاسارگاد
                            </label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" id="checklist3" type="checkbox">
                            <label class="form-check-label fw-normal" for="checklist3">
                                بانک کشاورزی
                            </label>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle">
                                                </span>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0" type="button">
                            تائید
                        </button>
                        <button class="btn btn-sm btn-danger waves-effect waves-light flex-fill  ms-1 me-0" type="button">
                            رد
                        </button>
                    </div>

                    <div class="form-floating mt-2">
                        <select aria-label="به چه دلیل رد کردید؟" class="form-select" id="floatingSelect">
                            <option disabled="" selected="">دلیل خود را انتخاب کنید</option>
                            <option value="1">دلیل اول</option>
                            <option value="2">دلیل دوم</option>
                            <option value="3">دلیل سوم</option>
                        </select>
                        <label for="floatingSelect">به چه دلیل رد کردید؟</label>
                    </div>

                </div>

            </div>

        </div>
    </script>
    <script type="text/template" id="form-multiselect">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">
                    <p>
                        نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-warning me-0 ms-1">در انتظار تائید</span>
                    </p>
                    <div class="bg-light rounded-3 p-2">
                        <div class="form-check mb-1">
                            <input class="form-check-input" id="checklist1" type="checkbox">
                            <label class="form-check-label fw-normal" for="checklist1">
                                بانکی ملی
                            </label>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle">
                                                </span>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0" type="button">
                            تائید
                        </button>
                        <button class="btn btn-sm btn-danger waves-effect waves-light flex-fill  ms-1 me-0" type="button">
                            رد
                        </button>
                    </div>

                    <div class="form-floating mt-2">
                        <select aria-label="به چه دلیل رد کردید؟" class="form-select" id="floatingSelect">
                            <option disabled="" selected="">دلیل خود را انتخاب کنید</option>
                            <option value="1">دلیل اول</option>
                            <option value="2">دلیل دوم</option>
                            <option value="3">دلیل سوم</option>
                        </select>
                        <label for="floatingSelect">به چه دلیل رد کردید؟</label>
                    </div>

                </div>

            </div>

        </div>
    </script>
    <script type="text/template" id="form-input">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">

                    <p>نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-secondary me-0 ms-1">ارسال نشده</span>
                    </p>

                    <div class="bg-light rounded-3 p-2">
                        <p class="mb-0">لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت
                            چاپ و با استفاده از طراحان گرافیک است.</p>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <div class="d-flex align-items-center">
                        </div>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button"
                                class="btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0">
                            تائید
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger waves-effect waves-light flex-fill  ms-1 me-0">
                            رد
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </script>

    <script type="text/template" id="form-textarea">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">

                    <p>نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-secondary me-0 ms-1">ارسال نشده</span>
                    </p>

                    <div class="bg-light rounded-3 p-2">
                        <p class="mb-0">لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت
                            چاپ و با استفاده از طراحان گرافیک است.</p>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <div class="d-flex align-items-center">
                        </div>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button"
                                class="btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0">
                            تائید
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger waves-effect waves-light flex-fill  ms-1 me-0">
                            رد
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </script>

    <script type="text/template" id="form-file">
        <div class="row m-0 mb-3 border">

            <div class="col card mb-0 py-2 border-end border-start-0">

                <div class="card-body p-2">

                    <p>نام فیلدی که قبلا تعریف شده
                        <span class="badge badge-soft-secondary me-0 ms-1">ارسال نشده</span>
                    </p>

                    <div class="bg-light rounded-3 p-2">
                        <div class="d-grid">
                            <button class="btn btn--md btn-primary waves-effect waves-light" type="button">
                                مشاهده
                                فایل
                            </button>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col card mb-0 py-2">

                <div class="card-body p-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="my-0">عملیات</h6>
                        <div class="d-flex align-items-center">
                        </div>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button"
                                class="btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0">
                            تائید
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger waves-effect waves-light flex-fill  ms-1 me-0">
                            رد
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </script>

    <script>
        const missionsFormModalParent = $('#missionsFormModal-parent');
        $('#missionsFormModal').on('show.bs.modal', function (event) {
            generateFormBody();
            missionsFormModalParent.find('.mission-title').html(MissionStructureName);
        });


        function generateFormBody() {
            let notSendCount = 0;
            let acceptCount = 0;
            let rejectCount = 0;
            let waitCount = 0;
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure/' + Structure_id + '/form';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                let section = '';
                $.each(data, function (key, value) {
                    if (value.status === "accepted")
                        acceptCount++;
                    if (value.status === "notAccepted")
                        rejectCount++;
                    if (value.status === "waiting")
                        waitCount++;
                    if (value.status === "notSend")
                        notSendCount++;

                    switch (value.type) {
                        case 'input':
                            section += generateInput(value)
                            break
                        case 'date':
                            section += generateInput(value)
                            break
                        case 'textarea':
                            section += generateInput(value)
                            break
                        case 'checkbox':
                            section += generateCheckbox(value)
                            break
                        case 'multiselect':
                            section += generateMultiSelect(value)
                            break
                        case 'radio':
                            section += generateRadio(value)
                            break
                        case 'file':
                            section += generateFile(value)
                            break
                    }
                });
                missionsFormModalParent.find('.modal-body').html(section);

                //count
                missionsFormModalParent.find('span.notSendCount').html(notSendCount);
                missionsFormModalParent.find('span.acceptCount').html(acceptCount);
                missionsFormModalParent.find('span.rejectCount').html(rejectCount);
                missionsFormModalParent.find('span.waitCount').html(waitCount);

            });


            function generateInput(object) {
                let row = '<div class="row m-0 mb-3 border ' + (object.status === "notSend" ? 'opacity-3  pointer-events-none' : '') + '">';
                row += '<div class="col card mb-0 py-2 border-end border-start-0 ">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-start mb-2">';
                row += '<span class="flex-fill"><p class="label-item">{{__("Created_at")}}: ' + object.created_at + '</p><p class="label-item">{{__("Check_date")}}: ' + object.updated_at + '</p></span>';
                row += '<span class="label-item">{{__("Status")}}:</span>';

                if (object.status === "accepted") {
                    row += '<span class=" badge badge-soft-success me-0 ms-1">{{__("accepted")}}</span>';
                } else if (object.status === "notAccepted") {
                    row += '<span class=" badge badge-soft-danger me-0 ms-1">{{__("notAccepted")}}</span>';
                } else if (object.status === "waiting") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("waiting") }}</span>';
                } else if (object.status === "notSend") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("notSend") }}</span>';
                }
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2 mb-2">';
                row += '<p class="mb-0 text-dark">' + object.full_label + '</p>';
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2">';
                row += '<p class="mb-0 text-dark">' + (object.value ? object.value : "{{ __("No value entered by user") }}") + '</p>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '<div class="col card mb-0 py-2">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-center">';
                row += '<h6 class="my-0">{{ __("Operations") }}</h6>';

                row += '<div class="d-flex align-items-center">';
                if (object.user) {
                    row += '<h6 class="text-muted fw-normal my-0">1401/01/27</h6>';
                    row += '<img class="rounded-circle ms-2 me-0" height="24" title="" alt="" src="http://127.0.0.1:8000/assets/images/avatar.png">';
                }

                if (object.status === "waiting") {
                    row += '<span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle"></span>';
                }
                row += '</div>';

                row += '</div>';
                row += '<hr class="my-2">';
                row += '<div class="nav d-flex justify-content-between align-items-center error-tab-' + object.id + '" id="error-tab-' + object.id + '" role="tablist">';
                row += '<button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '-tab" data-status="accepted" data-bs-toggle="pill" data-show-box="pills-accept-' + object.id + '" data-bs-target="#pills-accept-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-accept" onclick="missionsFormSend(this);" aria-selected="true">';
                row += '{{ __("Accept") }}';
                row += '</button>';
                row += '<button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject  ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '-tab" data-status="notAccepted" data-bs-toggle="pill"  data-show-box="pills-reject-' + object.id + '" data-bs-target="#pills-reject-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-reject" aria-selected="false">';
                row += '{{ __("Reject") }}';
                row += '</button>';
                row += '</div>';
                row += '<div class="tab-content" id="error-tab-' + object.id + 'Content">';
                row += '<div class="tab-pane fade ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '" role="tabpanel" aria-labelledby="pills-accept-' + object.id + '-tab"></div>';
                row += '<div class="tab-pane fade ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '" role="tabpanel" aria-labelledby="pills-reject-' + object.id + '-tab">';
                row += '<div class="form-floating">';
                row += '<select aria-label="{{ __("Why did you refuse?") }}" data-status="notAccepted" data-form-id="' + object.id + '"  onchange="missionsFormSend(this);" class="form-select ' + (object.status === 'notAccepted' ? "border-danger" : "") + '">' + generateError(object.errors, object.error) + '</select>';
                row += '<label for="floatingSelect">{{ __("Why did you refuse?") }}</label>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }

            function generateTextarea(object) {
                //
            }

            function generateFile(object) {
                let row = '<div class="row m-0 mb-3 border ' + (object.status === "notSend" ? 'opacity-3 pointer-events-none' : '') + '">';
                row += '<div class="col card mb-0 py-2 border-end border-start-0 ">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-start mb-2">';
                row += '<span class="flex-fill"><span class="label-item">{{__("Created_at")}}:</span>' + object.created_at + '</span>';
                row += '<span class="label-item">{{__("Status")}}:</span>';

                if (object.status === "accepted") {
                    row += '<span class=" badge badge-soft-success me-0 ms-1">{{__("accepted")}}</span>';
                } else if (object.status === "notAccepted") {
                    row += '<span class=" badge badge-soft-danger me-0 ms-1">{{__("notAccepted")}}</span>';
                } else if (object.status === "waiting") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("waiting") }}</span>';
                } else if (object.status === "notSend") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("notSend") }}</span>';
                }
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2 mb-2">';
                row += '<p class="mb-0 text-dark">' + object.full_label + '</p>';
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2">';
                row += '<div class="d-grid">';
                row += '<a href="' + object.value + '" target="_blank" class="btn btn--md btn-primary waves-effect waves-light">';
                row += '{{ __("Show file") }}';
                row += '</a>';
                row += '</div>';
                row += '</div>';

                row += '</div>';
                row += '</div>';
                row += '<div class="col card mb-0 py-2">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-center">';
                row += '<h6 class="my-0">{{ __("Operations") }}</h6>';
                row += '<div class="d-flex align-items-center">';
                if (object.user) {
                    row += '<h6 class="text-muted fw-normal my-0">' + object.user.show_date + '</h6>';
                    row += '<img class="rounded-circle ms-2 me-0" height="24" title="' + object.user.full_name + '" alt="' + object.user.full_name + '" src="' + object.user.avatar_url + '">';
                }
                if (object.status === "waiting") {
                    row += '<span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle"></span>';
                }
                row += '</div>';

                row += '</div>';
                row += '<hr class="my-2">';
                row += '<div class="nav d-flex justify-content-between align-items-center error-tab-' + object.id + '" id="error-tab-' + object.id + '" role="tablist">';
                row += '<button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '-tab" data-status="accepted" data-bs-toggle="pill" data-show-box="pills-accept-' + object.id + '" data-bs-target="#pills-accept-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-accept" onclick="missionsFormSend(this);" aria-selected="true">';
                row += '{{ __("Accept") }}';
                row += '</button>';
                row += '<button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject  ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '-tab" data-status="notAccepted" data-bs-toggle="pill"  data-show-box="pills-reject-' + object.id + '" data-bs-target="#pills-reject-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-reject" aria-selected="false">';
                row += '{{ __("Reject") }}';
                row += '</button>';
                row += '</div>';
                row += '<div class="tab-content" id="error-tab-' + object.id + 'Content">';
                row += '<div class="tab-pane fade ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '" role="tabpanel" aria-labelledby="pills-accept-' + object.id + '-tab"></div>';
                row += '<div class="tab-pane fade ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '" role="tabpanel" aria-labelledby="pills-reject-' + object.id + '-tab">';
                row += '<div class="form-floating">';
                row += '<select aria-label="{{ __("Why did you refuse?") }}" data-status="notAccepted" data-form-id="' + object.id + '"  onchange="missionsFormSend(this);" class="form-select ' + (object.status === 'notAccepted' ? "border-danger" : "") + '">' + generateError(object.errors, object.error) + '</select>';
                row += '<label for="floatingSelect">{{ __("Why did you refuse?") }}</label>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }

            function generateCheckbox(object) {
                let row = '<div class="row m-0 mb-3 border ' + (object.status === "notSend" ? 'opacity-3  pointer-events-none' : '') + '">';
                row += '<div class="col card mb-0 py-2 border-end border-start-0 ">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-start mb-2">';
                row += '<span class="flex-fill"><span class="label-item">{{__("Created_at")}}:</span>' + object.created_at + '</span>';
                row += '<span class="label-item">{{__("Status")}}:</span>';

                if (object.status === "accepted") {
                    row += '<span class=" badge badge-soft-success me-0 ms-1">{{__("accepted")}}</span>';
                } else if (object.status === "notAccepted") {
                    row += '<span class=" badge badge-soft-danger me-0 ms-1">{{__("notAccepted")}}</span>';
                } else if (object.status === "waiting") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("waiting") }}</span>';
                } else if (object.status === "notSend") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("notSend") }}</span>';
                }
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2 mb-2">';
                row += '<p class="mb-0 text-dark">' + object.full_label + '</p>';
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2">';
                row += '<div class="form-check mb-1" >';
                row += '<input class="form-check-input form-check-input-opacity-1" ' + (object.value == 1 ? "checked" : "") + ' id="checklist1" type="checkbox">';
                row += '<label class="form-check-label fw-normal form-check-input-opacity-1" for="checklist1" disabled="disabled">';
                row += (object.value == 1 ? "{{ __("Confirmed by the user") }}" : "{{ __("Not approved") }}");
                row += '</label>';
                row += '</div>';

                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '<div class="col card mb-0 py-2">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-center">';
                row += '<h6 class="my-0">{{ __("Operations") }}</h6>';

                row += '<div class="d-flex align-items-center">';
                if (object.user) {
                    row += '<h6 class="text-muted fw-normal my-0">1401/01/27</h6>';
                    row += '<img class="rounded-circle ms-2 me-0" height="24" title="" alt="" src="http://127.0.0.1:8000/assets/images/avatar.png">';
                }

                if (object.status === "waiting") {
                    row += '<span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle"></span>';
                }
                row += '</div>';

                row += '</div>';
                row += '<hr class="my-2">';
                row += '<div class="nav d-flex justify-content-between align-items-center error-tab-' + object.id + '" id="error-tab-' + object.id + '" role="tablist">';
                row += '<button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '-tab" data-status="accepted" data-bs-toggle="pill" data-show-box="pills-accept-' + object.id + '" data-bs-target="#pills-accept-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-accept" onclick="missionsFormSend(this);" aria-selected="true">';
                row += '{{ __("Accept") }}';
                row += '</button>';
                row += '<button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject  ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '-tab" data-status="notAccepted" data-bs-toggle="pill"  data-show-box="pills-reject-' + object.id + '" data-bs-target="#pills-reject-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-reject" aria-selected="false">';
                row += '{{ __("Reject") }}';
                row += '</button>';
                row += '</div>';
                row += '<div class="tab-content" id="error-tab-' + object.id + 'Content">';
                row += '<div class="tab-pane fade ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '" role="tabpanel" aria-labelledby="pills-accept-' + object.id + '-tab"></div>';
                row += '<div class="tab-pane fade ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '" role="tabpanel" aria-labelledby="pills-reject-' + object.id + '-tab">';
                row += '<div class="form-floating">';
                row += '<select aria-label="{{ __("Why did you refuse?") }}" data-status="notAccepted" data-form-id="' + object.id + '"  onchange="missionsFormSend(this);" class="form-select ' + (object.status === 'notAccepted' ? "border-danger" : "") + '">' + generateError(object.errors, object.error) + '</select>';
                row += '<label for="floatingSelect">{{ __("Why did you refuse?") }}</label>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }

            function generateMultiSelect(object) {
                let row = '<div class="row m-0 mb-3 border ' + (object.status === "notSend" ? 'opacity-3  pointer-events-none' : '') + '">';
                row += '<div class="col card mb-0 py-2 border-end border-start-0 ">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-start mb-2">';
                row += '<span class="flex-fill"><span class="label-item">{{__("Created_at")}}:</span>' + object.created_at + '</span>';
                row += '<span class="label-item">{{__("Status")}}:</span>';

                if (object.status === "accepted") {
                    row += '<span class=" badge badge-soft-success me-0 ms-1">{{__("accepted")}}</span>';
                } else if (object.status === "notAccepted") {
                    row += '<span class=" badge badge-soft-danger me-0 ms-1">{{__("notAccepted")}}</span>';
                } else if (object.status === "waiting") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("waiting") }}</span>';
                } else if (object.status === "notSend") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("notSend") }}</span>';
                }
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2 mb-2">';
                row += '<p class="mb-0 text-dark">' + object.full_label + '</p>';
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2">';
                console.log(object.value)
                row += generateOptionsMultiSelect(object.options, object.id, object.value);
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '<div class="col card mb-0 py-2">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-center">';
                row += '<h6 class="my-0">{{ __("Operations") }}</h6>';

                row += '<div class="d-flex align-items-center">';
                if (object.user) {
                    row += '<h6 class="text-muted fw-normal my-0">1401/01/27</h6>';
                    row += '<img class="rounded-circle ms-2 me-0" height="24" title="" alt="" src="http://127.0.0.1:8000/assets/images/avatar.png">';
                }

                if (object.status === "waiting") {
                    row += '<span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle"></span>';
                }
                row += '</div>';

                row += '</div>';
                row += '<hr class="my-2">';
                row += '<div class="nav d-flex justify-content-between align-items-center error-tab-' + object.id + '" id="error-tab-' + object.id + '" role="tablist">';
                row += '<button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '-tab" data-status="accepted" data-bs-toggle="pill" data-show-box="pills-accept-' + object.id + '" data-bs-target="#pills-accept-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-accept" onclick="missionsFormSend(this);" aria-selected="true">';
                row += '{{ __("Accept") }}';
                row += '</button>';
                row += '<button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject  ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '-tab" data-status="notAccepted" data-bs-toggle="pill"  data-show-box="pills-reject-' + object.id + '" data-bs-target="#pills-reject-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-reject" aria-selected="false">';
                row += '{{ __("Reject") }}';
                row += '</button>';
                row += '</div>';
                row += '<div class="tab-content" id="error-tab-' + object.id + 'Content">';
                row += '<div class="tab-pane fade ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '" role="tabpanel" aria-labelledby="pills-accept-' + object.id + '-tab"></div>';
                row += '<div class="tab-pane fade ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '" role="tabpanel" aria-labelledby="pills-reject-' + object.id + '-tab">';
                row += '<div class="form-floating">';
                row += '<select aria-label="{{ __("Why did you refuse?") }}" data-status="notAccepted" data-form-id="' + object.id + '"  onchange="missionsFormSend(this);" class="form-select">' + generateError(object.errors, object.error) + '</select>';
                row += '<label for="floatingSelect">{{ __("Why did you refuse?") }}</label>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }

            function generateRadio(object) {
                let row = '<div class="row m-0 mb-3 border ' + (object.status === "notSend" ? 'opacity-3  pointer-events-none' : '') + '">';
                row += '<div class="col card mb-0 py-2 border-end border-start-0 ">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-start mb-2">';
                row += '<span class="flex-fill"><span class="label-item">{{__("Created_at")}}:</span>' + object.created_at + '</span>';
                row += '<span class="label-item">{{__("Status")}}:</span>';

                if (object.status === "accepted") {
                    row += '<span class=" badge badge-soft-success me-0 ms-1">{{__("accepted")}}</span>';
                } else if (object.status === "notAccepted") {
                    row += '<span class=" badge badge-soft-danger me-0 ms-1">{{__("notAccepted")}}</span>';
                } else if (object.status === "waiting") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("waiting") }}</span>';
                } else if (object.status === "notSend") {
                    row += '<span class=" badge badge-soft-secondary me-0 ms-1">{{ __("notSend") }}</span>';
                }
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2 mb-2">';
                row += '<p class="mb-0 text-dark">' + object.full_label + '</p>';
                row += '</div>';

                row += '<div class="bg-light rounded-3 p-2">';
                row += generateOptions(object.options, object.id, object.value);
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '<div class="col card mb-0 py-2">';
                row += '<div class="card-body p-2">';
                row += '<div class="d-flex justify-content-between align-items-center">';
                row += '<h6 class="my-0">{{ __("Operations") }}</h6>';

                row += '<div class="d-flex align-items-center">';
                if (object.user) {
                    row += '<h6 class="text-muted fw-normal my-0">1401/01/27</h6>';
                    row += '<img class="rounded-circle ms-2 me-0" height="24" title="" alt="" src="http://127.0.0.1:8000/assets/images/avatar.png">';
                }

                if (object.status === "waiting") {
                    row += '<span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle"></span>';
                }
                row += '</div>';

                row += '</div>';
                row += '<hr class="my-2">';
                row += '<div class="nav d-flex justify-content-between align-items-center error-tab-' + object.id + '" id="error-tab-' + object.id + '" role="tablist">';
                row += '<button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '-tab" data-status="accepted" data-bs-toggle="pill" data-show-box="pills-accept-' + object.id + '" data-bs-target="#pills-accept-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-accept" onclick="missionsFormSend(this);" aria-selected="true">';
                row += '{{ __("Accept") }}';
                row += '</button>';
                row += '<button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject  ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '-tab" data-status="notAccepted" data-bs-toggle="pill"  data-show-box="pills-reject-' + object.id + '" data-bs-target="#pills-reject-' + object.id + '" data-form-id="' + object.id + '" type="button" role="tab" aria-controls="pills-reject" aria-selected="false">';
                row += '{{ __("Reject") }}';
                row += '</button>';
                row += '</div>';
                row += '<div class="tab-content" id="error-tab-' + object.id + 'Content">';
                row += '<div class="tab-pane fade ' + (object.status === "accepted" ? 'show active' : '') + '" id="pills-accept-' + object.id + '" role="tabpanel" aria-labelledby="pills-accept-' + object.id + '-tab"></div>';
                row += '<div class="tab-pane fade ' + (object.status === "notAccepted" ? 'show active' : '') + '" id="pills-reject-' + object.id + '" role="tabpanel" aria-labelledby="pills-reject-' + object.id + '-tab">';
                row += '<div class="form-floating">';
                row += '<select aria-label="{{ __("Why did you refuse?") }}" data-status="notAccepted" data-form-id="' + object.id + '"  onchange="missionsFormSend(this);" class="form-select">' + generateError(object.errors, object.error) + '</select>';
                row += '<label for="floatingSelect">{{ __("Why did you refuse?") }}</label>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }



            function generateOptions(list, id, selected = null) {
                let row = '';
                $.each(list, function (key, value) {
                    row += '<div class="form-check mb-1 ">'
                    row += '<input ' + (value.key == selected ? "checked='checked'" : "") + ' disabled class="form-check-input form-check-input-opacity-1" id="checklist' + value.key + '" type="radio" name="radio' + id + '">';
                    row += '<label class="form-check-label fw-normal form-check-input-opacity-1" for="checklist' + value.key + '">';
                    row += value.full_name;
                    row += '</label>';
                    row += '</div>';
                });
                return row;


            }

            function generateOptionsMultiSelect(list, id, selected = null) {
                let row = '';
                $.each(list, function (key, value) {
                    row += '<div class="form-check mb-1 ">'
                    row += '<input ' + (isSelected(value.key,JSON.parse(selected)) ? "checked='checked'" : "") + ' disabled class="form-check-input form-check-input-opacity-1" id="checkboxlist' + value.key + '" type="checkbox" name="checkec' + id + '">';
                    row += '<label class="form-check-label fw-normal form-check-input-opacity-1" for="checkboxlist' + value.key + '">';
                    row += value.full_name;
                    row += '</label>';
                    row += '</div>';
                });
                return row;
                function isSelected(id, selected) {
                    if (Array.isArray(selected) && jQuery.inArray(id, selected) !== -1) {
                        return true;
                    } else if (id == selected) {
                        return true;
                    }
                    return false;
                }


            }

            function generateError(list, selected) {
                let row = '<option hidden >{{ __("Please choose") }}</option>';
                $.each(list, function (key, value) {
                    row += '<option value="' + value.id + '" ' + ((selected && selected.id === value.id) ? "selected" : "") + '>' + value.full_label + '</option>';

                });
                return row;
            }
        }

        function missionsFormSend(object) {
            let error_id = $(object).val();

            let form_id = $(object).attr('data-form-id');
            let status = $(object).attr('data-status');
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure/' + Structure_id + '/form/' + form_id;

            if (status === "accepted") error_id = 0;

            let parameter = 'status=' + status + '&error_id=' + error_id + '&form_id=' + form_id;
            ajaxSender(url, 'post', 'PATCH', parameter, function (response) {
                MissionGet(Mission_ID);
                generateFormBody();
                flash('{{__("updated successfully")}}');
            });
        }
    </script>



@endpush


@push('css')
    <style>

    </style>
@endpush
