<?php
// include "../includes/conn.php";
$sql="SELECT* from info_tbl where info_id='1'";
	$result=mysqli_query($conn,$sql);
		while ($row=$result->fetch_assoc()) {
			$sitename=$row['sitename'];
			$siteinfo=$row['siteinfo'];
			$about=$row['about'];
			$phone=$row['phone'];
			$email=$row['email'];
			$address=$row['address'];
			$privacy=$row['privacy'];
			$terms=$row['terms'];
			$logo=$row['logo'];
			$favicon=$row['favicon'];
			$bonus=$row['bonus'];
			$url=$row['url'];
			$tenure=$row['tenure'];
			$verify=$row['verify'];
		}

$sqlo="SELECT* from owallet_tbl where ow_id='1'";
	$result=mysqli_query($conn,$sqlo);
		while ($row=$result->fetch_assoc()) {
			$bname=$row['bname'];
			$baddr=$row['baddr'];
			$bqrcode=$row['bqrcode'];

			$ename=$row['ename'];
			$eaddr=$row['eaddr'];
			$eqrcode=$row['eqrcode'];

			$usname=$row['usname'];
			$usaddr=$row['usaddr'];
			$usqrcode=$row['usqrcode'];
			
		}
$sqly="SELECT* from plan_tbl where id='1'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplana=$row['plan'];
			$ratea=$row['rate'];
			$mina=$row['min'];
			$maxa=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='2'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplanb=$row['plan'];
			$rateb=$row['rate'];
			$minb=$row['min'];
			$maxb=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='3'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplanc=$row['plan'];
			$ratec=$row['rate'];
			$minc=$row['min'];
			$maxc=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='4'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$namepland=$row['plan'];
			$rated=$row['rate'];
			$mind=$row['min'];
			$maxd=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='5'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplane=$row['plan'];
			$ratee=$row['rate'];
			$mine=$row['min'];
			$maxe=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='6'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplanf=$row['plan'];
			$ratef=$row['rate'];
			$minf=$row['min'];
			$maxf=$row['max'];
		}

		$sqly="SELECT* from plan_tbl where id='7'";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$nameplang=$row['plan'];
			$rateg=$row['rate'];
			$ming=$row['min'];
			$maxg=$row['max'];
		}
$sqly="SELECT* from faq_tbl";
	$result=mysqli_query($conn,$sqly);
		while ($row=$result->fetch_assoc()) {
			$question=$row['question'];
			$answer=$row['answer'];
		}
?>
