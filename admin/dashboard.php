<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) == 0) {
	header('location:index');
} else {
?>
	<!doctype html>
	<html lang="en" class="no-js">

	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
		<meta name="description" content="">
		<meta name="author" content="">
		<meta name="theme-color" content="#3e454c">

		<title>Car Rental Portal | Admin Dashboard</title>
		<link rel="shortcut icon" href="/PHP/carrental/assets/images/favicon-icon/favicon.png">
		<!-- Font awesome -->
		<link rel="stylesheet" href="css/font-awesome.min.css">
		<!-- Sandstone Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- Bootstrap Datatables -->
		<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
		<!-- Bootstrap social button library -->
		<link rel="stylesheet" href="css/bootstrap-social.css">
		<!-- Bootstrap select -->
		<link rel="stylesheet" href="css/bootstrap-select.css">
		<!-- Bootstrap file input -->
		<link rel="stylesheet" href="css/fileinput.min.css">
		<!-- Awesome Bootstrap checkbox -->
		<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
		<!-- Admin Stye -->
		<link rel="stylesheet" href="css/style.css">
		<!-- Dashboard Stye -->
		<link rel="stylesheet" href="css/dashboard.css">
	</head>

	<body>
		<?php include('includes/header.php'); ?>



		<div class="ts-main-content">
			<?php include('includes/leftbar.php'); ?>
			<div class="content-wrapper">
				<div class="container-fluid">

					<div class="row">
						<div class="col-md-12">

							<h2 class="page-title">Dashboard</h2>
							<div class="row">
								<div class="col-md-12">
									<div class="row">
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-primary text-light">
													<div class="stat-panel text-center">
														<?php
														$sql = "SELECT id from tblusers ";
														$query = $dbcon->prepare($sql);
														$query->execute();
														$results = $query->fetchAll(PDO::FETCH_OBJ);
														$regusers = $query->rowCount();
														?>
														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($regusers); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Reg Users</div>
													</div>
												</div>
												<a href="reg-users" class="block-anchor panel-footer">Full Detail <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-success text-light">
													<div class="stat-panel text-center">
														<?php
														$sql1 = "SELECT id from tblvehicles ";
														$query1 = $dbcon->prepare($sql1);;
														$query1->execute();
														$results1 = $query1->fetchAll(PDO::FETCH_OBJ);
														$totalvehicle = $query1->rowCount();
														?>
														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($totalvehicle); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Listed Vehicles</div>
													</div>
												</div>
												<a href="manage-vehicles" class="block-anchor panel-footer text-center">Full
													Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-info text-light">
													<div class="stat-panel text-center">
														<?php
														$sql2 = "SELECT id from tblbooking ";
														$query2 = $dbcon->prepare($sql2);
														$query2->execute();
														$results2 = $query2->fetchAll(PDO::FETCH_OBJ);
														$bookings = $query2->rowCount();
														?>

														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($bookings); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Total Bookings</div>
													</div>
												</div>
												<a href="manage-bookings" class="block-anchor panel-footer text-center">Full
													Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-warning text-light">
													<div class="stat-panel text-center">
														<?php
														$sql3 = "SELECT id from tblbrands ";
														$query3 = $dbcon->prepare($sql3);
														$query3->execute();
														$results3 = $query3->fetchAll(PDO::FETCH_OBJ);
														$brands = $query3->rowCount();
														?>
														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($brands); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Listed Brands</div>
													</div>
												</div>
												<a href="manage-brands" class="block-anchor panel-footer text-center">Full
													Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>



					<div class="row">
						<div class="col-md-12">


							<div class="row">
								<div class="col-md-12">
									<div class="row">
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-primary text-light">
													<div class="stat-panel text-center">
														<?php
														$sql4 = "SELECT id from tblsubscribers ";
														$query4 = $dbcon->prepare($sql4);
														$query4->execute();
														$results4 = $query4->fetchAll(PDO::FETCH_OBJ);
														$subscribers = $query4->rowCount();
														?>
														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($subscribers); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Subscibers</div>
													</div>
												</div>
												<a href="manage-subscribers" class="block-anchor panel-footer">Full Detail
													<i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-success text-light">
													<div class="stat-panel text-center">
														<?php
														$sql6 = "SELECT id from tblcontactusquery ";
														$query6 = $dbcon->prepare($sql6);;
														$query6->execute();
														$results6 = $query6->fetchAll(PDO::FETCH_OBJ);
														$query = $query6->rowCount();
														?>
														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($query); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Queries</div>
													</div>
												</div>
												<a href="manage-conactusquery" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>
										<div class="col-md-3">
											<div class="panel panel-default">
												<div class="panel-body bk-info text-light">
													<div class="stat-panel text-center">
														<?php
														$sql5 = "SELECT id from tbltestimonial ";
														$query5 = $dbcon->prepare($sql5);
														$query5->execute();
														$results5 = $query5->fetchAll(PDO::FETCH_OBJ);
														$testimonials = $query5->rowCount();
														?>

														<div class="stat-panel-number h1 ">
															<?php echo htmlentities($testimonials); ?>
														</div>
														<div class="stat-panel-title text-uppercase">Testimonials</div>
													</div>
												</div>
												<a href="testimonials" class="block-anchor panel-footer text-center">Full
													Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- GRAPH START-->

					<div class="row">
						<div class="col-sm-6">
							<div class="card-body">
								<div class="chart">
									<canvas id="earnings-bar" style="width:100%;max-width:600px"></canvas>
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="card-body">
								<div class="chart">
									<canvas id="bookings-bar"></canvas>
								</div>
							</div>
						</div>
					</div>
					<!-- GRAPH END-->









				</div>
			</div>
		</div>

		<!-- Loading Scripts -->
		<script src="js/jquery.min.js"></script>
		<script src="js/bootstrap-select.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.dataTables.min.js"></script>
		<script src="js/dataTables.bootstrap.min.js"></script>
		<script src="js/Chart.min.js"></script>
		<script src="js/fileinput.js"></script>
		<script src="js/chartData.js"></script>
		<script src="js/main.js"></script>
		<script src="js/chartjs.js"></script>
		<script src="js/app.js"></script>
		<script src="/PHP/carrental/assets/plugins/chartjs/chart.min.js"></script>
		<script src="/PHP/carrental/assets/plugins/chartjs/chart-data.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
		</script>

		<script>
			window.onload = function() {

				// Line chart from swirlData for dashReport
				var ctx = document.getElementById("dashReport").getContext("2d");
				window.myLine = new Chart(ctx).Line(swirlData, {
					responsive: true,
					scaleShowVerticalLines: false,
					scaleBeginAtZero: true,
					multiTooltipTemplate: "<%if (label){%><%=label%>: <%}%><%= value %>",
				});

				// Pie Chart from doughutData
				var doctx = document.getElementById("chart-area3").getContext("2d");
				window.myDoughnut = new Chart(doctx).Pie(doughnutData, {
					responsive: true
				});

				// Dougnut Chart from doughnutData
				var doctx = document.getElementById("chart-area4").getContext("2d");
				window.myDoughnut = new Chart(doctx).Doughnut(doughnutData, {
					responsive: true
				});

			}
		</script>
	</body>
	<!-- Script for Graph -->
	<!-- Graph for earnings -->
	<script>
		var xValues = [
			// "DEC 23", "JAN 24", "FEB 24", "MARCH 24", "APRIL 24", "MAY 24"
			<?php
			$totalmonth = date('m');	//5			

			if ($totalmonth < 6) {
				$count = 6;
				// If month goes to previous year
				$year = substr((date('Y') - 1), -2);
				$remainmonth = 6 - $totalmonth;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					switch ($lastmonth) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					$lastmonth++;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
					echo '"' . $monthname . '"' . ",";
				}
			}
			//Current year
			$totalmonth = date('m');
			$count = 6;
			if ($totalmonth >= 6) {
				$month = $totalmonth - 6 + 1;
				$year = substr((date('Y')), -2);
				for ($i = 1; $i <= 6; $i++) {
					switch ($month) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					echo '"' . $monthname . '"' . ",";
					// if ($totalmonth == $month) {
					// 	break;
					// }
					$month++;
				}
			}
			?>
		];

		var yValues = [
			// 55, 49, 44, 24, 15, 23
			<?php
			$month = date('m'); // 5
			if ($month < 6) {
				$count = 6;
				// If month goes to previous year
				$year = date("Y") - 1;
				$remainmonth = 6 - $month;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT SUM(amount) AS TotalProfit FROM tblbooking WHERE YEAR(ToDate) = '$year' AND MONTH(ToDate) = '$lastmonth';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$lastmonth += 1;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
				}
			}

			//Current year
			$year = date("Y");
			$totalmonth = date('m');
			if ($totalmonth >= 6) {
				$count = 6;
				$month = $totalmonth - 6 + 1;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT SUM(amount) AS TotalProfit FROM tblbooking WHERE YEAR(ToDate) = '$year' AND MONTH(ToDate) = '$month';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$month += 1;
				}
			}

			?>

		];

		var barColors = ["grey", "grey", "grey", "grey", "grey", "grey"];

		new Chart("earnings-bar", {
			type: "bar",
			data: {
				labels: xValues,
				datasets: [{
					backgroundColor: barColors,
					data: yValues
				}]
			},
			options: {
				legend: {
					display: false
				},
				title: {
					display: true,
					text: "Earnings Per Month"
				}
			}
		});
	</script>

	<!-- Graph for bookings -->
	<script>
		var xValues = [
			// "DEC 23", "JAN 24", "FEB 24", "MARCH 24", "APRIL 24", "MAY 24"
			<?php
			$totalmonth = date('m');	//5			

			if ($totalmonth < 6) {
				$count = 6;
				// If month goes to previous year
				$year = substr((date('Y') - 1), -2);
				$remainmonth = 6 - $totalmonth;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					switch ($lastmonth) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					$lastmonth++;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
					echo '"' . $monthname . '"' . ",";
				}
			}
			//Current year
			$totalmonth = date('m');
			$count = 6;
			if ($totalmonth >= 6) {
				$month = $totalmonth - 6 + 1;
				$year = substr((date('Y')), -2);
				for ($i = 1; $i <= 6; $i++) {
					switch ($month) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					echo '"' . $monthname . '"' . ",";
					// if ($totalmonth == $month) {
					// 	break;
					// }
					$month++;
				}
			}
			?>
		];

		var yValues = [
			// 55, 49, 44, 24, 15, 23
			<?php
			$month = date('m'); // 5
			if ($month < 6) {
				$count = 6;
				// If month goes to previous year
				$year = date("Y") - 1;
				$remainmonth = 6 - $month;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT SUM(amount) AS TotalProfit FROM tblbooking WHERE YEAR(ToDate) = '$year' AND MONTH(ToDate) = '$lastmonth';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$lastmonth += 1;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
				}
			}

			//Current year
			$year = date("Y");
			$totalmonth = date('m');
			if ($totalmonth >= 6) {
				$count = 6;
				$month = $totalmonth - 6 + 1;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT SUM(amount) AS TotalProfit FROM tblbooking WHERE YEAR(ToDate) = '$year' AND MONTH(ToDate) = '$month';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$month += 1;
				}
			}

			?>

		];

		var barColors = ["grey", "grey", "grey", "grey", "grey", "grey"];

		new Chart("earnings-bar", {
			type: "bar",
			data: {
				labels: xValues,
				datasets: [{
					backgroundColor: barColors,
					data: yValues
				}]
			},
			options: {
				legend: {
					display: false
				},
				title: {
					display: true,
					text: "Earnings Per Month"
				}
			}
		});
	</script>

	<!--- Graph for bookings -->
	<script>
		var xValues = [
			// "DEC 23", "JAN 24", "FEB 24", "MARCH 24", "APRIL 24", "MAY 24"
			<?php
			$totalmonth = date('m');	//5			

			if ($totalmonth < 6) {
				$count = 6;
				// If month goes to previous year
				$year = substr((date('Y') - 1), -2);
				$remainmonth = 6 - $totalmonth;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					switch ($lastmonth) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					$lastmonth++;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
					echo '"' . $monthname . '"' . ",";
				}
			}
			//Current year
			$totalmonth = date('m');
			$count = 6;
			if ($totalmonth >= 6) {
				$month = $totalmonth - 6 + 1;
				$year = substr((date('Y')), -2);
				for ($i = 1; $i <= 6; $i++) {
					switch ($month) {
						case 1:
							$monthname = 'Jan ' . $year;
							break;
						case 2:
							$monthname = 'Feb ' . $year;
							break;
						case 3:
							$monthname = 'Mar ' . $year;
							break;
						case 4:
							$monthname = 'Apr ' . $year;
							break;
						case 5:
							$monthname = 'May ' . $year;
							break;
						case 6:
							$monthname = 'Jun ' . $year;
							break;
						case 7:
							$monthname = 'July ' . $year;
							break;
						case 8:
							$monthname = 'Aug ' . $year;
							break;
						case 9:
							$monthname = 'Sep ' . $year;
							break;
						case 10:
							$monthname = 'Oct ' . $year;
							break;
						case 11:
							$monthname = 'Nov ' . $year;
							break;
						default:
							$monthname = 'Dec ' . $year;
					}
					echo '"' . $monthname . '"' . ",";
					// if ($totalmonth == $month) {
					// 	break;
					// }
					$month++;
				}
			}
			?>
		];

		var yValues = [
			// 55, 49, 44, 24, 15, 23
			<?php
			$month = date('m'); // 5
			if ($month < 6) {
				$count = 6;
				// If month goes to previous year
				$year = date("Y") - 1;
				$remainmonth = 6 - $month;
				$lastmonth = 13 - $remainmonth;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT COUNT(id) AS TotalProfit FROM tblbooking WHERE YEAR(PostingDate) = '$year' AND MONTH(PostingDate) = '$lastmonth';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$lastmonth += 1;
					if ($lastmonth > 12) {
						$lastmonth = 1;
						$year = $year + 1;
					}
				}
			}

			//Current year
			$year = date("Y");
			$totalmonth = date('m');
			if ($totalmonth >= 6) {
				$count = 6;
				$month = $totalmonth - 6 + 1;
				for ($i = 1; $i <= 6; $i++) {
					$sql = "SELECT COUNT(id) AS TotalProfit FROM tblbooking WHERE YEAR(PostingDate) = '$year' AND MONTH(PostingDate) = '$month';";
					$query = $dbcon->prepare($sql);
					$query->execute();
					$results = $query->fetchAll(PDO::FETCH_OBJ);
					if ($query->rowCount() > 0) {
						foreach ($results as $result) {
							echo $result->TotalProfit . ",";
						}
					}
					$month += 1;
				}
			}

			?>

		];

		var barColors = ["grey", "grey", "grey", "grey", "grey", "grey"];

		new Chart("bookings-bar", {
			type: "bar",
			data: {
				labels: xValues,
				datasets: [{
					backgroundColor: barColors,
					data: yValues
				}]
			},
			options: {
				legend: {
					display: false
				},
				title: {
					display: true,
					text: "Bookings Per Month"
				}
			}
		});
	</script>

	</html>
<?php } ?>