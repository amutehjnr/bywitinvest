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

if (isset($_POST['go'])){
    $name = $_POST['name'];
    
     $msg = $_POST['msg'];
      $location = $_POST['location'];
    
    

    $namephoto = $_FILES["img"]["name"];
  $size      = $_FILES["img"]["size"];
  $tmp_location_photo = $_FILES["img"]["tmp_name"];
  $typephoto = $_FILES["img"]["type"];

  $target_dir = "uploads/";

  $target_file = $target_dir .rand(). basename($namephoto);

    

    
$sql = "INSERT INTO testimonial_tbl(name,msg,location,pic) VALUES ('{$name}','{$msg}','{$location}','{$target_file}') ";
  
$finish = mysqli_query($conn,$sql);
if ($finish){
  move_uploaded_file($tmp_location_photo, $target_file);
  
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Successful');
    window.location.href='';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Error');
    window.location.href='';
    </script>");                   

        
    }}
if (isset($_GET['id'])){
            $id = (int)$_GET['id'];

$sql = "DELETE FROM testimonial_tbl WHERE id='".$id."'";
    if (mysqli_query($conn,$sql) === TRUE) {
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Record Deleted');
    window.location.href='testimonial.php';
    </script>");
} else {
    echo '<script language="javascript">';
echo 'alert("Error Deleting Record")';
echo '</script>';
}
}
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

<!-- order-card end -->


<!-- statustic and process end -->
<!-- tabs card start -->
<div class="col-sm-12">
<div class="card tabs-card">
<div class="card-block p-0">
<!-- Nav tabs -->
<ul class="nav nav-tabs md-tabs" role="tablist">
<li class="nav-item">
<a class="nav-link active" data-toggle="tab" href="#home3" role="tab"><i class="fa fa-home"></i>Testimonial</a>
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
<th>Name</th>
<th>Message</th>
<th>Location</th>
<th>Picture</th>

<th>Operation</th>


</tr>
<tr>
<?php 
      $sql="SELECT* from testimonial_tbl  order by id desc";
        $result= mysqli_query($conn,$sql);
        $sn=1;
          while ($row=$result->fetch_assoc()) {
            $id=$row['id'];
           $name=$row['name'];
            $msg=$row['msg'];
            $location=$row['location'];
             $pic=$row['pic'];
              
          


?>
  
<td><?php echo $sn++ ?></td>
<td><?php echo $name ?></td>
<td><?php echo $msg ?></td>
<td><?php echo $location ?></td>
<td><img src="<?php echo $pic ?>" height=100 width=100> </td>


<td>
  <form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $id ?>">
    
    <a href='testimonial.php?id=<?php echo $id;?>' class="label label-danger" onClick="return confirm('Are you sure you want to delete this item')"> Delete</button></a>

    <a href='edit-testimony.php?id=<?php echo $id;?>' class="label label-primary" > Edit</button></a>
    
  </form>
</td>
</tr>


<?php }
?>


</table>
</div>
<div class="text-center">
<button href="#" data-toggle="modal" data-target="#team" class="btn btn-outline-primary btn-round btn-sm">Add More</button>
</div>
</div>

<div class="modal" tabindex="-1" role="dialog" id="team">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Testimonial</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form class="form-group" action="" method="POST" enctype="multipart/form-data">
             <label>Name</label>
                    <input type="text" name="name" class="form-control" required="">
               <label>Message</label>
                    <input type="text" name="msg" class="form-control" required="">

                    <label>Location</label>
                    <input type="text" name="location" class="form-control" required="">

                    <label>Picture</label>
                    <input type="file" name="img" class="form-control" required="">
               
    <!-- <label>User</label>
                  <select name="u_id" id="textbox" class="form-control">
                        <option>------------ Select User -----------</option>
                            <?php
                               $subject=mysqli_query($conn,"SELECT * FROM users_tbl");
                               while($row=mysqli_fetch_array($subject)){
                            ?>
                            <option value="<?php echo $row['u_id'];?>"> <?php echo $row['uname'];?> </option>
                            <?php      
                               }
                            ?>
                    </select> -->
        
    

       
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-primary" name="go" value="Save"></button>
      </div>
    </div>
  </div>
</div><!-- </div> -->
</form>

</div>
<div>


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
