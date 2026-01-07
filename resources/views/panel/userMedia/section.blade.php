@php
    $columns = [
        ["name" => "ID", "data"=> "id", "className"=> "text-center"],
        ["name" => "Document Type", "data"=> 'document_id', "className"=> "text-center"],
        ["name" => "User", "data"=> 'user_id', "className"=> "text-center"],
        ["name" => "Category", "data"=> "category_id","className"=> "text-center"],
        ["name" => "Status", "data"=> 'status', "className"=> "text-center"],
        ["name" => "Upload Media", "data"=> 'upload_media', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp


<div class="card">
    <div class="card-body">

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold">مدارک پرونده</h4>
                <p class="text-muted mb-0">لیست مدارک پرونده تمام اعضای این پرونده</p>
            </div>
            @include('components.html.button',[
               'name'=>'installments',
               'title' => 'Attaching documents',
               'icon' => 'fe-plus',
               'btnClass' => 'btn-lg btn-primary',
               'modal' => true,
               'target' => 'createMediaModal'
            ])
        </div>

        <table class="table base-table nowrap w-100">
            <thead>
            <tr>
                <th class="fw-normal">نوع مدرک</th>
                <th class="fw-normal">کاربر</th>
                <th class="fw-normal">دسته بندی</th>
                <th class="fw-normal">وضعیت</th>
                <th class="fw-normal">وضعیت ارسال مدارک</th>
                <th class="invisible">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><span class="fw-bold">کارت ملی</span></td>
                <td><span class="text-muted">جمال عمادپور</span></td>
                <td><span class="text-muted">هویتی</span></td>
                <td><span class="badge badge-soft-danger font-14 fw-normal">رد شده</span></td>
                <td><span class="badge badge-soft-success font-14 fw-normal">تائید شده</span></td>
                <td>
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        @include('components.html.button',[
                           'icon' => 'fe-trash',
                           'btnClass' => 'btn-link text-danger p-0',
                        ])
                        @include('components.html.button',[
                           'title' => 'View and review',
                           'btnClass' => 'btn-sm btn-soft-primary',
                           'modal' => true,
                           'target' => 'changeStatusMediaModal'
                        ])
                    </div>
                </td>
            </tr>
            </tbody>
        </table>


        <br><br><br><br><br><br><br><br><br><br>

        <div class="mb-3 d-flex justify-content-end">
            @include('components.html.button',[
               'name'=>'installments',
               'title' => 'Create new',
               'btnClass' => 'btn-danger',
               'modal' => true,
               'target' => 'createNewMediaModal'
            ])
        </div>
        @include('panel.media.filter',['showUserList'=>false,'showVisaList'=>false])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('medias.index')])
    </div>


    @include('panel.media.changeStatusMediaModal')
    @include('panel.media.UploadMediaScript')
    @include('panel.media.createNewMediaModal')
</div>


<div class="modal fade" id="createMediaModal" tabindex="-1" role="dialog" aria-labelledby="createMediaModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content rounded-3">

            <div class="modal-header p-3">
                <h4 class="modal-title" id="createMediaModalLabel">افزودن مدرک به پرونده</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
            </div>

            <div class="modal-body p-3">
                <div class="row">
                    <div class="col-12 col-md-6">

                        <h4 class="fw-normal">انتخاب کاربر</h4>
                        <h6 class="text-muted fw-normal mb-3">کاربرانی که میخواهید مدرک از آنها دریافت کنید</h6>
                        <div class="row gx-2">
                            <div class="col-6 mb-2">
                                <div class="bg-light border rounded-3 shadow-hover cursor-pointer px-2 py-1">
                                    <span class="d-block font-16 m-1 mb-0">جمال عمادپور</span>
                                    <span class="d-block font-12 text-muted m-1 mt-0">نفر اصلی پرونده</span>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="bg-soft-primary border border-primary rounded-3 shadow-hover cursor-pointer px-2 py-1">
                                    <span class="d-block font-16 m-1 mb-0 text-primary">جمال عمادپور</span>
                                    <span class="d-block font-12 text-muted m-1 mt-0">نفر اصلی پرونده</span>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="bg-light border rounded-3 shadow-hover cursor-pointer px-2 py-1">
                                    <span class="d-block font-16 m-1 mb-0">جمال عمادپور</span>
                                    <span class="d-block font-12 text-muted m-1 mt-0">نفر اصلی پرونده</span>
                                </div>
                            </div>
                        </div>

                        <hr class="bg-light mb-4">

                        <h4 class="fw-normal mb-3">انتخاب از انواع مدارک</h4>
                        <div class="d-flex align-items-center gap-2 border rounded-3 p-2 ps-3">
                            <input type="search" class="form-control border-0 rounded-0 p-0" autocomplete="off"
                                   placeholder="جستجو میان مدارک...">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light d-flex align-items-center gap-1 dropdown-toggle"
                                        type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                    تمام موارد <i class="fe-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item active" href="#">تمام موارد</a>
                                    <a class="dropdown-item" href="#">هویتی</a>
                                    <a class="dropdown-item" href="#">شواهد مدیریتی</a>
                                    <a class="dropdown-item" href="#">استخدام</a>
                                </div>
                            </div>
                        </div>

                        <div class="p-2 pt-1 mt-2" style="max-height: 200px; overflow-y: auto;">
                            <div
                                class="d-flex align-items-center justify-content-between border-bottom border-light py-2">
                                <span class="fw-bold">کارت ملی</span>
                                @include('components.html.button',[
                                   'title' => 'Add',
                                   'icon' => 'fe-plus',
                                   'btnClass' => 'btn-sm btn-soft-primary',
                                ])
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-between border-bottom border-light py-2">
                                <span class="fw-bold">کارت ملی</span>
                                @include('components.html.button',[
                                   'title' => 'Add',
                                   'icon' => 'fe-plus',
                                   'btnClass' => 'btn-sm btn-soft-primary',
                                ])
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-between border-bottom border-light py-2">
                                <span class="fw-bold">کارت ملی</span>
                                @include('components.html.button',[
                                   'title' => 'Add',
                                   'icon' => 'fe-plus',
                                   'btnClass' => 'btn-sm btn-soft-primary',
                                ])
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-between border-bottom border-light py-2">
                                <span class="fw-bold">کارت ملی</span>
                                @include('components.html.button',[
                                   'title' => 'Add',
                                   'icon' => 'fe-plus',
                                   'btnClass' => 'btn-sm btn-soft-primary',
                                ])
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-between border-bottom border-light py-2">
                                <span class="fw-bold">کارت ملی</span>
                                @include('components.html.button',[
                                   'title' => 'Add',
                                   'icon' => 'fe-plus',
                                   'btnClass' => 'btn-sm btn-soft-primary',
                                ])
                            </div>
                        </div>

                    </div>

                    <div class="col-12 col-md-6">
                        <div class="bg-light rounded-3 p-3 h-100">
                            <h5 class="text-muted fw-normal">مدارک الصاق شده به پرونده</h5>
                            <hr>
                            <div class="h-100 overflow-auto">
                                <div class="d-flex text-align-center bg-white rounded-3 py-2 px-3 mb-2">
                                    <span class="fw-bold" style="min-width: 150px;">پاسپورت</span>
                                    <span class="flex-fill text-muted">سید جمال عمادپور</span>
                                    <a href="#" class="text-danger"><i class="fe-x"></i></a>
                                </div>
                                <div class="d-flex text-align-center bg-white rounded-3 p-2 ps-3 mb-2">
                                    <span class="fw-bold" style="min-width: 150px;">شناسنامه</span>
                                    <span class="flex-fill text-muted">سید جمال عمادپور</span>
                                    <a href="#" class="text-danger"><i class="fe-x"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer p-3 shadow">
                @include('components.html.button',[
                   'title' => 'Save and add documents',
                   'btnClass' => 'btn-primary',
                   'modal' => true,
                   'target' => 'changeStatusMediaModal'
                ])
            </div>
        </div>
    </div>
</div>
