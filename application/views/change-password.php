<?php
include('include/head.php');
?>
    
    <div class="page-content-wrapper" style="background:#f4f4f4">
  
      
      
      <div class="product-catagories-wrapper py-1">
        
    
      
     
     <div class="weekly-best-seller-area py-1">
        <div class="container">
          <div class="text-center mt-2"><img src="<?=base_url()?>img/lock.png" width="240"></div>
         <div class="row mt-2">
              <div class="card user-data-card" style="background:none !important; box-shadow: none;">
            <div class="card-body">
              <form id="form">
                <div class="mb-3">
                  <!-- <div class="title mb-2"><i class="fa-solid fa-key"></i><span>Old Password</span></div> -->
                  <input class="form-control" required="" name="cpassword" id="cpassword" type="password" placeholder="Current Password">
                </div>
                <div class="mb-3">
                  <!-- <div class="title mb-2"><i class="fa-solid fa-key"></i><span>New Password</span></div> -->
                  <input class="input-psswd form-control" required="" id="registerPassword" name="registerPassword" type="text" placeholder="New Password">
                </div>
                <div class="mb-3">
                  <!-- <div class="title mb-2"><i class="fa-solid fa-key"></i><span>Confirm Password</span></div> -->
                  <input class="form-control" required="" name="confpassword" id="confpassword" type="password" placeholder="Confirm Password">
                </div>
                <button class="btn btn-warning w-100" type="submit">Update Password</button>
              </form>
            </div>
          </div>
          </div>
        

        </div>
      </div>
     
    </div>
      
    </div>

    <?php
		include('include/foot.php');
		?>
		<script>
        $(document).ready(function () {

            $("#form").on("submit", function (e) {
							var cpassword = $("#cpassword").val();
							var registerPassword = $("#registerPassword").val();
							var confpassword = $("#confpassword").val();
							e.preventDefault();
							if(cpassword != '' || registerPassword != '' || confpassword != ''){
								$.ajax({
										type: "POST",
										url: "<?= base_url() . 'Users/resetpassword'?>",
										data: new FormData(this),
										cache: false,
										processData: false,
										contentType: false,
										async: false,
										success: function(data){
											alert(data);
											if(data == "Reset Password Successfully!"){
												window.location = "<?=base_url() . 'Users/logout'?>";
											}
										}
								});
							}else{
									alert('Feild Required All');
							}
            });

        });
    </script>

  </body>


</html>
