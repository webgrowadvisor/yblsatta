<?php
	$this->load->view('include/head');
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
							<form action="" method="post" >
                                         <div class="row">
                                             <div class="col-xl-12">
                                   					<h4 class="mt-0 header-title">Add New Projects</h4>
                                            		<p></p>
                               				 </div>     
          
                                                <div class="form-group col-xl-6">
                                                    <label>Client Name</label>
													<select name="client_id" class="custom-select">
                                                        <option selected>Select Option</option>
														<?php $client = $this->Crud->fatchbytable('clients'); 
															foreach($client as $data){
														?>
                                                        <option <?php if($project[0]->client_id == $data->id){ echo "selected"; } ?> value="<?=$data->id?>"><?=$data->clint_name?> : <?=$data->mobile?></option>
														<?php } ?>
                                                    </select>
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Project Name</label>
                                                    <input type="text" value="<?= $project[0]->project_name ?>" class="form-control" name="project_name" placeholder="Enter Project Name">
                                                    <input type="hidden" value="<?= $project[0]->id ?>" class="form-control" name="id" >
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Project Cost</label>
                                                    <input type="text" value="<?= $project[0]->proj_cost ?>" class="form-control" name="proj_cost" placeholder="Enter Project Cost">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Advance Amt.</label>
                                                    <input type="text" value="<?= $project[0]->proj_advance_amt ?>" class="form-control" name="proj_advance_amt" placeholder="Enter Pro. Advance Amt.">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Pending Amt.</label>
                                                    <input type="text" value="<?= $project[0]->proj_pending_amt ?>" class="form-control" name="proj_pending_amt" placeholder="Enter Pro. Pending Amt.">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Pro. Est. Delivery Date</label>
                                                    <input type="date" value="<?= $project[0]->pro_estimated_delivery_data ?>" class="form-control" name="pro_estimated_delivery_data" placeholder="Enter Pro. Est. Delivery Date">
                                                </div>

                                                <div class="form-group col-xl-12">
                                                    <label>Project Feature</label>
													<textarea name="pro_feature" id="editor" cols="30" rows="10"><?= $project[0]->pro_feature ?> </textarea>
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Project Status</label>
                                                    <select name="pro_status" class="custom-select">
                                                        <option >Select Option</option>
                                                        <option <?php if($project[0]->pro_status == "Delivered"){ echo "selected"; } ?> value="Delivered">Delivered</option>
                                                        <option <?php if($project[0]->pro_status == "Pending"){ echo "selected"; } ?> value="Pending">Pending</option>
                                                        <option <?php if($project[0]->pro_status == "Cancel"){ echo "selected"; } ?> value="Cancel">Cancel</option>
                                                    </select>
                                                </div>

                                                
                                               
                                                <div class="form-group col-xl-12">
                                                    <div>
                                                        <button name="add" type="submit" class="btn btn-pink waves-effect waves-light m-r-5">
                                                            Submit
                                                        </button>
                                                       <!--  <button type="reset" class="btn btn-secondary waves-effect">
                                                            Cancel
                                                        </button> -->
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

 

        <?php  $this->load->view('include/foot'); ?>
			
		<script>
		$(document).ready(function(){   

			$("#from").on("submit", function(e)
			{
				// alert('Hello');
				e.preventDefault();
				$.ajax({ 
					type: "POST",
					url: "<?= base_url() ?>Admin/insertnewproject", 
					data: new FormData(this),
					contentType: false,  
                    cache: false,  
                    processData:false, 
                    async:false, 
					success: function(data){
						alert(data); 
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
  //# sourceURL=pen.js
	  </script>

    </body>

<!-- Mirrored from admiria-v.php.themesbrand.com/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Feb 2023 10:10:20 GMT -->
</html>
