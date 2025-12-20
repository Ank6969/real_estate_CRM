    <style>
    .border{ border-radius:5px; padding: 0; }
    .availa{ font-size: 10px; color: #000; }
    </style>
        <div class="modal animated buildingin text-left" id="buildingin" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header text-center">
						<h4>Project: <span id="pronam"></span></h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
    					<div class="col-md-12" id="buldin"></div>
                    </div>
				</div>
			</div>
		</div>
		
	<script>
	function bulinvid(id2) {
        $.ajax({
            type: "POST",
            url: "../popups/buildinginvget.php",
            data: { id2: id2 },
            success: function(data) {
                var responses = $.parseJSON(data);
                console.log(responses);
                
                // Clear previous content
                $('#pronam').html(responses.length > 0 ? responses[0].project_name : 'No building data found');
                $('#buldin').html('');
                
                if (responses.length > 0) {
                    // Sort responses by wing and then by floor
                    responses.sort(function(a, b) {
                    if (a.wing < b.wing) return -1;
                    if (a.wing > b.wing) return 1;
                    
                    // Convert floor and flat to integers for proper numerical sorting
                    var floorA = parseInt(a.floor, 10);
                    var floorB = parseInt(b.floor, 10);
                    if (floorA < floorB) return -1;
                    if (floorA > floorB) return 1;
                    
                    var flatA = parseInt(a.flat, 10);
                    var flatB = parseInt(b.flat, 10);
                    if (flatA < flatB) return -1;
                    if (flatA > flatB) return 1;
                    
                    return 0;
                });
                    
                    var previousWing = '';
                    var previousFloor = '';
                    var html = ''; // Initialize an empty string for HTML
                    
                    // Loop through each response
                    $.each(responses, function(index, response) {
                        // Check if the wing has changed
                        if (response.wing !== previousWing) {
                            if (index !== 0) {
                                html += '</div><hr>';  // Close previous wing section and add a horizontal line
                            }
                            html += '<h5 class="text-center">' + response.wing + '</h5>';
                            previousWing = response.wing;  // Update the previousWing
                            previousFloor = '';  // Reset previousFloor for the new wing
                        }
                        
                        // Check if the floor has changed
                        if (response.floor !== previousFloor) {
                            if (previousFloor !== '') {
                                html += '</div>';  // Close previous floor row
                            }
                            html += '<div class="row" style="gap:5px;margin-bottom:5px;">';  // Start a new row for the new floor
                            previousFloor = response.floor;  // Update the previousFloor
                        }
                        // Determine the background color based on the booked status
                        var backgroundColor = '';
                        if (response.availability === '') {
                            
                        } else {
                            backgroundColor = 'background-color: lightgreen;';
                        }
                        // Add the current flat to the row
                        html += '<div class="col-md-1 border text-center" style="'+backgroundColor+'">' + response.flat + ' <br><span class="availa">' + response.availability + '</span></div>';
                    });
                    
                    // Close the last row if it exists
                    html += '</div>';
                    // Append the constructed HTML to the container
                    $('#buldin').append(html);
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX Error: " + status + " - " + error);
            }
        });
    }
	</script>