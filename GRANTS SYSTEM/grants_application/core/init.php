<?php

error_reporting(0);
$GLOBALS['config'] = array(
    'mysql' => array(
        'host' => '127.0.0.1',
        'username' => 'root',
        'password' => '',
        'db' => 'grants_db'
    ),
    'remember' => array(
        'cookie_name' => 'hash',
        'cookie_expiry' => 604800
    ),
    'session' => array(
        'session_name' => 'user',
        'token_name' => 'token'
    )
);
spl_autoload_register(function($class) {
    if (file_exists('classes/' . $class . '.php')) {
        require_once 'classes/' . $class . '.php';
        return TRUE;
    }
    return FALSE;
});
require_once 'functions/functions.php';

$system_data = DB::getInstance()->query("select * FROM System_setting ");
foreach ($system_data->results() as $data) {
    $SYSTEM_NAME=$data->System_Name;
    $SYSTEM_ID = $data->System_Setting_Id;
    $SYSTEM_LOGO=$data->Logo;
    $SYSTEM_MANUAL=$data->Manual;
    $SYSTEM_ADDRESS=$data->Address;
    $SYSTEM_EMAIL=$data->Email;
    $SYSTEM_PHONE=$data->Phone;
    $SYSTEM_MOTO=$data->System_Motto;
   
}
?>