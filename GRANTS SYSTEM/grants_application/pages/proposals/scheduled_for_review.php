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
                    <div class="col-sm-8">
                        <h2><strong>Proposals Scheduled review</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Proposals Scheduled review
                                </div>
                                <div class="panel-body">
                                    <?php
                                    
									if (Input::exists() && Input::get('activateButton') == "activateButton"){
                                        $System_user_id = Input::get('System_user_id');
										$proposal_id = Input::get('proposal_id');
										$proposal_status = "Scheduled for review";
										$date =  date("d/m/Y");
										$status = 1;
										           
                                        $query_2 = DB::getInstance()->insert('review_assignment', array(
                                                                'proposal_id' => $proposal_id,
                                                                'reviewer_id' => $System_user_id,
																'status' =>$status
																));
                                       
									   if ($query_2) {
                                           $message = "Success";

                                             header("Location:index.php?page=" . $crypt->encode("scheduled_for_review") . "& message=$message ");
                                            } else {
                                            $error = "Error";
                                             header("Location:index.php?page=" . $crypt->encode("scheduled_for_review") . "& error=$error ");
                                          }
                                        }
										
										
									    
										if (Input::exists() && Input::get('deassignButton')) {

											$proposal_id = Input::get('proposal_id');
											$reviewer_id = Input::get('reviewer_id'); // ✅ fixed
											$status = 0;

											$query = DB::getInstance()->query(
												"UPDATE review_assignment 
												 SET status = ? 
												 WHERE proposal_id = ? 
												 AND reviewer_id = ?",
												[$status, $proposal_id, $reviewer_id]
											);

											if ($query->count()) {
												$message = "Reviewer de-assigned successfully";
												header("Location:index.php?page=" . $crypt->encode("scheduled_for_review") . "&message=$message");
												exit;
											} else {
												$error = "De-assignment failed";
												header("Location:index.php?page=" . $crypt->encode("scheduled_for_review") . "&error=$error");
												exit;
											}
										}

										
										
                                    
									$querydata = "SELECT p.*, s.Fname,s.Lname FROM proposal p, staff s WHERE p.proposal_status = 'Scheduled for review' AND p.status = 1 AND p.System_user_id = s.System_user_id";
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
													<th>Reviewers</th>
													<th>Date Asigned</th>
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
														<td class="center"><?php
														
														$proposal_id_unique = $list->proposal_id;
														
														$query_data = "SELECT s.Fname, s.Lname, r.*FROM staff s JOIN review_assignment r ON s.System_user_id = r.reviewer_id WHERE r.proposal_id = '$proposal_id_unique' AND r.status = 1";

														if (DB::getInstance()->checkRows($query_data)) {

															$fetch_team_member = DB::getInstance()->querySample($query_data);
															$no = 0;

															foreach ($fetch_team_member as $data2) {
																$no++;
																echo $no . ") " . $data2->Fname . " " . $data2->Lname; ?>
																
                                                                     <a 
																	   href="#de-activate-modal-form"
																	   data-toggle="modal"
																	   data-reviewer="<?php echo $data2->reviewer_id; ?>"
																	   data-proposal="<?php echo $list->proposal_id; ?>"
																	   style="margin:4px; color:red;">
																	   <i class="fa fa-times"></i> De-assign
																	</a>
                                                                     
																
																
																<br>
															<?php } ?>
															
															<div class="modal fade bs-modal-sm" id="de-activate-modal-form" tabindex="-1">
															  <div class="modal-dialog modal-sm">
																<div class="modal-content">
																  <div class="modal-header">
																	<h4 class="modal-title">Confirm De-assignment</h4>
																  </div>

																  <form method="POST">
																	<div class="modal-body">

																	  <input type="hidden" name="proposal_id" id="proposal_id">
																	  <input type="hidden" name="reviewer_id" id="reviewer_id">

																	  <p>Are you sure you want to de-assign this reviewer?</p>

																	</div>

																	<div class="modal-footer">
																	  <button type="button" class="btn btn-warning" data-dismiss="modal">Cancel</button>
																	  <button type="submit" value="1" name="deassignButton" class="btn btn-danger">De-assign</button>
																	</div>
																  </form>

																</div>
															  </div>
															</div>

															

														<?php } ?></td>
														<td><?php echo $list->Date_asigned; ?></td>
														 <td>
														 <?php if($list->proposal_attachment != "") { ?>
																		<a style='margin:4px; color:green;' class='fa fa-success' 
																		   href='PROPOSALS/<?php echo $list->proposal_attachment; ?>' 
																		   target="_blank">
																		   <i class='fa fa-download'></i>Download
																		</a><br>
																	<?php } ?></td>
														 
														
														<td> 
														<div class="actions">
                                                                <div class="btn-group">
																
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
                                                                     <li>
                                                                     <a data-toggle="modal" href="#activate-modal-form<?php echo $list->proposal_id ?>" style='margin:4px; color:blue;'>
                                                                     <i class="fa fa-adn"></i>Assigne another reviewer</a>
                                                                    </li> 
																	</ul>
																    </div>
                    												</div>
														</td>
														</tr>
														
														
														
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
			$('#de-activate-modal-form').on('show.bs.modal', function (event) {
				var button = $(event.relatedTarget);
				var reviewerId = button.data('reviewer');
				var proposalId = button.data('proposal');

				$('#reviewer_id').val(reviewerId);
				$('#proposal_id').val(proposalId);
			});
			</script>

    </body>
</html>
