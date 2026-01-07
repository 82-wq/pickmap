<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col">


                <div class="sw-parent-user bg-light rounded-3 p-2 mb-3" id="main-user">
                    <div class="d-flex align-items-center gap-3 pb-2 mb-2 border-bottom">
                        <img class="rounded-3"
                             src="{{ $user->avatar_url }}"
                             width="90px"
                             height="90px"
                             alt="">
                        <div>
                            <h3 class="mb-2 mt-0 fw-bold">{{ $user->full_name }}</h3>
                            <h6 class="mb-1 text-muted">{{ __("Registration time") }}</h6>
                            <h5 class="my-0 text-secondary">{{ changeDateFormat($user->created_at,$user->format_date) }}</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="flex-fill">
                            @if(!empty($user->applies))
                                @foreach($user->applies as $apply)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary waves-effect waves-light">
                                        {{ $apply->visa ? $apply->visa->just_name : null}}
                                    </button>
                                @endforeach
                            @endif
                        </div>
                        <span class="text-muted" onclick="showContent(this,{{ $user->id }},true)"><small>{{ __("Edit") }}</small> <i class="mdi mdi-arrow-left"></i></span>
                    </div>
                </div>


                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("Spouse") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-bs-target="#addUserToFamilyModal"
                           data-bs-whatever="add-partner"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>

                    @if($user->partner)
                        <div class="sw-user-list d-flex justify-content-between align-items-center"
                             onclick="showContent(this,{{ $user->partner->id }})">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->partner->avatar_url }}"
                                     class="item-img"
                                     alt="">
                                <div>
                                    <h5 class="mt-0 mb-1">{{ $user->partner->full_name }}</h5>
                                    <a href="#"
                                       class="fs-6 text-muted">مشاهده پرونده 188 <i class="mdi mdi-arrow-left"></i></a>
                                </div>
                            </div>
                            <span class="text-muted"><small>{{ __("Edit") }}</small> <i class="mdi mdi-arrow-left"></i></span>
                        </div>
                    @endif
                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("children") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-bs-target="#addUserToFamilyModal"
                           data-bs-whatever="add-child"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    @if(!empty($user->children[0]))
                        @foreach($user->children as $child)
                            <div class="sw-user-list d-flex justify-content-between align-items-center"
                                 onclick="showContent(this,{{ $child->id }})">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $child->avatar_url }}"
                                         class="item-img"
                                         alt="">
                                    <div>
                                        <h5 class="mt-0 mb-1">{{ $child->full_name }}</h5>
                                    </div>
                                </div>
                                <span class="text-muted"><small>{{ __("Edit") }}</small> <i class="mdi mdi-arrow-left"></i></span>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("Parents") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-bs-target="#addUserToFamilyModal"
                           data-bs-whatever="add-family"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    @if(!empty($user->father))
                        <div class="sw-user-list d-flex justify-content-between align-items-center"
                             onclick="showContent(this,{{ $user->father->id }})">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->father->avatar_url }}"
                                     class="item-img"
                                     alt="">
                                <div>
                                    <h5 class="mt-0 mb-1">{{ $user->father->full_name }}</h5>
                                </div>
                            </div>
                            <span class="text-muted"><small>{{ __("Edit") }}</small> <i class="mdi mdi-arrow-left"></i></span>
                        </div>
                    @endif

                    @if(!empty($user->mother))
                        <div class="sw-user-list d-flex justify-content-between align-items-center"
                             onclick="showContent(this,{{ $user->mother->id }})">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->mother->avatar_url }}"
                                     class="item-img"
                                     alt="">
                                <div>
                                    <h5 class="mt-0 mb-1">{{ $user->mother->full_name }}</h5>
                                </div>
                            </div>
                            <span class="text-muted"><small>{{ __("Edit") }}</small> <i class="mdi mdi-arrow-left"></i></span>
                        </div>
                    @endif

                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("sister and brother") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-bs-target="#addUserToFamilyModal"
                           data-bs-whatever="add-family"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>

                    <div class="sw-user-list d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="../assets/images/users/user-1.jpg"
                                 alt="">
                            <div>
                                <h5 class="mt-0 mb-1">مهرانه مجلل</h5>
                            </div>
                        </div>
                        <span class="text-muted"><small>ویرایش</small> <i class="mdi mdi-arrow-left"></i></span>
                    </div>
                    <div class="sw-user-list d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="../assets/images/users/user-1.jpg"
                                 alt="">
                            <div>
                                <h5 class="mt-0 mb-1">منیژه قاسم‌زاده</h5>
                            </div>
                        </div>
                        <span class="text-muted"><small>ویرایش</small> <i class="mdi mdi-arrow-left"></i></span>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- end card-body -->
</div>


