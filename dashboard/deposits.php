<?php include "../includes/conn.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP; // If you're using SMTP

require __DIR__ . '/../PHPMailer-master/src/Exception.php';
require __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer-master/src/SMTP.php'; // If you're using SMTP
include "../links/func.php";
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


$type=$_GET['type'];



if (isset($_POST['paid'])){
    $type=$_GET['type'];
    $channel = $_POST['chan'];
    $amount = $_POST['amount'];
    $tdate=date('Y-m-d');
    

    $namephoto = $_FILES["img"]["name"];
  $size      = $_FILES["img"]["size"];
  $tmp_location_photo = $_FILES["img"]["tmp_name"];
  $typephoto = $_FILES["img"]["type"];

  $target_dir = "assets/proof/";

  $target_file = $target_dir .rand(). basename($namephoto);

    

    
$sql = "INSERT INTO deposit_tbl(channel,amount,img,tdate,u_id) VALUES ('{$channel}','{$amount}','{$target_file}','{$tdate}','{$okk}') ";





       
$finish = mysqli_query($conn,$sql);
if ($finish){
  move_uploaded_file($tmp_location_photo, $target_file);

  $sql="SELECT* FROM smtp_tbl";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $host=$row['host'];
            $emaill=$row['email'];
            $passw=$row['pass'];
            $name=$row['name'];
            $port=$row['port'];
        }

        $sql = "SELECT * FROM users_tbl WHERE u_id = '{$okk}' ";
            $result=mysqli_query($conn,$sql);
                while ($row=$result->fetch_assoc()) {
                    $em=$row['email'];
                }
          
// $sql="SELECT* from info_tbl where info_id='1'";
//     $result=mysqli_query($conn,$sql);
//         while ($row=$result->fetch_assoc()) {
//             $sitename=$row['sitename'];
//             $siteinfo=$row['siteinfo'];
//             $about=$row['about'];
//             $phones=$row['phone'];
//             $emails=$row['email'];
//             $address=$row['address'];
//             $privacy=$row['privacy'];
//             $terms=$row['terms'];
//             $logo=$row['logo'];
//             $favicon=$row['favicon'];
//         }
  
        
            
    $mail = new PHPMailer();
    //Tell PHPMailer to use SMTP
    $mail->isSMTP();
    //Enable SMTP debugging
    // 0 = off (for production use)
    // 1 = client messages
    // 2 = client and server 
$mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true; // authentication enabled
    $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
    $mail->Host = "$host";
    $mail->Port = "$port";
    $mail->IsHTML(true);
    $mail->Username = "$emaill";
    $mail->Password = "$passw";
    $mail->SetFrom("$emaill","$name");
    $mail->Subject = 'Pending Deposit Recorded';
    $mail->Body = "Thank your for your Deposit. Once approved, You will get a confirmation message. Thank you for choosing $name. Your Deposit Details are as below:<br>
                    <h5><b>Channel: $channel</b></h5><br>
                    <h5><b>Amout: $amount</b></h5><br>
                    <h5><b>Date: $tdate</b></h5><br>



                    ";
   

    $mail->AddAddress($em);


     if($mail->Send()) { 

         $mail = new PHPMailer();
    //Tell PHPMailer to use SMTP
    $mail->isSMTP();
    //Enable SMTP debugging
    // 0 = off (for production use)
    // 1 = client messages
    // 2 = client and server 
$mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true; // authentication enabled
    $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
    $mail->Host = "$host";
    $mail->Port = "$port";
    $mail->IsHTML(true);
    $mail->Username = "$emaill";
    $mail->Password = "$passw";
    $mail->SetFrom("$emaill","$name");
    $mail->Subject = 'New Deposit';
    $mail->Body = "A New Deposit just Occured on $name. Deposit Details are as below:<br>
                    <h5><b>Channel: $channel</b></h5><br>
                    <h5><b>Amout: $amount</b></h5><br>
                    <h5><b>Date: $tdate</b></h5><br>



                    ";
   

    $mail->AddAddress($emaill);


     if($mail->Send()) { 
  
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Error');
    window.location.href='';
    </script>");                   

        header("location: deposits.php");
    }}}}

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
<h5 class="m-b-10">Deposit Funds to Wallet</h5>
<p class="text-muted m-b-10">Top up your Wallet Balance Intantly</p>
<ul class="breadcrumb-title b-t-default p-t-10">
<li class="breadcrumb-item">
<a href="index.html"> <i class="fa fa-home"></i> </a>
</li>
<li class="breadcrumb-item"><a href="#!">Dashboard</a>
</li>
<li class="breadcrumb-item"><a href="#!">Deposits</a>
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

<script language="JavaScript" type="text/JavaScript">
    function optionsAlert(){
        var e = document.getElementById("catselect");
        var strUser = e.options[e.selectedIndex].value;
        
        window.location.href="deposits.php?type="+strUser;
    }
</script>
<form name="scriptform" method="POST" enctype="multipart/form-data">
<div class="form-group row">
<label class="col-sm-2 col-form-label">Select Crypto to Deposit:</label>
<div class="col-sm-10">
        <select id="catselect" onchange="optionsAlert()" class="form-control" name="chan">
                <option><?php echo $type ?></option>
                <option value="BTC">BTC</option>
                    <option value="ETH">ETH</option>
                    <option value="USDT">USDT</option>

        </select>
</div>
</div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">Amount ($):</label>
<div class="col-sm-10">
<input type="text" class="form-control"
placeholder="Enter Amount" name="amount">
</div></div>

<div class='form-group row flexContainer'>
<label class='col-sm-2 col-form-label'>Wallet Address:</label>
<div class='col-sm-10'>


<?php if ($type=='BTC') {
    echo "<div class='form-group row'>

<div class='col-sm-10'>
<input type='text' class='form-control'
value='$baddr' readonly='readonly'>
</div></div><br>";
    echo "<img src='../boss/$bqrcode' class='img-responsive'>";


} ?>


<?php if ($type=='ETH') {
    echo "<div class='form-group row'>

<div class='col-sm-10'>
<input type='text' class='form-control'
value='$eaddr' readonly='readonly'>
</div></div><br>";
    echo "<img src='../boss/$eqrcode' class='img-responsive'>";
} ?>

<?php if ($type=='USDT') {
    echo "<div class='form-group row'>

<div class='col-sm-10'>
<input type='text' class='form-control'
value='$usaddr' readonly='readonly'>
</div></div><br>";
    echo "<img src='../boss/$usqrcode' class='img-responsive'>";
} ?>

<?php if ($type=='') {
    # code...


 
} ?>


<script src="dist/clipboard.min.js"></script>
 <script>
      var clipboard = new ClipboardJS('.btn');

      clipboard.on('success', function (e) {
        console.log(e);
      });

      clipboard.on('error', function (e) {
        console.log(e);
      });
    </script>

    <script type="text/javascript">
        document.getElementById("foo").value = getSavedValue("foo");    // set the value to this input
        document.getElementById("txt_2").value = getSavedValue("txt_2");   // set the value to this input
        /* Here you can add more inputs to set value. if it's saved */

        //Save the value function - save it to localStorage as (ID, VALUE)
        function saveValue(e){
            var id = e.id;  // get the sender's id to save it . 
            var val = e.value; // get the value. 
            localStorage.setItem(id, val);// Every time user writing something, the localStorage's value will override . 
        }

        //get the saved value function - return the value of "v" from localStorage. 
        function getSavedValue  (v){
            if (!localStorage.getItem(v)) {
                return "";// You can change this to your defualt value. 
            }
            return localStorage.getItem(v);
        }
</script>

</div>
</div>


<div class="form-group row">
<label class="col-sm-2 col-form-label">Upload Proof of Deposit:</label>
<div class="col-sm-10">
<input type="file" class="form-control" name="img">
</div>
</div>
    <input style="background-color: #2e8df7; color: white" type="submit" name="paid" value="I Have Paid" class="form-control m-b-10">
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
