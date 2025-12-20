    <style>
    .popup {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        max-width: 800px;
        width: 100%;
        padding: 20px;
        margin: 10px;
    }
    .popup-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 10px;
        flex-wrap: wrap;
    }
    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .filter-buttons button {
        margin-right: 0;
        padding: 5px 10px;
        border: none;
        background-color: #f0f0f0;
        border-radius: 4px;
        cursor: pointer;
        flex: 1;
    }
    .filter-buttons button:hover {
        background-color: #e0e0e0;
    }
    .popup-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
    .popup-controls input {
        padding: 5px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        flex: 1;
        min-width: 150px;
    }
    .filter-button {
        padding: 5px 10px;
        border: none;
        background-color: #007bff;
        color: white;
        border-radius: 4px;
        cursor: pointer;
        min-width: 80px;
    }
    .filter-button:hover {
        background-color: #0056b3;
    }
    .popup-body {
        margin-top: 20px;
        overflow-x: auto;
    }
    .departments-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 14px;
    }
    .departments-table th, .departments-table td {
        padding: 5px;
        border: 1px solid #e0e0e0;
        text-align: left;
    }
    .departments-table th {
        background-color: #f9f9f9;
    }
    .status {
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
    }
    .status.success {
        background-color: #28a745;
    }
    .status.processing {
        background-color: #ffc107;
    }
    .recruiter-info {
        display: flex;
        align-items: center;
    }
    .recruiter-info img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        margin-right: 10px;
    }
    .stats {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
    }
    .stat {
        background-color: #f9f9f9;
        padding: 10px;
        border-radius: 4px;
        width: calc(50% - 10px);
        text-align: center;
        margin-bottom: 10px;
    }
    .stat-bar {
        display: flex;
        height: 10px;
        background-color: #e0e0e0;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .stat-bar .bar {
        height: 100%;
    }
    .bar.hired {
        background-color: #28a745;
    }
    .bar.processing {
        background-color: #ffc107;
    }
    .stat-info {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
    }
    @media (max-width: 600px) {
        .popup {
            padding: 10px;
        }
        .popup-header,
        .popup-controls {
            flex-direction: column;
            align-items: flex-start;
        }
        .filter-buttons button {
            flex: none;
            width: 100%;
            margin-bottom: 10px;
        }
        .popup-controls input,
        .filter-button {
            width: 100%;
        }
        .departments-table th,
        .departments-table td {
            font-size: 12px;
        }
        .stat {
            width: 100%;
        }
    }
</style>
    
    <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
		<div class="modal-dialog" role="document" style="max-width:56%!important; margin:3.75rem auto;">
			<div class="modal-content popup">
                <div class="popup-header">
                    <h2><label id="projectname"></label></h2>
                    <div class="filter-buttons">
                        <button>Date/Time:&nbsp;&nbsp;<br><span id="date0"></span><br><span id="time0"></span></button>
                        <button>Flat_No:&nbsp;&nbsp;<br><span id="flatno0"></span></button>
                        <button>Wing:&nbsp;&nbsp;<br><span id="wing0"></span></button>
                        <button>Flat_Type:&nbsp;&nbsp;<br><span id="flattype0"></span></button>
                        <button>Visit:&nbsp;&nbsp;<br><span id="visit0"></span></button>
                    </div>
                </div>
                <div class="row" style="margin-left: 336px;margin-top: 12px;">
                    <div class="filter-buttons">
                     
                    </div>
                </div>
                <div class="popup-body">
                    <table class="departments-table">
                        <thead>
                            <tr>
                                <th>1<sup>st</sup> Applicant</th>
                                <th>2<sup>nd</sup> Applicant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>First Name : <label id="1fname0"></label></td>
                                <td>First Name : <label id="2fname0"></label></td>
                            </tr>
                            <tr>
                                <td>Last Name : <label id="1lname0"></label></td>
                                <td>Last Name</span> : <label id="2lname0"></td>
                            </tr>
                            <tr>
                                <td>1st Mobile No.: <label id="1mobile0"></label></td>
                                <td>1st Mobile No.</span> : <label id="3mobile0"></label></td>
                            </tr>
                              <tr>
                                <td>2nd Mobile No.: <label id="2mobile0"></label></td>
                                <td>2nd Mobile No.: <label id="4mobile0"></label></td>
                            </tr>
                              <tr>
                                <td>Email : <label id="1email0"></label></td>
                                <td>Email: <label id="2email0"></label></td>
                            </tr>
                              <tr>
                                <td>Aadhar No. : <label id="1aadhar0"></label>  <label id="1aadharimg"></label></td>
                                <td>Aadhar No. : <label id="2aadhar0"></label>  <label id="2aadharimg"></label></td>
                            </tr>
                              <tr>
                                <td>Pan No.: <label id="1pan0"></label>  <label id="1panimg"></label></td>
                                <td>Pan No. : <label id="2pan0"></label>  <label id="2panimg"></label></td>
                            </tr>
                              <tr>
                                <td>Address : <label id="1address0"></label></td>
                                <td>Address : <label id="2address0"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="popup-body">
                    <table class="departments-table">
                        <thead>
                            <tr>
                                <th>Channel Partner</th>
                                <th>Loan & Amount</th>
                                <th>Cost Sheet</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Full Name: <label id="cp_name0"></label></td>
                                <td>Loan / Self : <label id="loan0"></label></td>
                                <td>Unitcost : <label id="unitcost0"></label></td>
                            </tr>
                            <tr>
                                <td>Mobile No.: <label id="cp_mobile0"></td>
                                <td>Token By : <label id="token_pay0"></label></td>
                                <td>Stamp Duty: <label id="stampduty0"></label></td>
                            </tr>
                             <tr>
                                <td>Company Name : <label id="cp_company0"></td>
                                <td>Token Amount : <label id="token_amt0"></label></td>
                                <td>Registration : <label id="registration0"></label></td>
                            </tr>
                            <tr>
                                <td>Rera No.: <label id="cp_rera0"></label></td>
                                <td>Down Payment : <label id="downpay0"></label></td>
                                <td>GST: <label id="gst0"></label></td>
                            </tr>
                             <tr>
                                <td><h4 style="text-align:center;background-color:#626e82;color:#fff">Sourcing Manager</h4></td>
                                <td>Payment Proof : <label id="payment_proof0"></label></td>
                                <td>Legal: <label id="legal0"></lregistration0abel></td>
                            </tr>
                            <tr>
                                <td>Name : <label id="srcmanager"></label></td>
                                <td></td>
                                <td>Parking: <label id="Parking0"></label></td>
                            </tr>
                            <tr>
                                <td><h4 style="text-align:center;background-color:#626e82;color:#fff">Telecaller</h4></td>
                                <td></td>
                                <td>Package 1: <label id="totalpackage0"></label></td>
                            </tr>
                            <tr>
                                <td>Full Name : <label id="tele_name0"></label></td>
                                <td></td>
                                <td>Society Development: <label id="societydevelopment0"></label></td>
                            </tr>
                            <tr>
                                <td><h4 style="text-align:center;background-color:#626e82;color:#fff">Closing Manager</h4></td>
                                <td></td>
                                <td>Maintenance: <label id="maintanance0"></label></td>
                            </tr>
                            <tr>
                                <td>Name</span> : <label id="closmanager"></label></td>
                                <td></td>
                                <td>Package 2: <label id="totalpackage2"></label></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Agreement Value: <label id="agreementvalue0"></label></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Aminities Charges: <label id="amenitiescharges0"></label></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Other Charges: <label id="othercharges0"></label></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
	
	<script>
        function abc(id2){
            var $id2=id2;
            $.ajax({
            type: "POST",
            url: "../popups/GetBooking_Details.php",
            data:{id2:$id2},
            success:function (data)
            {
                var response = $.parseJSON(data);
                console.log(response);
                
                $('#bookingid0').val(response.booking_id || '');
                $('#customer_id0').val(response.customer_id || '');
                $('#date0').html(response.date || '');
                $('#time0').html(response.time || '');
                $('#flatno0').html(response.flat_no || '');
                $('#wing0').html(response.wing || '');
                $('#areause0').html(response.area_use || '');
                $('#flattype0').html(response.flat_type || '');
                $('#1fname0').html(response.fname1 || '');
                $('#1lname0').html(response.lname1 || '');
                $('#1mobile0').html(response.mobile1 || '');
                $('#2mobile0').html(response.mobile2 || '');
                $('#1email0').html(response.email1 || '');
                $('#1aadhar0').html(response.aadhar1 || '');
                $('#1pan0').html(response.pan1 || '');
                $('#1address0').html(response.address1 || '');
                $('#2fname0').html(response.fname2 || '');
                $('#2lname0').html(response.lname2 || '');
                $('#3mobile0').html(response.mobile3 || '');
                $('#4mobile0').html(response.mobile4 || '');
                $('#2email0').html(response.email2 || '');
                $('#2aadhar0').html(response.aadhar2 || '');
                $('#2pan0').html(response.pan2 || '');
                $('#2address0').html(response.address2 || '');
                $('#loan0').html(response.loan || '');
                $('#token_amt0').html(response.token_amt || '');
                $('#token_pay0').html(response.token_pay || '');
                $('#projectname').html(response.project_name || '');
                $('#unitcost0').html(response.unitcost || '');
                $('#agreementvalue0').html(response.agreementvalue || '');
                $('#stampduty0').html(response.stampduty || '');
                $('#registration0').html(response.registration || '');
                $('#gst0').html(response.gst || '');
                $('#societydevelopment0').html(response.societydevlopment || '');
                $('#legal0').html(response.legal || '');
                $('#Parking0').html(response.Parking || '');
                $('#maintanance0').html(response.maintenance || '');
                $('#amenitiescharges0').html(response.amenitiescharges || '');
                $('#othercharges0').html(response.othercharges || '');
                $('#totalpackage0').html(response.totalpack || '');
                $('#totalpackage2').html(response.pack2 || '');
                $('#visit0').html(response.visit_by || '');
                $('#projectname0').val(response.project_name || '');
                $('#downpay0').html(response.downpay || '');
            }
          });
        
        $.ajax({
        type: "POST",
        url: "../popups/GetSource_Details.php",
        data: { id2: id2 },
        success: function(data) {
          var response = $.parseJSON(data);
          if (response && response.fullname && response.name) {
            // Valid response data
            console.log(response);
            $('#srcmanager').html(response.fullname || '');
            $('#cp_name0').html(response.name || '');
            $('#cp_mobile0').html(response.mobile || '');
            $('#cp_company0').html(response.company || '');
            $('#cp_rera0').html(response.rera || '');
            $('#cpvisit').show();
          } else {
            $('#cpvisit').hide();
          }
        },
      });
      
      $.ajax({
        type: "POST",
        url: "../popups/Gettele_Details.php",
        data: { id2: id2 },
        success: function(data) {
          var response = $.parseJSON(data);
          if (response && response.fullname) {
            // Valid response data
            console.log(response);
            $('#tele_name0').html(response.fullname || '');
            $('#televisit').show();
          } else {
            $('#televisit').hide();
          }
        },
      });
      
      $.ajax({
        type: "POST",
        url: "../popups/Getclose_Details.php",
        data: { id2: id2 },
        success: function(data) {
          var response = $.parseJSON(data);
          if (response && response.fullname) {
            // Valid response data
            console.log(response);
            $('#closmanager').html(response.fullname || '');
          }
        },
      });
      
      $.ajax({
          type: "POST",
          url: "../popups/Getproof_Details.php",
          data: { id2: id2 },
          success: function(data) {
            var response = $.parseJSON(data);
            if (response) {
                // Valid response data
                console.log(response);
                $('#1aadharimg').html('');
                $('#1panimg').html('');
                $('#2aadharimg').html('');
                $('#2panimg').html('');
                $('#payment_proof0').html('');
                if (response.aadhar1) {
                    var html = '<a href="' + response.aadhar1 + '" download><i class="fa fa-download"></i> Download Aadhaar</a>';
                    $('#1aadharimg').append(html);
                }
                if (response.pan1) {
                    var html = '<a href="' + response.pan1 + '" download><i class="fa fa-download"></i> Download Pan</a>';
                    $('#1panimg').append(html);
                }
                if (response.aadhar2) {
                    var html = '<a href="' + response.aadhar2 + '" download><i class="fa fa-download"></i> Download Aadhaar</a>';
                    $('#2aadharimg').append(html);
                }
                if (response.pan2) {
                    var html = '<a href="' + response.pan2 + '" download><i class="fa fa-download"></i> Download Pan</a>';
                    $('#2panimg').append(html);
                }
                if (response.payment_proof) {
                    var html = '<a href="' + response.payment_proof + '" download><i class="fa fa-download"></i> Download Proof</a>';
                    $('#payment_proof0').append(html);
                }
            }
          },
        });
    } 
    </script>