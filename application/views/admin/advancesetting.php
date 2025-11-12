<?php
	$this->load->view('admin/include/head');
?>
                    <!-- Top Bar End -->

                    <!-- ==================
                         PAGE CONTENT START
                         ================== -->

                    <div class="page-content-wrapper">

                        <div class="container-fluid">

                            <div class="row">

                                    
                                
                                <div class="col-xl-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">
									<form id="from" >
                                         <div class="row">
                                             <div class="col-xl-12">
                                   					<h4 class="mt-0 header-title">Advance Setting</h4>
                                            		<p></p>
                               				 </div>     
          
                                                 <!-- <div class="form-group col-xl-6">
                                                    <label>Client Name</label>
													<select name="client_id" class="custom-select">
                                                        <option selected>Select Option</option>
                                                    </select>
                                                </div> -->

                                                <div class="form-group col-xl-6">
                                                    <label>WhatsApp Number</label>
                                                    <input type="text" class="form-control" value="<?= $setting[0]->whatsapp ?>" name="whatapp" placeholder="Enter ">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Tel.</label>
                                                    <input type="text" class="form-control" value="<?= $setting[0]->tel ?>" name="tel" placeholder="Enter ">
                                                </div>

                                                <!-- <div class="form-group col-xl-12">
                                                    <label>About Us</label>
													<textarea name="about" id="editor" cols="30" rows="10">  </textarea>
                                                </div> -->

                                                
                                               
                                                <div class="form-group col-xl-12">
                                                    <div>
                                                        <button type="submit" class="btn btn-pink waves-effect waves-light m-r-5">
                                                            Submit
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                                </div>
                                        </div>
                                    </div>
                                </div>

                                
                            </div>

                        </div><!-- container -->

                    </div> <!-- Page content Wrapper -->

                </div> <!-- content -->

                <footer class="footer">
         		© 2022 - 2023 Admiria <span class="text-muted d-none d-sm-inline-block float-right">Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</span>
				</footer>
            </div>
            <!-- End Right content here -->

        </div>
        <!-- END wrapper -->

 

        <?php  $this->load->view('admin/include/foot'); ?>
			
		<script>
		$(document).ready(function(){   

			$("#from").on("submit", function(e)
			{
				// alert('Hello');
				e.preventDefault();
				$.ajax({ 
					type: "POST",
					url: "<?= base_url() ?>Admin/settingajax", 
					data: new FormData(this),
					contentType: false,  
                    cache: false,  
                    processData:false, 
                    async:false, 
					success: function(data){
						alert(data); 
						// $("#from")[0].reset(); 
					}
				});
			});
		});

		</script>

<script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script>

<script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
	<script id="rendered-js" >
			CKEDITOR.replace('editor', {
			skin: 'moono',
			enterMode: CKEDITOR.ENTER_BR,
			shiftEnterMode: CKEDITOR.ENTER_P,
			toolbar: [{ name: 'basicstyles', groups: ['basicstyles'], items: ['Bold', 'Italic', 'Underline', "-", 'TextColor', 'BGColor'] },
			{ name: 'styles', items: ['Format', 'Font', 'FontSize'] },
			{ name: 'scripts', items: ['Subscript', 'Superscript'] },
			{ name: 'justify', groups: ['blocks', 'align'], items: ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
			{ name: 'paragraph', groups: ['list', 'indent'], items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
			{ name: 'links', items: ['Link', 'Unlink'] },
			{ name: 'insert', items: ['Image'] },
			{ name: 'spell', items: ['jQuerySpellChecker'] },
			{ name: 'table', items: ['Table'] }] });
	  </script>

		
    </body>
</html>
