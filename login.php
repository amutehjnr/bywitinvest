<!DOCTYPE html>
<?php
include "includes/conn.php";
include "links/func.php";
include "includes/head.php";

if (isset($_GET['user'])) {
  $ref=$_GET['user'];
}else{
  $ref="None";
}


if (isset($_GET['route'])) {
  $refid=$_GET['route'];
}else{
  $refid="0";
}

$sql="SELECT* FROM info_tbl where info_id='1'";
    $result=mysqli_query($conn, $sql);
        while ($row=$result->fetch_assoc()) {
            $bonus=$row['bonus'];
            }

?>


<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/643eb2d94247f20fefec680d/1guael8vj';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
<section class="hero-section">
		<div class="container">
			<div class="row">
				<div class="col-md-6 hero-text">
					</div>
	</section>
<style type="text/css">
	.btncol{
		background-color: blue;
		color: white;
	}
	
</style>
	<!-- Blog section -->
	<section class="footer-section">
		<div class="container">
			
		
				<div class="">
					<div class="widget-area">
						<h4 class="widget-title">Login</h4>
						<p>Sign in to your Account with Us today to start Enjoying the benefits of Crypto Investments</p>
						<form class="widget-subscribe-from" action="validate.php" method="POST" >
							 
                  <input type="hidden" name="_token" value="x6CLvIgUZjrwmgwpNFbzRyyQwPsHlOxV5hPOTQNg">                  <div class="form-group">
                    <label>User Name</label>
                    <input type="text" class="form-control" name="uname" placeholder="Enter user name" required="">
                  </div>
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" type="text" class="form-control" name="pass" placeholder="Enter password" required="">
                  </div>
                  <div class="form-group d-flex justify-content-center">
                                      </div>
                                    <div class="mt-3">
                    <input type="submit" class="cmn-btn" name="enter" value="Log in Now">
                  </div>
                  <div class="form-row mt-2">
                    <div class="col-sm-6">
                      <div class="form-group form-check pl-0">
                        <p class="f-size-14">Forgot Password? <a href="reset.php" class="base--color">Reset Now</a></p>
                      </div>
                    </div>
                    <div class="col-sm-6 text-sm-right">
                      <p class="f-size-14">Haven't an account? <a href="register.php" class="base--color">Sign Up</a></p>
                    </div>
                  </div>
                </form>
							
					</div>
					
					</div>
				</div>
			
		</div>
	</section>
	<!-- Blog section end -->


	<!-- Newsletter section -->
	<section class="newsletter-section gradient-bg">
		<div class="container text-white">
			<div class="row">
				<div class="col-lg-7 newsletter-text">
					<h2>Subscribe to our Newsletter</h2>
					<p>Sign up for our weekly industry updates, insider perspectives and in-depth market analysis.</p>
				</div>
				<div class="col-lg-5 col-md-8 offset-lg-0 offset-md-2">
					<form class="newsletter-form">
						<input type="text" placeholder="Enter your email">
						<button>Get Started</button>
					</form>
				</div>
			</div>
		</div>
	</section>
	<!-- Newsletter section end -->


	<!-- Footer section -->
	<?php include "includes/foot.php" ?>


	<!--====== Javascripts & Jquery ======-->
	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
