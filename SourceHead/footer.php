<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
      	<h3 id="modalheading"> Send Link to Your Channel Partners</h3>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
       
      </div>
      <div class="modal-body" style="text-align: center">
        <img id="modalimage" src=""
        class="qr-code img-thumbnail img-responsive specific" />
        <br>
        <a id="url" target="_blank"></a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <!--<button type="button" id="target" onclick="saveimage();" class="btn btn-primary">Save</button>-->
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
	function ShowQR(id){
		var imagelink = "https://chart.googleapis.com/chart?cht=qr&chl=https://www.demo.cafecreamycool.com/NewCPReg.php?id="+id+"&chs=160x160&chld=L|0";
		document.getElementById("modalimage").src = imagelink;
		//document.getElementById("modalheading").innerHTML = id;
		$('#url').attr('href','https://www.demo.cafecreamycool.com/NewCPReg.php?id='+id);
		$('#url').html('https://www.demo.cafecreamycool.com/NewCPReg.php?id='+id);
	};

       


</script>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://superal.github.io/canvas2image/canvas2image.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js" integrity="sha512-s/XK4vYVXTGeUSv4bRPOuxSDmDlTedEpMEcAQk0t/FMd9V6ft8iXdwSBxV0eD60c6w/tjotSlKu9J2AAW1ckTA==" crossorigin="anonymous"></script>
                       <script>
                        function saveimage() {
        html2canvas(document.querySelector('.specific'), {
            onrendered: function(canvas) {
                // document.body.appendChild(canvas);
              return Canvas2Image.saveAsPNG(canvas);
            }
        });
    };</script>
<!-- BEGIN: Footer--
    <footer class="footer footer-static footer-light navbar-border navbar-shadow">
      <p class="clearfix blue-grey lighten-2 text-sm-center mb-0 px-2"><span class="float-md-left d-block d-md-inline-block">Copyright &copy; 2021 <a class="text-bold-800 grey darken-2" href="https://www.csismtechnologies.com" target="_blank">CSism Technologies</a></span><span class="float-md-right d-none d-lg-block">Hand-crafted & Made with<i class="ft-heart pink"></i><span id="scroll-top"></span></span></p>
    </footer>
    <!-- END: Footer-->