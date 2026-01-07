@php
    $columns = [
       ["name"=>"ID", "data"=> "id","className"=> "text-center"],
       ["name"=>"Get admission for", "data"=> "admission_for","className"=> "text-center","bSortable" => false],
       ["name"=>"Country", "data"=> "country_id","className"=> "text-center"],
       ["name"=>"Institute", "data"=> "institute","className"=> "text-center"],
       ["name"=>"Course", "data"=> "course","className"=> "text-center"],
       ["name"=>"Application registration date", "data"=> "application_registration_date","className"=> "text-center"],
       ["name"=>"Date of receiving the result", "data"=> "date_of_receiving_the_result","className"=> "text-center"],

       ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
   ];
@endphp

@push('css')
    <style>
        input[type=date].placeholder-muted::placeholder{
            color: #c6c6c6 !important;
        }
    </style>
@endpush

<div class="card" id="AdmissionSectionBox">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'admission',
            'modal' => true,
            'target' => 'admissionModal'
        ])


        <div id="AdmissionContentBody" class="">

        </div>

    </div>
</div>

@include('panel.admission.admissionModal')


@push('js')
    <script>
        let AdmissionSectionBox = $("#AdmissionSectionBox");
        let AdmissionContentBody = $("#AdmissionContentBody");
        let user_id = "{{ request()->user_id }}";
        let visa_id = "{{ request()->visa_id }}";
        let apply_id = "{{ request()->apply_id }}";
        getAdmissionData();
        function getAdmissionData(){
            let URL = '{{ url('/') }}/admission/datatable';
            let parameter = `&user_id=${user_id}&visa_id=${visa_id}&apply_id=${apply_id}`;
            AdmissionContentBody.html(loadingHtml());

            ajaxSender(URL,'get','get',parameter,function (res){
                if(res.data.length == 0){
                    AdmissionContentBody.html(emptyList("{{__("Empty")}}"));
                    return false;
                }
                AdmissionContentBody.html(generateAdmissionList(res.data));

                function generateAdmissionList(data){
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;
                    function generateRow(data){
                        let deleteURL = "{{ url('/') }}/admission/"+data.id;
                        let row = ` <div class="bg-light border border-light card mb-4" data-row-id=${data.id}>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-12 col-lg-8">
                        <div class="d-flex gap-2 align-items-center">
                            <span class="fw-bolder font-18">${data?.institute?.name}</span>
                            <span class="badge badge-soft-primary rounded-pill px-2">
                                ${data?.offer_status_translation}
                            </span>

                            ${data?.priority ? `<span class="badge badge-soft-danger rounded-pill px-2">
${data?.priority == 1
                            ? 'پذیرش اول'
                            : data?.priority == 2
                                ? 'پذیرش دوم'
                                : data?.priority == 3
                                    ?   'پذیرش سوم'
                                    : data?.priority == 4
                                        ? 'پذیرش چهارم'
                                        : data?.priority == 5
                                            ? 'پذیرش پنجم'
                                            : data?.priority == 6
                                                ? 'پذیرش ششم'
                                                : data?.priority == 7
                                                    ? 'پذیرش هفتم'
                                                    : data?.priority == 8
                                                        ? 'پذیرش هشتم'
                                                        : data?.priority == 9
                                                            ? 'پذیرش نهم'
                                                            : data?.priority == 10
                                                                ? 'پذیرش دهم'
                                                                : "---"
                        }
</span>` : ''}

                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="d-flex gap-2 justify-content-end align-items-center">
                            <a href="javascript::void(0)" data-bs-toggle="modal" data-id="${data.id}" data-bs-target="#admissionModal">
                                <i class="fe-edit"></i>
                            </a>
                            <div class="dropdown">
                                <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                </i>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a href="javascript::void(0)" id="btn_row_${data.id}" type="button" class="dropdown-item" data-href="${deleteURL}" onclick="deleteRow(${data.id})">
                                        حذف
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Case expert")}}",data?.officer?.full_name)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Agent")}}",data?.agent)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Course")}}",data?.course)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Grade")}}",data?.type)}
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("The date of the meeting to determine the final course")}}",data?.date_of_meeting_final_course)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Date sent to agent")}}",data?.date_sent_to_agent)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Date of application")}}",data?.application_registration_date)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Date of receiving the offer")}}",data?.date_of_receiving_the_result)}
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Date of receipt of COE")}}",data?.date_receipt_coe)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Date of visa lodgement")}}",data?.date_of_visa_lodgement)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("Visa grant date")}}",data?.date_of_visa_grant)}
                    </div>
                    <div class="col-lg-3">
                        ${generateLabelContent("{{__("The date of the deletion and addition session")}}",data?.deletion_and_addition_date)}
                    </div>
                </div>
            </div>
        </div>`;

                        return row;

                        function generateLabelContent(label,content){
                            let row =  `<label class="d-block text-muted font-12 m-0">${label}</label>
                        <span class="text-dark font-14">${content??' --- '}</span>`;

                            return row;
                        }
                    }
                }
            })
        }

        function customDelete(){
            getAdmissionData();
        }
    </script>
@endpush
