<?php
include "conn.php";
$fdate = date('Y-m-d', strtotime("-7 day"));
$sql="UPDATE investment_tbl SET mature = 1 WHERE tdate='$fdate'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
           
        }

        $fdate2 = date('Y-m-d', strtotime("-14 day"));
$sql="UPDATE investment_tbl SET mature = 2 WHERE tdate='$fdate2'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

        $fdate3 = date('Y-m-d', strtotime("-21 day"));
$sql="UPDATE investment_tbl SET mature = 3 WHERE tdate='$fdate3'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate4 = date('Y-m-d', strtotime("-28 day"));
$sql="UPDATE investment_tbl SET mature = 4 WHERE tdate='$fdate4'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate5 = date('Y-m-d', strtotime("-35 day"));
$sql="UPDATE investment_tbl SET mature = 5 WHERE tdate='$fdate5'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate6 = date('Y-m-d', strtotime("-42 day"));
$sql="UPDATE investment_tbl SET mature = 6 WHERE tdate='$fdate6'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate7 = date('Y-m-d', strtotime("-49 day"));
$sql="UPDATE investment_tbl SET mature = 7 WHERE tdate='$fdate7'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate8 = date('Y-m-d', strtotime("-56 day"));
$sql="UPDATE investment_tbl SET mature = 8 WHERE tdate='$fdate8'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate9 = date('Y-m-d', strtotime("-63 day"));
$sql="UPDATE investment_tbl SET mature = 9 WHERE tdate='$fdate9'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate10 = date('Y-m-d', strtotime("-70 day"));
$sql="UPDATE investment_tbl SET mature = 10 WHERE tdate='$fdate10'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate11 = date('Y-m-d', strtotime("-77 day"));
$sql="UPDATE investment_tbl SET mature = 11 WHERE tdate='$fdate11'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate12 = date('Y-m-d', strtotime("-84 day"));
$sql="UPDATE investment_tbl SET mature = 12 WHERE tdate='$fdate12'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate13 = date('Y-m-d', strtotime("-91 day"));
$sql="UPDATE investment_tbl SET mature = 13 WHERE tdate='$fdate13'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate14 = date('Y-m-d', strtotime("-98 day"));
$sql="UPDATE investment_tbl SET mature = 14 WHERE tdate='$fdate14'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate15 = date('Y-m-d', strtotime("-105 day"));
$sql="UPDATE investment_tbl SET mature = 15 WHERE tdate='$fdate15'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate16 = date('Y-m-d', strtotime("-112 day"));
$sql="UPDATE investment_tbl SET mature = 16 WHERE tdate='$fdate16'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate17 = date('Y-m-d', strtotime("-119 day"));
$sql="UPDATE investment_tbl SET mature = 17 WHERE tdate='$fdate17'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate18 = date('Y-m-d', strtotime("-126 day"));
$sql="UPDATE investment_tbl SET mature = 18 WHERE tdate='$fdate18'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate19 = date('Y-m-d', strtotime("-133 day"));
$sql="UPDATE investment_tbl SET mature = 19 WHERE tdate='$fdate19'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate20 = date('Y-m-d', strtotime("-140 day"));
$sql="UPDATE investment_tbl SET mature = 20 WHERE tdate='$fdate20'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }
?>