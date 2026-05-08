<?php
include "includes/conn.php";
include "links/func.php";
include "includes/head.php";

if (isset($_GET['id'])){
            $id = (int)$_GET['id'];
$sql="SELECT * FROM blog_tbl where id='$id'";
    $result=mysqli_query($conn,$sql);
        while ($row=$result->fetch_assoc()) {
            $headline=$row['headline'];
            $date=$row['date'];
            $pic=$row['pic'];
            $intro=$row['intro'];
            $body=$row['body'];
            $idd=$row['id'];
        }}
?>


<!DOCTYPE html>



	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2>Blog</h2>
			<div class="site-beradcamb">
				<a href="">Home</a>
				<span><i class="fa fa-angle-right"></i>Terms and Conditions</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->


	<!-- Blog section -->
	<section class="single-blog-page spad">
		<div class="container">


			<div class="row">
				<div class="col-lg-8">
					<h1>Terms and Conditions</h1>
					
							<p><?php echo $terms ?></p>
							
						</div>
					</div>
				
				
					
						
						</div>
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
	<?php include "includes/footer.php" ?>


	<!--====== Javascripts & Jquery ======-->
	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
