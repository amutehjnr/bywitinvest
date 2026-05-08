-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 26, 2023 at 09:55 PM
-- Server version: 10.1.32-MariaDB
-- PHP Version: 5.6.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `xallyvest`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_tbl`
--

CREATE TABLE `bank_tbl` (
  `bk_id` int(10) NOT NULL,
  `bname` varchar(50) NOT NULL,
  `bnumber` varchar(20) NOT NULL,
  `accname` varchar(50) NOT NULL,
  `user` varchar(10) NOT NULL,
  `baddr` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `swift` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `blog_tbl`
--

CREATE TABLE `blog_tbl` (
  `id` int(10) NOT NULL,
  `pic` varchar(150) NOT NULL,
  `headline` varchar(500) NOT NULL,
  `intro` varchar(400) NOT NULL,
  `body` text NOT NULL,
  `date` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blog_tbl`
--

INSERT INTO `blog_tbl` (`id`, `pic`, `headline`, `intro`, `body`, `date`) VALUES
(1, 'uploads/21770news3.jpg', 'Bitcoin Appreciates after 3 weeks Speculation', 'The Most popular crypto currency in the world just appreciated', 'The Most popular crypto currency in the world just appreciated', ''),
(3, 'uploads/15903news3.jpg', 'Bitcoin Appreciates after 3 weeks Speculation', 'The Most popular crypto currency in the world just appreciated', 'The Most popular crypto currency in the world just appreciated', ''),
(4, 'uploads/7614news2.jpg', 'Crypto Falls again', 'ETH and BTC crashes2', 'ETH and BTC crashes', '2022-06-11'),
(5, 'uploads/30921news1.jpg', 'ETH Becomes too goods', 'ETH Becomes too good', 'ETH Becomes too good', '2022-06-11');

-- --------------------------------------------------------

--
-- Table structure for table `contact_tbl`
--

CREATE TABLE `contact_tbl` (
  `id` int(10) NOT NULL,
  `funame` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `msg` text NOT NULL,
  `tdate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contact_tbl`
--

INSERT INTO `contact_tbl` (`id`, `funame`, `email`, `phone`, `subject`, `msg`, `tdate`) VALUES
(1, 'Sally', 'mufasa@gmail.com', '44454', 'fff', 'fdes', '2022-06-11');

-- --------------------------------------------------------

--
-- Table structure for table `deposit_tbl`
--

CREATE TABLE `deposit_tbl` (
  `id` int(10) NOT NULL,
  `channel` varchar(50) NOT NULL,
  `amount` varchar(100) NOT NULL,
  `img` varchar(200) NOT NULL,
  `tdate` varchar(100) NOT NULL,
  `u_id` varchar(10) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `faq_tbl`
--

CREATE TABLE `faq_tbl` (
  `id` int(10) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faq_tbl`
--

INSERT INTO `faq_tbl` (`id`, `question`, `answer`) VALUES
(1, 'When can I deposit/withdraw from my Investment account?', 'Deposit and withdrawal are available for at any time. Be sure, that your funds are not used in any ongoing trade before the withdrawal. The available amount is shown in your dashboard on the main page of Investing platform.Deposit and withdrawal are available for at any time. Be sure, that your funds are not used in any ongoing trade before the withdrawal. The available amount is shown in your dashboard on the main page of Investing platform.'),
(2, 'How do I check my account balance?', 'You can see this anytime on your accounts dashboard.  You can see this anytime on your accounts dashboard.'),
(3, 'I forgot my password, what should I do?', 'Visit the password reset page, type in your email address and click the `Reset` button.\r\n\r\nVisit the password reset page, type in your email address and click the `Reset` button.'),
(4, 'How will I know that the withdrawal has been successful?', 'You will get an automatic notification once we send the funds and you can always check your transactions or account balance. Your chosen payment system dictates how long it will take for the funds to reach you.\r\n\r\n You will get an automatic notification once we send the funds and you can always check your transactions or account balance. Your chosen payment system dictates how long it will take for the funds to reach you'),
(5, 'How much can I withdraw?', 'You can withdraw the full amount of your account balance minus the funds that are used currently for supporting opened positions. You can withdraw the full amount of your account balance minus the funds that are used currently for supporting opened positions.'),
(6, 'Do you sell ice creams?', 'No we do not');

-- --------------------------------------------------------

--
-- Table structure for table `info_tbl`
--

CREATE TABLE `info_tbl` (
  `info_id` int(10) NOT NULL,
  `sitename` varchar(100) NOT NULL,
  `siteinfo` text NOT NULL,
  `about` varchar(2000) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(30) NOT NULL,
  `address` varchar(50) NOT NULL,
  `privacy` text NOT NULL,
  `terms` text NOT NULL,
  `logo` varchar(50) NOT NULL,
  `favicon` varchar(20) NOT NULL,
  `url` varchar(500) NOT NULL,
  `bonus` varchar(10) NOT NULL,
  `tenure` varchar(30) NOT NULL,
  `verify` varchar(110) NOT NULL DEFAULT 'Yes'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `info_tbl`
--

INSERT INTO `info_tbl` (`info_id`, `sitename`, `siteinfo`, `about`, `phone`, `email`, `address`, `privacy`, `terms`, `logo`, `favicon`, `url`, `bonus`, `tenure`, `verify`) VALUES
(1, 'abc sites', 'Invest in an Industry Leader, Professional, and Reliable Company. We provide you with the most necessary features that will make your experience better. Not only we guarantee the fastest and the most exciting returns on your investments, but we also guarantee the security of your investment.', '<p>We are an international financial company engaged in investment activities, which are related to trading on financial markets and cryptocurrency exchanges performed by qualified professional traders.</p><br>\r\n\r\n<p>Our goal is to provide our investors with a reliable source of high income, while minimizing any possible risks and offering a high-quality service, allowing us to automate and simplify the relations between the investors and the trustees. We work towards increasing your profit margin by profitable investment. We look forward to you being part of our community. </p>', '55449908', 'abcsite@gmail.com', 'brooks roads', 'privacy heres', 'terms heres', 'uploads/logo.png', 'uploads/9909excel-fi', 'abcsites.coms', '10', 'Weekly', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `investment_tbl`
--

CREATE TABLE `investment_tbl` (
  `id` int(10) NOT NULL,
  `plan` varchar(300) NOT NULL,
  `rates` varchar(10) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `user` varchar(20) NOT NULL,
  `tdate` varchar(50) NOT NULL,
  `mature` varchar(10) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `owallet_tbl`
--

CREATE TABLE `owallet_tbl` (
  `ow_id` int(10) NOT NULL,
  `bname` varchar(50) NOT NULL,
  `baddr` varchar(100) NOT NULL,
  `bqrcode` varchar(200) NOT NULL,
  `ename` varchar(50) NOT NULL,
  `eaddr` varchar(100) NOT NULL,
  `eqrcode` varchar(100) NOT NULL,
  `usname` varchar(50) NOT NULL,
  `usaddr` varchar(100) NOT NULL,
  `usqrcode` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `owallet_tbl`
--

INSERT INTO `owallet_tbl` (`ow_id`, `bname`, `baddr`, `bqrcode`, `ename`, `eaddr`, `eqrcode`, `usname`, `usaddr`, `usqrcode`) VALUES
(1, 'BTC', 'jsjjksjxxjjsjjsjjjs', 'uploads/17815qrc.png', 'ETH', 'sdertttt', 'uploads/24293lock.webp', 'USDT', 'swertt', 'uploads/23994bou3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `plan_tbl`
--

CREATE TABLE `plan_tbl` (
  `id` int(10) NOT NULL,
  `plan` varchar(50) NOT NULL,
  `rate` varchar(20) NOT NULL,
  `plan-alt` varchar(50) NOT NULL,
  `min` varchar(100) NOT NULL,
  `max` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `plan_tbl`
--

INSERT INTO `plan_tbl` (`id`, `plan`, `rate`, `plan-alt`, `min`, `max`) VALUES
(1, 'Platinum', '0.065', 'Plan1', '500', '500'),
(2, 'Black Horses', '0.075', 'Plan2', '509', '900'),
(3, 'Crown Black Horse', '0.09', 'Plan3', '901', '2400'),
(4, 'Sliver Black Horse', '0.1', 'Plan4', '2401', '4900'),
(5, 'Gold Black Horse', '0.15', 'Plan5', '4901', '7900'),
(6, 'Cabro Black Horse', '0.25', 'Plan6', '7901', '10000'),
(7, 'Unlimited', '0.35', 'Plan7', '10000000', '100000000');

-- --------------------------------------------------------

--
-- Table structure for table `profit_tbl`
--

CREATE TABLE `profit_tbl` (
  `id` int(10) NOT NULL,
  `plan` varchar(200) NOT NULL,
  `rate` varchar(20) NOT NULL,
  `date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `smtp_tbl`
--

CREATE TABLE `smtp_tbl` (
  `id` int(10) NOT NULL,
  `host` varchar(200) NOT NULL,
  `email` varchar(500) NOT NULL,
  `pass` varchar(200) NOT NULL,
  `name` varchar(500) NOT NULL,
  `port` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `smtp_tbl`
--

INSERT INTO `smtp_tbl` (`id`, `host`, `email`, `pass`, `name`, `port`) VALUES
(1, 'your host name', 'your email', 'your password', 'ABC Trades', '465');

-- --------------------------------------------------------

--
-- Table structure for table `status_tbl`
--

CREATE TABLE `status_tbl` (
  `id` int(10) NOT NULL,
  `stat` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `status_tbl`
--

INSERT INTO `status_tbl` (`id`, `stat`) VALUES
(1, 'Pending'),
(2, 'Approved'),
(3, 'Invested');

-- --------------------------------------------------------

--
-- Table structure for table `team_tbl`
--

CREATE TABLE `team_tbl` (
  `id` int(10) NOT NULL,
  `pic` varchar(150) NOT NULL,
  `name` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `team_tbl`
--

INSERT INTO `team_tbl` (`id`, `pic`, `name`, `position`) VALUES
(1, 'uploads/1.jpg', 'Rex Joe', 'CEO'),
(4, 'uploads/2.jpg', 'Nonso Dobi', 'Marketing Executive'),
(5, 'uploads/206883.jpg', 'Joe Rice', 'Legal'),
(6, 'uploads/28304.jpg', 'Crex Gabi', 'Data Analyst/Customer Support'),
(7, 'uploads/166935.jpg', 'Phils Jon', 'CFO');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial_tbl`
--

CREATE TABLE `testimonial_tbl` (
  `id` int(10) NOT NULL,
  `msg` text NOT NULL,
  `name` varchar(50) NOT NULL,
  `location` varchar(100) NOT NULL,
  `pic` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `testimonial_tbl`
--

INSERT INTO `testimonial_tbl` (`id`, `msg`, `name`, `location`, `pic`) VALUES
(1, 'I have invested with this platform and gotten my money in my account. This is legit and safe. Great doing business with them.', 'Monalisa Thakur', 'User From India', 'pic'),
(2, 'Legit....and legit. Although the payment was processed manually, I have received my first payment within a very short time., I think nice for invest at this site.', 'Sundax Ezma', 'User From USA', 'uploads/13853excel-fine.png'),
(4, 'I love itss', 'Baba', 'New York', 'uploads/2042boutique2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `top_profit_tbl`
--

CREATE TABLE `top_profit_tbl` (
  `id` int(10) NOT NULL,
  `amount` varchar(20) NOT NULL,
  `user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users_tbl`
--

CREATE TABLE `users_tbl` (
  `u_id` int(10) NOT NULL,
  `uname` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(10) NOT NULL,
  `type` varchar(9) NOT NULL DEFAULT '1',
  `lname` varchar(200) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `country` varchar(200) NOT NULL,
  `mcode` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `active` varchar(20) NOT NULL DEFAULT '1',
  `token` varchar(10) NOT NULL,
  `go` varchar(10) NOT NULL DEFAULT '0',
  `ref` varchar(10) NOT NULL DEFAULT '0',
  `invested` varchar(10) NOT NULL DEFAULT '0',
  `bonus` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users_tbl`
--

INSERT INTO `users_tbl` (`u_id`, `uname`, `email`, `pass`, `type`, `lname`, `fname`, `country`, `mcode`, `phone`, `active`, `token`, `go`, `ref`, `invested`, `bonus`) VALUES
(1, 'Admin', 'admin@admin.com', '123', '5544', '', '', '', '', '', '1', '1', '1', '0', '0', '');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_tbl`
--

CREATE TABLE `wallet_tbl` (
  `id` int(10) NOT NULL,
  `channel` varchar(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wallet_tbl`
--

INSERT INTO `wallet_tbl` (`id`, `channel`, `address`, `user`) VALUES
(1, 'BTC', '1', 'axbhjkmdkhgdffvghjnkms,ls'),
(4, 'BTC', 'dk dshjnk,d', '7'),
(5, 'BTC', '445666', '1');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw_tbl`
--

CREATE TABLE `withdraw_tbl` (
  `id` int(10) NOT NULL,
  `wallet` varchar(100) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL,
  `tdate` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank_tbl`
--
ALTER TABLE `bank_tbl`
  ADD PRIMARY KEY (`bk_id`);

--
-- Indexes for table `blog_tbl`
--
ALTER TABLE `blog_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_tbl`
--
ALTER TABLE `contact_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit_tbl`
--
ALTER TABLE `deposit_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq_tbl`
--
ALTER TABLE `faq_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `info_tbl`
--
ALTER TABLE `info_tbl`
  ADD PRIMARY KEY (`info_id`);

--
-- Indexes for table `investment_tbl`
--
ALTER TABLE `investment_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owallet_tbl`
--
ALTER TABLE `owallet_tbl`
  ADD PRIMARY KEY (`ow_id`);

--
-- Indexes for table `plan_tbl`
--
ALTER TABLE `plan_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profit_tbl`
--
ALTER TABLE `profit_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smtp_tbl`
--
ALTER TABLE `smtp_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status_tbl`
--
ALTER TABLE `status_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `team_tbl`
--
ALTER TABLE `team_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial_tbl`
--
ALTER TABLE `testimonial_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `top_profit_tbl`
--
ALTER TABLE `top_profit_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_tbl`
--
ALTER TABLE `users_tbl`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `wallet_tbl`
--
ALTER TABLE `wallet_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw_tbl`
--
ALTER TABLE `withdraw_tbl`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank_tbl`
--
ALTER TABLE `bank_tbl`
  MODIFY `bk_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_tbl`
--
ALTER TABLE `blog_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_tbl`
--
ALTER TABLE `contact_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `deposit_tbl`
--
ALTER TABLE `deposit_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faq_tbl`
--
ALTER TABLE `faq_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `info_tbl`
--
ALTER TABLE `info_tbl`
  MODIFY `info_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `investment_tbl`
--
ALTER TABLE `investment_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `owallet_tbl`
--
ALTER TABLE `owallet_tbl`
  MODIFY `ow_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `plan_tbl`
--
ALTER TABLE `plan_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `profit_tbl`
--
ALTER TABLE `profit_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `smtp_tbl`
--
ALTER TABLE `smtp_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `status_tbl`
--
ALTER TABLE `status_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `team_tbl`
--
ALTER TABLE `team_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `testimonial_tbl`
--
ALTER TABLE `testimonial_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `top_profit_tbl`
--
ALTER TABLE `top_profit_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users_tbl`
--
ALTER TABLE `users_tbl`
  MODIFY `u_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wallet_tbl`
--
ALTER TABLE `wallet_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `withdraw_tbl`
--
ALTER TABLE `withdraw_tbl`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
