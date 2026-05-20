<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Document upload'; ?></title>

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
                        <h2><strong>Document Upload</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Document upload
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <?php
                               

                                if (isset($_GET['error'])) {
                                    $error = $_GET['error'];
                                    echo "<h6 style='color:red;'><center>" . $error . "</center></h6>";
                                }
                                if (isset($_GET['message'])) {
                                    $message = $_GET['message'];
                                    echo "<h6 style='color:blue;'><center>" . $message . "</center></h6>";
                                }
                                if (Input::exists() && Input::get("submit_data") != "") {
                                
                                    $user_manual = ($_FILES['user_manual']['name']);
                                    $tmp_name = $_FILES["user_manual"]["tmp_name"];
                                    $type = Input::get('type');
                                    
                                    if ($user_manual != "") {
                                    $manual_name_array = explode(".", $user_manual);
                                    $member_fname = $type;
                                    $last_member_id = DB::getInstance()->displayTableColumnValue("SELECT * FROM UserManual ORDER BY id DESC LIMIT 1", "id");
                                    $number = $last_member_id + 1;
                                    $year = date("Y");
                                    $regno = $year."_". $number;
                                    
                                    $destination = strtoupper($member_fname) . '_' . str_replace("/", "", $regno) . '.' . end($manual_name_array);

                                    $target_dir = "manual/";
                                    $target_file = $target_dir . basename($destination);
                                   $photo_upoaded =  move_uploaded_file($tmp_name, $target_file);
                                    
                                    if($photo_upoaded){
                                        
                                    $query = "insert into UserManual (Manual) values ('$destination')";
                                    $executeQuery = DB::getInstance()->query($query);
                                    
                                    if ($executeQuery) {
                                                $message = " User manual successfully submited";
                                                header("location:index.php?page=" . $crypt->encode("user_manual") . "&message=$message");
                                            } else {
                                                $error = "There was a problem while uploading user manual";
                                                header("location:index.php?page=" . $crypt->encode("user_manual") . "&error=$error");
                                            }
                                            
                                    }else{
                                        $error = "There was a problem while uploading user manual";
                                                header("location:index.php?page=" . $crypt->encode("user_manual") . "&error=$error");
                                        
                                    }
                                    
                                    
                                    }
                                    
                                }
                                
                                ?>
                                    <form role="form" action="" method="post" style="margin-left:2%;" enctype="multipart/form-data">
                                                                                   
                                        <div class="form-group">
                                        <label>Upload file</label>
                                        <input type='file' class="form-control" id="i_file" name="user_manual"  required accept=".pdf" onchange="readURL(this);"/>
                                        </div>
                                        <div class="form-group">
                                        <label>Document type</label>
                                        <select id="type" name="type" class="form-control" required>
                                                  <option value="">Select..</option>
                                                  <option value="USER_MANUAL">User manual</option>
                                                  <option value="REGULATIONS">Regulations </option>
                                                              
                                                </select>
                                        </div>
                                        <div class="control-group form-group" style="width:30%;">
                                            <div id="success"></div>
                                            <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary" onclick="">UPLOAD MANUAL</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Uploads 
                                </div>
    
                                <div class="panel-body">
                                    <?php
                                    if (isset($_GET['action']) && $_GET['action'] == 'remove_account' && $_GET['user_id'] != "") {
                                        $user_id = $_GET['user_id'];
                                        DB::getInstance()->update('account', $user_id, array('Status' => 0), 'User_Id');
                                        DB::getInstance()->update('sponsor', $user_id, array('User_Id' => NULL), 'User_Id');
                                        Redirect::to('index.php?page=' . $crypt->encode("add_account"));
                                    }
                                    $querydistrict = "SELECT * from UserManual ORDER BY Date ASC ";
                                    if (DB::getInstance()->checkRows($querydistrict)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <td>Manual</td>
                                                    <td>Uploaded on</td>
                                                    <td>Action</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $user_list = DB::getInstance()->query($querydistrict);
                                                $no = 0;
                                                foreach ($user_list->results() as $list) {
                                                    $no++;
                                                  ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
                                                        <td><?php echo $list->Manual?></td>
                                                        <td><?php echo $list->Date?></td>
                                                        <td><a style='margin:4px; color:blue;' class='label label-primary' href='manual/<?php echo $list->Manual;?>' target="_blank"><i class='fa fa-download'></i> DOWNLOAD</a>
                                                        </td>
                                                    </tr>
                                        <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        echo'<h4 style="color:red">No Uploaded user manual</h4>';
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
