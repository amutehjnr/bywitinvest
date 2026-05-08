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


$type=$_GET['type'];

$query="SELECT*, SUM(amount) as kudi from deposit_tbl where u_id='$okk' and status='1'";
        $res=mysqli_query($conn,$query);
                while ($row=$res->fetch_assoc()) {
                    $bal=$row['kudi'];
                }


if (isset($_POST['invest'])){
    $plan=$_POST['plan'];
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
    window.location.href='investment.php?type=1';
    </script>");
            
}else{

    
$sql = "INSERT INTO investment_tbl(plan,amount,user,tdate) VALUES ('{$plan}','{$amount}','{$user}','{$tdate}') ";





       
$finish = mysqli_query($conn,$sql);
if ($finish){
  
  
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Error');
    window.location.href='';
    </script>");                   

        header("location: investment-history.php");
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
<h5 class="m-b-10">Investment Plans</h5>
<p class="text-muted m-b-10">Investments that Guarantee Wealth</p>
<ul class="breadcrumb-title b-t-default p-t-10">
<li class="breadcrumb-item">
<a href="index.html"> <i class="fa fa-home"></i> </a>
</li>
<li class="breadcrumb-item"><a href="#!">Dashboard</a>
</li>
<li class="breadcrumb-item"><a href="#!">Investments</a>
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
        
        window.location.href="investment.php?type="+strUser;
    }
</script>
<form name="scriptform" method="POST" enctype="multipart/form-data">
    <div class="form-group row">
<label class="col-sm-2 col-form-label">Current Balance:</label>
<div class="col-sm-10">
        <input type="text" class="form-control" readonly="" name="bal" value="<?php echo '$'.' '.$bal ?>" >

</div></div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">Select Investment Plan:</label>
<div class="col-sm-10">
        <select id="catselect" onchange="optionsAlert()" class="form-control" name="plan">
                
                <option><?php echo $type ?></option>
                <option value="Plan1">Platinum $50-$500 [Return 6.5%, Every Week For 20 Weeks, Total 130% + Capital] </option>

                <option value="Plan2">Black Horse $501-$900 [Return 7.5%, Every Week For 20 Weeks, Total 150% + Capital] </option>

                <option value="Plan3">Crown Black Horse $901-$2400 [Return 9%, Every Week For 20 Weeks, Total 180% + Capital] </option>

                <option value="Plan4">Sliver Black Horse $2401-$4900 [Return 10%, Every Week For 20 Weeks, Total 200% + Capital] </option>

                <option value="Plan5">Gold Black Horse $4901-$7900 [Return 15%, Every Week For 20 Weeks, Total 300% + Capital] </option>

                <option value="Plan6">Cabro Black Horse $7901-$10000 [Return 25%, Every Week For 20 Weeks, Total 500% + Capital] </option>
                    

        </select>
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">Amount ($):</label>
<div class="col-sm-10">

    <?php 
    if ($type=='Plan1') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='50' max='500' name='amount'>"; } ?>
<?php
 if ($type=='Plan2') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='501' max='900' name='amount'>";  } ?>
<?php
if ($type=='Plan3') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='901' max='2400' name='amount'>"; } ?>
<?php
if ($type=='Plan4') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='2401' max='4900' name='amount'>"; } ?>
<?php
if ($type=='Plan5') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='4901' max='7900' name='amount'>"; } ?>
<?php
if ($type=='Plan6') {
    echo "<input type='number' class='form-control'
placeholder='Enter Investment Amount Here' min='7901' max='10000' name='amount'>"; }
?>

</div></div>
        <input type="hidden" name="user" value="<?php echo $okk ?>">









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





    <input style="background-color: #2e8df7; color: white" type="submit" name="invest" value="Invest in This Plan" class="form-control m-b-10">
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
