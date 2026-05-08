<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);


require_once('sms.php');
#Данные для работы с базой
require_once('config.inc.php');

try {
	$db = new SafeMySQL($opts);
} catch (Exception $e) {
	exit("DB ERR");
}


function is_empty(&$var)
{
	return !($var || (is_scalar($var) && strlen($var)));
}

function jsonResponse($success, $message, $data = null)
{
	exit(json_encode(['success' => $success, 'message' => $message, 'data' => $data]));
}
