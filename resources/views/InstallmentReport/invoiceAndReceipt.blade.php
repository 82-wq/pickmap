@extends('InstallmentReport.layout.main')

@section('titlePage','TAX Invoice')

@section('content')
        <div class="">
            <p>Dear
                <strong>{{ $installmentLog->installment->user->en_first_name .' '. $installmentLog->installment->user->en_last_name }}</strong>
            </p>
            <p>
                Regarding contract No
                <strong>{{ $installmentLog->installment->apply->file_number }}</strong>
                for visa subclass
                <span>{{ $installmentLog->installment->visa->short_name }}</span>
                , This is to inform that totally
                <strong> {{ $installmentLog->installment->showPriceWithPercent .' '.$installmentLog->installment->showUnit  }}</strong>
                ( {{ $installmentLog->installment->price.' '.$installmentLog->installment->showUnit }}
                + {{ $installmentLog->installment->gst_percentage}}% GST )
                has been withdrawn from our agent (trust) account into our business account
            </p>
        </div>
@endsection


@push('more_text')
    <div>
        <p>VISAPICK PTY LTD</p>
        <p>ABN: 40 654 547 645</p>
    </div>
@endpush
