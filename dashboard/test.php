<?php
include "../includes/conn.php";
$fdate = date('Y-m-d', strtotime("-7 day"));
echo $fdate;
?>