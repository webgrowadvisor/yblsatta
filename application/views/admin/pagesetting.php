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
                                   					<h4 class="mt-0 header-title">Page Setting</h4>
                                            		<p></p>
                               				 </div>     
          
                                                <!-- <div class="form-group col-xl-6">
                                                    <label>Client Name</label>
													<select name="client_id" class="custom-select">
                                                        <option selected>Select Option</option>
                                                    </select>
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Project Name</label>
                                                    <input type="text" class="form-control" name="project_name" placeholder="Enter Project Name">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Project Cost</label>
                                                    <input type="text" class="form-control" name="proj_cost" placeholder="Enter Project Cost">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Advance Amt.</label>
                                                    <input type="text" class="form-control" name="proj_advance_amt" placeholder="Enter Pro. Advance Amt.">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Pending Amt.</label>
                                                    <input type="text" class="form-control" name="proj_pending_amt" placeholder="Enter Pro. Pending Amt.">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Est. Delivery Date</label>
                                                    <input type="date" class="form-control" name="pro_estimated_delivery_data" placeholder="Enter Pro. Est. Delivery Date">
                                                </div> -->

                                                <div class="form-group col-xl-12">
                                                    <label>About Us</label>
													<textarea name="about" id="editor" cols="30" rows="10"> <?= $page[0]->about ?> </textarea>
                                                </div>
												<div class="form-group col-xl-12">
                                                    <label>Notice</label>
													<textarea name="notice" id="editor1" cols="30" rows="10"> <?= $page[0]->notice ?> </textarea>
                                                </div>
												<div class="form-group col-xl-12">
                                                    <label>Share</label>
													<textarea name="share" id="editor2" cols="30" rows="10"> <?= $page[0]->share ?> </textarea>
                                                </div>

                                                <!-- <div class="form-group col-xl-6">
                                                    <label>Project Status</label>
                                                    <select name="pro_status" class="custom-select">
                                                        <option selected>Select Option</option>
                                                        <option value="Delivered">Delivered</option>
                                                        <option value="Pending">Pending</option>
                                                        <option value="Cancel">Cancel</option>
                                                    </select>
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
					url: "<?= base_url() ?>Admin/pageajax", 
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

		<script id="rendered-js" >
			CKEDITOR.replace('editor1', {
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

		<script id="rendered-js" >
			CKEDITOR.replace('editor2', {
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
