<div class="card" id="ApplyContractParent">
    <div class="card-body">
        <form action="#"
              method="POST"
              data-method="PATCH"
              data-flash="true"
              data-log="false">
            <input name="id" type="hidden" value="{{ isset($apply) ? $apply->id : '' }}">
            <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
            <input name="type" type="hidden" value="applyDocumentUpdate">

            <div class="row mb-0">
                <div class="col-md-12 mb-3 ">
                    <h4 class="" onclick="getContractInformation();">
                        {{ __('Contract information') }}
                    </h4>
                </div>
                <div class="col-md-3">
                    @component('components.form.select',[
                         'name' => 'contract_package_id',
                         'label' => 'Contract package'
                     ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_sign_contract_date : null,
                        'name' => 'sign_contract_date',
                        'label' => 'امضای قرارداد',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_contract_start_date : null,
                        'name' => 'contract_start_date',
                        'label' => 'تایید مالی و شروع قرارداد',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_contract_end_date : null,
                        'name' => 'contract_end_date',
                        'label' => 'تاریخ پایان قرارداد',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-sm-3">
                    @component('components.form.select',[
                        "items" => \App\Constants\ApplyConstant::contractStatusKeyValue,
                        'itemsKeyValue' => true,
                        'translate' => false,
                        "label" => "Contract status",
                        "name" => "contract_status",
                        "required" => "required",
                        "selected" => isset($apply) ? $apply->contract_status : null,
                    ])@endcomponent
                </div>

                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_delivery_date_to_executive : null,
                        'name' => 'delivery_date_to_executive',
                        'label' => 'Delivery date to the executive team',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_delivery_date_to_client : null,
                        'name' => 'delivery_date_to_client',
                        'label' => 'Delivery date to the client',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>


                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_contract_renewal_date : null,
                        'name' => 'contract_renewal_date',
                        'label' => 'Contract renewal date',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_contract_renewal_end_date : null,
                        'name' => 'contract_renewal_end_date',
                        'label' => 'Contract renewal end date',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-12">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->contract_description : null,
                        'name' => 'contract_description',
                        'label' => 'توضیحات',
                    ])@endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 pb-2 border-bottom">
                    <h4 class="">
                        {{ __('Upload contract file') }}
                        <span class="loadingContractInformation d-none"><x-spinner-15px color="text-primary"/></span>
                    </h4>
                </div>
            </div>
            <div class=" mb-3" id="medias"></div>

            <div class="row">
                <div class="col-md-12 pb-2 border-bottom">
                    <h4 class="">
                        {{ __('الحاقیه') }}
                        <span class="loadingContractInformation d-none"><x-spinner-15px color="text-primary"/></span>
                    </h4>
                </div>
            </div>
            <div class=" mb-3" id="attached_medias"></div>
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end">
                    <button type="button" onclick="UpdateApply();" class="btn btn-primary">
                        {{ __("Save and update") }}
                        <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        let ApplyContractParent = $("#ApplyContractParent");
        $(document).ready(function () {
            getPackages();
            getContractInformation();
        })


        function getContractInformation(addMedia = '') {
            let url = '/api/panel/v3/contract-information?apply_id=' + {{request()->apply_id}};
            if(addMedia != ''){
                url = `/api/panel/v3/contract-information?${addMedia}=1&apply_id=` + {{request()->apply_id}};
            }
            openLoading(true, `loadingContractInformation`);
            ajaxSender(url, 'get', 'get', '', function (res) {
                let {contract_media, attached_document} = res?.data;
                if (contract_media) $("#medias").html(generateMediaRow(contract_media));
                if (attached_document) $("#attached_medias").html(generateAttachedMediasRow(attached_document));
                openLoading(false, `loadingContractInformation`);
            });

            function generateAttachedMediasRow(data) {
                if (data.length == 0) return '';
                let row = '';
                data?.map((item) => row += generateMediaRow(item));
                return row;
            }

            function generateMediaRow(data) {
                return `<div class="row py-2 parent">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-start align-items-center gap-1">
                            <img src="/assets/panel/images/pdf.png" alt="">
                            <p class="m-0">${data?.document?.full_name}</p>
                            <span class="font-12 text-danger ${data?.is_exsist == false ? 'd-none' : ''}">${data?.file==null ? '(فایل آپلود نشده!)' : ''}</span>
                            ${
                                data?.is_exsist == false ? `<button type="button" onclick="getContractInformation('${data?.document?.name}')" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i></button>` : ``
                            }
                        </div>
                    </div>
                    <div class="col-md-6 d-flex justify-content-end align-items-center gap-2 ${data?.is_exsist == false ? 'd-none' : ''}">
                        <a href="javascript:void(0)" onclick="openWindow('${data?.file_url}')">
                            <i class="fa fa-eye text-secondary"></i>
                        </a>
                        <label for="mediaFile${data?.id}" class="border-dashed border rounded-md px-2 py-1 mb-0 cursor-pointer" style="border-radius: 12px">
                            <div>
                                <img src="/assets/panel/images/download-icon.png" alt="">
                                <span>بارگذاری</span>
                                <span class="loadingUploadFile${data?.id} d-none"><x-spinner-15px color="text-primary"/></span>
                                <span class="font-weight-bold fw-bold uploadPercentComplete" id="uploadPercentComplete"></span>
                            </div>
                            <input type="file" name="file" data-user_media_id="${data?.id}" data-user_id="${data?.mediaable_id}" data-apply_id="${data?.apply_id}" class="d-none" onchange="AjaxSenderMediaUploadAndUpdate(this)" id="mediaFile${data?.id}" />
                        </label>
                    </div>
                </div>`;
            }
        }

        function getPackages() {
            let url = '/api/panel/v1/contract-packages?visa_id=' + {{request()->visa_id}};
            ajaxSender(url, 'get', 'get', '', function (res) {
                // Empty select
                $('#contract_package_id').empty().trigger("change");
                let newOptions = []
                let newOption = []
                newOption = new Option("{{__('Select One Item')}}", '', true, true);
                newOptions.push(newOption)
                let contractPackageId = parseInt("{{$apply->contract_package_id}}")
                $.each(res.data, function (key, value) {
                    var option = document.createElement("option");
                    option.text = value.en_name;
                    option.value = value.id;
                    if (value.id == contractPackageId) {
                        option.setAttribute("selected", 'selected');
                    }
                    option.setAttribute("data-amount", value.fivex_credit_amount);
                    newOptions.push(option)
                })
                // Append select
                $('#contract_package_id').append(newOptions).trigger('');
            });
        }

        function UpdateApply() {
            let fd = new FormData();
            fd.append('id', {{$apply->id}});
            fd.append('contract_package_id', ApplyContractParent.find("select#contract_package_id").val());
            fd.append('sign_contract_date', ApplyContractParent.find("input#sign_contract_date").val());
            fd.append('contract_start_date', ApplyContractParent.find("input#contract_start_date").val());
            fd.append('contract_end_date', ApplyContractParent.find("input#contract_end_date").val());
            fd.append('contract_status', ApplyContractParent.find("select#contract_status").val());
            fd.append("delivery_date_to_executive", ApplyContractParent.find("#delivery_date_to_executive").val());
            fd.append("delivery_date_to_client", ApplyContractParent.find("#delivery_date_to_client").val());
            fd.append("contract_renewal_date", ApplyContractParent.find("#contract_renewal_date").val());
            fd.append("contract_renewal_end_date", ApplyContractParent.find("#contract_renewal_end_date").val());
            fd.append("contract_description", ApplyContractParent.find("#contract_description").val());
            fd.append('where', "contract_information");
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, `loading`);
            $.ajax({
                url: '{{url('/')}}/api/panel/v3/applies/{{$apply->id}}',
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loading`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loading`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function AjaxSenderMediaUploadAndUpdate(object) {
            let parent = $(object).closest('.parent');
            let url = `/api/panel/v1/user/${$(object).attr("data-user_id")}/user-medias/${$(object).attr("data-user_media_id")}`;
            let formdata = new FormData();
            let files = parent.find(`#mediaFile${$(object).attr("data-user_media_id")}`)[0].files;
            if (files.length > 0) {
                formdata?.append('file', files[0]);
            }
            formdata?.append('_method', 'PATCH');
            formdata?.append('status', 'accepted');
            formdata?.append('_token', '{{ csrf_token() }}');
            openLoading(true, `loadingUploadFile${$(object).attr("data-user_media_id")}`);
            $.ajax({
                url: url,
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                xhr: function () {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = (evt.loaded / evt.total) * 100;
                            parent.find(".uploadPercentComplete").html(Math.round(percentComplete) + '%')
                            if (percentComplete === 100) {
                                parent.find(".uploadPercentComplete").html('');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function (response) {
                    flash(response.message, 'success');
                    openLoading(false, `loadingUploadFile${$(object).attr("data-user_media_id")}`);
                    getContractInformation();
                },
                error: function (data) {
                    openLoading(false, `loadingUploadFile${$(object).attr("data-user_media_id")}`);
                    $.each(data?.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

        }
    </script>
@endpush
