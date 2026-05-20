<?php
session_start();
unset($_SESSION['system_password']);
unset($_SESSION['system_username']);
unset($_SESSION['system_lname']);
unset($_SESSION['immergencepassword']);
unset($_SESSION['system_fname']);
unset($_SESSION['system_user_role']);
unset($_SESSION['system_user_id']);
unset($_SESSION['system_staff_id']);
unset($_SESSION['system_faculty_id']);
$user=new User();
$user->logout();
Redirect::to('index.php?page='.$crypt->encode("login"));
?>