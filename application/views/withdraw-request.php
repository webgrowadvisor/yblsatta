<?php
include('include/head.php');
?>
    
    <div class="page-content-wrapper" style="background:#f4f4f4">
  
      
      
      <div class="product-catagories-wrapper py-1">
        
     <div class="weekly-best-seller-area py-1">
        <div class="container">
        <form id="form">
         <div class="row mt-2">
              <div class="col-3 text-center p-1">
                  <p class="pt-2"><b>Points</b></p>              
              </div>
              <div class="col-9 text-center p-1">
                      <input class="form-control" name="points" id="point" type="text" value="<?= $bel?>" placeholder="Enter Points">
              </div>

              <div class="col-12 mt-3 p-1">
                <button class="btn btn-warning btn-lg w-100 up" type="submit">Submit</button>
              </div>
              
          </div>
				</form>
        
        </div>
      </div>
     
    </div>
      
    </div>

   

    <!-- Internet Connection Status-->
    <?php
		include('include/foot.php');
		?>

		<script>
        $(document).ready(function () {
            $("#form").on("submit", function (e) {
							var amount = $("#point").val();
							
							e.preventDefault();
							if(amount > 0){
								$.ajax({
										type: "POST",
										url: "<?= base_url() . 'Users/withdraw_request'?>",
										data: new FormData(this),
										cache: false,
										processData: false,
										contentType: false,
										async: false,
										success: function(data){
											alert(data);
											window.location.reload();
										}
								});
							}else{
									alert('Amount Greater Than Zero');
							}
            });
        });
    </script>
  </body>


</html>
