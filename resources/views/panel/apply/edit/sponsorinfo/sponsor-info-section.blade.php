<div class="card ltr" id="ApplySponsorParent">
    <div class="card-body">
        <form action="#"
              method="POST"
              data-method="PATCH"
              data-flash="true"
              data-log="false">
            <input name="id" id="id" type="hidden" value="">
            <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
            <div class="row mb-0">
                <div class="col-md-12 mb-3 ">
                    <h4 class="" onclick="getApplySponsorInformation();">
                        Sponsor Info
                        <span class="loading d-none"><x-spinner-15px/></span>
                    </h4>
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'name' => 'first_name',
                        'label' => ' First Name ',
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'name' => 'last_name',
                        'label' => ' Last Name ',
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'name' => 'email',
                        'label' => ' Email Address ',
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'name' => 'phone_number',
                        'label' => ' Phone number ',
                    ])@endcomponent
                </div>
                <div class="col-md-12">
                    @component('components.form.textarea',[
                        'name' => 'description',
                        'label' => ' Description ',
                        'rows' => 6
                    ])@endcomponent
                </div>

            </div>
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end">
                    <button type="button" onclick="StoreSponsor();" class="btn btn-primary">
                      Save and update
                        <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        let ApplySponsorParent = $("#ApplySponsorParent");
        $(document).ready(function () {
            setTimeout(function (){
                getApplySponsorInformation();
            },1000)

        })

        function getApplySponsorInformation(){
            let url = '{{url('/')}}/api/panel/v3/sponsor-info?apply_id={{$apply->id}}';
            openLoading(true, `loading`);
            ajaxSender(url,"get",'get','',function (res){
                ApplySponsorParent.find("input#id").val(res?.data?.id)
                ApplySponsorParent.find("input#first_name").val(res?.data?.first_name)
                ApplySponsorParent.find("input#last_name").val(res?.data?.last_name)
                ApplySponsorParent.find("input#email").val(res?.data?.email)
                ApplySponsorParent.find("input#phone_number").val(res?.data?.phone_number)
                ApplySponsorParent.find("textarea#description").val(res?.data?.description)
                openLoading(false, `loading`);
            });

        }

        function StoreSponsor() {
            let fd = new FormData();
            fd.append('apply_id', '{{$apply->id}}');
            fd.append('id', ApplySponsorParent.find("input#id").val());
            fd.append('first_name', ApplySponsorParent.find("input#first_name").val());
            fd.append('last_name', ApplySponsorParent.find("input#last_name").val());
            fd.append('email', ApplySponsorParent.find("input#email").val());
            fd.append('phone_number', ApplySponsorParent.find("input#phone_number").val());
            fd.append('description', ApplySponsorParent.find("textarea#description").val());
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, `loading`);
            let id = ApplySponsorParent.find("input#id").val();
            $.ajax({
                url: `{{url('/')}}/api/panel/v3/sponsor-info/${id}`,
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
    </script>
@endpush
