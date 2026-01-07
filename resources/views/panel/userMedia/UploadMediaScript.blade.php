@push('js')
    <script>
        $(document).ready(function(){
            $(document).on("click","a.upload-media", function () {
                let id=$(this).attr('data-id')
                $("input#"+id).click()
            })

            $(document).on("change","input.upload-media",function (e){
                var formData = new FormData();
                formData.append('document_file', e.target.files[0]);
                formData.append('_method',"PUT");
                $.ajax({
                    url:$(this).attr("data-url") ,
                    data: formData,
                    type: 'POST',
                    contentType: false, // NEEDED, DON'T OMIT THIS (requires jQuery 1.6+)
                    processData: false, // NEEDED, DON'T OMIT THIS
                    success: function (data) {
                        table.data().ajax.reload(null, false);
                        flash(data.message, 'success');
                    },
                    error: function (data) {
                        $.each(data.responseJSON.errors, function (key, value) {
                            flash(value[0], 'error');
                        });
                    }
                })
            })
        })
    </script>
@endpush