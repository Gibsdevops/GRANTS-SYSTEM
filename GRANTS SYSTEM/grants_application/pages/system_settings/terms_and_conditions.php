<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Exam sets'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
        <link href="css/animate.css" rel="stylesheet">
        <link href="css/plugins/summernote/summernote.css" rel="stylesheet">
        <link href="css/plugins/summernote/summernote-bs3.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">

    </head>

    <body>

        <div id="wrapper">

            <?php include 'includes/adminlink.php'; ?>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <?php include 'includes/adminheader.php'; ?>
                </div>
                <div class="row wrapper border-bottom white-bg page-heading">
                    <div class="col-lg-10">
                        <h2>Terms and Conditions</h2>
                    </div>
                </div>
                <div class="wrapper wrapper-content">

                    <div class="row">
                        <div class="col-lg-12">
                            <?php
                            if (Input::exists() && Input::get("submit_terms") == "submit_terms") {
                                $terms_and_conditions = Input::get("terms_and_conditions");
                                if (DB::getInstance()->checkRows("SELECT Terms_And_Conditions FROM school_setting")) {
                                    DB::getInstance()->query("UPDATE school_setting SET Terms_And_Conditions='$terms_and_conditions'");
                                } else {
                                    DB::getInstance()->insert("school_setting", array(
                                        "Terms_And_Conditions" => $terms_and_conditions
                                    ));
                                }
                                Redirect::to("");
                            }
                            ?>
                            <div class="ibox float-e-margins">
                                <div class="ibox-title">
                                    <h5>Entry Form</h5>
                                </div>
                                <div class="ibox-content no-padding">
                                    <form action="" method="POST">
                                        <div class="form-group">
                                            <textarea class="summernote" name="terms_and_conditions" required>
                                                <?php echo DB::getInstance()->DisplayTableColumnValue("SELECT Terms_And_Conditions FROM school_setting", "Terms_And_Conditions"); ?>
                                            </textarea>
                                        </div>
                                        <div class="control-group form-group">
                                            <button type="submit" class="btn btn-primary" name="submit_terms" value="submit_terms">SUBMIT</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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

        <!-- SUMMERNOTE -->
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
    </body>
</html>
