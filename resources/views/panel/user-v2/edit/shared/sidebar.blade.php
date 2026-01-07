<div class="card" id="UserSideBarMenu">
    <div class="card-body collapse navbar-collapse">
        <h3>{{ __("Profile") }} <span class="user_full_name"></span></h3>
        <ul class="menu p-0 m-0">
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=identityInformation' }}"
                   class="menu-link {{ request()->get('section') == 'identityInformation' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                      <img src="{{ asset('assets/panel/images/icons/user-information.png') }}" width="20px" height="20px"
                           alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Identity information") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=oldPassport' }}"
                   class="menu-link {{ request()->get('section') == 'oldPassport' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/old-passport.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Previous passport information") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=military' }}"
                   class="menu-link {{ request()->get('section') == 'section' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/militiry.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Military") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=birthCertificateChange' }}"
                   class="menu-link {{ request()->get('section') == 'birthCertificateChange' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/user-information.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                     {{ __("Birth certificate change") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=address' }}"
                   class="menu-link {{ request()->get('section') == 'address' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/location.png') }}" width="20px" height="20px" alt=" " style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                    {{ __("Address") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=relativesLivingInAustralia' }}"
                   class="menu-link {{ request()->get('section') == 'relativesLivingInAustralia' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/australia.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                     {{ __("Relatives living in Australia") }}
                                </span>
                </a>
            </li>


            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=language' }}"
                   class="menu-link {{ request()->get('section') == 'language' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                       <img src="{{ asset('assets/panel/images/translate.png') }}" width="20px" height="20px" alt="">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Language status") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=educations' }}"
                   class="menu-link {{ request()->get('section') == 'educations' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                         <img src="{{ asset('assets/panel/images/teacher.png') }}" width="20px" height="20px" alt="">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Educational background") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=workExperience' }}"
                   class="menu-link {{ request()->get('section') == 'workExperience' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/briefcase.png') }}" width="20px" height="20px" alt="">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Early career history") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=finalWorkExperience' }}"
                   class="menu-link {{ request()->get('section') == 'finalWorkExperience' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/brifecase-tick.png') }}" width="20px" height="20px"
                             alt="">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Final employment history") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=certificate' }}"
                   class="menu-link {{ request()->get('section') == 'certificate' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/note-2.png') }}" width="20px" height="20px" alt="">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Certificates and miscellaneous documents") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=visaOldTravels' }}"
                   class="menu-link {{ request()->get('section') == 'visaOldTravels' ? 'active' : '' }}">
                     <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/old-visa.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                    {{ __("History of visas") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=trip-history' }}"
                   class="menu-link {{ request()->get('section') == 'trip-history' ? 'active' : '' }}">
                     <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/airplane.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                    {{ __("Travel history") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=assessments' }}"
                   class="menu-link {{ request()->get('section') == 'assessments' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/old-visapick-assessment.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                    {{ __("Assessments already done") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=citizenship' }}"
                   class="menu-link {{ request()->get('section') == 'citizenship' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/citizenship.png') }}" width="20px" height="20px" alt="" style="opacity: 0.5;">
                    </span>
                    <span class="menu-text px-1">
                                    {{ __("Citizenship record") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=permanentResidency' }}"
                   class="menu-link {{ request()->get('section') == 'permanentResidency' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/address.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                                     {{ __("Permanent residence record") }}
                                </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=assessmentsMade' }}"
                   class="menu-link {{ request()->get('section') == 'assessmentsMade' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/old-visapick-assessment.png') }}" width="20px" height="20px"
                             alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Assessments made in Visapeak") }}
                    </span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=scenario' }}"
                   class="menu-link {{ request()->get('section') == 'scenario' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/form-80.png') }}" width="20px" height="20px"
                             alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Scenario") }}
                    </span>
                </a>
            </li>


            <li class="menu-item">
                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=form80' }}"
                   class="menu-link {{ request()->get('section') == 'form80' ? 'active' : '' }}">
                    <span class="menu-icon font-16">
                        <img src="{{ asset('assets/panel/images/icons/senario.png') }}" width="20px" height="20px" alt="" style="opacity: 0.69;">
                    </span>
                    <span class="menu-text px-1">
                        {{ __("Form 80 client") }}
                    </span>
                </a>
            </li>
















{{--            <li class="menu-item">--}}
{{--                <a href="{{ url()->current() .'?user_id='.request()->get('user_id').'&section=previousActions' }}"--}}
{{--                   class="menu-link">--}}
{{--                    <span class="menu-icon font-16">--}}
{{--                        <img src="{{ asset('assets/panel/images/document-previous.png') }}" width="20px" height="20px"--}}
{{--                             alt="">--}}
{{--                    </span>--}}
{{--                    <span class="menu-text px-1">--}}
{{--                        {{ __("Previous actions") }}--}}
{{--                    </span>--}}
{{--                </a>--}}
{{--            </li>--}}


        </ul>
    </div>
</div>
