@extends(panelBladeType(), ["page_title"=> __("Edit Installment") ])

@section('content')

    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __("Edit Installment"),
            'items' => [
                ['title'=>__('Installments'),'url' => route('installments.index')]
            ],
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('installments.update',['installment'=>$installment->id])  }}" method="POST"
                            <input name="redirectBack" type="hidden" value="{{ url()->previous() }}">
                            @csrf
                            @method('Patch')
                            <div class="row">
                                <div class="col-md-4">
                                    <x-visa-list filter="{{ FALSE }}" selected="{{ $installment->visa_id }}" disabled/>
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.input',[
                                            'name' => 'title',
                                            'label' => 'Title',
                                            'required' => 'required',
                                            'object' => isset($installment) ? $installment : NULL
                                    ])@endcomponent
                                </div>
                                <div class="col-md-2">
                                    @component('components.form.input',[
                                        'name' => 'price',
                                        'label' => 'Price',
                                        'required' => 'required',
                                        'object' => isset($installment) ? $installment : NULL
                                    ])@endcomponent
                                </div>
                                <div class="col-md-2">

                                    @component('components.form.select',[
                                        'name' => 'unit',
                                        'id' => 'unit',
                                        'label' => 'Unit',
                                        'required' => 'required',
                                        'items' => ['Dollar','Rial'],
                                        'selected' => $installment->unit
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.input',[
                                        'name' => 'payment_step',
                                        'label' => 'Payment Step',
                                        'required' => 'required',
                                        'object' => isset($installment) ? $installment : NULL
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.input',[
                                        'name' => 'invoice_step',
                                        'label' => 'Invoice Step',
                                        'required' => 'required',
                                        'object' => isset($installment) ? $installment : NULL
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                    @include('components.form.activities',['object'=>(isset($service) ? $service : null)])
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('js')
    <script>
        $(document).ready(function () {
            visaList({{ $installment->visa_id }});
        });
    </script>
@endpush
