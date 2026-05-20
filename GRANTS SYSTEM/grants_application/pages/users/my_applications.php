<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'My Proposal'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
        <!-- Data Tables -->
        <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.responsive.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.tableTools.min.css" rel="stylesheet">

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
                        <h2><strong>My Proposals</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <div class="row">
                        <?php
                        if (isset($_GET['error']) && $_GET['error'] != "") {
                            $error = $_GET['error'];
                            echo '<div class="alert alert-danger col-md-6"><strong>Error: </strong>' . $error . '</div>';
                        }

                        if (isset($_GET['message']) && $_GET['message'] != "") {
                            $message = $_GET['message'];
                            if (message != '') {
                                echo '<div class="alert alert-success col-md-6"><strong>Success: </strong>' . $message . '</div>';
                            }
                        }
                        ?>
                        <div class="col-md-12">

                            <!--<div class="panel panel-info">-->
                                 <div class="panel panel-primary">
                                <div class="panel-heading">
                                    Proposals
                                </div>
                                
                                <div class="panel-body">
                                    <?php
                                            $user_id = $_SESSION['system_staff_id'];
                                            $query_application = "SELECT * FROM proposal WHERE System_user_id = '$user_id'";
                                            if (DB::getInstance()->checkRows($query_application)) {
											$headingTitle ="APPLICATION LIST";
											
										    $array_sent = $crypt->encode(serialize(array($query_application, $headingTitle)));
                                        
                                             ?>
												<div class="actions panel_actions pull-right">
                                             <!-- <form target="_blank" action="index.php?page=<?php echo $crypt->encode("users_list") . "&type=" . $crypt->encode("download_users") . "&data_sent=" . $array_sent; ?>" method="POST">
                                                    
                                                    <button class="btn btn-info btn-xs"><i class="fa fa-download"></i> Download</button>
                                                </form> -->
                                                  </div>
                                                <table class="table table-bordered" id="editable">
                                                    <thead>
                                                        <tr>
															<th>#</th>
															<th>Serial No</th>
															<th>Proposal Title</th>
															<td>Type</td>
                                                            <th>Last Updated</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $fetch_application = DB::getInstance()->querySample($query_application);
                                                        $no = 0;
                                                        foreach ($fetch_application as $data) {
                                                            $no++
                                                            ?>
                                                            <tr>
                                                                <td class="center"><?php echo $no;?></td>
																<td class="center"><?php echo $data->serial_id;?></td>
															    <td class="center"><?php echo $data->proposal_title;?></td>
                                                                <td class="center"><?php echo $data->Type;?></td>
                                                                <td class="center"><?php echo $data->date_submitted;?></td>
                                                                <td class="center"><?php echo $data->proposal_status;?></td>
															    <td>
																<a style='margin:4px; color:blue;' class='fa fa-success' href='Proposals/<?php echo $data->proposal_attachment;?>' target="_blank"><i class='fa fa-download'></i>Download</a></br>
																
																<?php if($data->proposal_status == ""){?><a data-toggle="modal" href="#feedback-modal-form<?php echo $data->proposal_id; ?>">
                                                                    <i class='fa fa-pencil-square-o' style ="color:green;"></i>
																Submit review</a> <?php } ?>
																	</br>
																<a data-toggle="modal" href="#update-modal-form<?php echo $data->proposal_id; ?>">

                                                                <i style =" color:red;" class="fa fa-trash-o"></i><font color ="red">Withdraw</font></a>
                                                       
                                                                </td>
                                                                </tr>
                                                       <?php }
													   
                                                    ?>
                                                    </tbody>
                                                </table>
                                                <?php
                                            } else {
                                                echo '<h3 style="color:red;">No proposals</h3>';
                                            }
                                            ?>
                                       
                                </div>
                            </div>
                        <!--</div>-->
                    </div>

                    <!--Footer-->
                    <?php include_once 'includes/footer.php'; ?>
                </div>
            </div>
        </div>
        <!-- Mainly scripts -->
        <script src="js/jquery-2.1.1.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
        <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
        <!-- Data Tables -->
        <script src="js/plugins/dataTables/jquery.dataTables.js"></script>
        <script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
        <script src="js/plugins/dataTables/dataTables.responsive.js"></script>
        <script src="js/plugins/dataTables/dataTables.tableTools.min.js"></script>

        <!-- Custom and plugin javascript -->
        <script src="js/inspinia.js"></script>
        <script src="js/plugins/pace/pace.min.js"></script>

        <script type="text/javascript">
                                                                                                 var oTable = $('#editable').dataTable();
                                                                                            });
        </script>
		<script>
            $tr_id = 1;
            var member_id = 1;
            function add_element() {
                var row_ids = Math.round(Math.random( ) * 300000000);
                $tr_id = row_ids + 2;
                if (member_id >= 50) {
//                    var frm=document.myform;
                    alert("maximum number of pupils reached'\n\nPlease submit only 50 at a time");
//                    var checkBoxes = frm.elements['add_more[]'];
//                    
//                    for (i = 0; i < checkBoxes.length; i++) {
//                        document.getElementById(checkBoxes[i]).disabled = true;
//                        $('#' + checkBoxes[i]).html('Maximum reached');
//                    }
                } else {
                    member_id++;
                    document.getElementById('add_element').insertAdjacentHTML('beforeend',
                            '<div id="' + row_ids + '"><h2 class="header">Pupil ' + member_id + '</h2>\n\
<table class="table table-responsive table-bordered table-striped">\n\
    <tr><td><div class="form-group"><label>Student Photo:</label>\n\
                <input type="file" class="form-control" id="i_file[]" name="member_photo[]" accept="image/*" onchange="readURL(this);"/>\n\
            </div></td><td><div class="form-group">\n\
                <label>First Name:</label>\n\
                <input type="text" name="member_fname[]"class="form-control" required>\n\
            </div></td><td><div class="form-group"><label>Last Name:</label>\n\
                <input type="text" name="member_lname[]" class="form-control" required>\n\
            </div></td><td><div class="form-group"><label>Gender:</label>\n\
                <select id="member_gender" name="member_gender[]" class="form-control">\n\
                    <option value="">Select..</option>\n\
                    <option value="Female">Female</option>\n\
                    <option value="Male">Male</option>\n\
                </select></div></td><td><div class="form-group">\n\
                <label>Date Of Birth:</label>\n\
                <input type="date" name="dob[]" class="form-control" required>\n\
            </div></td></tr>\n\
\n\<tr><td><div class="form-group"><label>Scholing Type:</label>\n\
                <select class="form-control" name="schooling_type[]" required>\n\
                    <option value="">Select......</option>\n\
                    <option value="Day">Day Scholar</option>\n\
                    <option value="Boarder">Boarder</option>\n\
                </select></div></td><td><div class="form-group">\n\
                <label>HIV Status:</label>\n\
                <select name="hiv_status[]" class="form-control" required>\n\
                    <option value="">Select......</option>\n\
                    <option value="Negative">Negative</option>\n\
                    <option value="Positive" style="color: red">Positive</option>\n\
                </select></div></td><td><div class="form-group">\n\
                <label>Village:</label>\n\
                <input type="text" name="village[]" class="form-control" required>\n\
                </div></td><td><div class="form-group">\n\
                <label>Parent Status:</label>\n\
                <select id="member_gender" name="parent_status[]" class="form-control">\n\
                    <option value="">Select..</option>\n\
                    <option value="All Alive">All Alive</option>\n\
                    <option value="One Alive" style="color: red">One Alive</option>\n\
                    <option value="All Dead" style="color: red">All Dead</option>\n\
                </select></div></td><td><div class="form-group">\n\
                <label>Guardian Category:</label>\n\
                <select class="form-control" id="category"  required name="category[]">\n\
                    <option value="" >select category</option>\n\
                    <option value="parent" >Parent</option>\n\
                    <option value="guardian" >Guardian</option>\n\
                </select></div></td></tr>\n\
    <tr><td><div class="form-group">\n\
                <label>Guardian First Name:</label>\n\
                <input type="text" name="p_fname[]" class="form-control" required>\n\
            </div></td><td><div class="form-group">\n\
                <label>Guardian Last Name:</label>\n\
                <input type="text" name="p_lname[]" class="form-control" required>\n\
            </div></td><td><div class="form-group">\n\
                <label>Contact:</label>\n\
                <input type="text" name="contact[]" class="form-control" required>\n\
            </div></td><td></td><td>\n\
                <button type="button" value="' + row_ids + '" class="btn btn-danger btn-xs pull-right" onclick="delete_item(this.value);">delete</button>\n\
            <button type="button" class="btn btn-success btn-xs pull-left" id="add_more[]" onclick="add_element();">Add more</button>\n\
        </td></tr></table></div>');

                }
                populateTitles();
            }
            function delete_item(element_id) {
                member_id--;

                $('#' + element_id).html('');
                populateTitles();
            }
            function populateTitles() {
                var headings = document.getElementsByClassName('header');
                for (var i = 0; i < headings.length; i++) {
                    headings[i].textContent = "Pupil " + (i + 1);
                }
            }
        </script>
       
    </body>
</html>
