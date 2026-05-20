<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Report submission deadline'; ?></title>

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
                        <h2><strong>Report Submission Deadline</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Report Submission Deadline Entry Form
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
                                    $financial_year = Input::get('financial_year');
                                    $quarter = Input::get('quarter');
                                    $report_type = Input::get('report_type');
                                    $deadline = Input::get('deadline');
                                  
                                    if ($deadline != ""){
                                        
                                        $queryDup = DB::getInstance()->checkRows("select * from report_deadline where financial_year='$financial_year' AND quarter = '$quarter' AND report_type='$report_type'  and status=1");
                                            if ($queryDup) {
                                                $error = "Deadline for the selected financial year, financial quartor and report type is already set";
                                                header("Location:index.php?page=" . $crypt->encode("report_deadline") . "& error=$error ");
                                            }else{
                                                
                                                $query_insert = DB::getInstance()->insert('report_deadline', array(
                                                'deadline'=>$deadline,
                                                'financial_year'=>$financial_year,
                                                'quarter'=>$quarter,
                                                'report_type' =>$report_type
                                                )); 
                                            }
                                            if ($query_insert) {
                                                
                                                $message = "Report submission deadline successfully submited";
                                                header("location:index.php?page=" . $crypt->encode("report_deadline") . "&message=$message");
                                            } else {
                                                $error = "There was a problem while submiting report submission deadline";
                                                header("location:index.php?page=" . $crypt->encode("report_deadline") . "&error=$error");
                                            }
                                    } 
                                     Redirect::go_to("");
                                }
                                 ?>
                                    <form role="form" action="" method="post" style="margin-left:2%;">
                                                                                   
                                        <div class="form-group">
                                            <label>Financial Year</label>
                                            <select name="financial_year"  id="financial_year" class="form-control" required>
                                                <option value="">Choose...</option>
                                                    <?php
                                                    $Query = "SELECT * from financial_year WHERE status=1 AND current =1 ORDER BY id DESC";
                                                    $List = DB::getInstance()->query($Query);
                                                    foreach ($List->results() as $fy_list) {
                                                    echo '<option value="' . $fy_list->id . '">'. $fy_list->name . '</option>';
                                                     }
                                                    ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Financial Quarter</label>
                                            <select id="quarter" name="quarter" class="form-control" required>
                                            <option value="">Select..</option>
                                            <option value="1">First Quater</option>
                                            <option value="2">Second Quater</option>
                                            <option value="3">Third Quater</option>
                                            <option value="4">Forth Quater</option>
                                                              
                                        </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Report Type</label>
                                            <select name="report_type" class="form-control"  id="report_type"required>
                                                <option value="">Choose...</option>
                                                <option value="Internal">Internal</option>
                                                <option value="External">External</option>
                                                 
                                         </select>
                                        </div>
                                        
                                        <div class="form-group">
                                        <label>Deadline</label>
                                            <input type="date" name="deadline" class="form-control" required>
                                                 
                                         </select>
                                        </div>
                                        
                                        
                                        <div class="control-group form-group" style="width:30%;">
                                            <div id="success"></div>
                                            <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary" onclick="">Schedule</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Scheduled report submission deadline
                                </div>
    
                                <div class="panel-body">
                                    <?php
                                    //action=remove_account&user_id
                                    
                                    if (Input::exists() && Input::get('update_btn') == "update_btn") {
                                                $deadline_id = Input::get('deadline_id');
                                                $deadline = Input::get('deadline');
                                            
                                           $update_query =  DB::getInstance()->update('report_deadline', $deadline_id, array(
                                                    'deadline'=>$deadline
                                                    ), 'deadline_id');
                                                    
                                          if($update_query) {
                                              
                                           $message = "Submission deadline updated successful";
                                           header("location:index.php?page=" . $crypt->encode("report_deadline") . "&message=$message");
                                          
                                            }
                                            Redirect::go_to("");
                                        }
                                        
                                     if (Input::exists() && Input::get('delete_btn') == "delete_btn") {
                                                $deadline_id = Input::get('deadline_id');
                                            
                                           $update_query =  DB::getInstance()->update('report_deadline',$deadline_id, array(
                                                    'status'=>0
                                                    ), 'deadline_id');
                                          
                                           
                                          if($update_query){
                                              $message = "Submission scheduled deleted successful";
                                           header("location:index.php?page=" . $crypt->encode("report_deadline") . "&message=$message");
                                          }
                                          
                                           Redirect::go_to("");     
                                     }
                                     
                                    
                                    $queryList = "SELECT * FROM report_deadline WHERE status = 1 ORDER BY deadline_id DESC";
                                    if (DB::getInstance()->checkRows($queryList)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <td>Report Type</td>
                                                    <td>Financial Year</td>
                                                    <td>Financial Quarter</td>
                                                    <td>Deadline</td>
                                                    <td>Action</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $deadline_list = DB::getInstance()->query($queryList);
                                                $no = 0;
                                                foreach ($deadline_list->results() as $list) {
                                                    $no++;
                                                  ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
                                                        <td><?php echo $list->report_type ; ?></td>
                                                        <td><?php 
                                                        $year_id = $list->financial_year;
                                                        
                                                        echo DB::getInstance()->displayTableColumnValue("SELECT * FROM financial_year WHERE id = '$year_id'", 'name');
                                                         ?></td>
                                                         <td><?php 
                                                         $quarter = $list->quarter;
                                                         if($quarter ==1){
                                                             echo "First Quarter";
                                                             
                                                         }else if($quarter ==2){
                                                             echo "Second Quarter";
                                                         }else if($quarter ==3){
                                                             echo "Third Quarter";
                                                         }else if($quarter ==4){
                                                             echo "Forth Quarter";
                                                         }
                                                         ?></td>
                                                        <td>
                                                         <?php echo $list->deadline ?>
                                                        </td>
                                                        
                                                           <td> 
                                                           <div class="actions">
                                                                <div class="btn-group">
																
																<a class="btn btn-default btn-xs" href="#"  class="btn blue dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                                                                <i class="fa fa-cogs"></i> More <i class="fa fa-angle-down"></i>
                                                                </a>
																<ul class="dropdown-menu bottom-up pull-right">
															    <li>
																<a data-toggle="modal" href="#update-modal-form<?php echo $list->deadline_id; ?>">
                                                                <i class="fa fa-adn"></i>Edit
                                                                </a>
																</li>
															   
															   <li>
                                                               <a data-toggle="modal" href="#delete-modal-form<?php echo $list->deadline_id; ?>">
                                                               <i style =" color:red;" class="fa fa-trash-o"></i>Delete
                                                               </a>
                                                               </li>
                                                               </ul>
                                                               </div>
                                                               </div>
																
                                                          </td>
                                                    </tr>
                                                    
                                                    
                                                    <div class="modal fade bs-modal-md" id="update-modal-form<?php echo $list->deadline_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST" enctype="multipart/form-data">
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading"> 
                                                                                 Editing Report submission deadline
                                                                            </h4>
                                                                        </div>
                                                                        <input type="hidden" id="deadline_id" value="<?php echo $list->deadline_id ?>" name="deadline_id">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-12 col-md-lg-4 col-sm-4">
                                                                                    
                                                                                    <div class="form-group">
                                                                                        <label>Deadline</label>
                                                                                        <input type="date" value ="<?php echo $list->deadline; ?>" name="deadline" id="deadline" class="form-control" required>
                                                                                    </div>  
                                                                                </div>
                                                                               
                                                                              </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-4 col-md-lg-4 col-sm-4"></div>
                                                                            <div class="col-md-6 col-md-lg-6 col-sm-6 pull-right">
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-success pull-right" name="update_btn" value="update_btn">Update</button>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        
                                                        <div class="modal fade bs-modal-md" id="delete-modal-form<?php echo $list->deadline_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" >
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form role="form" action="" method="POST" >
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading"> 
                                                                                 Delete scheduled report
                                                                            </h4>
                                                                        </div>
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                            <h4 class="modal-title " id="pupil_heading" style="color:red"> 
                                                                                 Note: Deleting action can not be reversed
                                                                            </h4>
                                                                        </div>
                                                                        <input type="hidden" id="meeting_id" value="<?php echo $list->deadline_id ?>" name="deadline_id">
                                                                        <div class="row">
                                                                            <div class="modal-body">
                                                                                <div class="col-md-12 col-md-lg-4 col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <input type="Checkbox"  required>Confirm your action
                                                                                        <input type="hidden" value="<?php echo $list->deadline_id; ?>" id="deadline_id" name="deadline_id" class="form-control" >
                                                                                    </div>    
                                                                                </div>
                                                                               
                                                                              </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-4 col-md-lg-4 col-sm-4"></div>
                                                                            <div class="col-md-6 col-md-lg-6 col-sm-6 pull-right">
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-success pull-right" name="delete_btn" value="delete_btn">Delete</button>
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
                                        echo'<h4 style="color:red">No scheduled report submission deadline</h4>';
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
