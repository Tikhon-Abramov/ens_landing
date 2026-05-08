<?php
session_start();
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
require_once('config.php');

if (is_empty($_GET['utm'])) {
    $_SESSION['uid'] = session_id();
} else {
    $_SESSION['uid'] = $_GET['utm'];
}
$_SESSION['ip'] = getenv('REMOTE_ADDR');
if (!is_empty($_GET['q'])) {
    $q = trim($_GET['q']);
    if (!is_empty($_GET['height'])) {
        $height = intval($_GET['height']);
    } else {
        $height = null;
    }
    if (!is_empty($_GET['width'])) {
        $width = intval($_GET['width']);
    } else {
        $width = null;
    }
    $db->query("INSERT INTO `stats`(`sessid`,`ip`,`action`,`height`,`width`) values (?s,?s,?s,?i,?i)", $_SESSION['uid'], $_SESSION['ip'], $q, $height, $width);
    exit(json_encode(['success' => true, 'data' => null]));
}
