<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">

                <div class="d-flex align-items-center gap-3 rounded-3 bg-light p-2 pe-4 mb-4">
                    <img class="rounded-3"
                         src="{{ $user->avatar_url }}"
                         width="80px"
                         height="80px"
                         alt="">
                    <div class="flex-fill">
                        <h5 class="text-muted mt-0">{{ __("editing") }}</h5>
                        <h3 class="mb-0">{{ $user->full_name ?? 'Name not set!' }}</h3>
                    </div>
                    <a class="text-secondary"
                       onclick="showContent(this,0,true)"
                       href="javascript:void(0)">{{ __("Return to supervisor") }}<i class="mdi mdi-arrow-left"></i></a>
                </div>


                <h3 class="page-title text-secondary">{{ __("Completion of user information") }}</h3>

                <hr>


                <div class="row">

                    <div class="col-12 col-lg-6">
                        <label class="form-label">{{ __("Name") }}</label>
                        <div class="border border-2 border-light rounded-3 mb-3">
                            <div class="row">
                                <div class="col-6 border-end border-start-0 border-2 border-light">
                                    <div class="form-floating">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="به فارسی"
                                               value="{{ $user->first_name ?? ''}}"
                                               id="name-fa" name="name-fa">
                                        <label class="fw-normal text-muted"
                                               for="name-fa">{{ __("Persian") }}</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating"
                                         dir="ltr">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="{{ __("English") }}"
                                               value="{{ $user->en_first_name ?? '' }}"
                                               id="name-en" name="name-en">
                                        <label class="fw-normal text-muted"
                                               for="name-en">{{ __("English") }}</label>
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
                                               placeholder="{{ __("Persian") }}"
                                               value="{{ $user->last_name ?? ''}}"
                                               id="family-fa" name="family-fa">
                                        <label class="fw-normal text-muted"
                                               for="family-fa">{{ __("Persian") }}</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating"
                                         dir="ltr">
                                        <input type="text"
                                               class="form-control border-0"
                                               placeholder="{{__("English")}}"
                                               value="{{ $user->en_last_name ?? ''}}"
                                               id="family-en" name="family-en">
                                        <label class="fw-normal text-muted"
                                               for="family-en">{{__("English")}}</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="simpleinput3"
                                   class="form-label">{{__("Email")}}</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control ltr text-left"
                                   value="{{ $user->email ?? null }}"
                                   placeholder="mail@gmail.com">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="mobile"
                                   class="form-label">{{ __("Mobile") }}</label>
                            <input type="text"
                                   id="mobile"
                                   name="mobile"
                                   value="{{ $user->mobile ?? null }}"
                                   class="form-control ltr text-left">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label">{{ __("Gender") }}</label>
                        <div class="border border-2 border-light rounded-3 p-2 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       value="man"
                                       name="gender"
                                       id="gender-man"
                                       {{ $user->gender && $user->gender == 'man' ? 'checked="checked"' : NULL }} >
                                <label class="form-check-label"
                                       for="gender-man">{{ __("Man") }}</label>
                            </div>
                            <div class="form-check form-check-inline form-check-pink">
                                <input class="form-check-input"
                                       type="radio"
                                       value="woman"
                                       name="gender"
                                       id="gender-women"
                                    {{ $user->gender && $user->gender == 'female' ? 'checked="checked"' : NULL }} >
                                <label class="form-check-label"
                                       for="gender-women">{{ __("Woman") }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label for="simpleinput6"
                                   class="form-label">{{ __("Password") }}</label>
                            <input type="password"
                                   id="password"
                                   value="{{ null }}"
                                   name="password"
                                   class="form-control">
                        </div>
                    </div>
                </div>
            </div>


            <div class="border border-2 border-light rounded-3 overflow-hidden m-3">
                <ul class="nav nav-pills navtab-bg nav-justified bg-light p-2">
                    <li class="nav-item">
                        <a href="#tab1"
                           data-bs-toggle="tab"
                           aria-expanded="false"
                           class="nav-link position-relative active">
                            اطلاعات هویتی
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-success border border-light rounded-circle">
                                                    </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab2"
                           data-bs-toggle="tab"
                           aria-expanded="true"
                           class="nav-link position-relative">
                            وضعیت زبان
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning border border-light rounded-circle">
                                                    </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab3"
                           data-bs-toggle="tab"
                           aria-expanded="false"
                           class="nav-link position-relative">
                            وضعیت تحصیلی
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                                    </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab4"
                           data-bs-toggle="tab"
                           aria-expanded="false"
                           class="nav-link position-relative">
                            سوابق شغلی
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning border border-light rounded-circle">
                                                    </span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-3">

                    <div class="tab-pane show active"
                         id="tab1">

                        <div class="d-flex align-items-center border-bottom border-2 border-light pb-2 mb-2">
                            <h3 class="fw-bold flex-fill">اطلاعات تکمیلی</h3>

                            <div class="btn-group">
                                <button type="button"
                                        class="btn btn-success dropdown-toggle my-1"
                                        data-bs-toggle="dropdown">تائید شده <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu rounded-3">
                                    <a class="dropdown-item rounded-3 text-success"
                                       href="javascript: void(0);">تائید شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-danger"
                                       href="javascript: void(0);">رد شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-warning"
                                       href="javascript: void(0);">در انتظار ویرایش
                                    </a>
                                    <a class="dropdown-item rounded-3"
                                       href="javascript: void(0);">در انتظار بررسی
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-12 mb-3">
                                <div class="reject-box"
                                     style="display: none">
                                    <label for="reject-box-1"
                                           class="form-label text-danger">دلیل
                                        رد شدن</label>
                                    <textarea class="form-control is-invalid"
                                              id="reject-box-1"
                                              rows="5"></textarea>
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <div class="bg-soft-warning rounded-3 p-3">
                                    <ul class="text-warning mb-0">
                                        <li>نام و نام خانوادگی تغییر کرد</li>
                                        <li>مدرک شناسنامه بارگذاری شد</li>
                                        <li>مدرک کارت ملی بارگذاری شد</li>
                                        <li>مدرک پاسپورت بارگذاری شد</li>
                                        <li>تغییر وضعیت خدمت به معافیت پزشکی</li>
                                        <li>وارد کردن تاریخ تولد</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-floating mb-3">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="شماره شناسنامه"
                                           id="number1">
                                    <label class="fw-normal"
                                           for="number1">شماره
                                        شناسنامه</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="کد ملی"
                                           id="number2">
                                    <label class="fw-normal"
                                           for="number2">کد ملی</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="شماره پاسپورت"
                                           id="number3">
                                    <label class="fw-normal"
                                           for="number3">شماره پاسپورت</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="شماره کارت پایان خدمت"
                                           id="number4">
                                    <label class="fw-normal"
                                           for="number4">شماره کارت پایان
                                        خدمت</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <h4 class="mb-3 mt-0">مدارک هویتی</h4>

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="bg-white p-2 rounded-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <label for="file1"
                                                           class="form-label mb-0">شناسنامه</label>
                                                    <a href="#"><small>مشاهده</small> <i class="mdi mdi-arrow-left"></i>
                                                    </a>
                                                </div>
                                                <input type="file"
                                                       id="file1"
                                                       class="form-control border  ">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-white p-2 rounded-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <label for="file2"
                                                           class="form-label mb-0">کارت
                                                        ملی</label>
                                                    <a href="#"><small>مشاهده</small> <i class="mdi mdi-arrow-left"></i>
                                                    </a>
                                                </div>
                                                <input type="file"
                                                       id="file2"
                                                       class="form-control border  ">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-white p-2 rounded-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <label for="file3"
                                                           class="form-label mb-0">پاسپورت</label>
                                                    <a href="#"><small>مشاهده</small> <i class="mdi mdi-arrow-left"></i>
                                                    </a>
                                                </div>
                                                <input type="file"
                                                       id="file3"
                                                       class="form-control border is-valid position-relative">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-white p-2 rounded-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <label for="file4"
                                                           class="form-label mb-0">کارت
                                                        پایان خدمت</label>
                                                    <a href="#"><small>مشاهده</small> <i class="mdi mdi-arrow-left"></i>
                                                    </a>
                                                </div>
                                                <input type="file"
                                                       id="file4"
                                                       class="form-control border  ">
                                            </div>
                                        </div>
                                    </div>


                                    <!--                                  <input type="file" class="form-control mb-2">-->
                                    <!--                                  <input type="file" class="form-control mb-2">-->
                                    <!--                                  <input type="file" class="form-control">-->
                                </div>
                            </div>

                            <hr class="bg-light mb-4 mt-2">

                            <div class="col-12 col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">تاریخ تولد
                                        <small class="text-muted">(میلادی)</small></label>
                                    <div class="row">
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">روز
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">ماه
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">سال
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">تاریخ انقضای پاسپورت
                                        <small class="text-muted">(میلادی)</small></label>
                                    <div class="row">
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">روز
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">ماه
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">سال
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <label class="form-label">وضعیت تاهل</label>
                                <div class="border border-2 border-light rounded-3 p-2 mb-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="single"
                                               checked="">
                                        <label class="form-check-label"
                                               for="single">مجرد</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="couple">
                                        <label class="form-check-label"
                                               for="couple">متاهل</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">تاریخ ازدواج
                                        <small class="text-muted">(میلادی)</small></label>
                                    <div class="row">
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">روز
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">ماه
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select">
                                                <option disabled=""
                                                        selected="">سال
                                                </option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <label class="form-label">آخرین وضعیت خدمت</label>
                                <div class="border border-2 border-light rounded-3 p-3 pb-0 mb-4">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <div class="bg-light rounded-3 p-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="flexRadioDefault"
                                                           id="var1"
                                                           checked="">
                                                    <label class="form-check-label"
                                                           for="var1">دارای کارت پایان
                                                        خدمت</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="flexRadioDefault"
                                                           id="var2">
                                                    <label class="form-check-label"
                                                           for="var2">معافیت غیرپزشکی</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="flexRadioDefault"
                                                           id="var3">
                                                    <label class="form-check-label"
                                                           for="var3">معافیت پزشکی</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ شروع
                                                    خدمت </label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ پایان
                                                    خدمت </label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mb-2">
                                <label class="form-label">شرایط اجباری بودن</label>
                                <div class="border border-2 border-light rounded-3 p-2">
                                    <div class="form-check form-check-inline form-check-success">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="customckeck11">
                                        <label class="form-check-label"
                                               for="customckeck11">اجباری
                                            بودن سوابق شغلی</label>
                                    </div>
                                    <div class="form-check form-check-inline form-check-success">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="customckeck2">
                                        <label class="form-check-label"
                                               for="customckeck2">اجباری
                                            بودن مدارک زبان</label>
                                    </div>
                                    <div class="form-check form-check-inline form-check-success">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="customckeck3">
                                        <label class="form-check-label"
                                               for="customckeck3">اجباری
                                            بودن مدارک تحصیلی</label>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="tab-pane"
                         id="tab2">

                        <div class="d-flex align-items-center border-bottom border-2 border-light pb-2 mb-2">
                            <h3 class="fw-bold flex-fill">وضعیت زبان <span class="badge badge-soft-danger">اجباری</span>
                            </h3>

                            <div class="btn-group">
                                <button type="button"
                                        class="btn btn-warning dropdown-toggle my-1"
                                        data-bs-toggle="dropdown">در انتظار ویرایش <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu rounded-3">
                                    <a class="dropdown-item rounded-3 text-success"
                                       href="javascript: void(0);">تائید شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-danger"
                                       href="javascript: void(0);">رد شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-warning"
                                       href="javascript: void(0);">در انتظار ویرایش
                                    </a>
                                    <a class="dropdown-item rounded-3"
                                       href="javascript: void(0);">در انتظار بررسی
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-12 mb-3">
                                <div class="reject-box"
                                     style="display: none">
                                    <label for="reject-box-2"
                                           class="form-label text-danger">دلیل
                                        رد شدن</label>
                                    <textarea class="form-control is-invalid"
                                              id="reject-box-2"
                                              rows="5"></textarea>
                                </div>
                            </div>


                            <div class="col-12">

                                <div class="d-flex align-items-center justify-content-between border rounded-3 p-3 mb-3">
                                    <h4 class="text-muted m-0">لیست مدارک زبان</h4>
                                    <div class="d-flex align-items-center justify-content-center gap-2"
                                         dir="ltr">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> PTE
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> Toefl
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> IELTS
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> Cambridge
                                        </button>
                                    </div>
                                </div>

                                <div class="border bg-light rounded-3 p-3 pb-0 mb-3"
                                     dir="ltr">
                                    <div class="d-flex align-items-center justify-content-between bg-white px-3 py-2 rounded-3 mb-4">
                                        <h3 class="my-0">PTE</h3>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                    class="btn btn-link text-danger fs-4 p-1">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-soft-success dropdown-toggle my-1"
                                                        data-bs-toggle="dropdown">تائید شده
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       href="javascript: void(0);">تائید شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       href="javascript: void(0);">رد شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3"
                                                       href="javascript: void(0);">در انتظار
                                                        بررسی
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-end gap-2">
                                        <div class="mb-3">
                                            <label for="Overall"
                                                   class="form-label">Overall</label>
                                            <input type="text"
                                                   id="Overall"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Writing"
                                                   class="form-label">Writing</label>
                                            <input type="text"
                                                   id="Writing"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Reading"
                                                   class="form-label">Reading</label>
                                            <input type="text"
                                                   id="Reading"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Speaking"
                                                   class="form-label">Speaking</label>
                                            <input type="text"
                                                   id="Speaking"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Listening"
                                                   class="form-label">Listening</label>
                                            <input type="text"
                                                   id="Listening"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="bg-white p-2 border rounded-3 mb-3"
                                             dir="rtl">
                                            <a href="#"
                                               class="d-block mb-2"><small>مشاهده
                                                    مدرک</small> <i class="mdi mdi-arrow-left"></i></a>
                                            <input type="file"
                                                   id="file1"
                                                   class="form-control border  ">
                                        </div>
                                    </div>
                                </div>

                                <div class="border bg-light rounded-3 p-3 pb-0 mb-3"
                                     dir="ltr">
                                    <div class="d-flex align-items-center justify-content-between bg-white px-3 py-2 rounded-3 mb-4">
                                        <h3 class="my-0">IELTS</h3>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                    class="btn btn-link text-danger fs-4 p-1">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-soft-success dropdown-toggle my-1"
                                                        data-bs-toggle="dropdown">تائید شده
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       href="javascript: void(0);">تائید شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       href="javascript: void(0);">رد شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3"
                                                       href="javascript: void(0);">در انتظار
                                                        بررسی
                                                    </a>
                                                </div>
                                            </div>
                                            <button type="button"
                                                    class="btn btn-warning fw-bold waves-effect waves-light">
                                                ذخیره
                                            </button>
                                        </div>
                                    </div>

                                    <div class="reject-box mb-4"
                                         dir="rtl">
                                        <label for="reject-box-123"
                                               class="form-label text-danger">دلیل
                                            رد شدن</label>
                                        <textarea class="form-control is-invalid"
                                                  id="reject-box-123"
                                                  rows="5"></textarea>
                                    </div>

                                    <div class="d-flex align-items-end gap-2">
                                        <div class="mb-3">
                                            <label for="Overall"
                                                   class="form-label">Overall</label>
                                            <input type="text"
                                                   id="Overall"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Writing"
                                                   class="form-label">Writing</label>
                                            <input type="text"
                                                   id="Writing"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Reading"
                                                   class="form-label">Reading</label>
                                            <input type="text"
                                                   id="Reading"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Speaking"
                                                   class="form-label">Speaking</label>
                                            <input type="text"
                                                   id="Speaking"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Listening"
                                                   class="form-label">Listening</label>
                                            <input type="text"
                                                   id="Listening"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="bg-white p-2 border rounded-3 mb-3"
                                             dir="rtl">
                                            <a href="#"
                                               class="d-block mb-2"><small>مشاهده
                                                    مدرک</small> <i class="mdi mdi-arrow-left"></i></a>
                                            <input type="file"
                                                   id="file1"
                                                   class="form-control border is-valid ">
                                        </div>
                                    </div>
                                </div>

                            </div>


                        </div>

                    </div>

                    <div class="tab-pane"
                         id="tab3">
                        <div class="d-flex align-items-center border-bottom border-2 border-light pb-2 mb-2">
                            <h3 class="fw-bold flex-fill">وضعیت تحصیلی</h3>

                            <div class="btn-group">
                                <button type="button"
                                        class="btn btn-danger dropdown-toggle my-1"
                                        data-bs-toggle="dropdown">رد شده <i class="mdi mdi-chevron-down"></i></button>
                                <div class="dropdown-menu rounded-3">
                                    <a class="dropdown-item rounded-3 text-success"
                                       href="javascript: void(0);">تائید شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-danger"
                                       href="javascript: void(0);">رد شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-warning"
                                       href="javascript: void(0);">در انتظار ویرایش
                                    </a>
                                    <a class="dropdown-item rounded-3"
                                       href="javascript: void(0);">در انتظار بررسی
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-12 mb-3">
                                <div class="reject-box"
                                     style="display: none">
                                    <label for="reject-box-3"
                                           class="form-label text-danger">دلیل
                                        رد شدن</label>
                                    <textarea class="form-control is-invalid"
                                              id="reject-box-3"
                                              rows="5"></textarea>
                                </div>
                            </div>

                            <div class="col-12">

                                <label class="form-label">آخرین مدرک تحصیلی</label>
                                <div class="bg-light border rounded-3 p-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var00"
                                               checked="">
                                        <label class="form-check-label"
                                               for="var00">زیر دیپلم</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var11"
                                               checked="">
                                        <label class="form-check-label"
                                               for="var11">دیپلم</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var22">
                                        <label class="form-check-label"
                                               for="var22">کاردانی</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var44">
                                        <label class="form-check-label"
                                               for="var44">کارشناسی</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var55">
                                        <label class="form-check-label"
                                               for="var55">کارشناسی ارشد</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="flexRadioDefault"
                                               id="var66">
                                        <label class="form-check-label"
                                               for="var66">دکتری</label>
                                    </div>
                                </div>

                                <div class="border rounded-3 p-3 mb-3 mt-4">
                                    <h4 class="text-muted mb-3 mt-0">لیست مدارک تحصیلی</h4>
                                    <div class="d-flex align-items-center justify-content-start flex-wrap gap-2">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> مقطع ابتدایی
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> مقطع متوسطه
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> دیپلم
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> پیش دانشگاهی
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> کاردانی
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> کارشناسی
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i> کارشناسی ارشد
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                            <i class="mdi mdi-plus"></i>دکتری
                                        </button>
                                    </div>
                                </div>

                                <div class="border bg-light rounded-3 p-3 pb-0 mb-3">
                                    <div class="d-flex align-items-center justify-content-between bg-white px-3 py-2 rounded-3 mb-4">
                                        <h3 class="my-0">کاردانی</h3>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                    class="btn btn-link text-danger fs-4 p-1">
                                                <i class="mdi mdi-trash-can-outline"></i></button>
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-soft-success dropdown-toggle my-1"
                                                        data-bs-toggle="dropdown">تائید شده
                                                    <i class="mdi mdi-chevron-down"></i></button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       href="javascript: void(0);">تائید شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       href="javascript: void(0);">رد شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3"
                                                       href="javascript: void(0);">در انتظار
                                                        بررسی
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-end gap-2">
                                        <div class="flex-fill mb-3">
                                            <label for="Overall"
                                                   class="form-label">نام موسسه</label>
                                            <input type="text"
                                                   id="Overall"
                                                   class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Writing"
                                                   class="form-label">معدل</label>
                                            <input type="text"
                                                   id="Writing"
                                                   class="form-control text-center"
                                                   placeholder="0">
                                        </div>
                                        <div class="bg-white p-2 border rounded-3 mb-3"
                                             dir="rtl">
                                            <a href="#"
                                               class="d-block mb-2"><small>مشاهده
                                                    مدرک</small> <i class="mdi mdi-arrow-left"></i></a>
                                            <input type="file"
                                                   id="file1"
                                                   class="form-control border  ">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ شروع</label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ پایان</label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                    <div class="tab-pane"
                         id="tab4">
                        <div class="d-flex align-items-center border-bottom border-2 border-light pb-2 mb-2">
                            <h3 class="fw-bold flex-fill">سوابق شغلی</h3>

                            <div class="btn-group">
                                <button type="button"
                                        class="btn btn-warning dropdown-toggle my-1"
                                        data-bs-toggle="dropdown">در انتظار ویرایش <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu rounded-3">
                                    <a class="dropdown-item rounded-3 text-success"
                                       href="javascript: void(0);">تائید شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-danger"
                                       href="javascript: void(0);">رد شده
                                    </a>
                                    <a class="dropdown-item rounded-3 text-warning"
                                       href="javascript: void(0);">در انتظار ویرایش
                                    </a>
                                    <a class="dropdown-item rounded-3"
                                       href="javascript: void(0);">در انتظار بررسی
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-12 mb-3">
                                <div class="reject-box"
                                     style="display: none">
                                    <label for="reject-box-4"
                                           class="form-label text-danger">دلیل رد شدن</label>
                                    <textarea class="form-control is-invalid"
                                              id="reject-box-4"
                                              rows="5"></textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h4 class="text-muted m-0">لیست سوابق شغلی</h4>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary rounded-3 waves-effect waves-light">
                                        <i class="mdi mdi-plus"></i> افزودن سابقه
                                    </button>
                                </div>

                                <div class="border bg-light rounded-3 p-3 pb-0 mb-3">
                                    <div class="d-flex align-items-center justify-content-between bg-white py-2 pe-3 ps-2 rounded-3 mb-4">
                                        <div class="form-floating">
                                            <input type="text"
                                                   class="form-control"
                                                   placeholder="شماره شناسنامه"
                                                   id="number1">
                                            <label class="fw-normal"
                                                   for="number1">سمت شغلی شما...</label>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                    class="btn btn-link text-danger fs-4 p-1">
                                                <i class="mdi mdi-trash-can-outline"></i></button>
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-soft-success dropdown-toggle my-1"
                                                        data-bs-toggle="dropdown">تائید شده
                                                    <i class="mdi mdi-chevron-down"></i></button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       href="javascript: void(0);">تائید شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       href="javascript: void(0);">رد شده
                                                    </a>
                                                    <a class="dropdown-item rounded-3"
                                                       href="javascript: void(0);">در انتظار
                                                        بررسی
                                                    </a>
                                                </div>
                                            </div>
                                            <button type="button"
                                                    class="btn btn-warning fw-bold waves-effect waves-light">
                                                ذخیره
                                            </button>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-end gap-2">
                                        <div class="flex-fill mb-3">
                                            <label for="Overall"
                                                   class="form-label">محل فعالیت <small>(شرکت/موسسه)</small></label>
                                            <input type="text"
                                                   id="Overall"
                                                   class="form-control"
                                                   placeholder="مثال: شرکت فرانگر">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Overall"
                                                   class="form-label">بیمه بوده‌اید؟</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="flexRadioDefault"
                                                           id="single"
                                                           checked="">
                                                    <label class="form-check-label"
                                                           for="single">بله</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="flexRadioDefault"
                                                           id="couple">
                                                    <label class="form-check-label"
                                                           for="couple">خیر</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-white p-2 border rounded-3 mb-3"
                                             dir="rtl">
                                            <a href="#"
                                               class="d-block mb-2"><small>مشاهده
                                                    مدرک</small> <i class="mdi mdi-arrow-left"></i></a>
                                            <input type="file"
                                                   id="file1"
                                                   class="form-control border  ">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label for="Overall"
                                                       class="form-label">کشور</label>
                                                <select class="form-select">
                                                    <option disabled=""
                                                            selected="">انتخاب کنید
                                                    </option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label for="Overall"
                                                       class="form-label">استان/ایالت</label>
                                                <select class="form-select">
                                                    <option disabled=""
                                                            selected="">انتخاب کنید
                                                    </option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label for="Overall"
                                                       class="form-label">شهر</label>
                                                <select class="form-select">
                                                    <option disabled=""
                                                            selected="">انتخاب کنید
                                                    </option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label for="Overall"
                                                       class="form-label">آدرس محل فعالیت</label>
                                                <input type="text"
                                                       id="Overall"
                                                       class="form-control"
                                                       placeholder="خیابان، کوچه، ساختمان، پلاک، واحد">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ شروع</label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">تاریخ پایان</label>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">روز
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">ماه
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select class="form-select">
                                                            <option disabled=""
                                                                    selected="">سال
                                                            </option>
                                                            <option>1</option>
                                                            <option>2</option>
                                                            <option>3</option>
                                                            <option>4</option>
                                                            <option>5</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>


            <!-- end row -->
        </div>
        <!-- end card-body -->
    </div>
    <!-- end card -->
</div>
