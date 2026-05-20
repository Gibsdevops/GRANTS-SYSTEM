<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Proposals'; ?></title>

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
                    <div class="col-sm-8">
                        <h2><strong>Approved Proposals</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <!--Page content here..-->
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Approved Proposals
                                </div>
                                <div class="panel-body">
                                    <?php
                                    $recommendation = "Proposal be funded in the present form";
									$querydata = "SELECT p.*, r.*, s.Fname,s.Lname FROM proposal p, staff s, review_reports r WHERE p.proposal_status = 'Reviewed' AND r.recommendation = '$recommendation' AND p.System_user_id = s.System_user_id AND p.proposal_id = r.proposal_id";
                                    if (DB::getInstance()->checkRows($querydata)) {
                                        ?>
                                        <table class="table table-bordered table-responsive" id="editable">
                                            <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <th>Serial No</th>
													<th>Proposal Title</th>
													<td>Type</td>
													<th>PI</th>
													<th>Reviewer</th>
													<th>Reviewed On</th>
													<th>Reccomendation</th>
                                                    <th>Review Report</th>
													<th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $data_list = DB::getInstance()->query($querydata);
                                                $no = 0;
                                                foreach ($data_list->results() as $list) {
                                                    $no++;
											   $reviewer = DB::getInstance()->displayTableColumnValue($querydata, 'reviewer_id');
										
										       $query_reviewer = "select * from staff WHERE System_user_id = '$reviewer'";
										       $fname = DB::getInstance()->displayTableColumnValue($query_reviewer, 'Fname');
											   $lname = DB::getInstance()->displayTableColumnValue($query_reviewer, 'Lname');
                                                     ?>
                                                    <tr>
                                                        <td><?php echo $no;  ?></td>
														<td><?php echo $list->serial_id; ?></td>
                                                        <td><?php echo $list->proposal_title; ?></td>
                                                        <td><?php echo $list->Type; ?></td>
														<td><?php echo $list->fname .' '.$list->lname; ?></td>
														<td><?php echo $fname .' '.$lname; ?></td>
														<td><?php echo $list->reviewed_on; ?></td>
														<td><?php echo $list->recommendation; ?></td>
														 <td>
														 <a style='margin:4px; color:blue;' class='fa fa-success' href='Review_Reports/<?php echo $list->attachment;?>' target="_blank"><i class='fa fa-download'></i>Download</a>
														 </td>
														 <td></td>
														
														</tr>
                                        <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php
                                    } else {
                                        echo'<h4 style="color:red">No Data</h4>';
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
                                                                data: 'user_type=' + user_type,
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
