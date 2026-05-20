<?php
if ((!isset($_SESSION['system_immergencepassword']) && !isset($_SESSION['system_password']))) {

    Redirect::to('index.php?page=' . $crypt->encode("logout"));
}
$system_user_id = $_SESSION["system_user_id"];
?>
<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav" id="side-menu">
            <li class="nav-header">
                <div class="dropdown profile-element"> 
                    <span>
                        <img alt="image" class="img-circle" src="backgroundlogo/log1.jpg" style="width:70px;height:70px"/>
                    </span>
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold"><?php echo $_SESSION['system_fname'] . " " . $_SESSION['system_lname'] ?></strong>
                            </span> <span class="text-muted text-xs block"><?php echo $_SESSION['system_user_role'] ?> <b class="caret"></b></span> </span> </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li><a data-toggle="modal" href="#edit_my_profile">Edit Profile</a></li>
                        <li class="divider"></li>
                        <li><a href="index.php?page=<?php echo $crypt->encode("update_account") ?>">Reset Password</a></li>
                        <li class="divider"></li>
                        <li><a href="index.php?page=<?php echo $crypt->encode("logout") ?>">Logout</a></li>
                    </ul>
                </div>
                <div class="logo-element">
                    <img alt="image" class="img-circle" src="admin_profiles/<?php echo $_SESSION['system_profile_pic'] ?>" style="width:60px;height:60px"/>
                </div>
            </li>
            
            <?php
			if($_SESSION['system_user_role'] == "System Admin"){?>
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("dashboard") ?>"><i class="fa fa-th-large"></i> <span class="nav-label">Dashboard</span></a>
            </li>
			<li>
                <a href="#"><i class="fa fa-user-secret"></i> <span class="nav-label">Users</span><span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                     <li>
					 <a href="index.php?page=<?php echo $crypt->encode("reviewer_account") ?>"><i class="fa fa-caret-right"></i>Reviewers</a>
					 </li>
                     <li>
					 <a href="index.php?page=<?php echo $crypt->encode("system_users") ?>"><i class="fa fa-caret-right"></i>Users</a>
					 </li>
                    </ul>
            </li>
            
			<!--<li>
                    <a href="#"><i class="fa fa-gear"></i> <span class="nav-label">Settings</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li><a href="index.php?page=<?php echo $crypt->encode("user_manual") ?>"><i class="fa fa-caret-right"></i>Faculties</a></li>
                        
                    </ul>
					<ul class="nav nav-second-level">
                        <li><a href="index.php?page=<?php echo $crypt->encode("user_manual") ?>"><i class="fa fa-caret-right"></i>Departments</a></li>
                        
                    </ul>
            </li> -->
            <li>
                    <a href="#"><i class="fa fa-book"></i> <span class="nav-label">Proposals</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("submitted_proposals") ?>"><i class="fa fa-caret-right"></i>Submitted Proposals</a></li>
					</ul>
					<ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("scheduled_for_review") ?>"><i class="fa fa-caret-right"></i>Scheduled for review</a></li>
					</ul>
					<ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("conditioned_proposals") ?>"><i class="fa fa-caret-right"></i>Reviewed Proposals</a></li>
					</ul>
					<ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("approved_proposals") ?>"><i class="fa fa-caret-right"></i>Approved Proposals</a></li>
					</ul>
					<!-- <ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("pending_approval") ?>"><i class="fa fa-caret-right"></i>Awarded Proposals</a></li>
					</ul> -->
					<ul class="nav nav-second-level">
                       <li><a href="index.php?page=<?php echo $crypt->encode("rejected_proposals") ?>"><i class="fa fa-caret-right"></i>Rejected Proposals</a></li>
					</ul>	
            </li>
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("project_team") ?>"><i class="fa fa-caret-right"></i> <span class="nav-label">Project Team</span></a>
            </li>
			
            
			<?php }else if($_SESSION['system_user_role'] == "Staff"){?> 
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("staff_dashboard") ?>"><i class="fa fa-th-large"></i> <span class="nav-label">Dashboard</span></a>
            </li> 
			
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("submit_proposal") ?>"><i class="fa fa-book"></i> <span class="nav-label">Submit New Proposal</span></a>
            </li>
			<?php } else if($_SESSION['system_user_role'] == "Reviewer"){?>
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("reviewer_dashboard") ?>"><i class="fa fa-th-large"></i> <span class="nav-label">Dashboard</span></a>
            </li>
			<li>
                <a href="index.php?page=<?php echo $crypt->encode("review_forms") ?>"><i class="fa fa-book"></i> <span class="nav-label">Review Form</span></a>
            </li>
			
			<?php
			}
			?>
			
                <li>
                <a href="index.php?page=<?php echo $crypt->encode("logout") ?>"><i class="fa fa-power-off"></i><span class="nav-label">Logout</span></a>
                </li>
        
    </div>
</nav>
<?php
//edit profile
if (Input::get('edit_profile') == "edit_profile") {
    $_SESSION['system_fname'] = $fname = strtoupper(Input::get('fname'));
    $_SESSION['system_lname'] = $lname = strtoupper(Input::get('lname'));
    $contact = Input::get('contact');
    $profile_pic = Input::get("profile_pic");

    $profile_pic = ($_FILES['profile_pic']['name']);
    $tmp_name = $_FILES["profile_pic"]["tmp_name"];
    if ($profile_pic != "") {
        $photo_name_array = explode(".", $profile_pic);
        $destination = 'USER_' . strtoupper(date("YmdHis")) . '.' . end($photo_name_array);

        $target_dir = "admin_profiles/";
        $target_file = $target_dir . basename($destination);
        move_uploaded_file($tmp_name, $target_file);
        $staff_id = $_SESSION['system_staff_id'];
		
        DB::getInstance()->update("account", $_SESSION['system_user_id'], array(
		"Profile_Pic" => $target_file),
        "user_Id");
        $_SESSION['System_profile_pic'] = $target_file;
    }

    $update_profile = DB::getInstance()->update('staff', $staff_id, array(
        'Fname' => $fname,
        'Lname' => $lname,
		), 'System_user_id');
		
    Redirect::to("");
}
?>
<div class="modal fade" id="edit_my_profile" tabindex="1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content animated">
            <form role="form" action="" method="post"enctype="multipart/form-data">
                <div class="modal-header">
                    <label ><h2><center>Edit My Profile Information</center></h2></label>
                </div>
                <div class="modal-body">
                    <?php
                    $staff_profile = DB::getInstance()->querySample("SELECT s.*,a.user_Id FROM staff s,account a WHERE a.System_user_id=s.System_user_id AND a.user_Id='" . $_SESSION['system_user_id'] . "' LIMIT 1");
                    foreach ($staff_profile as $profile) {
                        ?>
                        <div class="form-group">
                            <label>First Name:</label>
                            <input type="text" name="fname" class="form-control" value="<?php echo $profile->Fname; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name:</label>
                            <input type="text" name="lname" class="form-control" value="<?php echo $profile->Lname; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Profile Pic:</label>
                            <input type="file" name="profile_pic" accept="image/*" class="form-control">
                        </div>
                        
                        
                    <?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit_profile" value="edit_profile" class="btn btn-primary pull-right" onclick="">Edit Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>