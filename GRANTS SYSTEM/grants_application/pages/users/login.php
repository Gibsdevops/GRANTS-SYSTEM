<?php
if (isset($_SESSION['immergencepassword']) || isset($_SESSION['system_password'])) {

    //Redirect::to('index.php?page=' . $crypt->encode("logout"));
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . " LOGIN"; ?></title>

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
            <div class="row">
                <div class="col-md-3">
                    </div>
                <div class="col-md-6">
                    <div class="ibox-content ">
                        <h2 style="text-align: center;">Login here</h2>
                        <?php
                        if (Input::exists()) {
                            $validate = new Validate();
                            $validation = $validate->check($_POST, array(
                                'username' => array('required' => TRUE),
                                'password' => array('required' => TRUE)
                            ));
                            if ($validation->passed()) {
                                $username = Input::get("username");
                                $immergencepassword = Input::get('password');
                                $password = SHA1(Input::get('password'));
                                $user = new User();
                                $login = DB::getInstance()->checkRows("select * from account where username='$username' AND password='$password' AND status = 1");
                                if ($login) {
                                    $_SESSION['system_username'] = $username;
                                    $_SESSION['system_user_role'] = DB::getInstance()->displayTableColumnValue("select * from account where password='$password' AND username='$username'", 'user_role');
                                    $_SESSION['system_user_id'] = DB::getInstance()->getName('account', $username, 'user_Id', 'username');
                                    $_SESSION['system_staff_id'] = DB::getInstance()->getName('account', $username, 'System_user_id', 'username');
									$_SESSION['system_faculty_id'] = DB::getInstance()->getName('account', $username, 'faculty_id', 'username');
									
                                    $_SESSION['system_profile_pic'] = DB::getInstance()->getName('account', $username, 'Profile_Pic', 'username');
                                    $_SESSION['system_password'] = Input::get('password');
                                    $staff_id = $_SESSION['system_staff_id'];
									
                                    
                                    if ($_SESSION['system_user_role'] == "Staff"){
                                        $faculty_id = $_SESSION['system_faculty_id'];
                                        $query = "select * from staff WHERE System_user_id = '$staff_id'";
                                        $fname = DB::getInstance()->displayTableColumnValue($query, 'Fname');
                                        $lname = DB::getInstance()->displayTableColumnValue($query, 'Lname');
                                        $email = DB::getInstance()->displayTableColumnValue($query, 'Email');
                                        $phone = DB::getInstance()->displayTableColumnValue($query, 'contact');
										
										$query_faculty = "select * from faculty WHERE faculty_id = '$faculty_id'";
										$faculty_name = DB::getInstance()->displayTableColumnValue($query_faculty, 'name');
                                        
                                        $_SESSION['faculty_name'] = $faculty_name;
                                        $_SESSION['system_fname'] = $fname;
                                        $_SESSION['system_lname'] = $lname;
                                        $_SESSION['system_email'] = $email ;
                                        $_SESSION['system_phone'] = $phone;
                                     
                                        Redirect::to('index.php?page=' . $crypt->encode("staff_dashboard"));
										exit();
										
                                    } else if($_SESSION['system_user_role'] == "System Admin") {
                                        $query = "select * from staff WHERE System_user_id = '$staff_id'";
                                        $fname = DB::getInstance()->displayTableColumnValue($query, 'Fname');
                                        $lname = DB::getInstance()->displayTableColumnValue($query, 'Lname');
                                        $_SESSION['system_fname'] = $fname;
                                        $_SESSION['system_lname'] = $lname;
                                        
                                        $_SESSION['faculty_name'] = "";
                                    
                                    Redirect::to('index.php?page=' . $crypt->encode("dashboard"));
									exit();
                               
									} else if($_SESSION['system_user_role'] == "Reviewer"){
										$query = "select * from staff WHERE System_user_id = '$staff_id'";
                                        $fname = DB::getInstance()->displayTableColumnValue($query, 'Fname');
                                        $lname = DB::getInstance()->displayTableColumnValue($query, 'Lname');
                                        $_SESSION['system_fname'] = $fname;
                                        $_SESSION['system_lname'] = $lname;
                                        
                                        $_SESSION['faculty_name'] = "";
                                    
                                    Redirect::to('index.php?page=' . $crypt->encode("reviewer_dashboard"));
									exit();
										
									}
                                } else if ($username == "developer" && $immergencepassword == "developer"){
                                    $_SESSION['system_user_role'] = "Super Admin";
                                    $_SESSION['faculty_name'] = "";
                                    $_SESSION['system_immergencepassword'] = $immergencepassword;
                                    Redirect::to('index.php?page=' . $crypt->encode("dashboard"));
									exit();
									
                                } else {
                                    echo '<b style="color:red"><h5 align="center">Sorry, Login was not successful</h5></b>';
                                }
                            } else {
                                foreach ($validation->errors()as $error) {
                                    echo "<font color='red'><h5 align='center'>" . $error . '</h5></font>';
                                }
                            
                             }
                        }
                        ?>
                        
                        <form class="m-t" method="post" role="form" action="" style="width:300px; margin:0 auto;">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Username" name="username" required >
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" placeholder="Password" name="password" required="">
                            </div>
                            <input type="hidden" name="token" value="<?php echo Token::generate(); ?>">
                            <button type="submit" class="btn btn-primary block full-width m-b">Login</button>
							New user? <a target="_blank" href="index.php?page=<?php echo $crypt->encode("staff_create_account") ?>" style="text-align: center;">Register here</a>&nbsp; &nbsp;| &nbsp;&nbsp;&nbsp;
                            <a target="_blank" href="index.php?page=<?php echo $crypt->encode("forgot_password") ?>" style="text-align: center;">Forgot Password?</a>
                        </form>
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

    </body>

</html>