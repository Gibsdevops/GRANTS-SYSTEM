<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reviewer Evaluation Form</title>

    <!-- Styles -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

<div id="wrapper">

    <!-- SIDE MENU (KEPT) -->
    <?php include 'includes/adminlink.php'; ?>

    <div id="page-wrapper" class="gray-bg">

        <!-- HEADER (KEPT) -->
        <div class="row border-bottom">
            <?php include 'includes/adminheader.php'; ?>
        </div>

        <!-- PAGE HEADING -->
        <div class="row wrapper border-bottom white-bg page-heading">
            <div class="col-sm-6">
                <h2>Reviewer Evaluation</h2>
                <ol class="breadcrumb">
                    <li>
                        <a href="index.php">Home</a>
                    </li>
                    <li class="active">
                        <strong>Evaluation Form</strong>
                    </li>
                </ol>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="wrapper wrapper-content animated fadeInDown">

            <div class="row">
                <div class="col-lg-8 col-lg-offset-2">

                    <div class="ibox float-e-margins">
                        <div class="ibox-title">
                            <h3>
                                <i class="fa fa-file-text-o"></i>
                                Reviewer Evaluation Form
                            </h3>
                        </div>

                        <div class="ibox-content text-center">

                            <p style="font-size: 16px; margin-bottom: 25px;">
                                Reviewers are required to use the official evaluation form
                                when assessing submitted research proposals.
                                Please download the form using the button below.
                            </p>

                            <a href="FORMS/Reviewer_Evaluation_Form.pdf"
                               class="btn btn-primary btn-lg"
                               download>
                                <i class="fa fa-download"></i>
                                Download Evaluation Form
                            </a>

                            <hr>

                            <p class="text-muted">
                                Ensure the completed form is filled accurately and submitted
                                according to the review guidelines.
                            </p>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- FOOTER (KEPT) -->
        <?php include_once 'includes/footer.php'; ?>

    </div>
</div>

<!-- Scripts (KEPT) -->
<script src="js/jquery-2.1.1.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
<script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="js/inspinia.js"></script>
<script src="js/plugins/pace/pace.min.js"></script>

</body>
</html>
