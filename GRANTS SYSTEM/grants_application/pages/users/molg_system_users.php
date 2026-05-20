<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'MoLG System Users'; ?></title>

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
                    <div class="col-sm-8">
                        <h3><strong>MoLG System Users</strong></h3>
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
                                    MoLG Users
                                </div>
                                
                                <div class="panel-body">
                                    <?php
                                            
                                             if (Input::exists() && Input::get('editmemberinfo') == "editmemberinfo"){
                                                    //pick the pupils fields
                                                    $estaff_id = Input::get('estaff_id');
                                                    $efname = Input::get('efname');
                                                    $elname = Input::get('elname');
                                                    $egender = Input::get('egender');
                                                    $e_email = Input::get('e_email');
													$edob = Input ::get('edob');
													$econtact = Input::get('econtact');
													$eworker_id = Input::get('eworker_id');
                                                    $submitted = 0;
                                                    $not_submitted = 0;
													
													
                                                    if (!empty($efname)) {
                                                        $update_data = DB::getInstance()->update('Staff', $estaff_id, array(
                                                            'contact' => $econtact,
                                                            'Fname' => strtoupper($efname),
															'Lname'=> strtoupper($elname),
													        'Email'=>$e_email,
													        'Gender'=>$egender,
													        'dob'=>$edob,
													        'worker_id'=>$estaff_id
													        ), 'System_user_id');
                                                        
                                                        if ($update_data) {
                                                            $log = "Super Administrator edited details for " . $efname .' '.$elname;
                                                            DB::getInstance()->query("insert into logs(log_action) values('$log')");
                                                            
                                                            header("location:index.php?page=" . $crypt->encode("molg_system_users") . "&message=$message");
                                                            echo '<h4>'.$efname.' details Successfully Edited </h4>';
                                                        } else {
                                                            redirect("Error while editing staff details", "Location:index.php?page=" . $crypt->encode("molg_system_users"));
                                                        }
                                                    }
                                                }
                                                
                                                
                                                if (Input::exists() && Input::get('deactivateButton') == "deactivateButton"){
                                                    $d_staff_id = Input::get('d_staff_id');
                                                    
                                                    $queryDelete = DB::getInstance()->update('account', $d_staff_id, array('status' =>0), 'System_user_id');
                                                    
                                                    
                                                    if ($queryDelete) {
                                                        $message = "Account deactivated successfully";

                                                        header("Location:index.php?page=" . $crypt->encode("molg_system_users") . "& message=$message ");
                                                    } else {
                                                        $error = "Account not deleted";
                                                        header("Location:index.php?page=" . $crypt->encode("molg_system_users") . "& error=$error ");
                                                    }
                                                  }
                                                  
                                                  
                                                   if (Input::exists() && Input::get('activateButton') == "activateButton"){
                                                    $a_staff_id = Input::get('a_staff_id');
                                                    
                                                    $queryDelete = DB::getInstance()->update('account', $a_staff_id, array('status' =>1), 'System_user_id');
                                                    
                                                    
                                                    if ($queryDelete) {
                                                        $message = "Account activated successfully";

                                                        header("Location:index.php?page=" . $crypt->encode("molg_system_users") . "& message=$message ");
                                                    } else {
                                                        $error = "Account not deleted";
                                                        header("Location:index.php?page=" . $crypt->encode("molg_system_users") . "& error=$error ");
                                                    }
                                                  }
                                              $d_id = "";    
                                            $queryadmin = "select s.*, a.Profile_Pic, a.username, a.user_role, a.status as account_status from Staff s, account a WHERE a.System_user_id = s.System_user_id AND s.district_id='$d_id' ORDER BY s.System_user_id DESC";
                                            if (DB::getInstance()->checkRows($queryadmin)) {
											$headingTitle ="SYSTEM USERS LIST";
											
										    $array_sent = $crypt->encode(serialize(array($queryadmin, $headingTitle)));
                                        
                                             ?>
                                                <h3>Registered users</h3>
												<div class="actions panel_actions pull-right">
                                                <form target="_blank" action="index.php?page=<?php echo $crypt->encode("molg_users_list") . "&type=" . $crypt->encode("download_users") . "&data_sent=" . $array_sent; ?>" method="POST">
                                                    
                                                    <button class="btn btn-info btn-xs"><i class="fa fa-download"></i> Download list pdf</button>
                                                </form>
                                                  </div>
                                                <table class="table table-bordered" id="editable">
                                                    <thead>
                                                        <tr>
                                                            <th>SN</th>
														    <th>Profile</th>
															<th>Names</th>
                                                            <th>Phone</th>
                                                            <th>Email</th>
                                                            <th>User Name</th>
                                                            <th>Account Type</th>
                                                            <td>Status</td>
                                                            <td>Action</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $fetchadmin = DB::getInstance()->querySample($queryadmin);
                                                        $no = 0;
                                                        foreach ($fetchadmin as $data) {
                                                            $no++
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $no ?></td>
															    <td class="center"><img height="40px" class="img img-circle" width="40px" src="admin_profiles/<?php echo $data->Profile_Pic; ?>" alt="<?php echo $data->Fname; ?>"></td>
                                                                <td><?php echo $data->Fname . " " . $data->Lname; ?></td>
                                                                <td class="center"><?php echo $data->contact; ?></td>
                                                                <td class="center"><?php echo $data->Email;?></td>
                                                                <td class="center"><?php echo $data->username;?></td>
                                                                <td class="center"><?php echo $data->user_role;?></td>
                                                                <td class="center"><?php if($data->account_status == "1"){
                                                                    echo  '<p style="margin:4px; color:green;">Active</p>';
                                                                }else{
                                                                    echo '<p style="margin:4px; color:red;">Deactivated</p>';
                                                                } ?>
                                                                </td>
                                                                <td>
                                                                    <div class="actions">
                                                                <div class="btn-group">
																
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
                                                                                      <?php
                                                                                        if($_SESSION['system_user_role'] == "MoLG Admin") {?>
                                                                                      <li>
																					   <a data-toggle="modal" href="#edit-modal-form<?php echo $data->System_user_id ?>">
                                                                                                <i class="fa fa-adn"></i> Edit info
                                                                                            </a>
																					  </li>
																					  <?php
                                                                                        }
                                                                                        if($_SESSION['system_user_role'] == "MoLG Admin" && $data->account_status == "1") {?>
                                                                                        <li>
                                                                                         <a data-toggle="modal" href="#deactivate-modal-form<?php echo $data->System_user_id ?>" style='margin:4px; color:red;'>
                                                                                           <i class="fa fa-adn"></i>Deactivite
                                                                                         </a>
                                                                                        </li>

                                                                                        <?php
                                                                                        }if($_SESSION['system_user_role'] == "MoLG Admin" && $data->account_status == "0"){  
                                                                                        ?>
                                                                                        
																						<li>
																						    <a data-toggle="modal" href="#activate-modal-form<?php echo $data->System_user_id ?>" style='margin:4px; color:green;'>
                                                                                           <i class="fa fa-adn"></i>Activite
                                                                                         </a>
																						</li>
                                                                                        <?php
                                                                                        } ?> 
																						</ul>
																
                    																</div>
                    																</div>
                                                                    
                                                                </td>
															
                                                                </tr>
                                                            
                                                     <div class="modal fade bs-modal-md" id="edit-modal-form<?php echo $data->System_user_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading"> 
                                                                                <img height="40px" class="img img-circle" width="40px" src="admin_profiles/<?php echo $data->Profile_Pic; ?>" alt="<?php echo $data->Fname; ?>"> 
                                                                                <?php echo "  YOU ARE  EDITING DATA FOR ".$data->Fname ." ". $data->Lname; ?>
                                                                            </h4>
                                                                        </div>
                                                                        <input type="hidden" id="estaff_id" value="<?php echo $data->System_user_id; ?>" name="estaff_id">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-4 col-md-lg-4 col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Sur Name</label>
                                                                                        <input type="text" value="<?php echo $data->Fname; ?>" name="efname" id="efname" class="form-control" required>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label>Other Name</label>
                                                                                        <input type="text" value="<?php echo $data->Lname; ?>" name="elname" class="form-control" required>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label>Gender:</label>
                                                                                        <select id="e_gender" name="egender" class="form-control">
                                                                                            <option value="" <?php echo ($data->Gender == "") ? " selected" : ""; ?>>Select new option..</option>
                                                                                            <option value="Female" <?php echo ($data->Gender == "Female") ? " selected" : ""; ?>>Female</option>
                                                                                            <option value="Male" <?php echo ($data->Gender == "Male") ? " selected" : ""; ?>>Male</option>
                                                                                        </select>
                                                                                    </div>
                                                                                    
                                                                                </div>
                                                                                <div class="col-md-4 col-md-lg-4 col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Date of Assignment</label>
                                                                                        <input type="date" value="<?php echo $data->dob; ?>" name="edob" max="<?php echo date("Y-m-d"); ?>" class="form-control" required>
                                                                                        <input type="hidden" value="<?php echo $data->System_user_id; ?>" id="estaff_id" name="estaff_id" class="form-control" >
                                                                                    </div>
                                                                                   
                                                                                    <div class="form-group">
                                                                                        <label>Phone</label>
                                                                                        <input value="<?php echo $data->contact; ?>" name="econtact" id="econtact" class="form-control" required>
                                                                                            
                                                                                    </div>
																					
                                                                                </div>
                                                                                <div class="col-md-4 col-md-lg-4 col-sm-4">
                                                                                    
                                                                                    <div class="form-group">
                                                                                        <label>Email</label>
                                                                                        <input value="<?php echo $data->Email; ?>" id="e_email" name="e_email" class="form-control">
                                                                                            
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label>Worker ID</label>
                                                                                        <input type="text" value="<?php echo $data->worker_id; ?>" name="eworker_id" class="form-control" required>
                                                                                    </div>
																					
                                                                                </div>
																				
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-4 col-md-lg-4 col-sm-4"></div>
                                                                            <div class="col-md-6 col-md-lg-6 col-sm-6 pull-right">
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-success pull-right" name="editmemberinfo" value="editmemberinfo">Save changes</button>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-2 col-md-lg-2 col-sm-2"></div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        <!--End of editing member's information-->
                                                        <div class="modal fade bs-modal-sm" id="deactivate-modal-form<?php echo $data->System_user_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Deactivating <?php echo $data->Fname . " " . $data->Lname; ?> Account</h4>
                                                                    </div>
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label class="control-label">Confirm your action:</label><br/>
                                                                                <label class="radio-inline"> <input type="radio" name="deleting_reason" value="Duplicate" required>Deactivate</label>
                                                                                <input type="hidden" name="d_staff_id" value="<?php echo $data->System_user_id; ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                            <button type="submit" name="deactivateButton" value="deactivateButton" class="btn btn-danger">Deactivate</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                            <!-- /.modal-dialog -->
                                                        </div>
                                                        
                                                        
                                                         <div class="modal fade bs-modal-sm" id="activate-modal-form<?php echo $data->System_user_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Activating <?php echo $data->Fname . " " . $data->Lname; ?> Account</h4>
                                                                    </div>
                                                                    <form role="form" action="" method="POST">
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label class="control-label">Confirm your action:</label><br/>
                                                                                <label class="radio-inline"> <input type="radio" name="deleting_reason" value="Duplicate" required>Activate</label>
                                                                                <input type="hidden" name="a_staff_id" value="<?php echo $data->System_user_id; ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                            <button type="submit" name="activateButton" value="activateButton" class="btn btn-success">Activate</button>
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
                                                echo '<h3 style="color:red;">No users</h3>';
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
                                                                                            function returnStream(classData, id) {
                                                                                                var ClassName = classData.value;
                                                                                                if (ClassName && ClassName != "") {
                                                                                                    $.ajax({
                                                                                                        type: 'POST',
                                                                                                        url: 'index.php?page=<?php echo $crypt->encode("ajax_data") ?>',
                                                                                                        data: 'class_name_model=' + ClassName,
                                                                                                        success: function (html) {
                                                                                                            $('#' + id).html(html);
                                                                                                        }
                                                                                                    });
                                                                                                } else {
                                                                                                    $('#' + id).html('');
                                                                                                }
                                                                                            }
                                                                                            $(document).ready(function () {
                                                                                                /* Init DataTables */
                                                                                                var oTable = $('#editable').dataTable();
                                                                                            });
        </script>
       
    </body>
</html>
