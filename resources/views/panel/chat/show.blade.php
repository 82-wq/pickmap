@extends(panelBladeType(), ["page_title"=> __('Chat')])

@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
            'active'=> __('Reply to user'),
            'items' => [
    			['title'=>__('Chat'),'url'=>route('chats.index')]
    		],
        ])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<h5><b>{{ __('Text message') }}</b></h5>
						<form action="{{ route('chats.store') }}" enctype="multipart/form-data" class="uploadfile" method="post">
							@csrf
							<input type="hidden" name="user_id" value="{{ $id }}">
							@component('components.form.textarea',[
    							'name' => 'content',
    							'id' => 'textarea',
    							'placeholder' => __('You can only enter 300 characters'),
    							'value' => old('content'),
    							'attributes' => 'rows=8 maxlength=300'
							])@endcomponent

							<div class="d-flex justify-content-between">
								<input style="padding-top: 5px;" type="file" name="image">
								<button class="btn btn-success float-right mt-2">{{ __('Send') }}</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-sm-12">
			<div class="timeline" id="results" dir="ltr">
			</div>
			<div class="ajax-loading text-center">
				<img alt="loading" src="{{ asset('assets/panel/images/loading.gif') }}">
			</div>
		</div>
	</div>

@endsection

@push('js')
	<script type="text/javascript">
		var page = 1;
		load_more(page);
        
        $(window).scroll(function() {
            if($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
                page++;
                console.log(page);
                load_more(page);
            }
        });
        
		function load_more (page) {
			$('.ajax-loading').show();
			var pageination = 'page=' + page;
			ajaxSender('', "GET", "GET", pageination, function (reponse) {
				if (reponse.data.data.length == 0) {
					$('.ajax-loading').html("{{ __('Nothing found') }}");
					return;
				}
				var text = '';
				var result = '';
				for (i = 0; i < reponse.data.data.length; i++) {
					result = reponse.data.data[i];
					if (result.is_support === 1) {
						text += '<article class="timeline-item alt"><div class="timeline-desk"><div class="panel"><div class="panel-body"><span class="arrow-alt"></span><span class="timeline-icon bg-danger"><i class="mdi mdi-circle"></i></span><div class="col-md-12"><h4 class="text-danger pull-left">'+result.creator.full_name+'</h4><p class="timeline-date text-muted pull-right"><small>' + result.created_at + '</small></p></div><div class="col-md-12"><p class="text-left">' + checkText(result.type, result.content) + '</p></div></div></div></div></article>';
					} else {
						text += '<article class="timeline-item"><div class="timeline-desk"><div class="panel"><div class="panel-body"><span class="arrow-alt"></span><span class="timeline-icon bg-success"><i class="mdi mdi-circle"></i></span><div class="col-md-12"><h4 class="text-success pull-right">'+result.user.full_name+'</h4><p class="timeline-date text-muted pull-left"><small>' + result.created_at + '</small></p></div><div class="col-md-12"><p class="text-left">' + checkText(result.type, result.content) + '</p></div></div></div></div></article>';
					}
				}
				$('.ajax-loading').hide();
				$("#results").append(text);
			});
		}

		function checkText (type, text) {
			if (type == 'image') {
				return '<img style="padding-top:5px;width: 100%" src="/' + text + '" class="img-responsive" />';
			} else {
				return '<span style="padding-top:5px;" >' + text + '</span>';
			}
		}
	</script>
@endpush