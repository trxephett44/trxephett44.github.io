<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');


  ?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า|| บริการ</title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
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
				<li>บริการ</li>
			</ul>
		</div>
	</div>

	<div class="services">

		<div class="container">
			<h3>บริการ</h3>
			<p class="quia">ในส่วนบริการของเรา</p>

			<div class="w3l_services_grids">
				<?php
 $sql = "SELECT * FROM tblservices WHERE Status = 1";
 $query = $dbh->prepare($sql);
 $query->execute();
 $results = $query->fetchAll(PDO::FETCH_OBJ);


$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
			<div class="col-md-3 w3l_services_grid">
    <div class="w3l_services_grid1">
        <span><img src="admin/images/<?php echo $row->Image;?>" width="200" height="200" value="<?php echo $row->Image;?>"></span>
        <p style="padding-top: 20px"><h4><?php echo htmlentities($row->name);?></h4></p>
        <p style="padding-top: 10px"><?php echo substr(($row->Description),0,95);?></p>
    </div>
</div>
				<?php $cnt=$cnt+1;}} ?>
				
				<div class="clearfix"> </div>
				
			</div>
			
		</div>

	</div>

<?php include_once('includes/footer.php');?>
	<script src="js/bootstrap.js"></script>
</body>
</html>