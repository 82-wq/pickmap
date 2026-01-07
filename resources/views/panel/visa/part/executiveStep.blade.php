{{--<div class="card" style="height: 98%">--}}
{{--	<div class="card-body">--}}
{{--		<div class="row">--}}
{{--			<div class="col-md-12">--}}
{{--				<ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">--}}
{{--					<li class="nav-item">--}}
{{--						<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">--}}
{{--							{{ __("Tree view") }}--}}
{{--						</a>--}}
{{--					</li>--}}
{{--					<li class="nav-item">--}}
{{--						<a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">--}}
{{--							{{ __("List view") }}--}}
{{--						</a>--}}
{{--					</li>--}}
{{--				</ul>--}}
{{--			</div>--}}
{{--			<div class="tab-content" id="myTabContent" style="border: 0px;">--}}
{{--				<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">--}}
{{--					<div class="row">--}}
{{--						<div class="col-12">--}}
{{--							<div class="page-title-box">--}}
{{--								<div class="page-title-right">--}}
{{--									<button class="btn btn-primary waves-effect width-md waves-light"--}}
{{--											data-bs-toggle="modal"--}}
{{--											data-bs-target="#CreateItem">{{ __("Create New") }}</button>--}}
{{--									<button type="button" onclick="updateItemTree();"--}}
{{--											class="btn btn-success waves-effect width-md waves-light">--}}
{{--										{{ __("Save And Update") }}--}}
{{--									</button>--}}
{{--								</div>--}}
{{--								<h4 class="page-title">{{ __('Tree view') }}</h4>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-md-12">--}}
{{--							<div id="dragTree"></div>--}}
{{--						</div>--}}
{{--					</div>--}}
{{--				</div>--}}
{{--				<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">--}}
{{--					<div class="row">--}}
{{--						<div class="col-12">--}}
{{--							<div class="page-title-box">--}}
{{--								<div class="page-title-right">--}}
{{--									<button class="btn btn-primary waves-effect width-md waves-light"--}}
{{--											data-bs-toggle="modal"--}}
{{--											data-bs-target="#CreateItem">{{ __("Create New") }}</button>--}}
{{--								</div>--}}
{{--								<h4 class="page-title">{{ __('List view') }}</h4>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-md-12">--}}
{{--							<table class="table table-bordered table-hover table-responsive table-striped text-center"--}}
{{--								   id="datatableTable">--}}
{{--								<thead>--}}
{{--								<tr>--}}
{{--									<th style="width:10px">{{__("ID")}}</th>--}}
{{--									<th>{{__("Name")}}</th>--}}
{{--									<th>{{__("Parent")}}</th>--}}
{{--									<th style="width:50px">{{__("Action")}}</th>--}}
{{--								</tr>--}}
{{--								</thead>--}}
{{--								<tbody>--}}
{{--								@if(!empty($visa->executiveSteps[0]))--}}
{{--									@foreach($visa->executiveSteps as $key => $item)--}}
{{--										<tr>--}}
{{--											<td>{{ $key+1 }}</td>--}}
{{--											<td>{{ $item->name }}</td>--}}
{{--											<td>{{ !empty($item->parent) ? $item->parent->name : "سردسته" }}</td>--}}
{{--											<td>--}}
{{--												<button class="btn btn-edit waves-effect waves-light"--}}
{{--														data-bs-toggle="modal"--}}
{{--														data-bs-target="#editItem"--}}
{{--														onclick="editItemModel('{{ route('items.edit',$item->id) }}');"--}}
{{--														title="edit"><i class="  ti-write"></i></button>--}}
{{--												{!! makeButton($item->id,'items',['destroy']) !!}--}}
{{--											</td>--}}
{{--										</tr>--}}
{{--									@endforeach--}}
{{--								@endif--}}
{{--								</tbody>--}}
{{--							</table>--}}
{{--						</div>--}}
{{--					</div>--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}


{{--<div class="modal fade" id="CreateItem" role="dialog" aria-labelledby="CreateItemTitle" aria-hidden="true">--}}
{{--	<div class="modal-dialog " role="document">--}}
{{--		<div class="modal-content" id="modal_body">--}}
{{--			<div class="modal-header">--}}
{{--				{{ __("Create New Item") }}--}}
{{--			</div>--}}
{{--			<div class="modal-body">--}}
{{--				<form action="{{ route('items.store')  }}" method="POST">--}}
{{--					@csrf--}}
{{--					@method('POST')--}}
{{--					<div class="row">--}}
{{--						<input name="itemable_type" type="hidden" value="{{ get_class($visa) }}">--}}
{{--						<input name="itemable_id" type="hidden" value="{{ $visa->id }}">--}}
{{--						<input name="for" type="hidden" value="ExecutiveSteps">--}}
{{--						<div class="col-sm-8">--}}
{{--							<div class="form-group">--}}
{{--								<label>{{__("Select Parent")}}</label>--}}
{{--								<select class="form-control select2" name="parent_id">--}}
{{--									<option value="0">سر دسته</option>--}}
{{--									@if(!empty($visa->executiveSteps[0]))--}}
{{--										@foreach($visa->executiveSteps->where('parent_id',0) as $value)--}}
{{--											<option value="{{ $value->id }}">{{ $value->name }}</option>--}}
{{--										@endforeach--}}
{{--									@endif--}}
{{--								</select>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-sm-4">--}}
{{--							<div class="form-group">--}}
{{--								<label>{{__("Select Type")}}</label>--}}
{{--								<select class="form-control select2" name="type">--}}
{{--									<option value="text">{{ __("Text") }}</option>--}}
{{--									<option value="checkbox">{{__("CheckBox")}}</option>--}}
{{--									<option value="date">{{__("Date")}}</option>--}}
{{--									<option value="file">{{__("File")}}</option>--}}
{{--									<option value="select">{{__("Select")}}</option>--}}
{{--									<option value="input">{{__("Input")}}</option>--}}
{{--								</select>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-sm-12">--}}
{{--							@component('components.form.input',[--}}
{{--								'name' => 'name',--}}
{{--								'label' => 'Item Name',--}}
{{--								'required' => 'required'--}}
{{--							])@endcomponent--}}
{{--							@component('components.form.textarea',[--}}
{{--								'name' => 'description',--}}
{{--								'label' => 'Description',--}}
{{--							])@endcomponent--}}
{{--							--}}
{{--							<div class="checkbox checkbox-primary">--}}
{{--								<input id="checkboxmoreinfo" type="checkbox" name="more_info">--}}
{{--								<label--}}
{{--										for="checkboxmoreinfo">{{ __("Do you want to get more information from the person?") }}</label>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-md-12" id="MoreInfo">--}}
{{--							<div class="form-group multiple-form-group" data-max=7>--}}
{{--								<label>{{ __("Questions") }} ({{__("max questions")}} =7)</label>--}}
{{--								--}}
{{--								<div class="form-group input-group">--}}
{{--									<input type="text" name="child[0][name]" class="form-control w-20 name0"--}}
{{--										   placeholder="{{ __("Question title") }}">--}}
{{--									<input type="text" name="child[0][description]"--}}
{{--										   class="form-control w-auto description0"--}}
{{--										   placeholder="{{__("Enter question description")}}...">--}}
{{--									<span class="input-group-btn">--}}
{{--											<button type="button" class="btn btn-info btn-add">+</button>--}}
{{--										</span>--}}
{{--								</div>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="col-md-12">--}}
{{--							<button--}}
{{--									class="btn btn-success waves-effect width-md waves-light">{{ __("Save And Update") }}</button>--}}
{{--						</div>--}}
{{--					</div>--}}
{{--				</form>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}


{{--<div class="modal fade" id="editItem" role="dialog" aria-labelledby="editItemTitle" aria-hidden="true">--}}
{{--	<div class="modal-dialog" role="document">--}}
{{--		<div class="modal-content">--}}
{{--			<div class="modal-header">--}}
{{--				{{ __("Edit Item") }}--}}
{{--			</div>--}}
{{--			<div class="modal-body" id="edit_item_body"></div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}

{{--<div class="modal fade" id="ShowItem" role="dialog" aria-labelledby="ShowItemTitle" aria-hidden="true">--}}
{{--	<div class="modal-dialog " role="document">--}}
{{--		<div class="modal-content" id="modal_body">--}}
{{--			<div class="modal-header">--}}
{{--				{{ __("ShowItem") }}--}}
{{--			</div>--}}
{{--			<div class="modal-body">--}}
{{--				<h4>{{ __("Type") }} : <span id="Type"></span></h4>--}}
{{--				<h4>{{ __("Title") }} : <span id="Title"></span></h4>--}}
{{--				<h4>{{ __("Parent") }} : <span id="Parent"></span></h4>--}}
{{--				<h4>{{ __("Description") }} : <span id="Description"></span></h4>--}}
{{--				<h4>{{ __("More Info") }} : <span id="MoreInformation"></span></h4>--}}
{{--				<hr>--}}
{{--				<h4>{{ __("Children") }}</h4>--}}
{{--				<div id="children">--}}
{{--				--}}
{{--				</div>--}}
{{--			</div>--}}
{{--			<div class="modal-footer">--}}
{{--				<button class="btn btn-danger" id="btnDelete">{{ __("Delete") }}</button>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}


{{--@section('scriptComponent')--}}
{{--	<script src="{{ asset('/vendor/adminto/libs/treeview/jstree.min.js') }}"></script>--}}
{{--	<script>--}}
{{--		$("#dragTree").jstree({--}}
{{--			core: {--}}
{{--				check_callback: true,--}}
{{--				themes: {responsive: 1, variant: "large"},--}}
{{--				data :  {!! collect($executiveSteps)->toJson(JSON_UNESCAPED_UNICODE) !!},--}}
{{--			},--}}
{{--			types: {default: {icon: "fa fa-plus"}},--}}
{{--			plugins: ["dnd", "types"]--}}
{{--		});--}}

{{--		function updateItemTree() {--}}
{{--			var json = $("#dragTree").jstree(true).get_json('#', {flat: true});--}}
{{--			var parameter = 'data=' + JSON.stringify(json);--}}
{{--			ajaxSender('{{ route('items.update',['item'=>1]) }}', 'post', 'PATCH', parameter, function (response) {--}}
{{--				flash('{{ __("Save And Update") }}');--}}
{{--			});--}}
{{--		}--}}

{{--		function editItemModel(url) {--}}
{{--			$.ajax({--}}
{{--				url: url,--}}
{{--				type: 'get',--}}
{{--				data: 'visa_id={{ $visa->id }}',--}}
{{--				success: function (data) {--}}
{{--					$("#edit_item_body").html(data);--}}
{{--				},--}}
{{--			});--}}
{{--		}--}}

{{--		function itemShowModal(id) {--}}
{{--			ajaxSender('/items/' + id, 'get', 'get', null, function (response) {--}}
{{--				$('#ShowItem #Type').html(response.type);--}}
{{--				$('#ShowItem #Title').html(response.name);--}}
{{--				$('#ShowItem #Parent').html((response.parent_id == 0 ? 'سر دسته' : response.parent.name));--}}
{{--				$('#ShowItem #Description').html(response.description);--}}
{{--				$('#ShowItem #MoreInformation').html((response.more_info == 1 ? 'yes' : 'no'));--}}
{{--				$('#ShowItem #btnDelete').attr('onclick', 'deleteItem(' + response.id + ');');--}}

{{--				if (response.parent_id != 0) {--}}
{{--					var text = '';--}}
{{--					$.each(response.children, function (key, value) {--}}
{{--						text += '<input class="form-control" disabled placeholder="' + value.name + '"><p>' + value.description + '</p>';--}}
{{--					});--}}
{{--				}--}}

{{--				$("#children").html(text);--}}
{{--				$("#ShowItem").modal('show');--}}
{{--			});--}}
{{--		}--}}

{{--		function deleteItem(id) {--}}
{{--			$.confirm({--}}
{{--				title: 'Delete this item?',--}}
{{--				content: '',--}}
{{--				buttons: {--}}

{{--					confirm: {--}}
{{--						btnClass: 'btn-danger',--}}
{{--						action: function () {--}}
{{--							ajaxSender('/items/' + id, 'DELETE', 'DELETE', null, function (response) {--}}
{{--								if (response == 1) {--}}
{{--									$("#ShowItem").modal('hide');--}}
{{--									location.reload();--}}
{{--								}--}}
{{--							});--}}
{{--						}--}}
{{--					},--}}
{{--					cancel: function () {--}}
{{--					},--}}
{{--				}--}}
{{--			});--}}
{{--		}--}}


{{--		$('#MoreInfo').hide();--}}


{{--		$('#checkboxmoreinfo').change(function () {--}}
{{--			if ($(this).is(":checked")) {--}}
{{--				$('#MoreInfo').show();--}}
{{--			} else {--}}
{{--				$('#MoreInfo').hide();--}}
{{--			}--}}
{{--		});--}}


{{--		(function ($) {--}}
{{--			$(function () {--}}
{{--				var i = 1;--}}
{{--				var addFormGroup = function (event) {--}}
{{--					b = i++;--}}
{{--					event.preventDefault();--}}

{{--					var $formGroup = $(this).closest('.form-group');--}}
{{--					var $multipleFormGroup = $formGroup.closest('.multiple-form-group');--}}
{{--					var $formGroupClone = $formGroup.clone();--}}
{{--					console.log($formGroupClone);--}}
{{--					$(this).toggleClass('btn-primary btn-add btn-danger btn-remove').html('–');--}}

{{--					$formGroupClone.find('input.name0').val('').attr('name', 'child[' + (b) + '][name]');--}}
{{--					$formGroupClone.find('input.description0').val('').attr('name', 'child[' + (b) + '][description]');--}}
{{--					$formGroupClone.insertAfter($formGroup);--}}

{{--					var $lastFormGroupLast = $multipleFormGroup.find('.form-group:last');--}}
{{--					if ($multipleFormGroup.data('max') <= countFormGroup($multipleFormGroup)) {--}}
{{--						$lastFormGroupLast.find('.btn-add').attr('disabled', true);--}}
{{--					}--}}
{{--				};--}}

{{--				var removeFormGroup = function (event) {--}}
{{--					event.preventDefault();--}}

{{--					var $formGroup = $(this).closest('.form-group');--}}
{{--					var $multipleFormGroup = $formGroup.closest('.multiple-form-group');--}}

{{--					var $lastFormGroupLast = $multipleFormGroup.find('.form-group:last');--}}
{{--					if ($multipleFormGroup.data('max') >= countFormGroup($multipleFormGroup)) {--}}
{{--						$lastFormGroupLast.find('.btn-add').attr('disabled', false);--}}
{{--					}--}}

{{--					$formGroup.remove();--}}
{{--				};--}}

{{--				var countFormGroup = function ($form) {--}}
{{--					return $form.find('.form-group').length;--}}
{{--				};--}}

{{--				$(document).on('click', '.btn-add', addFormGroup);--}}
{{--				$(document).on('click', '.btn-remove', removeFormGroup);--}}

{{--			});--}}
{{--		})(jQuery);--}}

{{--		$('#datatableTable').DataTable({--}}
{{--			"serverSide": false,--}}
{{--		});--}}
{{--	</script>--}}
{{--@endsection--}}