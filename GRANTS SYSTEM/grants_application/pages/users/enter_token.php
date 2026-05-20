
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
                        <h3 style="color:black;">Check your email, a password reset toke has been sent</h3>
                        <?php
                        if (Input::exists() && Input::get('submit_member') == "submit_member") {
                            
                            $token = Input::get('token');
                            $token_fetched = DB::getInstance()->displayTableColumnValue("SELECT * FROM account WHERE password_token ='$token' LIMIT 1", 'password_token');
                            
                            if($token_fetched ==$token){
                               
                             Redirect::to('index.php?page=' . $crypt->encode("enter_new_password").'&token=' .$token_fetched);
                                  
                             }else{
                                echo '<b style="color:red"><h5 align="center">Sorry, the provided token does not exist</h5></b>';
                            }
                            
                        }
                        ?>
                        
                        <form class="m-t" method="post" role="form" action="" style="width:300px; margin:0 auto;">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Enter token here" name="token" required >
                            </div>
                            <button type="submit" name="submit_member" value="submit_member" class="btn btn-primary block full-width m-b">Proceed</button>
                            
                            <a href="index.php?page=<?php echo $crypt->encode("forgot_password") ?>">Generate new Token</a> &nbsp; &nbsp;| &nbsp;&nbsp;&nbsp;
                            <a href="index.php?page=<?php echo $crypt->encode("login") ?>" style="color:red;">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
            
            <hr/>
            <div class="row">
                <div class="col-md-12" style="text-align: center">
                    <a target="_blank" href="https://www.kab.ac.ug/">Kabale University</a>&copy; <?php echo date("Y") ?></strong>  All Rights Reserved
                </div>
            </div>
        </div>

    </body>

</html>