<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Update Account'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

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
                        <h2><strong>Account Update</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="ibox float-e-margins">
                                <div class="ibox-content">
                                    <?php
                                    if (isset($_GET['error'])) {
                                        $error = $_GET['error'];
                                        echo "<h5 style='color:red;'><center>" . $error . "</center></h5>";
                                    }
                                    if (isset($_GET['message'])) {
                                        $message = $_GET['message'];
                                        echo "<h4 style='color:blue;'><center>" . $message . "</center></h4>";
                                    }
                                    if (Input::exists()) {
                                        $user = Input::get('user');
                                        $oldpass = md5(Input::get('pass'));
                                        $newpass = md5(Input::get('newpass'));
                                        $confirmpass = SHA1(Input::get('confirmpass'));
                                        if ($newpass == $confirmpass) {
                                            $query1 = DB::getInstance()->checkRows("select * from account where  username='$user'");
                                            if ($query1) {
                                                $query = DB::getInstance()->query("update  account set password='$newpass' where  userame='$user'");
                                                if ($query) {
                                                    $message = "The account credentials have been changed successfully";
                                                    $_SESSION['system_password']=Input::get('newpass');
                                                    header("Location:index.php?page=".$crypt->encode("update_account")."& message=$message ");
                                                } else {
                                                    $error = "error";
                                                    header("Location:index.php?page=".$crypt->encode("update_account")."&error=$error ");
                                                }
                                            } else {
                                                $error = "wrong old password";
                                                header("Location:index.php?page=".$crypt->encode("update_account")."&error=$error ");
                                            }
                                        } else {
                                            $error = "password combination do not match";
                                            header("Location:index.php?page=".$crypt->encode("update_account")."&error=$error ");
                                        }
                                    }
                                    ?>
                                    <form role="form" action="" method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Username:</label>
                                            <input type="text" value="<?php echo $_SESSION['system_username'];?>" readonly name="user"class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Enter old password</label>
                                            <input type="password" name="pass"class="form-control" required>

                                        </div>

                                        <div class="form-group">
                                            <label>Enter new Password</label>
                                            <input type="password" name="newpass" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Confirm new Password</label>
                                            <input type="password" name="confirmpass" class="form-control" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary" onclick="">Edit account</button>


                                    </form>

                                </div>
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

        <!-- Custom and plugin javascript -->
        <script src="js/inspinia.js"></script>
        <script src="js/plugins/pace/pace.min.js"></script>


        <script>
            $(document).ready(function () {
                /* Init DataTables */
                var oTable = $('#editable').dataTable();
            });
        </script>
    </body>
</html>
