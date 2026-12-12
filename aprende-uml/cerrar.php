<?php
session_start();
unset($_SESSION['uml_admin']);
header("Location: index.php");
?>