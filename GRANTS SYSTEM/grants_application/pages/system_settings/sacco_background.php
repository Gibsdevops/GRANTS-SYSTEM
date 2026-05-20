<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Sacco settings'; ?></title>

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
                        <h2><strong>Sacco Background</strong></h2>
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
                                if (Input::exists()) {
                                    $name = Input::get('name');
                                    $link = Input::get('link');
                                    $introduction = Input::get('Introduction');
                                    $about = Input::get('about');
                                    $accommodation = Input::get('accommodation');
                                    $arrayname = array();
                                    $arraylink = array();
//                               
                                    $queryDup = 'select * from sacco_setting LIMIT 1';
                                    $output = DB::getInstance()->displayTableColumnValue($queryDup, 'Sacco_Setting_Id');
                                    if (DB::getInstance()->checkRows($queryDup)) {
                                        $check_data = TRUE;
                                        $query = DB::getInstance()->update("sacco_setting", $output, array(
                                            "Biodata" => $introduction,
                                            "About_sacco" => $about), 
											'Sacco_Setting_Id');
                                        if ($query) {
//                                            redirect("Data entered successfully", "index.php?page=".$crypt->encode("sacco_background"));
                                        }
                                    } else {
                                        $check_data = FALSE;
                                    }
                                }
                                ?>
                                <div class="panel-body">
                                    <form role="form" action="" method="post" style="margin-left:2%;"enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Biodata Introduction:</label>
                                            <textarea rows="8" class="form-control" required name="Introduction"><?php echo $SACCO_BIODATA ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>About the Sacco:</label>
                                            <textarea rows="8" class="form-control" required name="about"><?php echo $ABOUT_SACCO; ?></textarea>
                                        </div>
                                        
                                       
                                        <div class="control-group form-group" style="width:30%;">
                                            <div id="success"></div>
                                            <button type="submit" class="btn btn-primary" onclick="">submit Sacco information</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    var num = 1; var num1=1;
                    function add_files() {
                        var row_ids = Math.round(Math.random( ) * 300000000);
                        document.getElementById('add_files').insertAdjacentHTML('beforeend', '<div id="' + row_ids + '" class="col-lg-6"><input type="file" class="form-control" name="other_images[]" required accept="image/*"><button type="button" value="' + row_ids + '" class="fa fa-trash-o btn btn-danger btn-xs pull-right" onclick="delete_item(this.value);"></button></div>');
                        num++;
                    }
                    function add_acc_files(){
                     var row_id = Math.round(Math.random( )*10000000000);
                     document.getElementById('add_acc_files').insertAdjacentHTML('beforeend','\n\
                          <div id="' + row_id + '" class="col-lg-6"><input type="file" class="form-control" name="acco_images[]" required accept="image/*"><button type="button" value="' + row_id + '" class="fa fa-trash-o btn btn-danger btn-xs pull-right" onclick="delete_acco_item(this.value);"></button></div>\n\
                            ');
                            num1++;
                    }
                </script>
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
        <script>
            var value = 1;
            function add_element() {
                var row_ids = Math.round(Math.random( ) * 300000000);
                if (value >= 10) {
                    document.getElementById('add_button').style.display = 'none';
                    $('#result').html('Reached the maximum number of social media');
                } else {
                    document.getElementById('add_element').insertAdjacentHTML('beforeend', '<div id="' + row_ids + '">\n\
                                                    <div class="col-lg-6"><label>Social Media Name:</label> <input  type="text" class="form-control" name="name[]" placeholder="enter name" />\n\
 </div><div class="col-lg-6"><label>Link:</label> \n\
<input  type="text" class="form-control" name="link[]" placeholder="enter link" /><button type="button" value="' + row_ids + '" class="fa fa-trash-o btn btn-danger btn-xs pull-right" onclick="delete_item(this.value);"></button> </div></div>')
                    value++;
                }
            }
            function delete_item(element_id) {
                document.getElementById('add_button').style.display = 'block';
                $('#' + element_id).html('');
                $('#result').html('');
                value--;
                num--;
            }
            function delete_acco_item(element_id){
                document.getElementById('add_button').style.display = 'block';
                $('#' + element_id).html('');
                $('#result').html('');
                value--;
                num1--;                
            }
        </script>
    </body>
</html>
