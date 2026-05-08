<?php
include "conn.php";
$fdate = date('Y-m-d', strtotime("-30 day"));
$sql="UPDATE investment_tbl SET mature = 1 WHERE tdate='$fdate'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
           
        }

        $fdate2 = date('Y-m-d', strtotime("-60 day"));
$sql="UPDATE investment_tbl SET mature = 2 WHERE tdate='$fdate2'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

        $fdate3 = date('Y-m-d', strtotime("-90 day"));
$sql="UPDATE investment_tbl SET mature = 3 WHERE tdate='$fdate3'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate4 = date('Y-m-d', strtotime("-120 day"));
$sql="UPDATE investment_tbl SET mature = 4 WHERE tdate='$fdate4'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate5 = date('Y-m-d', strtotime("-150 day"));
$sql="UPDATE investment_tbl SET mature = 5 WHERE tdate='$fdate5'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate6 = date('Y-m-d', strtotime("-180 day"));
$sql="UPDATE investment_tbl SET mature = 6 WHERE tdate='$fdate6'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate7 = date('Y-m-d', strtotime("-210 day"));
$sql="UPDATE investment_tbl SET mature = 7 WHERE tdate='$fdate7'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate8 = date('Y-m-d', strtotime("-240 day"));
$sql="UPDATE investment_tbl SET mature = 8 WHERE tdate='$fdate8'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate9 = date('Y-m-d', strtotime("-270 day"));
$sql="UPDATE investment_tbl SET mature = 9 WHERE tdate='$fdate9'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate10 = date('Y-m-d', strtotime("-300 day"));
$sql="UPDATE investment_tbl SET mature = 10 WHERE tdate='$fdate10'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate11 = date('Y-m-d', strtotime("-330 day"));
$sql="UPDATE investment_tbl SET mature = 11 WHERE tdate='$fdate11'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate12 = date('Y-m-d', strtotime("-360 day"));
$sql="UPDATE investment_tbl SET mature = 12 WHERE tdate='$fdate12'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate13 = date('Y-m-d', strtotime("-390 day"));
$sql="UPDATE investment_tbl SET mature = 13 WHERE tdate='$fdate13'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate14 = date('Y-m-d', strtotime("-420 day"));
$sql="UPDATE investment_tbl SET mature = 14 WHERE tdate='$fdate14'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate15 = date('Y-m-d', strtotime("-450 day"));
$sql="UPDATE investment_tbl SET mature = 15 WHERE tdate='$fdate15'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate16 = date('Y-m-d', strtotime("-480 day"));
$sql="UPDATE investment_tbl SET mature = 16 WHERE tdate='$fdate16'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate17 = date('Y-m-d', strtotime("-510 day"));
$sql="UPDATE investment_tbl SET mature = 17 WHERE tdate='$fdate17'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate18 = date('Y-m-d', strtotime("-540 day"));
$sql="UPDATE investment_tbl SET mature = 18 WHERE tdate='$fdate18'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate19 = date('Y-m-d', strtotime("-570 day"));
$sql="UPDATE investment_tbl SET mature = 19 WHERE tdate='$fdate19'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }

         $fdate20 = date('Y-m-d', strtotime("-600 day"));
$sql="UPDATE investment_tbl SET mature = 20 WHERE tdate='$fdate20'";
    $result=mysqli_query($conn,$sql);
        if ($result) {
            
        }
?>