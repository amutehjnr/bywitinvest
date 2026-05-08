<?php include "../includes/conn.php";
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
header("Location:../login.html");
}



$query="SELECT*, SUM(amount) as kudi from deposit_tbl where u_id='$okk' and status='1'";
        $res=mysqli_query($conn,$query);
                while ($row=$res->fetch_assoc()) {
                    $bal=$row['kudi'];
                }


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
if ($amount>$bal) {
          echo ("<script LANGUAGE='JavaScript'>
    window.alert('Insuficient Fund');
    window.location.href='wallet.php';
    </script>");
            
}else{

    $stmt = $conn->prepare("INSERT INTO withdraw_tbl(wallet,amount,user,tdate)VALUES (?,?,?,?)");



        $stmt->bind_param('ssss',$wallet,$amount,$user,$tdate);





       if($stmt->execute()){

  
  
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
    }}}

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


</script>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    <div class="form-group row">
<label class="col-sm-2 col-form-label">Available Balance:</label>
<div class="col-sm-10">
        <input type="text" class="form-control" readonly="" name="bal" value="<?php echo '$'.' '.$bal ?>" >

</div></div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">Select Wallet for Withdrawal:</label>
<div class="col-sm-10">
        <select class="form-control" name="wallet">
                
                <?php
                    $sql="SELECT* from wallet_tbl where user='$okk'";
                            $res=mysqli_query($conn,$sql);
                            while ($row=$res->fetch_assoc()) {
                                $coin=$row['channel'];
                                 $addr=$row['address'];
                            echo "<option>$coin [$addr]</option>";
                            }

                ?>
                    

        </select>
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Amount ($):</label>
<div class="col-sm-10">

    
    <input type='number' class='form-control'
placeholder='Enter Withdrawal Amount Here' name='amount'>

</div></div>
        <input type="hidden" name="user" value="<?php echo $okk ?>">










    <input style="background-color: #2e8df7; color: white" type="submit" name="cashout" value="Withdraw" class="form-control m-b-10">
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
