<!-- Modal create user-->
<div class="modal fade"
     id="createUserModal"
     aria-hidden="true"
     aria-labelledby="exampleModalToggleLabel2"
     tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="page-title text-secondary">افزودن کاربر جدید</h3>
                <hr>
                <div class="row">

                    <div class="col-12 col-lg-6">
                        <label class="form-label">نام</label>
                        <div class="border border-2 border-light rounded-3 mb-3">
                            <div class="row">
                                <div class="col-6 border-end border-start-0 border-2 border-light">
                                    <div class="form-floating">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="به فارسی"
                                               id="name-fa">
                                        <label class="fw-normal text-muted"
                                               for="name-fa">به
                                            فارسی</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating"
                                         dir="ltr">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="in English"
                                               id="name-en">
                                        <label class="fw-normal text-muted"
                                               for="name-en">in
                                            English</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label">نام خانوادگی</label>
                        <div class="border border-2 border-light rounded-3 mb-3">
                            <div class="row">
                                <div class="col-6 border-end border-start-0 border-2 border-light">
                                    <div class="form-floating">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="به فارسی"
                                               id="family-fa">
                                        <label class="fw-normal text-muted"
                                               for="family-fa">به
                                            فارسی</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating"
                                         dir="ltr">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="in English"
                                               id="family-en">
                                        <label class="fw-normal text-muted"
                                               for="family-en">in
                                            English</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="simpleinput3"
                                   class="form-label">پست الکترونیک</label>
                            <input type="email"
                                   id="simpleinput3"
                                   class="form-control"
                                   placeholder="mail@gmail.com">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="simpleinput4"
                                   class="form-label">شماره همراه</label>
                            <input type="text"
                                   id="simpleinput4"
                                   class="form-control">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label">جنسیت</label>
                        <div class="border border-2 border-light rounded-3 p-2 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="flexRadioDefault"
                                       id="gender-men"
                                       checked="">
                                <label class="form-check-label"
                                       for="gender-men">مرد</label>
                            </div>
                            <div class="form-check form-check-inline form-check-pink">
                                <input class="form-check-input"
                                       type="radio"
                                       name="flexRadioDefault"
                                       id="gender-women">
                                <label class="form-check-label"
                                       for="gender-women">خانم</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="simpleinput6"
                                   class="form-label">رمزعبور</label>
                            <input type="password"
                                   id="simpleinput6"
                                   class="form-control">
                        </div>
                    </div>
                </div>
                <div class="border-top border-2 border-light p-1 pt-3">
                    <div class="d-flex align-items-center justify-content-between fw-bold">
                        <a href="javascript:void(0);"
                           data-bs-target="#addUserToFamilyModal"
                           data-bs-toggle="modal">بازگشت
                        </a>
                        <a class="btn btn-primary waves-effect waves-light"
                           href="javascript:void(0);">افزودن
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
