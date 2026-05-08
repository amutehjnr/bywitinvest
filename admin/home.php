<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "../includes/conn.php";
require_once("../PHPMailer-master/src/PHPMailer.php");
require_once("../PHPMailer-master/src/SMTP.php");
require_once("../PHPMailer-master/src/Exception.php");
include "../links/func.php";
session_start();
$okk = $_SESSION['u_id'];
$uname = $_SESSION['uname'];
$uux = $_SESSION['type'];

// $ln =$_SESSION['lname'];
// $fn=$_SESSION['fname'];
// $on=$_SESSION['oname'];
$sql = "SELECT * FROM users_tbl WHERE u_id = '{$okk}' and type='5544' ";
$query = mysqli_query($conn,$sql);
if(mysqli_num_rows($query)>0){
$row = mysqli_fetch_assoc($query);
//echo ($row['token']);

}else{
header("Location:../login.php");
}

$sql = "SELECT*, SUM(amount) as zi FROM investment_tbl ";
$query = mysqli_query($conn,$sql);
   while ($row=$query->fetch_assoc()) {
      $invest = $row['zi'];
   }
        

        $sql = "SELECT*, SUM(amount) as zi FROM deposit_tbl where status='1'";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $dep = $row['zi'];
   }

        $sql = "SELECT* FROM deposit_tbl where status='0' ";
$query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)>=0){
        $pendep = mysqli_num_rows($query);
      
   }

        $sql = "SELECT* FROM withdraw_tbl where status='0' ";
$query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)>=0){
        $withdr = mysqli_num_rows($query);
     
   }

   $sql = "SELECT*, SUM(amount) as zi FROM top_profit_tbl where user='$okk'  ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
      $mprofit = $row['zi'];
   }

   $sql = "SELECT SUM(rates*amount*mature) as profit FROM investment_tbl where mature>'0'  ";
$query = mysqli_query($conn,$sql);
    while ($row=$query->fetch_assoc()) {
       
     
      $mydropings=$row['profit'];
       
      

   }

$relbal=$dep-$invest;
 $allprofit=$mprofit+$mydropings;

   if (isset($_POST['approve'])){
    $status = 1;
    $usr =$_POST['id'];
    $paye =$_POST['paye'];
    $chan =$_POST['channel'];
    $ammtt =$_POST['amount'];
      
                                    
           
    
        $sql = "UPDATE deposit_tbl SET 
    status = '{$status}'
       
   
  
   WHERE id='$usr' ";
   $result=mysqli_query($conn,$sql);

   if($result){

    $sql="SELECT* FROM smtp_tbl";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $host=$row['host'];
            $emaill=$row['email'];
            $passw=$row['pass'];
            $name=$row['name'];
            $port=$row['port'];
        }

        $sql = "SELECT * FROM users_tbl WHERE u_id = '{$paye}' ";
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
    $mail->Subject = 'Deposit Approved';
    $mail->Body = "Your Deposit has been approved and confirmed. Check your wallet balance for updates. Thank you for choosing $name. Your Deposit Details are as below:<br>
                    <h5><b>Channel: $chan</b></h5>
                    <h5><b>Amout: $ $ammtt</b></h5>
                    



                    ";
   

    $mail->AddAddress($em);


     if($mail->Send()) { 

    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");
    }}}

    if (isset($_POST['reject'])){
    $status = 2;
    $usr =$_POST['id'];
      
                                    
           
    
        $sql = "UPDATE deposit_tbl SET 
    status = '{$status}'
       
   
  
   WHERE id='$usr' ";
   $result=mysqli_query($conn,$sql);

   if($result){
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");
    }}

    if (isset($_POST['pay'])){
    $status = 1;
    $usr =$_POST['id'];
    $payo =$_POST['payo'];
    $ammtt =$_POST['amount'];
    $chan =$_POST['channel'];
      
                                    
           
    
        $sql = "UPDATE withdraw_tbl SET 
    status = '{$status}'
       
   
  
   WHERE id='$usr' ";
   $result=mysqli_query($conn,$sql);

   if($result){

    $sql="SELECT* FROM smtp_tbl";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $host=$row['host'];
            $emaill=$row['email'];
            $passw=$row['pass'];
            $name=$row['name'];
            $port=$row['port'];
        }

        $sql = "SELECT * FROM users_tbl WHERE u_id = '{$payo}' ";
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
    $mail->Subject = 'Withdrawal Approved';
    $mail->Body = "Your Withdrawal has been approved and confirmed. Check your wallet balance for updates. Thank you for choosing $name. Your Withdrawal Details are as below:<br>
                    <h5><b>Channel: $chan</b></h5>
                    <h5><b>Amount: $ $ammtt</b></h5>
                    



                    ";
   

    $mail->AddAddress($em);


     if($mail->Send()) { 
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Error');
    window.location.href='';
    </script>");
    }}}

?>

<!DOCTYPE html>
<html lang="en">
<?php include "header.php" ?>
<body>
<?php include "sidebar.php" ?>
<div class="pcoded-content">
<div class="pcoded-inner-content">
<div class="main-body">
<div class="page-wrapper">

<div class="page-body">
<div class="row">

<!-- order-card start -->
<div class="col-md-6 col-xl-3">
<div class="card bg-c-yellow order-card">
<div class="card-block">
<h6 class="m-b-20">Total Investments</h6>
<h5 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'.number_format($invest) ?></span></h5>
<p class="m-b-0">Profit<span class="f-right"><?php echo '<b>'.'$'.number_format($allprofit).'</b>' ?></span></p>

</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-yellow order-card">
<div class="card-block">
<h6 class="m-b-20">Total Deposits</h6>
<h5 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo '$'. number_format($relbal) ?></span></h5>

</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-yellow order-card">
<div class="card-block">
<h6 class="m-b-20">Pending Deposits</h6>
<h5 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo number_format($pendep) ?></span></h5>



</div>
</div>
</div>
<div class="col-md-6 col-xl-3">
<div class="card bg-c-yellow order-card">
<div class="card-block">
<h6 class="m-b-20">Pending Withdrawal</h6>
<h5 class="text-right"><i class="ti-wallet f-left"></i><span><?php echo number_format($withdr) ?></span></h5>

</div>
</div>
</div>
<!-- order-card end -->


<!-- statustic and process end -->
<!-- tabs card start -->
<div class="col-sm-12">
<div class="card tabs-card">
<div class="card-block p-0">
<!-- Nav tabs -->
<ul class="nav nav-tabs md-tabs" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-toggle="tab" href="#home3" role="tab"><i class="fa fa-home"></i>Deposits</a>
<div class="slide"></div>
</li>
<li class="nav-item">
<a class="nav-link" data-toggle="tab" href="#profile3" role="tab"><i class="fa fa-key"></i>Withdrawals</a>
<div class="slide"></div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="tab" href="#profile4" role="tab"><i class="fa fa-key"></i>Investments</a>
<div class="slide"></div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="tab" href="#profile5" role="tab"><i class="fa fa-key"></i>Profits</a>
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
<th>Username</th>
<th>Channel</th>
<th>Amount</th>
<th>Status</th>
<th>Operation</th>


</tr>
<tr>
<?php 
      $sql="SELECT* from deposit_tbl inner join users_tbl on deposit_tbl.u_id=users_tbl.u_id where type='1' order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $channel=$row['channel'];
             $amount=$row['amount'];
              $status=$row['status'];
              $uname=$row['uname'];
              $id=$row['id'];
              $img=$row['img'];
              $paye=$row['u_id'];
          


?>
  
<td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>
<td><?php echo $uname ?></td>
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
<td>
  <form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $id ?>">
    <input type="hidden" name="paye" value="<?php echo $paye ?>">
    <input type="hidden" name="channel" value="<?php echo $channel ?>">
    <input type="hidden" name="amount" value="<?php echo $amount ?>">
    <button type="submit" name="approve" class="label label-success">Approve</button>
    <button type="submit" name="reject" class="label label-danger">Reject</button>
    <a  href="../dashboard/<?php echo $img ?>" target='blank' class="label label-primary" name="img">View Proof</a>
  </form>
</td>
</tr>


<?php }
?>


</table>
</div>
<div class="text-center">
<button class="btn btn-outline-primary btn-round btn-sm">Load More</button>
</div>
</div>



<div class="tab-pane" id="profile3" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>#</th>
<th>Date</th>
<th>User Name</th>
<th>Wallet</th>
<th>Amount</th>
<th>Status</th>

<th>Operation</th>
</tr>
<tr>
<?php 
      $sql="SELECT* from withdraw_tbl inner join users_tbl on withdraw_tbl.user=users_tbl.u_id where type='1' order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $channel=$row['wallet'];
             $amount=$row['amount'];
              $status=$row['status'];
              $uname=$row['uname'];
              $id=$row['id'];
              $payo=$row['user'];
              
          


?>
  <td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>
<td><?php echo $uname ?></td>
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
<td>
  <form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $id ?>">
    <input type="hidden" name="channel" value="<?php echo $channel ?>">
    <input type="hidden" name="amount" value="<?php echo $amount ?>">
    <input type="hidden" name="payo" value="<?php echo $payo ?>">
    <button type="submit" name="pay" class="label label-success">Pay</button>
    
    
  </form>
</td>
</tr>


<?php }
?>
  



</tr>
</table>
</div>
<div class="text-center">
<button class="btn btn-outline-primary btn-round btn-sm">Load More</button>
</div>
</div>


<div class="tab-pane" id="profile4" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>#</th>
<th>Date</th>
<th>User Name</th>
<th>Plan</th>
<th>Amount</th>


</tr>
<tr>
<?php 
      $sql="SELECT* from investment_tbl inner join users_tbl on investment_tbl.user=users_tbl.u_id where type='1' order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $plan=$row['plan'];
             $amount=$row['amount'];
              $rate=$row['rates'];
              $uname=$row['uname'];
              $id=$row['id'];
              
              
          


?>
  <td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>
<td><?php echo $uname ?></td>
<td><?php echo $plan ?></td>
<td><?php echo '$'. $amount ?></span></td>


</tr>


<?php }
?>
  



</tr>
</table>
</div>
<div class="text-center">
<button class="btn btn-outline-primary btn-round btn-sm">Load More</button>
</div>
</div>

<div class="tab-pane" id="profile5" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>#</th>
<th>Date</th>
<th>User Name</th>
<th>Plan</th>
<th>Amount</th>
<th>Profit</th>

</tr>
<tr>
<?php 
      $sql="SELECT* from investment_tbl inner join users_tbl on investment_tbl.user=users_tbl.u_id where type='1' and mature>'0' order by id desc ";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $plan=$row['plan'];
             $amount=$row['amount'];
              $rate=$row['rates'];
              $uname=$row['uname'];
              $id=$row['id'];
              $mature=$row['mature'];
              // $ri=$row['ri'];
              // $amt=$row['amt'];
              $profit=$rate*$amount*$mature;

              
              
          


?>
  <td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>
<td><?php echo $uname ?></td>
<td><?php echo $plan ?></td>
<td><?php echo '$'. $amount ?></span></td>

<td><?php
  echo $profit
    ?>
  </td>

</tr>


<?php }
?>
  



</tr>
</table>
</div>
<div class="text-center">
<button class="btn btn-outline-primary btn-round btn-sm">Load More</button>
</div>
</div>

<div class="tab-pane" id="settings3" role="tabpanel">

<div class="table-responsive">
<table class="table">
<tr>
<th>Image</th>
<th>Product Code</th>
<th>Customer</th>
<th>Purchased On</th>
<th>Status</th>
<th>Transaction ID</th>
</tr>
<tr>
<td><img src="assets/images/product/prod1.jpg" alt="prod img" class="img-fluid"></td>
<td>PNG002413</td>
<td>Jane Elliott</td>
<td>06-01-2017</td>
<td><span class="label label-primary">Shipping</span></td>
<td>#7234421</td>
</tr>
<tr>
<td><img src="assets/images/product/prod2.jpg" alt="prod img" class="img-fluid"></td>
<td>PNG002344</td>
<td>John Deo</td>
<td>05-01-2017</td>
<td><span class="label label-danger">Faild</span></td>
<td>#7234486</td>
</tr>
</table>
</div>
<div class="text-center">
<button class="btn btn-outline-primary btn-round btn-sm">Load More</button>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- tabs card end -->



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
