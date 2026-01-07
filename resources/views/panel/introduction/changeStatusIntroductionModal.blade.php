<div class="modal fade" id="changeStatusIntroductionModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="introduction-info-modal-body">

                <div class="row py-2 mb-2">
                    <div class="col-md-6 col-12">
                        <h3 class="text-center mb-3">
نام کلاینت
                        </h3>
                        <div class="user-information text-center m-auto">
                            <img  src="{{ auth()->user()->avatar_url }}" class="rounded-circle d-block m-auto mb-3 " id="avatar_url" width="150px" height="150px" alt="">
                            <p id="username" class="font-18 "></p>
                            <p class="badge bg-primary text-white mx-2 " id="user_visa_full_name"></p>
                            <a href="" id="user-apply-link" target="_blank">
                                <i class="fe-file-text"></i>
                                {{ __("نمایش پرونده") }}
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <h3 class="text-center mb-3">
                            {{ __('Personal introduced') }}
                        </h3>
                        <div>
                            <p class="fw-bold">
                                <span id="full_name"></span> (<span id="mobile"></span>)
                            </p>
                            <p class="fw-bold">
                                <span id="description"></span>
                            </p>
                            <p class="fw-bold">
                                {{ __("Visa name") }}: <span class="ms-1" id="referred_visa_name"></span>
                            </p>
                            <p class="fw-bold">
                                {{ __("Follow up status") }}: <span id="statusRequest"></span>
                            </p>
                            <p>
                                <span id="clientNote"></span>
                            </p>

                            <div id="RewardSection">
                                <hr>
                                <p class="fw-bold">
                                    {{ __("Selected Reward") }}: <span id="Reward"></span>
                                </p>
                                <p class="fw-bold">
                                    {{ __("Paid Status") }}: <span id="paid_statusRequest"></span>
                                </p>
                            </div>
                            <div id="SystemWaitingRewardSection">
                                <hr>
                                <div class="alert alert-info" role="alert"><i class="mdi mdi-alert-circle-outline me-2"></i> {{ __("The system is waiting for the user to choose her reward") }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">

                    <div id="SectionStatus">
                        <form action="#"
                              data-method="PATCH"
                              method="POST"
                              class="formAjax"
                              data-close-modal-after="true"
                              data-modal-id="changeStatusIntroductionModal"
                              data-table-reload="true"
                              data-flash="true">
                            @csrf
                            @method("PATCH")
                            <input name="introduction_id" class="introduction_id" type="hidden" value="">
                            <div class="col-sm-12 m-auto formPart" id="statusBox">

                                @component('components.form.select',[
                                    'name' => 'status',
                                    'id' => 'statusChangeStatusIntroductionModal',
                                    'label' => 'Follow up status',
                                    'required' => 'required',
                                    'itemsKeyValue' => true,
                                    'items' => \App\Constants\IntroductionConstant::STATUSES,
                                ])@endcomponent
                            </div>

                            <div class="d-none visaTypeForPaidContainer">
                                @component('components.form.select',[
                                    'name' => 'rewarded_visas_id',
                                    'id' => 'visaTypeForPaid1',
                                    'class' => 'visaTypeForPaid',
                                    'label' => 'The type of visa that was contracted',
                                    'itemsKeyValue' => true,
                                    'items' => [
                                        '4' => 'اسکیلدورکر',
                                        '7' => 'تحصیلی',
                                        '2' => 'توریستی',
                                        '1' => 'سایر ویزاها',
                                    ],
                                ])@endcomponent
                            </div>

                            <div class="col-sm-12 m-auto formPart" id="NoteBox">
                                @component('components.form.textarea',[
                                    'name' => 'note',
                                    'label' => 'Client note',
                                    'id' => 'note',
                                    'attributes' => 'rows=4'
                                ])@endcomponent
                            </div>
                            <div class="col-md-12 mt-2 formPart" id="btnBox">
                                <div class="col-md-12" id="btnBox">
                                    <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="SectionPaidStatus">
                        <form action="#"
                              data-method="PATCH"
                              method="POST"
                              class="formAjax"
                              data-close-modal-after="true"
                              data-modal-id="changeStatusIntroductionModal"
                              data-table-reload="true"
                              data-flash="true">
                            @csrf
                            @method("PATCH")
                            <input name="introduction_id" class="introduction_id" type="hidden" value="">
                            <div class="col-sm-12 m-auto formPart" id="statusBox">
                                @component('components.form.select',[
                                    'name' => 'status',
                                    'id' => 'statusChangeStatusIntroductionModal2',
                                    'label' => 'Status',
                                    'required' => 'required',
                                    'itemsKeyValue' => true,
                                    'items' => \App\Constants\IntroductionConstant::STATUSES,
                                    'attributes'=> 'stayle=disable:none'
                                ])@endcomponent
                            </div>

                            <div class="d-none visaTypeForPaidContainer">
                                @component('components.form.select',[
                                    'name' => 'rewarded_visas_id',
                                    'id' => 'visaTypeForPaid2',
                                    'class' => 'visaTypeForPaid',
                                    'label' => 'Visas',
                                    'itemsKeyValue' => true,
                                    'items' => \App\Models\RewardedVisas::Plucked(),
                                ])@endcomponent
                            </div>

                            <div class="col-sm-12 m-auto formPart" id="PayidStatusBox">
                                @component('components.form.select',[
                                    'name' => 'paid_status',
                                    'id' => 'paid_statusChangeStatusIntroductionModal',
                                    'label' => 'Paid Status',
                                    'itemsKeyValue' => true,
                                    'items' => \App\Constants\IntroductionConstant::PAID_STATUS,
                                ])@endcomponent
                            </div>
                            <div class="col-md-12 mt-2 formPart" id="btnBox">
                                <div class="col-md-12" id="btnBox">
                                    <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('js')
        <script>
            $('#statusBox .select2').on('change', function() {

                 var data = $("#statusBox .select2 option:selected");
                 var value = data.val();
                 if (value === 'commission')
                 {
                    $('.visaTypeForPaidContainer').removeClass('d-none');
                 }
                 else
                 {
                    $('.visaTypeForPaidContainer').addClass('d-none');
                 }
            } );

            let parentIntroductionModal = $('#introduction-info-modal-body');
            $('#changeStatusIntroductionModal').on('show.bs.modal', function (event) {
                let id = $(event.relatedTarget).data('id');
                const fullPath = "{{ route('introductions.show', ':path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('introductions.update',':path')  }}";
                    const fullFormUrl = formUrl.replace(':path', data.id);
                    $(parentIntroductionModal).find("form").attr('action', fullFormUrl);
                    $(parentIntroductionModal).find("#username").html(data.user.full_name);
                    $(parentIntroductionModal).find("#user_visa_full_name").html(data.visa?.full_name);
                    $(parentIntroductionModal).find("#full_name").html(data.full_name);
                    $(parentIntroductionModal).find("#avatar_url").attr('src',data.user.avatar_url);
                    let applyLink = '/applies/'+data.apply_id+'?section=introduction&visa_id='+data.visa_id+'&user_id='+data.visa_id+'&apply_id='+data.apply_id;
                    $(parentIntroductionModal).find("#user-apply-link").attr('href',applyLink);
                    $(parentIntroductionModal).find("#mobile").html(data.mobile);
                    $(parentIntroductionModal).find("#description").html(data.description);
                    $(parentIntroductionModal).find("#statusRequest").html(data.status_name);
                    $(parentIntroductionModal).find("#referred_visa_name").html(data.referred_visa_name??'---');
                    $(parentIntroductionModal).find(".introduction_id").val(data.id);
                    $(parentIntroductionModal).find("#note").val(data.note);
                    $(parentIntroductionModal).find("#clientNote").html(data.note);
                    $(parentIntroductionModal).find("select#statusChangeStatusIntroductionModal").val(data.status).change();
                    $(parentIntroductionModal).find("select#statusChangeStatusIntroductionModal2").val(data.status).change();
                    // BELOW CODE IS FOR SETING rewarded_visas_id FOR SELECT 2
                    $(parentIntroductionModal).find("select.visaTypeForPaid").val(data.rewarded_visas_id).change();

                    $(parentIntroductionModal).find("#SystemWaitingRewardSection").addClass('d-none');

                    // change paid_status
                    $(parentIntroductionModal).find("select#paid_statusChangeStatusIntroductionModal").val(data.paid_status).change();


                    if (data.introduction_reward != null) {
                        $(parentIntroductionModal).find("#RewardSection").removeClass('d-none');
                        $(parentIntroductionModal).find("#Reward").html(data.introduction_reward.title);
                        $(parentIntroductionModal).find("#paid_statusRequest").html(data.paid_status_name);
                    } else {
                        $(parentIntroductionModal).find("#RewardSection").addClass('d-none');
                    }

                    if (data.status === 'commission' && data.paid_status == null) {
                        $(parentIntroductionModal).find("#SystemWaitingRewardSection").removeClass('d-none');
                    }

                    if (data.status === 'commission' && (data.paid_status === 'pending' || data.paid_status === 'ReferralToFinanceTeam')) {
                        $(parentIntroductionModal).find("#SectionPaidStatus").removeClass('d-none');
                        $(parentIntroductionModal).find("#SectionStatus").addClass('d-none');
                    }
                    else if (data.status === 'noAction' || data.status === 'processing' || data.status === 'ProcessingInTheReferralUnit' || data.status === 'ReferralToSpecializedUnit') {
                        $(parentIntroductionModal).find("#SectionPaidStatus").addClass('d-none');
                        $(parentIntroductionModal).find("#SectionStatus").removeClass('d-none');
                    }
                    else{
                        $(parentIntroductionModal).find("#SectionPaidStatus").addClass('d-none');
                        $(parentIntroductionModal).find("#SectionStatus").addClass('d-none');
                    }

                    //only for 1 week
                    let CurrentDay = parseInt("{{\Carbon\Carbon::now()->format('Ymd')}}");
                    let NextDate = 20240819;
                    if(CurrentDay < NextDate && data.status == "notAccepted"){
                        $(parentIntroductionModal).find("#SectionStatus").removeClass('d-none');
                    }

                });
            });

        </script>
@endpush
