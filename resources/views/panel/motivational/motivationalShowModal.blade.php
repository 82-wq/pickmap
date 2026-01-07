<div class="modal fade" id="motivationalShowModal" role="dialog" aria-modal="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="motivational-info-modal-body">
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group ">
								<p class="fw-bold text-start line-height-5 mb-4">
									{{ __("Sentence") }}
									<span class="d-block" id="sentence"></span>
								</p>
								<p class="fw-bold text-start line-height-5">
									{{ __("Sentence (english)") }}
									<span class="d-block" id="en_sentence"></span>
								</p>
								<hr>
								<p class="fw-bold text-start">
									{{ __("Created at") }}:
									<span id="created_at"></span>
								</p>
								<p class="fw-bold text-start">
									{{ __("Updated at") }}::
									<span id="updated_at"></span>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


@push('js')
	<script>
		$('#motivationalShowModal').on('show.bs.modal', function (event) {
			var parent = $("#motivational-info-modal-body");
			var id = $(event.relatedTarget).data('id');
			const fullPath = "{{ route('motivational.show', ':path') }}";
			const fullUrl = fullPath.replace(':path', id);
			ajaxSender(fullUrl, 'get', 'get', '', function (data) {
				$(parent).find('#sentence').html(data.sentence);
				$(parent).find('#en_sentence').html(data.en_sentence);
				$(parent).find('#created_at').html(data.created_at);
				$(parent).find('#updated_at').html(data.updated_at);
			});
		});
	</script>
@endpush