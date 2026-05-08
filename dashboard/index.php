<?php include "../includes/conn.php";
include "../links/func.php";
session_start();
$okk = $_SESSION['u_id'];
$uname = $_SESSION['uname'];
$roletyp = $_SESSION['type'];
$token = $_SESSION['token'];

// $ln =$_SESSION['lname'];
// $fn=$_SESSION['fname'];
// $on=$_SESSION['oname'];
$sql = "SELECT * FROM users_tbl WHERE u_id = '{$okk}' and type='1' and active='1' ";
$query = mysqli_query($conn,$sql);
if(mysqli_num_rows($query)>0){
$row = mysqli_fetch_assoc($query);
//echo ($row['token']);


}else{
header("Location:../login.php");
}

$sql = "SELECT*, SUM(amount) as zi FROM investment_tbl where user='$okk' ";
$query = mysqli_query($conn,$sql);
   while ($row=$query->fetch_assoc()) {
      $invest = $row['zi'];
   }
        

        $sql = "SELECT*, SUM(amount) as zi FROM deposit_tbl where u_id='$okk' and status='1'";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $dep = $row['zi'];
   }

        $sql = "SELECT*, SUM(amount) as zi FROM deposit_tbl where u_id='$okk' and status='0' ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $pendep = $row['zi'];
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

   $sq="SELECT tdate from investment_tbl where user='$okk' order by tdate DESC";
      $res=mysqli_query($conn,$sq);
        while ($chrow=$res->fetch_assoc()) {
          $mydate=$chrow['tdate'];
        }
   $tdate=date('Y-m-d');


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

   $relbal=$dep-$invest;
   $allprofit=$mprofit+$mydropings;
   $wbalance=$allprofit-($withdr+$withdr2)+$mybonus;
    

?>

<!DOCTYPE html>
<html lang="en">

                                           
<?php include "header.php" ;


?>
<body>
<?php 

$id=$okk;
                        $sql="SELECT* FROM users_tbl WHERE u_id='$id'";
                                $result=mysqli_query($conn,$sql);
                                    while ($row=$result->fetch_assoc()) {
                                        $tk=$row['go'];

                                        if ($tk==1) {
include "sidebar.php" ;
}}
?>
<?php
$id=$okk;
                        $sql="SELECT* FROM users_tbl WHERE u_id='$id'";
                                $result=mysqli_query($conn,$sql);
                                    while ($row=$result->fetch_assoc()) {
                                        $tk=$row['go'];

                                        if ($tk==1) {
                                          ?>
<div class="pcoded-content">
<div class="pcoded-inner-content">
<div class="main-body">
<div class="page-wrapper">

<div class="page-body">
<div class="row">

<!-- order-card start -->
<div class="col-md-6 col-xl-3">
<div class="card bg-c-blue order-card">
<div class="card-block">
<h6 class="m-b-20">Total Investments</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($invest) ?></span></h2>

<p class="m-b-0">Profit<span class="f-right"><?php echo '<b>'.'$'.$allprofit.'</b>' ?></span></p>


</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-green order-card">
<div class="card-block">
<h6 class="m-b-20">Total Deposits</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'. number_format($relbal) ?></span></h2>

</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-yellow order-card">
<div class="card-block">
<h6 class="m-b-20">Pending Deposits</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($pendep) ?></span></h2>

</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-pink order-card">
<div class="card-block">
<h6 class="m-b-20">Total Withdrawal</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($withdr+$withdr2) ?></span></h2>


</div>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card bg-c-pink order-card">
<div class="card-block">
<h6 class="m-b-20">Total Referal Bonus</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($mybonus) ?></span></h2>


</div>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card bg-c-blue order-card">
<div class="card-block">
<h6 class="m-b-20">Total Profit</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '<b>'.'$'.$allprofit.'</b>' ?></span></h2>
</div>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card bg-c-green order-card">
<div class="card-block">
<h6 class="m-b-20">Available Balance</h6>
<h2 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($wbalance) ?></span></h2>


</div>
</div>
</div>

<?php
}}
?>
<!-- order-card end -->

<!-- tabs card start -->

<?php




                        if (isset($_POST['verify'])) {
                            $token=$_POST['token'];
                            $id=$okk;

                            $sql="SELECT* FROM users_tbl WHERE u_id='$id'";
                                $result=mysqli_query($conn,$sql);
                                    while ($row=$result->fetch_assoc()) {
                                        $tk=$row['token'];
                                    }

                                    if ($tk==$token) {
                                        $upsql="UPDATE users_tbl SET go='1' WHERE u_id='$id'";
                                            $result=mysqli_query($conn,$upsql);
                                            if ($result) {
                                               echo ("<script LANGUAGE='JavaScript'>
    window.alert('Verification Successful!');
    window.location.href='index.php';
    </script>"); 
                                            }

                                    }else{
                                         echo ("<script LANGUAGE='JavaScript'>
    window.alert('Verification Error');
    window.location.href='index.php';
    </script>"); 
                                    }
                        }




                        ?>


<?php
$id = $okk;
$sql = "SELECT * FROM users_tbl WHERE u_id='$id'";
$result = mysqli_query($conn, $sql);

while ($row = $result->fetch_assoc()) {
$tk = $row['go'];
$tkk = null; // Initialize $tkk

if (isset($row['verify'])) {
$tkk = $row['verify'];
} else {
// Handle the case where 'verify' key is missing (optional)
echo "<!-- Warning: The 'verify' key is missing for user ID: " . htmlspecialchars($id) . " -->";
// You might want to log this or set a default value for $tkk
}

if ($tk == 0 ) {
?>

                                       
                                   <div class="col-sm-12">
<div class="card tabs-card">
<div class="card-block p-0">
<!-- Nav tabs -->
<ul class="nav nav-tabs md-tabs" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-toggle="tab" href="#home3" role="tab"><i class="fa fa-home"></i>Enter Email Verification Code</a>
<div class="slide"></div>
</li>


</ul>
<!-- Tab panes -->
<div class="tab-content card-block">
<div class="tab-pane active" id="home3" role="tabpanel">

<div class="table-responsive"> 
                        <form action='' method='POST'>
                                <label class="text-white">Enter Verification Code to Enjoy Full Benefits</label>
                                   <input type="text" name="token" class="form-control" placeholder="Enter Verification Code Here">
                                   <input type="submit" name="verify" value="Verify" class="form-control bg-primary">
                               </form>

<?php
                               }
 }
                               ?>
</div>

</div></div></div></div>
<?php
$id=$okk;
                        $sql="SELECT* FROM users_tbl WHERE u_id='$id'";
                                $result=mysqli_query($conn,$sql);
                                    while ($row=$result->fetch_assoc()) {
                                        $tk=$row['go'];

                                        if ($tk==1) {
                                          ?>
<!-- tabs card start -->
<div class="col-sm-12">
<div class="card tabs-card">
<div class="card-block p-0">
<!-- Nav tabs -->
<ul class="nav nav-tabs md-tabs" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-toggle="tab" href="#home3" role="tab"><i class="fa fa-home"></i>Recent Deposits</a>
<div class="slide"></div>
</li>
<li class="nav-item">
<a class="nav-link" data-toggle="tab" href="#profile3" role="tab"><i class="fa fa-key"></i>Recent Withdrawals</a>
<div class="slide"></div>
</li>

</ul>
<!-- Tab panes -->
<div class="tab-content card-block">
<div class="tab-pane active" id="home3" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>#</th>
<th>Date</th>
<th>Channel</th>
<th>Amount</th>
<th>Status</th>



</tr>
<tr>
<?php 
      $sql="SELECT* from deposit_tbl where u_id='$okk' order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $channel=$row['channel'];
             $amount=$row['amount'];
              $status=$row['status'];
              
              $id=$row['id'];
              $img=$row['img'];
          


?>
  
<td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>

<td><?php echo $channel ?></td>
<td><?php echo '$'. $amount ?></span></td>
<td><?php
  if ($status==0) {
   echo "<span class='label label-warning'>Pending</span>";
  }

 if ($status==1) {
   echo "<span class='label label-success'>Approved</span>";
  } 
    if ($status==2) {
   echo "<span class='label label-danger'>Rejected</span>";
  }
    ?>
  </td>

</tr>


<?php }
?>


</table>
</div>

</div>



<div class="tab-pane" id="profile3" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>#</th>
<th>Date</th>

<th>Wallet</th>
<th>Amount</th>
<th>Status</th>


</tr>
<tr>
<?php 
      $sql="SELECT* from withdraw_tbl where user='$okk' order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $channel=$row['wallet'];
             $amount=$row['amount'];
              $status=$row['status'];
              
              $id=$row['id'];
              
          


?>
  <td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>

<td><?php echo $channel ?></td>
<td><?php echo '$'. $amount ?></span></td>
<td><?php
  if ($status==0) {
   echo "<span class='label label-warning'>Pending</span>";
  }

 if ($status==1) {
   echo "<span class='label label-success'>Paid</span>";
  } 
   
    ?>
  </td>

</tr>


<?php }
?>
  



</tr>
</table>
</div>

</div>
</div>
</div>
</div>
</div>
<!-- tabs card end -->
<?php
}}
?>


</div>
</div>

<div id="styleSelector">

</div>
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
<p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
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
<!-- am chart -->
<script src="assets/pages/widget/amchart/amcharts.min.js"></script>
<script src="assets/pages/widget/amchart/serial.min.js"></script>
<!-- Chart js -->
<script type="text/javascript" src="assets/js/chart.js/Chart.js"></script>
<!-- Todo js -->
<script type="text/javascript " src="assets/pages/todo/todo.js "></script>
<!-- Custom js -->
<script type="text/javascript" src="assets/pages/dashboard/custom-dashboard.min.js"></script>
<script type="text/javascript" src="assets/js/script.js"></script>
<script type="text/javascript " src="assets/js/SmoothScroll.js"></script>
<script src="assets/js/pcoded.min.js"></script>
<script src="assets/js/vartical-demo.js"></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
</body>

</html>
