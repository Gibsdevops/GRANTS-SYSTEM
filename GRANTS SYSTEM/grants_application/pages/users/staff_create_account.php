
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . " Create Account"; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

        <link href="css/animate.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
       
    </head>

    <body class="gray-bg">
	<div class="row banner-bg" style ="background-color: #0072BC;border-color: #FDFEFE;font-size: 17pt; color: #FDFEFE; padding: 3px; margin: 0 auto;">
    <div class="col-md-12 col-md-offset-2">
        <div class="col-md-1 text-center"></div>
        <div class="col-md-6 text-center ">KAB Fund for Innovation and Research (KAB-FIR)</p></div>
      
     </div>
    </div>
	
        <div class="loginColumns animated fadeInDown">
		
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
                    <div class="ibox-content ">
                        <img height="70" width="70" src="backgroundlogo/log1.jpg"> Fill the form to proceed

                        <?php
						
						
                        $year = date("Y");
                          if (Input::exists() && Input::get('submit_data') == "submit_data") {
                                                    //pick the member fields
                                                    $first_name = Input::get('first_name');
													$sir_name = Input::get('sir_name');
													$other_name = Input::get('other_name');
                                                    $contact = Input::get('contact');
                                                    $email_address = Input::get('email_address');
                                                    $faculty_id= Input::get('faculty_id');
													$department = Input::get('department');
													$gender = Input::get('gender');
                                                    
                                                    //Account Data
                                                    $password = SHA1(Input::get('password'));
													$confirmpassword = SHA1(Input::get('confirmpassword'));
													$role = "Staff";
                                                    
                                                    $submitted = 0;
                                                    $not_submitted = 0;
                                                    
                                                    $message = "";
                                                    $error = "";
                                                    
                                                    $username_dup = DB::getInstance()->checkRows(" SELECT * FROM account WHERE email='$email_address' ");
                                                    
                                                    if($username_dup){
                                                        
                                                        $error = "Staf email already used";
                                                        header("location:index.php?page=" . $crypt->encode("staff_create_account") . "&error=$error");
                                                        
                                                    } else{
                                                        
                                                    if ($email_address !="" && $password == $confirmpassword ) {
                                                            $insert_staff = DB::getInstance()->insert('staff', array(
                                                                'Fname' => $first_name,
																'Lname' => $sir_name,
																'Oname'=>$other_name,
																'Email'=> $email_address,
													            'contact'=>$contact,
													            'faculty_id'=> $faculty_id,
													            'Gender'=>$gender,
																'department'=>$department
																));
                                                            
                                                            if($insert_staff){
                                                              $staff_id = DB::getInstance()->getName('staff', $email_address, 'System_user_id', 'Email');  
                                                              
                                                              $query_account = DB::getInstance()->insert('account', array(
                                                                'user_role' => $role,
                                                                'username' => $email_address,
                                                                'password' =>$password,
																'email'  =>$email_address,
																'status' =>1,
            													'System_user_id'=>$staff_id,
            													'faculty_id' =>$faculty_id,
																'department'=>$department
            												     ));
                                                             if ($query_account) {
                                                                 $sender_email = "grants@kab.ac.ug";
                                                            	 $subject = "KAB Fund for Innovation and Research (KAB-FIR)";
                                                            	 $message_tosend = "Congrations! your account has been created";
                                                            	 $messageToSend = "Dear ".$first_name."\n" .$message_tosend ;
                                                            	 $headers = "From: ".$sender_email;
                                                            	 
                                                            	 mail($email_address,$subject,$messageToSend,$headers);
                                                                 
                                                                $message = "" . $first_name. " details successfully submited,continue to login page";
                                                                header("location:index.php?page=" . $crypt->encode("login") . "&message=$message");
																
                                                            } else {
                                                                $error = "There was a problem submiting your details, please try again";
                                                                header("location:index.php?page=" . $crypt->encode("staff_create_account") . "&error=$error");
                                                            }   
                                                            }
                                                        }else{
                                                            $error = "Password fields not matching";
                                                            header("location:index.php?page=" . $crypt->encode("staff_create_account") . "&error=$error");
                                                        }
                                                    
                                                    header("Location:index.php?page=" . $crypt->encode("staff_create_account") . "& message=$message& error=$error ");
                                                    
                                                }
                                                    
                                                }
                        ?>
                        
						
						<form role="form" action="" method="POST" enctype="multipart/form-data">
                                             <div id="add_element">
                                                <div>
													<table class="table table-responsive table-bordered table-striped">
													
                                                            <tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>First Name</label>
                                                                        <input type="text" name="first_name" id="first_name" class="form-control" required>
                                                                    </div>
                                                                </td>
															</tr>
															
															<tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Surname</label>
                                                                        <input type="text" name="sir_name" id="sir_name" class="form-control" required>
                                                                    </div>
                                                                </td>
															</tr>
															<tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Other Name(Optional)</label>
                                                                        <input type="text" name="other_name" id="sir_name" class="form-control">
                                                                    </div>
                                                                </td>
															</tr>
															
															<td>
                                                                   <div class="form-group">
                                                                        <label>Sex</label>
                                                                        <select name="gender" id="faculty_id_default" required class="form-control">
                                                                        <option value="">Choose</option>
																		<option value="Male">Male</option>
																		<option value="Female">Female</option>
                                                                        
                                                                    </select>
                                                                    </div>
                                                                </td>
															<tr>
															<td>
                                                                <div class="form-group">
                                                                        <label>Phone Number</label>
                                                                        <input type="text" name="contact" class="form-control" required >
                                                                 </div>
                                                            </td>
															</tr>

																
															<tr>	
																<td>
                                                                    <div class="form-group">
                                                                        <label>Faculty</label>
                                                                        <select name="faculty_id" id="faculty_id_default" required class="form-control" onchange="returnDepartments('default', this.value)">
                                                                        <option value="">Choose</option>
                                                                        <?php
																		 $facultiesList = DB::getInstance()->querySample("SELECT * FROM faculty WHERE status=1 ORDER BY name");
                                   
                                                                        foreach ($facultiesList AS $item) {
                                                                            echo '<option value="' . $item->faculty_id . '">' . $item->name . '</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    </div>
                                                                </td>
																</tr>
																
																<tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                    <label>Department</label>
																	<input type="text" name="department" id="department" class="form-control">
                                                                    </div>
                                                                </td>
                                                               </tr>
															   <tr>  
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Staff Email address</label>
                                                                        <input type="email" name="email_address" class="form-control" required>
                                                                    </div>
                                                                </td>
                                                            </tr>
															
                                                            <tr>
															
															   <td>
                                                                    <div class="form-group">
                                                                        <label>Password</label>
                                                                         <input type="password" name="password"class="form-control" required>
                                                                    </div>
                                                                </td>
                                                            </tr>
															<tr>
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
                                                <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary">Submit</button>
												 
                                            </form>
											
											   <a href="index.php?page=<?php echo $crypt->encode("login") ?>">Already have account login</a> &nbsp; &nbsp;| &nbsp;&nbsp;&nbsp;
													<a href="index.php?page=<?php echo $crypt->encode("login") ?>" style="color:red;">Cancel</a>
                       
											
                    </div>
                </div>
            </div>
            
            <hr/>
            <div class="row">
                <div class="col-md-12" style="text-align: center">
                    <a target="_blank" href="https://www.kab.ac.ug/">Kabale University</a> <strong>&copy; <?php echo date("Y") ?></strong>  All Rights Reserved
                </div>
            </div>
        </div>
		
		<script>
            function returnUserLocation(element, user_type) {
                var facultyDisabled = true;
				//(user_type === "") ? true : false;
                var departmentDisabled = true;
				//(user_type === "") ? true : false;
                $('#faculty_id_' + element).attr({'disabled': facultyDisabled});
                $('#department_id_' + element).attr({'disabled': departmentDisabled});
            }
            function returnDepartments(element,faculty_id) {
                $.ajax({
                    type: 'POST',
                    url: 'index.php?page=<?php echo $crypt->encode("ajax_data") ?>',
                    data: {returnDepartments: "returnDepartments", faculty_id: faculty_id},
                    success: function (html) {
                        $("#department_id_" + element).html(html);
                    }
                });
            }
            function autoUsernameFill(value) {
                $("#user_reg_username").val(value);
                //$("#user_reg_password").val(value);
            }
        </script>

    </body>

</html>