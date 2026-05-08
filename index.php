<!DOCTYPE html>
<html lang="en">

<!-- dustech/  13 Nov 2019 12:52:03 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Uch Technologies">

    <title>Bywitinvest::Home Page </title>

    <link href="assets/css/themify-icons.css" rel="stylesheet">
    <link href="assets/css/flaticon.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link href="assets/css/owl.carousel.css" rel="stylesheet">
    <link href="assets/css/owl.theme.css" rel="stylesheet">
    <link href="assets/css/slick.css" rel="stylesheet">
    <link href="assets/css/slick-theme.css" rel="stylesheet">
    <link href="assets/css/swiper.min.css" rel="stylesheet">
    <link href="assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="assets/css/owl.transitions.css" rel="stylesheet">
    <link href="assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">

    <style>

.goog-te-gadget {
  font-family: Roboto, 'Open Sans', sans-serif!important;
  text-transform: uppercase;
  background-color: rgb(84, 206, 36, 0.5)!important;
  border: 1px solid rgba(255,255,255) !important;
  padding: 5px!important;
  border-radius: 4px!important;
  font-size: 0.7rem!important;
  line-height:0.5rem!important;
  cursor: pointer;
}
.goog-te-gadget-simple  {
  background-color: rgb(84, 206, 36, 0.5)!important;
  border: 1px solid rgba(255,255,255) !important;
  padding: 15px!important;
  border-radius: 4px!important;
  font-size: 0.7rem!important;
  line-height:0.5rem!important;
  display: inline;
  cursor: pointer;
}
.goog-te-menu2 {
  max-width: 100%;
}


.goog-te-gadget-icon {
    background-image: url(https://placehold.it/32)!important;
    background-position: 0px 0px;
    height: 32px!important;
    width: 32px!important;
    margin-right: 8px!important;
    display: none;
}


    </style>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script src="//code.jivosite.com/widget/zl60cF2SDD" async></script>

</head>

<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        <?php /* You could add a preloader include here if desired: include 'includes/preloader.php'; */ ?>
        <!-- end preloader -->



        <!-- Start header -->
        <header id="header" class="site-header header-style-1">
            <nav class="navigation navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="open-btn">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="index.php"><img src="assets/images/logo.png" alt=""></a> <?php // Changed href to index.php ?>
                    </div>
                    <div id="navbar" class="navbar-collapse collapse navigation-holder">
                        <button class="close-navbar"><i class="ti-close"></i></button>
                        <ul class="nav navbar-nav">
                            <li>
                                <a href="index.php">Home</a> <?php // Changed href to index.php ?>
                            </li>
                            <li><a href="#about">About</a></li>
                            <li>
                                <a href="#">Projects</a> <?php // Consider linking to a dynamic projects page like projects.php ?>
                            </li>
                            <li>
                                <a href="#services">Services</a>
                            </li>
                            <li>
                                <a href="#team">Team</a>
                            </li>

                            <li>
                                <a href="#testimonials">Testimonials</a>
                            </li>


                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div><!-- end of nav-collapse -->

                    <div class="search-contact">
                        <div class="contact" style="z-index:10">
                            <div style="width:100%; display:inline;" id="google_translate_element"></div>
                        </div>
                        <div class="call">
                            <a target="_blank" class="theme-btn" href= "investment.php">Invest</a>
                        </div>
                    </div>
                </div><!-- end of container -->
            </nav>
        </header>
        <!-- end of header -->


        <!-- start of hero -->
        <section class="hero-slider hero-style-1">
            <div class="swiper-container">
                <div class="swiper-wrapper">

                    <?php
                        // Example of how you might dynamically load slides in PHP
                        // This part is commented out, but shows the potential
                        /*
                        $slides = [
                            ['image' => '/images/1717599368.webp', 'title' => 'Welcome to Bywitinvest', 'text' => '<p>Maximize Your Earnings with Smart Investments – Join Bywitinvest Today!</p>'],
                            ['image' => '/images/1717600780.png', 'title' => 'Guaranteed Returns', 'text' => '<p>Invest with Confidence – Enjoy Competitive ROI with Bywitinvest</p>'],
                            ['image' => '/images/1717600887.webp', 'title' => 'Diversify Your Portfolio', 'text' => '<p>Explore a Wide Range of ETFs – Tailored Investment Strategies for Everyone</p>'],
                            ['image' => '/images/1717601030.jpg', 'title' => 'Secure and Reliable', 'text' => '<p>Your Investments Are Safe with Us – Trusted by Thousands Worldwide</p>'],
                        ];

                        foreach ($slides as $slide) {
                            echo '<div class="swiper-slide">';
                            echo '  <div class="slide-inner slide-bg-image" data-background="' . htmlspecialchars($slide['image']) . '">';
                            echo '      <div class="container">';
                            echo '          <div data-swiper-parallax="300" class="slide-title">';
                            echo '              <h2 style="text-shadow: 2px 2px #74eba5bd;">' . htmlspecialchars($slide['title']) . '</h2>';
                            echo '          </div>';
                            echo '          <div data-swiper-parallax="400" class="slide-text">';
                            echo                $slide['text']; // Assumes text is safe HTML or sanitized
                            echo '          </div>';
                            echo '          <div class="clearfix"></div>';
                            echo '          <div data-swiper-parallax="500" class="slide-btns">';
                            echo '              <a href="login.php" target="blank" class="theme-btn">Login</a> ';
                            echo '              <a href="register.php" target="blank" class="theme-btn-s2">Register</a> ';
                            echo '          </div>';
                            echo '      </div>';
                            echo '  </div> <!-- end slide-inner --> ';
                            echo '</div> <!-- end swiper-slide -->';
                        }
                        */
                    ?>

                    <?php // Static slides from original HTML - keep these if not using dynamic loading above ?>
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="/images/1717599368.webp">
                            <div class="container">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2 style="text-shadow: 2px 2px #74eba5bd;">Welcome to Bywitinvest</h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p><p>Maximize Your Earnings with Smart Investments – Join Bywitinvest Today!</p>
                                </div>
                                <div class="clearfix"></div>
                                                                    <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="login.php" target="blank" class="theme-btn">Login</a>
                                    <a href="register.php" target="blank" class="theme-btn-s2">Register</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="/images/1717600780.png">
                            <div class="container">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2 style="text-shadow: 2px 2px #74eba5bd;">Guaranteed Returns</h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p><p>Invest with Confidence – Enjoy Competitive ROI with Bywitinvest</p>
                                </div>
                                <div class="clearfix"></div>
                                                                    <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="login.php" target="blank" class="theme-btn">Login</a>
                                    <a href="register.php" target="blank" class="theme-btn-s2">Register</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="/images/1717600887.webp">
                            <div class="container">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2 style="text-shadow: 2px 2px #74eba5bd;">Diversify Your Portfolio</h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p><p>Explore a Wide Range of ETFs – Tailored Investment Strategies for Everyone</p>
                                </div>
                                <div class="clearfix"></div>
                                                                    <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="login.php" target="blank" class="theme-btn">Login</a>
                                    <a href="register.php" target="blank" class="theme-btn-s2">Register</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="/images/1717601030.jpg">
                            <div class="container">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2 style="text-shadow: 2px 2px #74eba5bd;">Secure and Reliable</h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p><p>Your Investments Are Safe with Us – Trusted by Thousands Worldwide</p>
                                </div>
                                <div class="clearfix"></div>
                                                                    <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="login.php" target="blank" class="theme-btn">Login</a>
                                    <a href="register.php" target="blank" class="theme-btn-s2">Register</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->

                </div>
                <!-- end swiper-wrapper -->

                <!-- swipper controls -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>
        <!-- end of hero slider -->
        <!-- start about-us-section -->
        <section class="about-us-section section-padding" id="about">
            <div class="container">
                <span>About us</span>
                <?php // Example: Fetch 'about' content dynamically from a database or includes ?>
                <div class="row">
                    <div class="col   col-md-6 ">
                        <div class="section-title">
                            <h2>About Bywitinvest</h2>
                        </div>
                        <div class="details">
                            <p><p>Welcome to Bywitinvest, your premier destination for smart and profitable investing. Founded with the vision of democratizing financial growth, Bywitinvest is dedicated to providing individuals from all walks of life the opportunity to invest wisely and reap significant returns. Our platform is built on the principles of transparency, security, and expert management, ensuring that your investments are in the best hands.</p>


                        </div>
                    </div>
                    <div class="col col-md-6">
                        <div class="right-col">
                            <div class="img-holder">
                                <img src="images/1717601336.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col  col-md-12  ">
                        <div class="section-title">
                            <h2>Vision</h2>
                        </div>
                        <div class="details">
                            <p><p>Our vision is to be a leading force in the investment industry, known for our integrity, innovation, and impactful results. We aim to foster a community where investors can thrive, supported by a platform that prioritizes their financial well-being and success. By continuously evolving and adapting to market trends, we seek to provide our users with cutting-edge tools and opportunities that drive substantial growth.</p>


                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col   col-md-6 ">
                        <div class="section-title">
                            <h2>Mission</h2>
                        </div>
                        <div class="details">
                            <p><p>At Bywitinvest, our mission is to simplify the investment process and make high returns accessible to everyone. We believe that financial growth should not be a privilege reserved for the few but a possibility for all. Through our meticulously curated portfolio of Exchange Traded Funds (ETFs), we strive to offer a balanced mix of risk and reward, catering to both novice and seasoned investors.</p>


                        </div>
                    </div>
                    <div class="col col-md-6">
                        <div class="right-col">
                            <div class="img-holder">
                                <img src="images/1717619516.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>
        <!-- end about-us-section -->


         <!-- start blog-section -->
         <section class="blog-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s5">

                            <h2>Services</h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="blog-grids">
                           <?php // Could dynamically generate these service blocks ?>
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="assets/images/blog/img-1.jpg" alt="">
                                </div>
                                <div class="entry-body">

                                    <h4><a href="#">Expert Portfolio Management</a></h4>
                                    <p>
                                        Our team of seasoned financial experts manages a diverse portfolio of Exchange Traded Funds (ETFs), carefully selecting investments to ensure optimal performance and high returns. With our expert management, you can rest assured that your investments are in capable hands.
                                    </p>

                                </div>
                            </div>
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="assets/images/blog/img-2.jpg" alt="">
                                </div>
                                <div class="entry-body">

                                    <h4><a href="#">Easy Fund Management</a></h4>
                                    <p>
                                        Manage your investments effortlessly with our user-friendly platform. Easily deposit funds, monitor your portfolio, and withdraw your returns with just a few clicks. Our intuitive interface makes investment management simple and convenient.
                                    </p>

                                </div>
                            </div>
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="assets/images/blog/img-3.jpg" alt="">
                                </div>
                                <div class="entry-body">

                                    <h4><a href="#">High ROI Investment Plans </a></h4>
                                    <p>
                                        We offer a variety of investment plans tailored to meet different financial goals and risk appetites. Whether you're a novice investor or an experienced one, our plans provide competitive and consistent returns to help you grow your wealth.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-section -->


        <section class="mt-5">
            <div class="container">
                 <?php // This pricing section is a prime candidate for dynamic generation from a database ?>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">DCA PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">1.7% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 200 USD</li>
                                    <li class="list-group-item">Max Deposit: 1999 USD</li>
                                    <li class="list-group-item">Trading Duration: 3 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 10 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">MARTINGALE PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">2.0% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 2000 USD</li>
                                    <li class="list-group-item">Max Deposit: 9999 USD</li>
                                    <li class="list-group-item">Trading Duration: 5 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 15 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">INFINITY GRID PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">2.3% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 10000 USD</li>
                                    <li class="list-group-item">Max Deposit: 49999 USD</li>
                                    <li class="list-group-item">Trading Duration: 7 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 20 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">LEVERAGE PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">2.5% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 50000 USD</li>
                                    <li class="list-group-item">Max Deposit: 99999 USD</li>
                                    <li class="list-group-item">Trading Duration: 10 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 25 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">MARGIN GRID PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">2.7% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 100000 USD</li>
                                    <li class="list-group-item">Max Deposit: 499999 USD</li>
                                    <li class="list-group-item">Trading Duration: 15 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 30 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4 class="card-title">REVERSE GRID PROGRAM</h4>
                            </div>
                            <div class="card-body">
                                <div class="price">3% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 500000 USD</li>
                                    <li class="list-group-item">Max Deposit: 999999 USD</li>
                                    <li class="list-group-item">Trading Duration: 20 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 35 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="card h-100 active">
                            <div class="card-header">
                                <h4 class="card-title">REBALANCING<br>PLAN</h4>
                                <div class="badge badge-primary">VIP members</div>
                            </div>
                            <div class="card-body">
                                <div class="price">3.3% Daily ROI</div>
                                <ul class="price-list list-group">
                                    <li class="list-group-item">Min Deposit: 1000000 USD</li>
                                    <li class="list-group-item">Max Deposit: Unlimited USD</li>
                                    <li class="list-group-item">Trading Duration: 30 Days</li>
                                    <li class="list-group-item">Capital Withdrawal: 40 Working Days</li>
                                </ul>
                            </div>
                            <div class="card-footer">
                                <a href="login.php" class="theme-btn">Invest Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- start service-section -->
        <section id="services" class="service-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-6">
                        <div class="section-title-s2">
                            <span>Our services</span>
                            <h2>At Bywitinvest, we offer a comprehensive suite of services designed to meet your forex trading needs</h2>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="service-grids clearfix">
                            <?php // Could dynamically generate these service blocks ?>
                           <div class="grid">
                                <i class="fi flaticon-network-1"></i>
                                <h4><a href="#">Account Management</a></h4>
                                <p> <p>Personalized account management to help you achieve your financial goals.</p>

                               </div>
                           <div class="grid">
                                <i class="fi flaticon-network-1"></i>
                                <h4><a href="#">Investment Strategies</a></h4>
                                <p> <p>Tailored investment strategies to maximize your returns and minimize risks.</p>

                               </div>
                           <div class="grid">
                                <i class="fi flaticon-network-1"></i>
                                <h4><a href="#">Forex Trading</a></h4>
                                <p> <p>Access a wide range of currency pairs and trade with competitive spreads and high liquidity.</p>

                               </div>

                        </div>

                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end service-section -->



        <!-- start why-choose-section -->
        <section class="why-choose-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s3">
                            <span>Our Features</span>
                            <h2>Why Choose Us!</h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="why-choose-grids clearfix">
                            <?php // Could dynamically generate these feature blocks ?>
                            <div class="grid">
                                <i class="fi flaticon-network-1"></i>
                                <h3>Professional Team</h3>
                                <p>At Bywitinvest, our professional team of seasoned traders and analysts brings deep market knowledge and experience</p>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-circular-label-with-certified-stamp"></i>
                                <h3>Security</h3>
                                <p>We prioritize your security with advanced encryption and secure trading platforms.</p>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-chip"></i>
                                <h3>Latest Technology</h3>
                                <p>Bywitinvest stays at the forefront of the industry with the latest in trading technology.</p>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-24-hours"></i>
                                <h3>27/7 Support</h3>
                                <p>At Bywitinvest, customer satisfaction is our top priority. Enjoy peace of mind with our 24/7 support, ensuring that assistance is just a call or email away.</p>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-circular-label-with-certified-stamp"></i>
                                <h3>Quality Assurance</h3>
                                <p>We adhere to the highest standards in investment and management, ensuring reliable and profitable investment.</p>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-chip"></i>
                                <h3>Customized Solutions</h3>
                                <p>Every investment is unique, and we pride ourselves on tailoring solutions to meet the specific needs of our clients.</p>
                            </div>

                            <div class="grid">
                                <i class="fi flaticon-network"></i>
                                <h3>Transparency</h3>
                                <p>Clear and transparent pricing with no hidden fees.</p>
                            </div>


                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end why-choose-section -->


        <!-- start testimonials-section -->
        <section class="testimonials-section" id="testimonials">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3">
                        <div class="section-title-s4">
                            <span>Testimonials</span>
                            <h2>What People Say About Us</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-md-4">
                        <div class="testimonial-left-img-holder">
                            <?php // Placeholder for potential image or graphic ?>
                        </div>
                    </div>
                    <div class="col col-md-8">
                        <div class="testimonial-grids testimonial-slider clearfix">
                            <?php // Could dynamically load testimonials ?>
                             <div class="grid">
                                <div class="quote">
                                    <i class="fi flaticon-quote"></i>
                                    <p>“<p>It wasn't a dream. His room, a proper human room although a little too small, lay peacefully between its four familiar walls. A collection of textile samples lay spread out on the table - Samsa was a travelling</p>”
                                </div>
                                <div class="client-info">
                                    <div class="img-holder">
                                         <img src="images/1704778102.jpg" alt="">
                                    </div>
                                    <div class="details">
                                        <h5>EternalEdge</h5>

                                    </div>
                                </div>
                            </div>
                             <div class="grid">
                                <div class="quote">
                                    <i class="fi flaticon-quote"></i>
                                    <p>“<p>lthough a little too small, lay peacefully between its four familiar walls. A collection of textile samples lay spread out on the table - Samsa was a travelling salesman - and above it there hung a picture th</p>”
                                </div>
                                <div class="client-info">
                                    <div class="img-holder">
                                          <img src="images/dp.png" alt="">
                                    </div>
                                    <div class="details">
                                        <h5>Alpha Delivery</h5>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end testimonials-section -->



        <!-- start featured-project-section -->
        <section class="featured-project-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s5">
                            <span>Featured Values</span>
                            <h2>Our Core Values</h2>

                        </div>
                    </div>
                </div>
            </div>
            <div class="content-area">
                <div class="project-grids clearfix">
                     <?php // Could dynamically load core values ?>
                    <div class="grid">
                        <div class="overlay">
                            <span class="count">01.</span>
                            <h3>Integrity</h3>
                            <p>We uphold the highest standards of honesty and ethical behavior.</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="overlay">
                            <span class="count">02.</span>
                            <h3>Excellence</h3>
                            <p>We strive for excellence in every aspect of our service.</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="overlay">
                            <span class="count">03.</span>
                            <h3>Innovation</h3>
                            <p>We embrace innovation to deliver the best trading solutions.</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="overlay">
                            <span class="count">04.</span>
                            <h3>Customer Focus</h3>
                            <p>We put our customers at the heart of our business.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="tradingview-widget-container" style="width: 100%; height: 400px;">
            <iframe scrolling="no" allowtransparency="true" frameborder="0" src="https://www.tradingview-widget.com/embed-widget/forex-cross-rates/?locale=en#%7B%22width%22%3A%22100%25%22%2C%22height%22%3A400%2C%22currencies%22%3A%5B%22EUR%22%2C%22USD%22%2C%22JPY%22%2C%22GBP%22%2C%22CHF%22%2C%22AUD%22%2C%22CAD%22%2C%22NZD%22%2C%22CNY%22%5D%2C%22utm_source%22%3A%22Bywitinvests.com%22%2C%22utm_medium%22%3A%22widget%22%2C%22utm_campaign%22%3A%22forex-cross-rates%22%2C%22page-uri%22%3A%22Bywitinvests.com%2Findex.php%22%7D" title="forex cross-rates TradingView widget" lang="en" style="user-select: none; box-sizing: border-box; display: block; height: 100%; width: 100%;"></iframe>

        <style>
.tradingview-widget-copyright {
font-size: 13px !important;
line-height: 32px !important;
text-align: center !important;
vertical-align: middle !important;
/* @mixin  sf-pro-display-font; */
font-family: -apple-system, BlinkMacSystemFont, 'Trebuchet MS', Roboto, Ubuntu, sans-serif !important;
color: #B2B5BE !important;
}

.tradingview-widget-copyright .blue-text {
color: #2962FF !important;
}

.tradingview-widget-copyright a {
text-decoration: none !important;
color: #B2B5BE !important;
}

.tradingview-widget-copyright a:visited {
color: #B2B5BE !important;
}

.tradingview-widget-copyright a:hover .blue-text {
color: #1E53E5 !important;
}

.tradingview-widget-copyright a:active .blue-text {
color: #1848CC !important;
}

.tradingview-widget-copyright a:visited .blue-text {
color: #2962FF !important;
}
</style>
</div>


        <!-- end featured-project-section -->





        <!-- start fun-fact-section -->
        <?php /* Fun facts could be loaded dynamically */ ?>
        <!-- end fun-fact-section -->


        <!-- start team-section -->
        <?php /* Team members could be loaded dynamically */ ?>
        <!-- end team-section -->


        <!-- start quote-section -->
        <section class="quote-section">
            <div class="content-area clearfix">
                <div class="left-col">
                    <h2>Connect with Bywitinvest</h2>
                    <div class="details">
                        <p>At Bywitinvest, we're here to illuminate your path towards a sustainable future. Whether you're curious about our cutting-edge solar solutions, have inquiries about our services, or are ready to embark on your solar journey, our dedicated team is eager to assist you. </p>


                    </div>
                </div>
                <div class="right-col">
                    <div class="quote-area">
                        <h3>Send Us an Email</h3>
                        <p>Feel free to reach out for personalized consultations, investment inquiries, or to simply learn more about how Bywitinvests is shaping tomorrow's brighter and greener world.</p>
                        <?php // IMPORTANT: This form needs a proper PHP handler script for the action attribute ?>
                        <form method="post" action="process_contact.php"> <?php // Changed action to a placeholder PHP script ?>
                             <?php // Note: The original _token suggests a framework like Laravel. Plain PHP needs its own CSRF protection.
                                 // Example CSRF token generation (needs session_start() at the top of the file):
                                 // if (empty($_SESSION['csrf_token'])) {
                                 //     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                                 // }
                                 // echo '<input type="hidden" name="_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
                             ?>
                            <div>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Name*" required="">
                            </div>
                            <div>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email*" required="">
                            </div>
                            <div>
                                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject*" required="">
                            </div>
                            <div>
                                <textarea class="form-control" name="text" id="note" placeholder="Enter Message..."></textarea>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn">Send Email</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- end quote-section -->





        <!-- start cta-section -->
        <section class="cta-section">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5 col-md-4">
                        <div class="cta-text">
                            <h3>Lets Get in Touch!</h3>
                            <p> At Bywitinvests, we are dedicated to helping you grow your investments through smart, strategic trading in the forex market. Our expert team trades on your behalf, ensuring you can profit without the complexities of managing trades yourself. By investing through our secure website, you gain access to our advanced trading tools, comprehensive market insights, and personalized account management.</p>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-lg-offset-1 col-md-8">
                        <div class="contact-info">
                           <?php // Contact info could be stored in config variables ?>
                            <div>
                                <i class="fi flaticon-call"></i>
                                <h4>Call us</h4>
                                <p>+147030508</p>
                            </div>
                            <div>
                                <i class="fi flaticon-contact"></i>
                                <h4>Email us</h4>
                                <p>bywitinvest@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end cta-section -->


        <!-- start site-footer -->
        <footer class="site-footer">
            <div class="upper-footer">
                <div class="container">
                    <div class="row">
                        <div class="col col-lg-3 col-md-3 col-sm-6">
                            <div class="widget about-widget">
                                <div class="logo widget-title">
                                    <img src="assets/images/footer-logo.png" alt="">
                                </div>

                                <div class="social-icons">
                                    <ul>
                                        <?php // Social links could be dynamic ?>
                                        <li><a href="#"><i class="ti-facebook"></i></a></li>
                                        <li><a href="#"><i class="ti-twitter-alt"></i></a></li>
                                        <li><a href="#"><i class="ti-linkedin"></i></a></li>
                                        <li><a href="#"><i class="ti-pinterest"></i></a></li>
                                        <li><a href="#"><i class="ti-vimeo-alt"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6">
                            <div class="widget link-widget">
                                <div class="widget-title">
                                    <h3>Usefull Links</h3>
                                </div>
                                <ul>
                                    <li><a href="#about">About us</a></li>
                                    <li><a href="#services">Our services</a></li>
                                    <li><a href="#contact">Contact us</a></li>

                                </ul>
                                <ul>
                                    <li><a href="terms.php">Terms and Condition</a></li> <?php // Changed to .php ?>
                                    <li><a href="#testimonials">Testimonials</a></li>


                                </ul>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6">
                            <div class="widget contact-widget service-link-widget">
                                <div class="widget-title">
                                    <h3>Our Address</h3>
                                </div>
                                <ul>
                                     <?php // Address could be dynamic ?>
                                    <li>256, 1st AVE, Manchester 125 , Noth England</li>
                                    <li><span>Phone:</span> <a href="tel:+173600508">+173600508</a></li>
                                    <li><span>Email:</span><a target="_blank" href="mailto:bywitinvest@gmail.com">bywitinvest@gmail.com</a></li>
                                    <li><span>Office Time:</span> 10AM- 5PM</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6">
                            <div class="widget newsletter-widget">
                                <div class="widget-title">
                                    <h3>Newsletter</h3>
                                </div>
                                <p>You will be notified when somthing new will be appear.</p>
                                <?php // IMPORTANT: This form needs a proper PHP handler script for the action attribute ?>
                                <form action="process_newsletter.php" method="POST"> <?php // Changed action to a placeholder PHP script ?>
                                    <?php // Add CSRF token here as well if needed ?>
                                    <div class="input-1">
                                        <input type="email" name="email" class="form-control" placeholder="Email Address *" required="">
                                    </div>
                                    <div class="submit clearfix">
                                        <button type="submit"><i class="ti-email"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> <!-- end container -->
            </div>
            <div class="lower-footer">
                <div class="container">
                    <div class="row">
                        <div class="separator"></div>
                        <div class="col col-xs-12">
                            <p class="copyright">© <?php echo date("Y"); ?> <a href="index.php">Bywitinvest</a>. All rights reserved.</p> <?php // Dynamic year and site name ?>
                            <div class="extra-link">
                                <ul>
                                    <li><a href="terms_and_conditions.php">Terms and Condition</a></li> <?php // Changed to .php ?>
                                    <li><a href="#about">About us</a></li>
                                    <li><a href="faq.php">FAQ</a></li> <?php // Changed to .php ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end site-footer -->


    </div>
    <!-- end of page-wrapper -->

    <script type="text/javascript">
        function googleTranslateElementInit() {
          var selectedLanguage = localStorage.getItem('selectedLanguage') || 'en'; // Default to English if no language is stored
          var translator = new google.translate.TranslateElement({
            pageLanguage: 'en',
            layout: google.translate.TranslateElement.InlineLayout.VERTICAL,
            gaTrack: true,
            autoDisplay: false,
            multilanguagePage: true
          }, 'google_translate_element');

          // Removed the automatic selection part as it can interfere; let Google handle default/saved state
          // translator.onAfterTranslate = function() {
          //   var dropdown = document.querySelector('.goog-te-combo');
          //   if (dropdown) {
          //       dropdown.value = selectedLanguage;
          //       // dropdown.dispatchEvent(new Event('change')); // Avoid triggering extra changes
          //   }
          // };

          // Handle language change event to save preference
          function changeLanguage(event) {
            if (event && event.target) {
                var language = event.target.value;
                localStorage.setItem('selectedLanguage', language);
                // The widget handles the actual translation on change
            }
          }

          // Need to wait for the iframe content to load to attach the listener
          var checkExist = setInterval(function() {
              var iframe = document.querySelector('.goog-te-menu-frame');
              if (iframe) {
                 var dropdown = iframe.contentWindow.document.querySelector('.goog-te-combo');
                 if (dropdown) {
                    // dropdown.value = selectedLanguage; // Set initial value if needed, but often better left to Google
                    dropdown.addEventListener('change', changeLanguage);
                    clearInterval(checkExist); // Stop checking once found
                 }
              }
              // Also listen to the main select element if it exists directly (though often in iframe)
              var mainDropdown = document.querySelector('.goog-te-combo');
              if (mainDropdown) {
                    // mainDropdown.value = selectedLanguage; // Set initial value
                    mainDropdown.addEventListener('change', changeLanguage);
                    clearInterval(checkExist); // Stop checking once found
              }

          }, 100); // Check every 100ms

          // Apply initial translation if needed - Google usually handles this based on cookie/settings
          // translator.translatePage(selectedLanguage);
        }
    </script>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


    <script>
        // This jQuery code might need adjustments depending on when the Google Translate widget fully loads
        // Encapsulate in a function or ensure it runs after the widget is ready
        function styleGoogleTranslate() {
            // Using jQuery's document ready might be too early for the iframe content
            // Try running it slightly delayed or within googleTranslateElementInit if possible
            setTimeout(function() {
                $('#google_translate_element').on("click", function () {
                    // Find the iframe - Google Translate might change its structure
                    var $iframe = $('iframe.goog-te-menu-frame:first');
                    if ($iframe.length) {
                         $iframe.contents().find(".goog-te-menu2-item div, .goog-te-menu2-item:link div, .goog-te-menu2-item:visited div, .goog-te-menu2-item:active div, .goog-te-menu2 *")
                        .css({
                            'color': '#687074',
                            'font-family': 'tahoma'
                        });

                        $iframe.contents().find(".goog-te-menu2-item div").hover(function () {
                            $(this).css('background-color', '#18BA9B').find('span.text').css('color', 'white');
                        }, function () {
                            $(this).css('background-color', 'white').find('span.text').css('color', '#687074');
                        });

                        $iframe.contents().find('.goog-te-menu2').css('border', '1px solid #18BA9B');

                        $iframe.css({
                            '-moz-box-shadow': '0 3px 8px 2px #666666',
                            '-webkit-box-shadow': '0 3px 8px 2px #666',
                            'box-shadow': '0 3px 8px 2px #666'
                        });

                         // Adjust width - may need refinement based on context
                         // var dropdownWidth = Math.min(300, $(window).width() - 40); // Example width limit
                         // $iframe.contents().find('.goog-te-menu2-item').css('width', dropdownWidth + 'px');
                         // $iframe.contents().find('.goog-te-menu2').css('width', (dropdownWidth + 20) + 'px'); // Adjust container too

                         // Add overflow - already seems to have it generally
                         // $iframe.contents().find('.goog-te-menu2-item-container').css('overflow-y', 'auto');
                    }
                });
            }, 500); // Delay execution slightly
        }

        $(document).ready(function() {
           styleGoogleTranslate();
        });

    </script>

    <?php /* Replace widget IDs if necessary */ ?>


    <!-- All JavaScript files
    ================================================== -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins for this template -->
    <script src="assets/js/jquery-plugin-collection.js"></script>

    <!-- Custom script for this template -->
    <script src="assets/js/script.js"></script>

     <?php /* Replace widget IDs if necessary */ ?>
    <script src="//code.jivosite.com/widget/HsRLkVoJhK" async></script>
</body>
<!-- dustech/  13 Nov 2019 12:54:40 GMT -->
</html>