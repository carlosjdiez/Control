<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /Control/login.php');
exit;
