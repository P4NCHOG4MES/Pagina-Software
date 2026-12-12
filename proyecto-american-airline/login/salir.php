<?php
session_start();
$_SESSION = array();
session_destroy();
setcookie("aa_user", "", time() - 3600, "/");
header("Location: ../index.html");
exit;
