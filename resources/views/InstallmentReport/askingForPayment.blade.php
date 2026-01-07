@extends('InstallmentReport.layout.main')

@section('titlePage','Payment Request')

@section('content')
    <div class="">
        <p>Dear
            <strong>{{ $installmentLog->installment->user->en_first_name .' '. $installmentLog->installment->user->en_last_name }}</strong>
        </p>
        <p>
            Regarding contract No <strong
                class="sharped">{{ $installmentLog->installment->apply->file_number }}</strong> for <span
                class="sharped">{{ $installmentLog->installment->visa->short_name }}</span>, please pay the following
            amount.
        </p>
    </div>
    <div class="py-4 mb-8">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 px-2">
            <tr class="">
                <th class="py-2 ps-2">No</th>
                <th class="py-2">Payment Subject</th>
                <th class="py-2">Amount</th>
                <th class="py-2">GST</th>
                <th class="py-2">SCH</th>
                <th class="py-2">Due Date</th>
                <th class="py-2 pe-2">Total</th>
            </tr>
            </thead>
            <tbody>
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 ">
                <td class="py-2 ps-2">1</td>
                <td class="py-2">{{ $installmentLog->installment->title }}</td>
                <td class="py-2">{{ $installmentLog->installment->price }} {{ $installmentLog->installment->showUnit }}</td>
                <td class="py-2">{{ $installmentLog->installment->gst_percentage }}%</td>
                <td class="py-2">{{ $installmentLog->installment->sure_charge }}%</td>
                <td class="py-2">{{ $installmentLog->installment->show_created_at }}</td>
                <td class="py-2 pe-2">
                    {{ $installmentLog->installment->show_full_price }}
                    {{ $installmentLog->installment->showUnit }}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    @php
        $type = [$installmentLog->installment->category->other][0];
    @endphp
    <div class="">
        <ul>
            @if($type['type'] == 'installment')
                <li>
                    <strong>Agent Account Visapick: </strong>
                    Suncorp Bank
                </li>
                <li>
                    <strong>Account holder: </strong>
                    VISAPICK PTY LTD
                </li>
                <li>
                    <strong>Account Number: </strong>
                    005-906-741 <strong>BSB:</strong> 484-799
                </li>
            @else
                <li>
                    <strong>Client Account-Legal fees: </strong>
                    Suncorp Bank
                </li>
                <li>
                    <strong>Account holder: </strong>
                    KANGAROOZ TRADING PTY LTD
                </li>
                <li>
                    <strong>Account Number: </strong>
                    353-722-732 <strong>BSB:</strong> 484-799
                </li>
            @endif
        </ul>
    </div>
@endsection
