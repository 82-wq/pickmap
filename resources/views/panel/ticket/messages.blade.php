    @foreach($messages as $message)
    @if($message->creator_type == 'user')
        <div class="col-6 rounded-3 mt-2 mb-2" style="box-shadow:#0b0b0b 1px 2px 6px -3px;">
            <p>
                {{ $message->creator->first_name .' '.$message->creator->last_name}}

                {{ $message->created_at }}
            </p>
            <p>{{ $message->body }}</p>
        </div>
        <div class="col-12"></div>
    @else
        <div class="col-6 mb-2">
        </div>
        <div class="col-6 rounded-3 mb-2 bg-info text-white" style="background-color: #67cfe7 !important">
            <p>
                ویزاپیک
                {{ $message->created_at }}
            </p>
            <p>{{ $message->body }}</p>
        </div>
    @endif
@endforeach

