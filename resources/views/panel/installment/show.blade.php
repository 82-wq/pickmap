@extends(panelBladeType(), ["page_title"=> __("Show Installment")])


@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __("Show Installment"),
            'items' => [
                ['title'=>__('Installments'),'url' => route('installments.index')]
            ],
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __("Full Name") }}<span class="text-danger">*</span></label>
                                    <input name="full_name" class="form-control" value="{{ \App\Models\User::query()->where(['id'=>$installment->user_id])->first()->full_name }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __("Visa") }} <span class="text-danger">*</span></label>
                                    <select name="visa_id" class="select2 form-control visa_id" id="visa_id" data-filter="false"
                                            disabled></select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __("Title") }}<span class="text-danger">*</span></label>
                                    <input name="title" class="form-control" value="{{ $installment->title }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __("Payment Step") }}<span class="text-danger">*</span></label>
                                    <input name="payment_step" class="form-control" value="{{ $installment->payment_step }}"
                                           disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __("Invoice Step") }}<span class="text-danger">*</span></label>
                                    <input name="invoice_step" class="form-control" value="{{ $installment->invoice_step }}"
                                           disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group my-group">
                                    <label class="w-100">{{ __("Price") }}</label>
                                    <input type="text" class="form-control" name="price" value="{{ $installment->price }}" disabled>
                                    <input class="form-control text-center addinput" value="{{ __($installment->unit) }}" disabled style="max-width: 70px;">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group my-group">
                                    <label class="w-100">{{ __("GST") }}</label>
                                    <input type="text" class="form-control" name="price" value="{{ $installment->gst_percentage }}" disabled>
                                    <input class="form-control text-center addinput" value="%" disabled style="max-width: 70px;">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group my-group">
                                    <label class="w-100">{{ __("Total Price") }}</label>
                                    <input type="text" class="form-control" name="price" value="{{ $installment->price + ($installment->price * $installment->gst_percentage / 100) }}" disabled>
                                    <input class="form-control text-center addinput" value="{{ __($installment->unit) }}" disabled style="max-width: 70px;">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group my-group">
                                    <label class="w-100">{{ __("Reminder for admin") }}</label>
                                    <input type="text" class="form-control text-center" name="reminder_date" id="reminderDate" disabled value="{{ $installment->reminder_date_show }}">
                                    <button class="form-control text-center addinput" style="max-width: 170px;" data-bs-toggle="modal" data-bs-target="#ChangeModalInstallment">
                                        {{ __("Change alarm date")  }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-group my-group">
                                    <form action="{{ route('installments.update',['installment'=>$installment->id])  }}" method="POST" data-log="true" data-method="PATCH" class="formAjax w-100" data-close-modal-after="true" data-modal-id="ChangeModalInstallment" id="quickForm2">
                                        <input name="id" type="hidden" value="{{ $installment->id  }}">
                                        <input name="user_id" type="hidden" value="{{ $installment->user_id  }}">
                                        <input name="visa_id" type="hidden" value="{{ $installment->visa_id  }}">
                                        <input name="price" type="hidden" value="{{ $installment->price  }}">
                                        <input name="payment_step" type="hidden" value="{{ $installment->payment_step  }}">
                                        <input name="redirectBack" type="hidden" value="{{ url()->current() }}">
                                        <label class="w-100">{{ __("Description") }}</label>
                                        <textarea name="description" dir="auto" class="form-control" rows="3" onkeyup="delayToRun(function (){$('#quickForm2').submit();},500);">{{ $installment->description }}</textarea>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr>
                            </div>
                            <div class="row justify-content-between">
                                <div class="col-md-8">
                                    <h4> <span class="mx-2">{{ $installment->title }}</span></h4>
                                </div>
                                <div class="col-md-4">

                                    <p class="d-block text-end">
                                        <a class="btn btn-primary float-right text-center" href="javascript:void(0);"
                                           title="show" data-bs-toggle="modal" data-bs-target="#CreateModalInstallment">
                                            <i class="fa fa-plus"></i>
                                            {{ __("Change Status") }}
                                        </a>
                                    </p>

                                </div>
                            </div>


                            <div class="col-md-12 mt-4">
                                <div class="row">
                                    <div class="col-md-10 m-auto w-100 d-inline-flex justify-content-between" style="direction: rtl;">
                                        <div
                                                class="progress-bar-item {{ in_array($installment->status,['Unpaid','AskingForPayment','Pending','DifficultyPaying','PaidAndReceipt','InvoiceAndReceipt']) ? "active-progress" : '' }}">
                                <span class="progress-image">
                                    @if(in_array($installment->status,['Unpaid','AskingForPayment','Pending','DifficultyPaying','PaidAndReceipt','InvoiceAndReceipt']))
                                        <i class="mdi mdi-check"></i>
                                    @else
                                        <img src="{{ asset("/assets/images/4882073.png") }}">
                                    @endif
                                </span>
                                            <span class="progress-title">{{ __("Unpaid") }}</span>
                                        </div>
                                        <div
                                                class="progress-bar-item {{ in_array($installment->status,['AskingForPayment','Pending','DifficultyPaying','PaidAndReceipt','InvoiceAndReceipt']) ? "active-progress" : '' }}">
                                <span class="progress-image">
                                    @if(in_array($installment->status,['AskingForPayment','Pending','DifficultyPaying','PaidAndReceipt','InvoiceAndReceipt']))
                                        <i class="mdi mdi-check"></i>
                                    @else
                                        <img src="{{ asset("/assets/images/3224992.png") }}">
                                    @endif
                                </span>
                                            <span class="progress-title">
                                    {{ __("AskingForPayment") }}
                                </span>
                                        </div>
                                        <div
                                                class="progress-bar-item {{ in_array($installment->status,['Pending','PaidAndReceipt','InvoiceAndReceipt']) ? "active-progress" : '' }}">
                                <span class="progress-image">
                                    @if(in_array($installment->status,['Pending','PaidAndReceipt','InvoiceAndReceipt']))
                                        <i class="mdi mdi-check"></i>
                                    @else
                                        <img src="{{ asset("/assets/images/1980658.png") }}">
                                    @endif
                                </span>
                                            <span class="progress-title">{{ __("Pending") }}</span>
                                        </div>
                                        <div
                                                class="progress-bar-item {{ in_array($installment->status,['PaidAndReceipt','InvoiceAndReceipt']) ? "active-progress" : '' }}">
                                <span class="progress-image">
                                    @if(in_array($installment->status,['PaidAndReceipt','InvoiceAndReceipt']))
                                        <i class="mdi mdi-check"></i>
                                    @else
                                        <img src="{{ asset("/assets/images/4221617.png") }}">
                                    @endif
                                </span>
                                            <span class="progress-title">{{ __("PaidAndReceipt") }}</span>
                                        </div>
                                        <div
                                                class="progress-bar-item {{ in_array($installment->status,['InvoiceAndReceipt']) ? "active-progress" : '' }}">
                                <span class="progress-image">
                                    @if(in_array($installment->status,['InvoiceAndReceipt']))
                                        <i class="mdi mdi-check"></i>
                                    @else
                                        <img src="{{ asset("/assets/images/4388460.png") }}">
                                    @endif
                                </span>
                                            <span class="progress-title">{{ __("InvoiceAndReceipt") }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-12 mt-5">
                                <h4>{{ __("Details") }}</h4>
                            </div>
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped"
                                       id="datatableTable">
                                    <thead>
                                    <tr>
                                        <th>{{__("ID")}}</th>
                                        <th>{{__("Status")}}</th>
                                        <th>{{__("Date")}}</th>
                                        <th>{{__("Description")}}</th>
                                        <th>{{__("Link")}}</th>
                                        <th>{{__("Creator")}}</th>
                                        <th>{{__("Created At")}}</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="ChangeModalInstallment" role="dialog" aria-labelledby="ChangeModalInstallment"
         aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content" id="modal_body">
                <div class="modal-header">
                    {{ __("Change Status") }}
                </div>
                <div class="modal-body">
                    <form action="{{ route('installments.update',['installment'=>$installment->id])  }}" method="POST" data-log="true" data-method="PATCH" class="formAjax" data-close-modal-after="true" data-modal-id="ChangeModalInstallment" id="quickForm">
                        <input name="id" type="hidden" value="{{ $installment->id  }}">
                        <input name="user_id" type="hidden" value="{{ $installment->user_id  }}">
                        <input name="visa_id" type="hidden" value="{{ $installment->visa_id  }}">
                        <input name="price" type="hidden" value="{{ $installment->price  }}">
                        <input name="payment_step" type="hidden" value="{{ $installment->payment_step  }}">
                        <input name="redirectBack" type="hidden" value="{{ url()->current() }}">
                        @csrf
                        @method('Patch')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __('Status') }}<i class="text-danger">*</i></label>
                                    <select class="form-control select2" name="status_reminder_date">
                                        <option value="1">مجدد یادآوری شود</option>
                                        <option value="0">یادآوری خاموش شود</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>در تاریخ</label>
                                    <input name="reminder_date" class="form-control datepicker" data-date-format="dd/mm/yyyy" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <p class="font-10">در صورتی که میخواید مجددا این قسط یادآوری شود تاریخ را انتخاب کنید در
                                    غیر این صورت فیلد تاریخ خالی باشد</p>
                                <button class="btn btn-success btn-block ajaxloader">{{ __("Save") }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="CreateModalInstallment" role="dialog" aria-labelledby="CreateModalInstallmentTitle"
         aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content" id="modal_body">
                <div class="modal-header">
                    {{ __("Change Status") }}
                </div>
                <div class="modal-body">
                    <form action="{{ route('installmentlogs.store')  }}" class="formAjax" method="POST"
                          data-log="false">
                        <input type="hidden" name="installment_id" value="{{ $installment->id }}">
                        @csrf
                        @method('POST')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __("Title") }}<span class="text-danger">*</span></label>
                                    <input class="form-control" value="{{ $installment->title }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __('Status') }}<i class="text-danger">*</i></label>
                                    {!! SelectConstantList(\App\Constants\InstallmentConstant::Status,'status',[ old('status', (isset($visa) ? $visa->status : ''))]) !!}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __("Date") }}<span class="text-danger">*</span></label>
                                    <input name="date" class="form-control datepicker" data-date-format="dd/mm/yyyy"
                                           autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __('Description') }}</label>
                                    <textarea name="description" class="form-control" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button class="btn btn-success btn-block ajaxloader">{{ __("Save") }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script>
        var table = $('#datatableTable').DataTable({
            "processing": true,
            "serverSide": true,
            "searchHighlight": true,
            "ajax": {
                "url": "{{ route('installmentlogs.index') }}?installment_id={{ $installment->id }}",
                "dataType": "json",
                "type": "GET",
                "data": {"_token": "<?= csrf_token() ?>"}
            },
            "order": [[0, 'desc']],
            "stateSave": true,
            "stateDuration": 60,
            "columns": [
                {"data": "id", "className": "text-center"},
                {"data": "status", "className": "text-center"},
                {"data": 'date', "className": "text-center"},
                {"data": 'description', "className": "text-center"},
                {"data": 'link', "className": "text-center"},
                {"data": 'creator_id', "className": "text-center"},
                {"data": 'created_at', "className": "text-center"},
            ],
        });

        $(document).ready(function () {
            visaList({{ $installment->visa_id }});
        });


        $("#ChangeModalInstallment").on("hidden.bs.modal", function () {
            ajaxSender("{{ route('installments.show',['installment'=>$installment->id]) }}", 'get', 'get', null, function (response) {
                var data = response.data;
                $('#reminderDate').val(data.reminder_date_show);
            });
        });

    </script>
@endpush