<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit']))
 {
 $name=$_POST['name'];
 $mobnum=$_POST['mobnum'];
 $company=$_POST['company']; 
 $address=$_POST['address']; 
 $email=$_POST['email'];
 $loginpwd=$_POST['loginpwd'];
 $confirmpwd=$_POST['confirmpwd'];
 
 if($loginpwd != $confirmpwd) {
     echo '<script>alert("รหัสผ่านไม่ตรงกัน กรุณาลองใหม่อีกครั้ง")</script>';
     echo "<script>window.location.href ='register.php'</script>";
     exit();
 }

$sql ="SELECT Email FROM tbluser WHERE Email=:email";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0){
 echo '<script>alert("อีเมลนี้ถูกลงทะเบียนแล้ว กรุณาลงทะเบียนด้วยอีเมลอื่น")</script>';
echo "<script>window.location.href ='register.php'</script>";
} else{
$sql="insert into tbluser(Name,MobileNumber,CompanyName,Address,Email,userPassword)values(:name,:mobnum,:company,:address,:email,:loginpwd)";
$query=$dbh->prepare($sql);
$query->bindParam(':name',$name,PDO::PARAM_STR);
$query->bindParam(':mobnum',$mobnum,PDO::PARAM_STR);
$query->bindParam(':company',$company,PDO::PARAM_STR); 
$query->bindParam(':address',$address,PDO::PARAM_STR); 
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':loginpwd',$loginpwd,PDO::PARAM_STR);
$query->execute();
$LastInsertId=$dbh->lastInsertId();
 if ($LastInsertId>0) {
 echo '<script>alert("การลงทะเบียนสำเร็จ คุณสามารถเข้าสู่ระบบได้แล้ว")</script>';
echo "<script>window.location.href ='login.php'</script>";
}else{
echo '<script>alert("เกิดข้อผิดพลาดบางประการ กรุณาลองใหม่อีกครั้ง")</script>';
  }}
}

?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: การสมัครสมาชิก</title>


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

function validatePassword() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    
    if(password != confirmPassword) {
        document.getElementById("password-match-status").innerHTML = "รหัสผ่านไม่ถูกต้อง!";
        document.getElementById("password-match-status").style.color = "red";
        document.getElementById("submit").disabled = true;
    } else {
        document.getElementById("password-match-status").innerHTML = "รหัสผ่านถูกต้อง";
        document.getElementById("password-match-status").style.color = "green";
        document.getElementById("submit").disabled = false;
    }
}
</script>
	
<body>

	<?php include_once('includes/header.php');?>


	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>ลงทะเบียนผู้ใช้</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">
			
			<div class="col-md-12 wthree_contact_left">
				<h4>ลงทะเบียน</h4>
				<form action="#" method="post">
					<div class="col-md-12 wthree_contact_left_grid">
						<strong>ชื่อ-นามสกุล </strong><input type="text" name="name" placeholder="ชื่อ"  required="true">
					</div>

					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>เบอร์โทรศัพท์มือถือ </strong>
						<input type="text" name="mobnum" placeholder="เบอร์โทรศัพท์"  required="true" maxlength="10" pattern="[0-9]+">
					</div>

					
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>ชื่อบริษัท (ถ้ามี) </strong>
						<input type="text" name="company" placeholder="ชื่อบริษัท ">
					</div>

					
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>ที่อยู่บริษัท  </strong>
						<textarea name="address" placeholder="ที่อยู่สถานประกอบการ" rows="3"></textarea>
					</div>
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>Email:</strong>
						<input type="email" name="email" id="emailid" placeholder="Email" required="true" 
							   oninvalid="this.setCustomValidity('กรุณาใส่อีเมลให้ถูกต้อง โดยมีเครื่องหมาย @ ในอีเมล')" 
							   oninput="this.setCustomValidity('')"
							   onBlur="checkemailAvailability()">
						<span id="email-availability-status"></span>
					</div>
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>รหัสผ่าน</strong>
						<input type="password" name="loginpwd" id="password" placeholder="รหัสผ่าน" required="true" onkeyup="validatePassword()">
					</div>
					
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>ยืนยันรหัสผ่าน</strong>
						<input type="password" name="confirmpwd" id="confirmPassword" placeholder="ยืนยันรหัสผ่าน" required="true" onkeyup="validatePassword()">
						<span id="password-match-status"></span>
					</div>
			
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<input type="submit" value="ยืนยัน" name="submit" id="submit">
						<input type="reset" value="ล้าง">
					</div>

					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">คุณได้ลงทะเบียนแล้ว  - <a href="login.php">เข้าสู่ระบบที่นี่ </a>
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