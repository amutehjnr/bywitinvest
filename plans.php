<!DOCTYPE html>
<?php
include "includes/conn.php";
include "links/func.php";
include "includes/head.php";

?>

	<!-- Header section end -->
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

	<!-- Hero section -->
	<section class="hero-section">
		<div class="container">
			<div class="row">
				<div class="col-md-6 hero-text">
					<h2>Invest for  Invest in <span>the Future</span> <br>in a Stable Platform</h2>
					<h4>Use modern progressive technologies in crypto mining to earn money.<?php echo $sitename ?> take the lead in Crypto and Forex Trade</h4>
					<form action="register.php" method="POST" class="hero-subscribe-from">
						<input type="text" placeholder="Enter your email">
						<button class="site-btn sb-gradients">Get Started</button>
					</form>
				</div>
				<div class="col-md-6">
					<img src="img/laptop.png" class="laptop-image" alt="">
				</div>
			</div>
		</div>
	</section>
	<!-- Hero section end -->

	<section class="process-section spad">
		<div class="container">
			<div class="section-title text-center">
				<h2>Our Plans</h2>
				<p>To make a solid investment, you have to know where you are investing. Find a plan which is best for you.</p>
			</div>
			<div class="row">
				<style type="text/css">
					.nodot{
						list-style: none;
					}
				</style>
				<?php
              $sqlplan="SELECT * FROM plan_tbl order by id ASC";
                $result=mysqli_query($conn,$sqlplan);
                  while ($row=$result->fetch_assoc()) {
                    $planz=$row['plan'];
                        $ratez=$row['rate'];
                        $planalt=$row['plan-alt'];
                        $ratesum=$ratez*100;
                        $min=$row['min'];
                        $max=$row['max'];


				echo "<div class='col-md-4 process'>
					<div class='process-step'>
						<figure class='process-icon'>
							<img src='img/process-icons/1.png' alt='#''>
						</figure>
						
						<h4>$planz</h4>
						<ul class='package-card__features mt-4' class='nodot'>

                <li class='nodot'>Return $ratesum %</li>
                
                <li class='nodot'>
                  $tenure
                </li>
                <li class='nodot'>For   20 Weeks </li>
                <li class='nodot'> 
                    Total   500%

                                        + <span class='badge badge-success'>Capital</span> 
                                        </li>
              </ul>
              <div class='package-card__range mt-5 base--color'>                $ $min  - $ $max
                              </div>
					</div>
				</div>"; } ?>


			</div>
		</div>
	</section>


	<!-- About section -->
	<section class="about-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-6 about-text">
					<h2 id="about">About Us</h2>
					<h5><?php echo $sitename ?> is an innovative payment network with state of the art crypto mining technologies that places your investments in a safe and secured decentralised network for faster returns.</h5>
					<p>The massive 5 trillion dollar daily cryptocurrency market draws in millions who envision financial independence. PIPTRADE Group blends technical proficiency in the forex industry with a committed corporate team, cutting-edge facilities, and a commitment to empowering those driven to enhance their lives.</p>
					<a href="register.php" class="site-btn sb-gradients sbg-line mt-5">Get Started</a>
				</div>
			</div>
			<div class="about-img">
				<img src="img/about-img.png" alt="">
			</div>
		</div>
	</section>
	<!-- About section end -->

	<section class="about-section spad">
		<div class="container">

			<div class="row">
				<div class="col-lg-6 offset-lg-6 about-text">
					<h2>Market Information</h2>
					<h5><?php echo $sitename ?> Analyst use real time market information for trading, hedging and our users can make use of the tools to make informed decisions.</h5>
					<p>The massive 5 trillion dollar daily cryptocurrency market draws in millions who envision financial independence. PIPTRADE Group blends technical proficiency in the forex industry with a committed corporate team, cutting-edge facilities, and a commitment to empowering those driven to enhance their lives.</p>
					<a href="register.php" class="site-btn sb-gradients sbg-line mt-5">Get Started</a>
				</div>
			</div>
			<div class="about-img">
				<script src="https://widgets.coingecko.com/coingecko-coin-market-ticker-list-widget.js"></script>
<coingecko-coin-market-ticker-list-widget  coin-id="bitcoin" currency="usd" locale="en"></coingecko-coin-market-ticker-list-widget>
			</div>
		</div>
	</section>

	


	<!-- Features section -->
	<section class="features-section spad gradient-bg">
		<div class="container text-white">
			<div class="section-title text-center">
				<h2>Our Features</h2>
				<p>Crypto Trading is the simplest way to hedge, save and exchange money at very low cost. This makes our network the most lucrative place to be.</p>
			</div>
			<div class="row">
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-mobile"></i>
					<div class="feature-content">
						<h4>Mobile Apps</h4>
						<p>Our Mobile responsive applications makes your trading seemless and very easy on the GO! </p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-shield"></i>
					<div class="feature-content">
						<h4>Safe & Secure</h4>
						<p>With our decentralised platform, be guaranteed for the safest and most secured trading experience </p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-wallet"></i>
					<div class="feature-content">
						<h4>Wallet</h4>
						<p>Our Customised wallet is specially built for your everyday needs and transactions</p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-headphone-alt"></i>
					<div class="feature-content">
						<h4>Experts Support</h4>
						<p>There is 24/7/365 support for our clients. We attend to your request quickly and offer support on all our services where necessary</p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-reload"></i>
					<div class="feature-content">
						<h4>Instant Exchange</h4>
						<p>Instant transfers, deposits and withdrawals when you invest with <?php echo $sitename ?></p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-panel"></i>
					<div class="feature-content">
						<h4>Recuring Buys</h4>
						<p>You always have the opportunity for recuring buys with us,</p>
						<a href="about.php" class="readmore">Readmore</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Features section end -->


	<!-- Process section -->
	<section class="process-section spad">
		<div class="container">
			<div class="section-title text-center">
				<h2>Get Started With <?php echo $sitename ?></h2>
				<p>Start learning about crypto currencies with interactive tutorials. It’s fun, easy, and takes only a few minutes! </p>
			</div>
			<div class="row">
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="img/process-icons/1.png" alt="#">
						</figure>
						<h4>Create Your Wallet</h4>
						<p>You first have to sign up to our network to create a customised wallet</p>
					</div>
				</div>
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="img/process-icons/2.png" alt="#">
						</figure>
						<h4>Make your Deposits</h4>
						<p>After signing up, your can deposit your investments and watch it grow.</p>
					</div>
				</div>
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="img/process-icons/3.png" alt="#">
						</figure>
						<h4>Withdraw Returns</h4>
						<p>The joy of every investor is to gain returns on investments made. This is the experience at <?php echo $sitename ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Process section end -->


	<!-- Fact section -->
	<section class="fact-section gradient-bg">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-md-6 col-lg-3">
					<div class="fact">
						<h2>60</h2>
						<p>Support <br> Countries</p>
						<i class="ti-basketball"></i>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3">
					<div class="fact">
						<h2>12K</h2>
						<p>Transactions  <br> per hour</p>
						<i class="ti-panel"></i>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3">
					<div class="fact">
						<h2>5B</h2>
						<p>Largest <br> Transactions</p>
						<i class="ti-stats-up"></i>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3">
					<div class="fact">
						<h2>4</h2>
						<p>Years <br> of Experience</p>
						<i class="ti-user"></i>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Fact section end -->

	


	<!-- Team section -->
	
	<!-- Team section -->


	<!-- Review section -->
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



	<!-- Blog section -->

	<!-- Blog section end -->

	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2 id="contact">Contact Us</h2>
			<div class="site-beradcamb">
				<a href="">Home</a>
				<span><i class="fa fa-angle-right"></i> Contact us</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->



	<!-- Contact section -->
	<section class="contact-page spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-7">
					<form class="contact-form">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<input class="check-form" type="text" placeholder="First Name*:">
									<span><i class="ti-check"></i></span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input class="check-form" type="text" placeholder="Last Name*:">
									<span><i class="ti-check"></i></span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input class="check-form" type="text" placeholder="Email Adress*:">
									<span><i class="ti-check"></i></span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input class="check-form" type="text" placeholder="Phone Number*:">
									<span><i class="ti-check"></i></span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<textarea placeholder="Tell us about your question!"></textarea>
								</div>
								<h5 class="mb-3">Way to Contacts<span>*</span>:</h5>
								<div class="contact-type">
									<label class="ct-label">Phone
										<input type="radio" name="radio">
										 <span class="checkmark"></span>
									</label>
									<label class="ct-label">Email
										<input type="radio" name="radio">
										 <span class="checkmark"></span>
									</label>
									<label class="ct-label">Other
										<input type="radio" name="radio">
										 <span class="checkmark"></span>
									</label>
								</div>

								<button class="site-btn sb-gradients mt-4">Submit form</button>
							</div>
						</div>
					</form>
				</div>
				<div class="col-lg-5 mt-5 mt-lg-0">
					<div class="map" id="map-canvas"></div>
				</div>
			</div>
		</div>
	</section>
	<!-- Contact section end -->


	<!-- Footer section -->


	<!--====== Javascripts & Jquery ======-->
	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
