<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $title . 'My Proposals'; ?></title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="font-awesome/css/font-awesome.css" rel="stylesheet">
<!-- Data Tables -->
<link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
<link href="css/plugins/dataTables/dataTables.responsive.css" rel="stylesheet">
<link href="css/plugins/dataTables/dataTables.tableTools.min.css" rel="stylesheet">

<link href="css/animate.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">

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
				<h2><strong>My Proposals</strong></h2>
			</div>
		</div>

		<div class="wrapper wrapper-content">
			<div class="row">
				<?php
				if (isset($_GET['error']) && $_GET['error'] != "") {
					$error = $_GET['error'];
					echo '<div class="alert alert-danger col-md-6"><strong>Error: </strong>' . $error . '</div>';
				}

				if (isset($_GET['message']) && $_GET['message'] != "") {
					$message = $_GET['message'];
					if (message != '') {
						echo '<div class="alert alert-success col-md-6"><strong>Success: </strong>' . $message . '</div>';
					}
				}
				?>
				<div class="col-md-12">

					<!--<div class="panel panel-info">-->
						 <div class="panel panel-primary">
						<div class="panel-heading">
							Proposals
						</div>
						
						<div class="panel-body">
							<?php
									
								if (Input::exists() && Input::get('activateButton') == "activateButton"){
								
								$proposal_id = Input::get('proposal_id');
								$proposal_status = "Withdrawn";
										   
								$query = DB::getInstance()->query("update  proposal set proposal_status='$proposal_status', status = 0 where  proposal_id='$proposal_id'");
								 
								if ($query) {
								   $message = "Success";

									 header("Location:index.php?page=" . $crypt->encode("staff_dashboard") . "& message=$message ");
									} else {
									$error = "Error";
									 header("Location:index.php?page=" . $crypt->encode("staff_dashboard") . "& error=$error ");
								  }
								}
								
								if(Input::exists() && Input::get('submitButton') == "submitButton"){
														$proposal_id = Input::get('proposal_id');
														$fname = Input::get('fname');
														$lname = Input::get('lname');
														$qualification = Input::get('qualification');
														$gender = Input::get('gender');
														$designation = Input::get('designation');
														$faculty_id = Input::get('faculty_id');
														$department = Input::get('department');
														$research_spec = Input::get('research_spec');
														$email_address = Input::get('email_address');
														$phone_number = Input::get('phone_number');
														
														$submit_data = DB::getInstance()->insert('project_team', array(
														'proposal_id' => $proposal_id,
														'fname' =>strtoupper($fname),
														'lname' => strtoupper($lname),
														'qualification' =>$qualification,
														'designation' =>$designation,
														'faculty_id' =>$faculty_id,
														'department' =>$department,
														'research_spec' =>$research_spec,
														'gender' =>$gender,
														'phone_number' =>$phone_number,
														'email_address' =>$email_address
														));
															if ($submit_data) {
															   $message = "Success";
																header("Location:index.php?page=" . $crypt->encode("staff_dashboard") . "& message=$message ");
																} else {
																$error = "Error";
																 header("Location:index.php?page=" . $crypt->encode("staff_dashboard") . "& error=$error ");
															  }		
																					
														 }
									
									$message = "";
                                    $error = "";
									if(Input::exists() && Input::get('submitGant') == "submitGant"){
										$ghantt_upload = ($_FILES['ghantt_upload']['name']);
										$ghantt_tmp_name = $_FILES["ghantt_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$version = Input::get('version');
										$Ghatt_chat = "Ghantt Chat";
										
										if($ghantt_upload != ""){
                                             $ghantt_name_array = explode(".", $ghantt_upload);
                                             $ghantt_destination = strtoupper($Ghatt_chat). '_' . str_replace("/", "", $serial_id) . '.' . end($ghantt_name_array);

                                             $ghantt_target_dir = "Ghantt_chats/";
                                             $target_ghantt_file = $ghantt_target_dir . basename($ghantt_destination);
                                             $ghantt_file_upload = move_uploaded_file($ghantt_tmp_name, $target_ghantt_file);
											 
											 $query = DB::getInstance()->query("update  proposal set work_plan_attachment='$ghantt_destination' where  proposal_id='$proposal_id'");
										
												
											 if($query){
												 
											  $message = " successfully saved to draft";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $ghantt_destination = "";
                                              }
											//  header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										
										
										if(Input::exists() && Input::get('submitBudget') == "submitBudget"){
										$budget_upload = ($_FILES['budget_upload']['name']);
										$budget_tmp_name = $_FILES["budget_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$version = Input::get('version');
										$budget_chat = "Budget";
										
										if($budget_upload != ""){
                                             $budget_name_array = explode(".", $budget_upload);
                                             $budget_destination = strtoupper($budget_chat). '_' . str_replace("/", "", $serial_id) . '.' . end($budget_name_array);

                                             $budget_target_dir = "Budgets/";
                                             $target_budget_file = $budget_target_dir . basename($budget_destination);
                                             $budget_file_upload = move_uploaded_file($budget_tmp_name, $target_budget_file);
											 
											 $query = DB::getInstance()->query("update  proposal set budget_attachment='$budget_destination' where  proposal_id='$proposal_id'");
										
												
											 if($query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $budget_destination = "";
                                              }
											//  header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										if(Input::exists() && Input::get('submitNIN') == "submitNIN"){
										$national_id_upload = ($_FILES['national_id_upload']['name']);
										$nin_tmp_name = $_FILES["national_id_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$nin = "NIN";
										
										if($national_id_upload != ""){
                                             $nin_name_array = explode(".", $national_id_upload);
                                             $nin_destination = strtoupper($nin). '_' . str_replace("/", "", $serial_id) . '.' . end($nin_name_array);

                                             $nin_target_dir = "Nationa_ID/";
                                             $target_nin_file = $nin_target_dir . basename($nin_destination);
                                             $nin_file_upload = move_uploaded_file($nin_tmp_name, $target_nin_file);
											 
											 $query = DB::getInstance()->query("update  proposal set NIN ='$nin_destination' where  proposal_id='$proposal_id'");
										
												
											 if($nin_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $nin_destination = "";
                                              }
											 // header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										
										if(Input::exists() && Input::get('submitLetter') == "submitLetter"){
										$confirmation_letter_apload = ($_FILES['confirmation_letter_apload']['name']);
										$letter_tmp_name = $_FILES["confirmation_letter_apload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "CONFIRM LETTER";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "Confirmation_Letter/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set confirmation_letter_apload ='$letter_destination' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  //header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										if(Input::exists() && Input::get('submitCV') == "submitCV"){
										$confirmation_letter_apload = ($_FILES['cv_apload']['name']);
										$letter_tmp_name = $_FILES["cv_apload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "CVS";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "CVS/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set cvs_upload ='$letter_destination' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  //header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										
										if(Input::exists() && Input::get('submitConsent') == "submitConsent"){
										$confirmation_letter_apload = ($_FILES['consent_upload']['name']);
										$letter_tmp_name = $_FILES["consent_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "CONSENT FORMS";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "CONSENT_FORMS/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set consent_upload ='$letter_destination' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  //header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										if(Input::exists() && Input::get('submitInstrument') == "submitInstrument"){
										$confirmation_letter_apload = ($_FILES['instrument_upload']['name']);
										$letter_tmp_name = $_FILES["instrument_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "RESEARCH INSTRUMENTS";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "RESEARCH_INSTRUMENTS/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set instrument_upload ='$letter_destination' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  //header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										
										if(Input::exists() && Input::get('submitFaculty') == "submitFaculty"){
										$confirmation_letter_apload = ($_FILES['faculty_upload']['name']);
										$letter_tmp_name = $_FILES["faculty_upload"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "FACULTY LETTER";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "FACULTY_LETTER/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set faculty_upload ='$letter_destination' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  //header("location:index.php?page=" . $crypt->encode("staff_dashboard"));
										}
										
										
										if(Input::exists() && Input::get('submitProposal') == "submitProposal"){
										$confirmation_letter_apload = ($_FILES['proposal_attachment']['name']);
										$letter_tmp_name = $_FILES["proposal_attachment"]["tmp_name"];
										$proposal_id = Input::get('proposal_id');
										$serial_id = Input::get('serial_id');
										$letter = "PROPOSAL";
										$status_submited = "With DRP Administrator";
										
										if($confirmation_letter_apload != ""){
                                             $letter_name_array = explode(".", $confirmation_letter_apload);
                                             $letter_destination = strtoupper($letter). '_' . str_replace("/", "", $serial_id) . '.' . end($letter_name_array);

                                             $letter_target_dir = "PROPOSALS/";
                                             $target_letter_file = $letter_target_dir . basename($letter_destination);
                                             $letter_file_upload = move_uploaded_file($letter_tmp_name, $target_letter_file);
											 
											 $query = DB::getInstance()->query("update  proposal set proposal_attachment ='$letter_destination', proposal_status = '$status_submited' where  proposal_id='$proposal_id'");
										
												
											 if($letter_file_upload && $query){
												 
											  $message = " successfully uploaded";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
																		
													
												}else{
												$error = "Error while uploading your file! Please try again";
												header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
												}
                                              }else{
                                               $letter_destination = "";
                                              }
											  
										}
										
										
										
									if(Input::exists() && Input::get('editButton') == "editButton"){
										
										$proposal_id = Input::get('eproposal_id');
										$proposal_summary = Input::get('proposal_summary');
										$problem_statement = Input::get('problem_statement');
										$proposed_solution = Input::get('proposed_solution');
										$relevance = Input::get('relevance');
										$innovativeness = Input::get('innovativeness');
										$research_objectives = Input::get('research_objectives');
										$specific_objectives = Input::get('specific_objectives');
										$methodology = Input::get('methodology');
										$research_outcomes = Input::get('research_outcomes');
										$dissemination_plan = Input::get('dissemination_plan');
										$policy_impact = Input::get('policy_impact');
										$scalability = Input::get('scalability');
										$sustainability = Input::get('sustainability');
										$gender_considerations = Input::get('gender_considerations');
										$ethical_issues = Input::get('ethical_issues');
										$capacity_building = Input::get('capacity_building');
										$conflict_of_interest = Input::get('conflict_of_interest');
										$references_list = Input::get('references_list');
										$budget_total = Input::get('budget_total');
										
										$query = DB::getInstance()->query("update  proposal set proposal_summary ='$proposal_summary', problem_statement = '$problem_statement', proposed_solution = '$proposed_solution', relevance = '$relevance',innovativeness = '$innovativeness', research_objectives = '$research_objectives', specific_objectives = '$specific_objectives',methodology = '$methodology',research_outcomes = '$research_outcomes', dissemination_plan = '$dissemination_plan', policy_impact = '$policy_impact',scalability = '$scalability', sustainability = '$sustainability', gender_considerations = '$gender_considerations', ethical_issues = '$ethical_issues', capacity_building = '$capacity_building', conflict_of_interest = '$conflict_of_interest', references_list = '$references_list', budget_total = '$budget_total' where  proposal_id='$proposal_id'");
										
										//$query = DB::getInstance()->update('proposal', $proposal_id, [
										//	'proposal_summary' => $proposal_summary,
										//	'problem_statement' => $problem_statement,
										//	'proposed_solution' => $proposed_solution,
										//	'relevance' => $relevance,
										//	'innovativeness' => $innovativeness,
										//	'research_objectives' => $research_objectives,
										//	'specific_objectives' => $specific_objectives,
										//	'methodology' => $methodology,
										//	'research_outcomes' => $research_outcomes,
										//	'dissemination_plan' => $dissemination_plan,
										//	'policy_impact' => $policy_impact,
										//	'scalability' => $scalability,
										//	'sustainability' => $sustainability,
										//	'gender_considerations' => $gender_considerations,
										//	'ethical_issues' => $ethical_issues,
										//	'capacity_building' => $capacity_building,
										//	'conflict_of_interest' => $conflict_of_interest,
										//	'references_list' => $references_list,
										//	'budget_total' => $budget_total
										//]);

										if($query ->count() > 0){
												 
											$message = "Yoor proposal is successfully updated";
											header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
											}else{
											$error = "Error while updating your proposal! Please try again";
											header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&error=$error");
													
										}
										
										
									}
									
									$user_id = $_SESSION['system_staff_id'];

									$query_application = "SELECT * FROM proposal WHERE System_user_id = '$user_id'";
									if (DB::getInstance()->checkRows($query_application)) {
									$headingTitle ="APPLICATION LIST";
									
									$array_sent = $crypt->encode(serialize(array($query_application, $headingTitle)));
								
									 ?>
										<div class="actions panel_actions pull-right">
									 <!-- <form target="_blank" action="index.php?page=<?php echo $crypt->encode("users_list") . "&type=" . $crypt->encode("download_users") . "&data_sent=" . $array_sent; ?>" method="POST">
											
											<button class="btn btn-info btn-xs"><i class="fa fa-download"></i> Download</button>
										</form> -->
										  </div>
										<table class="table table-bordered" id="editable">
											<thead>
												<tr>
													<th>#</th>
													<th>Protocol No</th>
													<th>Proposal Title</th>
													<th>Upload Attachments</th>
													<th>Status</th>
													<th>Other Members</th>
													<th>Review Report</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$fetch_application = DB::getInstance()->querySample($query_application);
												$no = 0;

												foreach ($fetch_application as $data) {
													$proposal_id = $data->proposal_id;
													$no++
													?>
													<tr>
														<td class="center"><?php echo $no;?></td>
														<td class="center"><?php echo $data->serial_id;?></td>
														<td class="center"><?php echo $data->proposal_title;?></td>
														<td class="center">
														
														<button id="toggleTable" style="margin-bottom: 8px; padding: 6px 12px; 
																background-color: #28a745; /* green background */
																color: white; /* white text */
																border: none; 
																border-radius: 2px; 
																cursor: pointer;">
															Show / Hide Attachments required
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
																	<td style="border: 1px solid #ccc; padding: 8px;">a) Gantt Chart</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->work_plan_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Ghantt_chats/<?php echo $data->work_plan_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addchat-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	
																	<div class="modal fade bs-modal-sm" id="addchat-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Ghantt Chart</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																						<label>Version:<span style="color: red;">*</span></label>
																						<Select id="version" name="version" class="form-control" required >
																							<option value ="1">1</option>
																							<option value ="2">2</option>
																							<option value ="3">3</option>
																							<option value ="4">4</option>
																							<option value ="5">5</option>
																							<option value ="6">6</option>
																						</Select>
																						</div>
																						
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="ghantt_upload" name="ghantt_upload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitGant" value="submitGant" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
														<!-- /.modal-content -->
																	</div>
																	
																	
																	
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">b) Budget (using the provided Budget Template)</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->budget_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Budgets/<?php echo $data->budget_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addbudget-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	
																	<div class="modal fade bs-modal-sm" id="addbudget-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Research Budget</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																						<label>Version:<span style="color: red;">*</span></label>
																						<Select id="version" name="version" class="form-control" required >
																							<option value ="1">1</option>
																							<option value ="2">2</option>
																							<option value ="3">3</option>
																							<option value ="4">4</option>
																							<option value ="5">5</option>
																							<option value ="6">6</option>
																						</Select>
																						</div>
																						
																						<div class="form-group">
																							<label>Attach file(Only excel format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="budget_upload" name="budget_upload" accept=".xlsx, .xls" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitBudget" value="submitBudget" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
														<!-- /.modal-content -->
																	</div>
																	
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">c) Copy of Lead Applicant’s National ID</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->NIN != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Nationa_ID/<?php echo $data->NIN; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addNIN-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	
																	<div class="modal fade bs-modal-sm" id="addNIN-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading National ID photocopy</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="national_id_upload" name="national_id_upload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitNIN" value="submitNIN" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
														<!-- /.modal-content -->
																	</div>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">d) Letter of confirmation / contract / latest promotion</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->confirmation_letter_apload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='Confirmation_Letter/<?php echo $data->confirmation_letter_apload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addConfLetter-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addConfLetter-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Letter of confirmation</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="confirmation_letter_apload" name="confirmation_letter_apload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitLetter" value="submitLetter" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">e) Abridged CVs of key team members</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->cvs_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='CVS/<?php echo $data->cvs_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addCVS-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addCVS-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading CVs</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="cv_apload" name="cv_apload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitCV" value="submitCV" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">f) Consent forms for project participants</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->consent_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='CONSENT_FORMS/<?php echo $data->consent_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addConsent-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addConsent-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Consent Forms</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="consent_upload" name="consent_upload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitConsent" value="submitConsent" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">g) Research instruments / tools</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->instrument_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='RESEARCH_INSTRUMENTS/<?php echo $data->instrument_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addInstrument-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addInstrument-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Research Instruments</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="instrument_upload" name="instrument_upload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitInstrument" value="submitInstrument" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">h) Evidence of faculty support (Faculty Research Committee minutes)</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->faculty_upload != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='FACULTY_LETTER/<?php echo $data->faculty_upload; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addFaculty-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addFaculty-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Faculty Letter</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="faculty_upload" name="faculty_upload" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitFaculty" value="submitFaculty" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
																
																<tr>
																	<td style="border: 1px solid #ccc; padding: 8px;">i) Research Proposal(Main document)</td>
																	<td style="border: 1px solid #ccc; padding: 8px;">
																	<?php if($data->proposal_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='PROPOSALS/<?php echo $data->proposal_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?><a data-toggle="modal" href="#addProposal-modal-form<?php echo $data->proposal_id; ?>">
																	<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Upload</font>
																	</a></td>
																	
																	<div class="modal fade bs-modal-sm" id="addProposal-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
																		<div class="modal-dialog modal-sm">
																			<div class="modal-content">
																				<div class="modal-header">
																					<h4 class="modal-title">Uploading Research Proposal</h4>
																				</div>
																				<form role="form" action="" method="POST" enctype="multipart/form-data">
																					<div class="modal-body">
																						<div class="form-group">
																							<label>Attach file(Only pdf format accepted):<span style="color: red;">*</span></label>
																							<input type='file' class="form-control" id="proposal_attachment" name="proposal_attachment" accept=".pdf" onchange="readURL(this);" required/>
																						</div>
																						
																						<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																						<input type="hidden" name="serial_id" value="<?php echo $data->serial_id; ?>">
																						</div>
																						
																						<div class="modal-footer">
																						<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																						<button type="submit" name="submitProposal" value="submitProposal" class="btn btn-success">Submit</button>
																					</div>
																					</div>
																					
																				</form>
																			</div>
																	</div>
																</tr>
															</tbody>
														</table>
														</td>
														
														<td class="center"><?php echo $data->proposal_status;?></td>
														<td class="center"> <?php
														$query_data = "SELECT * FROM project_team WHERE proposal_id = '$proposal_id'";

														if(DB::getInstance()->checkRows($query_data)){
														$fetch_team_member = DB::getInstance()->querySample($query_data);
														$no =0;
														foreach ($fetch_team_member as $data2){
															$no++;
														echo $no.") ". $data2->fname . " ".$data2->lname; ?> <br>
														<?php 
														} 
														
														}?>
														
														</td>
														<td>
														<?php 
														 $proposal_id = $data->proposal_id;
														 $selet_data = "SELECT response_report FROM review_reports WHERE proposal_id = '$proposal_id' AND response_report IS NOT NULL";
														 $data_list = DB::getInstance()->query($selet_data);
														 if($data_list->count()){
															 foreach ($data_list->results() as $data) {
															 ?>
														   
														<a style='margin:4px; color:green;' class='fa fa-success' href='Response_Reports/<?php echo $data->response_report;?>' target="_blank"><i class='fa fa-download'></i>Downloan report</a> <br>
														 <?php } }?>
														</td>
														<td>
														<div class="actions">
                                                             <div class="btn-group">
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
														<li>
														<a data-toggle="modal" href="#addmember-modal-form<?php echo $data->proposal_id; ?>">
														<i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Add member</font>
														</a>
														</li> 
														 
														<?php
															$proposal_id = $data->proposal_id;
															$selet_data_edit = "SELECT status FROM proposal WHERE proposal_id = '$proposal_id'";
															$data_list = DB::getInstance()->query($selet_data_edit);
																	 
															if($data->proposal_status=="With DRP Administrator"){?>
															<li>
                                                             
														    <a data-toggle="modal" href="#eidit-proposal-modal-form<?php echo $data->proposal_id; ?>">
														    <i style =" color:blue;" class="fa fa-pencil-square-o"></i><font color ="blue">Edit Proposal</font>
														   </a>
															</li> <?php }?>
															<?php 
															$proposal_id = $data->proposal_id;
															$selet_data = "SELECT response_report FROM review_reports WHERE proposal_id = '$proposal_id'AND response_report IS NOT NULL";
															$data_list = DB::getInstance()->query($selet_data);
																	 
															if($data->proposal_status=="Proposal should be revised and reassessed before funding"){?>
															<li>
                                                              <a data-toggle="modal" href="#review-modal-form<?php echo $data->proposal_id ?>" style='margin:4px; color:blue;'>
                                                                <i class="fa fa-pencil-square-o"></i>Submit review</a>
                                                            </li> 
															<?php } ?>
														 
														<?php if($data->proposal_status == "With DRP Administrator"){ ?>
														<li>	
														<a data-toggle="modal" href="#update-modal-form<?php echo $data->proposal_id; ?>">

														<i style =" color:red;" class="fa fa-trash-o"></i><font color ="red">Withdraw</font>
														</a>
														</li>
														<?php }?>
														</td>
														</ul>
														</div>
                    									</div>
														</tr>
														
												<div class="modal fade bs-modal-md" id="eidit-proposal-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading"> 
                                                                                <?php echo $data->proposal_title; ?>
                                                                            </h4>
                                                                        </div>
                                                                        <input type="hidden" id="eproposal_id" value="<?php echo $data->proposal_id; ?>" name="eproposal_id">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Project summary:</label><br>
																						<textarea  name="proposal_summary" rows="5" cols="120" ><?php echo $data->proposal_summary; ?>
																						</textarea>
																						
                                                                                     </div>
                                                                                </div>
																				
																				
                                                                                <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Statement of the problem:</label>
                                                                                        <br>
																						<textarea name="problem_statement" rows="5" cols="120" ><?php echo $data->problem_statement; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				 <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Proposed solution:</label>
                                                                                        <br>
																						<textarea  name="proposed_solution" rows="5" cols="120" ><?php echo $data->proposed_solution; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Relevance:</label>
                                                                                        <br>
																						<textarea  name="relevance" rows="5" cols="120" ><?php echo $data->relevance; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Innovativeness:</label>
                                                                                        <br>
																						<textarea  name="innovativeness" rows="5" cols="120" ><?php echo $data->innovativeness; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				
																				 <div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Main Objectives:</label>
                                                                                        <br>
																						<textarea name="research_objectives" rows="5" cols="120" ><?php echo $data->research_objectives; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Specific Objectives:</label>
                                                                                        <br>
																						<textarea  name="specific_objectives" rows="5" cols="120" ><?php echo $data->specific_objectives; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Description of the Methods:</label>
                                                                                        <br>
																						<textarea  name="methodology" rows="5" cols="120" ><?php echo $data->methodology; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Outcomes/Impact/Outreach:</label>
                                                                                        <br>
																						<textarea  name="research_outcomes" rows="5" cols="120" ><?php echo $data->research_outcomes; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Translation/Dissemination plan:</label>
                                                                                        <br>
																						<textarea  name="dissemination_plan" rows="5" cols="120" ><?php echo $data->dissemination_plan; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Potential impact on policy or programs:</label>
                                                                                        <br>
																						<textarea  name="policy_impact" rows="5" cols="120" ><?php echo $data->policy_impact; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Scalability:</label>
                                                                                        <br>
																						<textarea  name="scalability" rows="5" cols="120" ><?php echo $data->scalability; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Sustainability:</label>
                                                                                        <br>
																						<textarea  name="sustainability" rows="5" cols="120" ><?php echo $data->sustainability; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Sustainability:</label>
                                                                                        <br>
																						<textarea  name="sustainability" rows="5" cols="120" ><?php echo $data->sustainability; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Gender Considerations:</label>
                                                                                        <br>
																						<textarea  name="gender_considerations" rows="5" cols="120" ><?php echo $data->gender_considerations; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Ethical implications/Environmental Impact:</label>
                                                                                        <br>
																						<textarea  name="ethical_issues" rows="5" cols="120" ><?php echo $data->ethical_issues; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Provision for capacity building:</label>
                                                                                        <br>
																						<textarea  name="capacity_building" rows="5" cols="120" ><?php echo $data->capacity_building; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Declaration of conflict of interest:</label>
                                                                                        <br>
																						<textarea  name="conflict_of_interest" rows="5" cols="120" ><?php echo $data->conflict_of_interest; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>References:</label>
                                                                                        <br>
																						<textarea  name="references_list" rows="5" cols="120" ><?php echo $data->references_list; ?>
																						</textarea>
                                                                   
                                                                                    </div>
                                                                                </div>
																				
																				<div class="col-md-12 col-md-lg-12 col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Total Budget:</label>
                                                                                        <br>
																						<input type="number" name="budget_total" id="budget_total" value ="<?php echo $data->budget_total; ?>" >
																						
                                                                                    </div>
                                                                                </div>
																				
																				<div class="modal-footer">
																				<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																				<button type="submit" name="editButton" value="editButton" class="btn btn-success">Submit</button>
																				</div>
                                                                            </div>
																			
																			
                                                                        </div>
                                                                        
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

												
														
														
												<div class="modal fade bs-modal-sm" id="addmember-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
													<div class="modal-dialog modal-sm">
														<div class="modal-content">
															<div class="modal-header">
																<h4 class="modal-title">Add Project Team Member</h4>
															</div>
															<form role="form" action="" method="POST">
																<div class="modal-body">
																	<div class="form-group">
																	<label>First Name:<span style="color: red;">*</span></label>
																	<input type="text" name="fname" id="fname" class="form-control" required>
																	</div>
																	<div class="form-group">
																	<label>Last Name:<span style="color: red;">*</span></label>
																	<input type="text" name="lname" id="lname" class="form-control" required>
																	</div>
																	<div class="form-group">
																	<label>Highest Qualifactions:<span style="color: red;">*</span></label>
																	<select id="qualification" name="qualification" class="form-control" required>
																	<option value="">Select..</option>
																	<option value="PhD">PhD</option>
																	<option value="Masters Degree">Masters Degree</option>
																	<option value="Bachelors Degree">Bachelors Degree</option>
																	<option value="Others">Others</option>
																	</select>
																	</div>
																	
																	<div class="form-group">
																	<label>Gender<span style="color: red;">*</span></label>
																	<select id="gender" name="gender" class="form-control" required>
																	<option value="">Select..</option>
																	<option value="Male">Male</option>
																	<option value="Female">Female</option>
																	</select>
																	</div>
																	
																	<div class="form-group">
																   <label>Designation<span style="color: red;">*</span></label>
																	<select id="designation" name="designation" class="form-control" required>
																	<option value="">Select..</option>
																	<option value="Professor">Professor</option>
																	<option value="Assoc. Professor">Assoc. Professor</option>
																	<option value="Snr. Lecturer">Snr. Lecturer</option>
																	<option value="Lecturer">Lecturer</option>
																	<option value="Teaching Ass.">Teaching Ass.</option>
																	<option value="Ass. Lecturer">Ass. Lecturer</option>
																	<option value="Snr. Administrator">Snr. Administrator</option>
																	<option value="Administrator">Administrator</option>
																	<option value="Ass. Administrator">Ass. Administrator</option>
																	<option value="Others">Others</option>
																   </select>
																   </div>
																   
																<div class="form-group">
																<label>Faculty:<span style="color: red;">*</span></label>
																<select name="faculty_id" id="faculty_id_default" required class="form-control" onchange="returnDepartments('default', this.value)">
																<option value="">Choose</option>
																<?php
																 $facultiesList = DB::getInstance()->querySample("SELECT * FROM faculty WHERE status=1 ORDER BY name ASC");
						   
																foreach ($facultiesList AS $item) {
																	echo '<option value="' . $item->faculty_id . '">' . $item->name . '</option>';
																}
																?>
																 </select>
																   </div>
																   
																 <div class="form-group">
																<label>Department:<span style="color: red;">*</span></label>
																<input type="text" name="department" id="department" class="form-control" required>
																</div>
																
																<div class="form-group">
																<label>Research specialization:<span style="color: red;">*</span></label>
																<input type="text" name="research_spec" id="research_spec" class="form-control" required>
																</div>
																
																<div class="form-group">
																<label>E-Mail Address(KAB E-Mail)<span style="color: red;">*</span></label>
																<input type="email" name="email_address" id="email_address" class="form-control" required>
																</div>
																<div class="form-group">
																<label>Telephone number:<span style="color: red;">*</span></label>
																<input type="text" name="phone_number" id="phone_number" class="form-control" required>
																</div>
																		
																	<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																	</div>
																	
																	<div class="modal-footer">
																	<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																	<button type="submit" name="submitButton" value="submitButton" class="btn btn-success">Submit</button>
																</div>
																</div>
																
															</form>
														</div>
														<!-- /.modal-content -->
													</div>
													
														
												<div class="modal fade bs-modal-sm" id="update-modal-form<?php echo $data->proposal_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
													<div class="modal-dialog modal-sm">
														<div class="modal-content">
															<div class="modal-header">
																<h4 class="modal-title">Withdraw Proposal</h4>
															</div>
															<form role="form" action="" method="POST">
																<div class="modal-body">
																	<div class="form-group">
																		<label class="control-label">Are you sure you want to withdraw this proposal</label><br/>
																		<input type="checkbox" id="terms" name="terms" required>
																		Confirm
																	</div>
																		
																	<input type="hidden" name="proposal_id" value="<?php echo $data->proposal_id; ?>">
																	</div>
																	
																	<div class="modal-footer">
																	<button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
																	<button type="submit" name="activateButton" value="activateButton" class="btn btn-success">Submit</button>
																</div>
																</div>
																
															</form>
														</div>
														<!-- /.modal-content -->
													</div>
													<!-- /.modal-dialog -->
												</div>
											   <?php }
											   
											?>
											</tbody>
										</table>
										<?php
									} else {
										echo '<h3 style="color:red;">No proposals, click Submit New Proposal from the Side Menu to start a new submission</h3>';
									}
									?>
							   
						</div>
					</div>
				<!--</div>-->
			</div>

			<!--Footer-->
			<?php include_once 'includes/footer.php'; ?>
		</div>
	</div>
</div>
<!-- Mainly scripts -->
<script src="js/jquery-2.1.1.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
<script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<!-- Data Tables -->
<script src="js/plugins/dataTables/jquery.dataTables.js"></script>
<script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
<script src="js/plugins/dataTables/dataTables.responsive.js"></script>
<script src="js/plugins/dataTables/dataTables.tableTools.min.js"></script>

<!-- Custom and plugin javascript -->
<script src="js/inspinia.js"></script>
<script src="js/plugins/pace/pace.min.js"></script>



<script type="text/javascript">
																						 var oTable = $('#editable').dataTable();
																					});
</script>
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
