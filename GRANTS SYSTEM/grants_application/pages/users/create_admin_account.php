<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Creat Account'; ?></title>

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
                        <h2><strong>LG System Administrators</strong></h2>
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

                            <div class="panel panel-info">
                                
                                <div class="panel-body">
                                    <ul class="nav nav-pills">
                                        
                                    <li class="active"><a href="#new" data-toggle="tab"> LG Admin Registeration Form</a></li>
                                    
									</ul>
                                    <br/>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="new">
                                            <div class="row">
                                                <?php
                                                $year = date("Y");
                                                if (Input::exists() && Input::get('submit_member') == "submit_member") {
                                                    //pick the member fields
                                                    $fname = Input::get('fname');
                                                    $lname = Input::get('lname');
                                                    $gender = Input::get('gender');
                                                    $photo = ($_FILES['photo']['name']);
                                                    $tmp_name = $_FILES["photo"]["tmp_name"];
                                                    $dob = Input::get('dob');
                                                    $contact = Input::get('contact');
                                                    $email = Input::get('email');
                                                    $nin = Input::get('nin');
                                                    $worker_id = Input::get('worker_id');
                                                    $district_id = Input::get('district_id');
                                                    
                                                    
                                                    //Account Data
                                                    $username = Input::get('username');
                                                    $password = SHA1(Input::get('password'));
                                                    $password_to_send = Input::get('password');
													$confirmpassword = SHA1(Input::get('confirmpassword'));
													$role = "LG Admin";
                                                    
                                                    $submitted = 0;
                                                    $not_submitted = 0;
                                                    
                                                    $message = "";
                                                    $error = "";
                                                    
                                                    $username_dup = DB::getInstance()->checkRows(" SELECT * FROM account WHERE username='$username'  ");
                                                    $district_dup = DB::getInstance()->checkRows(" SELECT * FROM account WHERE district_id = '$district_id' AND user_role = '$role' ");
                                                    
                                                    $staff_dup = DB::getInstance()->checkRows(" SELECT * FROM Staff WHERE contact='$contact' ");
                                                    
                                                    if($username_dup || $staff_dup || $district_dup){
                                                        
                                                        $error = "The account credentials or staff contact or selected district has an administrator";
                                                        header("location:index.php?page=" . $crypt->encode("create_admin_account") . "&error=$error");
                                                        
                                                    } else{
                                                        
                                                    if ($fname !="" && $password == $confirmpassword ) {
                                                            $last_member_id = DB::getInstance()->displayTableColumnValue("SELECT * FROM Staff ORDER BY System_user_id DESC LIMIT 1", "System_user_id");
                                                            
                                                            $number = $last_member_id + 1;
                                                            $regno = $year . "/"."SA". ""."/" . str_pad($number, 3, '0', STR_PAD_LEFT);
                                                            if ($photo != "") {
                                                                $photo_name_array = explode(".", $photo);
                                                                $destination = strtoupper($fname) . '_' . strtoupper($lname) . '_' . str_replace("/", "", $regno) . '.' . end($photo_name_array);

                                                                $target_dir = "admin_profiles/";
                                                                $target_file = $target_dir . basename($destination);
                                                                $file_upload = move_uploaded_file($tmp_name, $target_file);
                                                            }else {
                                                                $destination = "";
                                                            }
                                                            
                                                               $insert_staff = DB::getInstance()->insert('Staff', array(
                                                                'contact' => $contact,
                                                                'Fname' => strtoupper($fname),
																'Lname'=> strtoupper($lname),
													            'Email'=>$email,
													            'Gender'=>$gender,
													            'dob'=>$dob,
													            'worker_id'=>$worker_id,
													            'district_id'=>$district_id
																));
                                                           
                                                            if($insert_staff){
                                                              $staff_id = DB::getInstance()->getName('Staff', $contact, 'System_user_id', 'contact');  
                                                              
                                                              $query_account = DB::getInstance()->insert('account', array(
                                                                'user_role' => $role,
                                                                'Profile_Pic'  => $destination,
                                                                'username' => $username,
                                                                'password' =>$password,
            													'System_user_id'=>$staff_id,
            													'district_id' =>$district_id,
            												     ));
                                                             
                                                             $update_district_admin = DB::getInstance()->update('district', $district_id, array(
                                                            'admin' => $staff_id
													         ), 'district_id');
                                                             
                                                             if ($query_account) {
                                                                
                                                                $sender_email = "mvicent151@gmail.com";
                                                            	 $subject = "MoLG LGPAC Account creation";
                                                            	 $message_tosend = "your MoLG LGPAC username is: ".$username." and password: ".$password_to_send." make sure you change your password when you login";
                                                            	 $messageToSend = "Dear ".$fname.' '.$lname.", \n" .$message_tosend ;
                                                            	 $headers = "From: ".$sender_email;
                                                            	 
                                                            	 mail($email,$subject,$messageToSend,$headers);
                                                            	 
                                                                $message = "" . $fname . " details successfully submited";
                                                                header("location:index.php?page=" . $crypt->encode("create_admin_account") . "&message=$message");
																
                                                            } else {
                                                                $error = "There was a problem creating ".$fname." details";
                                                                header("location:index.php?page=" . $crypt->encode("create_admin_account") . "&error=$error");
                                                            }   
                                                            }
                                                        }else{
                                                            $error = "Password fields not matching";
                                                            header("location:index.php?page=" . $crypt->encode("create_admin_account") . "&error=$error");
                                                        }
                                                    
                                                    //header("Location:index.php?page=" . $crypt->encode("create_admin_account") . "& message=$message& error=$error ");
                                                    
                                                }
                                                    
                                                }
                                                
                                                
//                                                
                                                if (Input::exists() && Input::get('editmemberinfo') == "editmemberinfo") {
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
                                                            
                                                            header("Location:index.php?page=" . $crypt->encode("create_admin_account"));
                                                            echo '<h4>'.$efname.' details successfully Edited </h4>';
                                                        } else {
                                                            redirect("Error while editing staff details", "Location:index.php?page=" . $crypt->encode("create_admin_account"));
                                                        }
                                                    }
                                                }
                                                
                                                
                                                if (Input::exists() && Input::get('deactivateButton') == "deactivateButton"){
                                                    $d_staff_id = Input::get('d_staff_id');
                                                    
                                                    $queryDelete = DB::getInstance()->update('account', $d_staff_id, array('status' =>0), 'System_user_id');
                                                    
                                                    
                                                    if ($queryDelete) {
                                                        $message = "Account deactivated successfully";

                                                        header("Location:index.php?page=" . $crypt->encode("create_admin_account") . "& message=$message ");
                                                    } else {
                                                        $error = "Account not deleted";
                                                        header("Location:index.php?page=" . $crypt->encode("create_admin_account") . "& error=$error ");
                                                    }
                                                  }
                                                  
                                                  
                                                   if (Input::exists() && Input::get('activateButton') == "activateButton"){
                                                    $a_staff_id = Input::get('a_staff_id');
                                                    
                                                    $queryDelete = DB::getInstance()->update('account', $a_staff_id, array('status' =>1), 'System_user_id');
                                                    
                                                    
                                                    if ($queryDelete) {
                                                        $message = "Account activated successfully";

                                                        header("Location:index.php?page=" . $crypt->encode("create_admin_account") . "& message=$message ");
                                                    } else {
                                                        $error = "Account not deleted";
                                                        header("Location:index.php?page=" . $crypt->encode("create_admin_account") . "& error=$error ");
                                                    }
                                                  }
                                                
                                                ?>
                                            </div>
                                            <form role="form" action="" method="POST" enctype="multipart/form-data">
                                             <div id="add_element">
                                                <div>
													<table class="table table-responsive table-bordered table-striped">
													
                                                            <tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Profile Photo(Optional)</label>
                                                                        <input type='file' class="form-control" id="i_file" name="photo" accept="image/*" onchange="readURL(this);"/>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Sur Name</label>
                                                                        <input type="text" name="fname" id="member_fname" class="form-control" required>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Other Name</label>
                                                                        <input type="text" name="lname" class="form-control" required>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Gender</label>
                                                                        <select id="gender" name="gender" class="form-control" required>
                                                                            <option value="">Select..</option>
                                                                            <option value="Female">Female</option>
                                                                            <option value="Male">Male</option>
                                                                        </select>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Date of Assignment</label>
                                                                        <input type="date" name="dob" max="<?php echo date("Y-m-d") ?>" class="form-control" required>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            	<tr>
															<td>
                                                                    <div class="form-group">
                                                                        <label>Phone Number</label>
                                                                        <input type="text" name="contact" class="form-control" required >
                                                                    </div>
                                                                </td>
																<td>
                                                                    <div class="form-group">
                                                                        <label>Worker ID</label>
                                                                        <input type="text" name="worker_id" class="form-control" required >
                                                                    </div>
                                                                </td>
															
																<td>
																<div class="form-group">
                                                                <label>Email Address</label>
                                                                <input type="email" name="email" class="form-control" required>
                                                                 
                                                                </div>
																</td>
																
																<td>
                                                                    <div class="form-group">
                                                                        <label>District</label>
                                                                        <select name="district_id" class="form-control"  id="district_id"required>
                                                                        <option value="">Choose...</option>
                                                                         <?php
                                                                        $admin = "";
                                                                        $districtQuery = "SELECT * FROM district WHERE status=1";
                                                                        $List = DB::getInstance()->query($districtQuery);
                                                                        foreach ($List->results() as $data_list) {
                                                                        echo '<option value="' . $data_list->district_id . '">'. $data_list->name . '</option>';
                                                                         }
                                                                        ?>
                                                                        </select>
                                                                    </div>
                                                                </td>
                                                                   
															   <td>
                                                                <div class="form-group">
                                                                        <label>User Name</label>
                                                                        <input type="text" name="username" class="form-control" required >
                                                                    </div>
                                                                </td>
															</tr>
                                                            <tr>
															
															   <td>
                                                                    <div class="form-group">
                                                                        <label>Password</label>
                                                                         <input type="text" value="<?php echo generatePassword(); ?>" name="password"class="form-control" required>
                                                                    </div>
                                                                </td>
                                                                
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Confirm Password</label>
                                                                        <input type="password" name="confirmpassword" class="form-control" required>
                                                                  
                                                                    </div>
                                                                </td>
                                                            </tr>
														 </table>
                                                    </div>
                                                </div>
                                                <button type="submit" name="submit_member" value="submit_member" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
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
