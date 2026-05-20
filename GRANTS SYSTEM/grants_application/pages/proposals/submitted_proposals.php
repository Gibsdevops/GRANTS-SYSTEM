<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Submited Proposals'; ?></title>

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
                    <div class="col-sm-4">
                        <h2><strong>Proposals</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Submited Proposals
                                </div>
                                <div class="panel-body">
                                    <?php
                                    
									if (Input::exists() && Input::get('activateButton') == "activateButton"){
                                        $System_user_id = Input::get('System_user_id');
										$proposal_id = Input::get('proposal_id');
										$proposal_status = "Scheduled for review";
										$date =  date("d/m/Y");
										$status = 1;
										           
                                        $query = DB::getInstance()->query("update  proposal set proposal_status='$proposal_status', Date_asigned = '$date' where  proposal_id='$proposal_id'");
										
										$query_2 = DB::getInstance()->insert('review_assignment', array(
                                                                'proposal_id' => $proposal_id,
                                                                'reviewer_id' => $System_user_id,
																'status' =>$status
																));
                                       
									   if ($query && $query_2) {
                                           $message = "Success";

                                             header("Location:index.php?page=" . $crypt->encode("submitted_proposals") . "& message=$message ");
                                            } else {
                                            $error = "Error";
                                             header("Location:index.php?page=" . $crypt->encode("submitted_proposals") . "& error=$error ");
                                          }
                                        }
								
                                    $querydata = "SELECT * FROM proposal WHERE proposal_status = 'With DRP Administrator' AND status = 1";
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
													<th>Contact</th>
													<th>Attachments</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $data_list = DB::getInstance()->query($querydata);
                                                $no = 0;
                                                foreach ($data_list->results() as $list) {
                                                    $no++;
                                                     ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
														<td><?php echo $list->serial_id; ?></td>
                                                        <td><?php echo $list->proposal_title; ?></td>
                                                        <td><?php echo $list->Type; ?></td>
														<td><?php echo $list->fname .' '.$list->lname; ?></td>
														<td><?php echo $list->phone_number; ?></td>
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
														<td>
														<div class="actions">
                                                                <div class="btn-group">
																
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
                                                                                      
                                                                   <li>
																	<a data-toggle="modal" href="#edit-modal-form<?php echo $list->proposal_id ?>">
                                                                       <i class="fa fa-adn"></i>View Details</a> 
																	</li>
																					  
                                                                    <li>
                                                                     <a data-toggle="modal" href="#activate-modal-form<?php echo $list->proposal_id ?>" style='margin:4px; color:blue;'>
                                                                     <i class="fa fa-adn"></i>Assigne to reviewer</a>
                                                                    </li> 
																	</ul>
																    </div>
                    												</div>
                                                                  </td>
																  </tr>
																  
																  
													      <div class="modal fade bs-modal-md" id="edit-modal-form<?php echo $list->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading"> 
                                                                                <?php echo $list->proposal_title; ?>
                                                                            </h4>
                                                                        </div>
                                                                        <input type="hidden" id="estaff_id" value="<?php echo $list->proposal_id; ?>" name="estaff_id">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Project summary:</label><br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->proposal_summary; ?>
																						</textarea>
                                                                                     </div>
                                                                                </div>
																				
																				
                                                                                <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Statement of the problem:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->problem_statement; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				 <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Proposed solution:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->proposed_solution; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Relevance:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->relevance; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Innovativeness:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->innovativeness; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				
																				 <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Main Objectives:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->research_objectives; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Specific Objectives:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->specific_objectives; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Description of the Methods:</label>
                                                                                        <br>
																						<textarea readonly name="proposal_background" rows="5" cols="120" ><?php echo $list->methodology; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
														
																  
														 <div class="modal fade bs-modal-sm" id="activate-modal-form<?php echo $list->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Assign to reviewer</h4>
                                                                    </div>
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label class="control-label">Reviewers</label><br/>
																				<select name="System_user_id" id="System_user_id" required class="form-control">
																				<option value="">Choose</option>
																				<?php
																				    $role = "Reviewer";
																					$facultiesList = DB::getInstance()->querySample("SELECT s.*,a.* FROM staff s, account a WHERE s.status=1  AND a.user_role ='$role' AND a.System_user_id = s.System_user_id");
                                   
																					foreach ($facultiesList AS $item) {
																						echo '<option value="' . $item->System_user_id . '">' . $item->Fname .' '.$item->Lname. '</option>';
																					}
																				?>
																				</select>
																			<input type="hidden" name="proposal_id" value="<?php echo $list->proposal_id; ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                            <button type="submit" name="activateButton" value="activateButton" class="btn btn-success">Asign</button>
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
