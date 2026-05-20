
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . " Passsword rest"; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

        <link href="css/animate.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
       
    </head>

    <body class="gray-bg">
    
        <div class="loginColumns animated fadeInDown">
            <div class="row">
                <div class="col-md-3">
                
                </div>
                <div class="col-md-6">
                    <div class="ibox-content ">
                        <h4 style="color:black">Enter the email used while creating account</h4>
                        <?php
                        if (Input::exists() && Input::get('submit_member') == "submit_member") {
                            
                            $email = Input::get('email');
                            $token = Input::get('token');
                            $user_id = DB::getInstance()->displayTableColumnValue("SELECT * FROM Staff WHERE Email ='$email' LIMIT 1", 'System_user_id');
                            $fname = DB::getInstance()->displayTableColumnValue("SELECT * FROM Staff WHERE Email ='$email'", 'Fname');
                            $lname = DB::getInstance()->displayTableColumnValue("SELECT * FROM Staff WHERE Email ='$email'", 'Lname');
                            if($user_id){
                             $account_id = DB::getInstance()->displayTableColumnValue("SELECT * FROM account WHERE System_user_id ='$user_id' LIMIT 1", 'user_Id');   
                             
                             if($account_id){
                                $update_token = DB::getInstance()->update('account', $account_id, array(
                                'password_token' => $token
								), 'user_Id');  
								
								if($update_token){
								    $sender_email = "rgprepository@kab.ac.ug";
                                    $subject = "KAB Fund for Innovation and Research (KAB-FIR)password reset";
                                    $message_tosend = "Your KAB-FIR pasword reset code is: ".$token;
                                    $messageToSend = "Dear ".$fname.' '.$lname.' ' .$message_tosend ;
                                    $headers = "From: ".$sender_email;
                                    $send_code =     mail($email,$subject,$messageToSend,$headers);
                                    if($send_code){
                                        Redirect::to('index.php?page=' . $crypt->encode("enter_token"));
                                        
                                    }
                                    
								    
								}
                             } 
                             
                            }else{
                                echo '<b style="color:red"><h5 align="center">Sorry, the provided email does not exist</h5></b>';
                            }
                            
                        }
                        ?>
                        
                        <form class="m-t" method="post" role="form" action="" style="width:300px; margin:0 auto;">
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Enter email here" name="email" required autofocus>
                            </div>
                            <input type="hidden" name="token" value="<?php echo generatePassword(); ?>">
                            <button type="submit" name="submit_member" value="submit_member" class="btn btn-primary block full-width m-b">Proceed</button>
                            <a href="index.php?page=<?php echo $crypt->encode("enter_token") ?>">Already Have a Token?</a> &nbsp; &nbsp;| &nbsp;&nbsp;&nbsp;
                            <a href="index.php?page=<?php echo $crypt->encode("login") ?>" style="color:red;">Cancel</a>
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