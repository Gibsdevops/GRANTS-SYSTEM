<nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>

    </div>
    <ul class="nav navbar-top-links navbar-left">
        <li>
            	
	<div class="row banner-bg" style ="border-color: #000;font-size: 12pt; color: #000;">
    <div class="col-md-4 col-md-offset-2">
        <div class="col-md-1 text-left"><img width="50" height ="50" src="backgroundlogo/log1.jpg"></div>
    
     </div>
    </div>
    </li>
    <li style ="text-align:center">
    <div class="row banner-bg" style ="border-color: #000;font-size: 12pt; color: blue;">
        <div class="col-md-12 col-md-offset-4">
       <div class="col-md-20 text-center " style  ="margin: 0 auto;" ><?php 
            echo "KAB Fund for Innovation and Research (KAB-FIR)" ;
        
        ?>
        </div>
        
     </div>
    </div>
        
    </li>
    </ul>
    
    <ul class="nav navbar-top-links navbar-right">
       <li> 
        <div class="row banner-bg" style ="border-color: #000;font-size: 12pt; color: #000;">
        <div class="col-md-4 col-md-offset-2">
        
     </div>
    </div>
		 
      </li>
      
        <li class="dropdown hidden">
            <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                <i class="fa fa-envelope"></i>  <span class="label label-success">16</span>
            </a>
            <ul class="dropdown-menu dropdown-messages">
                <li>
                    <div class="dropdown-messages-box">
                        <a href="" class="pull-left">
                            <img alt="image" class="img-circle" src="img/a7.jpg">
                        </a>
                        <div>
                            <small class="pull-right">46h ago</small>
                            <strong>Mike Loreipsum</strong> started following <strong>Monica Smith</strong>. <br>
                            <small class="text-muted">3 days ago at 7:58 pm - 10.06.2014</small>
                        </div>
                    </div>
                </li>
                <li class="divider"></li>
                <li>
                    <div class="text-center link-block">
                        <a href="">
                            <i class="fa fa-envelope"></i> <strong>Read All Messages</strong>
                        </a>
                    </div>
                </li>
            </ul>
        </li>
         <?php if ($_SESSION['system_user_role'] == "System Admin"){?>
        <li class="dropdown">
            <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                <?php
               
				$notification = 0;
				$number_of_proposals = 0;
                $date = date("Y");
				$data = "With DRP Administrator";
				
				$data_queries = "select * from proposal  WHERE proposal_status = '$data'";
               
                if (DB::getInstance()->checkRows($data_queries)) {
                    $number_of_proposals = DB::getInstance()->countElements($data_queries);
                    if ($number_of_proposals > 0) {
                        $notification += 1;
                    }
                   
                }
				
				$proposal_status = "Scheduled for review";
				$proposal_not_reviewed = 0;
				$data_query2 = "select * from proposal  WHERE proposal_status = '$proposal_status'";
               
                if (DB::getInstance()->checkRows($data_query2)) {
                    $proposal_not_reviewed = DB::getInstance()->countElements($data_query2);
                    if ($proposal_not_reviewed > 0) {
                        $notification += 1;
                    }
                   
                }
	     	 }
                ?>
            <i class="fa fa-bell"></i>  <span class="label label-warning"><?php echo $notification; ?></span>
            </a>
            <ul class="dropdown-menu dropdown-alerts" style="overflow: scroll; max-height: 500px;">
                
                <?php  if ($number_of_proposals > 0) { ?>
                    <li>
                        <a href="index.php?page=<?php echo $crypt->encode("submitted_proposals")?>&mode=view">
                            <div>
                                <i class="fa fa-book fa-fw" style="font-size: 10pt; color:blue;" ></i> <?php echo $number_of_proposals; ?> proposals have not yet been assinged to a reviewer
                            </div>
                        </a>
                    </li><?php
                } if ($proposal_not_reviewed > 0){ ?>
                    <li>
                        <a href="index.php?page=<?php echo $crypt->encode("conditioned_proposals")?>&mode=view">
                            <div>
                                <i class="fa fa-book fa-fw" style="font-size: 10pt; color:blue;" ></i> <?php echo $proposal_not_reviewed; ?> reviewer(s) have not submitted their review reports 
                            </div>
                        </a>
                    </li><?php
                }
                ?>
            </ul>
        </li>

        <li>
            <a href="index.php?page=<?php echo $crypt->encode("logout")?>">
                <i class="fa fa-power-off"></i> Log out
            </a>
        </li>
    </ul>


</nav>