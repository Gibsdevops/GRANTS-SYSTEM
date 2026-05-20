
<html lang="en">
<?php
$token = $_GET["token"];
?>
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
                        <h2 style="text-align: center;text-transform: uppercase">Password Reset</h2>
                        <?php
                        if (Input::exists() && Input::get('submit_member') == "submit_member") {
                            
                            $new_password = SHA1(Input::get('new_password'));
                            $confirm_password = SHA1(Input::get('confirm_password'));
                             if($new_password == $confirm_password){
                                 
                                $password_reset = DB::getInstance()->update('account', $token, array(
                                'password' => $new_password
								), 'password_token');  
								
								if($password_reset){
								    
                                $clear_token = DB::getInstance()->update('account', $token, array(
                                'password_token' => ""
								), 'password_token');
								
								
                               echo '<b style="color:green"><h5 align="center">Your password has been successfully updated</h5></b>';
                                    
								}else{
								    echo '<b style="color:red"><h5 align="center">Your password reset failed! Try again</h5></b>';
								}
                             } else{
                                echo '<b style="color:red"><h5 align="center">Password fields do not match</h5></b>';
                            }
                             
                            
                        }
                        ?>
                        
                        <form class="m-t" method="post" role="form" action="" style="width:300px; margin:0 auto;">
                            <div class="form-group">
                                <lable>Enter new password</lable>
                                <input type="password" class="form-control"  name="new_password" required >
                            </div>
                            <div class="form-group">
                                <lable>Confirm password</lable>
                                <input type="password" class="form-control" name="confirm_password" required >
                            </div>
                            <button type="submit" name="submit_member" value="submit_member" class="btn btn-primary block full-width m-b">Reset password</button>
                            <a href="index.php?page=<?php echo $crypt->encode("login") ?>" style="color:green;">Click here to login</a>
                        </form>
                    </div>
                </div>
            </div>
            
            <hr/>
            <div class="row">
                <div class="col-md-12" style="text-align: center">
                    <a target="_blank" href="https://molg.go.ug/"> MoLG</a>lgpac<strong>&copy; <?php echo date("Y") ?></strong>  All Rights Reserved
                </div>
            </div>
        </div>

    </body>

</html>