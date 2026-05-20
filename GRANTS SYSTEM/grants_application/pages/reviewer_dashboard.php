<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Assigned Proposals'; ?></title>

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
									
									if (Input::exists() && Input::get('activateButton') == "activateButton"){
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

                                            $report_target_dir = "Review_Reports/";
                                            $target_report_file = $report_target_dir . basename($report_destination);
                                            $report_file_upload = move_uploaded_file($review_report_tmp_name, $target_report_file);
                                            }else{
                                            $report_destination = "";
                                            }
										
										$insert_review = DB::getInstance()->insert('review_reports', array(
                                            'proposal_id' => $proposal_id,
											'attachment' => $report_destination,
                                            'recommendation' => $recommendation,
											'reviewed_on'=> $date
										));
										
										$proposal_status = "Reviewed";
										if($insert_review){
										$query = DB::getInstance()->query("update  proposal set proposal_status='$proposal_status' WHERE  proposal_id='$proposal_id'");
                                        }
										
                                         
										if ($query) {
                                           $message = "Success";

                                             header("Location:index.php?page=" . $crypt->encode("reviewer_dashboard") . "& message=$message ");
                                            } else {
                                            $error = "Error";
                                             header("Location:index.php?page=" . $crypt->encode("reviewer_dashboard") . "& error=$error ");
                                          }
                                        }
									
									
									
									
                                    $loged_in_user = $_SESSION['system_staff_id'];
									
									$querydata = "SELECT p.*, r.reviewer_id, r.proposal_id FROM proposal p, review_assignment r WHERE p.proposal_id = r.proposal_id AND r.reviewer_id = '$loged_in_user' AND r.status = 1 ORDER BY p.proposal_id DESC ";
                                    if (DB::getInstance()->checkRows($querydata)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <th>Serial No</th>
													<th>Proposal Title</th>
													<td>Type</td>
													<th>Attachments</th>
													<th>Date Asigned</th>
													<th>Review Status</th>
													<th>Action</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $data_list = DB::getInstance()->query($querydata);
                                                $no = 0;
                                                foreach ($data_list->results() as $list) {
                                                    $no++;
											   $researcher = DB::getInstance()->displayTableColumnValue($querydata, 'System_user_id');
										
										       $query_researcher = "select * from staff WHERE System_user_id = '$researcher'";
										       $fname = DB::getInstance()->displayTableColumnValue($query_researcher, 'Fname');
											   $lname = DB::getInstance()->displayTableColumnValue($query_researcher, 'Lname');
                                                     ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
														<td><?php echo $list->serial_id; ?></td>
                                                        <td><?php echo $list->proposal_title; ?></td>
                                                        <td><?php echo $list->Type; ?></td>
														<td>
														
														<button id="toggleTable" style="margin-bottom: 8px; padding: 6px 12px; 
																background-color: #28a745; /* green background */
																color: white; /* white text */
																border: none; 
																border-radius: 2px; 
																cursor: pointer;">
															Show / Hide Attachments
														</button>

														<table class="attachments-table" style="width: 100%; border-collapse: collapse; text-align: left;">
															<thead>
																<tr>
																	<th style="border: 1px solid #ccc; padding: 8px;">Item</th>
																	<th style="border: 1px solid #ccc; padding: 8px;">Attachment</th>
																</tr>
															</thead>

															<tbody id="attachmentBody">
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Gantt Chart</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->work_plan_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Ghantt_chats/<?php echo $list->work_plan_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Budget</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->budget_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Budgets/<?php echo $list->budget_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Lead Applicant’s National ID</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->NIN != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Nationa_ID/<?php echo $list->NIN; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Letter of confirmation</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->confirmation_letter_apload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Confirmation_Letter/<?php echo $list->confirmation_letter_apload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">CVs of key team members</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->cvs_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='CVS/<?php echo $list->cvs_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?>
																	</td>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Consent forms</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->consent_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='CONSENT_FORMS/<?php echo $list->consent_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Research instruments / tools</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->instrument_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='RESEARCH_INSTRUMENTS/<?php echo $list->instrument_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Evidence of faculty support</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->faculty_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='FACULTY_LETTER/<?php echo $list->faculty_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">Research Proposal</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($list->proposal_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='PROPOSALS/<?php echo $list->proposal_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
																</tr>
															</tbody>
														</table>
														
														</td>
														
														<td><?php echo $list->Date_asigned; ?></td>
														
														<td> <?php if($list->proposal_status == 'Scheduled for review'){
															echo "<font color = 'red'>Pending</font>";
														}else{
															echo "<font color = 'green'>Reviewed</font>";
														}?>
														</td>
														<td><?php if($list->proposal_status == 'Scheduled for review'){?>
														<a data-toggle="modal" href="#review-modal-form<?php echo $list->proposal_id ?>" style='margin:4px; color:blue;'>
                                                                     <i class="fa fa-adn"></i>Submit Review</a>
														<?php }?></td>
														
														</tr>
																  
														 <div class="modal fade bs-modal-sm" id="review-modal-form<?php echo $list->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Review submission</h4>
                                                                    </div>
                                                                    <form role="form" action="" method="POST" enctype="multipart/form-data">
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label class="control-label">What is your final recommendation on this proposal?</label><br/>
																				<select name="recommendation" id="recommendation" required class="form-control">
																				<option value="">Choose</option>
																				<option value="Proposal be funded in the present form">Proposal be funded in the present form</option>
																				<option value="Proposal be revised without need for reassessment">Proposal be revised without need for reassessment</option>
																				<option value="Proposal should be revised and reassessed before funding">Proposal should be revised and reassessed before funding</option>
																				<option value="Proposal be rejected">Proposal be rejected</option>
																				
																				</select>
																			<input type="hidden" name="proposal_id" value="<?php echo $list->proposal_id; ?>">
																			<input type="hidden" name="proposal_code" value="<?php echo $list->serial_id; ?>">
                                                                            <div class="form-group">
																			 <label class="control-label">Attach the review report(either pdf or Word format accepted)<span style="color: red;">*</span></label><br/>
																			   <input type='file' class="form-control" id="review_report" name="review_report" accept=".pdf, .doc, .docx" onchange="readURL(this);" required/>
                                                                    
																				
																			</div>
																			</div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                            <button type="submit" name="activateButton" value="activateButton" class="btn btn-success">Submit</button>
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
											
											<script>
												const toggleBtn = document.getElementById('toggleTable');
												const tbody = document.getElementById('attachmentBody');

												// Initially collapse table to show only first 3 rows
												const initialVisibleRows = 2;

												function updateVisibility() {
													const rows = tbody.querySelectorAll('tr');
													rows.forEach((row, index) => {
														row.style.display = index < initialVisibleRows ? '' : 'none';
													});
												}

												let collapsed = true;
												updateVisibility();

												toggleBtn.addEventListener('click', () => {
													const rows = tbody.querySelectorAll('tr');
													if (collapsed) {
														// Show all
														rows.forEach(row => row.style.display = '');
														toggleBtn.textContent = "Collapse Attachments";
													} else {
														updateVisibility();
														toggleBtn.textContent = "Show All Attachments";
													}
													collapsed = !collapsed;
												});
											</script>
    </body>
</html>
