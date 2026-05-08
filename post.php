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
				<span><i class="fa fa-angle-right"></i>Blog</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->


	<!-- Blog section -->
	<section class="single-blog-page spad">
		<div class="container">


			<div class="row">
				<div class="col-lg-8">
					<div class="blog-item bi-feature">
						<figure class="blog-thumb">
							<img src="boss/<?php echo $pic ?>" alt="">
						</figure>
						<div class="blog-text">
							<div class="post-date"><?php echo $date ?></div>
							<h2 class="blog-title"><a href="boss/<?php echo $pic ?>"></a></h2>
							<div class="post-meta">
								<a href=""><span>by</span> Admin</a>
								<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
								<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
							</div>
							<p><?php echo $body ?></p>
							
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 sideber pt-5 pt-lg-0">
					<div class="widget-area">
						<h4 class="widget-title">News Letter</h4>
						<p>Receive our newsletter to stay on top of the latest posts.</p>
						<form class="widget-subscribe-from">
							<input type="text" placeholder="Enter your email">
							<button class="site-btn sb-full-- sb-gradients">Subscribe</button>
						</form>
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
