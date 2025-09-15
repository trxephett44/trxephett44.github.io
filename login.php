<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
  if(isset($_POST['login']))
  {
 
 $email=$_POST['email'];
 $loginpwd=$_POST['loginpwd'];
    
    $sql ="SELECT ID,Email FROM tbluser WHERE (Email=:email) and (userPassword=:loginpwd)";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> bindParam(':loginpwd', $loginpwd, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
  if($query->rowCount() > 0)
  {
  foreach($results as $row){
$_SESSION['userid']=$row->ID;
$_SESSION['useremail']=$row->Email;
  }
    
    echo "<script type='text/javascript'> document.location = 'my-account.php'; </script>";
  } else{
    echo "<script>alert('ข้อมูลไม่ถูกต้อง');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: เข้าสู่ระบบ</title>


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


	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>เข้าสู่ระบบ</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">
			
			<div class="col-md-12 wthree_contact_left">
				<h4>เข้าสู่ระบบ</h4>
				<form action="#" method="post">

				<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>Email:</strong>
    <input type="email" name="email" id="emailid" placeholder="Email" required="true" 
           oninvalid="this.setCustomValidity('กรุณาใส่อีเมลให้ถูกต้อง โดยมีเครื่องหมาย @ ในอีเมล')" 
           oninput="this.setCustomValidity('')">
</div>
		
						<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>รหัสผ่าน</strong>
						<input type="password" name="loginpwd" placeholder="รหัสผ่าน"  required="true">
					</div>
			
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px;">
    <input type="submit" value="เข้าสู่ระบบ" name="login" id="submit" style="margin-left: 0px;">
</div>

					<!--<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px"> คุณยังไม่มีบัญชีผู้ใช้ใช่หรือไม่ <a href="register.php">คลิกที่นี่ </a>
					</div>-->
				</form>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>

	<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>

</body>
</html>