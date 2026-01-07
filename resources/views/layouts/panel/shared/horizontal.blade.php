<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            <div class="collapse navbar-collapse show"
                 id="topnav-menu-content">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none"
                           href="{{ url('/dashboard') }}">
                            <i class="fe-grid"></i>
                            {{ __("Dashboard") }}
                        </a>
                    </li>
                    @can('applies.index')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('applies') }}">
                                <i class="fe-file-minus"></i>
                                <span> {{ __("Apply") }} </span>
                            </a>
                        </li>
                    @endcan
                    {{--                    @can('medias.index')--}}
                    {{--                        <li class="nav-item dropdown">--}}
                    {{--                            <a class="nav-link dropdown-toggle arrow-none"--}}
                    {{--                               href="{{ url('medias') }}">--}}
                    {{--                                <i class="fe-folder"></i>--}}
                    {{--                                <span> {{ __("Document list") }} </span>--}}
                    {{--                            </a>--}}
                    {{--                        </li>--}}
                    {{--                    @endcan--}}



                    @canany(['installments.index','installments-v2.index'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="#"
                               id="topnav-layout"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="fe-dollar-sign"></i> {{ __("financial") }}
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu"
                                 aria-labelledby="topnav-layout">
                                @can('installments.index')
                                    <a href="{{ url('/installments') }}?order_by=id&order_by_value=DESC&pagination=1"
                                       class="dropdown-item">{{ __("Installments") }}</a>
                                @endcan
                                @can('installments-with-details.index')
                                    <a href="{{ url('/v2/installments') }}"
                                       class="dropdown-item">{{ __("Financial affairs with installment details") }}</a>
                                @endcan
                                @can('installments-with-details.index')
                                    <a href="{{ url('/v2/installments-reports') }}"
                                       class="dropdown-item">گزارش‌گیری مالی</a>
                                @endcan
                            </div>
                        </li>

                    @endcanany

                    @can('evaluatorfee.index')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ route('evaluatorfee.index') }}">
                                <i class="fe-file-minus"></i>
                                <span> {{ __("Evaluator fee") }} </span>
                            </a>
                        </li>
                    @endcan
                    @can('addresses.index')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('addresses') }}">
                                <i class="fe-map-pin"></i>
                                <span> {{ __("Addresses") }} </span>
                            </a>
                        </li>
                    @endcan
                    @can('study-visa-grant.index')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('study-visa-grant') }}">
                                <i class="fe-map-pin"></i>
                                <span> {{ __("Study grant") }} </span>
                            </a>
                        </li>
                    @endcan
                    @can('users.index')
                        @hasrole('sale')

                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle arrow-none"
                                   href="{{ url('users-v2') }}">
                                    <i class="fe-users"></i>
                                    <span> {{ __("Users") }} </span>
                                </a>
                            </li>
                        @endhasrole
                    @endcan

                    @can('accounting.index')
                        <li class="nav-item dropdown  d-none">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('step/accounting') }}">
                                <i class="fe-sliders"></i>
                                <span> {{ __("Accounting Step") }} </span>
                            </a>
                        </li>
                    @endcan

                    @can('executive.index')
                        <li class="nav-item dropdown d-none">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('step/executive') }}">
                                <i class="fe-check-square"></i>
                                <span> {{ __("Executive Step") }} </span>
                            </a>
                        </li>
                    @endcan

                    @can('introductions.index')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="{{ url('introductions') }}">
                                <i class="fe-check-circle"></i>
                                <span> {{ __("Introduction") }} </span>
                            </a>
                        </li>
                    @endcan
                    @can('tickets.index')
                        @hasrole('sale')

                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle arrow-none"
                                   href="{{ url('tickets?status=waiting&apply_status=in_progress') }}">
                                    <i class="fas fa-comments " style="    color: #c1c1c1;"></i>
                                    <span> {{ __("Tickets") }} </span>
                                </a>
                            </li>
                        @endhasrole
                    @endcan

                    @canany(['applies.report','lineupreport.index','operator-skill-report.index','apply-label-report.index','apply-label-report-multi.index','final-work-experience-report.index','apply-label-changes-report.index'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="#"
                               id="topnav-layout"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="fe-users me-1"></i> {{ __("Applies report") }}
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu"
                                 aria-labelledby="topnav-layout">
                                @can('apply-contract-reports.index')
                                    <a href="{{ url('/apply-contract-reports') }}"
                                       class="dropdown-item">
                                        قراردادها
                                    </a>
                                @endcan
                                <hr class="my-1">

                                @can('apply-label-changes-report.index')
                                    <a href="{{ route('apply-label-changes-report.index') }}"
                                       class="dropdown-item">
                                        تاریخچه تغییر کارت پرونده
                                    </a>
                                @endcan
                                @can('apply-label-report.index')
                                    <a href="{{ route('apply-label-report.index') }}?visa_id="
                                       class="dropdown-item">
                                        کارت فعلی پرونده
                                    </a>
                                @endcan
                                @canany(['invitations-report.index','eoi-report.index','apply-assessments-report.index'])
                                    <hr class="my-1">
                                    @can('apply-assessments-report.index')
                                        <a href="{{ route('apply-assessments-report.index') }}"
                                           class="dropdown-item">
                                            اسسمنت
                                        </a>
                                    @endcan
                                    @can('eoi-report.index')
                                        <a href="{{ route('eoi-report.index') }}"
                                           class="dropdown-item">
                                            EOI
                                        </a>
                                    @endcan
                                    @can('invitations-report.index')
                                        <a href="{{ route('invitations-report.index') }}"
                                           class="dropdown-item">
                                            دعوتنامه
                                        </a>
                                    @endcan
                                @endcanany


                                <hr class="my-1">
                                @can('final-work-experience-report.index')
                                    <a href="{{ route('final-work-experience-report.index') }}"
                                       class="dropdown-item">
                                        سوابق شغلی
                                    </a>
                                @endcan
                                @can('assessments-made-report.index')
                                    <a href="{{ route('assessments-made-report.index') }}"
                                       class="dropdown-item">
                                        اسسمنت‌های اقدام شده (کلاینت)
                                    </a>
                                @endcan


                                <hr class="my-1">

                                @can('student-visa-supervisor-report.index')
                                    <a href="{{ route('student-visa-supervisor-report.index') }}"
                                       class="dropdown-item">
                                        {{ __("Academic supervisor report") }}
                                    </a>
                                @endcan
                                @can('admission-report.index')
                                    <a href="{{ route('admission-report.index') }}"
                                       class="dropdown-item">
                                        پذیرش تحصیلی
                                    </a>
                                @endcan
                                @can('field-selection-report.index')
                                    <a href="{{ route('field-selection-report.index') }}"
                                       class="dropdown-item">
                                        انتخاب رشته
                                    </a>
                                @endcan

                                <hr class="my-1">
                                @can('business-information-report.index')
                                    <a href="{{ route('business-information-report.index') }}"
                                       class="dropdown-item">
                                        اطلاعات بیزینسی
                                    </a>
                                @endcan
                            </div>
                        </li>
                    @endcanany

                    @canany(['applies.report','bells.index','contactus.index','motivational.index','notes.index','action_plan.index','user_alert.index'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="#"
                               id="topnav-layout"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="fe-sliders me-1"></i> {{ __("Other") }}
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu"
                                 aria-labelledby="topnav-layout">
                                @can('action_plan.index')
                                    <a href="{{ url('actionplans') }}"
                                       class="dropdown-item">{{ __("Action Plans") }}</a>
                                @endcan
                                @can('user_alert.index')
                                    <a href="{{ url('user-alerts') }}"
                                       class="dropdown-item">{{ __("User Alerts") }}</a>
                                @endcan
                                @can('bells.index')
                                    <a href="{{ url('bells') }}"
                                       class="dropdown-item">{{ __("Bells") }}</a>
                                @endcan
                                @can('contactus.index')
                                    <a href="{{ route('contactus.index') }}"
                                       class="dropdown-item">{{ __("Contact Us") }}</a>
                                @endcan
                                @can('chats.index')
                                    <a href="{{ route('chats.index') }}"
                                       class="dropdown-item d-none">{{ __("Chat") }}</a>
                                @endcan
                                @can('filenotes.index')
                                    <a href="{{ route('filenotes.index') }}"
                                       class="dropdown-item d-none">{{ __("File Note") }}</a>
                                @endcan
                                @can('reservations.index')
                                    <a href="{{ route('reservations.index') }}"
                                       class="dropdown-item d-none">{{ __("Reservations") }}</a>
                                @endcan
                                @can('motivational.index')
                                    <a href="{{ route('motivational.index') }}"
                                       class="dropdown-item">{{ __("Motivational Phrases") }}</a>
                                @endcan
                                @can('notes.index')
                                    <a href="{{ route('notes.index') }}"
                                       class="dropdown-item">{{ __("Notes") }}</a>
                                @endcan
                                @can('critics_and_suggestions.index')
                                    <a href="{{ route('critics-and-suggestions.index') }}"
                                       class="dropdown-item">{{ __("Critics and suggestions") }}</a>
                                @endcan
                            </div>
                        </li>
                    @endcanany

                    @canany(['visas.index','categories.index','lineups.index','documents.index','services.index','events.index','roles.index','missions.index','forms.index','groups.index','countries.index','states.index','cities.index','institutes.index',])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none"
                               href="#startSetting"
                               id="topnav-layout"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="fe-settings me-1"></i> {{ __("Starting Setting") }}
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" id="startSetting"
                                 aria-labelledby="topnav-layout">
                                <ul class="sub-menu list-unstyled">
                                    @canany(['documents.index','templates.index','categories.index','template-categories.index'])
                                        <li class="nav-item dropdown">
                                            <a href="#applydocument"
                                               class="dropdown-item dropdown-toggle px-2"
                                               role="button"
                                               data-bs-toggle="dropdown"
                                               aria-haspopup="true"
                                               aria-expanded="false">
                                                <span class="menu-text">{{  __('Apply document') }}</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="dropdown-menu" id="applydocument">
                                                <ul class="sub-menu list-unstyled">
                                                    @can('documents.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('documents.index') }}"
                                                               class="dropdown-item">{{ __("Documents config") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('templates.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('templates.index') }}"
                                                               class="dropdown-item">{{ __("Templates") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('templates.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('template-categories.index') }}"
                                                               class="dropdown-item">{{ __("Template category") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('categories.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('categories.index') }}"
                                                               class="dropdown-item">{{ __("Categories config") }}</a>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </li>
                                    @endcanany



                                    @canany(['groups.index','forms.index','missions.index'])
                                        <li class="nav-item dropdown">
                                            <a href="#steps"
                                               class="dropdown-item dropdown-toggle px-2"
                                               role="button"
                                               data-bs-toggle="dropdown"
                                               aria-haspopup="true"
                                               aria-expanded="false">
                                                <span class="menu-text">{{  __('Steps') }}</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="dropdown-menu" id="steps">
                                                <ul class="sub-menu list-unstyled">
                                                    @can('groups.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('groups.index') }}"
                                                               class="dropdown-item">{{ __("Groups config") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('forms.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('forms.index') }}"
                                                               class="dropdown-item">{{ __("Forms config") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('missions.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('missions.index') }}"
                                                               class="dropdown-item">{{ __("Missions config") }}</a>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </li>
                                    @endcanany


                                    @can('visas.index')
                                        <li class="nav-item">
                                            <a href="{{ route('visas.index') }}"
                                               class="dropdown-item">{{ __("Visa config") }}</a>
                                        </li>
                                    @endcan
                                    @can('contract_package.index')
                                        <li class="nav-item">
                                            <a href="{{ route('contract-package.index') }}"
                                               class="dropdown-item">{{ __("Packages") }}</a>
                                        </li>
                                    @endcan
                                    @can('lineups.index')
                                        <li class="nav-item">
                                            <a href="{{ route('lineups.index') }}"
                                               class="dropdown-item">{{ __("Lineup config") }}</a>
                                        </li>
                                    @endcan

                                    @can('errors.index')
                                        <li class="nav-item">
                                            <a href="{{ route('errors.index') }}"
                                               class="dropdown-item">{{ __("Errors config") }}</a>
                                        </li>
                                    @endcan
                                    @can('services.index')
                                        <li class="nav-item">
                                            <a href="{{ route('services.index') }}"
                                               class="dropdown-item">{{ __("Services") }}</a>
                                        </li>
                                    @endcan
                                    @can('groupservicesassignment.index')
                                        <li class="nav-item">
                                            <a href="{{ route('group-services-assignment.index') }}"
                                               class="dropdown-item">{{ __("Group services assignment") }}</a>
                                        </li>
                                    @endcan

                                    @can('survey.index')
                                        <li class="nav-item">
                                            <a href="{{ route('survey.index') }}"
                                               class="dropdown-item">{{ __("Survey Setting") }}</a>
                                        </li>
                                    @endcan

                                    @can('events.index')
                                        <li class="nav-item">
                                            <a href="{{ route('events.index') }}"
                                               class="dropdown-item">{{ __("Events") }}</a>
                                        </li>
                                    @endcan

                                        @can('stories.index')
                                            <li class="nav-item">
                                                <a href="{{ url('/stories') }}"
                                                   class="dropdown-item">{{ __("Stories") }}</a>
                                            </li>
                                        @endcan
                                        @can('compasses.index')
                                            <li class="nav-item">
                                                <a href="{{ url('/compasses') }}"
                                                   class="dropdown-item">{{ __("Compass") }}</a>
                                            </li>
                                        @endcan


                                        @canany(['success-ways.index','success-way-categories.index'])
                                            <li class="nav-item dropdown">
                                                <a href="#steps"
                                                   class="dropdown-item dropdown-toggle px-2"
                                                   role="button"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false">
                                                    <span class="menu-text">مسیر راه موفقیت</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <div class="dropdown-menu" id="steps">
                                                    <ul class="sub-menu list-unstyled">
                                                        @can('success-ways.index')
                                                            <li class="nav-item">
                                                                <a href="{{ route('success-ways.index') }}"
                                                                   class="dropdown-item">
                                                                    مراحل مسیر موفقیت
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('success-way-categories.index')
                                                            <li class="nav-item">
                                                                <a href="{{ route('success-way-categories.index') }}"
                                                                   class="dropdown-item">
                                                                    هدف‌های درونی و جوایز
                                                                </a>
                                                            </li>
                                                        @endcan

                                                    </ul>
                                                </div>
                                            </li>
                                        @endcanany

                                    @canany(['roles.index','permissions.index'])
                                        <hr class="my-1"/>
                                        <li class="nav-item dropdown">
                                            <a href="#menuRole"
                                               class="dropdown-item dropdown-toggle arrow-none"
                                               role="button"
                                               data-bs-toggle="dropdown"
                                               aria-haspopup="true"
                                               aria-expanded="false"
                                            >
                                                <span
                                                    class="menu-text">{{  __('Role') }}</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="dropdown-menu" id="menuRole">
                                                <ul class="sub-menu list-unstyled">
                                                    <li class="nav-item">
                                                        <a href="{{ route('roles.index') }}"
                                                           class="dropdown-item">{{ __("Role") }}</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="{{ route('permissions.index') }}"
                                                           class="dropdown-item">{{ __("Permission") }}</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    @endcanany

                                    @canany(['cities.index','countries.index','states.index'])
                                        <hr class="my-1"/>
                                        <li class="nav-item dropdown">
                                            <a href="#menuLocation"
                                               class="dropdown-item dropdown-toggle arrow-none"
                                               role="button"
                                               data-bs-toggle="dropdown"
                                               aria-haspopup="true"
                                               aria-expanded="false">
                                                <span
                                                    class="menu-text">{{  __('Location') }}</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="dropdown-menu" id="menuLocation">
                                                <ul class="sub-menu list-unstyled">


                                                    @can('countries.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('countries.index') }}"
                                                               class="dropdown-item">{{ __("Country config") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('states.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('states.index') }}"
                                                               class="dropdown-item">{{ __("State config") }}</a>
                                                        </li>
                                                    @endcan
                                                    @can('cities.index')
                                                        <li class="nav-item">
                                                            <a href="{{ route('cities.index') }}"
                                                               class="dropdown-item">{{ __("City config") }}</a>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </li>
                                    @endcanany

                                    @canany(['institutes.index','campuses.index'])
                                        <h rlass="my-1">
                                            <li class="nav-item dropdown">
                                                <a href="#menuInstitutes"
                                                   class="dropdown-item dropdown-toggle arrow-none"
                                                   role="button"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false"
                                                >
                                                <span
                                                    class="menu-text">{{  __('Institute') .'/'. __('Campus name') }}</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <div class="dropdown-menu" id="menuInstitutes">
                                                    <ul class="sub-menu list-unstyled">
                                                        <li class="nav-item">
                                                            <a href="{{ route('institutes.index') }}"
                                                               class="dropdown-item">{{  __('Institute')  }}</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a href="{{ route('campuses.index') }}"
                                                               class="dropdown-item">{{  __('Campus name')  }}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                    @endcanany

                                </ul>


                            </div>
                        </li>
                    @endcan
                </ul> <!-- end navbar-->
            </div> <!-- end .collapsed-->
        </nav>
    </div> <!-- end container-fluid -->
</div> <!-- end topnav-->
