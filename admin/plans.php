<?php include "../includes/conn.php";
require_once ("../links/func.php");
session_start();
$okk = $_SESSION['u_id'];
$uname = $_SESSION['uname'];

// $ln =$_SESSION['lname'];
// $fn=$_SESSION['fname'];
// $on=$_SESSION['oname'];
$sql = "SELECT * FROM users_tbl WHERE u_id = '{$okk}' ";
$query = mysqli_query($conn,$sql);
if(mysqli_num_rows($query)>0){
$row = mysqli_fetch_assoc($query);
//echo ($row['token']);

}else{
header("Location:../login.php");
}


if (isset($_POST['plana'])){
            $plana=$_POST['plan'];
            $ratea=$_POST['rate'];
            $mina=$_POST['min'];
            $maxa=$_POST['max'];

           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$plana}',
    rate = '{$ratea}',
    min = '{$mina}',
    max = '{$maxa}'

    


   WHERE id='1' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
    	echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['planb'])){
            $planb=$_POST['plan'];
            $rateb=$_POST['rate'];
            $minb=$_POST['min'];
            $maxb=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$planb}',
    rate = '{$rateb}',
    min = '{$minb}',
    max = '{$maxb}'
    


   WHERE id='2' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['planc'])){
            $planc=$_POST['plan'];
            $ratec=$_POST['rate'];
            $minc=$_POST['min'];
            $maxc=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$planc}',
    rate = '{$ratec}',
    min = '{$minc}',
    max = '{$maxc}'
    


   WHERE id='3' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['pland'])){
            $pland=$_POST['plan'];
            $rated=$_POST['rate'];
            $mind=$_POST['min'];
            $maxd=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$pland}',
    rate = '{$rated}',
    min = '{$mind}',
    max = '{$maxd}'
    


   WHERE id='4' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['plane'])){
            $plane=$_POST['plan'];
            $ratee=$_POST['rate'];
            $mine=$_POST['min'];
            $maxe=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$plane}',
    rate = '{$ratee}',
    min = '{$mine}',
    max = '{$maxe}'
    


   WHERE id='5' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['planf'])){
            $planf=$_POST['plan'];
            $ratef=$_POST['rate'];
            $minf=$_POST['min'];
            $maxf=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$planf}',
    rate = '{$ratef}',
    min = '{$minf}',
    max = '{$maxf}'
    


   WHERE id='6' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

if (isset($_POST['plang'])){
            $plang=$_POST['plan'];
            $rateg=$_POST['rate'];
            $ming=$_POST['min'];
            $maxg=$_POST['max'];
           
  
    
    $sql = "UPDATE plan_tbl SET 
    plan = '{$plang}',
    rate = '{$rateg}',
    min = '{$ming}',
    max = '{$maxg}'
    


   WHERE id='7' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Site Updated Successfully');
    window.location.href='';
    </script>");
    
    
                                    
          }else{ 
    
        
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");

} }

    
        
        


?>
<!DOCTYPE html>
<style type="text/css">
    .flexContainer {
    display: flex;
}

.inputField {
    flex: 1;
}

</style>
<html lang="en">

<?php include "header.php" ?>

<?php include "sidebar.php" ?>
<div class="pcoded-content">
<div class="pcoded-inner-content">

<!-- Main-body start -->
<div class="main-body">
<div class="page-wrapper">
<!-- Page-header start -->
<div class="page-header card">
<div class="card-block">
<h5 class="m-b-10">Basic Site Settings</h5>
<p class="text-muted m-b-10">Manage Plans</p>
<ul class="breadcrumb-title b-t-default p-t-10">
<li class="breadcrumb-item">
<a href="index.html"> <i class="fa fa-home"></i> </a>
</li>
<li class="breadcrumb-item"><a href="#!">Dashboard</a>
</li>
<li class="breadcrumb-item"><a href="#!">Manage Plans</a>
</li>
</ul>
</div>
</div>


<!-- Page-header end -->

<!-- Page body start -->
<div class="page-body">
<div class="row">
<div class="col-sm-12">
<!-- Basic Form Inputs card start -->
<div class="card">
<div class="card-header">


<div class="card-header-right"><i
class="icofont icofont-spinner-alt-5"></i></div>

<div class="card-header-right">
<i class="icofont icofont-spinner-alt-5"></i>
</div>

</div>
<div class="card-block">

<h5 class="m-b-10">Manage Plan 1</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplana ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $ratea ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $mina ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxa ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="plana" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 2</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplanb ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $rateb ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $minb ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxb ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="planb" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 3</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplanc ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $ratec ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $minc ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxc ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="planc" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 4</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $namepland ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $rated ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $mind ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxd ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="pland" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 5</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplane ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $ratee ?>" required=""  >

</div></div>


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $mine ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxe ?>" required=""  >

</div></div>
<input style="background-color: #2e8df7; color: white" type="submit" name="plane" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 6</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplanf ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $ratef ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $minf ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxf ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="planf" value="Update Plan" class="form-control m-b-10">
</form>

<h5 class="m-b-10">Manage Plan 7</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="plan" value="<?php echo $nameplang ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Rate:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="rate" value="<?php echo $rateg ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Min ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="min" value="<?php echo $ming ?>" required=""  >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Plan Max ($):</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="max" value="<?php echo $maxg ?>" required=""  >

</div></div>


<input style="background-color: #2e8df7; color: white" type="submit" name="plang" value="Update Plan" class="form-control m-b-10">
</form>



</div>
</div>
</div>
</div>
</div>
</div>
</div>


<!-- Warning Section Starts -->
<!-- Older IE warning message -->
<!--[if lt IE 9]>
<div class="ie-warning">
<h1>Warning!!</h1>
<p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers
to access this website.</p>
<div class="iew-container">
<ul class="iew-download">
<li>
<a href="http://www.google.com/chrome/">
<img src="assets/images/browser/chrome.png" alt="Chrome">
<div>Chrome</div>
</a>
</li>
<li>
<a href="https://www.mozilla.org/en-US/firefox/new/">
<img src="assets/images/browser/firefox.png" alt="Firefox">
<div>Firefox</div>
</a>
</li>
<li>
<a href="http://www.opera.com">
<img src="assets/images/browser/opera.png" alt="Opera">
<div>Opera</div>
</a>
</li>
<li>
<a href="https://www.apple.com/safari/">
<img src="assets/images/browser/safari.png" alt="Safari">
<div>Safari</div>
</a>
</li>
<li>
<a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
<img src="assets/images/browser/ie.png" alt="">
<div>IE (9 & above)</div>
</a>
</li>
</ul>
</div>
<p>Sorry for the inconvenience!</p>
</div>
<![endif]-->
<!-- Warning Section Ends -->
<!-- Required Jquery -->
<script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
<script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="assets/js/modernizr/modernizr.js"></script>
<script type="text/javascript" src="assets/js/modernizr/css-scrollbars.js"></script>

<!-- Custom js -->
<script type="text/javascript" src="assets/js/script.js"></script>
<script src="assets/js/pcoded.min.js"></script>
<script src="assets/js/vartical-demo.js"></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>

</body>

</html>
