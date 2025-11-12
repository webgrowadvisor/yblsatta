<!-- Internet Connection Status-->
<div class="internet-connection-status" id="internetStatus"></div>
    <!-- Footer Nav-->
    <!-- <div class="footer-nav-area" id="footerNav">
      <div class="suha-footer-nav">
        <ul class="h-100 d-flex align-items-center justify-content-between ps-0 d-flex rtl-flex-d-row-r">
          <li><a href="home"><i class="fa-solid fa-house"></i>Home</a></li>
          <li><a href="message"><i class="fa-solid fa-comment-dots"></i>Chat</a></li>
          <li><a href="cart"><i class="fa-solid fa-bag-shopping"></i>Basket</a></li>
          <li><a href="settings"><i class="fa-solid fa-gear"></i>Settings</a></li>
          <li><a href="pages"><i class="fa-solid fa-heart"></i>Pages</a></li>
        </ul>
      </div>
    </div> -->
    <!-- All JavaScript Files-->
    <script src="<?=base_url()?>js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>js/jquery.min.js"></script>
    <script src="<?=base_url()?>js/waypoints.min.js"></script>
    <script src="<?=base_url()?>js/jquery.easing.min.js"></script>
    <script src="<?=base_url()?>js/owl.carousel.min.js"></script>
    <script src="<?=base_url()?>js/jquery.magnific-popup.min.js"></script>
    <script src="<?=base_url()?>js/jquery.counterup.min.js"></script>
    <script src="<?=base_url()?>js/jquery.countdown.min.js"></script>
    <script src="<?=base_url()?>js/jquery.passwordstrength.js"></script>
    <script src="<?=base_url()?>js/jquery.nice-select.min.js"></script>
    <script src="<?=base_url()?>js/theme-switching.js"></script>
    <script src="<?=base_url()?>js/no-internet.js"></script>
    <script src="<?=base_url()?>js/active.js"></script>
    <script src="<?=base_url()?>js/pwa.js"></script>
    
    <script>
	    
	    $(document).ready(function(){   
	        
	            $('.cart').click(function(e){
    		             e.preventDefault();
                        $.ajax({
								type: "GET",
								url: "<?=base_url() . 'Users/mybidconfomation/'?>",
								cache:false,
								processData: false,
                				contentType: false,
                				async: false,
								success:function(data){
									window.location.reload();
								}
						});
                });

				$(".did").click(function()
				{
				    var id = $(this).attr('data-id');
				    var sid = $(this).attr('data-session');
				    var bal = $(this).attr('data-bal');
				// 	alert(id); 
						$.ajax({
								type: "GET",
								url: "<?=base_url() . 'Users/mybid_delete/'?>" + id + "/"+sid + "/"+bal,
								cache:false,
								processData: false,
                				contentType: false,
                				async: false,
								success:function(data){
									window.location.reload();
								}
						});
				});
		});
	</script>
