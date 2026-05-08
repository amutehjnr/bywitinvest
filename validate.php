<?php
session_start();
error_reporting(0);
include("includes/conn.php");
if(isset($_POST['enter'])){
	$user_name	=	$_POST['uname'];
	$p_word	=	$_POST['pass'];
	if(empty($user_name)){
		header('location:index.php?name_err=err');
	}else if(empty($p_word)){
		header('location:index.php?p_err=p');
	}else{
		$query	=	"SELECT * 
					FROM users_tbl
					WHERE uname='$user_name' AND pass = '{$p_word}'";
					
		$user_query	=	mysqli_query($conn, $query);
		if(!$user_query){
			header('location:index.php');
			//echo"Users Query Problem: ".mysqli_error();
		}else{
			$nu_row	=	mysqli_num_rows($user_query);
			if($nu_row>0){
				$data	=	mysqli_fetch_assoc($user_query);
				$dbr=$data['uname'];
				$dbp=$data['pass'];
				$dbi=$data['u_id'];
				$dbo=$data['type'];
				$doo=$data['token'];
				
				
				



				
				if(($dbr==$user_name) && ($dbp==$p_word)){
					$_SESSION['uname']=$dbr;
					$_SESSION['pass']=$dbp;
						$_SESSION['u_id']=$dbi;
						$_SESSION['type']=$dbo;
						$_SESSION['token']=$doo;
						

	header("location:dashboard");
			

					
					
					
							
					

					
					
					}
				}
				
			}
		}
		
		
		
	}



?>

<html>
<head>
	<title> </title>
	<link rel="stylesheet" type="text/css" href="css/log_css.css" media="All" />
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script src="assets/js/lib/jquery-2.1.3.min.js"></script>
        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/bootstrap.js"></script>
        <script src="js/bootstrap.min.js"></script>
 <meta charset="UTF-8"> 
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        #wrapper {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h3 {
            color: #333;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert {
            font-size: 0.95rem;
        }
        .alert a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }
        .alert a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
	<div id="wrapper"> 
    
        <h3>PASSWORD AND SECURITY</h3>
        <div id="content">
            <div class="alert alert-danger" role="alert">
                Incorrect Password or Username!
                <a href="login.php" class="ms-2">Go Back</a>
            </div>
        </div>
    
			<!-- <div id="input_wrapp">
				<div id="input">
					<form action="" name="" method="POST">
					<span style="color:red"><?php 
								if(isset($_GET['ok']) && $_GET['ok'] = 'o'){
									?>Users Query Problem<?php
								}else if(isset($_GET['oka']) && $_GET['oka'] = 'oa'){
									?>Users Query OK<?php
								}
							?>
					</span>	
						<div class="sub"> 
							<label for="user_name" class="fixedwidth">User Name:</label>
							<input type="text" name="user_name" placeholder="InPut Your User Name"  value="<?php echo $user_name; ?>" />
							</br><span style="color:red">
							<?php 
								if(isset($_GET['name_err']) && $_GET['name_err'] = 'err'){
									?>User Name cannot be empty<?php
								} 
							?>							
						</span>
						</div>
						<div class="sub"> 
							<label for="p_word" class="fixedwidth">Password:</label>
							<input type="password" name="p_word" placeholder="InPut Your Password" />
							</br><span style="color:red">
							<?php 
								if(isset($_GET['p_err']) && $_GET['p_err'] = 'p'){
									?>Password cannot be empty<?php
								} 
							?>							
						</span>
						</div>
						<div class="sub"> 
							<input type="submit" name="submit" value="LOG IN" />
						</div>
						<a href="">I Forgot Password</a></br>
					</form>
				</div> -->
				<div id="logo">

				</div>
			</div>
			<!--Powered  By AllStarsTech & Logistics!-->
		</div >
	</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sh
</body>
<html>