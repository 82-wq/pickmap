@push("css")
    <style>
        .menu-container {
            overflow-y: hidden;
            overflow-x: auto;
        }

        .menu-container::-webkit-scrollbar {
            display: none;
        }

        .menu-container {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .menu-bar a {
            color: #666;
            font-weight: 600;
        }

        .menu-bar a:hover {
            color: #000;
        }
    </style>
@endpush

<div class="position-relative">
    <div id="menu-container" class="menu-container border-bottom" onmousedown="mouseDown=true"
         onmousemove="if(mouseDown){mouseMove =true}">
        <div class="smooth-r position-absolute top-0 end-0 d-flex justify-content-center align-items-center"
             style="bottom:-1px !important;transform: translateX(-100%) ;z-index: 99; width:20px"
        >
            <i class="fa fa-angle-left fs-3" style="color: #ddd"></i>
        </div>
        <div class="smooth-l position-absolute top-0 start-0 d-flex justify-content-center align-items-center"
             style="bottom:-1px !important;transform: translateX(100%) ;z-index: 99; width:20px"
        >
            <i class="fa fa-angle-left fs-3" style="transform: scale(-1);color: #ddd"></i>
        </div>
        <div class="menu-bar d-flex flex-nowrap">
            <div class="menu-item">
                <a href="#tab1"
                   onmouseup="selectMenu(this,'identity-information')"
                   id="identity-information-tab"
                   data-tab="1"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative identity-information text-nowrap">
                    <div class="d-flex" style="width: 20px" id="identity-information-status-container"></div>
                    {{__("Identity information")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab9"
                   onmouseup="selectMenu(this,'further-information')"
                   id="further-information-tab"
                   data-tab="9"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative further-information text-nowrap">
{{--                    <div class="d-flex" style="width: 20px" id="identity-information-status-container"></div>--}}
                    {{__("Further information")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab2"
                   onmouseup="selectMenu(this,'language-status')"
                   id="language-status-tab"
                   data-tab="2"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative language-status text-nowrap">
                    <div class="d-flex" style="width: 20px" id="language-status-container"></div>
                    {{__("Languages status")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab3"
                   onmouseup="selectMenu(this,'educational-status')"
                   id="educational-status-tab"
                   data-tab="3"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative educational-status text-nowrap">
                    <div class="d-flex" style="width: 20px" id="educational-status-container"></div>
                    {{__("Educational status")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab4"
                   onmouseup="selectMenu(this,'work-experience')"
                   id="work-experience-tab"
                   data-tab="4"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative work-experience text-nowrap">
{{--                    <div class="d-flex" style="width: 20px" id="work-experience-first-status-container"></div>--}}
                    {{__("Initial work experience")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab7"
                   onmouseup="selectMenu(this,'final-work-experience')"
                   id="final-work-experience-tab"
                   data-tab="7"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative final-work-experience text-nowrap">
                    <div class="d-flex" style="width: 20px" id="work-experience-status-container"></div>
                    {{__("Final work experience")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab_certificate"
                   onmouseup="selectMenu(this,'certificate')"
                   id="certificate-tab"
                   data-tab="7"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative certificate text-nowrap">
                    <div class="d-flex" style="width: 20px" id="certificate-status-container"></div>
                    {{__("Certificate")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab8"
                   onmouseup="selectMenu(this,'gap')"
                   id="gap-tab"
                   data-tab="8"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative gap text-nowrap">
                    <div class="d-flex" style="width: 20px" id="gap-status-container"></div>
                    {{__("User panel other")}}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab6"
                   onmouseup="selectMenu(this,'scenario')"
                   id="scenario-tab"
                   data-tab="6"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative scenario text-nowrap">
{{--                    <div class="d-flex" style="width: 20px"  id="scenario-status-container"></div>--}}
                    {{ __("scenario") }}
                </a>
            </div>
            <div class="menu-item">
                <a href="#tab10" user-id="{{ $user->id }}"
                   onmouseup="selectMenu(this,'formeighty')"
                   id="eighty-form-tab"
                   data-tab="10"
                   class="urlAddParameterUserTab d-flex align-items-center link gap-1 position-relative form-eighty formeighty text-nowrap">
{{--                    <div class="d-flex" style="width: 20px"  id="scenario-status-container"></div>--}}
                    {{ __("form eighty") }}
                </a>
            </div>
        </div>
    </div>
</div>



@push("js")
    <script defer="defer">
        let mouseDown = false;
        let mouseUp = false;
        let mouseMove = false;
        let isDown = false;
        let menuContainer = document.getElementById("menu-container");
        const slider = document.querySelector('.menu-container');
        let startX;
        let scrollLeft;

        window.onload = function (){
            showAndHideArrowMenu();
        }

        window.onresize = function () {
            showAndHideArrowMenu();
        }

        function selectMenu(object, item) {
            if (!mouseMove) {
                sectionBox(object, item)
                urlAddParameter('tab_id', item);
            }
            mouseMove = false;
            mouseDown = false;
        }

        if (document.dir === "ltr") {
            $('.smooth-r').removeClass('end-0').addClass('start-0');
            $('.smooth-l').removeClass('start-0').addClass('end-0');
        }

        function showAndHideArrowMenu() {
            if (menuContainer.scrollWidth > menuContainer.clientWidth) {
                $('.smooth-r').removeClass('d-none');
                $('.smooth-l').removeClass('d-none');
            } else {
                $('.smooth-r').addClass('d-none');
                $('.smooth-l').addClass('d-none');
            }
        }

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 1;
            slider.scrollLeft = scrollLeft - walk;
        });

        // $('.urlAddParameterUserTab').on('click',function (e) {
        //     urlAddParameter('tab_id', $(this).attr('data-id'));
        // });
    </script>
@endpush

