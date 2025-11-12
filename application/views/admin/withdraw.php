<?php  $this->load->view('admin/include/head'); ?>
                    
                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="#">Withdraw</a></li>
                                            <li class="breadcrumb-item active">Withdraw </li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title"> List</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title --> 


                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <div class="tab-pane show active" id="basic-datatable-preview">
                                                <table id="datatable" class="table table-striped dt-responsive nowrap w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>Sr. No.</th>
                                                            <th>NAME</th>
                                                            <th>Mobile</th>
                                                            <th>Amount</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                   <?php
                                                    $i = 1;
                                                    foreach($withdraw as $us){
													 $two = $this->Main->getBycolumntable('user','id', $us->user_id);
                                                   ?>
                                                        <tr>
                                                            <td> <?= $i ?> </td>
                                                            <td>  <?= $two[0]->name ?> </td>
                                                            <td>  <?= $two[0]->mobile ?> </td>
                                                            <td> <?= $us->amount; ?> </td>
                                                            <td> <?php 
																if($us->status == 1){
																	echo "<a class='btn btn-success' href='' >Payment Sended</a>";
																}else{
																	echo "<a class='btn btn-primary' href='".site_url('admin/paymentconf/'.$us->id)."' >Payment Req. Conform</a>";
																}
															 ?> </td>
                                                            <td>
                                                                <!-- <a href="<?php echo site_url('admin/edit/'.$us->id); ?>" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a> -->
                                                                <a href="<?php echo site_url('admin/paymentdecline/'.$us->id); ?>" title="Payment Reject" class="action-icon"> <i class="mdi mdi-close font-18"></i></a>
                                                            </td>
                                                         </tr>
                                                    <?php
                                                      $i++;  }
                                                    ?>
                                                    </tbody>
                                                </table>                                           
                                            </div> <!-- end preview-->
                                        
                                            
                                        </div> <!-- end tab-content-->

                                    </div> <!-- end card body-->
                                </div> <!-- end card -->
                            </div><!-- end col-->
                        </div> <!-- end row-->

                    
                    </div> <!-- container -->


    <?php  $this->load->view('admin/include/foot'); ?>
