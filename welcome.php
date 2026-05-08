<?php

 require("./PHPMailer-master/src/PHPMailer.php");
  require("PHPMailer-master/src/SMTP.php");
 include "includes/conn.php";

$sql="SELECT* from info_tbl where info_id='1'";
    $result=mysqli_query($conn,$sql);
        while ($row=$result->fetch_assoc()) {
            
            $verify=$row['verify'];
        }
 


if (isset($_POST['enter']) & $verify=='Yes'){
    $uname=$_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $lname=$_POST['lname'];
    $fname = $_POST['fname'];
    $country = $_POST['country'];
    $mcode = $_POST['mobile_code'];
    $phone = $_POST['mobile'];
    $token= rand(0,999999);
    $ref = $_POST['ref'];
    $bonus = $_POST['bonus'];

    $sql = "SELECT uname,email FROM users_tbl where uname='$uname' or email='$email'";
                    $query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)>0){
        $row = mysqli_fetch_assoc($query);
                                  echo ("<script LANGUAGE='JavaScript'>
    window.alert('User Already Exist!');
    window.location.href='register.php';
    </script>"); 
                              }else{
    
    $stmt = $conn->prepare("INSERT INTO users_tbl(uname,email,pass,lname,fname,country,mcode,phone,token,ref,bonus)VALUES (?,?,?,?,?,?,?,?,?,?,?)");



        $stmt->bind_param('sssssssssss',$uname,$email,$pass,$lname,$fname,$country,$mcode,$phone,$token,$ref,$bonus);





       if($stmt->execute()){

        $sql="SELECT* FROM smtp_tbl";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $host=$row['host'];
            $emaill=$row['email'];
            $passw=$row['pass'];
            $name=$row['name'];
            $port=$row['port'];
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
    $mail->Subject = "Welcome to $name";
    $mail->Body = "Your Account Creation with us was successful. We are glad to have you onboard! To start investing and earning big, you must activate your account with the code below:<br>
                    <h2><b>Code: $token</b></h2>";
   

    $mail->AddAddress($email);


     if($mail->Send()) { 

 
  
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Welcome Onboard! You can now Login');
    window.location.href='login.php';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Error');
    window.location.href='login.php';
    </script>");    



        }
    }}}



    if (isset($_POST['enter']) & $verify=='No'){
    $uname=$_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $lname=$_POST['lname'];
    $fname = $_POST['fname'];
    $country = $_POST['country'];
    $mcode = $_POST['mobile_code'];
    $phone = $_POST['mobile'];
    $token= rand(0,999999);
    $ref = $_POST['ref'];
    $bonus = $_POST['bonus'];
    $go = 1;

    $sql = "SELECT uname,email FROM users_tbl where uname='$uname' or email='$email'";
                    $query = mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)>0){
        $row = mysqli_fetch_assoc($query);
                                  echo ("<script LANGUAGE='JavaScript'>
    window.alert('User Already Exist!');
    window.location.href='register.php';
    </script>"); 
                              }else{
    
    $stmt = $conn->prepare("INSERT INTO users_tbl(uname,email,pass,lname,fname,country,mcode,phone,token,go,ref,bonus)VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");



        $stmt->bind_param('ssssssssssss',$uname,$email,$pass,$lname,$fname,$country,$mcode,$phone,$token,$go,$ref,$bonus);





       if($stmt->execute()){

        
 
  
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Welcome Onboard! You can now Login');
    window.location.href='login.php';
    </script>");

    }else{
        echo ("<script LANGUAGE='JavaScript'>
    window.alert('Operation Error');
    window.location.href='login.php';
    </script>");    



        }
    }}


    ?>