{{--@extends('layouts.panel.panel')--}}

{{--@section('title',__("File Note Reservation"))--}}


{{--@section('content')--}}
{{--	<div class="row" xmlns="http://www.w3.org/1999/html">--}}
{{--		<div class="col-12">--}}
{{--			<div class="page-title-box">--}}
{{--				<div class="page-title-right">--}}
{{--					<a class="btn btn-primary waves-effect width-md waves-light" href="javascript:void(0);" title="show" data-toggle="modal" data-target="#AddNewReservationLogModal">--}}
{{--						<i class="fa fa-plus"></i>--}}
{{--						{{ __("Add New Reservation Log") }}--}}
{{--					</a>--}}
{{--				</div>--}}
{{--				<h4 class="page-title">{{ __("File Note Reservation") }}</h4>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--	--}}
{{--	<div class="card card-outline card-success">--}}
{{--		<div class="card-body">--}}
{{--			<div class="row">--}}
{{--				<div class="col-12">--}}
{{--					<h4><i class="fas fa-globe"></i> {{ $reservation->service->name }}</h4>--}}
{{--				</div>--}}
{{--				<div class="col-md-12">--}}
{{--					<hr>--}}
{{--					<br>--}}
{{--				</div>--}}
{{--				<!-- /.col -->--}}
{{--			</div>--}}

{{--			--}}
{{--			<!-- Table row -->--}}
{{--			<div class="row">--}}
{{--				<div class="col-md-12">--}}
{{--					<div class="table-responsive">--}}
{{--						<table class="table table-hover">--}}
{{--							<thead class="thead-dark">--}}
{{--							<tr>--}}
{{--								<th class="text-center">#</th>--}}
{{--								<th class="text-center">{{ __("Date Used") }}</th>--}}
{{--								<th class="text-center">{{ __("Use Amount") }}</th>--}}
{{--								<th class="text-center">{{ __("Description") }}</th>--}}
{{--								<th class="text-center">{{ __("Created At") }}</th>--}}
{{--							</tr>--}}
{{--							</thead>--}}
{{--							<tbody>--}}
{{--							@if(!empty($reservation->reservationLogs[0]))--}}
{{--								@foreach($reservation->reservationLogs as $key => $value)--}}
{{--									<tr>--}}
{{--										<td class="text-center">{{ ++$key }}</td>--}}
{{--										<td class="text-center">{{  changeDateFormat($value->date_used,'d/m/Y')   }}</td>--}}
{{--										<td class="text-center">{{ $value->amount }} {{ $reservation->unit_fa }}</td>--}}
{{--										<td class="text-center">{{ $value->description }}</td>--}}
{{--										<td class="text-center">{{ $value->created_at  }}</td>--}}
{{--									</tr>--}}
{{--								@endforeach--}}
{{--							@endif--}}
{{--							</tbody>--}}
{{--						</table>--}}
{{--					</div>--}}
{{--				</div>--}}
{{--			--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--	--}}
{{--	--}}
{{--	<div class="modal fade" id="AddNewReservationLogModal" role="dialog" aria-labelledby="AddNewReservationLogModalTitle" aria-hidden="true">--}}
{{--		<div class="modal-dialog modal-sm" role="document">--}}
{{--			<div class="modal-content" id="modal_body">--}}
{{--				<div class="modal-header">--}}
{{--					{{ __("Add New Reservation Log") }}--}}
{{--				</div>--}}
{{--				<div class="modal-body">--}}
{{--					<form action="{{ route('reservations.update',['reservation'=>$reservation->id])  }}" class="formAjax" data-method="PATCH" method="POST" data-log="false" data-table-reload="false">--}}
{{--						@csrf--}}
{{--						@method('PATCH')--}}
{{--						<div class="row">--}}
{{--							<div class="col-md-12">--}}
{{--								@component('components.form.input',[--}}
{{--									'object' => NULL,--}}
{{--									'name' => 'date_used',--}}
{{--									'class' => 'datepicker',--}}
{{--									'label' => 'Date Used',--}}
{{--									'attributes' => 'data-date-format=dd/mm/yyyy',--}}
{{--									'required'=> 'required',--}}
{{--									"autocomplete" => "off"--}}
{{--								])@endcomponent--}}
{{--							</div>--}}
{{--							<div class="col-md-12">--}}
{{--								<div class="form-group">--}}
{{--									<label>{{ __("Use Amount") }} <span class="text-danger">*</span></label>--}}
{{--									<div class="input-group my-group">--}}
{{--										<input name="amount" class="form-control" type="number" required>--}}
{{--										<select name="unit" id="unit" class="form-control" style="max-width: 88px;border-radius: 5px 0 0 5px;" disabled>--}}
{{--											<option value="Dollar" selected>{{ $reservation->unit_fa }}</option>--}}
{{--										</select>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--							</div>--}}
{{--							<div class="col-md-12">--}}
{{--								<div class="form-group">--}}
{{--									<label>{{ __("Description") }}</label>--}}
{{--									<textarea class="form-control" name="description" id="description" rows="4"></textarea>--}}
{{--								</div>--}}
{{--							</div>--}}
{{--							<div class="col-md-12">--}}
{{--								<button class="btn btn-success waves-effect width-md waves-light d-block w-100">{{ __("Save And Update") }}</button>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--					</form>--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}


{{--@endsection--}}

