<input type="text" id="justAnotherInputBox" placeholder="Type to filter" autocomplete="off"/>

@push('head')
	<link rel="stylesheet" href="{{ asset('assets/css/comboTreePlugin.css') }}">
@endpush

@push('script')
	<script src="{{ asset('assets/js/comboTreePlugin.js') }}"></script>
	<script type="text/javascript">
		var JSONData = '{{ $countries }}';
		jQuery(document).ready(function ($) {
			var comboTree = $('#justAnotherInputBox').comboTree({
				source: JSONData,
				isMultiple: false
			});
		});
	</script>
@endpush