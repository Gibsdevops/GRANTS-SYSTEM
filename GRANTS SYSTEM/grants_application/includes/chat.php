<?php
//session_start();
$user_id = $_SESSION['primary_user_id'];
$fname = $_SESSION['primary_fname'];
$lname = $_SESSION['primary_lname'];
$username = $_SESSION['primary_username'];
?>
<form method="text" action="" >
    <div class="small-chat-box fadeInRight animated">

        <div class="heading" draggable="true">
            <small class="chat-date pull-right">
                <?php echo english_date(date('Y-m-d ')); ?>
            </small>
            Live chat
        </div>

        <div class="content">

            <div class="left">
                <div class="author-name">
                    <?php 
                    echo $fname.'  '.$lname;
                    ?><small class="chat-date">
                        <?php echo date('h:m s'); ?>
                    </small>
                </div>
                <div class="chat-message active">
                    <?php echo DB::getInstance()->displayTableColumnValue("select * from sponser_comment where User_Id='$user_id' ", 'Comment'); ?>
                </div>

            </div>
            <div class="right">
                <div class="author-name">
                    Mick Smith
                    <small class="chat-date">
                        11:24 am
                    </small>
                </div>
                <div class="chat-message">
                    <?php echo DB::getInstance()->countElements("SELECT * from sponser_comment"); ?>
                </div>
            </div>

        </div>

        <div class="form-chat">
            <div class="input-group input-group-sm"><input type="text" class="form-control"> <span class="input-group-btn"> 
                    <button class="btn btn-primary" type="button">Send </button> </span>
            </div>
        </div>


    </div>
    <div id="small-chat">

        <span class="badge badge-warning pull-right"><?php echo DB::getInstance()->countElements("SELECT * from sponser_comment"); ?></span>
        <a class="open-small-chat">
            <i class="fa fa-comments"></i>

        </a>
    </div>
</form>