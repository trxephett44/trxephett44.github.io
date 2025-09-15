<?php
session_start();
error_reporting(0);

include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: เกี่ยวกับเรา</title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
	<script src="js/waypoints.min.js"></script> 
	<script src="js/counterup.min.js"></script> 
	<script>
		jQuery(document).ready(function( $ ) {
			$('.counter').counterUp({
				delay: 10,
				time: 1000
			});
		});
	</script>

<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
</head>
	
<body>

<?php include_once('includes/header.php');?>

	<div class="banner1">
		<div class="container">
		</div>
	</div>

	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>เกี่ยวกับเรา</li>
			</ul>
		</div>
	</div>

	<div class="about">
		<div class="container">

			<h3>เกี่ยวกับเรา</h3>
			<p class="quia">บริษัท ลำลูกกาพลาสติกและขนส่ง จำกัด</p>

			<div class="agile_about_grids">
				<?php
$sql="SELECT * from tblpage where PageType='aboutus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
				<div class="col-md-6 agile_about_grid_left">
					
					<div class="clearfix"> </div>
					<img class="agile_about_grid_left_img img-responsive" src="images/banner.jpg" alt=" " />
				</div>
				<div class="col-md-6 agile_about_grid_right">
					<h4><?php  echo htmlentities($row->PageTitle);?></h4>
					<p><?php  echo htmlentities($row->PageDescription);?></p>
					
				</div>
				<div class="clearfix"> </div>
				<?php $cnt=$cnt+1;}} ?>
			</div>
		</div>
	</div>

	<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>

</body>
</html>