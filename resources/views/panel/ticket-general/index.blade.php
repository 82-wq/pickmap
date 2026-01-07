@extends(panelBladeType(), ["page_title"=> __('Ticket general')])

@push('css')
    <style>
        .filter_box input#search{
            padding: 10px !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid" id="TicketGeneralIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Ticket general'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ url('/tickets-general') }}" method="post" enctype="multipart/form-data" class="card-body">
                        @csrf
                        @method('post')
                        <div class="row">
                            <div class="col-md-8">
                                @component('components.form.input',[
                                    'label' => 'Subject',
                                    'name' => 'subject',
                                    'required' => true,
                                ])@endcomponent
                            </div>

                            <div class="col-md-2">
                                @component('components.form.select',[
                                    'items' => \App\Constants\TicketConstant::Departments,
                                    'label' => 'Department',
                                    'name' => 'department',
                                    'required' => true,
                                ])@endcomponent
                            </div>
                            <div class="col-md-2">
                                @component('components.form.select',[
                                    'items' => \App\Constants\TicketConstant::StatusKeyValue,
                                    'itemsKeyValue' => true,
                                    'label' => 'Status',
                                    'name' => 'status',
                                    'required' => true,
                                ])@endcomponent
                            </div>
                            <div class="col-md-4">
                                <x-visa-list id="visa_id_CreateSurveyModal"  name="visa_id" :filter="true"/>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            مرحله
                                            <i class="text-danger">*</i>
                                            <span class="loadingModal_VisaSelect d-none"><x-spinner-15px color="text-primary"/></span>
                                        </div>
                                        <div>
                                            <label>
                                                انتخاب تمام مراحل
                                                <input type="checkbox"
                                                       onchange="toggleSelectLabelIds()"
                                                       name="toggleSelectLabelIdsCheckBox" id="toggleSelectLabelIdsCheckBox">
                                            </label>
                                        </div>
                                    </div>
                                    <select class="form-control select2" multiple="multiple" name="label_id[]" id="label_id_CreateSurveyModal">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <x-user-list-by-role-select
                                    name="operator_id"
                                    id="operator_id"
                                    title="کارشناس پاسخ دهنده"
                                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                            </div>
                            <div class="col-md-2">
                                <label for="is_required">
                                    <input type="checkbox" name="send_sms" id="send_sms" value="1" style="vertical-align: middle" checked="checked" readonly disabled>
                                    ارسال SMS به کلاینت
                                </label>
                            </div>
                            <div class="col-md-2">
                                <label for="is_required">
                                    <input type="checkbox" name="send_notif" id="send_notif" value="1" style="vertical-align: middle" checked="checked" readonly disabled>
                                    ارسال نوتیفیکیشن به کلاینت
                                </label>
                            </div>
                            <div class="col-md-2">
                                <label for="is_required">
                                    <input type="checkbox" name="send_email" id="send_email" value="1" style="vertical-align: middle" checked="checked" readonly disabled>
                                    ارسال ایمیل به کلاینت
                                </label>
                            </div>
                            <div class="col-md-2">
                                <label for="is_required">
                                    <input type="checkbox" name="user_send_file" id="user_send_file" value="1" style="vertical-align: middle" checked="checked">
                                    ارسال فایل از سمت کلاینت
                                </label>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="d-flex align-items-start justify-content-start gap-2">
                                    <label class="btn btn-soft-primary btn-xs mb-0 py-1">
                                        <i class="mdi mdi-upload"></i>
                                        <span>آپلود فایل</span>
                                        <input type="file" name="file[]" multiple onchange="ShowFilesPreview(event)"
                                               id="TicketChooseFile"
                                               class="d-none TicketChooseFile">
                                    </label>
                                    <div id="fileAttachList"></div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                @component('components.form.textarea',[
                                  'label' => 'Content',
                                  'name' => 'content',
                                  'rows' => 8,
                                  'required' => true,
                                  'class' => ' froala-editor ',
                              ])@endcomponent
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary waves-effect submit">
                                    {{ __("Save and update") }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('panel.ticket.createTicketModal')
@endsection


@push('js')
     <script>
         let TicketGeneralIndexParent = $("#TicketGeneralIndexParent");

         $("select#visa_id_CreateSurveyModal").on('change', function (event) {
             let visa_id = TicketGeneralIndexParent.find("select#visa_id_CreateSurveyModal").val();
             let URL = `{{ url('/') }}/api/panel/v3/visa-labels?visa_id=${visa_id}`;
             openLoading(true,'loadingModal_VisaSelect');
             ajaxSender(URL, 'get', 'get', '', function (res) {
                 let data = res.data;
                 TicketGeneralIndexParent.find("select#label_id_CreateSurveyModal").html(generateLabelList(data?data:[])).select2();
                 openLoading(false,'loadingModal_VisaSelect');
                 function generateLabelList(data){
                     let row = `<option value="">{{ __("No one") }}</option>`;
                     if(data.length > 0){
                         {{--row += `<option value="select-all">{{ __("Select All") }}</option>`;--}}
                         $.each(data, function (key,value){
                             row += `<option value="${value.id}">${value?.full_name}</option>`;
                         });
                     }
                     return row;
                 }
             });
         });


         function ShowFilesPreview(event) {
             let AttachedFiles = event.target.files;
             if (AttachedFiles.length === 0) return false;
             let rows = '';
             for (i = 0; i < AttachedFiles.length; i++) {
                 let item = AttachedFiles[i];
                 let sizeInKb = item.size / 1024;
                 if (sizeInKb > 1024) {
                     sizeInKb = `${(sizeInKb / 1024).toFixed(2)}mb`;
                 } else {
                     sizeInKb = `${sizeInKb.toFixed(2)}kb`;
                 }
                 rows += `<span class="d-block mb-1" dir="rtl">${item.name}-(${sizeInKb})</span>`;

                 {{--<a href="javascript:void(0);" onclick="deleteAttachedFile(this)" data-index="${i}" alt="{{ __("Delete") }}" data-name="${item.name}" class="badge rounded-circle border border-danger">x</a>--}}
             }
             TicketGeneralIndexParent.find('#fileAttachList').html(rows);
         }


         function toggleSelectLabelIds(){
             let checked = TicketGeneralIndexParent.find("input#toggleSelectLabelIdsCheckBox").is(":checked");
             if(checked){
                 //selected all
                 TicketGeneralIndexParent.find("#label_id_CreateSurveyModal > option").prop("selected", true);
                 TicketGeneralIndexParent.find("#label_id_CreateSurveyModal").trigger("change");
             }else{
                 //deselec all
                 TicketGeneralIndexParent.find("#label_id_CreateSurveyModal > option").prop("selected", false);
                 TicketGeneralIndexParent.find("#label_id_CreateSurveyModal").trigger("change");
             }
         }

         // $('#label_id_CreateSurveyModal').on('change', function(e) {
         //     if ($(this).find('option[value="select-all"]').is(':selected')) {
         //         // If "Select All" is selected, select all options
         //         $(this).find('option').prop('selected', true);
         //         // $(this).find('option[value="select-all"]').prop('selected', false);
         //         $(this).select2().trigger('change'); // Refresh to update the UI
         //
         //     } else {
         //         // If "Select All" is deselected, remove the selection
         //         $(this).find('option[value="select-all"]').prop('selected', false);
         //         $(this).select2().trigger('change'); // Refresh to update the UI
         //     }
         // });
    </script>
@endpush
