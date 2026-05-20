<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'News'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
        <!-- Data Tables -->
        <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.responsive.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.tableTools.min.css" rel="stylesheet">

        <link href="css/animate.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <link href="css/plugins/summernote/summernote.css" rel="stylesheet">
        <link href="css/plugins/summernote/summernote-bs3.css" rel="stylesheet">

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
                        <h2><strong>News</strong></h2>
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
                                <!--                                <div class="panel-heading">
                                                                </div>-->
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <ul class="nav nav-pills">
                                        <li class="active"><a href="#new" data-toggle="tab">News entry</a></li>
                                        <li><a href="#view" data-toggle="tab">Registered News</a></li>

                                    </ul>
                                    <br/>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="new">
                                            <div class="row">
                                                <?php
                                                if (Input::exists() && Input::get('submit_news') == "submit_news") {
                                                    //pick the pupils fields
                                                    $news_details = Input::get('news_details');
                                                    $news_headlines = Input::get('news_headlines');
                                                    $date = Input::get('news_date');
                                                    $queryDup = 'select * from news where News_Date="' . $date . '" and News_Headlines="' . $news_headlines . '"';
                                                    if (DB::getInstance()->checkRows($queryDup)) {
                                                        $error = "News already registered";
                                                    } else {
                                                        $insert_news = DB::getInstance()->insert('news', array(
                                                            'News_Date' => $date,
                                                            'News_Headlines' => $news_headlines,
                                                            'News_Details' => $news_details
                                                        ));
                                                        $message = "News have been submitted successfully";
                                                    }

                                                    header("Location:index.php?page=" . $crypt->encode("news") . "& message=$message& error=$error ");
                                                }
//                                                edit new's information
                                                if (Input::exists() && Input::get('edit_news') == "edit_news") {
                                                    //pick the pupils fields
                                                    $News_Id = Input::get('News_Id');
                                                    $news_details = Input::get('news_details');
                                                    $news_headlines = Input::get('news_headlines');
                                                    $date = Input::get('news_date');
                                                    $query_update = DB::getInstance()->update('news', $News_Id, array(
                                                        'News_Date' => $date,
                                                        'News_Headlines' => $news_headlines,
                                                        'News_Details' => $news_details), 'News_Id');
                                                    if ($query_update) {
                                                       
                                                         $message="News have been edited successfully";
                                                    } else {
                                                    $error="Error occured";
                                                    }
                                                     header("Location:index.php?page=" . $crypt->encode("news") . "& message=$message& error=$error ");
                                                
                                                        }
                                                    if (isset($_GET['news_id']) && $_GET['news_id'] != "" && $_GET['action'] == "delete_news") {
                                                        $News_Id = Input::get('news_id');
                                                            $queryDelete = DB::getInstance()->query("DELETE FROM news WHERE News_Id=$News_Id");
                                                            //Delete
                                                       
                                                        if ($queryDelete) {
                                                            $message = "News Deleted successfully";

                                                            header("Location:index.php?page=" . $crypt->encode("news") . "& message=$message ");
                                                        } else {
                                                            $error = "News not deleted";
                                                            header("Location:index.php?page=" . $crypt->encode("news") . "& error=$error ");
                                                        }
                                                    }
//                                                
                                                    ?>
                                                </div>
                                                <form action="" method="POST">
                                                    <div class="col-lg-5">
                                                        <div class="form-group">
                                                            <label>Date:</label>
                                                            <input type="date" class="form-control" value="<?php echo date("Y-m-d") ?>" name="news_date" required>   
                                                        </div>
                                                        <div class="form-group">
                                                            <label>News headlines:</label>
                                                            <input type="text" class="form-control" name="news_headlines" required>   
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group" style="overflow:scroll">
                                                            <label>News details:</label>
                                                            <textarea class="summernote" name="news_details" required >
                                                            </textarea>
                                                        </div>
                                                        <div class="control-group form-group">
                                                            <button type="submit" class="btn btn-primary" name="submit_news" value="submit_news">SUBMIT</button>
                                                        </div>
                                                    </div>


                                                </form>
                                            </div>
                                            <div class="tab-pane fade" id="view">

                                                <?php
                                                $querynews = 'select * from news  ORDER BY News_Id DESC LIMIT 10';
                                                if (DB::getInstance()->checkRows($querynews)) {
                                                    ?>
                                                    <h3>Registered News</h3>
                                                    <table class="table table-bordered" id="editable">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>News Headlines</th>
                                                                <th>News details</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $fetchnews = DB::getInstance()->querySample($querynews);
                                                            $no = 1;
                                                            foreach ($fetchnews as $newsdata) {
                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $newsdata->News_Date ?></td>
                                                                    <td class="center"><?php echo $newsdata->News_Headlines ?></td>
                                                                    <td class="center"><?php echo $newsdata->News_Details ?></td>
                                                                    <td>
                                                                        <a data-toggle='modal' class='btn btn-primary btn-xs' href='#edit-modal-form<?php echo $newsdata->News_Id; ?>'><i class='fa fa-edit '></i></a>
                                                                        <a  onclick="return confirm('are you sure you want to delete these news')" class='btn btn-danger btn-xs'  href="index.php?page=<?php echo $crypt->encode("news") ?>&action=delete_news&news_id=<?php echo $newsdata->News_Id; ?>" >Delete</a>  </td>
                                                                </tr>
                                                                <!--Edit the pupil's informational-->
                                                            <div class="modal fade bs-modal-lg" id="edit-modal-form<?php echo $newsdata->News_Id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <form role="form" action="" method="POST" enctype="multipart/form-data">
                                                                            <div class="modal-header">
                                                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                                                <h4 class="modal-title " id="pupil_heading"> 
                                                                                    <?php echo $newsdata->News_Headlines; ?>
                                                                                </h4>
                                                                            </div>
                                                                            <input type="hidden" id="News_Id" value="<?php echo $newsdata->News_Id; ?>" name="News_Id">
                                                                            <div class="row">
                                                                                <div class="modal-body">
                                                                                    <div class="col-lg-5">
                                                                                        <div class="form-group">
                                                                                            <label>Date:</label>
                                                                                            <input type="date" class="form-control" value="<?php echo $newsdata->News_Date ?>" name="news_date" required>   
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>News headlines:</label>
                                                                                            <input type="text" class="form-control" value="<?php echo $newsdata->News_Headlines ?>" name="news_headlines" required>   
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-lg-12">
                                                                                        <div class="form-group" style="overflow:scroll">
                                                                                            <label>News details:</label>
                                                                                            <textarea class="summernote" name="news_details" required >
                                                                                                <?php echo $newsdata->News_Details ?>
                                                                                            </textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div></div>
                                                                            <div class="row">
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-success pull-right" name="edit_news" value="edit_news">Save changes</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!--End of editing pupil's information-->

                                                        <?php }
                                                        ?>
                                                        </tbody>
                                                    </table>
                                                    <?php
                                                } else {
                                                    echo '<h3 style="color:red;">No news to Display</h3>';
                                                }
                                                ?>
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
            <script src="js/plugins/summernote/summernote.min.js"></script>

            <script>
                $(document).ready(function () {

                    $('.summernote').summernote();

                });
                var edit = function () {
                    $('.click2edit').summernote({focus: true});
                };
                var save = function () {
                    var aHTML = $('.click2edit').code(); //save HTML If you need(aHTML: array).
                    $('.click2edit').destroy();
                };
            </script>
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
