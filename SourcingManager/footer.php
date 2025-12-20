<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="modalheading">Send Link to Your Channel Partners</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <img id="modalimage" src="" class="qr-code img-thumbnail img-responsive specific" alt="QR Code" />
        <br>
        <a id="url" target="_blank" href=""></a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js" integrity="sha512-s/XK4vYVXTGeUSv4bRPOuxSDmDlTedEpMEcAQk0t/FMd9V6ft8iXdwSBxV0eD60c6w/tjotSlKu9J2AAW1ckTA==" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/canvas2image/0.1.5/canvas2image.min.js" integrity="sha512-6qWb6KsFtrVoeB1qI68WnlZ1W7EwWjgyGKsDqPXj+7AyH2XUW8FcA7KlDYWvJ3gW1fYyJGVrHYQDw7ENnxHc4Q==" crossorigin="anonymous"></script>

<script>
      function ShowQR(id) {
        var baseURL = window.location.origin; // Get the server URL
        var imagelink = "https://api.qrserver.com/v1/create-qr-code/?data=" + baseURL + "/NewCPReg.php?id=" + id + "&size=160x160";
        document.getElementById("modalimage").src = imagelink;
        $('#url').attr('href', baseURL + '/NewCPReg.php?id=' + id);
        $('#url').text(baseURL + '/NewCPReg.php?id=' + id);
    }
    
    function saveimage() {
        html2canvas(document.querySelector('.specific')).then(function(canvas) {
          Canvas2Image.saveAsPNG(canvas);
        });
    };
</script>