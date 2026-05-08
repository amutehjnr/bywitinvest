<?php
include "includes/conn.php";
include "links/func.php";



require("PHPMailer-master/src/PHPMailer.php");
  require("PHPMailer-master/src/SMTP.php");


?>
<body>
       
    
                
                <?php
                if (isset($_POST['enter'])) {
                  $email=$_POST['email'];

                  $sql="SELECT* FROM users_tbl WHERE email='$email'";
                    $result=mysqli_query($conn,$sql);
                      while ($row=$result->fetch_assoc()) {
                        $pass=$row['pass'];
                        $em=$row['email'];
                      

                $sqly="SELECT* from info_tbl where info_id='1'";
    $resulty=mysqli_query($conn,$sqly);
        while ($row=$resulty->fetch_assoc()) {
            $sitename=$row['sitename'];
            $siteinfo=$row['siteinfo'];
            $about=$row['about'];
            $phones=$row['phone'];
            $emails=$row['email'];
            $address=$row['address'];
            $privacy=$row['privacy'];
            $terms=$row['terms'];
            $logo=$row['logo'];
            $favicon=$row['favicon'];
        
}


$sql="SELECT* FROM smtp_tbl";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $host=$row['host'];
            $emaill=$row['email'];
            $passw=$row['pass'];
            $name=$row['name'];
            $port=$row['port'];
        }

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
    $mail->Subject = 'Password Recovery';
    $mail->Body = "Your Password was successful. Your Account Password is below:<br>
                    <h2><b>Code: $pass</b></h2>



                    ";
   

    $mail->AddAddress($em);


     if($mail->Send()) {
  
    echo "<p class='alert alert-success'>Password Recovery Details sent to Email</p>";

    }else{
         echo "<p class='alert alert-warning'>Error</p>";
    }}}










                ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Password Recovery Center</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
  <link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/animate/animate.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/animsition/css/animsition.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/select2/select2.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/noui/nouislider.min.css">
<!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="vendorassets/css/util.css">
  <link rel="stylesheet" type="text/css" href="vendorassets/css/main.css">
<!--===============================================================================================-->
</head>
<body>


  <div class="container-contact100">
    <div class="wrap-contact100">
      <form action="" method="POST" class="contact100-form validate-form">
        <span class="contact100-form-title">
          Password Recovery Center
        </span>

        <div class="wrap-input100 validate-input bg1" data-validate="Please Type Your Name">
          <span class="label-input100">Email Address *</span>
          <input class="input100" type="email" name="email" placeholder="Enter Your Email">
        </div>

        

        <div class="container-contact100-form-btn">
          <button class="contact100-form-btn" name="enter">
            <span>
              Submit
              <i class="fa fa-long-arrow-right m-l-7" aria-hidden="true"></i>
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>



              

    

    <?php include "includes/footer.php"; ?>


</body>
</html>

  
 