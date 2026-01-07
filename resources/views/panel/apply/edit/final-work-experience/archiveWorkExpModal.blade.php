<div class="modal fade" id="archiveWorkExpModal" role="dialog"
     aria-labelledby="archiveWorkExpModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    {{__("Work experience archive list")}}
                    <span class="archiveWorkExpArchiveName"></span>
                </h5>
            </div>
            <div class="modal-body archiveWorkExpModalContent" id="archiveWorkExpModalContent">
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let archiveWorkExpModalParent = $('#archiveWorkExpModal');
        let archiveWorkExpModalContentParent = $('#archiveWorkExpModalContent');
        $('#archiveWorkExpModal').on('shown.bs.modal', function (event) {
            archiveWorkExpModalContentParent.html(loadingHtml())
            let url = `/api/panel/v1/user/${UserId}/work-experiences-archive?type=list&user_id=${UserId}&visa_id=${VisaId}&apply_id=${ApplyId}`;
            $.ajax({
                url: url,
                type: 'get',
                data: '',
                contentType: false,
                processData: false,
                success: function (response) {
                    archiveWorkExpModalContentParent.html(response);
                },
            });
        });
    </script>
@endpush
