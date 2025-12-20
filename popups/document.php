            <div class="modal animated status text-left" id="status" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
                <div class="modal-dialog" role="document" style="max-width:400px;">
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Status</h5></div>
                        <form method="post" enctype="multipart/form-data" onsubmit="return confirmSubmission()">
                            <div class="modal-body">
                                <input type="hidden" name="bookiid" id="bookiid">
                                <label for="statusSelect">Select Status</label>
                                <select class="form-control" id="statusSelect" name="status">
                                    <option value="Sold">Sold</option>
                                    <option value="SoldLP">Sold LP</option>
                                    <option value="SoldNL">Sold NL</option>
                                    <option value="RegisterLP">Register LP</option>
                                    <option value="RegisterPD">Register PD</option>
                                    <option value="RegisterNL">Register NL</option>
                                </select>
                                <br>
                                <label for="documents">Upload Documents</label>
                                <input type="file" name="documents[]" id="documents" class="form-control" multiple accept=".jpg, .jpeg, .png, .gif, .pdf, .doc, .docx, .xls, .xlsx, .txt">
                                <button type="submit" name="updatetstatus" value="updatetstatus" class="btn btn-primary mt-1">Save</button>
                            </div>
                            <div class="modal-footer" style="justify-content:start;">
                                <div class="row" id="showdocuments"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
    <script>
        function seedocuments(id2) {
            $.ajax({
                type: "POST",
                url: "../popups/getdocudrop.php",
                data: { id2: id2 },
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if (response.length > 0) {
                        $('#statusSelect').val(response[0].availability || '');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching status: ", error);
                }
            });
            
            $.ajax({
                type: "POST",
                url: "../popups/getdocuments.php",
                data: { id2: id2 },
                dataType: "json",
                success: function(responses) {
                    console.log(responses);
                    if (responses.length > 0) {
                        $('#showdocuments').empty();
                        
                        $.each(responses, function(index, response) {
                            var fileUrl = response.img || '';
                            var did = response.did || '';
                            
                            var fileName = fileUrl.substring(fileUrl.lastIndexOf('/') + 1);
                            
                            var fileType = fileName.split('.').pop().toLowerCase();
                            
                            var html = '<div class="col-md-12 mt-2" id="hide' + did + '">';
                                html += '<label></label>';
                                html += '<a href="' + fileUrl + '" target="_blank" download>' + fileName + '</a>&nbsp;&nbsp;';
                                html += '<span onclick="deletedocu(' + did + ')" style="font-size:26px; color:red; margin-top:-6px; margin-right:0px;">';
                                html += '<i class="fa fa-window-close" aria-hidden="true"></i></span>';
                            html += '</div>';
                            
                            $('#showdocuments').append(html);
                        });
                    } else {
                        $('#showdocuments').html('<p>No documents found.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching documents: ", error);
                }
            });
        }
    </script>