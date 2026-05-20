<?php if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('proposal_data'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $proposal_id = $array_sent[0];
    //$headingTitle = $array_sent[1];

	?>
<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Proposal submission'; ?></title>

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
                    <div class="col-sm-8">
                        <h2><strong>Proposal Application Form</strong></h2>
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

                            <div class="panel panel-info">
                                
                                <div class="panel-body">
                                    <ul class="nav nav-pills">
                                        <li class="active"><a href="#new" data-toggle="tab">Fill the form below</a></li>
                                    </ul>
                                    <br/>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="new">
                                            <div class="row">
                                                <?php
                                                $querydata = "SELECT * FROM proposal WHERE proposal_id = '$proposal_id'";
                                                 if (DB::getInstance()->checkRows($querydata)) {?>
                                            </div>
                                            <form role="form" action="" method="POST" enctype="multipart/form-data">
                                             <div id="add_element">
                                                <div>
												<?php
                                                      $data_list = DB::getInstance()->query($querydata);
                                                       $no = 0;
                                                       foreach ($data_list->results() as $list) {?>
													<table class="table table-responsive table-bordered table-striped">
													
														  	<tr>
                                                                <td colspan ="2">
                                                                    <div class="form-group">
                                                                        <label>Title of the Research/Innovation Project:<span style="color: red;">*</span></label>
                                                                        <input type="text" value ="<?php $list->proposal_title;?>"  name="research_title" id="research_title" class="form-control" required>
                                                                    </div>
                                                                </td>
															</tr>
															
															<tr>
														
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Project summary(maximum 250 words)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="proposal_summary" name="proposal_summary" rows="7" cols="135" required oninput="checkWordSummaryCount(this)">
																		
																		</textarea>
                                                                    </div>
															</td>
															</tr>
															
															<tr>
														
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Background(maximum 500 words)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="proposal_background" name="proposal_background" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
														
															
															<tr>
															<td required colspan = "2">
                                                             <div class="form-group">
															<input type="checkbox" id="terms" name="terms" required>
															I confirm that the proposal being submited complies to the <a href="https://research.kab.ac.ug/downloads/" target="_blank">KAB Research standard proposal format</a>. <span style="color: red;">Submission of proposal which does not compy to the said proposal format is an automatic disqualification</span>  
															</div>
															</td>
															
                                                            </tr>
														
                                                               
														 </table>
													   <?php }?>
                                                    </div>
                                                </div>
                                                <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary">Submit proposal</button>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="view">
										
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
		function checkWordSummaryCount(textarea) {
            const maxWords = 250;
            const words = textarea.value.split(/\s+/).filter(word => word.length > 0);
            if (words.length > maxWords) {
                textarea.value = words.slice(0, maxWords).join(' ');
                alert("You can only enter up to 250 words.");
            }
        }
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
<?php }?>