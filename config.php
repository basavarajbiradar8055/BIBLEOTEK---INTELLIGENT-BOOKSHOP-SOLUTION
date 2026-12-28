<?php
ob_start();
date_default_timezone_set('Asia/Kolkata');
session_start();

require_once('initialize.php');
require_once('classes/DBConnection.php');
require_once('classes/SystemSettings.php');
$db = new DBConnection;
$conn = $db->conn;

function redirect($url=''){
	if(!empty($url))
	echo '<script>location.href="'.base_url .$url.'"</script>';
}
function validate_image($file){
	if(!empty($file)){
			// exit;
		if(is_file(base_app.$file)){
			return base_url.$file;
		}else{
			return base_url.'dist/img/no-image-available.png';
		}
	}else{
		return base_url.'dist/img/no-image-available.png';
	}
}
// The first picture inside uploads/product_<id>/ is the book's cover
function book_cover($id){
	$folder = 'uploads/product_'.$id.'/';
	if(is_dir(base_app.$folder)){
		$files = array_values(array_diff(scandir(base_app.$folder), array('.', '..')));
		if(count($files) > 0){
			return validate_image($folder.$files[0]);
		}
	}
	return validate_image('');
}
// Show a price in Indian rupees, for example 1299 becomes ₹1,299
function rupees($amount){
	return '&#8377;'.number_format((float)$amount);
}
function isMobileDevice(){
    $aMobileUA = array(
        '/iphone/i' => 'iPhone', 
        '/ipod/i' => 'iPod', 
        '/ipad/i' => 'iPad', 
        '/android/i' => 'Android', 
        '/blackberry/i' => 'BlackBerry', 
        '/webos/i' => 'Mobile'
    );

    //Return true if Mobile User Agent is detected
    foreach($aMobileUA as $sMobileKey => $sMobileOS){
        if(preg_match($sMobileKey, $_SERVER['HTTP_USER_AGENT'])){
            return true;
        }
    }
    //Otherwise return false..  
    return false;
}
ob_end_flush();
?>