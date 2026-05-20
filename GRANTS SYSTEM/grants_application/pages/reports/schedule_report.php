<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Schedule Report'; ?></title>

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
                        <h2><strong>Reports</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Report scheduling Form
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
                                    if (Input::exists()&&Input::get("schedule_report_btn")=="schedule_report_btn") {
                                        $from=(Input::get('user_id')!='')?Input::get('user_id'):NULL;
										$description = Input::get('description');
                                        $expected_date = Input::get('expected_date');
                                        $expected_time = Input::get("expected_time");
                                        $report_type = Input::get('report_type');
                                        $Year = date('Y');
                                        $logged_user = $_SESSION['system_user_id'];
                                        $quoter = Input::get('quoter');
                                        $financial_year = Input::get('financial_year');
                                        $district_id = $_SESSION['system_district_id'];
                                        
                                        if ($description !="" ) {
                                            $query = DB::getInstance()->insert('ReportManagement', array(
                                                    'Name' => $description,
                                                    'Expected_Date' => $expected_date,
                                                    'Year' => $Year,
                                                    'Expected_Time' =>$expected_time,
													'Type'  =>$report_type,
													'Source' =>$from,
													'user_id'=>$logged_user,
													'quoter'=>$quoter,
													'financial_year'=>$financial_year,
													'district_id'=>$$district_id
											));
                                                if ($query) {
                                                    $message = "A report expected on " . $expected_date . " at " . $expected_time . " has been scheduled";
                                                    header("Location:index.php?page=" . $crypt->encode("schedule_report") . "& message=$message ");
                                                } else {
                                                    $error = "There is an error!";
                                                    header("Location:index.php?page=" . $crypt->encode("schedule_report") . "& error=$error ");
                                                }
                                            
                                        } 
                                        
                                        //header("location:index.php?page=" . $crypt->encode("schedule_report") . "&error=$error");
                                    }
                                    ?>
                                    <form role="form" action="" method="post">
									<div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="description" id="description" class="form-control" required> 
                                    </div>

                                        <div class="form-group">
                                            <label>Expected Date</label>
                                            <input type="date" name="expected_date" id="expected_date" class="form-control" required> 
                                        </div>

                                        <div id="sponsor_id"></div>
                                        <div class="form-group">
                                            <label>Expected Time</label>
                                            <input type="time" name="expected_time"class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Report Type</label>
                                            <input type="text" name="report_type"class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                             <label>Financial year</label>
                                                <select name="financial_year" class="form-control"  id="financial_year"required>
                                                    <option value="">Choose...</option>
                                                       <?php
                                                        $districtQuery = "SELECT * FROM financial_year WHERE status=1 ORDER BY id DESC";
                                                        $List = DB::getInstance()->query($districtQuery);
                                                        foreach ($List->results() as $data_list) {
                                                        echo '<option value="' . $data_list->id . '">'. $data_list->name . '</option>';
                                                        }
                                                        ?>
                                            </select>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label>Quarter</label>
                                            <select name="quoter" class="form-control"  id="quoter"required>
                                            <option value="">Choose...</option>
                                            <option value="1">First quarter</option>
                                            <option value="2">Second quarter</option>
                                            <option value="3">Third quarter</option>
                                            <option value="4">Forth quarter</option> 
                                            </select>
                                            </div>
                                        <div class="form-group">
                                            <label>From(Source)</label>
                                            <select name="user_id" class="form-control"  id="user_id"required>
                                                        <option value="">Choose...</option>
                                                         <?php
                                                        $district_id = $_SESSION['system_district_id'];
                                                        $queryadmin = "select s.*, a.user_Id from Staff s, account a WHERE a.System_user_id = s.System_user_id AND a.district_id ='$district_id' AND  s.district_id = '$district_id' ORDER BY s.System_user_id DESC";
                                                        $UserList = DB::getInstance()->query($queryadmin);
                                                        foreach ($UserList->results() as $list) {
                                                        echo '<option value="' . $list->user_Id . '">'. $list->Fname .' ' .$list->Fname .'</option>';
                                                         }
                                                        ?>
                                        </select> 
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary" name="schedule_report_btn" value="schedule_report_btn" onclick="">SCHEDULE REPORT</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Pending reports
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
                                    
                                    $logged_user = $_SESSION['system_user_id'];
                                    $queryreports = "SELECT * FROM ReportManagement WHERE user_id='$logged_user' AND Status = 0";
                                    if (DB::getInstance()->checkRows($queryreports)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <td>Description</td>
                                                    <td>Expected Date</td>
                                                    <td>Expected Time</td>
                                                    <td>From/Source</td>
                                                    <td>Status</td>
                                                    <td>Action</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $report_list = DB::getInstance()->query($queryreports);
                                                $no = 0;
                                                foreach ($report_list->results() as $list) {
                                                    $no++;
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
                                                        <td><?php echo $list->Name ?></td>
                                                        <td><?php echo $list->Expected_Date; ?></td>
                                                        <td><?php echo $list->Expected_Time; ?></td>
                                                        <td><?php 
                                                        $user_id = $list->Source;
                                                        $source = "select s.* from Staff s, account a WHERE a.user_Id = '$user_id' AND s.System_user_id = a.System_user_id";
                                                        echo DB::getInstance()->displayTableColumnValue($source, 'Fname');
                                                        
                                                        ?></td>
                                                        <td>
                                                            <?php if($list->Status == "0"){
                                                                    echo  '<p style="margin:4px; color:red;">Not recevied</p>';
                                                                }else if($list->Status == "1"){
                                                                    echo '<p style="margin:4px; color:blue;">Approve</p>';
                                                                } else if($list->Status == "2"){
                                                                    echo '<p style="margin:4px; color:green;">Received</p>';
                                                                }?>
                                                        </td>
                                                        <td>
                                                            <div class="actions">
                                                                <div class="btn-group">
																
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> Action <i class="fa fa-angle-down"></i>
                                                                </a>
                                                            <ul class="dropdown-menu bottom-up pull-right">
                                                             <?php if($list->Status == "0"){?>  
                                                            <li>
                                                            <a data-toggle="modal" style="color:blue;" href="#edit-modal-form<?php echo $list->id ?>">
                                                                                                <i class="fa fa-adn"></i>Send reminder
                                                           </a>
                                                           </li>
                                                           <?php } else if($list->Status == "1"){ ?>
                                                            <li>
                                                            <a data-toggle="modal" style="color:green;" href="#<?php echo $list->id ?>">
                                                                <i class="fa fa-adn"></i>Approve
                                                           </a>
                                                           </li>
                                                           <?php }else if($list->Status == "2"){ ?>
                                                            <li>
                                                            <a data-toggle="modal" style="color:blue;" href="#<?php echo $list->id ?>">
                                                                <i class="fa fa-adn"></i>Dowload
                                                           </a>
                                                           </li> 
                                                           <?php }?>
                                                           
                                                           </ul>
                                                           </div>
                                                           </div>
                                                        </td>
                                                    </tr>
                                                           
                                                        
                                                        <div class="modal fade bs-modal-md" id="edit-modal-form<?php echo $list->id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="width:600px; margin:0 auto;">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST">
                                                                    <input type="hidden" id="receiver" value="<?php echo $user_id; ?>" name="receiver">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-8 col-md-lg-8 col-sm-8">
                                                                                    <div class="form-group">
                                                                                        <label>Type message</label>
                                                                                        <input type="text" value="<?php echo $data->Fname; ?>" name="efname" id="efname" class="form-control" required>
                                                                                    </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary pull-right" name="editmemberinfo" value="editmemberinfo">SEND MESSAGE</button>
                                                                                </div>
                                                                                    
                                                                               </div>
                                                                              
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        
                                        <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        echo'<h4 style="color:red">No reports</h4>';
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
                                                                data: 'user_type_admin=' + user_type,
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
