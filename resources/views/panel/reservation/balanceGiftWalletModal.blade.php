<div class="modal fade" id="balanceGiftWalletModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body" style="min-height: 750px;">
            <div class="modal-body">
                <div class="alert bg-soft-success border-success  py-2 d-block text-center">
                   <span class="d-flex justify-content-center align-items-center text-success">
                        <strong class="me-2 text-dark">{{ __('Remaining credit') }}:</strong>
                        <span class="font-30" dir="ltr" style="font-size: 35px;">
                            {{ isset($apply) ? preDollar(number_format($apply->balance_gift_wallet)) : '0' }}
                        </span>
                   </span>
                </div>
                <ul class="nav nav-tabs nav-bordered nav-justified">
                    <li class="nav-item">
                        <a href="#decrease_in_credit" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                            {{ __("Credit consumption cases") }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#increase_credit" data-bs-toggle="tab" aria-expanded="false" class="nav-link ">
                            {{ __("Increase credit") }}
                        </a>
                    </li>

                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="decrease_in_credit">
                        @can('reservations.show')
                            @php
                                $columnsDecrease = [
                                    ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
                                    ["name"=>"Service", "data"=> 'service_id', "className"=> "text-center"],
                                    ["name"=>"Original Price", "data"=> 'original_price', "className"=> "text-center"],
                                    ["name"=>"5X Use Percent", "data"=> 'discount_percent', "className"=> "text-center"],
                                    ["name"=>"5X Use Price", "data"=> 'credit_paid', "className"=> "text-center"],
                                    ["name"=>"Price Paid Cash", "data"=> 'price_paid', "className"=> "text-center"],
                                ];
                            @endphp
                            @include('components.html.datatable',[
                                  'columns'=>$columnsDecrease,
                                  'route' => MakeUrl('reservations.index'),
                                  'table'=>'showReservationsListTableBalanceGiftWalletModal',
                                  'id'=>'showReservationsListTableBalanceGiftWalletModal',
                            ])
                        @endcan
                    </div>
                    <div class="tab-pane" id="increase_credit">
                        @can('introductions.show')
                            @php
                                $columnsIncrease = [
                                    ["name"=>"ID","data"=> "id", "className"=> "text-center"],
                                    ["name"=>"Personal introduced","data"=> 'full_name', "className"=> "text-center"],
                                    ["name"=>"Status","data"=> 'status', "className"=> "text-center"],
                                    ["name"=>"Selected Reward","data"=> 'price', "className"=> "text-center"],
                                    ["name"=>"Paid Status","data"=> 'paid_status', "className"=> "text-center"],
                                ];
                            @endphp
                            @include('components.html.datatable',[
                                  'columns'=>$columnsIncrease,
                                  'route' => MakeUrl('introductions.index'),
                                  'parameter'=>['status'=>'commission'],
                                  'table'=>'showIntroductionsListTableBalanceGiftWalletModal',
                                  'id'=>'showIntroductionsListTableBalanceGiftWalletModal',
                            ])
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
