<!DOCTYPE html>
<?php
include "includes/conn.php";
include "links/func.php";
include "includes/head.php";

?>

	

	

	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2>Blog</h2>
			<div class="site-beradcamb">
				<a href="">Home</a>
				<span><i class="fa fa-angle-right"></i> Blog</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->



	<!-- Blog section -->
	<section class="blog-page spad">
		<div class="container">
			<div class="row">

				 <?php
          $sqly="SELECT* from blog_tbl order by id desc limit 1";
  $result=mysqli_query($conn,$sqly);
    while ($row=$result->fetch_assoc()) {
      $pic=$row['pic'];
      $id=$row['id'];
      $headline=$row['headline'];
      $intro=$row['intro'];
      $body=$row['body'];

				echo "<div class='col-lg-8'>
					<div class='row'>
						<!-- blog item -->
						<div class='col-md-12'>
							<div class='blog-item bi-feature'>
								<figure class='blog-thumb'>
									<img src='boss/$pic' alt='' >
								</figure>
								<div class='blog-text'>
									<div class='post-date'>22 jan 2018</div>
									<h4 class='blog-title'><a href='post.php?id=$id'>$headline</a></h4>
									<div class='post-meta'>
										<a href=''><span>by</span> Admin</a>
										<a href=''><i class='fa fa-heart-o'></i> 234 Likes</a>
										<a href=''><i class='fa fa-comments-o'></i> 08 comments</a>
									</div>
									<p>$intro</p>
									<a href='post.php?id=$id' class='readmore'>Readmore <i class='fa fa-angle-double-right'></i></a>
								</div>
							</div>
						</div>"; } ?>









						<!-- blog item -->
						 <?php
          $sqly="SELECT* from blog_tbl ";
  $result=mysqli_query($conn,$sqly);
    while ($row=$result->fetch_assoc()) {
      $pic=$row['pic'];
      $id=$row['id'];
      $headline=$row['headline'];
      $intro=$row['intro'];
      $body=$row['body'];
						echo "<div class='col-md-6'>
							<div class='blog-item'>
								<figure class='blog-thumb'>
									<img src='boss/$pic' alt=''>
								</figure>
								<div class='blog-text'>
									<div class='post-date'>22 dec 2018</div>
									<h4 class='blog-title'><a href='single-blog.html'>$headline</a></h4>
									<div class='post-meta'>
										<a href=''><span>by</span> Admin</a>
										<a href=''><i class='fa fa-heart-o'></i> 234 Likes</a>
										<a href=''><i class='fa fa-comments-o'></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>"; } ?>
						


					</div>
					<button class="post-loadmore site-btn sb-gradients sbg-line mt-5">LOAD MORE</button>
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
