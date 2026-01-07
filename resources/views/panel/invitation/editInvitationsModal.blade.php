<div class="modal fade" id="editFileNoteModal" role="dialog" aria-labelledby="editFileNoteModal"
	 aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered" role="document">
		<div class="modal-content" id="modal_body">
			<div class="modal-header">
				<span></span>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body px-4" id="edit-modal-body">
                <form action="#"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createNewFileNoteModal"
                      data-doInCallback="updateSection({{request()->get('apply_id')}})"
                      data-flash="true"
                      data-method="PUT"
                      method="post"
                      >
                      <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                      <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                      <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                      @csrf
                      @method('POST')
                      <div class="row">
                          <div class="col-sm-12" id="modalAlert"></div>
                      </div>
                      <div class="row">
                          <div class="col-4">
                              @component('components.form.select',[
                                'id' => 'edit_state_id',
                                'name' => 'state_id',
                                'class' => 'state',
                                'label' => 'Choose state',
                                'required' => 'required',
                                'itemsKeyValue' => true,
                                'items'   => ( \App\Models\Country::where('name','Australia')->first() )->states()->pluck('name','id')->toArray()
                                ])@endcomponent
                          </div>
                          <div class="col-md-4">

                              <label for="pure_score" title="" class="mb-1 ">
                                  {{ __('Date of Registration') }}
                                  <i class="text-danger">*</i>
                                  <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                  <span class="text-danger font-11 "></span>

                                  <i class="text-success select-file-log"></i>
                              </label>


                              <input type="date" name="eoi_update_date"
                                     autocomplete="off" id="edit_eoi_update_date"
                                     class="form-control"
                                     value="{{ now()->format('Y-m-d') }}"
                                     oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                     placeholder=""
                                     required="required" />
                          </div>
                          <div class="col-md-4">
                              @component('components.form.select',[
                                'id' => 'edit_subclass',
                                'name' => 'subclass',
                                'class' => 'visa',
                                'label' => 'subclass',
                                'required' => 'required',
                                'items'   => \App\Models\EOI_Invitation::VISA_LIST
                                ])@endcomponent
                          </div>

                          <div class="col-md-4">
                              @component('components.form.input',[
                                  'name' => 'username',
                                  'label' => 'Username',
                              ])@endcomponent
                          </div>
                          <div class="col-md-4">
                              @component('components.form.input',[
                                  'name' => 'password',
                                  'label' => 'Password',
                              ])@endcomponent
                          </div>



                          <div class="col-md-12">
                              @component('components.form.textarea',[
                                 'id' => 'edit_description_eoi',
                                 'name' => 'description_eoi',
                                 'label' => 'Description',
                                 'attributes' => 'style=height:100px ',
                                 'class' => 'text-editor '
                             ])@endcomponent
                          </div>


                          <div class="col-md-5">
                              وضعیت دعوت‌نامه :
                              <select  name="invitationStatus" class="form-control invitationStatus">
                                  <option selected value="no">منجر به دریافت دعوت‌نامه نشده</option>
                                  <option value="yes">منجر به دریافت دعوت‌نامه شده</option>
                              </select>
                          </div>
                          <p></p>

                          <div class="col-md-3 invitationItem d-none">
                              @component('components.form.input',[
                                'id' => 'edit_course_code',
                                'name' => 'course_code',
                                'class' => 'course_code',
                                'label' => 'Course Code',
                                'items'   => \App\Models\EOI_Invitation::VISA_LIST
                                ])@endcomponent
                          </div>

                          <div class="col-md-3 invitationItem d-none">
                              @component('components.form.input',[
                                'id' => 'edit_pure_score',
                                'name' => 'pure_score',
                                'class' => 'pure_score',
                                'label' => 'pure score',
                                ])@endcomponent
                          </div>

                          <div class="col-md-3 invitationItem d-none">

                              <label for="pure_score" title="" class="mb-1 ">
                                  {{ __('The date of receipt of the initial invitation') }}
                                  <i class="text-danger">*</i>
                                  <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                  <span class="text-danger font-11 "></span>

                                  <i class="text-success select-file-log"></i>
                              </label>


                              <input type="date" name="date_initial_invitation"
                                     autocomplete="off" id="edit_deadline_date"
                                     class="form-control"
                                     value="{{ now()->format('Y-m-d') }}"
                                     oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                     placeholder=""
                                     required="required" />
                          </div>



                          <div class="col-md-3 invitationItem d-none">

                              <label for="pure_score" title="" class="mb-1 ">
                                  {{ __('Date of receiving the final invitation') }}
                                  <i class="text-danger">*</i>
                                  <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                  <span class="text-danger font-11 "></span>

                                  <i class="text-success select-file-log"></i>
                              </label>


                              <input type="date" name="date_received"
                                     autocomplete="off" id="edit_deadline_date"
                                     class="form-control"
                                     value="{{ now()->format('Y-m-d') }}"
                                     oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                     placeholder=""
                                     required="required" />
                          </div>


                          <div class="col-md-12 invitationItem d-none">
                              @component('components.form.textarea',[
                                 'id' => 'edit_description_invitation',
                                 'name' => 'description_invitation',
                                 'label' => 'Description',
                                 'attributes' => 'style=height:300px ',
                                 'class' => 'text-editor '
                             ])@endcomponent
                          </div>

                          <div class="col-md-12 ">
                            <div class="d-flex align-items-center justify-content-end gap-2">

                                <a href="#" id="eoiFileLink" class="d-none" target="_blank">Eoi مشاهده فایل</a>

                                <label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px">

                                    <i class="fa fa-upload"></i>
                                     آپلود فایل EOI
                                    <input onchange="mediaUpload(this)" data-icon="true" data-eoi-id="" data-file-type="eoi_file" data-category="eoi" data-row-id="1270"
                                        data-user-id="{{ request()->get('user_id') }}" data-apply-id="{{ request()->get('apply_id') }}"
                                     type="file" id="file_15328" name="file_15328" class="form-control myuploader border d-none" style="width: 110px;">
                                </label>
                                <i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaFinalWorkExpModal(15328)"></i>
                            </div>
                        </div>

                        <div class="col-md-12 ">
                            <div class="d-flex align-items-center justify-content-end gap-2">

                                <a href="#" id="eoiFilePointLink" class="d-none" target="_blank">مشاهده فایل Eoi Point</a>

                                <label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px">
                                    <i class="fa fa-upload"></i>
                                     آپلود فایل EOI Point
                                    <input onchange="mediaUpload(this)" data-eoi-id="" data-icon="true" data-file-type="eoi_point_file" data-category="eoi" data-row-id="1270"
                                        data-user-id="{{ request()->get('user_id') }}" data-apply-id="{{ request()->get('apply_id') }}"
                                     type="file" id="file_15328" name="file_15328" class="form-control myuploader border d-none" style="width: 110px;">
                                </label>
                                <i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaFinalWorkExpModal(15328)"></i>
                            </div>
                        </div>

                          <div class="col-md-12 mt-3">
                              <button type="submit" class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                          </div>
                      </div>
                </form>
			</div>
		</div>
	</div>
</div>


@push('js')
	<script>

		$(document).on('show.bs.modal','#editFileNoteModal', function (event) {
            $("#eoiFileLink").addClass('d-none');
            $("#eoiFilePointLink").addClass('d-none');

			var parent = $("#edit-modal-body");
			var id = $(event.relatedTarget).data('id');
            $('.myuploader').attr('data-eoi-id',id);
			const fullPath = "{{ route('eoi-invitation.show', ':path') }}";
			const fullUrl = fullPath.replace(':path', id);
            reloadTinymce('.mce-tinymce');
			ajaxSender(fullUrl, 'get', 'get', '', function (response) {
				const data = response.data;
				const formUrl = "{{ route('eoi-invitation.update',':path')  }}";
				const fullFormUrl = formUrl.replace(':path', data.id);

				$(parent).find("form").attr('action', fullFormUrl);
				$(parent).find('#edit_pure_score').val(data.pure_score);
				$(parent).find('#edit_course_code').val(data.course_code);
				$(parent).find('#edit_date_received').val(data.date_received);
				$(parent).find('#edit_state_id').val(data.state_id);
				$(parent).find('#edit_subclass').val(data.subclass).change();
				$(parent).find('#edit_description_eoi').val(data.description_eoi);
				$(parent).find('#edit_date_received').val(data.date_received);
				$(parent).find('#username').val(data.username);
				$(parent).find('#password').val(data.password);
				$(parent).find('#edit_eoi_update_date').val(data.eoi_update_date);
				$(parent).find('#edit_description_invitation').val(data.description_invitation);

                siteUrl = '{{ url('') }}/'
                if (data.eoi_file) {
                    console.log(siteUrl);
                    console.log(siteUrl+data.eoi_file);
                    $("#eoiFileLink").attr('href',siteUrl+data.eoi_file);
                    $("#eoiFileLink").removeClass('d-none');
                }

                if (data.eoi_point_file) {
                    $("#eoiFilePointLink").attr('href',siteUrl+data.eoi_point_file);
                    $("#eoiFilePointLink").removeClass('d-none');
                }

                if (data.date_received)
                {
                    $('[name="invitationStatus"]').val("yes");
                    $('.invitationItem').removeClass('d-none');
                }
                else
                {
                    $('[name="invitationStatus"]').val("no");
                    $('.invitationItem').addClass('d-none');
                }


                // reloadTinymce('.text-editor-2');


                generateCreator(data.creator_id)
				delayToRun(function (){
					$(parent).find('.creator_id').val(data.creator_id).change();
                },300);
                reloadTinymce();
            });



            function generateCreator(selected = null){
				ajaxSender('{{ url('/') }}/api/panel/v1/expert', 'get', 'get', '', function (response) {
					let data = response.data;
					let row = '';
					if (data.length > 0) {
						$.each(data, function (key, value) {
							row += '<option value="' + value.id + '" '+ (selected !== null && value.id == selected ? "selected" : "") +'>' + value.full_name + '</option>';
						});
					}
					parent.find('select.creator_id').html(row).select2();
				});
			}


		});

	</script>
@endpush
