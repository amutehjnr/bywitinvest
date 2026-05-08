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


if (isset($_POST['editsite'])){
    $sitename=$_POST['sitename'];
            $siteinfo=$_POST['siteinfo'];
            $about=$_POST['about'];
            $phone=$_POST['phone'];
            $email=$_POST['email'];
            $address=$_POST['address'];
            $privacy=$_POST['privacy'];
            $terms=$_POST['terms'];
           $bonus=$_POST['bonus'];
           $url=$_POST['url'];
           $tenure=$_POST['tenure'];
           $verify=$_POST['verify'];

                    

    
    
    $sql = "UPDATE info_tbl SET 
    sitename = '{$sitename}',
    siteinfo = '{$siteinfo}',
    about = '{$about}',
    phone = '{$phone}',
    email = '{$email}',
    address = '{$address}',
    privacy = '{$privacy}',
    terms = '{$terms}',
    -- logo = '{$target_file}',
    url = '{$url}',
    bonus = '{$bonus}',
    tenure = '{$tenure}',
    verify = '{$verify}'
    
   
  
   WHERE info_id='1' ";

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

if (isset($_POST['editlogo'])){


    $namephoto = $_FILES["logo"]["name"];
                            $size      = $_FILES["logo"]["size"];
                                $tmp_location_photo = $_FILES["logo"]["tmp_name"];
                $typephoto = $_FILES["logo"]["type"];

                         $target_dir = "uploads/";

                        $target_file = $target_dir .rand(). basename($namephoto);

                        $sql = "UPDATE info_tbl SET 
logo = '{$target_file}'
WHERE info_id='1' ";

  $result = mysqli_query($conn,$sql);
    
    if ($result) {
        move_uploaded_file($tmp_location_photo, $target_file);
        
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
<p class="text-muted m-b-10">Manage your site info here</p>
<ul class="breadcrumb-title b-t-default p-t-10">
<li class="breadcrumb-item">
<a href="index.html"> <i class="fa fa-home"></i> </a>
</li>
<li class="breadcrumb-item"><a href="#!">Dashboard</a>
</li>
<li class="breadcrumb-item"><a href="#!">Manage Site</a>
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

<h5 class="m-b-10">Manage Site Info</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    


<div class="form-group row">
<label class="col-sm-2 col-form-label">Site Name:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="sitename" value="<?php echo $sitename ?>" required="" >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Site Infomation:</label>
<div class="col-sm-10">
    <textarea class="form-control" name="siteinfo" ><?php echo $siteinfo ?></textarea>

    

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">About Us:</label>
<div class="col-sm-10">
    <textarea class="form-control" name="about" ><?php echo $about ?></textarea>

    </div></div>
        

<div class="form-group row">
<label class="col-sm-2 col-form-label">Phone Number:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="phone" value="<?php echo $phone ?>" required="" >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Email:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="email" value="<?php echo $email ?>" required="" >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Office Address:</label>
<div class="col-sm-10">

    <input type="text" class="form-control"  name="address" value="<?php echo $address ?>" required="" >

</div></div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Privacy Policy:</label>
<div class="col-sm-10">
    <textarea class="form-control" name="privacy" ><?php echo $privacy ?></textarea>

    </div></div>

    <div class="form-group row">
<label class="col-sm-2 col-form-label">Terms & Conditions:</label>
<div class="col-sm-10">
    <textarea class="form-control" name="terms" ><?php echo $terms ?></textarea>

    </div></div>

    <div class="form-group row">
<label class="col-sm-2 col-form-label">Referal Bonus ($):</label>
<div class="col-sm-10">
    <select name="bonus" class="form-control">
        <option value="<?php echo $bonus ?>"><?php echo $bonus ?></option>
        <option  value="0">0</option>
        <option  value="5">5</option>
        <option value="10">10</option>
        <option value="20">20</option>
        <option value="50">50</option>
    </select>

    </div></div>

    <div class="form-group row">
<label class="col-sm-2 col-form-label">Site URL (e.g: example.com):</label>
<div class="col-sm-10">
    <input type="text" class="form-control"  name="url" value="<?php echo $url ?>" required="" >

    </div></div>

     <div class="form-group row">
<label class="col-sm-2 col-form-label">Returns Frequency:</label>
<div class="col-sm-10">
    <select name="tenure" class="form-control">
        <option value="<?php echo $tenure ?>"><?php echo $tenure ?></option>
        <option >Daily</option>
        <option>Weekly</option>
        <option>Monthly</option>
        
    </select>

    </div></div>
<div class="form-group row">
    <label class="col-sm-2 col-form-label">Email Verification When Account is Created?:</label>
<div class="col-sm-10">
    <select name="verify" class="form-control">
        <option value="<?php echo $verify ?>"><?php echo $verify ?></option>
        <option >Yes</option>
        <option >No</option>
        
        
    </select>

    </div></div>






    <input style="background-color: #2e8df7; color: white" type="submit" name="editsite" value="Update Site Info" class="form-control m-b-10">
</form>

<div class="card-block">

<h5 class="m-b-10">Manage Site Appearance</h5>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    <div class="form-group row">
<label class="col-sm-2 col-form-label">Site Logo:</label>
<div class="col-sm-10">

    <input type="file" class="form-control"  name="logo"  >

</div></div>
<input style="background-color: #2e8df7; color: white" type="submit" name="editlogo" value="Update Site Logo" class="form-control m-b-10">
</form>

<!-- <div class="form-group row">
<label class="col-sm-2 col-form-label">Site Favicon:</label>
<div class="col-sm-10">

    <input type="file" class="form-control"  name="favicon" value="<?php echo $favicon ?>"  >

</div></div> -->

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
