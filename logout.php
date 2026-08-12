<?php
require_once 'config/koneksi.php';

$_SESSION = array();

session_destroy();

header("Location: login.php");
exit;
?>
