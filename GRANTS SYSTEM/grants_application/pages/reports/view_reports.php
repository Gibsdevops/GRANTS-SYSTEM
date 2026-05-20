<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Report'; ?></title>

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
                      <div class="col-lg-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                 Reports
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
                                        $headingTitle = $district_name. " RECEIVED/EXPECTED REPORT LIST";
										    
										$array_sent = $crypt->encode(serialize(array($queryreports, $headingTitle)));
                                        ?>
                                        <div class="actions panel_actions pull-right">
                                            <form target="_blank" action="index.php?page=<?php echo $crypt->encode("my_report_list") . "&type=" . $crypt->encode("download_report_list") . "&data_sent=" . $array_sent; ?>" method="POST">
                                                    
                                            <button class="btn btn-info btn-xs"><i class="fa fa-download"></i> Download list pdf</button>
                                        </form>
                                        </div>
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
                                                        $fname =  DB::getInstance()->displayTableColumnValue($source, 'Fname');
                                                        $lname =  DB::getInstance()->displayTableColumnValue($source, 'Lname');
                                                        echo $fname .' '.$lname;
                                                        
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
                                                           <?php } else if($list->Status == "2"){ ?>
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
