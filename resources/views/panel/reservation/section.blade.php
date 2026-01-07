@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Service", "data"=> 'service_id', "className"=> "text-center"],
        ["name"=>"Original Price", "data"=> 'original_price', "className"=> "text-center"],
        ["name"=>"Max Amount", "data"=> 'max_amount', "className"=> "text-center"],
        ["name"=>"Use Amount", "data"=> 'use_amount', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col d-flex justify-content-end">
                @include('components.html.button',[
                   'modal' => true,
                   'target' => 'balanceGiftWalletModal',
                   'btnClass'  =>  'btn-blue ',
                   'icon' => ' ',
                   'title' => 'Remaining 5X credit details',
               ])
                @can('reservations.create')
                    @include('components.html.button',[
                        'title'=>'Create New',
                        'btnClass'=>'btn-danger',
                        'icon'=> 'fe-plus',
                        'modal' => true,
                        'target' => 'createNewReservationModal'
                    ])
                @endcan
            </div>
        </div>
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('reservations.index'),'parameter'=>['type'=>'5X']])
    </div>
</div>

@include('panel.reservation.showReservationSessionModal')
@include('panel.reservation.createNewReservationModal')
@include('panel.reservation.createServiceModal')
@include('panel.reservation.showReservationLogModal')
@include('panel.reservation.balanceGiftWalletModal')

@can('filenotes.index')
    @include('panel.filenote.editFileNoteModal')
    @include('panel.filenote.showFileNoteModal')
@endcan
@push('js')
    <script>
        function customDelete() {
            let fiveXCredit = $("#5x-credit");
            let urlApply = '{{ route('applies.info') }}?id={{ request()->get('apply_id') }}';
            ajaxSender(urlApply, 'get', 'get', '', function (response) {
                fiveXCredit.html(preDollar(numberFormat(response.balance_gift_wallet)));
                fiveXCredit.addClass('text-success');
                runAnimation('5x-credit', 'animate__heartBeat');
                delayToRun(function () {
                    fiveXCredit.removeClass()
                }, 3000);
            });
        }

    </script>
@endpush
