<?php

ob_start();
//error_reporting(E_ALL);
date_default_timezone_set('Africa/Nairobi');
$date_today = date("Y-m-d");
session_start();
include 'core/init.php';
$title = "KAB-DRG | ";


$crypt = new Encryption();
$encoded_page = isset($_GET['page']) ? $_GET['page'] : ('login');
$page = $crypt->decode($encoded_page);
//$page = $encoded_page;

switch ($page) {
    default:
        $page = "login";
        include 'pages/users/login.php';
        break;
    
    case 'dashboard':
        if (file_exists('pages/' . $page . '.php'))
            include 'pages/' . $page . '.php';
        break;
	
	case 'staff_dashboard':
        if (file_exists('pages/' . $page . '.php'))
            include 'pages/' . $page . '.php';
        break;
	case 'review_forms':
        if (file_exists('pages/' . $page . '.php'))
            include 'pages/' . $page . '.php';
        break;
		
	case 'reviewer_dashboard':
        if (file_exists('pages/' . $page . '.php'))
            include 'pages/' . $page . '.php';
        break;
	case 'submit_proposal':
		if (file_exists('pages/applications/' . $page . '.php'))
            include 'pages/applications/' . $page . '.php';
        break;
        
    case 'forgot_password':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
	case 'staff_create_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
        
    case 'enter_token':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'enter_new_password':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
		
	case 'my_applications':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
		
    case 'bargraph':
        if (file_exists('pages/bar_graphs/' . $page . '.php'))
            include 'pages/bar_graphs/' . $page . '.php';
        break;

    case 'system_logs':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'reviewer_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;

    case 'system_users':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'molg_system_users':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
        
	case 'admin_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
        
    case 'create_admin_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'view_admin_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'create_cao_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'view_cao_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    
    case 'create_staff_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
     case 'view_staff_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
        
    case 'create_user_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;

    case 'update_account':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
          
    
        
	
    //Settings
    case 'document_appearance':
        if (file_exists('pages/system_settings/' . $page . '.php'))
            include 'pages/system_settings/' . $page . '.php';
        break;
    case 'user_manual':
        if (file_exists('pages/system_settings/' . $page . '.php'))
            include 'pages/system_settings/' . $page . '.php';
        break;
    case 'user_manual_download':
        if (file_exists('pages/system_settings/' . $page . '.php'))
            include 'pages/system_settings/' . $page . '.php';
        break;
    case 'report_deadline':
        if (file_exists('pages/system_settings/' . $page . '.php'))
            include 'pages/system_settings/' . $page . '.php';
        break;
		
		
    //Proposals 
	case 'submitted_proposals':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
	case 'scheduled_for_review':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
	case 'conditioned_proposals':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
    case 'approved_proposals':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
	case 'rejected_proposals':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
	case 'project_team':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
	case 'submit_review':
		if (file_exists('pages/proposals/' . $page . '.php'))
            include 'pages/proposals/' . $page . '.php';
        break;
		
      
     
	 
     //PDF Files
   case 'users_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
    case 'molg_users_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
    case 'school_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
        
    case 'district_account_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
    case 'attendance_list_pending':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
        
    case 'my_report_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
    case 'meeting_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
    case 'my_recommendation_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;    
        
    case 'general_mlog_summary_pdf':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;  
    
    case 'general_dist_summary_pdf':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;  
    case 'meeting_guests_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;   
    case 'invited_members_list':
        if (file_exists('pages/pdf_files/' . $page . '.php'))
            include 'pages/pdf_files/' . $page . '.php';
        break;
	
    //ajax_data
    case 'ajax_data':
        if (file_exists('pages/' . $page . '.php'))
            include 'pages/' . $page . '.php';
        break;
    
    case 'logout':
        if (file_exists('pages/users/' . $page . '.php'))
            include 'pages/users/' . $page . '.php';
        break;
    case 'bargraph':
        if (file_exists('pages/bargraph/' . $page . '.php'))
            include 'pages/bargraph/' . $page . '.php';
        break;
    

		
}
ob_flush();
?>
