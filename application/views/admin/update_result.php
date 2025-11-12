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
									<form action="" method="post" >
                                         <div class="row">
												<div class="col-xl-12">
														<h4 class="mt-0 header-title">Update Result</h4>
														<p></p>
												</div>     


                                                <div class="form-group col-xl-6">
                                                    <label> Open</label>
                                                    <input type="text" value="<?= $result[0]->open ?>" class="form-control" name="open" placeholder="Enter Open Number">
                                                    <input type="hidden" value="<?= $result[0]->id ?>" class="form-control" name="id" >
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label> Open Single</label>
                                                    <input type="text" value="<?= $result[0]->open_single ?>" class="form-control" name="open_single" placeholder="Enter Mobile">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label> Close Single</label>
                                                    <input type="text" value="<?= $result[0]->close_single ?>" class="form-control" name="close_single" placeholder="Enter Renewal Amount">
                                                </div>

												<div class="form-group col-xl-6">
                                                    <label> Close</label>
                                                    <input type="text" value="<?= $result[0]->close ?>" class="form-control" name="close" placeholder="Enter Renewal Amount">
                                                </div>

                                                
                                               
                                                <div class="form-group col-xl-12">
                                                    <div>
                                                        <button name="add" type="submit" class="btn btn-pink waves-effect waves-light m-r-5">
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
					url: "<?= base_url() ?>Admin/insertaddrenewals", 
					data: new FormData(this),
					contentType: false,  
                    cache: false,  
                    processData:false, 
                    async:false, 
					success: function(data){
						alert(data); 
						$("#from")[0].reset(); 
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
