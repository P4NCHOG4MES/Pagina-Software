<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

$conexionel=new DswMysqli(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);
$conexionel->set_charset("utf8");


?>