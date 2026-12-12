<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if (in_array($username, ['DSW','P4NCHOG4MES'], true) && $password === 'qwerty') {
    $_SESSION['uml_admin'] = $username;
    header('Location: inicioadmin.php');
    exit();
} else {
    header('Location: login.php');
    exit();
}
?>
