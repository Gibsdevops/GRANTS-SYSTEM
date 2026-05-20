<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'System settings'; ?></title>


        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

        <link href="css/plugins/iCheck/custom.css" rel="stylesheet">

        <link href="css/plugins/chosen/chosen.css" rel="stylesheet">

        <link href="css/plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet">

        <link href="css/plugins/cropper/cropper.min.css" rel="stylesheet">

        <link href="css/plugins/switchery/switchery.css" rel="stylesheet">

        <link href="css/plugins/jasny/jasny-bootstrap.min.css" rel="stylesheet">

        <link href="css/plugins/nouslider/jquery.nouislider.css" rel="stylesheet">

        <link href="css/plugins/datapicker/datepicker3.css" rel="stylesheet">

        <link href="css/plugins/ionRangeSlider/ion.rangeSlider.css" rel="stylesheet">
        <link href="css/plugins/ionRangeSlider/ion.rangeSlider.skinFlat.css" rel="stylesheet">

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
                        <h2><strong>System details Settings</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">Entry form</div>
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
                                    $name = Input::get('System_Name');
                                    $system_id = Input::get('System_Setting_Id');
                                    $address = strtoupper(Input::get('Address'));
                                    $Email = strtolower(Input::get('Email'));
                                    $phone = $phone1 = Input::get('phone1');
                                    if (Input::get('phone2') != "") {
                                        $phone .= '/' . Input::get('phone2');
                                    }

                                    $year = date("Y");

                                    if (DB::getInstance()->checkRows("select * from System_setting")) {
                                        $executeQuery = DB::getInstance()->update("System_setting", $system_id, array(
                                            "System_Name" => $name,
                                            "Address" => $address,
                                            "Email" => $Email,
                                            "Phone" => $phone,
											), "System_Setting_Id");
                                    } 
	                                if ($executeQuery) {
                                        $message = "" . $name . " details successfully updated";
                                        header("location:index.php?page=" . $crypt->encode("document_appearance") . "&message=$message");
                                    } else {
                                        $error = "There was a problem while updating system details";
                                        header("location:index.php?page=" . $crypt->encode("document_appearance") . "&error=$error");
                                    }
                                }
                                $queryDup = 'select * from System_setting LIMIT 1';
                                $settingsList = DB::getInstance()->querySample($queryDup);
                                foreach ($settingsList AS $data) {
                                    
                                }
                                ?>
                                <div class="panel-body">
                                    <form role="form" action="" method="post" style="margin-left:2%;"enctype="multipart/form-data">
                                         <div class="hidden">
                                            <label>System Name</label>
                                            <input type="text" class="form-control" name="System_Setting_Id" value="<?php echo $data->System_Setting_Id ?>" required>
                                        </div>      
                                        
                                        <div class="form-group">
                                            <label>System Name</label>
                                            <input type="text" class="form-control" name="System_Name" value="<?php echo $data->System_Name ?>" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Address</label>
                                            <input type="text" class="form-control" name="Address" value="<?php echo $data->Address ?>" placeholder="hint: Workers House" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control" value="<?php echo $data->Email ?>" name="Email" required placeholder="hint: support@example.com">
                                        </div>
                                        <?php $phone_numbers = explode("/", $data->Phone); ?>
                                        <div class="form-group">
                                            <label>First Phone No:</label>
                                            <input class="form-control" type="text" name="phone1" pattern="(\+256|0)[1-9][0-9]{8}" value="<?php echo $phone_numbers[0]; ?>" placeholder="hint: 0711678990"required />
                                        </div>
                                        <div class="form-group">
                                            <label>Second Phone No:</label>
                                            <input class="form-control" type="text" name="phone2" pattern="(\+256|0)[1-9][0-9]{8}" value="<?php echo $phone_numbers[1]; ?>" placeholder="hint: 0789000000" />
                                        </div>
                                        
                                        <div class="control-group form-group" style="width:30%;">
                                            <div id="success"></div>
                                            <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary" onclick="">Submit information</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                     </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>

                <!--Footer-->
                <?php include_once 'includes/footer.php'; ?>
            </div>
        </div>

        <!-- Mainly scripts -->
        <script src="js/jquery-2.1.1.js"></script>
        <script src="js/bootstrap.min.js"></script>

        <!-- Custom and plugin javascript -->
        <script src="js/inspinia.js"></script>
        <script src="js/plugins/pace/pace.min.js"></script>
        <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

        <!-- Chosen -->
        <script src="js/plugins/chosen/chosen.jquery.js"></script>

        <!-- JSKnob -->
        <script src="js/plugins/jsKnob/jquery.knob.js"></script>

        <!-- Input Mask-->
        <script src="js/plugins/jasny/jasny-bootstrap.min.js"></script>

        <!-- Data picker -->
        <script src="js/plugins/datapicker/bootstrap-datepicker.js"></script>

        <!-- NouSlider -->
        <script src="js/plugins/nouslider/jquery.nouislider.min.js"></script>

        <!-- Switchery -->
        <script src="js/plugins/switchery/switchery.js"></script>

        <!-- MENU -->
        <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>

        <script>
                                                $(document).ready(function () {
                                                    /* Init DataTables */
                                                    var oTable = $('#editable').dataTable();
                                                });
        </script>
        <script>
            function readURL(input) {
                var name = input.name;
                var fsize = $('#' + input.id)[0].files[0].size;
                if (fsize > 200000) {
                    alert('The image size is very big\nPlease select another image');
                    //document.getElementById('#i_file').value='';
                    $('#' + name + '_div').html('<input type="file" id="' + input.id + '" name="' + name + '" accept="image/gif, image/jpeg, image/png" onchange="readURL(this);"/><img style="width:10%;"id="' + name + '_image" src="logo/mubs.jpg" class="form-control" alt=""/><br/><br/><p style="color:blue">Upload a clear file.</p>');
                } else {
                    if (input.files && input.files[0]) {

                        var reader = new FileReader();

                        reader.onload = function (e) {
                            $('#' + name + '_image')
                                    .attr('src', e.target.result)
                                    .width(50)
                                    .height(50);
                        };

                        reader.readAsDataURL(input.files[0]);
                    }
                }
            }

        </script>
    </body>
</html>
