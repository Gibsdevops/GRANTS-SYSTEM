<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Account'; ?></title>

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
                        <h2><strong>Reviewers</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Reviewer Account entry form
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <?php
                                    if (isset($_GET['error'])) {
                                        $error = $_GET['error'];
                                        echo "<h4 style='color:red;'><center>" . $error . "</center></h4>";
                                    }
                                    if (isset($_GET['message'])) {
                                        $message = $_GET['message'];
                                        echo "<h4 style='color:blue;'><center>" . $message . "</center></h4>";
                                    }
                                    if (Input::exists()&&Input::get("new_user_btn")=="new_user_btn") {
										
                                        $first_name = Input::get('first_name');
										$last_name = Input::get('last_name');
										$gender = Input::get('gender');
										$email_address = Input::get('email_address');
										$phone_number = Input::get('phone_number');
										$research_discipline = Input::get('research_discipline');
										
                                        $user_type = "Reviewer";
                                        $pass = SHA1(Input::get('pass'));
                                        $confirmpass = SHA1(Input::get('confirmpass'));
                                        if ($pass == $confirmpass) {
                                            $queryDup = DB::getInstance()->checkRows("select * from account where username='$email_address'");
                                            if ($queryDup) {
                                                $error = "The account credentials already exists";
                                                header("Location:index.php?page=" . $crypt->encode("reviewer_account") . "& error=$error ");
                                            } else {
												$insert_staff = DB::getInstance()->insert('staff', array(
                                                                'Fname' => $first_name,
																'Lname' => $last_name,
                                                                'research_discipline' =>$research_discipline,
																'Email'=> $email_address,
													            'contact'=>$phone_number,
													            'Gender'=>$gender
																));
												
												if($insert_staff){
                                                 $staff_id = DB::getInstance()->getName('staff', $email_address, 'System_user_id', 'Email');  
                                                              
                                               $query_account = DB::getInstance()->insert('account', array(
                                                                'user_role' => $user_type,
                                                                'username' => $email_address,
                                                                'password' =>$pass,
																'email'  =>$email_address,
																'status' =>1,
            													'System_user_id'=>$staff_id
            												     ));
                                                             if ($query_account) {
                                                                 $sender_email = "rgprepository@kab.ac.ug";
                                                            	 $subject = "KAB Fund for Innovation and Research (KAB-FIR)";
                                                            	 $message_tosend = "Your reviewer account has been created, login to review the assigned proposals";
                                                            	 $messageToSend = "Dear ".$first_name."\n" .$message_tosend ;
                                                            	 $headers = "From: ".$sender_email;
                                                            	 
                                                            	 mail($email_address,$subject,$messageToSend,$headers);
                                                                 
                                                                $message = "The account credentials for " . $fname . "  " . $lname . " have been set to username=  " . $email_address;
                                                                header("Location:index.php?page=" . $crypt->encode("reviewer_account") . "& message=$message ");
																
                                                            } else {
                                                                 $error = "there is an error";
                                                                 header("Location:index.php?page=" . $crypt->encode("reviewer_account") . "& error=$error ");
                                               
                                                            }   
                                                            }
															
															
                                            }
                                        } else {
                                            $error = "password combination do not match";
                                            header("Location:index.php?page=" . $crypt->encode("reviewer_account") . "& error=$error ");
                                        }
										    //header("Location:index.php?page=" . $crypt->encode("reviewer_account") . "& error=$error ");
                                            
                                    }
                                    ?>
                                    <form role="form" action="" method="post">
									<div class="form-group">
                                            <label>Enter First Name:</label>
                                            <input type="text" name="first_name"class="form-control" required>
                                    </div>
									<div class="form-group">
                                            <label>Enter Last Name:</label>
                                            <input type="text" name="last_name"class="form-control" required>
                                        </div>
									<div class="form-group">
                                            <label>Select Gender:</label>
                                            <select name="gender"class="form-control" required>
                                                <option value="">Choose</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
										
									
									<div class="form-group">
                                            <label>Enter Phone Number:</label>
                                            <input type="text" name="phone_number"class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Select Research Discipline:</label>
                                            <select name="research_discipline"class="form-control" required>
                                                <option value="">Choose</option>
                                                <option value="Agriculture and Food Sciences">Agriculture and Food Sciences</option>
                                                <option value="Arts and Design">Arts and Design</option>
                                                <option value="Biotechnology">Biotechnology</option>
                                                <option value="Business and Economics">Business and Economics</option>
                                                <option value="Communication and Media Studies">Communication and Media Studies</option>
												<option value="Cultural Studies">Cultural Studies</option>
												<option value="Education">Education</option>
												<option value="Energy and Sustainability">Energy and Sustainability</option>
												<option value="Engineering">Engineering</option>
												<option value="Environmental Studies">Environmental Studies</option>
												<option value="Health Sciences">Health Sciences</option>
												<option value="Humanities">Humanities</option>
												<option value="Information Technology">Information Technology</option>
												<option value="Law and Legal Studies">Law and Legal Studies</option>
												<option value="Mathematics and Statistics">Mathematics and Statistics</option>
												<option value="Public Policy and Administration">Public Policy and Administration</option>
												<option value="Biological Science">Biological Science</option>
												<option value="Physical Science">Physical Science</option>
												<option value="Social Sciences">Social Sciences</option>
												<option value="Urban and Regional Planning">Urban and Regional Planning</option>

                                            </select>
                                        </div>

                                        
                                        <div class="form-group">
                                            <label>Enter Email Address:</label>
                                            <input type="email" name="email_address"class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Enter  password:</label>
                                            <input type="text" name="pass"class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Confirm new Password:</label>
                                            <input type="password" name="confirmpass" class="form-control" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary" name="new_user_btn" value="new_user_btn" onclick="">Create Account</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Registered Reviewers
                                </div>
                                <div class="panel-body">
                                    <?php
                                    //action=remove_account&user_id
                                    if (isset($_GET['action']) && $_GET['action'] == 'remove_account' && $_GET['user_id'] != "") {
                                        $user_id = $_GET['user_id'];
                                        DB::getInstance()->update('account', $user_id, array('Status' => 0), 'User_Id');
                                        DB::getInstance()->update('sponsor', $user_id, array('User_Id' => NULL), 'User_Id');
                                        Redirect::to('index.php?page=' . $crypt->encode("add_account"));
                                    }
									$role = "Reviewer";
                                    $queryusers = "SELECT s.*,a.* FROM staff s, account a WHERE s.status=1  AND a.user_role ='$role' AND a.System_user_id = s.System_user_id";
                                    if (DB::getInstance()->checkRows($queryusers)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <td>Names</td>
                                                    <td>Contact</td>
													<td>Email</td>
                                                    <td>Discipline</td>
                                                    <td>Action</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $user_list = DB::getInstance()->query($queryusers);
                                                $no = 0;
                                                foreach ($user_list->results() as $list) {
                                                    $no++;
                                                     ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
                                                        <td><?php echo $list->Fname .' '.$list->Lname; ?></td>
                                                        <td><?php echo $list->contact; ?></td>
                                                        <td><?php echo $list->email; ?></td>
														<td><?php echo $list->research_discipline; ?></td>
                                                        <td></td>
                                                    </tr>
                                        <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        echo'<h4 style="color:red">No Reviewer registered</h4>';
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
