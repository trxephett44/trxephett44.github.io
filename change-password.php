<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['userid'])==0)
 { header("Location: logout.php"); }
 else{ 


if(isset($_POST['update']))
{
$cpassword=$_POST['cpwd'];
$newpassword=$_POST['newpwd'];
$uid=$_SESSION['userid'];
$sql ="SELECT userPassword FROM tbluser WHERE ID =:uid and userPassword=:cpassword";
$query= $dbh -> prepare($sql);
$query-> bindParam(':uid', $uid, PDO::PARAM_STR);
$query-> bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update tbluser set userPassword=:newpassword where ID =:uid";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':uid', $uid, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="รหัสผ่านของคุณได้ถูกเปลี่ยนแปลงสำเร็จแล้ว";
}
else {
$error="รหัสผ่านปัจจุบันของคุณไม่ถูกต้อง";	
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: บัญชีของฉัน</title>


<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>

<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
</head>
<script>
function checkemailAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'emailid='+$("#emailid").val(),
type: "POST",
success:function(data){
$("#email-availability-status").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}
</script>
	
<body>

	<?php include_once('includes/header.php');?>


	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>บัญชีของฉัน</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">

<?php include_once('includes/my-account.php');?>


			

<div class="col-md-12">
<hr style="border-top: 1px solid red;">
</div>
			<div class="col-md-12 wthree_contact_left">
				<h4>เปลี่ยนรหัสผ่าน </h4>
			       	  <?php if($error){?><div class="errorWrap"><strong>เกิดข้อผิดพลาด!</strong> : <?php echo htmlentities($error); ?> </div><?php } 
				else if($msg){?><div class="succWrap"><strong>สำเร็จ</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
				<form action="#" method="post">
					<div class="col-md-12 wthree_contact_left_grid">
						<strong>รหัสผ่านปัจจุบัน </strong>
						<input type="password" name="cpwd" id="cpwd"   required="true"></div>

						<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>รหัสผ่านใหม่</strong>
						<input type="password" name="newpwd" id="newpwd"  required="true">
					</div>
			

							
		
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
					<input type="submit" value="ยืนยัน" name="update" id="Update">
				
				</div>




				</form>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>

	<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>

</body>
</html>
<?php } ?>