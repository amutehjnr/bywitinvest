<?php include "../includes/conn.php";
session_start();

require("../PHPMailer-master/src/PHPMailer.php");
  require("../PHPMailer-master/src/SMTP.php");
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
header("Location:../login.html");
}



$query="SELECT*, SUM(amount) as kudi from deposit_tbl where u_id='$okk' and status='1'";
        $res=mysqli_query($conn,$query);
                while ($row=$res->fetch_assoc()) {
                    $bal=$row['kudi'];
                }

                $sql = "SELECT*, SUM(amount) as zi FROM withdraw_tbl where user='$okk' and status='0' ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $withdr = $row['zi'];
   }

   $sql = "SELECT*, SUM(amount) as zi FROM withdraw_tbl where user='$okk' and status='1' ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $withdr2 = $row['zi'];
   }

   $sql = "SELECT*, SUM(amount) as zi FROM top_profit_tbl where user='$okk'  ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $mprofit = $row['zi'];
   }

   $sql = "SELECT SUM(rates*amount*mature) as profit FROM investment_tbl where user='$okk' and mature>'0'  ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
       
     
      $mydropings=$row['profit'];
       
      

   }

$sql = "SELECT SUM(invested*bonus) as bonus FROM users_tbl where ref='$okk' and invested='1'  ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
       
     
      $mybonus=$row['bonus'];
       
      

   }
   
   $allprofit=$mprofit+$mydropings;
   $wbalance=$allprofit-($withdr+$withdr2)+$mybonus;


if (isset($_POST['cashout'])){
    $wallet=$_POST['wallet'];
    $user = $_POST['user'];
    $amount = $_POST['amount'];
    $tdate=date('Y-m-d');
    
$query="SELECT*, SUM(amount) as kudi from deposit_tbl where u_id='$user' and status='1'";
        $res=mysqli_query($conn,$query);
                while ($row=$res->fetch_assoc()) {
                    $bal=$row['kudi'];
                }
if ($amount>$wbalance) {
          echo ("<script LANGUAGE='JavaScript'>
    window.alert('Insuficient Fund');
    window.location.href='wallet.php';
    </script>");
            
}else{

    
$sql = "INSERT INTO withdraw_tbl(wallet,amount,user,tdate) VALUES ('{$wallet}','{$amount}','{$user}','{$tdate}') ";





       
$finish = mysqli_query($conn,$sql);
if ($finish){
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
  
        
            
    $mail = new PHPMailer\PHPMailer\PHPMailer();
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
    $mail->Subject = 'Withdrawal Request Recorded';
    $mail->Body = "Thank your for your Withdrawal Request. Once approved, You will get a confirmation message. Thank you for choosing $name. Your Withdrawal Details are as below:<br>
                    
                    <h5><b>Amout: $ $amount</b></h5>
                    <h5><b>Wallet: $ $wallet</b></h5>
                    <h5><b>Date: $tdate</b></h5>



                    ";
   

    $mail->AddAddress($em);


     if($mail->Send()) { 

        $mail = new PHPMailer\PHPMailer\PHPMailer();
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
    $mail->Subject = 'Withdrawal Request Recorded';
    $mail->Body = "A New Withdrawal Request just occured on $name.Withdrawal Details are as below:<br>
                    
                    <h5><b>Amout: $ $amount</b></h5>
                    <h5><b>Wallet: $ $wallet</b></h5>
                    <h5><b>Date: $tdate</b></h5>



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

        header("location: Withdraws.php");
    }}}}}

    if (isset($_POST['cashout2'])){
    $wallet=$_POST['wallet'];
    $user = $_POST['user'];
    $amount = $_POST['amount'];
    $tdate=date('Y-m-d');
    
$query="SELECT*, SUM(amount) as kudi from deposit_tbl where u_id='$user' and status='1'";
        $res=mysqli_query($conn,$query);
                while ($row=$res->fetch_assoc()) {
                    $bal=$row['kudi'];
                }
if ($amount>$wbalance) {
          echo ("<script LANGUAGE='JavaScript'>
    window.alert('Insuficient Fund');
    window.location.href='wallet.php';
    </script>");
            
}else{

    
$sql = "INSERT INTO withdraw_tbl(wallet,amount,user,tdate) VALUES ('{$wallet}','{$amount}','{$user}','{$tdate}') ";





       
$finish = mysqli_query($conn,$sql);
if ($finish){
  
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
  
        
            
    $mail = new PHPMailer\PHPMailer\PHPMailer();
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
    $mail->Subject = 'Withdrawal Request Recorded';
    $mail->Body = "Thank your for your Withdrawal Request. Once approved, You will get a confirmation message. Thank you for choosing $name. Your Withdrawal Details are as below:<br>
                    
                    <h5><b>Amout: $ $amount</b></h5>
                    <h5><b>Wallet:  $wallet</b></h5>
                    <h5><b>Date: $tdate</b></h5>



                    ";
   

    $mail->AddAddress($em);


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

        header("location: Withdraws.php");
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
<h5 class="m-b-10">Withdraw Funds</h5>
<p class="text-muted m-b-10">Get your Investments straight to your Account</p>
<ul class="breadcrumb-title b-t-default p-t-10">
<li class="breadcrumb-item">
<a href="index.html"> <i class="fa fa-home"></i> </a>
</li>
<li class="breadcrumb-item"><a href="#!">Dashboard</a>
</li>
<li class="breadcrumb-item"><a href="#!">Withdraw</a>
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
<h5 class="m-b-10">Withdraw Via Crypto Currency</h5>

</script>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    <div class="form-group row">
<label class="col-sm-2 col-form-label">Available Balance:</label>
<div class="col-sm-10">
        <input type="text" class="form-control" readonly="" name="bal" value="<?php echo '$'.' '.$wbalance ?>" >

</div></div>
<div class="form-group row">
    <label class="col-sm-2 col-form-label">Select Wallet for Withdrawal:</label>
    <div class="col-sm-10">
    <?php
       $sql = "SELECT* FROM wallet_tbl where user='$okk' ";
$query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)<1){
        $walletnum = mysqli_num_rows($query);
     echo "No Wallet Created Yet. <a href='wallet.php'>Click Here to Create One Now</a>";
     }else{
echo "        <select class='form-control' name='wallet' required=''>";
         

        
                    $sql="SELECT* from wallet_tbl where user='$okk'";
                            $res=mysqli_query($conn,$sql);
                            while ($row=$res->fetch_assoc()) {
                                $coin=$row['channel'];
                                 $addr=$row['address'];
                            echo "<option>$coin [$addr]</option>";
                            }
}
                ?>
                

        </select>
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Amount ($):</label>
<div class="col-sm-10">

    
    <input type='number' class='form-control'
placeholder='Enter Withdrawal Amount Here' name='amount' required="">

</div></div>
        <input type="hidden" name="user" value="<?php echo $okk ?>">










    <input style="background-color: #2e8df7; color: white" type="submit" name="cashout" value="Withdraw Via Crypto" class="form-control m-b-10">
</form>

</div></hr>







<div class="card-block">
<h5 class="m-b-10">Withdraw Via Bank Account</h5>

</script>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    <div class="form-group row">
<label class="col-sm-2 col-form-label">Available Balance:</label>
<div class="col-sm-10">
        <input type="text" class="form-control" readonly="" name="bal" value="<?php echo '$'.' '.$wbalance ?>" >

</div></div>
<div class="form-group row">
    <label class="col-sm-2 col-form-label">Select Account for Withdrawal:</label>
    <div class='col-sm-10'>
    <?php
       $sql = "SELECT* FROM bank_tbl where user='$okk' ";
$query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)<1){
        $walletnum = mysqli_num_rows($query);
     echo "No Bank Account Created Yet. <a href='wallet.php'>Click Here to Create One Now</a>";
   }else{
echo "        <select class='form-control' name='wallet' required=''>";
                
                
                    $sql="SELECT* from bank_tbl where user='$okk'";
                            $res=mysqli_query($conn,$sql);
                            while ($row=$res->fetch_assoc()) {
                                $bname=$row['bname'];
                                 $bnumber=$row['bnumber'];
                                 $accname=$row['accname'];
                                 $baddr=$row['baddr'];
                                 $route=$row['route'];
                                 $swift=$row['swift'];
                            echo "<option>$bname [$accname/$bnumber/$baddr/$route/$swift]</option>";
                            }
}  
                ?>
                    

        </select>
</div>
</div>



<div class="form-group row">
<label class="col-sm-2 col-form-label">Amount ($):</label>
<div class="col-sm-10">

    
    <input type='number' class='form-control'
placeholder='Enter Withdrawal Amount Here' name='amount' required="">

</div></div>
        <input type="hidden" name="user" value="<?php echo $okk ?>">










    <input style="background-color: #2e8df7; color: white" type="submit" name="cashout2" value="Withdraw Via Bank" class="form-control m-b-10">
</form>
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
