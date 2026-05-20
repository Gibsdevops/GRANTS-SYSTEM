<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Proposals'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
        <link href="css/animate.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">

        <link href="css/plugins/iCheck/custom.css" rel="stylesheet">

        <link href="css/plugins/chosen/chosen.css" rel="stylesheet">

        <link href="css/plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet">

        <link href="css/plugins/jasny/jasny-bootstrap.min.css" rel="stylesheet">
        <!-- Data Tables -->
        <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.responsive.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.tableTools.min.css" rel="stylesheet">

    </head>

    <body>

        <div id="wrapper">

            <!--Menu links-->
            <?php include 'includes/adminlink.php'; ?>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <!--Header link-->
                    <?php include 'includes/adminheader.php'; ?>
                </div>
                <div class="row wrapper border-bottom white-bg page-heading">
                    <div class="col-sm-8">
                        <h2><strong>Reviewed Proposals</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Reviewed Proposals
                                </div>
                                <div class="panel-body">
                                    <?php
									if (Input::exists() && Input::get('responseButton') == "responseButton"){
                                        $proposal_id = Input::get('proposal_id');
										$recommendation = Input::get('recommendation');
										$review_report_upload = ($_FILES['review_report']['name']);
										$review_report_tmp_name = $_FILES["review_report"]["tmp_name"];
										$report_code = Input::get('proposal_code');
										$year = date("Y");
										$date =  date("d/m/Y");
										
										if ($review_report_upload != "") {
                                            $report_name_array = explode(".", $review_report_upload);
                                            $report_destination = strtoupper($year). '_' . str_replace("/", "", $report_code) . '.' . end($report_name_array);

                                            $report_target_dir = "Response_Reports/";
                                            $target_report_file = $report_target_dir . basename($report_destination);
                                            $report_file_upload = move_uploaded_file($review_report_tmp_name, $target_report_file);
                                            }else{
                                            $report_destination = "";
                                            }
											$query = DB::getInstance()->query("update  review_reports set response_report='$report_destination', response_comment = '$recommendation'  WHERE  proposal_id='$proposal_id'");
                                       
										if ($query) {
                                           $message = "Success";

                                             header("Location:index.php?page=" . $crypt->encode("conditioned_proposals") . "& message=$message ");
                                            } else {
                                            $error = "Error";
                                             header("Location:index.php?page=" . $crypt->encode("conditioned_proposals") . "& error=$error ");
                                          }
                                        }
									
									
                                    $recommendation = "Proposal should be revised and reassessed before funding";
									$querydata = "SELECT p.*, r.*, s.Fname,s.Lname FROM proposal p, staff s, review_reports r WHERE p.proposal_status = 'Reviewed' AND r.recommendation = '$recommendation' AND p.System_user_id = s.System_user_id AND p.proposal_id = r.proposal_id";
                                    if (DB::getInstance()->checkRows($querydata)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <th>Serial No</th>
													<th>Proposal Title</th>
													<td>Type</td>
													<th>PI</th>
													<th>Reviewer</th>
													<th>Reviewed On</th>
													<th>Reccomendation</th>
                                                    <th>Review Report</th>
													<th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $data_list = DB::getInstance()->query($querydata);
                                                $no = 0;
                                                foreach ($data_list->results() as $list) {
                                                    $no++;
											   $reviewer = DB::getInstance()->displayTableColumnValue($querydata, 'reviewer_id');
										
										       $query_reviewer = "select * from staff WHERE System_user_id = '$reviewer'";
										       $fname = DB::getInstance()->displayTableColumnValue($query_reviewer, 'Fname');
											   $lname = DB::getInstance()->displayTableColumnValue($query_reviewer, 'Lname');
                                                     ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
														<td><?php echo $list->serial_id; ?></td>
                                                        <td><?php echo $list->proposal_title; ?></td>
                                                        <td><?php echo $list->Type; ?></td>
														<td><?php echo $list->fname .' '.$list->lname; ?></td>
														<td><?php echo $fname .' '.$lname; ?></td>
														<td><?php echo $list->reviewed_on; ?></td>
														<td><?php echo $list->recommendation;  ?></td>
														 <td>
														 <a style='margin:4px; color:blue;' class='fa fa-success' href='Review_Reports/<?php echo $list->attachment;?>' target="_blank"><i class='fa fa-download'></i>Review comments</a> <br>
														 <?php 
														 $proposal_id = $list->proposal_id;
														 $selet_data = "SELECT response_report FROM review_reports WHERE proposal_id = '$proposal_id'AND response_report IS NOT NULL";
														 $data_list = DB::getInstance()->query($selet_data);
														 if($data_list->count()){
															 foreach ($data_list->results() as $data) {
															 ?>
														   
														<a style='margin:4px; color:green;' class='fa fa-success' href='Response_Reports/<?php echo $data->response_report;?>' target="_blank"><i class='fa fa-download'></i>Report</a> <br>
														 <?php } }?>
														 </td>
														 <td>
														 <div class="actions">
                                                             <div class="btn-group">
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
                                                                     
																	 <?php
																	 $proposal_id = $list->proposal_id;
																	 $selet_data = "SELECT response_report FROM review_reports WHERE proposal_id = '$proposal_id'AND response_report IS NOT NULL";
																	 $data_list = DB::getInstance()->query($selet_data);
																	 
																	 if(!$data_list->count()){?>
																	 <li>
                                                                     <a data-toggle="modal" href="#review-modal-form<?php echo $list->proposal_id ?>" style='margin:4px; color:blue;'>
                                                                     <i class="fa fa-adn"></i>Reply to Researcher</a>
                                                                    </li> 
																	<?php } ?>
																	
																	</ul>
																    </div>
                    												</div>
														 </td>
														
														</tr>
														
														<div class="modal fade bs-modal-sm" id="review-modal-form<?php echo $list->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Send Feedback to PI</h4>
                                                                    </div>
                                                                    <form role="form" action="" method="POST" enctype="multipart/form-data">
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
																			<label class="control-label">What is your final recommendation on this proposal?</label><br/>
																				<select name="recommendation" id="recommendation" required class="form-control">
																				<option value="">Choose</option>
																				<option value="Proposal be funded in the present form">Proposal submitted to next assessment phase </option>
																				<option value="Proposal needs revision">Revise the proposal as per reviewer comments</option>
																				<option value="Proposal be rejected">Proposal be rejected</option>
																				
																				</select>
                                                                               
																			<input type="hidden" name="proposal_id" value="<?php echo $list->proposal_id; ?>">
																			<input type="hidden" name="proposal_code" value="<?php echo $list->serial_id; ?>">
                                                                            
																			<div class="form-group">
																			 <label class="control-label">Attach the review report(Only pdf accept)<span style="color: red;">*</span></label><br/>
																			   <input type='file' class="form-control" id="review_report" name="review_report" accept=".pdf" onchange="readURL(this);" required/>
                                                                    
																				
																			</div>
																			</div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                            <button type="submit" name="responseButton" value="responseButton" class="btn btn-success">Send</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                            <!-- /.modal-dialog -->
                                                        </div>
                                        <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        echo'<h4 style="color:red">No Data</h4>';
                                    }
                                    ?>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Footer-->
<?php include_once 'includes/footer.php'; ?>
            </div>
        </div>

        <!-- Mainly scripts -->
        <script src="js/jquery-2.1.1.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
        <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
        <script src="js/inspinia.js"></script>
        <script src="js/plugins/pace/pace.min.js"></script>

        <!-- Chosen -->
        <script src="js/plugins/chosen/chosen.jquery.js"></script>

        <!-- Input Mask-->
        <script src="js/plugins/jasny/jasny-bootstrap.min.js"></script>

        <!-- Switchery -->
        <script src="js/plugins/switchery/switchery.js"></script>

        <!-- iCheck -->
        <script src="js/plugins/iCheck/icheck.min.js"></script>

        <!-- MENU -->
        <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
        <!-- Data Tables -->
        <script src="js/plugins/dataTables/jquery.dataTables.js"></script>
        <script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
        <script src="js/plugins/dataTables/dataTables.responsive.js"></script>
        <script src="js/plugins/dataTables/dataTables.tableTools.min.js"></script>


        <script>
                                                    $(document).ready(function () {
                                                        /* Init DataTables */
                                                        var oTable = $('#editable').dataTable();
                                                    });
                                                    function callSponsor(value) {
                                                        var user_type = value.value;
                                                        if (user_type) {
                                                            $.ajax({
                                                                type: 'POST',
                                                                url: 'index.php?page=<?php echo $crypt->encode("ajax_data") ?>',
                                                                data: 'user_type=' + user_type,
                                                                success: function (html) {
                                                                    $('#sponsor_id').html(html);
                                                                }
                                                            });
                                                        } else {
                                                            $('#sponsor_id').html('');
                                                        }
                                                    }
        </script>
    </body>
</html>
