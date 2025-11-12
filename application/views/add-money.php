<?php
include('include/head.php');
?>
    
    <div class="page-content-wrapper" style="background:#f4f4f4">
  
      
      
      <div class="product-catagories-wrapper py-1">
        
     <div class="weekly-best-seller-area py-1">
        <div class="container">
        <!--<form >-->
             <div class="row mt-2">
                  <div class="col-3 text-center p-1">
                      <p class="pt-2"><b>Add Amount</b></p>              
                  </div>
                  <div class="col-9 text-center p-1">
                          <input class="form-control" id="point" type="text" value="" placeholder="Enter Points">
                  </div>
    
                  <div class="col-12 mt-3 p-1">
                    <button id="form" class="btn btn-warning btn-lg w-100 up" type="button">Submit</button>
                  </div>
                  
              </div>
		<!--</form>-->
        
        </div>
      </div>
     
    </div>
      
    </div>

   

    <!-- Internet Connection Status-->
        <?php
		include('include/foot.php');
		$uid = $this->session->userdata('id');
		$setting = $this->User->getlist('setting');
		?>

		<script>
        $(document).ready(function () {
            $("#form").on("click", function (e) {
							var amount = $("#point").val();
							e.preventDefault();
							if(amount > 499){
							    
							    window.location = 'https://api.whatsapp.com/send?phone=<?=$setting[0]->whatsapp?>&text=Amount To be Add: '+ amount +', User Id: <?=$uid?>';
							
							}else{
									alert('Amount Greater Than Five Hundred');
							}
            });
        });
    </script>
  </body>


</html>
