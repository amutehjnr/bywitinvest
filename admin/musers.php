<?php include "../includes/conn.php";
include "../links/func.php";
session_start();
$okk = $_SESSION['u_id'];
$uname = $_SESSION['uname'];
$uux = $_SESSION['type'];

// $ln =$_SESSION['lname'];
// $fn=$_SESSION['fname'];
// $on=$_SESSION['oname'];
$sql = "SELECT * FROM users_tbl WHERE u_id = '{$okk}' and type='$uux' ";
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

   if (isset($_POST['app'])){
    $statu = '1';
    $usr =$_POST['u_id'];
      
                                    
           
    
        $sql = "UPDATE users_tbl SET 
    active = '{$statu}'
       
   
  
   WHERE u_id='$usr' ";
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

    if (isset($_POST['reject'])){
    $status = '0';
    $usr =$_POST['u_id'];
      
                                    
           
    
        $sql = "UPDATE users_tbl SET 
    active = '{$status}'
       
   
  
   WHERE u_id='$usr' ";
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
      
                                    
           
    
        $sql = "UPDATE withdraw_tbl SET 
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


<!-- order-card end -->


<!-- statustic and process end -->
<!-- tabs card start -->
<div class="col-sm-12">
<div class="card tabs-card">
<div class="card-block p-0">
<!-- Nav tabs -->
<ul class="nav nav-tabs md-tabs" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-toggle="tab" href="#home3" role="tab"><i class="fa fa-home"></i>User Management</a>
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
<th>Username</th>
<th>Password</th>
<th>Email</th>

<th>Full Name</th>

<th>Status</th>
<th>Operation</th>


</tr>
<tr>
<?php 
      $sql="SELECT* from users_tbl where type='1' order by u_id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $uname=$row['uname'];
            $email=$row['email'];
             
              $name=$row['fname']." ".$row['lname'];
              $active=$row['active'];
              $pw=$row['pass'];
              $usr=$row['u_id'];
              
              
          


?>
  
<td><?php echo $sn++ ?></td>
<td><?php echo $uname ?></td>
<td><?php echo $pw ?></td>
<td><?php echo $email ?></td>

<td><?php echo $name ?></span></td>






<td><?php
  if ($active==0) {
   echo "<span class='label label-danger'>Banned</span>";
  }

 if ($active==1) {
   echo "<span class='label label-success'>Active</span>";
  } 
   
    ?>
  </td>
<td>
  <form action="" method="POST">
    <input type="hidden" name="u_id" value="<?php echo $usr ?>">
    <button type="submit" name="app" class="label label-success">Activate</button>
    <button type="submit" name="reject" class="label label-danger">Ban</button>
    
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
<th>Password</th>
<th>Wallet</th>
<th>Amount</th>
<th>Status</th>

<th>Operation</th>
</tr>
<tr>
<?php 
      $sql="SELECT* from withdraw_tbl inner join users_tbl on withdraw_tbl.user=users_tbl.u_id order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            
           $tdate=$row['tdate'];
            $channel=$row['wallet'];
             $amount=$row['amount'];
              $status=$row['status'];
              $uname=$row['uname'];
              $id=$row['id'];
              $pw=$row['pass'];
              
          


?>
  <td><?php echo $sn++ ?></td>
<td><?php echo $tdate ?></td>
<td><?php echo $uname ?></td>
<td><?php echo $pw ?></td>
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
